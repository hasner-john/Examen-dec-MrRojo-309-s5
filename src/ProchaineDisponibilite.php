<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Recherche la première arrivée libre sur un horizon d'un an. */
final class ProchaineDisponibilite
{
    /** @return array{erreurs:list<string>,arrivee:?string,depart:?string} */
    public static function chercher(PDO $db, int $idBungalow, string $debut, int $nombreNuits): array
    {
        if (Dates::lire($debut) === null) {
            return self::refus('La date de début doit être une vraie date au format AAAA-MM-JJ.');
        }
        if ($nombreNuits < 1 || $nombreNuits > 30) {
            return self::refus('Le nombre de nuits doit être compris entre 1 et 30.');
        }

        $requete = $db->prepare('SELECT 1 FROM bungalow WHERE id = :id');
        $requete->execute([':id' => $idBungalow]);
        if ($requete->fetchColumn() === false) {
            return self::refus('Le bungalow demandé n’existe pas.');
        }

        for ($decalage = 0; $decalage < 365; $decalage++) {
            $arrivee = Dates::ajouter($debut, $decalage);
            $depart = Dates::ajouter($arrivee, $nombreNuits);
            if (Disponibilite::estLibre($db, $idBungalow, $arrivee, $depart)) {
                return ['erreurs' => [], 'arrivee' => $arrivee, 'depart' => $depart];
            }
        }

        return ['erreurs' => [], 'arrivee' => null, 'depart' => null];
    }

    /** @return array{erreurs:list<string>,arrivee:?string,depart:?string} */
    private static function refus(string $message): array
    {
        return ['erreurs' => [$message], 'arrivee' => null, 'depart' => null];
    }
}
