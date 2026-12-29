# Préparer l’oral de PrêtTech

## Démonstration sur les données initiales

1. Dans Matériels, sélectionner Informatique, En service et saisir T14. Ouvrir la fiche du ThinkPad. Son ancien prêt a été rendu.
2. Cliquer sur + Emprunt, choisir PC-001 et Inès Martin. Essayer une échéance égale à la date du prêt, puis choisir demain. Montrer le message de succès.
3. Refaire la demande pour le même ordinateur. Expliquer le refus. Depuis Emprunts, déclarer le retour du ThinkPad et vérifier sa disponibilité et son historique.
4. Dans Retards, retrouver la caméra Sony. Sa date prévue est passée et sa date de retour est vide. Un prêt à rendre aujourd’hui n’est pas encore en retard.
5. Essayer de supprimer le ThinkPad après restitution. Son historique interdit toujours la suppression. Montrer le CRUD libre avec un nouveau matériel.

## Modèle conceptuel

| Entité | Cardinalité | Association | Cardinalité | Entité |
|---|---|---|---|---|
| Catégorie | 0 à N | regroupe | 1 à 1 | Matériel |
| Matériel | 0 à N | fait l’objet de | 1 à 1 | Emprunt |
| Emprunteur | 0 à N | effectue | 1 à 1 | Emprunt |
| Matériel | 0 à N | porte | 0 à N | Étiquette |

Les clés étrangères sont du côté ManyToOne. Par exemple, emprunt.materiel_id identifie le matériel. La collection inverse Materiel::$emprunts permet de parcourir son historique. La table materiel_etiquette relie les deux côtés du ManyToMany.

## Questions à travailler dans le code

- **Pourquoi deux contrôles pour les doubles prêts ?** Materiel::disponible vérifie l’état et les prêts ouverts pour expliquer le refus. Dans MySQL, la colonne calculée materiel_actif contient l’identifiant du matériel pour un prêt ouvert et NULL après retour. Son index unique bloque deux prêts ouverts concurrents et autorise plusieurs anciens prêts.
- **Où sont vérifiées les dates ?** Dans Emprunt, GreaterThan compare la date prévue à dateEmprunt via propertyPath. Le contrôleur fixe dateRetour au jour du retour.
- **Quand la base change-t-elle ?** handleRequest remplit l’objet. isValid vérifie ses contraintes. persist inscrit un nouvel objet auprès de Doctrine et flush exécute les écritures. Une entité déjà chargée est suivie automatiquement.
- **À quoi sert le jeton CSRF ?** Le serveur vérifie que le formulaire provient de la session et correspond à l’action et à l’identifiant. Une requête POST seule ne garantit pas cette origine.
- **Comment les filtres se combinent-ils ?** Chaque filtre non vide ajoute une condition andWhere. setParameter sépare la valeur saisie du texte de la requête.
- **Quel exercice faire en direct ?** Dans MaterielRepository::chercher, passer le tri du nom de ASC à DESC. Recharger la liste, vérifier l’ordre puis rétablir ASC. Essayer ensuite d’afficher la valeur en euros sur chaque carte en reprenant le filtre number_format de la fiche.

## Suivre une requête dans le code commenté

1. Ouvrir templates/liste.html.twig. Le formulaire de recherche utilise GET. Repérer les trois attributs name et retrouver les mêmes clés dans ParcController::liste.
2. Lire MaterielRepository::chercher. Expliquer pourquoi un appareil sans prêt disparaîtrait avec une jointure interne sur les emprunts.
3. Dans GestionController::emprunter, suivre le chemin du bouton Enregistrer jusqu’à flush. Montrer la validation dans Emprunt et la disponibilité dans Materiel.
4. Dans templates/_historique.html.twig, retrouver la chaîne utilisée pour fabriquer le jeton. Comparer avec GestionController::retour puis verifier. Montrer la ligne qui renseigne dateRetour.
