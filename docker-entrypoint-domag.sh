#!/usr/bin/env bash
set -euo pipefail

WP_ROOT="/var/www/html"
SRC_ROOT="/usr/src/wordpress"

# 1. Populate WordPress core if /var/www/html is empty (e.g. fresh volume mount)
if [ ! -f "$WP_ROOT/wp-includes/version.php" ]; then
  echo "[domag] Copying WordPress core to $WP_ROOT..."
  cp -a "$SRC_ROOT/." "$WP_ROOT/"
fi

# 2. Always sync latest DOMAG theme, MU-plugin guard, and SQLite plugin from the Docker image
mkdir -p "$WP_ROOT/wp-content/themes" "$WP_ROOT/wp-content/mu-plugins" "$WP_ROOT/wp-content/plugins" "$WP_ROOT/wp-content/uploads"
rm -rf "$WP_ROOT/wp-content/themes/domag-holland"
cp -a "$SRC_ROOT/wp-content/themes/domag-holland" "$WP_ROOT/wp-content/themes/domag-holland"
cp -a "$SRC_ROOT/wp-content/mu-plugins/." "$WP_ROOT/wp-content/mu-plugins/"
rm -rf "$WP_ROOT/wp-content/plugins/sqlite-database-integration"
cp -a "$SRC_ROOT/wp-content/plugins/sqlite-database-integration" "$WP_ROOT/wp-content/plugins/sqlite-database-integration"

# 3. Determine DB mode: honor DOMAG_DB_MODE if set; else auto-detect MySQL when WORDPRESS_DB_HOST is present
if [ -n "${DOMAG_DB_MODE:-}" ]; then
  DB_MODE="$DOMAG_DB_MODE"
elif [ -n "${WORDPRESS_DB_HOST:-}" ]; then
  DB_MODE="mysql"
else
  DB_MODE="sqlite"
fi
echo "[domag] Database mode: $DB_MODE"

# 4. Configure wp-config.php and DB drop-in (SQLite or MySQL) with WP_DEFAULT_THEME = 'domag-holland'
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
define( "WP_DEFAULT_THEME", "domag-holland" );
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
    php -r '
      $salts = ["AUTH_KEY","SECURE_AUTH_KEY","LOGGED_IN_KEY","NONCE_KEY","AUTH_SALT","SECURE_AUTH_SALT","LOGGED_IN_SALT","NONCE_SALT"];
      $saltLines = "";
      foreach ($salts as $k) {
          $v = bin2hex(random_bytes(32));
          $saltLines .= "define( '\''$k'\'', '\''$v'\'' );\n";
      }
      $dbName = var_export(getenv("WORDPRESS_DB_NAME") ?: "wordpress", true);
      $dbUser = var_export(getenv("WORDPRESS_DB_USER") ?: "root", true);
      $dbPass = var_export(getenv("WORDPRESS_DB_PASSWORD") ?: "", true);
      $dbHost = var_export(getenv("WORDPRESS_DB_HOST") ?: "mysql", true);
      $prefix = var_export(getenv("WORDPRESS_TABLE_PREFIX") ?: "wp_", true);
      $cfg = <<<PHP
<?php
if ( isset( \$_SERVER["HTTP_X_FORWARDED_PROTO"] ) && strpos( \$_SERVER["HTTP_X_FORWARDED_PROTO"], "https" ) !== false ) {
    \$_SERVER["HTTPS"] = "on";
}
define( "WP_DEFAULT_THEME", "domag-holland" );
define( "DB_NAME", $dbName );
define( "DB_USER", $dbUser );
define( "DB_PASSWORD", $dbPass );
define( "DB_HOST", $dbHost );
define( "DB_CHARSET", "utf8mb4" );
define( "DB_COLLATE", "" );
$saltLines\$table_prefix = $prefix;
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
fi

# 5. Ensure Apache .htaccess exists for pretty permalinks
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

