#!/bin/sh
# Iniciar PHP-FPM en segundo plano
php-fpm81 -D

# Iniciar Nginx en primer plano
nginx -g 'daemon off;'