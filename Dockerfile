# Estágio 1: Build dos assets com Node.js
FROM node:20-alpine AS node_builder

WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
# Compila os assets para produção
RUN npm run build

# Estágio 2: Imagem final com PHP e Nginx
FROM php:8.3-fpm-alpine

# Instala dependências do sistema e extensões do PHP
RUN apk add --no-cache \
    nginx \
    supervisor \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    sqlite-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_sqlite zip bcmath

# Instala o Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copia as dependências do Composer e instala
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-interaction --no-plugins --no-scripts --no-dev --prefer-dist

# Copia o código da aplicação
COPY --chown=www-data:www-data . .

# Copia os assets compilados do primeiro estágio
COPY --from=node_builder /app/public/build ./public/build

# Ajusta permissões
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Copia as configurações do Nginx e o script de inicialização
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

# Expõe a porta 80
EXPOSE 80

# Comando para iniciar o container (ele irá rodar o start.sh)
CMD ["/usr/local/bin/start.sh"]
