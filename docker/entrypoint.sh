#!/bin/bash

source /etc/apache2/envvars
#tail -F /var/log/apache2/* &
exec apache2 -D FOREGROUND

#start supervisor queue jobs
echo "Configurando o supervisor"
/usr/bin/supervisord -c /etc/supervisord.conf
supervisorctl reread
supervisorctl update
supervisorctl start laravel-worker:*

