FROM wordpress:php8.2-apache

# Install WP-CLI for optional automated activation on Render
RUN curl -fsSL https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar -o /usr/local/bin/wp \
    && chmod +x /usr/local/bin/wp

# Bake ADS AUTOMOBILE plugin & theme into WordPress source
COPY ads-auto-core /usr/src/wordpress/wp-content/plugins/ads-auto-core
COPY ads-automobile /usr/src/wordpress/wp-content/themes/ads-automobile

# Custom entrypoint to adapt Apache to Render's dynamic $PORT
COPY docker-entrypoint-ads.sh /usr/local/bin/docker-entrypoint-ads.sh
RUN chmod +x /usr/local/bin/docker-entrypoint-ads.sh

ENTRYPOINT ["docker-entrypoint-ads.sh"]
CMD ["apache2-foreground"]
