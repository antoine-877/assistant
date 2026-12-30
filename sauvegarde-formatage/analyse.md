# Partie 1 · L'analyse

## Le produit en quatre lignes

- **Pour qui** Les étudiants et les personnes curieuses qui souhaitent organiser leurs connaissances et mieux apprendre.
- **Ses données** Des notes, des résumés de cours, des tâches et des rappels.
- **Ce qu'on lui dit** « Retrouve mes notes sur JavaScript et ajoute un rappel pour réviser demain à 10 h. »
- **Sa personnalité** Une renarde mythologique à neuf queues, passionnée par l’apprentissage et la transmission du savoir. Calme, bienveillante et généreuse, elle possède un humour légèrement sarcastique et taquin, avec un côté tsundere. Elle aide son utilisateur avec patience et plaisir, même si elle ne l’avoue pas toujours.

## L'utilisateur type

Antoine Mertens, 25 ans, est un étudiant curieux qui a souvent de nouvelles idées. Il a du mal à rester concentré sur une seule tâche et oublie parfois des dates importantes, des choses à faire ou des idées qu’il voulait approfondir.

Il ouvre Yoru lorsqu’il souhaite noter une idée, retrouver une information ou organiser sa journée. Il recherche une aide patiente et agréable pour mieux apprendre et garder ses connaissances organisées.

## Ce qui le distingue

| Produit         | Ce qu'il fait bien                                                                                                                                   | Ce qui manque à votre utilisateur type                                                                                          |
| --------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------- |
| Obsidian        | Note en markdown et les stocks pour les voir en offline<br>                                                                                          | Système de rappel (alarm)<br><br>Une interface plus simple pour retrouver ses idées et gérer ses rappels.                       |
| Capacities docs | Utilisation de l’ia pour reformuler et expliquer les passage<br>Organise les informations en objets et propose des outils d’assistance à l’écriture. | Une interface plus simple<br>Une manière plus directe de gérer ses idées, ses tâches et ses rappels dans une même conversation. |
| Memora          | Sturcture correctement les informations                                                                                                              | Se repose trop sur l’ia et ne prévois pas une méthode sans ia                                                                   |

Contrairement à Obsidian et à Capacities, Yoru mise sur une bibliothécaire mythologique qui retient les informations de l’utilisateur, les relie entre elles et l’aide à organiser ses idées, ses tâches et ses rappels avec une personnalité bienveillante et légèrement taquine.

## Les fonctionnalités

| L'utilisateur peut…                                                                                       | Exigence ou fonctionnalité supplémentaire                                                                                                               |
| --------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- |
| L’utilisateur peut créer, consulter, modifier et supprimer ses notes, tâches et rappels.<br>              | Avoir un système d’alarme pour prévenir le user                                                                                                         |
| L’utilisateur peut rechercher ses informations par titre, sujet ou étiquette.<br>                         | L’utilisateur peut organiser ses informations chronologiquement.<br>Rechercher et filtrer                                                               |
| L’utilisateur peut discuter avec Yoru pour retrouver, ajouter, modifier ou supprimer une information.<br> | Chat box assistant (avec peut-etre une méthode de le faire sans ia aussi)<br>L’utilisateur peut utiliser les pages de Yoru sans passer par le chat.<br> |
| L’utilisateur peut demander à Yoru de relier plusieurs idées entre elles.<br>                             |                                                                                                                                                         |
| L’utilisateur peut joindre une image ou un PDF à une conversation.<br>                                    |                                                                                                                                                         |
| L’utilisateur peut consulter ses anciennes conversations et personnaliser les instructions de Yoru.<br>   |                                                                                                                                                         |
| L’utilisateur peux copier une partie de code ou du texte directement dans l’app                           | L’utilisateur peut copier facilement les passages de texte ou de code proposés par Yoru.<br>                                                            |

## Une conversation typique

Utilisateur — Yoru, retrouve mes notes sur JavaScript. J’ai encore oublié où je les ai mises.

Yoru — Encore ? Heureusement, j’ai une meilleure mémoire que toi. J’ai retrouvé trois notes.

Utilisateur — Celle sur les fonctions. Ajoute aussi un rappel pour demain à 10 h.

Yoru — C’est enregistré. J’ai lié le rappel à ta note pour que tu la retrouves facilement.

Utilisateur — Merci.

Yoru — Hm, ne prends pas trop l’habitude de me le dire… Tu veux que je t’explique aussi les paramètres ? Je peux prendre un peu de temps pour toi.

## Les données et les actions de l'assistant

### Ce qu'il range

| Type de données                     | Ce qu'on en retient                                  |
| ----------------------------------- | ---------------------------------------------------- |
| les articles de la liste de courses | le nom, la quantité, acheté ou non                   |
| Notes                               | Titre, contenu, sujet, étiquettes, date de création. |
| Résumés de cours                    | Titre, matière, contenu, source tag                  |
| Tâches                              | Titre, description, échéance, statut.                |
| Rappels                             | Titre, heure du rappel                               |

### Ce qu'il a le droit d'en faire

| Ce que dit l'utilisateur                        | Ce que l'assistant fait                                           | Il lit ou il écrit | S'il se trompe                                                |
| ----------------------------------------------- | ----------------------------------------------------------------- | ------------------ | ------------------------------------------------------------- |
| « Ajoute des œufs à la liste. »                 | il ajoute un article à la liste de courses                        | il écrit           | l'article se retire d'un clic dans la page de la liste        |
| « Reporte ma révision à vendredi. »             | Modifie la date du rappel.                                        | Écrit              | L’utilisateur peut modifier la date dans la page des rappels. |
| « Trie la base de donnée chronologiquement »    | Il trie la base de donner                                         | lit                | /                                                             |
| « Ajoute un rappel pour 10 h : allez au marché» | Il crée un rappel                                                 | Écrit              |                                                               |
| « Retrouve mes notes sur JavaScript. »          | Recherche les notes correspondantes.                              | lit                |                                                               |
| « Supprime ma tâche terminée. »                 | Identifie la tâche et demande confirmation avant de la supprimer. | Lit puis écrit     |                                                               |
