# Navigation et gestion des conversations

## Périmètre

Ajouter la navigation des pages dans un en-tête commun avec le menu du compte. Réserver la barre latérale aux discussions et permettre de supprimer une conversation. Conserver le plan [mémoire et instructions](marche-2-memoire.md) pour « Mes instructions ».

## Navigation

1. Reprendre les éléments visuels existants de Yoru dans un en-tête partagé par le chat et la page « Mes instructions ».
2. Placer les liens des pages disponibles dans l’en-tête. Identifier la page active et afficher l’avatar du compte comme bouton d’ouverture d’un menu accessible au clavier.
3. Garder dans la barre latérale du chat le bouton de nouvelle discussion et les conversations récentes. Adapter l’ouverture de la barre latérale sur mobile.
4. Utiliser les liens et formulaires Inertia avec les routes Wayfinder.

## Menu du compte

- Afficher l’avatar et le nom du compte, avec des initiales si aucune image n’est disponible.
- Proposer « Paramètres » avec les accès aux informations du compte, à la langue, au thème et aux instructions de Yoru.
- Réutiliser les pages de profil et d’apparence existantes. Prévoir le choix de langue dans le plan des réglages, à définir avant son implémentation.
- Placer « Déconnexion » dans le menu, avec le formulaire Inertia correspondant.
- Garder le menu utilisable sur ordinateur et mobile.

## Suppression

1. Ajouter une action de suppression de conversation à partir de la policy existante et une route dédiée. Vérifier le traitement des messages liés dans la migration existante avant de choisir la suppression en cascade.
2. Ajouter un bouton dans chaque ligne de discussion et demander confirmation avant la suppression. Utiliser un formulaire Inertia pour envoyer la demande.
3. Après suppression, revenir au chat si la discussion affichée a été supprimée. Sinon, rester dans la discussion courante et actualiser la liste.

## Vérification

- Couvrir le parcours de suppression et le devenir des messages liés avec les tests du projet.
- Vérifier la navigation entre le chat, les instructions et le profil, ainsi que l’état actif des liens.
- Vérifier dans le navigateur la navigation mobile, le menu du compte et la confirmation de suppression.
- Exécuter `composer test` et les vérifications frontend après réalisation.

## Arrêt

Attendre la relecture de ce plan avant de modifier la navigation et la suppression.
