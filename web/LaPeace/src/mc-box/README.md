# mc-box — Paper server jar not included

To keep the repo light (and to avoid redistributing a third-party server
binary), `server.jar` is **not committed**. The Dockerfile expects it here:

```
src/mc-box/server.jar
```

Drop in a **Paper 1.18** build before building the image. The original
challenge used:

- software: Paper
- mc_version: 1.18
- build: 63  (jar `paper-1.18-63.jar`)

Download a matching build from the PaperMC downloads API / archive and save it
as `src/mc-box/server.jar`, then:

```sh
docker compose up --build mc-box
```

The two custom plugins (`AuthMe.jar`, `PurpleWhitelist.jar`, `ChatGuard.jar`)
and their sources under `plugins-src/` are included. See each `BUILD.md` to
recompile them.
