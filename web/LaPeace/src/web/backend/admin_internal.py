"""
admin-internal — RETIRED / UNUSED.

This standalone service is no longer run (removed from supervisord.conf). The ops
memo now lives at web1's localhost-gated `/admin` route (see web1_app.py), so the
SSRF entry is http://localhost:7000/admin. This file is kept for reference only.
"""
from flask import Flask, Response

app = Flask(__name__)

PAGE = """<!doctype html>
<html lang="en"><head><meta charset="utf-8">
<title>PurpleCraft Ops — Internal</title>
<style>
  :root{--bg1:#1a0b2e;--bg2:#2d1b4e;--panel:#241041;--border:#3d2a5c;
        --accent:#8b5cf6;--accent2:#a855f7;--text:#e9d5ff;--muted:#a78bca;
        --ok:#4ade80;--danger:#f87171;}
  body{margin:0;min-height:100vh;color:var(--text);
       background:linear-gradient(135deg,var(--bg1),var(--bg2));padding:32px;}
  .wrap{max-width:820px;margin:0 auto;}
  h1{font-size:20px;letter-spacing:1px;color:var(--accent2);
     text-shadow:0 0 14px rgba(168,85,247,.5);}
  .tag{display:inline-block;font-size:11px;color:#0b0416;background:var(--accent);
       padding:2px 8px;border-radius:4px;margin-left:8px;vertical-align:middle;}
  .card{background:var(--panel);border:1px solid var(--border);border-radius:10px;
        padding:18px 20px;margin:16px 0;box-shadow:0 0 20px rgba(139,92,246,.3);}
  .note h3{margin:0 0 6px;color:var(--accent);font-size:14px;}
  .meta{color:var(--muted);font-size:12px;margin-bottom:8px;}
  .highlight{border-color:var(--accent2);}
  code{background:#180a2c;color:#c4b5fd;padding:1px 6px;border-radius:4px;}
  footer{color:var(--muted);font-size:11px;margin-top:24px;text-align:center;}
  .status-ok{color:var(--ok);} .status-warn{color:#fbbf24;}
</style></head>
<body><div class="wrap">
  <h1>PurpleCraft Ops <span class="tag">INTERNAL</span></h1>
  <p class="meta">Operations dashboard · restricted to the internal network ·
     do not share externally.</p>

  <div class="card note">
    <h3>Scheduled Maintenance</h3>
    <div class="meta">ops-bot · 2026-08-25 · priority: low</div>
    Hub &amp; lobby nodes will restart during the maintenance window
    <b>Sun 03:00–03:30 UTC</b>. Expect ~2 min of downtime per node. Player data
    is unaffected. <span class="status-warn">status: planned</span>
  </div>

  <div class="card note">
    <h3>TODO: Database backups</h3>
    <div class="meta">dba · 2026-08-24 · priority: medium</div>
    Nightly <code>pg_dump</code> of the accounts DB is still writing to the old
    volume. Need to repoint the cron to the new backup bucket before next month.
    <span class="status-warn">status: open</span>
  </div>

  <div class="card note highlight">
    <h3>Voting site migration</h3>
    <div class="meta">ops · 2026-08-26 · priority: high</div>
    Reminder: the public voting site has <b>migrated</b>. The new instance is
    live at voting host <code>ip2</code> on port <code>7821</code>. Old
    <code>vote-legacy</code> box has been decommissioned — update any bookmarks
    and internal links to point at <code>http://ip2:7821/</code>.
    <span class="status-ok">status: done</span> — ops
  </div>

  <div class="card note">
    <h3>Node health</h3>
    <div class="meta">monitoring · live</div>
    hub-01 <span class="status-ok">OK</span> ·
    hub-02 <span class="status-ok">OK</span> ·
    db-01 <span class="status-ok">OK</span> ·
    edge-cache <span class="status-warn">degraded</span>
  </div>

  <footer>PurpleCraft internal ops · generated on the ops subnet · not for public access</footer>
</div></body></html>
"""


@app.route("/", methods=["GET"])
def index():
    return Response(PAGE, mimetype="text/html")


@app.route("/health", methods=["GET"])
def health():
    return Response("ok", mimetype="text/plain")


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=8080)
