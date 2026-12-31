FROM php:8.2-apache
ENV PORT=80

RUN a2enmod rewrite

WORKDIR /var/www/html
COPY . /var/www/html

COPY docker-entrypoint.sh /usr/local/bin/render-entrypoint
RUN chmod +x /usr/local/bin/render-entrypoint

ENTRYPOINT ["render-entrypoint"]
CMD ["apache2-foreground"]
