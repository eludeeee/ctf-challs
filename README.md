# CTF challenges by eld

A collection of CTF challenges I authored across four 2026 events, mostly
**web exploitation** plus one binary exploitation challenge. Each folder ships
the full source and the Docker setup used to run it, so you can spin any of them
up locally and play.

## Challenges

| Challenge | Category | Difficulty | Event | Theme |
|---|---|---|---|---|
| [mbudi](web/mbudi) | Web | Medium | NCW 2026 Final | SQLi → `FILE` priv → webshell |
| [La Peace](web/LaPeace) | Web | Hard | IFEST 2026 Qualification | SQLi + SSRF + Log4Shell chain |
| [y](web/y) | Web | Medium | BeeFest 2026 Qualification | JWT `kid` path traversal → `.phar` RCE |
| [ehehe](web/ehehe) | Web | Warmup | CSC CTF Contest 2026 | `robots.txt` recon |
| [sawit](pwn/sawit) | Binary Exploitation | Easy | CSC CTF Contest 2026 | `gets()` struct overflow |

Each challenge has its own `README.md` (what it is, how to run it) and, where
useful, a `WRITEUP.md` with the intended solution.

## ⚠️ Spoilers

The flags are committed in each `challenge.yml`, and solutions live in the
`WRITEUP.md` files. If you want to actually play, avoid those files. The
original challenge servers are offline, so run the challenges locally with
Docker.

## Running a challenge

Most of these need Docker + Docker Compose:

```sh
cd web/<challenge>/src   # or wherever the compose file lives
docker compose up --build
```

See each challenge's README for the exact path and port.

## About

I mainly play and build web exploitation. Feedback and questions welcome —
open an issue.
