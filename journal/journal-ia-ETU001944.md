# Journal d'usage de l'IA individuel

**Nom et prénom :** Andrianony Hasinera John
**Numéro étudiant :** ETU001944
**Binôme avec :** Randriambololona Rindra Mananjara (ETU004200)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 10h46–11h47 | Copilote dans VS Code — Auto Select | M’aider à mettre en place le projet et à relier les contrôles de disponibilité au formulaire. | Les propositions ont été adaptées au kit du professeur et aux règles de périodes qui se chevauchent. | Intégration des classes de validation et de disponibilité, puis de la route de devis. | Relecture des dates, capacités, fermetures et périodes adjacentes ; scénarios ciblés et essais HTTP. |  |
| 2 | 11h47–12h08 | Copilote dans VS Code — Auto Select | Revoir les calculs de tarification et les résultats du devis pour repérer les erreurs de bornes ou d’arrondi. | Les calculs ont été comparés aux règles et exemples du sujet, puis ajustés au besoin. | Intégration des saisons, remises, taxe, acompte et affichage détaillé du devis. | Vérification des frontières de saison et de remise, des arrondis et des exemples A–H. |  |
| 3 | 12h07–12h15 | Copilote dans VS Code — Auto Select | Revoir les règles d’annulation et la réservation transactionnelle, puis aider à suivre les erreurs dans les essais. | Les suggestions ont été comparées à R13–R15 et adaptées aux seuils saisonniers et à la concurrence. | Ajout des routes, de l’annulation logique, de la transaction et du script de concurrence. | Relecture des cas d’annulation, du refus d’une seconde réservation et du scénario à deux connexions. |  |
| 4 | 13h01–13h16 | Copilote dans VS Code — Auto Select | Vérifier les bonus et corriger les problèmes repérés pendant la vérification de l’interface. | Les propositions ont été adaptées pour le déclencheur SQL et la présentation des résultats. | Ajout du déclencheur, correction de l’unité du nombre de nuits et préparation des captures. | Vérification des chevauchements directs, des dates adjacentes et des quatre parcours visibles. |  |
## Bilan personnel (trois à cinq lignes)

1. Sur la capture du devis, le nombre de nuits apparaissait avec « Ar ». En regardant la réponse du formulaire, on a vu que la vue appliquait le format monétaire à cette valeur ; je l’ai corrigée.
2. J’ai mieux compris pourquoi le contrôle des dates et l’insertion d’une réservation doivent être faits dans la même transaction.
3. Pour R15, le verrou `BEGIN IMMEDIATE` permet de vérifier la disponibilité avant l’insertion et d’éviter qu’une autre réservation prenne les mêmes dates entre-temps.
## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
