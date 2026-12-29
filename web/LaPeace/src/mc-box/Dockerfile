FROM eclipse-temurin:17-jdk

RUN (userdel -r "$(getent passwd 1000 | cut -d: -f1)" 2>/dev/null || true) \
    && useradd -m -u 1000 mc
RUN apt-get update \
    && apt-get install -y --no-install-recommends gosu \
    && rm -rf /var/lib/apt/lists/* \
    && gosu nobody true

WORKDIR /opt/mcbox
COPY server.jar          /opt/mcbox/server.jar
COPY plugins/AuthMe.jar  /opt/mcbox/plugins/AuthMe.jar
COPY plugins/ChatGuard.jar /opt/mcbox/plugins/ChatGuard.jar
COPY plugins/PurpleWhitelist.jar /opt/mcbox/plugins/PurpleWhitelist.jar
COPY plugins/AuthMe/authme.db  /opt/mcbox/plugins/AuthMe/authme.db
COPY plugins/AuthMe/config.yml /opt/mcbox/plugins/AuthMe/config.yml
COPY server.properties   /opt/mcbox/server.properties
COPY start.sh            /opt/mcbox/start.sh
COPY world               /opt/mcbox/world
RUN echo "eula=true" > /opt/mcbox/eula.txt

COPY flag.txt /flag.txt
RUN chmod +x /opt/mcbox/start.sh \
    && chown -R mc:mc /opt/mcbox \
    && chown root:mc /flag.txt && chmod 640 /flag.txt

EXPOSE 7655
CMD ["/opt/mcbox/start.sh"]
