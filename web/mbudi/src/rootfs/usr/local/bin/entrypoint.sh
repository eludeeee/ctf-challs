#!/bin/sh
set -eu

mkdir -p /run/mysqld
chown mysql:mysql /run/mysqld

umask 022
mariadbd-safe --skip-syslog >/dev/null 2>&1 &
i=0
until mariadb-admin ping >/dev/null 2>&1; do
    i=$((i+1)); [ "$i" -ge 60 ] && { echo "[entrypoint] mariadb did not start"; exit 1; }
    sleep 1
done

SSH_PORT="${SSH_PORT:-9998}"
ADV="${ADVERTISE_IP:-}"
[ -n "$ADV" ] || ADV="${BOX_IP:-}"
case "$ADV" in
    ''|0.0.0.0) ENDPOINT="this host:${SSH_PORT}" ;;
    *)          ENDPOINT="${ADV}:${SSH_PORT}" ;;
esac
echo "[entrypoint] bastion advertised as: ${ENDPOINT}"
mariadb portal -e "UPDATE reports SET body = REPLACE(body, '__SSH_ENDPOINT__', '${ENDPOINT}') WHERE body LIKE '%__SSH_ENDPOINT__%';"

php-fpm8
/usr/sbin/sshd

echo "[entrypoint] NCW box ready: ssh :22, http :80"
exec nginx -g 'daemon off;'
