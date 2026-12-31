# Marche 2 · Mémoire et instructions de Yoru

## État actuel

- `StreamYoruResponse` récupère déjà les messages de la conversation et les transmet à Yoru avant la question courante. La relation `Conversation::messages()` les ordonne par identifiant.
- La réponse complète est enregistrée à la fin du flux. Des tests existent pour la persistance et la construction de l’historique, mais ils ne démontrent pas encore deux échanges successifs auprès du faux modèle.
- `Yoru::instructions()` contient la personnalité permanente. Aucune page « Mes instructions » ni préférence utilisateur correspondante n’existe actuellement.

## Preuve avant réalisation

1. Écrire un test Pest avec `Yoru::fake()` qui effectue deux envois successifs dans la même conversation. Vérifier dans le deuxième prompt capturé que les messages précédents contiennent, dans l’ordre et avec leurs rôles, la première question et la réponse du faux modèle. Vérifier que la deuxième question est le prompt courant et ne figure pas deux fois dans l’historique.
2. Écrire un second test avec le faux modèle et deux utilisateurs ayant des instructions distinctes. Vérifier que les consignes envoyées pour la conversation du premier contiennent la personnalité permanente et ses instructions, sans les instructions du second. Vérifier aussi le cas inverse.
3. Exécuter uniquement ces deux tests avant toute implémentation. Communiquer leur sortie d’échec exacte. Si un test réussit déjà, conserver sa sortie réelle et expliquer ce qu’il démontre, sans provoquer artificiellement un échec.

## Réalisation après validation du plan

1. Conserver l’historique existant si la première preuve passe. Sinon, corriger l’ordre ou la transmission au SDK dans `StreamYoruResponse`, sans dupliquer la question courante ni mélanger les conversations.
2. Ajouter un champ facultatif `assistant_instructions` sur l’utilisateur par migration. Fournir à l’agent les instructions de l’utilisateur propriétaire de la conversation et les ajouter à la consigne permanente de Yoru. Sans texte enregistré, conserver la consigne permanente seule.
3. Ajouter une page « Mes instructions » accessible depuis le menu du chat. Utiliser une page Vue en JavaScript avec `<script setup>`, un formulaire Inertia `<Form>` et les routes Wayfinder. Afficher le texte enregistré, une indication de limite et les erreurs en français.
4. Ajouter les routes authentifiées et un contrôleur pour consulter et enregistrer les instructions du seul utilisateur connecté. Valider le texte dans une Form Request, facultatif et limité à 500 caractères. Appliquer la policy et `Gate::authorize()` pour la modification. Ne transmettre à la page que la valeur nécessaire.
5. Ajouter les vérifications de la page, de l’enregistrement, de la limite et de l’effacement. Vérifier qu’une nouvelle conversation utilise les instructions enregistrées et que leur modification s’applique au prochain envoi.

## Vérification finale

- Relancer les deux preuves puis `composer test`. Vérifier les contrôles frontend habituels si la page est ajoutée.
- Dans le navigateur, ouvrir « Mes instructions » depuis le chat, enregistrer puis effacer un texte, vérifier la limite de 500 caractères et poursuivre une conversation avec une question liée à la précédente.
- Aucun appel au vrai modèle dans les tests. Aucun changement de `routes/console.php`, de dépendances ou de déploiement.

## Arrêt

Ce document est le seul livrable de cette étape. Attendre la relecture de l’étudiant avant d’écrire les tests et de réaliser la fonctionnalité.
