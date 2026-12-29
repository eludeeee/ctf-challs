# y

- **Event:** BeeFest 2026 Qualification
- **Category:** Web Exploitation
- **Difficulty:** Medium

"PHAR CORP Seller Hub" — a single-file PHP app (`index.php`, routed via
`?page=`) styled as a seller dashboard. It hands out hand-rolled JWTs and lets
admins upload an avatar. Both of those are the problem.

## Stack

- `php:8.2-apache`
- A custom Apache conf (`docker/phar.conf`) maps `*.phar` to the PHP handler
- Flag at `/flag_0203cc75753ab94a5b7d4cc1ddf8b65d.txt` in the container

## Run it

```sh
cd src && ./start.sh        # or, from the challenge root:
docker compose up --build
# serves on http://localhost:7000
```

`generate_pdfs.py` regenerates the onboarding PDFs under `src/files/` (they
contain an in-story default password hint).

## Skills

- Reading a hand-rolled JWT implementation and spotting a `kid` path traversal
- Forging an admin token once you control the signing key
- Bypassing an upload extension blacklist using an Apache handler mapping
  (`.phar`) to get RCE

See [WRITEUP.md](WRITEUP.md).
