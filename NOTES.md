# Notes du binôme

**Binôme :** Randirambololona Rindra Mananjara (A) et Andrianony Hasinera John (B)
**Groupe / classe :** Groupe B, S5 Info P18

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
- `Reservation` reprend les contrôles et insère la réservation sous `BEGIN IMMEDIATE`, dans la même transaction.
- `Annulation` applique le palier selon la date d'arrivée, met à jour le statut et conserve les montants d'annulation.
- `ProchaineDisponibilite` parcourt les dates d'arrivée possibles et réutilise le contrôle SQL des conflits sur un horizon d'un an.
- `bonus-declencheur.sql` ajoute une protection SQLite contre l'insertion directe d'une réservation confirmée qui chevauche une autre.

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
| 11 | R13/R14 | Arrivée le 15 juillet, annulation 13 jours avant | Pénalité de 70 % : l'arrivée est en haute saison et le seuil de 4 jours est doublé | `tests/r13-r14.php` |
| 12 | R15 | Deux connexions vérifient simultanément le même bungalow | La seconde est bloquée par le verrou, puis voit le séjour confirmé | `concurrence.php` |
| 13 | Bonus A | Recherche de deux nuits à Ylang pendant les séjours de janvier | La première arrivée libre est le 16 janvier, le jour du départ de Rasoa | `tests/prochaine-disponibilite.php` |
| 14 | Bonus B | Insertion SQL directe d'un séjour chevauchant | Le déclencheur renvoie `CHEVAUCHEMENT`; les dates adjacentes restent acceptées | `tests/bonus-declencheur.php` |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus | 0 % | 0 % à partir de 28 jours |
| 7 à 13 jours | 30 % | 30 % de 14 à 27 jours |
| 2 à 6 jours | 70 % | 70 % de 4 à 13 jours |
| 0 ou 1 jour, ou arrivée dépassée | 100 % | 100 % de 0 à 3 jours |

## Réponses aux questions

1. Deux périodes se chevauchent si `arrivee1 < depart2` et `arrivee2 < depart1`. Le jour du départ n’étant pas une nuit, une arrivée ce jour-là ne bloque pas le nouveau séjour.
2. Une famille part le matin et les nouveaux clients arrivent le même jour après le ménage : cela permet de louer la nuit suivante sans intervalle artificiel.
3. « Non cumulable » signifie que plusieurs remises sont possibles mais qu’une seule est choisie (la plus forte). « Non applicable » signifie qu’une règle ne donne aucune remise : en haute saison, R9 interdit la fidélité avant même la comparaison de R10.
4. La taxe porte sur les sept premières nuits : `2 adultes × 2 000 Ar × 7 = 28 000 Ar`. Elle ne dépend pas du nombre total de nuits au-delà de sept.
5. R14 double les seuils si la nuit d'arrivée est en haute saison. À 13 jours, une arrivée le 14 juillet reste au palier 7–13 (30 %), tandis qu'une arrivée le 15 juillet est au palier haute saison 4–13 (70 %).
6. Un `DELETE` ferait perdre la trace du séjour et des sommes déjà versées, ainsi que la date et le motif financier de son annulation. Le statut `ANNULEE` garde cette information pour le suivi de la gérante.
7. Sans transaction, A et B peuvent chacun lire « libre », puis insérer le même séjour. `BEGIN IMMEDIATE` prend le verrou d'écriture avant le contrôle : B attend ou reçoit un refus de verrou; après le commit de A, son contrôle voit le bungalow occupé.

## Réponse au bonus

Le déclencheur ne rend pas `BEGIN IMMEDIATE` inutile. Il bloque aussi les insertions directes qui contournent l'application, tandis que la transaction garde le contrôle de disponibilité et l'insertion ensemble et permet à l'application de traiter le refus proprement.

## Bogue le plus instructif

Le premier essai de frontière du séjour minimal attendait une nuit minimum du 23 au 24 décembre. Le test prenait le 24 comme seule date pertinente, alors que la nuit du 23 est déjà en haute saison. Le code parcourt les nuits réellement incluses et renvoie donc le minimum de trois nuits. Nous avons corrigé l'attente du test après vérification des bornes R5/R7, puis relancé `tests/r7.php`.
