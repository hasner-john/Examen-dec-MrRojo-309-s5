<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;
use PDO;

/** Règles de prix par nuit. Les montants restent des entiers en ariary. */
final class Tarification
{
    /** R5 : retourne 100, 120 ou 150 selon la saison de la nuit. */
    public static function coefficientSaison(string $nuit): int
    {
        $moisJour = substr($nuit, 5, 5);
        if (($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05') {
            return 150;
        }
        if (($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')) {
            return 120;
        }
        return 100;
    }

    /** R6 : calcule un prix nuit avec les deux coefficients et un arrondi entier. */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $date = Dates::lire($nuit);
        if ($date === null || $prixBase < 0) {
            throw new InvalidArgumentException('La nuit et le prix de base doivent être valides.');
        }

        $jourSemaine = (int) $date->format('N');
        $coefficientWeekend = in_array($jourSemaine, [5, 6], true) ? 120 : 100;
        $numerateur = $prixBase * self::coefficientSaison($nuit) * $coefficientWeekend;

        return intdiv($numerateur + 5000, 10000);
    }

    /** R7 : minimum sur tout le séjour, et non uniquement sur la nuit d'arrivée. */
    public static function nuitsMinimum(string $arrivee, string $depart): int
    {
        $nuits = Dates::nuits($arrivee, $depart);
        $noelOuNouvelAn = false;
        $hauteSaison = false;

        foreach ($nuits as $nuit) {
            $moisJour = substr($nuit, 5, 5);
            if (($moisJour >= '12-24' && $moisJour <= '12-31') || $moisJour === '01-01') {
                $noelOuNouvelAn = true;
            }
            if (self::coefficientSaison($nuit) === 150) {
                $hauteSaison = true;
            }
        }

        if ($noelOuNouvelAn) {
            return 5;
        }
        return $hauteSaison ? 3 : 1;
    }

    /** R8 : pourcentage de remise selon la durée, avant comparaison avec la fidélité. */
    public static function remiseLongueDuree(int $nombreNuits): int
    {
        if ($nombreNuits >= 14) {
            return 15;
        }
        return $nombreNuits >= 7 ? 10 : 0;
    }

    /** R9 : remise de fidélité, sans effet sur un séjour qui touche la haute saison. */
    public static function remiseFidelite(
        PDO $db,
        string $email,
        string $arrivee,
        string $depart,
        string $jour
    ): int {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (self::coefficientSaison($nuit) === 150) {
                return 0;
            }
        }

        $requete = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE lower(trim(email)) = :email
               AND statut = 'CONFIRMEE'
               AND depart <= :jour"
        );
        $requete->execute([
            ':email' => strtolower(trim($email)),
            ':jour' => $jour,
        ]);
        $sejoursTermines = (int) $requete->fetchColumn();

        if ($sejoursTermines >= 5) {
            return 8;
        }
        return $sejoursTermines >= 2 ? 5 : 0;
    }

    /** R10 : choisit une seule remise ; la durée gagne en cas d'égalité. */
    public static function choisirRemise(int $remiseDuree, int $remiseFidelite): array
    {
        if ($remiseFidelite > $remiseDuree) {
            return ['type' => 'fidélité', 'pourcentage' => $remiseFidelite];
        }
        if ($remiseDuree > 0) {
            return ['type' => 'longue durée', 'pourcentage' => $remiseDuree];
        }
        return ['type' => 'aucune', 'pourcentage' => 0];
    }

    /** Arrondit la remise au plus proche ariary, avec les demis vers le haut. */
    public static function montantRemise(int $sousTotal, int $pourcentage): int
    {
        if ($sousTotal < 0 || $pourcentage < 0 || $pourcentage > 100) {
            throw new InvalidArgumentException('Le sous-total et la remise doivent être valides.');
        }
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    /** R11 : taxe non remisée, sur les sept premières nuits seulement. */
    public static function taxeSejour(int $adultes, int $nombreNuits): int
    {
        if ($adultes < 0 || $nombreNuits < 0) {
            throw new InvalidArgumentException('Le nombre d’adultes et de nuits doit être positif.');
        }
        return $adultes * min(7, $nombreNuits) * 2000;
    }

    /** R12 : 30 % du net arrondi au millier supérieur, sauf arrivée proche. */
    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        if ($net < 0 || Dates::lire($arrivee) === null || Dates::lire($jour) === null) {
            throw new InvalidArgumentException('Le net et les dates doivent être valides.');
        }
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }

        $arrondiMillier = intdiv($net * 30 + 99999, 100000) * 1000;
        return min($net, $arrondiMillier);
    }

    /** @return array{nuits:int,sous_total:int,remise_type:string,remise_pourcentage:int,remise:int,net:int,taxe:int,total:int,acompte:int,lignes:array,detail:array,reservable:bool} */
    public static function calculerDevis(PDO $db, array $demande, string $jour, int $prixBase): array
    {
        $nuits = Dates::nuits((string) $demande['arrivee'], (string) $demande['depart']);
        $detail = [];
        $sousTotal = 0;
        foreach ($nuits as $nuit) {
            $prix = self::prixNuit($prixBase, $nuit);
            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
        }

        $remiseDuree = self::remiseLongueDuree(count($nuits));
        $remiseFidelite = self::remiseFidelite(
            $db,
            (string) ($demande['email'] ?? ''),
            (string) $demande['arrivee'],
            (string) $demande['depart'],
            $jour
        );
        $choix = self::choisirRemise($remiseDuree, $remiseFidelite);
        $remise = self::montantRemise($sousTotal, $choix['pourcentage']);
        $net = $sousTotal - $remise;
        $taxe = self::taxeSejour((int) ($demande['adultes'] ?? 0), count($nuits));
        $total = $net + $taxe;
        $acompte = self::acompte($net, (string) $demande['arrivee'], $jour);

        return [
            'nuits' => count($nuits),
            'sous_total' => $sousTotal,
            'remise_type' => $choix['type'],
            'remise_pourcentage' => $choix['pourcentage'],
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
            'lignes' => [
                ['Nombre de nuits', count($nuits)],
                ['Sous-total', $sousTotal],
                ['Remise (' . $choix['type'] . ' — ' . $choix['pourcentage'] . ' %)', $remise],
                ['Net après remise', $net],
                ['Taxe de séjour (à payer sur place)', $taxe],
                ['Total', $total],
                ['Acompte à verser', $acompte],
            ],
            'detail' => $detail,
            'reservable' => true,
        ];
    }
}
