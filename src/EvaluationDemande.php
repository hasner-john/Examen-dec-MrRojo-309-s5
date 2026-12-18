<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Applique les contrôles du niveau 1 à une demande reçue par le formulaire. */
final class EvaluationDemande
{
    /** @return array{erreurs: list<string>, lignes: list<array{string, mixed}>, detail: array, reservable: bool} */
    public static function evaluer(PDO $db, array $demande, string $jour): array
    {
        $erreurs = Validation::dates($demande, $jour);
        if ($erreurs !== []) {
            return self::resultat($erreurs);
        }

        $requete = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $requete->execute([':id' => (int) ($demande['id_bungalow'] ?? 0)]);
        $capacite = $requete->fetchColumn();
        if ($capacite === false) {
            return self::resultat(['Le bungalow demandé n’existe pas.']);
        }

        $erreurs = Validation::capaciteEtDuree($demande, (int) $capacite);
        if ($erreurs !== []) {
            return self::resultat($erreurs);
        }

        $nuits = Dates::ecartJours((string) $demande['arrivee'], (string) $demande['depart']);
        $minimum = Tarification::nuitsMinimum((string) $demande['arrivee'], (string) $demande['depart']);
        if ($nuits < $minimum) {
            $erreurs[] = "Ce séjour nécessite au moins $minimum nuits.";
        }

        if (!Disponibilite::estLibre(
            $db,
            (int) $demande['id_bungalow'],
            (string) $demande['arrivee'],
            (string) $demande['depart']
        )) {
            $erreurs[] = 'Ce bungalow est déjà occupé pour une partie de ces dates.';
        }
        if ($erreurs !== []) {
            return self::resultat($erreurs);
        }

        return [
            'erreurs' => [],
            'lignes' => [['Résultat', 'Demande acceptable']],
            'detail' => [],
            'reservable' => false,
        ];
    }

    /** @param list<string> $erreurs
     *  @return array{erreurs: list<string>, lignes: list<array{string, mixed}>, detail: array, reservable: bool}
     */
    private static function resultat(array $erreurs): array
    {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    }
}
