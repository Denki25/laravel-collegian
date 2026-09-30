#!/bin/sh
set -eu

: "${APP_KEY:?APP_KEY must be set in the deployment environment.}"
: "${PORT:=8080}"

mkdir -p /tmp/nginx/client_body /tmp/nginx/proxy /tmp/nginx/fastcgi /tmp/nginx/uwsgi /tmp/nginx/scgi
envsubst '${PORT}' < /etc/nginx/templates/app.conf.template > /tmp/nginx.conf

php-fpm -D
exec nginx -c /tmp/nginx.conf -g 'daemon off;'
