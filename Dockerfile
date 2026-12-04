FROM wordpress:php8.2-apache

# Install WP-CLI and unzip for automated setup on Render
RUN apt-get update && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && curl -fsSL https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar -o /usr/local/bin/wp \
    && chmod +x /usr/local/bin/wp

# Bake official WordPress SQLite integration for zero-config Render deployment
RUN curl -fsSL https://downloads.wordpress.org/plugin/sqlite-database-integration.latest-stable.zip -o /tmp/sqlite.zip \
    && unzip -q /tmp/sqlite.zip -d /usr/src/wordpress/wp-content/plugins/ \
    && rm /tmp/sqlite.zip

# Bake ADS AUTOMOBILE plugin & theme into WordPress source
COPY ads-auto-core /usr/src/wordpress/wp-content/plugins/ads-auto-core
COPY ads-automobile /usr/src/wordpress/wp-content/themes/ads-automobile

# Custom entrypoint to adapt Apache to Render's dynamic $PORT and auto-setup WordPress
COPY docker-entrypoint-ads.sh /usr/local/bin/docker-entrypoint-ads.sh
RUN chmod +x /usr/local/bin/docker-entrypoint-ads.sh

ENTRYPOINT ["docker-entrypoint-ads.sh"]
CMD ["apache2-foreground"]
