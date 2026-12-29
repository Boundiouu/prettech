# PrêtTech — gestion du parc scolaire

PHP 8.4+, extensions pdo_mysql, intl, mbstring et XML, Composer 2, Docker Compose et MySQL 8.4.
Depuis la racine du dépôt, sous Bash :

    composer install
    php -r 'file_put_contents(".env.local", "APP_SECRET=".bin2hex(random_bytes(32)).PHP_EOL, FILE_APPEND);'
    docker compose up -d
    # Attendre que MySQL accepte les connexions
    php bin/console doctrine:migrations:migrate --no-interaction
    docker compose exec -T database mysql -upret -ppret prettech < demo.sql
    php bin/console debug:router
    php -S localhost:8000 -t public

Ouvrir http://localhost:8000. Les identifiants de développement correspondent à compose.yaml.

Importer demo.sql une seule fois dans la base vide migrée. Les dates de démonstration sont relatives au jour de l’import. Pour redémarrer, relancer Docker Compose et le serveur PHP uniquement. La feuille de style Bootstrap 5 nécessite un accès Internet.

Sans Docker, créer une base MySQL 8.4 en utf8mb4, définir DATABASE_URL dans .env.local avec ses identifiants et son port, exécuter les migrations puis importer demo.sql avec MySQL Workbench. Ne jamais versionner .env.local. Ce projet de démonstration sans authentification est destiné à un usage local.

## Vérification

    php bin/console doctrine:schema:validate
    php bin/console lint:twig templates
    php bin/console lint:container

Pour le test HTTP automatisé, utiliser une base de démonstration fraîche et lancer
`php -S 127.0.0.1:8123 -t public`, puis `python3 tests/parcours.py` dans un second terminal.
Le script enregistre un prêt puis son retour et crée, modifie et supprime un matériel temporaire. Il vérifie également les erreurs de saisie, les retards, les filtres et les protections POST et CSRF.

## Organisation

- Symfony 8.1 installé via Composer et Flex à partir de symfony/skeleton avec les composants utilisés par l’application.
- src/Entity porte les relations et contraintes. src/Repository contient les recherches DQL.
- ParcController gère la consultation. GestionController traite les formulaires et les actions POST.
- templates/base.html.twig regroupe navigation et messages. La fiche et les listes de prêts partagent le tableau _historique.html.twig.
- migrations contient les deux évolutions du schéma. Les tags jalon-1 à jalon-5 repèrent les étapes du projet.

Voir [ORAL.md](ORAL.md) pour le modèle et la démonstration.

## Windows avec Docker Desktop

Extraire entièrement PretTech-Windows.zip. Ouvrir Docker Desktop en mode conteneurs Linux puis double-cliquer sur Lancer.cmd. Le premier lancement télécharge les images et compile le pilote MySQL. Le navigateur ouvre http://localhost:8124/materiels. Les ports 8124 et 33067 doivent être libres. Les données restent dans un volume Docker. Pour arrêter, utiliser Docker Desktop et arrêter le groupe prettech-windows.

Le ZIP Windows inclut vendor. Depuis un clone Git, exécuter composer install avant Lancer.cmd. Relancer le fichier après modification du code pour reconstruire l’image.
