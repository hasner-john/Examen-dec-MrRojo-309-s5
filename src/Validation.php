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
}
