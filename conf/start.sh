#!/usr/bin/env bash
set -e

# Run numbered deploy scripts in order
for script in /var/www/html/scripts/*.sh; do
    [ -f "$script" ] && bash "$script"
done

exec /usr/bin/supervisord -n -c /etc/supervisord.conf
