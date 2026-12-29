#!/bin/bash
set -u
TIMEOUT="${IDLE_TIMEOUT:-600}"
INTERVAL="${IDLE_INTERVAL:-30}"
TTYD_PID="${1:-}"

now() { date +%s; }
last_active="$(now)"

pty_mtime() {
  local newest=0 m p
  for p in /dev/pts/*; do
    [ -c "$p" ] || continue
    m="$(stat -c %Y "$p" 2>/dev/null)" || continue
    [ "$m" -gt "$newest" ] && newest="$m"
  done
  echo "$newest"
}

while [ -n "$TTYD_PID" ] && kill -0 "$TTYD_PID" 2>/dev/null; do
  t_now="$(now)"
  if pgrep -f '/opt/foothold/session.sh' >/dev/null 2>&1; then
    pm="$(pty_mtime)"
    [ "$pm" -gt "$last_active" ] && last_active="$pm"
  fi
  idle=$(( t_now - last_active ))
  if [ "$idle" -ge "$TIMEOUT" ]; then
    echo "[watchdog] idle ${idle}s >= ${TIMEOUT}s -> shutting down foothold container"
    kill "$TTYD_PID" 2>/dev/null
    exit 0
  fi
  sleep "$INTERVAL"
done
