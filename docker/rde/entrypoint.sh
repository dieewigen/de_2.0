#!/bin/bash

printenv | grep -v '^_=' | while IFS='=' read -r k v; do
    printf 'export %s=%q\n' "$k" "$v"
done > /etc/container.env
chmod 600 /etc/container.env

# Start the cron service
service cron start

# nginx als Daemon, Config-Check vorher damit Fehler sofort sichtbar sind
nginx -t || exit 1
nginx

# php-fpm bleibt im Vordergrund (daemonize = no im Image)
exec php-fpm
