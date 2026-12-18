# Notes du binôme

**Binôme :** Randirambololona Rindra Mananjara (A) et Andrianony Hasinera John (B)
**Groupe / classe :** À renseigner

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe et acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

- `Base` ouvre la base SQLite ou une base mémoire pour les essais.
- `Dates` lit et manipule les dates ISO et énumère les nuits.
- `Validation` vérifie les dates, la capacité, les adultes et la durée.
- `Disponibilite` compte en une requête SQL les réservations confirmées et les fermetures en conflit.
- `EvaluationDemande` orchestre les règles de validité, capacité, durée minimale et disponibilité avant de transmettre le devis à la vue.
- `Tarification` calcule les saisons, prix par nuit, remises, taxe, acompte et devis complet.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible (2027-02-30) | Refus immédiat, sans autres erreurs | `tests/r1.php` |
| 2 | R2 | Arrivée le jour du départ précédent | Acceptée, les périodes sont semi-ouvertes | `tests/r2.php` |
| 3 | R3/R4 | Vanille, 2 adultes et 5 enfants | Refus, 5 places calculées pour une capacité de 4 | `tests/r3-r4.php` |
| 4 | R2 | Ylang 10→14 janvier, puis arrivée le 14 | Acceptée : les nuits ne se chevauchent pas | `tests/r2.php` et POST HTTP |
| 5 | R1 | 30 février avec 0 adulte | Seule l’erreur de date s’affiche | `tests/niveau1.php` et POST HTTP |
| 6 | R7 | Séjour du 14 au 16 juillet | Refus : 2 nuits, minimum 3 car la nuit du 15 est haute saison | `tests/r7.php` |
| 7 | R8 | 6, 7, 13 et 14 nuits | Aucune remise à 6, 10 % dès 7, puis 15 % dès 14 | `tests/r8.php` |
| 8 | R9 | Un séjour confirmé terminé et un annulé | Seul le séjour confirmé compte pour la fidélité | `tests/r9.php` |
| 9 | R11 | Deux adultes sur un séjour de 14 nuits | Taxe limitée à 7 nuits, soit 28 000 Ar | `tests/r11.php` |
| 10 | R12 | Arrivée dans 4 jours ; puis exactement 7 jours | Net entier à 4 jours ; 30 % arrondi au millier à 7 jours | `tests/r12.php` |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux périodes se chevauchent si `arrivee1 < depart2` et `arrivee2 < depart1`. Le jour du départ n’étant pas une nuit, une arrivée ce jour-là ne bloque pas le nouveau séjour.
2. Une famille part le matin et les nouveaux clients arrivent le même jour après le ménage : cela permet de louer la nuit suivante sans intervalle artificiel.
3. « Non cumulable » signifie que plusieurs remises sont possibles mais qu’une seule est choisie (la plus forte). « Non applicable » signifie qu’une règle ne donne aucune remise : en haute saison, R9 interdit la fidélité avant même la comparaison de R10.
4. La taxe porte sur les sept premières nuits : `2 adultes × 2 000 Ar × 7 = 28 000 Ar`. Elle ne dépend pas du nombre total de nuits au-delà de sept.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
