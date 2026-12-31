# Marche 2 · Coût des messages et conversations (O9)

## État actuel

Le modèle et la réflexion sont enregistrés à la fin du flux. Les jetons et les coûts ne sont pas encore enregistrés ni affichés.

## Preuves préparées

`tests/Feature/MessageCostTest.php` décrit le calcul pour Qwen 3.7 Flash et la somme des coûts des réponses. Le premier exemple vaut `(1 000 × 0,03 + 500 × 0,13) / 1 000 000 = 0,000095 $`. Le second additionne 0,000095 $ et 0,000190 $.

Les deux tentatives de lancement ont échoué au chargement de `vendor/autoload.php`. Les assertions n’ont donc pas encore été exécutées. Résoudre ce blocage et obtenir les échecs des assertions avant de commencer l’implémentation.

## Réalisation après validation

1. Ajouter les tarifs d’entrée et de sortie par million dans `config/yoru.php`, à côté des modèles. Vérifier les tarifs des autres modèles auprès du fournisseur. Le tarif standard retenu pour l’exemple Qwen est de 0,03 $ en entrée et 0,13 $ en sortie, selon [OpenRouter](https://openrouter.ai/qwen/qwen3.7-flash). Les tarifs peuvent varier selon le fournisseur et le cache.
2. Ajouter une action `CalculateMessageCost` qui calcule le coût à partir du modèle et des deux nombres de jetons. Prévoir une précision suffisante pour conserver les fractions de centime et éviter de sommer des montants déjà arrondis pour l’affichage.
3. Ajouter une migration pour les nombres de jetons et le coût des messages. Garder les anciennes réponses sans mesure identifiables. À la fin du flux, enregistrer les valeurs de `usage->inputTokens` et `usage->outputTokens` du SDK avec la réponse et son coût calculé.
4. Ajouter `total_cost` à la conversation en additionnant les coûts de ses réponses. Transmettre les champs nécessaires explicitement à la page, avec le total de la conversation.
5. Afficher sous chaque réponse le modèle, les jetons d’entrée et de sortie et le coût en dollars à six décimales. Afficher le total en tête de conversation avec la même précision. Actualiser les valeurs après la fin du flux et à la recharge. Indiquer les mesures indisponibles pour les anciennes réponses.
6. Faire passer les deux preuves, compléter les tests du faux fournisseur et de la restitution après recharge, puis lancer `composer test` et les vérifications frontend.

## Vérification dans le navigateur

Envoyer plusieurs questions, vérifier les détails de chaque réponse et le total, puis recharger la conversation. Vérifier aussi l’affichage d’une ancienne réponse sans mesure.

## Arrêt

Attendre la validation du plan et la résolution du blocage des tests avant de modifier la fonctionnalité.
