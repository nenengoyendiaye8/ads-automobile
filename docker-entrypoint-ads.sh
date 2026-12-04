#!/bin/bash
set -e

PORT_TO_USE="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT_TO_USE}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT_TO_USE}>/g" /etc/apache2/sites-available/000-default.conf

# Run standard WordPress file copy / wp-config generation in background-safe way:
# First let standard entrypoint prepare /var/www/html if empty, without starting apache yet
if [ ! -e /var/www/html/wp-includes/version.php ]; then
    cp -a /usr/src/wordpress/. /var/www/html/
    chown -R www-data:www-data /var/www/html
fi

# If no external MySQL is configured, activate SQLite drop-in automatically
if [ -z "${WORDPRESS_DB_HOST}" ]; then
    if [ ! -f /var/www/html/wp-content/db.php ] && [ -f /var/www/html/wp-content/plugins/sqlite-database-integration/db.copy ]; then
        cp /var/www/html/wp-content/plugins/sqlite-database-integration/db.copy /var/www/html/wp-content/db.php
        sed -i "s|{SQLITE_IMPLEMENTATION_FOLDER_PATH}|/var/www/html/wp-content/plugins/sqlite-database-integration|g" /var/www/html/wp-content/db.php
        sed -i "s|{SQLITE_PLUGIN}|sqlite-database-integration/load.php|g" /var/www/html/wp-content/db.php
        chown www-data:www-data /var/www/html/wp-content/db.php
    fi
    if [ ! -f /var/www/html/wp-config.php ]; then
        cp /var/www/html/wp-config-sample.php /var/www/html/wp-config.php
        sed -i "s/define( 'WP_DEBUG', false );/define( 'WP_DEBUG', false );\nif (isset(\$_SERVER['HTTP_X_FORWARDED_PROTO']) \&\& \$_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') { \$_SERVER['HTTPS'] = 'on'; }/" /var/www/html/wp-config.php
        chown www-data:www-data /var/www/html/wp-config.php
    fi
fi

# Auto-install WordPress + activate ADS plugin & theme if not installed yet
if ! wp core is-installed --path=/var/www/html --allow-root 2>/dev/null; then
    SITE_URL="${RENDER_EXTERNAL_URL:-http://localhost:${PORT_TO_USE}}"
    wp core install \
        --path=/var/www/html \
        --url="${SITE_URL}" \
        --title="ADS AUTOMOBILE" \
        --admin_user="ADS" \
        --admin_password="${ADS_ADMIN_PASSWORD:-ADS123}" \
        --admin_email="contact@adsauto.local" \
        --skip-email \
        --allow-root || true

    wp plugin activate ads-auto-core --path=/var/www/html --allow-root || true
    wp theme activate ads-automobile --path=/var/www/html --allow-root || true
    wp rewrite structure '/%postname%/' --path=/var/www/html --allow-root || true
    wp rewrite flush --path=/var/www/html --allow-root || true
    chown -R www-data:www-data /var/www/html/wp-content
fi

exec apache2-foreground
