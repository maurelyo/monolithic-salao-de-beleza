#!/bin/bash

echo "Instalacao do composer ========================"
cd /var/www/html && composer install

echo "Startando apache =============================="
source /etc/apache2/envvars
exec apache2 -D FOREGROUND

#start supervisor queue jobs
# echo "Configurando o supervisor"
# /usr/bin/supervisord -c /etc/supervisord.conf
# supervisorctl reread
# supervisorctl update
# supervisorctl start laravel-worker:*

