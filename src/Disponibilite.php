<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Vérifie les nuits occupées par des réservations confirmées ou des fermetures. */
final class Disponibilite
{
    /**
     * R2 : deux périodes se chevauchent si chacune commence avant la fin de l'autre.
     * Une réservation peut être ignorée, notamment lors d'une modification.
     */
    public static function estLibre(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $reservationIgnoree = null
    ): bool {
        $sql = <<<'SQL'
            SELECT COUNT(*) FROM (
                SELECT r.id
                FROM reservation r
                WHERE r.id_bungalow = :id_reservation
                  AND r.statut = 'CONFIRMEE'
                  AND r.arrivee < :depart_demande
                  AND r.depart > :arrivee_demande
                  AND (:ignore_absent IS NULL OR r.id <> :ignore_reservation)
                UNION ALL
                SELECT f.id
                FROM fermeture f
                WHERE f.id_bungalow = :id_fermeture
                  AND f.debut < :depart_fermeture
                  AND f.fin > :arrivee_fermeture
            ) conflits
            SQL;

        $requete = $db->prepare($sql);
        $requete->execute([
            ':id_reservation' => $idBungalow,
            ':depart_demande' => $depart,
            ':arrivee_demande' => $arrivee,
            ':ignore_absent' => $reservationIgnoree,
            ':ignore_reservation' => $reservationIgnoree,
            ':id_fermeture' => $idBungalow,
            ':depart_fermeture' => $depart,
            ':arrivee_fermeture' => $arrivee,
        ]);

        return (int) $requete->fetchColumn() === 0;
    }
}
