FROM php:8.4-fpm

# Install system dependencies, MySQL extensions, cron and nginx
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    cron \
    nginx \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql mysqli

# nginx verdraengt Apache/mod_php: Site-Konfiguration und Logs auf stdout/stderr (docker logs)
COPY nginx.conf /etc/nginx/sites-available/default
COPY php-fastcgi.conf /etc/nginx/php-fastcgi.conf
COPY error.html /usr/share/nginx/errors/error.html
RUN ln -sf /dev/stdout /var/log/nginx/access.log \
    && ln -sf /dev/stderr /var/log/nginx/error.log

# php-fpm-Workers muessen die Container-Umgebung sehen (ENV_*-Variablen via EnvLoader::getenv)
RUN printf '[www]\nclear_env = no\n' > /usr/local/etc/php-fpm.d/zz-env.conf

# Copy cron configuration
COPY crontab /etc/cron.d/php-cron
RUN chmod 0644 /etc/cron.d/php-cron \
    && crontab /etc/cron.d/php-cron \
    && mkdir -p /var/log/de \
    && mkdir -p /var/log/cron \
    && mkdir -p /var/www/botcheck \
    && chown www-data:www-data /var/www/botcheck \
    && touch /var/log/cron/cron_reg.log \
    && touch /var/log/cron/cron_kt_wt.log \
    && touch /var/log/cron/cron_kt_wt_ki.log

RUN ln -snf /usr/share/zoneinfo/Europe/Berlin /etc/localtime \
    && echo "Europe/Berlin" > /etc/timezone \
    && echo "date.timezone = Europe/Berlin" > /usr/local/etc/php/conf.d/timezone.ini

# Copy and set entrypoint script
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["entrypoint.sh"]