# 6. Wait for DB if MySQL
if [ "$DB_MODE" = "mysql" ]; then
  php -r '
    $host = getenv("WORDPRESS_DB_HOST") ?: "mysql";
    $parts = explode(":", $host);
    for ($i = 0; $i < 30; $i++) {
        $fp = @fsockopen($parts[0], (int)($parts[1] ?? 3306), $errno, $errstr, 2);
        if ($fp) { fclose($fp); exit(0); }
        sleep(2);
    }
    fwrite(STDERR, "[domag] Warning: MySQL not reachable after 60s.\n");
  '
fi

# 7. Stage 1 (WP_INSTALLING = true): Install WordPress cleanly if DB has no tables yet
DOMAG_DB_MODE="$DB_MODE" php -r '
  chdir("/var/www/html");
  $_SERVER["HTTP_HOST"] = "localhost";
  $_SERVER["REQUEST_URI"] = "/";
  define("WP_INSTALLING", true);
  require "/var/www/html/wp-load.php";
  require_once ABSPATH . "wp-admin/includes/upgrade.php";

  if (!is_blog_installed()) {
      add_filter("pre_wp_mail", "__return_false");
      $title = getenv("DOMAG_SITE_TITLE") ?: "DOMAG";
      $user  = getenv("DOMAG_ADMIN_USER") ?: "admin";
      $pass  = getenv("DOMAG_ADMIN_PASSWORD") ?: "Domag@2026!";
      $email = getenv("DOMAG_ADMIN_EMAIL") ?: "info@domag.site";
      wp_install($title, $user, $email, true, "", $pass);
      echo "[domag] Fresh WordPress installed.\n";
  } else {
      echo "[domag] WordPress database already installed.\n";
  }
'

# 8. Stage 2 (WP_INSTALLING = false): Activate SQLite plugin, switch/repair theme, flush permalinks & seed content
DOMAG_DB_MODE="$DB_MODE" php -r '
  chdir("/var/www/html");
  $_SERVER["HTTP_HOST"] = "localhost";
  $_SERVER["REQUEST_URI"] = "/";
  require "/var/www/html/wp-load.php";
  require_once ABSPATH . "wp-admin/includes/plugin.php";

  $mode = getenv("DOMAG_DB_MODE") ?: "sqlite";
  if ($mode === "sqlite" && file_exists(WP_PLUGIN_DIR . "/sqlite-database-integration/load.php")) {
      if (!is_plugin_active("sqlite-database-integration/load.php")) {
          activate_plugin("sqlite-database-integration/load.php");
      }
  }

  $current = get_stylesheet();
  $stock = ["twentytwentyone","twentytwentytwo","twentytwentythree","twentytwentyfour","twentytwentyfive","twentytwentysix","ipsum"];
  if ($current !== "domag-holland" && (in_array($current, $stock, true) || !get_option("domag_theme_bootstrapped_v1") || !wp_get_theme($current)->exists())) {
      switch_theme("domag-holland");
      update_option("domag_theme_bootstrapped_v1", 1);
      echo "[domag] Activated domag-holland theme.\n";
  }
'

# 9. Stage 3: With domag-holland loaded, ensure permalinks & initial products/categories/pages are seeded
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
  if (function_exists("domag_sync_official_domain")) {
      domag_sync_official_domain();
  }
  if (function_exists("domag_cleanup_saudi_agency_v1")) {
      domag_cleanup_saudi_agency_v1();
  }
  if (function_exists("domag_migrate_v4_catalogue_distribution")) {
      domag_migrate_v4_catalogue_distribution();
  }
  echo "[domag] Active theme: " . get_stylesheet() . " | Products: " . (wp_count_posts("domag_product")->publish ?? 0) . "\n";
'

chown -R www-data:www-data "$WP_ROOT/wp-content" "$WP_ROOT/.htaccess" "$WP_ROOT/wp-config.php"

exec /usr/local/bin/docker-entrypoint.sh "$@"
