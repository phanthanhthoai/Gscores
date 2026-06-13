#!/bin/sh
set -e

if [ ! -f .env ]; then
    cp .env.example .env
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache database

if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

if [ "${DB_CONNECTION}" = "mysql" ]; then
    php -r '
        $host = getenv("DB_HOST") ?: "mysql";
        $port = getenv("DB_PORT") ?: "3306";
        $database = getenv("DB_DATABASE") ?: "gscores";
        $username = getenv("DB_USERNAME") ?: "root";
        $password = getenv("DB_PASSWORD") ?: "";
        $deadline = time() + 60;

        do {
            try {
                new PDO("mysql:host={$host};port={$port};dbname={$database}", $username, $password);
                exit(0);
            } catch (Throwable $e) {
                if (time() >= $deadline) {
                    fwrite(STDERR, "Database is not ready: {$e->getMessage()}\n");
                    exit(1);
                }
                sleep(2);
            }
        } while (true);
    '
fi

php artisan migrate --force

exec "$@"
