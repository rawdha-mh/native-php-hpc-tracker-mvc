FROM php:8.2-fpm
RUN docker-php-ext-install pdo pdo_mysql
RUN echo "upload_max_filesize=20M\npost_max_size=21M\nmemory_limit=512M" > /usr/local/etc/php/conf.d/z_uploads.ini
