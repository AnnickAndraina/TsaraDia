Commande pour lancer le projet :

        php -S localhost:8000 -t public

Pour une ancienne base SQLite créée avec des clés `SERIAL`, lancer une fois la migration qui conserve les données :

        php database/migrate_sqlite_primary_keys.php