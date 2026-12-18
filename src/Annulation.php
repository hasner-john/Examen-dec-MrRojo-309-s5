<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Règles d'annulation et conservation de l'historique d'une réservation. */
final class Annulation
{
    /** @return array{erreurs:list<string>,penalite:int,remboursement:int,reste_du:int,pourcentage:int} */
    public static function annuler(PDO $db, int $id, string $jour): array
    {
        $requete = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $requete->execute([':id' => $id]);
        $reservation = $requete->fetch();
        if ($reservation === false) {
            return self::refus('Réservation introuvable.');
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return self::refus('Cette réservation est déjà annulée.');
        }
        if (Dates::lire($jour) === null) {
            return self::refus('La date d’annulation est invalide.');
        }
        if ($jour >= $reservation['depart']) {
            return self::refus('Le séjour est terminé ; il ne peut plus être annulé.');
        }

        $joursAvant = Dates::ecartJours($jour, (string) $reservation['arrivee']);
        $hauteSaison = Tarification::coefficientSaison((string) $reservation['arrivee']) === 150;
        $pourcentage = self::pourcentage($joursAvant, $hauteSaison);
        $penalite = intdiv((int) $reservation['net'] * $pourcentage + 50, 100);
        $remboursement = max(0, (int) $reservation['verse'] - $penalite);
        $resteDu = max(0, $penalite - (int) $reservation['verse']);

        $maj = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE', penalite = :penalite, remboursement = :remboursement, annulee_le = :jour
             WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $maj->execute([
            ':penalite' => $penalite,
            ':remboursement' => $remboursement,
            ':jour' => $jour,
            ':id' => $id,
        ]);
        if ($maj->rowCount() !== 1) {
            return self::refus('La réservation a changé pendant l’annulation. Réessayez.');
        }

        return [
            'erreurs' => [],
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu,
            'pourcentage' => $pourcentage,
        ];
    }

    public static function pourcentage(int $joursAvant, bool $hauteSaison): int
    {
        $sansFrais = $hauteSaison ? 28 : 14;
        $trentePourCent = $hauteSaison ? 14 : 7;
        $soixanteDixPourCent = $hauteSaison ? 4 : 2;

        if ($joursAvant >= $sansFrais) {
            return 0;
        }
        if ($joursAvant >= $trentePourCent) {
            return 30;
        }
        if ($joursAvant >= $soixanteDixPourCent) {
            return 70;
        }
        return 100;
    }

    /** @return array{erreurs:list<string>,penalite:int,remboursement:int,reste_du:int,pourcentage:int} */
    private static function refus(string $message): array
    {
        return ['erreurs' => [$message], 'penalite' => 0, 'remboursement' => 0, 'reste_du' => 0, 'pourcentage' => 0];
    }
}
