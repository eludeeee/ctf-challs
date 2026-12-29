# ehehe

- **Event:** CSC CTF Contest 2026
- **Category:** Web Exploitation
- **Difficulty:** Warmup

A gentle intro-to-recon challenge. A "SYSTEM OFFLINE" maintenance page hides a
trail of directories you're meant to discover the right way — by reading
`robots.txt`, not by brute-forcing (the challenge text politely asks you not to
hammer the box).

## Run it

```sh
docker compose up --build
# serves on http://localhost:60001
```

## The idea (mild spoiler)

Start at `/robots.txt`. The `Disallow` entries point the way, and each page
nudges you to the next one. One of the pages holds a long blob worth decoding;
another is a tongue-in-cheek OSINT bonus, not part of the flag.

The flag is in `challenge.yml`. No separate writeup — the whole point is to
follow the breadcrumbs yourself.
