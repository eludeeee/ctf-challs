FROM alpine:3.15

ARG FLAG=flag{REPLACE_ME}

RUN apk add --no-cache \
        openssh-server=8.8_p1-r1 \
        openssh-sftp-server=8.8_p1-r1 \
        shadow=4.8.1-r1 \
        nginx=1.20.2-r2 \
        mariadb=10.6.14-r0 \
        mariadb-client=10.6.14-r0 \
        php8=8.0.25-r0 \
        php8-fpm=8.0.25-r0 \
        php8-mysqli=8.0.25-r0

COPY rootfs/ /
COPY app/ /var/www/html/
COPY db/seed.sql /usr/local/share/ncw/seed.sql

RUN chmod 0755 /usr/local/bin/provision.sh /usr/local/bin/entrypoint.sh \
    && /usr/local/bin/provision.sh "$FLAG"

EXPOSE 22 80
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
