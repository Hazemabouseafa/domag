FROM wordpress:6-php8.3-apache

LABEL org.opencontainers.image.title="DOMAG Holland B.V. WordPress"
LABEL org.opencontainers.image.description="Veterinary Medicines & Animal Nutrition Portfolio (WordPress + DOMAG Custom Theme)"

# Enable Apache mod_rewrite & headers for WordPress pretty permalinks
RUN a2enmod rewrite headers

# Configure PHP upload and memory limits
RUN { \
      echo 'upload_max_filesize = 32M'; \
      echo 'post_max_size = 32M'; \
      echo 'memory_limit = 256M'; \
    } > /usr/local/etc/php/conf.d/domag-uploads.ini

# Bundle DOMAG custom theme, MU-plugin auto-setup guard, and SQLite integration plugin
COPY wp-content/themes/domag-holland /usr/src/wordpress/wp-content/themes/domag-holland
COPY wp-content/mu-plugins /usr/src/wordpress/wp-content/mu-plugins
COPY wp-content/plugins/sqlite-database-integration /usr/src/wordpress/wp-content/plugins/sqlite-database-integration

# Copy custom bootstrap entrypoint (supports both MySQL env vars & zero-config SQLite)
COPY docker-entrypoint-domag.sh /usr/local/bin/docker-entrypoint-domag.sh
RUN chmod +x /usr/local/bin/docker-entrypoint-domag.sh

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=25s --retries=3 \
  CMD curl -fsS http://127.0.0.1/ || exit 1

ENTRYPOINT ["/usr/local/bin/docker-entrypoint-domag.sh"]
CMD ["apache2-foreground"]
