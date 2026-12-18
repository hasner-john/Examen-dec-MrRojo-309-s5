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

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible (2027-02-30) | Refus immédiat, sans autres erreurs | `tests/r1.php` |
| 2 | R2 | Arrivée le jour du départ précédent | Acceptée, les périodes sont semi-ouvertes | `tests/r2.php` |
| 3 | R3/R4 | Vanille, 2 adultes et 5 enfants | Refus, 5 places calculées pour une capacité de 4 | `tests/r3-r4.php` |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
