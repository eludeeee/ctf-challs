#!/bin/sh
set -eu

FLAG="$1"
[ -n "$FLAG" ] || FLAG='flag{REPLACE_ME}'

echo "[provision] users"
addgroup lucia 2>/dev/null || true
addgroup budi  2>/dev/null || true

adduser -D -u 2000 -G lucia -h /home/lucia -s /bin/sh lucia
LUCIA_PW=$(tr -dc 'A-Za-z0-9' < /dev/urandom | head -c 24)
echo "lucia:${LUCIA_PW}" | chpasswd
LUCIA_HASH=$(grep '^lucia:' /etc/shadow | cut -d: -f2 | cut -c1-3)
[ "$LUCIA_HASH" = '$6$' ] || { echo "[provision] lucia hash is not sha512 ($LUCIA_HASH)"; exit 1; }

adduser -D -u 2001 -G budi -h /home/budi -s /bin/sh budi
usermod -p '*' budi
grep '^budi:' /etc/shadow | grep -q '^budi:\*:' || { echo "[provision] budi shadow field is not '*'"; exit 1; }

install -d -m 700 -o budi -g budi /home/budi/.ssh
echo 'ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAIP4CTFplaceholderplaceholderplaceholder0 ncw-deploy-key' \
    > /home/budi/.ssh/authorized_keys
chown -R budi:budi /home/budi/.ssh
chmod 600 /home/budi/.ssh/authorized_keys

cat > /home/budi/NOTES.txt <<'EOF'
Northwind Freight Terminal — night-shift notes (budi)

- My account is a strange one: I can read everything and change nothing.
  Don't waste your time looking for sudo; I got there first.
- The portal runs out of /var/www/html. The search page is hand-me-down
  legacy code; lucia won't have anyone fiddle with it — "if it ain't
  broke, don't fix it."
- Someone keeps exporting files into uploads/. Odd owner for that folder,
  if you ask me. Not me, not lucia.

— budi, dock technician
EOF
chown budi:budi /home/budi/NOTES.txt
chmod 0644 /home/budi/NOTES.txt

echo "[provision] homes & flag"
chown root:lucia /home/lucia
chmod 0750 /home/lucia
printf '%s\n' "$FLAG" > /home/lucia/flag.txt
chown lucia:lucia /home/lucia/flag.txt
chmod 400 /home/lucia/flag.txt

echo "[provision] web tree ownership & modes"
mkdir -p /var/www/html/uploads
rm -f /var/www/html/uploads/.gitkeep
chown -R root:lucia /var/www /var/www/html
find /var/www/html -type d -exec chmod 0755 {} +
find /var/www/html -type f -exec chmod 0644 {} +
chown root:lucia /var/www/html/config.php
chmod 0640 /var/www/html/config.php
chown -R mysql:mysql /var/www/html/uploads
chmod 0750 /var/www/html/uploads
addgroup lucia mysql
addgroup nginx mysql

echo "[provision] ssh host keys + config check"
ssh-keygen -A
/usr/sbin/sshd -t

rm -rf /etc/my.cnf.d

echo "[provision] mariadb init + seed"
mkdir -p /run/mysqld
chown mysql:mysql /run/mysqld
mariadb-install-db --user=mysql --datadir=/var/lib/mysql >/dev/null

umask 022
mariadbd-safe --skip-syslog >/dev/null 2>&1 &
i=0
until mariadb-admin ping >/dev/null 2>&1; do
    i=$((i+1)); [ "$i" -ge 60 ] && { echo "[provision] mariadb did not start"; exit 1; }
    sleep 1
done
mariadb < /usr/local/share/ncw/seed.sql
mariadb-admin shutdown >/dev/null 2>&1
i=0
while pgrep -x mariadbd >/dev/null 2>&1; do
    i=$((i+1)); [ "$i" -ge 60 ] && { echo "[provision] mariadb did not stop"; exit 1; }
    sleep 1
done
rm -f /run/mysqld/mysqld.pid

echo "[provision] done"
