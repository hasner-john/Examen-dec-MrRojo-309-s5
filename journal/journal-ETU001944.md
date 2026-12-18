# Journal de bord individuel

**Nom et prénom :** Andrianony Hasinera John
**Numéro étudiant :** ETU001944
**Binôme avec :** Randriambololona Rindra Mananjara (ETU004200)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 10h46 | Préparation | Création initiale du squelette Flight avec Composer | `a564674` | Installation du paquet de départ | Le kit du professeur a ensuite remplacé ce squelette. |
| 2 | 18/12 11h39 | 1 | Requête de disponibilité et fermetures (R2) | `c345473` | Rasoa 14→16 occupé ; 10→14 accepté ; fermeture testée | Sept cas SQLite en mémoire passent. |
| 3 | 18/12 11h47 | 1 | Route `POST /devis` et refus du niveau 1 | `839778e` | Capacité, chevauchement, fermeture, date invalide, bungalow absent | Huit scénarios passent. |
| 4 | 18/12 11h47 | 2 | Prix saisonnier et week-end (R6) | `d7b9847` | Vanille jeudi/vendredi ; haute saison ; demi-ariary | Six prix vérifiés en entiers. |
| 5 | 18/12 11h51 | 2 | Remise de durée (R8) | `e3332fd` | 7 et 14 nuits | Six durées vérifiées. |
| 6 | 18/12 11h55 | 2 | Remise fidélité (R9) | `53b5607` | Rakoto 5 %, Faly 8 %, haute saison 0 % | Huit situations sont maintenant couvertes, dont annulé et futur. |
| 7 | 18/12 11h57 | 2 | Choix et arrondi des remises (R10) | `b84e852` | Égalité durée/fidélité ; arrondi de 0,5 Ar | Cinq choix et trois montants vérifiés. |
| 8 | 18/12 12h00 | 2 | Taxe sur les sept premières nuits (R11) | `fa959e1` | 2 adultes sur 3, 7 et 14 nuits ; 3 adultes sur 5 nuits | Cinq montants vérifiés. |
| 9 | 18/12 12h03 | 2 | Acompte arrondi et arrivée proche (R12) | `69c0a20` | Exemples A, B, D, D2, E, F, G, H ; seuil de 7 jours | Neuf acomptes vérifiés. |
| 10 | 18/12 12h08 | 2 | Intégration du calcul complet du devis | `4c37af0` | Exemples A à H et devis A via HTTP | Huit devis correspondent aux résultats attendus. |
| 11 | 18/12 12h24 | 3 | Règles et essais d’annulation (R13/R14) | `f99aff1` | `php tests/r13-r14.php` | Travail préparé avec l’aide d’un assistant IA et intégré dans le commit groupé `f99aff1`, sous mon compte. |
| 12 | 18/12 12h24 | 3 | Enregistrement sûr d’une réservation (R15) | `f99aff1` | `php tests/reservation.php` | Le contrôle, le devis et l’insertion sont faits dans la transaction ; le même commit contient aussi les routes et la démonstration de concurrence. |
| 13 | 18/12 12h24 | 3 | Routes de réservation et d’annulation, démonstration à deux connexions | `f99aff1` | `php concurrence.php`; tests de devis A–H | Le travail a été committé ensemble, pas dans trois commits séparés. Les tests du dépôt ont été relancés le 18/12 à 12h38. |
| 14 | 18/12 13h01 | Bonus | Ajouter un déclencheur SQLite contre les chevauchements | `c59afe6` | Deux insertions directes avec une nuit commune ; arrivée le jour du départ | L’insertion conflictuelle est bloquée avec `CHEVAUCHEMENT`, les périodes adjacentes passent. |
| 15 | 18/12 13h09 | Interface | Afficher le nombre de nuits sans unité monétaire | `d4285bf` | Devis Vanille du 4 au 7 février | Le formulaire renvoie HTTP 200 et affiche `3` nuits, sans « Ar ». |
| 16 | 18/12 13h16 | Livraison | Ajouter les quatre captures demandées | `707b77d` | Devis, refus d’occupation, réservation, annulation | Captures prises sur les réponses HTTP réelles avec Edge en français ; la réservation de démonstration a été annulée et les lignes de test retirées de la base locale. |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `19f557f`, `a002059` | J’ai relu les dates strictes et le calcul des places. La date invalide s’arrête avant les autres règles, et deux enfants occupent une place. | Aucun changement nécessaire après les tests ciblés. |
| 2 | `9861953`, `770b7d1` | R5/R7 parcourent bien les dates frontières et toutes les nuits ; les dates de départ ne sont pas comptées. | Tests de saison et séjour minimum rejoués, aucune correction nécessaire. |
| 3 | `f99aff1` | J’ai relu R13/R14 : les seuils de pénalité doublent si la nuit d’arrivée est en haute saison, et l’annulation conserve la réservation en passant son statut à `ANNULEE`. | Les cas de seuil et de refus sont couverts ; aucune correction nécessaire. |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `ed31adc` |
| 2 | `niveau-2` | `c23542f` |
| 3 | `niveau-3` | `72019d4` |
