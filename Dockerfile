FROM php:8.3-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libpq-dev \
 && docker-php-ext-install pdo_pgsql \
 && a2enmod rewrite headers \
 && rm -rf /var/lib/apt/lists/*

COPY docker/ports.conf /etc/apache2/ports.conf
COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/neko.ini
COPY docker/entrypoint.sh /usr/local/bin/neko-entrypoint
RUN chmod +x /usr/local/bin/neko-entrypoint

COPY . /var/www/html/
RUN rm -rf /var/www/html/docker /var/www/html/Dockerfile /var/www/html/render.yaml \
           /var/www/html/.dockerignore /var/www/html/README_RENDER.md \
 && chown -R www-data:www-data /var/www/html

ENV PORT=10000
EXPOSE 10000
CMD ["neko-entrypoint"]
