FROM php:8.4-apache

# Install system dependencies, MySQL extensions, and cron
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    cron \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql mysqli

# Enable Apache modules
RUN a2enmod rewrite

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