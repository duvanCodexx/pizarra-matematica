FROM php:8.3-apache

WORKDIR /var/www/html

COPY index.html api.php ./

RUN mkdir -p /var/www/html/data \
  && chown -R www-data:www-data /var/www/html/data \
  && chmod 755 /var/www/html/data \
  && printf '<Directory /var/www/html/data>\n    Require all denied\n</Directory>\n' > /etc/apache2/conf-enabled/deny-data.conf

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=5s --retries=3 \
  CMD curl -fsS http://127.0.0.1/ >/dev/null || exit 1
