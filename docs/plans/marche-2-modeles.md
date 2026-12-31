# Marche 2 · Choix du modèle et réflexion (O8)

## État actuel

`config/yoru.php` définit un seul modèle. Le flux transmet uniquement les fragments de texte et conserve uniquement le contenu de la réponse. Le SDK expose les événements `ReasoningDelta` et la propriété `reasoning` de la réponse finale.

## Preuves avant réalisation

Les trois tests de `ChatModelSelectionTest.php` utilisent le faux fournisseur. Ils échouent actuellement sur le modèle transmis, l’absence de validation et l’absence de réflexion enregistrée.

## Réalisation après validation

1. Définir dans `config/yoru.php` les identifiants `deepseek/deepseek-v4.1-flash-1017`, `openai/gpt-6-luna` et `qwen/qwen3.7-flash`, leurs noms lisibles et un modèle par défaut.
2. Valider le champ `model` dans `SendChatMessageRequest` avec la liste de configuration et un message d’erreur français. Transmettre le modèle validé à `StreamYoruResponse`, puis au SDK.
3. Ajouter par migration des colonnes facultatives `model` et `reasoning` aux messages. Enregistrer ces valeurs sur la réponse de l’assistant à la fin du flux. Conserver la compatibilité avec les anciens messages.
4. Adapter le protocole du flux et son lecteur pour distinguer les fragments de réflexion des fragments de réponse, tout en conservant la gestion des erreurs et de l’identifiant de conversation. Afficher uniquement la réflexion explicitement fournie par le fournisseur, si elle existe.
5. Transmettre à la page les options et les champs nécessaires de chaque message. Ajouter le menu de sélection et envoyer sa valeur avec chaque question. Afficher la réflexion dans un bloc replié « Réflexion » au-dessus de la réponse, pendant le flux et après rechargement.
6. Vérifier les trois preuves, ajouter les vérifications du flux et de la restitution après rechargement, puis lancer `composer test` et les vérifications frontend adaptées.

## Vérification dans le navigateur

Choisir chaque modèle, envoyer une question et vérifier que le choix est transmis. Avec un modèle qui fournit une réflexion, ouvrir et refermer le bloc pendant la réponse puis après rechargement. Vérifier aussi une réponse sans réflexion.

## Arrêt

Attendre la validation de ce plan avant de modifier la fonctionnalité.
