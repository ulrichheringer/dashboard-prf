#!/bin/sh

# Garante que o script pare se algum comando falhar.
set -e

# Cria o arquivo do banco de dados SQLite se ele não existir.
touch /var/www/html/database/database.sqlite

# Dá a permissão correta para o servidor web escrever no arquivo.
chown www-data:www-data /var/www/html/database/database.sqlite

[ -L public/storage ] || php artisan storage:link


# Roda as migrations do banco de dados.
if [ ! -f database/migrations/*create_jobs_table*.php ]; then
    php artisan queue:table || true
fi
php artisan migrate --force

php artisan view:clear
php artisan config:clear
php artisan route:clear
php artisan optimize:clear
php artisan optimize


# Gera os arquivos de cache para otimizar a performance em produção.
php artisan config:cache
php artisan route:cache
php artisan view:cache

rm -f /var/www/html/public/hot


# Inicia o serviço PHP-FPM em background.
php-fpm -D

# Inicia o Nginx e o mantém rodando em primeiro plano.
nginx -g "daemon off;"
