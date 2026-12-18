<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

/** Enregistre une réservation après avoir revérifié les règles sous verrou. */
final class Reservation
{
    /** @return array{erreurs:list<string>,id:?int,devis:?array} */
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        $delaiInitial = (int) $db->query('PRAGMA busy_timeout')->fetchColumn();
        $transactionOuverte = false;

        try {
            // Une seconde demande ne doit pas attendre indéfiniment le verrou du premier client.
            $db->exec('PRAGMA busy_timeout = 0');
            $db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            $devis = EvaluationDemande::evaluer($db, $demande, $jour);
            if ($devis['erreurs'] !== []) {
                $db->rollBack();
                $transactionOuverte = false;
                return ['erreurs' => $devis['erreurs'], 'id' => null, 'devis' => $devis];
            }

            $requete = $db->prepare(
                'INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
                 VALUES
                    (:bungalow, :nom, :email, :arrivee, :depart, :adultes, :enfants, \'CONFIRMEE\', :net, :taxe, :verse, :jour)'
            );
            $requete->execute([
                ':bungalow' => (int) $demande['id_bungalow'],
                ':nom' => trim((string) ($demande['nom_client'] ?? '')),
                ':email' => trim((string) ($demande['email'] ?? '')),
                ':arrivee' => (string) $demande['arrivee'],
                ':depart' => (string) $demande['depart'],
                ':adultes' => (int) $demande['adultes'],
                ':enfants' => (int) $demande['enfants'],
                ':net' => $devis['net'],
                ':taxe' => $devis['taxe'],
                ':verse' => $devis['acompte'],
                ':jour' => $jour,
            ]);
            $id = (int) $db->lastInsertId();
            $db->commit();
            $transactionOuverte = false;

            return ['erreurs' => [], 'id' => $id, 'devis' => $devis];
        } catch (Throwable $erreur) {
            if ($transactionOuverte && $db->inTransaction()) {
                $db->rollBack();
            }

            $message = str_contains(strtolower($erreur->getMessage()), 'locked')
                ? 'Une autre réservation est en cours. Réessayez dans un instant.'
                : 'La réservation n’a pas pu être enregistrée.';
            return ['erreurs' => [$message], 'id' => null, 'devis' => null];
        } finally {
            $db->exec('PRAGMA busy_timeout = ' . max(0, $delaiInitial));
        }
    }
}
