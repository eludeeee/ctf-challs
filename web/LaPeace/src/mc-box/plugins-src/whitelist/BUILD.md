# PurpleWhitelist — build notes

Tiny Paper plugin: a **file-backed join gate**. Only usernames listed in a shared
allow-file may connect; everyone else is kicked at pre-login
(`AsyncPlayerPreLoginEvent`, priority HIGH). Names in `WHITELIST_ALWAYS`
(default `eludeee`, the op) always bypass the gate.

## Why a plugin and not RCON / native whitelist
- **RCON** would open a control port on mc-box that the player-controlled
  foothold containers (same `ctf-net`) could reach → griefing surface. Rejected.
- **Native `white-list`** needs a console `whitelist reload` (or restart) for each
  add to take effect — no live path from the web tier without RCON/console.
- This plugin reads the allow-file **fresh on each pre-login**, so an add from the
  dashboard takes effect on the very next join with **no reload, no new port**.

## How the allow-file is shared
Docker named volume `wl-data`:
- `web`  mounts it at `/wl`   → ip2 appends usernames to `/wl/allow.txt`
  (dashboard "Server whitelist" panel → `POST /api/whitelist`).
- `mc-box` mounts it at `/opt/mcbox/whitelist` → this plugin reads
  `/opt/mcbox/whitelist/allow.txt` (env `WHITELIST_FILE` overrides the path).

One username per line; blank lines and `#` comments ignored; match is
case-insensitive. Missing/empty file ⇒ only `WHITELIST_ALWAYS` can join
(**fail-closed**).

The compiled `../plugins/PurpleWhitelist.jar` is checked in and baked into the
image by `mc-box/Dockerfile` (same pattern as `AuthMe.jar` / `ChatGuard.jar`).
Rebuild only if you edit the source.

## Rebuild
Compile against the Paper 1.18 API (+ its adventure dep), targeting Java 17
(the mc-box runtime is temurin-17). Use a JDK 17/21 `javac` — **not** a very new
one (JDK 26's javac crashed on `--release 17` here; JDK 21 works).

```sh
cd mc-box/plugins-src/whitelist

# 1. Fetch the compile-time API jars (network needed once):
curl -o /tmp/paper-api.jar \
  "https://repo.papermc.io/repository/maven-public/io/papermc/paper/paper-api/1.18-R0.1-SNAPSHOT/paper-api-1.18-R0.1-20211210.020702-61.jar"
curl -o /tmp/adventure-api.jar \
  "https://repo1.maven.org/maven2/net/kyori/adventure-api/4.9.3/adventure-api-4.9.3.jar"

# 2. Compile + jar (Java 17 bytecode; expect class major version 61):
rm -rf out && mkdir out
/usr/lib/jvm/java-21-openjdk/bin/javac --release 17 \
  -cp "/tmp/paper-api.jar:/tmp/adventure-api.jar" \
  -d out purplecraft/wl/PurpleWhitelist.java
cp plugin.yml out/
( cd out && jar --create --file ../../../plugins/PurpleWhitelist.jar \
    plugin.yml purplecraft/wl/PurpleWhitelist.class )
```

(The compile prints ~200 IntelliJ `@Contract` annotation warnings + one
deprecation note for the String-message `disallow(...)` overload — both are
harmless.)

Then `docker compose build mc-box`.

## Verify in-game
1. Fresh server, empty allow-file: join as any non-op name → **kicked**
   ("You are not whitelisted…"); join as `eludeee` → allowed (always-list).
2. On the dashboard, add that username in the "Server whitelist" panel.
3. Rejoin with the **exact** same name → allowed. `/register` + `/login` (AuthMe)
   as usual, then play / trigger the chain.

The gate only decides WHO connects; the Log4Shell chain is untouched.
