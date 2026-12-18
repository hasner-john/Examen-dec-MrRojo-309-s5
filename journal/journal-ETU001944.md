# Journal de bord individuel

**Nom et prénom :** Andrianony Hasinera John
**Numéro étudiant :** ETU001944
**Binôme avec :** Randirambololona Rindra Mananjara (ETU004200)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 10h46 | Préparation | Création initiale du squelette Flight avec Composer | `a564674` | Installation du paquet de départ | Le squelette fourni ensuite par le professeur devient la base du projet. |
| 2 | 18/12 11h39 | 1 | Requête de disponibilité et gestion des fermetures (R2) | `c345473` | Rasoa 14→16 occupé ; 10→14 accepté ; fermeture de Vanille testée | Sept cas de disponibilité passent sur SQLite en mémoire. |
| 3 | 18/12 11h47 | 1 | Route `POST /devis` et refus du niveau 1 | `839778e` | Jeux de capacité, chevauchement, fermeture, date invalide et bungalow absent | Huit scénarios passent avec une base SQLite en mémoire. |
| 4 | 18/12 11h47 | 2 | Calcul du prix avec saison, week-end et arrondi (R6) | `d7b9847` | Vanille jeudi/vendredi ; nuit haute saison ; demi-ariary arrondi | Six montants passent en arithmétique entière. |

| 5 | 18/12 11h51 | 2 | Remise de longue durée (R8) | `e3332fd` | Seuils de 7 et 14 nuits | Six durées vérifiées. |
| 6 | 18/12 11h55 | 2 | Remise fidélité et séjours terminés (R9) | à noter après commit | Rakoto 5 %, Faly 8 %, inconnu 0 %, haute saison 0 % | Six situations vérifiées sur SQLite en mémoire. |

| 5 | 18/12 11h51 | 2 | Remise de longue durée (R8) | `e3332fd` | Seuils de 7 et 14 nuits | Six durées vérifiées. |
| 6 | 18/12 11h55 | 2 | Remise fidélité (R9) | `53b5607` | Historique normalisé, séjours confirmés terminés, haute saison exclue | Huit situations ont été vérifiées après les cas annulé et futur. |
| 7 | 18/12 11h57 | 2 | Choix et arrondi des remises (R10) | à noter après commit | Fidélité supérieure, égalité et arrondi de 0,5 Ar | Cinq choix et trois montants vérifiés. |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `19f557f`, `a002059` | J’ai relu les dates strictes et le calcul des places. La date invalide s’arrête avant les autres règles, et deux enfants occupent une place. | Aucun changement nécessaire après les tests ciblés. |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `ed31adc` |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
