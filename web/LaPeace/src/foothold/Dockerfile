FROM eclipse-temurin:8-jdk-jammy
ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
        python3 curl wget netcat-openbsd vim nano ca-certificates less procps git iproute2 \
    && curl -fsSL https://github.com/tsl0922/ttyd/releases/download/1.7.7/ttyd.x86_64 \
         -o /usr/local/bin/ttyd \
    && chmod +x /usr/local/bin/ttyd \
    && rm -rf /var/lib/apt/lists/*

RUN useradd -m -u 1000 -s /bin/bash ctf

RUN mkdir -p /opt/foothold
COPY session.sh      /opt/foothold/session.sh
COPY idle-watchdog.sh /opt/foothold/idle-watchdog.sh
COPY entrypoint.sh   /opt/foothold/entrypoint.sh
RUN chmod +x /opt/foothold/session.sh /opt/foothold/idle-watchdog.sh \
             /opt/foothold/entrypoint.sh \
    && chown -R ctf:ctf /opt/foothold

USER ctf
WORKDIR /home/ctf
EXPOSE 7681

ENV IDLE_TIMEOUT=600

CMD ["/opt/foothold/entrypoint.sh"]
