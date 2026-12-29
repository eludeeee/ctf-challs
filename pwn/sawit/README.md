# sawit

- **Event:** CSC CTF Contest 2026
- **Category:** Binary Exploitation
- **Difficulty:** Easy

A classic beginner pwn: an unbounded `gets()` into a stack struct. The goal is
to overflow one struct member into another and set a magic value, while keeping
a guard string intact, to reach `win()`.

## Files

- `chall.c` — source
- `chall` — compiled binary (x86-64, `-fno-stack-protector -no-pie`)
- `Dockerfile` / `docker-compose.yml` — serves the binary over `socat` on port `50004`
- `dist.zip` — what players were given (source + binary + Dockerfile)

## Run it

```sh
docker compose up --build
# then
nc localhost 50004
```

Or run the binary directly:

```sh
./chall
```

## Skills

Stack layout of a struct, overflowing one field into the next with `gets()`,
and satisfying a `strcmp` guard plus an integer check at the same time.

See [WRITEUP.md](WRITEUP.md) for the intended solve.
