# Plan — finalisation de la marche 1 du chat Yoru

## Périmètre

Finaliser uniquement le chat conversationnel de la marche 1 : persistance des conversations, historique envoyé au modèle, streaming réel, interface fidèle à la maquette, sécurité, authentification et tests nécessaires.

## Éléments existants à conserver

- `app/Actions/StreamYoruResponse.php` conserve l’enregistrement du message utilisateur, le streaming de Yoru et l’enregistrement de la réponse complète dans `then()`.
- `app/Ai/Agents/Yoru.php` conserve intégralement sa personnalité.
- `config/yoru.php` conserve `openrouter` et `openai/gpt-6-luna`.
- Les modèles `Conversation` et `Message` conservent leurs relations et leurs attributs remplissables.
- La base projective reste celle de Laravel 13 / Inertia 3 / Vue 3 / Laravel AI 1.7.

## Backend

1. Ajouter une Form Request `SendChatMessageRequest` pour valider `question` : chaîne, obligatoire, non vide et longueur maximale raisonnable, avec messages en français.
2. Ajouter `ChatController` avec les actions : page index (création ou sélection d’une conversation), affichage d’une conversation autorisée, création d’une conversation autorisée, envoi de message en streaming.
3. Ajouter une `ConversationPolicy` autorisant uniquement l’utilisateur propriétaire pour consulter, mettre à jour et supprimer une conversation. Passer chaque accès parent/messagerie par `Gate::authorize()`.
4. Ajouter les routes du chat sous le middleware `auth`, sans `verified`.
5. Préserver les routes Fortify existantes mais supprimer l’obligation de vérification pour le chat.

## Historique Laravel AI

1. Avant d’ajouter la question courante, récupérer uniquement les messages de la conversation courante, ordonnés chronologiquement.
2. Convertir ces messages en instances `Laravel\Ai\Messages\Message`.
3. Utiliser l’API officielle `Yoru::make()->withMessages($historique)->stream($question, provider: ..., model: ...)`.
4. Ne pas utiliser `RemembersConversations` ni de stockage SDK séparé.
5. Ne pas inclure la nouvelle question dans l’historique afin d’éviter son double enregistrement/transmission : elle reste enregistrée une fois puis est passée uniquement comme prompt courant.
6. Conserver l’enregistrement de la réponse complète dans le callback `then()`.

## Streaming Vue

1. Vérifier et installer uniquement `@laravel/stream-vue` si compatible avec les versions réellement installées.
2. Créer `resources/js/pages/Chat.vue` en JavaScript `<script setup>` sans TypeScript.
3. Utiliser `useStream` pour les fragments SSE réels, empêcher les doubles envois, gérer la génération, les erreurs et le défilement automatique.
4. Afficher les conversations propres à l’utilisateur avec des liens Inertia, sans données fictives.
5. Utiliser Wayfinder pour les formulaires et les URLs.

## Interface

1. Reprendre la structure visuelle de `docs/maquettes/chat.html` : fond `#07080F`, sidebar `#111629`, bordures `#2A1F42`, accent `#9B7EDE`, texte `#F4F6FF`.
2. Conserver uniquement Assistant, les conversations récentes et la zone de chat ; ne pas ajouter de bibliothèque mentale fictive ni de modèle sélecteur.
3. Ajouter une adaptation mobile avec menu latéral et zone de saisie fixe.

## Markdown sécurisé

1. Installer `marked` et `dompurify` avec leurs types si nécessaire, après vérification de compatibilité.
2. Interdire tout HTML arbitraire, convertir uniquement le Markdown, puis assainir le HTML résultant.
3. Autoriser les éléments utiles : titres, paragraphes, listes, tableaux, liens et blocs de code.
4. Bloquer les scripts, événements, URL `javascript:` et toutes les images.
5. Ne jamais utiliser `v-html` avec du contenu non assaini.

## Authentification

1. Retirer `Features::emailVerification()` et le contrat `MustVerifyEmail` si nécessaire pour que l’inscription ouvre immédiatement le chat.
2. Rediriger le contrat Fortify de connexion et d’inscription vers la route `chat.index`.
3. Conserver la déconnexion et les fonctions de compte existantes sans étendre l’email verification.
4. Ajouter ou ajuster les tests existants pour les nouvelles redirections.

## Tests

Ajouter les tests feature et action nécessaires pour couvrir : accès auth/non-auth, isolation propriétaire, validation, persistance utilisateur/réponse, historique complet, exclusion des autres conversations, redirections inscription/connexion et neutralisation Markdown.

## Vérifications

Exécuter les commandes demandées : `composer test`, `npm run check`, `npm run types:check`, `npm run build`, plus une vérification des migrations sans destruction des données.

## Arrêt après le plan

Ce fichier est remis à l’étudiant pour lecture. Aucune modification de code n’est effectuée dans cette étape.
