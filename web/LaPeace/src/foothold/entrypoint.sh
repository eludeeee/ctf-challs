#!/bin/bash
set -u

ttyd --writable --base-path /terminal --port 7681 --interface 0.0.0.0 \
     --max-clients 20 /opt/foothold/session.sh &
TTYD_PID=$!

/opt/foothold/idle-watchdog.sh "$TTYD_PID" &

wait "$TTYD_PID"
