# Journal de bord individuel

**Nom et prénom :** Randirambololona Rindra Mananjara
**Numéro étudiant :** ETU004200
**Binôme avec :** Andrianony Hasinera John (ETU001944)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h28 | Préparation | Mise à la racine du projet fourni et création des journaux par ETU | `5396429` | Installation Composer terminée ; organisation des chemins vérifiée | Le modèle du professeur est conservé et les exemples restent dans `sujet/exemples-journaux`. |
| 2 | 18/12 11h37 | 1 | Contrôle des dates (R1) | `19f557f` | 10→13 février 2027 accepté ; 30 février, date passée et départ égal refusés | Le test CLI passe sur quatre cas. |
| 3 | 18/12 11h40 | 1 | Capacité, adulte et durée maximale (R3, R4) | `a002059` | Ylang 2/1 refusé ; Vanille 2/4 accepté ; 30 nuits accepté et 31 refusé | Six cas ciblés passent. |
| 4 | 18/12 11h46 | 2 | Coefficients de saison (R5) | `9861953` | 12 dates frontières, du 5 janvier au 15 décembre | Les limites incluses sont testées séparément. |

| 5 | 18/12 11h49 | 2 | Durée minimale selon toutes les nuits (R7) | `770b7d1` | Noël, Nouvel An, première et dernière nuits de haute saison | Neuf périodes vérifiées ; le jour de départ est exclu. |
| 6 | 18/12 12h38 | 3 | Relecture croisée de l’annulation et de la réservation sûre (R13–R15) | `f99aff1` | Seuils selon la saison d’arrivée, mise à jour logique, verrou `BEGIN IMMEDIATE` et refus d’une seconde réservation | Relecture faite par Rindra selon confirmation du binôme ; aucun changement de code signalé. |
| 7 | 18/12 12h50 | 3 | Ajouter le refus d’une seconde annulation aux essais R13/R14 | `d91a32b` | Annulation de Rakoto deux fois de suite | La seconde tentative est refusée et la réservation annulée ne bloque plus les dates. |
| 8 | 18/12 12h55 | 3 | Vérifier qu’un bungalow libéré après annulation peut être réservé à nouveau | `72019d4` | Annuler Rakoto, puis soumettre les mêmes dates à un nouveau client | Le service accepte la nouvelle réservation après l’annulation. |
| 9 | 18/12 13h05 | Bonus | Rechercher la prochaine période libre sur un horizon d’un an | hash à ajouter au prochain commit | Ylang, deux nuits à partir du 10 janvier 2027 | La recherche trouve le 16 janvier, après le départ de Rasoa. |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `c345473`, `839778e` | Relecture de R9/R10 : seuls les séjours confirmés terminés comptent ; une seule remise est retenue et la durée gagne à égalité. | Aucun changement demandé. |
| 2 | `e3332fd`, `53b5607`, `b84e852`, `fa959e1`, `69c0a20`, `4c37af0` | Relecture R8–R12 et du devis complet : une remise retenue, taxe sur 7 nuits, acompte au seuil exact, résultats A–H conformes. | Les tests de tarification et les huit exemples repassent sans correction nécessaire. |
| 3 | `f99aff1` | Vérification de l’annulation et de la réservation transactionnelle (R13–R15), y compris le refus de concurrence. | Aucun changement demandé. |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `ed31adc` |
| 2 | `niveau-2` | `c23542f` |
| 3 | `niveau-3` | `72019d4` |
