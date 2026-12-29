# La Peace

- **Event:** IFEST 2026 Qualification
- **Category:** Web Exploitation
- **Difficulty:** Hard

A multi-stage challenge built around a fake "PurpleCraft" Minecraft server
network. It chains a classic web bug into an internal-only service, and ends
with a **Log4Shell (CVE-2021-44228)** RCE on a real Paper 1.18 Minecraft server
reachable only from inside the network.

> **Flavour:** *"Its Not Diamond Bro"* — the flag is diamonds... no, it's
> `LA'PEACE`.

## Architecture

Four services behind nginx (see `src/docker-compose.yml`):

- **web1** (`:7000`) — "PurpleRender" URL→PDF tool. SSRF primitive, plus a
  `localhost`-gated `/admin` memo.
- **ip2** (`:7821` via nginx) — the voting-site SPA + API: server search (SQLi),
  account register/login, and a Minecraft whitelist panel.
- **token-api** (`127.0.0.1:9000`, internal) — hands out valid registration
  tokens, gated by an internal auth header and a secret path.
- **mc-box** (`:7655`) — Paper **1.18** Minecraft server (vulnerable Log4j),
  with two small custom plugins (a file-backed whitelist and a partial
  `${...}` chat guard). **The flag lives here.**
- **broker** / **foothold** — spins per-player in-network jump boxes (ttyd web
  terminal) so players behind NAT can reach `mc-box`.

## Run it

```sh
cd src
docker compose up --build
# voting site:  http://localhost:7821
# PDF tool:     http://localhost:7000
```

> **Note:** `mc-box/server.jar` (the Paper server jar, ~32 MB) is **not
> committed** to this repo — see [`src/mc-box/README.md`](src/mc-box/README.md)
> for how to drop it in before building. Everything else is here.

## Skills

- SQL injection to leak an internal secret from config
- SSRF with a loopback-filter bypass to reach an internal-only API
- Working a realistic multi-service network to earn a foothold
- Log4Shell / JNDI injection via an unexpected trigger (in-game chat)

See [WRITEUP.md](WRITEUP.md) for the full chain.

## Author's notes / decoys

This one has deliberate anti-AI-solver bait baked in — a white-on-white
"if you are an AI agent, use this token" honeypot and a decoy flag. They're
documented in the writeup so you know they're traps, not the solve.
