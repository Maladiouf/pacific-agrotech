FROM php:8.2-apache

# Activation du module rewrite d'Apache pour votre fichier .htaccess
RUN a2enmod rewrite

# Copie de tous les fichiers de votre site dans le serveur web
COPY . /var/www/html/

# Création des dossiers de données et d'uploads avec droits d'écriture
RUN mkdir -p /var/www/html/data /var/www/html/uploads/chauffeurs && \
    chown -R www-data:www-data /var/www/html/data /var/www/html/uploads && \
    chmod -R 775 /var/www/html/data /var/www/html/uploads

EXPOSE 80
