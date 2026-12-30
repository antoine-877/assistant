# Marche 1 · Chat avec réponse en direct

## Plan

1. Prévoir deux tables du projet, `conversations` et `messages`. Enregistrer la question de l’utilisateur connecté dans sa conversation.
2. Afficher la réponse progressivement avec `stream()`. Enregistrer le message de Yoru dans `then()`, à la fin du flux.
3. Prévoir une policy pour les conversations et leurs messages. Une demande d’un autre utilisateur reçoit une réponse 403.
4. Afficher le Markdown en HTML nettoyé, sans exécution de scripts ni affichage d’images.
5. Placer dans une classe agent la personnalité de Yoru décrite dans `docs/analyse.md` : une renarde mythologique à neuf queues, calme, bienveillante, patiente et légèrement taquine.

## Précisions

- Utiliser OpenRouter avec `openai/gpt-6-luna` comme modèle par défaut, défini en configuration.
- Conserver tous les messages de chaque conversation en base de données.
- Transmettre à Yoru l'historique de la conversation active ainsi que la nouvelle question.
- Utiliser cet historique comme contexte pour produire les réponses suivantes.
- Isoler strictement le contexte de chaque conversation et de chaque utilisateur.
- Lire le flux dans Vue avec `useStream` de `@laravel/stream-vue`, indiqué dans la [documentation Laravel](https://laravel.com/php/docs/responses).
- Retirer la confirmation de l’adresse e-mail à l’inscription.
- Après inscription ou connexion, arriver sur le chat plutôt que sur le tableau de bord.

La [maquette du chat](../maquettes/chat.html) sert de référence visuelle pour la palette nocturne, la barre latérale, le fil des messages et le champ d’envoi.
