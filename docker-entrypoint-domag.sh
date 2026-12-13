#!/usr/bin/env bash
set -euo pipefail

WP_ROOT="/var/www/html"
SRC_ROOT="/usr/src/wordpress"

# 1. Populate WordPress core if /var/www/html is empty (e.g. fresh volume mount)
if [ ! -f "$WP_ROOT/wp-includes/version.php" ]; then
  echo "[domag] Copying WordPress core to $WP_ROOT..."
  cp -a "$SRC_ROOT/." "$WP_ROOT/"
fi

# 2. Always sync latest DOMAG theme & SQLite plugin from the Docker image
mkdir -p "$WP_ROOT/wp-content/themes" "$WP_ROOT/wp-content/plugins" "$WP_ROOT/wp-content/uploads"
rm -rf "$WP_ROOT/wp-content/themes/domag-holland"
cp -a "$SRC_ROOT/wp-content/themes/domag-holland" "$WP_ROOT/wp-content/themes/domag-holland"
rm -rf "$WP_ROOT/wp-content/plugins/sqlite-database-integration"
cp -a "$SRC_ROOT/wp-content/plugins/sqlite-database-integration" "$WP_ROOT/wp-content/plugins/sqlite-database-integration"

DB_MODE="${DOMAG_DB_MODE:-sqlite}"
if [ -n "${WORDPRESS_DB_HOST:-}" ] && [ "$DB_MODE" != "sqlite" ]; then
  DB_MODE="mysql"
fi

# 3. Configure wp-config.php and DB engine (SQLite or MySQL)
if [ "$DB_MODE" = "sqlite" ]; then
  mkdir -p "$WP_ROOT/wp-content/database"
  sed \
    -e "s|{SQLITE_IMPLEMENTATION_FOLDER_PATH}|$WP_ROOT/wp-content/plugins/sqlite-database-integration|g" \
    -e "s|{SQLITE_PLUGIN}|sqlite-database-integration/load.php|g" \
    "$WP_ROOT/wp-content/plugins/sqlite-database-integration/db.copy" > "$WP_ROOT/wp-content/db.php"

  if [ ! -f "$WP_ROOT/wp-config.php" ]; then
    php -r '
      $salts = ["AUTH_KEY","SECURE_AUTH_KEY","LOGGED_IN_KEY","NONCE_KEY","AUTH_SALT","SECURE_AUTH_SALT","LOGGED_IN_SALT","NONCE_SALT"];
      $saltLines = "";
      foreach ($salts as $k) {
          $v = bin2hex(random_bytes(32));
          $saltLines .= "define( '\''$k'\'', '\''$v'\'' );\n";
      }
      $cfg = <<<PHP
<?php
if ( isset( \$_SERVER["HTTP_X_FORWARDED_PROTO"] ) && strpos( \$_SERVER["HTTP_X_FORWARDED_PROTO"], "https" ) !== false ) {
    \$_SERVER["HTTPS"] = "on";
}
define( "DB_ENGINE", "sqlite" );
define( "DB_DIR", __DIR__ . "/wp-content/database/" );
define( "DB_FILE", ".ht.sqlite" );
define( "DB_NAME", "domag_wordpress" );
define( "DB_USER", "root" );
define( "DB_PASSWORD", "" );
define( "DB_HOST", "localhost" );
define( "DB_CHARSET", "utf8mb4" );
define( "DB_COLLATE", "" );
$saltLines\$table_prefix = "wp_";
if ( isset( \$_SERVER["HTTP_HOST"] ) ) {
    \$scheme = ( ! empty( \$_SERVER["HTTPS"] ) && "off" !== \$_SERVER["HTTPS"] ) ? "https" : "http";
    define( "WP_HOME", \$scheme . "://" . \$_SERVER["HTTP_HOST"] );
    define( "WP_SITEURL", \$scheme . "://" . \$_SERVER["HTTP_HOST"] );
}
define( "WP_DEBUG", false );
if ( ! defined( "ABSPATH" ) ) {
    define( "ABSPATH", __DIR__ . "/" );
}
require_once ABSPATH . "wp-settings.php";
PHP;
      file_put_contents("/var/www/html/wp-config.php", $cfg);
    '
  fi
