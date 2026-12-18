<?php
declare(strict_types=1);

namespace Bungalows;

/** Contrôles de cohérence d'une demande de séjour. */
final class Validation
{
    /**
     * R1 : vérifie le format réel des dates, l'arrivée par rapport au jour simulé
     * et l'ordre des bornes. Les dates invalides arrêtent les autres contrôles.
     *
     * @return list<string>
     */
    public static function dates(array $demande, string $jour): array
    {
        $arriveeTexte = (string) ($demande['arrivee'] ?? '');
        $departTexte = (string) ($demande['depart'] ?? '');
        $arrivee = Dates::lire($arriveeTexte);
        $depart = Dates::lire($departTexte);
        $aujourdhui = Dates::lire($jour);

        if ($arrivee === null || $depart === null || $aujourdhui === null) {
            return ['Les dates doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        $erreurs = [];
        if ($arriveeTexte < $jour) {
            $erreurs[] = 'La date d’arrivée ne peut pas être dans le passé.';
        }
        if ($departTexte <= $arriveeTexte) {
            $erreurs[] = 'Le départ doit être après l’arrivée.';
        }

        return $erreurs;
    }

    /**
     * R3/R4 : contrôle les occupants et la durée, après validation des dates.
     *
     * @return list<string>
     */
    public static function capaciteEtDuree(array $demande, int $capacite): array
    {
        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);
        $erreurs = [];

        if ($adultes < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }
        if ($enfants < 0) {
            $erreurs[] = 'Le nombre d’enfants ne peut pas être négatif.';
        }

        $nuits = Dates::ecartJours((string) $demande['arrivee'], (string) $demande['depart']);
        if ($nuits > 30) {
            $erreurs[] = 'Un séjour ne peut pas dépasser 30 nuits.';
        }

        if ($enfants >= 0 && $adultes + intdiv($enfants + 1, 2) > $capacite) {
            $erreurs[] = 'La capacité du bungalow est dépassée.';
        }

        return $erreurs;
    }
}
