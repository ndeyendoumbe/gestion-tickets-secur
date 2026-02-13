# Utiliser l'image officielle PHP avec Apache
FROM php:8.2-apache

# Installer l'extension mysqli pour MySQL
RUN docker-php-ext-install mysqli

# Copier le projet dans le dossier web d'Apache
COPY . /var/www/html/

# Exposer le port 80
EXPOSE 80
