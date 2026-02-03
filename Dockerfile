FROM php:8.2-fpm

# Installation des dépendances système (si nécessaire)
RUN apt-get update && apt-get install -y \
    libmagic-dev

# C'EST ICI QUE TU AJOUTES LA COMMANDE :
RUN docker-php-ext-install fileinfo

# Le reste de ton Dockerfile...
WORKDIR /var/www/html

# Installation des dépendances système et des extensions PHP
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libicu-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql intl zip gd fileinfo

# --- SOLUTION POUR L'ERREUR DE TAILLE (2 Mo) ---
# On passe la limite à 20 Mo pour accepter les photos de smartphone
RUN echo "upload_max_filesize = 20M" > /usr/local/etc/php/conf.d/uploads.ini \
    && echo "post_max_size = 20M" >> /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html

# Commande pour lancer le serveur Symfony sur le port 8000
CMD php -S 0.0.0.0:8000 -t public
