# Étape 9 : la recette de l'image de l'application.

# On part d'une image officielle qui contient déjà PHP et le serveur web Apache.
FROM php:8.3-apache

# On ajoute l'extension qui permet à PHP de parler à MariaDB.
RUN docker-php-ext-install pdo_mysql

# On copie le projet dans le dossier servi par Apache.
COPY . /var/www/html/

# On installe les réglages prévus pour Docker sous le nom config.php.
COPY config.docker.php /var/www/html/config.php
