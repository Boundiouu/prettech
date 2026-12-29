# PrêtTech — gestion du parc scolaire

PHP 8.4+, extensions pdo_mysql, intl, mbstring et XML, Composer 2, Docker Compose et MySQL 8.4.
Depuis la racine du dépôt, sous Bash :

    composer install
    php -r 'file_put_contents(".env.local", "APP_SECRET=".bin2hex(random_bytes(32)).PHP_EOL, FILE_APPEND);'
    docker compose up -d
    # Attendre que MySQL accepte les connexions
    php bin/console debug:router
    php -S localhost:8000 -t public

Ouvrir http://localhost:8000. Les identifiants de développement correspondent à compose.yaml.
