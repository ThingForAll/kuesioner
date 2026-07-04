#!/bin/bash
# Entrypoint untuk Railway: set port Apache sesuai variabel $PORT yang diberikan Railway saat runtime
set -e

: "${PORT:=80}"

sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
