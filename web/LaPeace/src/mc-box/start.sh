#!/bin/bash

if [ "$(id -u)" = "0" ]; then
  mkdir -p /opt/mcbox/world
  chown -R mc:mc /opt/mcbox/world 2>/dev/null || true
  exec gosu mc bash "$0" "$@"
  echo "[start.sh] FATAL: could not drop privileges to mc (gosu missing?)" >&2
  exit 1
fi

OPS="${MC_OPS:-eludeee}"

offline_uuid() {
  local h b6 b8
  h=$(printf 'OfflinePlayer:%s' "$1" | md5sum | cut -c1-32)
  b6=$(printf '%02x' "$(( (0x${h:12:2} & 0x0f) | 0x30 ))")
  b8=$(printf '%02x' "$(( (0x${h:16:2} & 0x3f) | 0x80 ))")
  printf '%s-%s-%s%s-%s%s-%s' \
    "${h:0:8}" "${h:8:4}" "$b6" "${h:14:2}" "$b8" "${h:18:2}" "${h:20:12}"
}

{
  echo '['
  first=1
  for n in $OPS; do
    u="$(offline_uuid "$n")"
    if [ "$first" -eq 0 ]; then echo ','; fi
    first=0
    printf '  {"uuid":"%s","name":"%s","level":4,"bypassesPlayerLimit":false}' "$u" "$n"
  done
  echo
  echo ']'
} > /opt/mcbox/ops.json 2>/dev/null \
  && echo "[start.sh] auto-opped: $OPS" \
  || echo "[start.sh] WARN: could not write ops.json (continuing)"

JNDI_FLAGS="-Dcom.sun.jndi.ldap.object.trustURLCodebase=true \
-Dcom.sun.jndi.rmi.object.trustURLCodebase=true \
-Dlog4j2.formatMsgNoLookups=false"
echo "[start.sh] LOG4SHELL: trustURLCodebase=true (LDAP+RMI) -> welk1n remote-class RCE works"

GC_FLAGS="-XX:+UseG1GC -XX:+ParallelRefProcEnabled -XX:MaxGCPauseMillis=200 \
-XX:+UnlockExperimentalVMOptions -XX:+DisableExplicitGC \
-XX:G1NewSizePercent=30 -XX:G1MaxNewSizePercent=40 -XX:G1HeapRegionSize=8M \
-XX:G1ReservePercent=20 -XX:G1HeapWastePercent=5 -XX:G1MixedGCCountTarget=4 \
-XX:InitiatingHeapOccupancyPercent=15 -XX:G1MixedGCLiveThresholdPercent=90 \
-XX:G1RSetUpdatingPauseTimePercent=5 -XX:SurvivorRatio=32 \
-XX:+PerfDisableSharedMem -XX:MaxTenuringThreshold=1"
exec java $JNDI_FLAGS $GC_FLAGS -Xms1024M -Xmx1536M -jar server.jar nogui
