#!/bin/bash
set -u

SESS="sess-$(head -c6 /dev/urandom | od -An -tx1 | tr -d ' \n')"
WORK="/home/ctf/$SESS"
mkdir -p "$WORK" 2>/dev/null || WORK="/tmp/$SESS"
mkdir -p "$WORK"
export HOME="$WORK"
cd "$WORK"

cat <<MOTD
============================================================
 PurpleCraft operator shell
============================================================
 session : ${SESS}
 workdir : ${WORK}   (scratch — wiped on disconnect)

 A plain jump box with outbound internet. Bring your own
 tools. Be nice to the other teams.

 Behind NAT? This box is here for you. If you have a public
 IP of your own, you can solve this without it — straight
 from your own machine.


 -- system --
 uptime 47 days · load 0.09 0.12 0.07 · kernel 4.19.0-void-amd64
 disk / 3% used · mem 812M/2G · dropped packets: 0 · vibes: immaculate
 last login: never (this is fine)
 fortune: "a redstone contraption in hand is worth two in the wiki"
 reminder: touch grass is not a valid shell command
============================================================
MOTD

exec /bin/bash --norc -i
