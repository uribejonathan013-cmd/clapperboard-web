FROM php:8.2-apache

# Instalar extensión PDO MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Habilitar mod_rewrite de Apache
RUN a2enmod rewrite

# Copiar el código fuente al directorio raíz de Apache
COPY . /var/www/html/

# Dar permisos adecuados a la carpeta de imágenes/uploads si existe
RUN chown -R www-data:www-data /var/www/html

# Ajustar Apache para escuchar en el puerto dinámico $PORT de Render
CMD sed -i "s/80/${PORT:-80}/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf && apache2-foreground