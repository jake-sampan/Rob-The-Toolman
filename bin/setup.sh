#!/bin/sh
# Builds the local store. Run: docker compose run --rm cli /project-bin/setup.sh
set -e
cd /var/www/html
# WooCommerce needs more than the 128 MB command-line default.
wp() { php -d memory_limit=512M /usr/local/bin/wp "$@"; }
until [ -f wp-config.php ] && php -r 'mysqli_report(0); exit(@mysqli_connect("db","wp","wp","wp") ? 0 : 1);'; do sleep 2; done
wp core is-installed 2>/dev/null || wp core install --url=http://localhost:8088 --title="Rob The Tool Man" \
  --admin_user=admin --admin_password=admin --admin_email=admin@example.test --skip-email
wp plugin is-installed woocommerce || wp plugin install woocommerce
wp plugin is-active woocommerce || wp plugin activate woocommerce
wp theme activate rob-the-toolman
wp rewrite structure '/%postname%/'
wp option update blogdescription "Super Ladders, ladder extras and tools"
wp option update woocommerce_currency AUD
wp option update woocommerce_default_country AU:NSW
wp option update woocommerce_coming_soon no
wp option update woocommerce_cheque_settings '{"enabled":"yes","title":"Test payment","description":"Local test only."}' --format=json
wp eval-file /project-bin/import.php --user=admin
