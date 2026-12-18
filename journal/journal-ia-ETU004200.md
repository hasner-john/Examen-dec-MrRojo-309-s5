# Journal d'usage de l'IA individuel

**Nom et prénom :** Randriambololona Rindra Mananjara
**Numéro étudiant :** ETU004200
**Binôme avec :** Andrianony Hasinera John (ETU001944)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h37–11h52 | Copilote dans VS Code — Auto Select | Revoir la validation des dates, de la capacité et du séjour minimal, et m’aider à suivre les erreurs dans les essais. | Les propositions ont été comparées aux règles du sujet et corrigées pour tenir compte des frontières de nuits. | Ajout des contrôles de dates, de capacité, de durée et des tests ciblés. | Relecture des dates impossibles, des places occupées par les enfants et des nuits incluses dans le séjour. |  |
| 2 | 11h56–12h08 | Copilote dans VS Code — Auto Select | Relire les remises, la taxe, l’acompte et le devis complet pour repérer les erreurs de seuil. | Les calculs ont été vérifiés avec les valeurs attendues, puis les remarques ont été intégrées aux notes. | Relecture des règles R8–R12 et ajout des explications utiles dans `NOTES.md`. | Vérification des seuils de remises, du plafond de taxe, de l’acompte et des exemples A–H. |  |
| 3 | 12h38–12h55 | Copilote dans VS Code — Auto Select | Revoir les essais d’annulation et les erreurs possibles après une annulation ou une nouvelle réservation. | Les cas complémentaires ont été ajoutés après comparaison avec les règles R13–R15. | Relecture de l’annulation, ajout du refus d’une seconde annulation et du cas de réservation après libération. | Vérification des seuils d’annulation et du fait que les dates libérées peuvent être réservées à nouveau. |  |
| 4 | 13h05 | Copilote dans VS Code — Auto Select | Vérifier la recherche de la prochaine période libre et ses cas limites. | La proposition a été adaptée pour réutiliser la vérification de disponibilité existante. | Ajout du service, de la route, du formulaire et des essais du bonus A. | Vérification d’une arrivée disponible, de l’absence de résultat et des saisies invalides. |  |
## Bilan personnel (trois à cinq lignes)

1. En relisant la capture du devis, j’ai repéré que le nombre de nuits affichait « Ar », alors que ce n’est pas un montant. Le test de la page m’a permis de confirmer le problème.
2. J’ai mieux compris comment les règles d’annulation dépendent de la date d’arrivée et de la saison.
3. Pour R13–R14, une réservation ne peut être annulée que si elle est encore confirmée et si la demande respecte le délai prévu.
## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
