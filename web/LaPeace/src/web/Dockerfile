
FROM node:20-bookworm AS spa
WORKDIR /spa
COPY frontend/package.json frontend/package-lock.json* ./
RUN npm ci || npm install
COPY frontend/ ./
RUN npm run build

FROM python:3.11-slim-bookworm
ENV DEBIAN_FRONTEND=noninteractive PYTHONUNBUFFERED=1

RUN apt-get update && apt-get install -y --no-install-recommends \
        nginx supervisor poppler-utils ca-certificates curl wget \
        fontconfig fonts-dejavu-core \
        libpango-1.0-0 libpangoft2-1.0-0 libharfbuzz0b libffi8 \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app
COPY backend/requirements.txt /app/backend/requirements.txt
RUN pip install --no-cache-dir -r /app/backend/requirements.txt

COPY backend/ /app/backend/
COPY seed/ /app/seed/

COPY --from=spa /spa/dist/ /var/www/spa/

COPY nginx.conf /etc/nginx/nginx.conf
COPY supervisord.conf /etc/supervisor/conf.d/purplecraft.conf

RUN mkdir -p /data && chown -R www-data:www-data /data /var/www/spa

EXPOSE 7000 7821
CMD ["supervisord", "-c", "/etc/supervisor/conf.d/purplecraft.conf"]
