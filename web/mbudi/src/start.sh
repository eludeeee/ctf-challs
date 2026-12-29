#!/bin/sh
set -eu
cd "$(dirname "$0")"
docker compose up --build --force-recreate -d