else
  rm -f "$WP_ROOT/wp-content/db.php"
  if [ ! -f "$WP_ROOT/wp-config.php" ]; then
    WORDPRESS_CONFIG_EXTRA='
if (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && strpos($_SERVER["HTTP_X_FORWARDED_PROTO"], "https") !== false) {
    $_SERVER["HTTPS"] = "on";
}
if (isset($_SERVER["HTTP_HOST"])) {
    $scheme = (!empty($_SERVER["HTTPS"]) && "off" !== $_SERVER["HTTPS"]) ? "https" : "http";
    if (!defined("WP_HOME")) define("WP_HOME", $scheme . "://" . $_SERVER["HTTP_HOST"]);
    if (!defined("WP_SITEURL")) define("WP_SITEURL", $scheme . "://" . $_SERVER["HTTP_HOST"]);
}
' /usr/local/bin/docker-entrypoint.sh true
  fi
fi

# 4. Ensure Apache .htaccess exists for pretty permalinks
if [ ! -f "$WP_ROOT/.htaccess" ]; then
  cat <<'HTACCESS' > "$WP_ROOT/.htaccess"
# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress
HTACCESS
fi

# 5. Stage 1: Install WordPress, activate plugin/theme
DOMAG_DB_MODE="$DB_MODE" php -r '
  chdir("/var/www/html");
  $mode = getenv("DOMAG_DB_MODE") ?: "sqlite";
  if ($mode === "mysql") {
      $host = getenv("WORDPRESS_DB_HOST") ?: "db";
      $parts = explode(":", $host);
      for ($i = 0; $i < 20; $i++) {
          $fp = @fsockopen($parts[0], (int)($parts[1] ?? 3306), $errno, $errstr, 2);
          if ($fp) { fclose($fp); break; }
          sleep(2);
      }
  }
  $_SERVER["HTTP_HOST"] = "localhost";
  $_SERVER["REQUEST_URI"] = "/";
  define("WP_INSTALLING", false);
  require "/var/www/html/wp-load.php";
  require_once ABSPATH . "wp-admin/includes/upgrade.php";
  require_once ABSPATH . "wp-admin/includes/plugin.php";

  if (!is_blog_installed()) {
      add_filter("pre_wp_mail", "__return_false");
      $title = getenv("DOMAG_SITE_TITLE") ?: "DOMAG Holland B.V.";
      $user  = getenv("DOMAG_ADMIN_USER") ?: "admin";
      $pass  = getenv("DOMAG_ADMIN_PASSWORD") ?: "Domag@2026!";
      $email = getenv("DOMAG_ADMIN_EMAIL") ?: "info@domag.org";
      wp_install($title, $user, $email, true, "", $pass);
      echo "[domag] WordPress installed.\n";
  }

  if ($mode === "sqlite" && file_exists(WP_PLUGIN_DIR . "/sqlite-database-integration/load.php")) {
      activate_plugin("sqlite-database-integration/load.php");
  }
  if (get_stylesheet() !== "domag-holland") {
      switch_theme("domag-holland");
      echo "[domag] Activated domag-holland theme.\n";
  }
'

# 6. Stage 2: With domag-holland loaded, configure permalinks and seed products/categories/pages
php -r '
  chdir("/var/www/html");
  $_SERVER["HTTP_HOST"] = "localhost";
  $_SERVER["REQUEST_URI"] = "/";
  require "/var/www/html/wp-load.php";
  global $wp_rewrite;
  if (get_option("permalink_structure") !== "/%postname%/") {
      $wp_rewrite->set_permalink_structure("/%postname%/");
      $wp_rewrite->flush_rules();
  }
  if (function_exists("domag_seed_initial_content")) {
      domag_seed_initial_content();
  }
'

chown -R www-data:www-data "$WP_ROOT/wp-content" "$WP_ROOT/.htaccess"

exec /usr/local/bin/docker-entrypoint.sh "$@"
