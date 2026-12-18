<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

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
}
