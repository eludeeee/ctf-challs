# mbudi

- **Event:** NCW 2026 Final
- **Category:** Web Exploitation
- **Difficulty:** Medium

The Northwind Freight Terminal staff portal — a small PHP site where the
night-shift crew logs maintenance reports, views the staff roster, and searches
old reports through a "long-forgotten legacy page." That legacy search page is
where things go wrong.

## Stack

- PHP 8 + nginx + MariaDB, all in one Alpine container
- App under `/var/www/html`, DB seeded from `db/seed.sql`
- php-fpm runs as the `lucia` user; the flag lives in `/home/lucia/flag.txt`

## Run it

```sh
cd src
docker compose up --build
# web on http://localhost:9999, ssh bastion on :9998
```

## Skills

- SQL injection through a naive input "sanitizer" (blacklist bypass)
- Turning SQLi into file access via the MySQL `FILE` privilege
- Getting from a DB-level primitive to code execution and the flag

See [WRITEUP.md](WRITEUP.md) for the intended path.
