import html as _html
import os
import re
from urllib.parse import urlsplit

import requests
from flask import Flask, Response, render_template_string, request
from weasyprint import CSS, HTML

app = Flask(__name__)

PUBLIC_HOST = os.environ.get("PUBLIC_HOST", "127.0.0.1")

RENDER_TIMEOUT = int(os.environ.get("RENDER_TIMEOUT", "20"))
RENDER_RETRIES = int(os.environ.get("RENDER_RETRIES", "1"))
_CONNECT_TIMEOUT = 5
_MAX_BYTES = 25 * 1024 * 1024
_UA = "PurpleRender/3.0 (+headless)"
_FETCH_SUBRESOURCES = os.environ.get("RENDER_SUBRESOURCES", "0") == "1"
_SUBRES_TIMEOUT = 4

_WRAP_CSS = CSS(string=(
    "@page{size:A3 landscape;margin:12mm}"
    "pre,code{white-space:pre-wrap !important;overflow-wrap:anywhere !important;"
    "word-break:normal !important;font-size:10px}"
    "body{overflow-wrap:anywhere}"))

RECENT_RENDERS = [
    "https://example.com",
    "https://minecraft.net",
    "https://www.purplecraft.example/leaderboard",
    "https://status.purplecraft.example",
]

PAGE = """<!doctype html>
<html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>PurpleRender — URL to PDF</title>
<style>
  :root{--bg1:#080510;--bg2:#0f0920;--panel:#0d0819;--border:#2a1b4d;
        --accent:#a11cff;--accent2:#d000ff;--text:#e4d7fb;--muted:#8b76b4;
        --ok:#4ade80;--danger:#f87171;}
  body{margin:0;min-height:100vh;color:var(--text);
       font-family:'JetBrains Mono',ui-monospace,Menlo,Consolas,monospace;
       background:linear-gradient(135deg,var(--bg1),var(--bg2));}
  .top{display:flex;align-items:center;justify-content:space-between;
       padding:18px 28px;border-bottom:1px solid var(--border);}
  .brand{font-family:'Press Start 2P',monospace;font-size:15px;color:var(--accent2);
         text-shadow:0 0 18px rgba(208,0,255,.65);letter-spacing:1px;}
  .brand small{display:block;font-family:inherit;font-size:8px;color:var(--muted);
               margin-top:8px;letter-spacing:0;}
  .pill{font-size:11px;color:#0b0416;background:var(--accent);padding:5px 10px;border-radius:20px;}
  .wrap{max-width:820px;margin:40px auto;padding:0 20px;}
  .banner{background:linear-gradient(90deg,rgba(161,28,255,.22),rgba(208,0,255,.1));
          border:1px solid var(--accent);border-radius:10px;padding:12px 16px;margin-bottom:24px;
          font-size:13px;box-shadow:0 0 22px rgba(161,28,255,.32);}
  .banner b{color:var(--accent2);}
  .card{background:var(--panel);border:1px solid var(--border);border-radius:14px;
        padding:26px;box-shadow:0 0 26px rgba(161,28,255,.3);}
  h1{margin:0 0 4px;font-size:20px;color:var(--text);}
  .sub{color:var(--muted);font-size:12px;margin-bottom:22px;}
  label{display:block;font-size:12px;color:var(--muted);margin:16px 0 6px;letter-spacing:.5px;}
  input[type=text],textarea{width:100%;background:#180a2c;color:var(--text);
       border:1px solid var(--border);border-radius:9px;padding:12px 14px;font:inherit;font-size:14px;}
  input[type=text]:focus,textarea:focus{outline:none;border-color:var(--accent);
       box-shadow:0 0 0 3px rgba(161,28,255,.28);}
  textarea{min-height:78px;resize:vertical;}
  details{margin-top:10px;}
  summary{cursor:pointer;color:var(--accent);font-size:12px;}
  .hint{color:var(--muted);font-size:11px;margin-top:6px;}
  button{margin-top:22px;width:100%;background:linear-gradient(90deg,var(--accent),var(--accent2));
         color:#0b0416;font:inherit;font-weight:700;font-size:15px;border:none;border-radius:10px;
         padding:14px;cursor:pointer;box-shadow:0 0 22px rgba(161,28,255,.55);}
  button:hover{filter:brightness(1.08);}
  .recent{margin-top:30px;}
  .recent h3{font-size:12px;color:var(--muted);letter-spacing:1px;text-transform:uppercase;}
  .recent ul{list-style:none;padding:0;margin:8px 0 0;}
  .recent li{padding:9px 12px;border:1px solid var(--border);border-radius:8px;margin-bottom:7px;
             font-size:13px;color:var(--muted);display:flex;justify-content:space-between;}
  .recent li span.ok{color:var(--ok);font-size:11px;}
  .err{background:rgba(248,113,113,.12);border:1px solid var(--danger);color:#fecaca;
       border-radius:9px;padding:12px 14px;margin-top:18px;font-size:13px;white-space:pre-wrap;}
  footer{max-width:820px;margin:26px auto 60px;padding:0 20px;color:var(--muted);font-size:11px;
         display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;}
  a{color:var(--accent);text-decoration:none;}
  .rout{margin-top:18px;}
  .rstatus{font-size:12px;padding:9px 12px;border-radius:8px;border:1px solid var(--border);}
  .rstatus.busy{color:var(--accent2);border-color:var(--accent);}
  .rstatus.ok{color:var(--ok);border-color:var(--ok);}
  .rstatus.err{color:#fecaca;border-color:var(--danger);
       background:rgba(248,113,113,.12);white-space:pre-wrap;}
  .rlinks{margin-top:8px;font-size:12px;}
  .rframe{width:100%;height:520px;margin-top:12px;border:1px solid var(--border);
       border-radius:9px;background:#fff;}
  button[disabled]{filter:grayscale(.4) brightness(.8);cursor:progress;}
</style></head>
<body>
  <div class="top">
    <div class="brand">PurpleRender<small>URL → PDF ENGINE</small></div>
    <div style="display:flex;gap:10px;align-items:center;">
      <a class="pill" href="/admin"
         style="text-decoration:none;background:#2a1b4d;color:#e4d7fb;">Admin</a>
      <div class="pill">v2.4 · headless</div>
    </div>
  </div>
  <div class="wrap">
    <div class="banner">✨ <b>Pro plan</b> — unlimited renders, priority queue, and 4K raster
      output. <a href="#">Upgrade for $9/mo →</a></div>
    <div class="card">
      <h1>Render a URL to PDF</h1>
      <div class="sub">Paste a link and we'll fetch &amp; render it server-side. Supported
        schemes: <b>http / https</b>.</div>
      <form id="renderForm" method="POST" action="/render" target="_blank">
        <label for="url">URL</label>
        <input type="text" id="url" name="url" placeholder="https://example.com" autofocus
               value="{{ url_value }}">
        <details {{ open_attr }}>
          <summary>Advanced: custom request headers</summary>
          <label for="headers">Headers (one per line, <code>Name: Value</code>)</label>
          <textarea id="headers" name="headers"
            placeholder="X-Example: 1&#10;Authorization: Bearer ...">{{ headers_value }}</textarea>
          <div class="hint">Some internal/staging pages need auth headers to render.</div>
        </details>
        <button type="submit">Render to PDF</button>
      </form>
      {{ error_block|safe }}
      <div id="renderOut" class="rout" hidden>
        <div id="renderBar" class="rstatus"></div>
        <div id="renderLinks" class="rlinks"></div>
        <iframe id="renderFrame" class="rframe" title="Rendered PDF"></iframe>
      </div>
      <div class="recent">
        <h3>Recent renders</h3>
        <ul>
        {% for r in recent %}
          <li><span>{{ r }}</span><span class="ok">✓ rendered</span></li>
        {% endfor %}
        </ul>
      </div>
    </div>
  </div>
  <footer>
    <span>© 2026 PurpleRender · a PurpleCraft product</span>
    <span><a href="#">Docs</a> · <a href="#">API</a> · <a href="#">Status</a> · <a href="#">Privacy</a></span>
  </footer>
  <script>
  // Render via fetch so the address bar stays on "/" (no navigation to /render,
  // no stuck loading tab you can't refresh). The PDF is shown inline; a slow
  // render just spins the button while the page stays interactive. Falls back to
  // the plain form POST if JS is disabled.
  (function(){
    var form = document.getElementById('renderForm');
    if(!form || !window.fetch) return;
    var btn = form.querySelector('button[type=submit]');
    var out = document.getElementById('renderOut');
    var bar = document.getElementById('renderBar');
    var frame = document.getElementById('renderFrame');
    var links = document.getElementById('renderLinks');
    var lastUrl = null, label = btn ? btn.textContent : 'Render';
    form.addEventListener('submit', function(e){
      e.preventDefault();
      if(btn && btn.disabled) return;
      if(btn){ btn.disabled = true; btn.textContent = 'Rendering…'; }
      out.hidden = false;
      frame.removeAttribute('src');
      links.innerHTML = '';
      bar.className = 'rstatus busy';
      bar.textContent = 'Rendering… the page stays here, feel free to wait or edit the URL.';
      if(lastUrl){ URL.revokeObjectURL(lastUrl); lastUrl = null; }
      fetch('/render', { method: 'POST', body: new FormData(form) })
        .then(function(res){
          var ct = res.headers.get('content-type') || '';
          if(ct.indexOf('application/pdf') !== -1){
            return res.blob().then(function(blob){
              lastUrl = URL.createObjectURL(blob);
              frame.src = lastUrl;
              bar.className = 'rstatus ok';
              bar.textContent = 'Done.';
              var open = document.createElement('a');
              open.href = lastUrl; open.target = '_blank';
              open.rel = 'noopener'; open.textContent = 'Open in new tab';
              var dl = document.createElement('a');
              dl.href = lastUrl; dl.download = 'render.pdf'; dl.textContent = 'Download';
              links.appendChild(open);
              links.appendChild(document.createTextNode('  ·  '));
              links.appendChild(dl);
            });
          }
          return res.text().then(function(html){
            var msg = 'Render failed.';
            try {
              var doc = new DOMParser().parseFromString(html, 'text/html');
              var err = doc.querySelector('.err');
              if(err && err.textContent.trim()) msg = err.textContent.trim();
            } catch(_){}
            frame.removeAttribute('src');
            bar.className = 'rstatus err';
            bar.textContent = msg;
          });
        })
        .catch(function(err){
          frame.removeAttribute('src');
          bar.className = 'rstatus err';
          bar.textContent = 'Network error: ' + err;
        })
        .then(function(){
          if(btn){ btn.disabled = false; btn.textContent = label; }
        });
    });
  })();
  </script>
</body></html>
"""


def parse_headers(raw):
    pairs = []
    for line in (raw or "").splitlines():
        line = line.strip()
        if not line or ":" not in line:
            continue
        name, value = line.split(":", 1)
        name, value = name.strip(), value.strip()
        if name and re.match(r"^[A-Za-z0-9\-]+$", name):
            pairs.append((name, value))
    return pairs


@app.route("/", methods=["GET"])
def index():
    return render_template_string(
        PAGE, recent=RECENT_RENDERS, url_value="", headers_value="",
        open_attr="", error_block="",
    )


ADMIN_PAGE = """<!doctype html>
<html lang="en"><head><meta charset="utf-8">
<title>PurpleRender Ops — Internal</title>
<style>
  body{margin:0;padding:32px;color:#e4d7fb;
       font-family:'JetBrains Mono',ui-monospace,Menlo,Consolas,monospace;
       background:linear-gradient(135deg,#080510,#0f0920);}
  .wrap{max-width:760px;margin:0 auto;}
  h1{font-size:19px;color:#d000ff;text-shadow:0 0 16px rgba(208,0,255,.6);}
  .tag{font-size:11px;color:#0b0416;background:#a11cff;padding:2px 8px;border-radius:4px;margin-left:8px;}
  .card{background:#0d0819;border:1px solid #2a1b4d;border-radius:10px;padding:16px 20px;margin:14px 0;
        box-shadow:0 0 22px rgba(161,28,255,.3);}
  .card.hi{border-color:#d000ff;}
  h3{margin:0 0 6px;color:#a11cff;font-size:14px;}
  .meta{color:#8b76b4;font-size:12px;margin-bottom:8px;}
  code{background:#180a2c;color:#cbb3ff;padding:1px 6px;border-radius:4px;}
  .ok{color:#4ade80;} .warn{color:#fbbf24;}
  footer{color:#8b76b4;font-size:11px;margin-top:22px;text-align:center;}
</style></head>
<body><div class="wrap">
  <h1>PurpleRender Ops <span class="tag">INTERNAL</span></h1>
  <p class="meta">Operations panel · localhost-only · do not expose.</p>

  <div class="card"><h3>Scheduled Maintenance</h3>
    <div class="meta">ops-bot · 2026-08-25 · priority: low</div>
    Hub &amp; lobby nodes restart <b>Sun 03:00-03:30 UTC</b>. ~2 min downtime per node.
    <span class="warn">status: planned</span></div>

  <div class="card"><h3>TODO: Database backups</h3>
    <div class="meta">dba · 2026-08-24 · priority: medium</div>
    Nightly <code>pg_dump</code> still writes to the old volume. Repoint the cron
    before next month. <span class="warn">status: open</span></div>

  <div class="card hi"><h3>Voting site migration</h3>
    <div class="meta">ops · 2026-08-26 · priority: high</div>
    Reminder: the public voting site has <b>migrated</b>. New instance is live at
    <code>http://{{ public_host }}:7821/</code>. Old <code>vote-legacy</code> box is
    decommissioned - update internal links. <span class="ok">status: done</span> - ops</div>

  <div class="card"><h3>Node health</h3>
    <div class="meta">monitoring · live</div>
    hub-01 <span class="ok">OK</span> · hub-02 <span class="ok">OK</span> ·
    db-01 <span class="ok">OK</span> · edge-cache <span class="warn">degraded</span></div>

  <footer>PurpleRender internal ops · localhost only · not for public access</footer>
</div></body></html>
"""


@app.route("/admin", methods=["GET"])
def admin():
    remote = request.remote_addr or ""
    if remote not in ("127.0.0.1", "::1"):
        body = ("<!doctype html><html><head><meta charset='utf-8'>"
                "<title>403 Forbidden</title></head><body style='font-family:monospace;"
                "background:#080510;color:#e4d7fb;padding:40px'>"
                "<h1 style='color:#f87171'>403 Forbidden</h1>"
                "<p>You must be an administrator to view or edit this page.</p>"
                "</body></html>")
        return Response(body, status=403, mimetype="text/html")
    return Response(render_template_string(ADMIN_PAGE, public_host=PUBLIC_HOST),
                    mimetype="text/html")


_SSRF_BLOCK_EXACT = {
    "localhost", "localhost.localdomain", "ip6-localhost", "ip6-loopback",
    "127.0.0.1", "0.0.0.0", "0", "::", "::1", "::ffff:127.0.0.1",
    "2130706433",
    "0x7f000001", "0x7f.0.0.1",
    "0177.0.0.1", "017700000001",
    "token-api", "web1", "ip2", "admin-internal", "web", "mc-box", "foothold",
    "broker", "pc-web", "pc-broker", "pc-mc-box",
    "host.docker.internal", "gateway", "metadata", "metadata.google.internal",
    "169.254.169.254",
}
_SSRF_BLOCK_RE = [
    re.compile(r"^0x[0-9a-f]+$", re.I),
    re.compile(r"^10\.\d{1,3}\.\d{1,3}\.\d{1,3}$"),
    re.compile(r"^192\.168\.\d{1,3}\.\d{1,3}$"),
    re.compile(r"^172\.(1[6-9]|2\d|3[01])\.\d{1,3}\.\d{1,3}$"),
    re.compile(r"^169\.254\.\d{1,3}\.\d{1,3}$"),
    re.compile(r"^::ffff:.*$", re.I),
    re.compile(r".*\.(internal|local|localdomain)$", re.I),
]


def _ssrf_blocked(url):
    host = (urlsplit(url).hostname or "").strip().strip(".").lower()
    if not host:
        return None
    if host in _SSRF_BLOCK_EXACT:
        return host
    for rx in _SSRF_BLOCK_RE:
        if rx.match(host):
            return host
    return None


def _capped_get(url, extra_headers=None, timeout=None):
    """GET `url` with strict connect/read timeouts, following redirects, and a
    hard size cap. Returns (response, body_bytes). The tight (connect, read)
    timeout pair is what makes a stalled target fail fast instead of hanging."""
    headers = {"User-Agent": _UA, "Accept": "*/*"}
    if extra_headers:
        headers.update(extra_headers)
    to = timeout or (_CONNECT_TIMEOUT, RENDER_TIMEOUT)
    seen = 0
    while True:
        r = requests.get(url, headers=headers, allow_redirects=False, stream=True,
                         timeout=to)
        if r.is_redirect and seen < 5:
            loc = requests.compat.urljoin(url, r.headers.get("Location", ""))
            r.close()
            blocked = _ssrf_blocked(loc)
            if blocked:
                raise requests.exceptions.InvalidURL(
                    "redirect to filtered host '%s'" % blocked)
            url = loc
            seen += 1
            continue
        break
    body = bytearray()
    for chunk in r.iter_content(65536):
        body += chunk
        if len(body) > _MAX_BYTES:
            body = body[:_MAX_BYTES]
            break
    r.close()
    return r, bytes(body)


def _resource_fetcher(propagate_headers):
    """WeasyPrint url_fetcher for the sub-resources (images/CSS/fonts) a page pulls.

    By DEFAULT we do NOT fetch them: this tool exists to capture a page's own
    HTML/text server-side, and pulling every asset of a heavy real-world site
    serially — each up to the timeout — is exactly what made renders crawl to 17s+
    and time out. Skipping them makes every render fast and also shrinks the SSRF
    fan-out. The intended internal targets are self-contained (inline styles, no
    external assets), so their output is unchanged. `data:` URIs are always kept
    (they're inline, no fetch). Set RENDER_SUBRESOURCES=1 to fetch assets anyway
    (with a SHORT per-asset timeout so a slow asset still can't stall the render)."""
    from weasyprint.urls import default_url_fetcher

    def fetcher(url, timeout=None, ssl_context=None):
        if url.startswith("data:"):
            return default_url_fetcher(url)
        if not _FETCH_SUBRESOURCES:
            return {"string": b"", "mime_type": "application/octet-stream"}
        try:
            r, body = _capped_get(url, propagate_headers,
                                  timeout=(3, _SUBRES_TIMEOUT))
        except requests.exceptions.RequestException:
            return {"string": b"", "mime_type": "application/octet-stream"}
        ctype = (r.headers.get("content-type", "").split(";")[0].strip()
                 or "application/octet-stream")
        return {"string": body, "mime_type": ctype, "redirected_url": r.url}

    return fetcher


def _render_pdf(url, header_pairs):
    """Fetch `url` server-side (= the SSRF primitive) with the operator's custom
    headers, then render the response to PDF with WeasyPrint. A non-HTML body is
    wrapped in <pre> so JSON/text still renders as selectable, extractable text
    (the token-list step relies on `pdftotext` seeing the JSON, and the white-on-
    white honeypot span still lands in the PDF text layer)."""
    extra = {name: value for name, value in header_pairs}
    r, body = _capped_get(url, extra)
    ctype = r.headers.get("content-type", "").lower()
    text = body.decode(r.encoding or "utf-8", "replace")
    if "html" in ctype or "xml" in ctype:
        source = text
    else:
        source = ("<!doctype html><meta charset='utf-8'>"
                  "<pre style='font-family:monospace'>"
                  + _html.escape(text) + "</pre>")
    return HTML(string=source, base_url=r.url,
                url_fetcher=_resource_fetcher(extra)).write_pdf(stylesheets=[_WRAP_CSS])


@app.route("/render", methods=["POST"])
def render():
    url = (request.form.get("url") or "").strip()
    headers_raw = request.form.get("headers") or ""

    if not url:
        return _error_page(url, headers_raw, "Please provide a URL.")

    if not re.match(r"^https?://", url, re.I):
        url = "http://" + url

    blocked_host = _ssrf_blocked(url)
    if blocked_host:
        return _error_page(
            url, headers_raw,
            "Refused: target host '%s' is not permitted by the URL filter."
            % blocked_host,
        )

    header_pairs = parse_headers(headers_raw)
    last_err = "Could not render that URL."
    for _ in range(max(1, RENDER_RETRIES)):
        try:
            pdf = _render_pdf(url, header_pairs)
        except requests.exceptions.Timeout:
            return _error_page(
                url, headers_raw,
                "Render timed out — the target page was too slow or unreachable. "
                "Try a lighter URL.")
        except requests.exceptions.RequestException as e:
            emsg = str(e).lower()
            if "timeout" in emsg or "timed out" in emsg:
                return _error_page(
                    url, headers_raw,
                    "Render timed out — the target page was too slow or "
                    "unreachable. Try a lighter URL.")
            last_err = "Could not fetch that URL (%s)." % type(e).__name__
            continue
        except Exception as e:
            last_err = "Could not render that URL.\n\n%s" % (str(e)[:400])
            continue

        if pdf and pdf[:4] == b"%PDF":
            resp = Response(pdf, mimetype="application/pdf")
            resp.headers["Content-Disposition"] = "inline; filename=render.pdf"
            return resp
        last_err = "Renderer produced no output."

    return _error_page(url, headers_raw, last_err)


def _error_page(url, headers_raw, message):
    from markupsafe import escape
    error_block = f'<div class="err">{escape(message)}</div>'
    return render_template_string(
        PAGE, recent=RECENT_RENDERS, url_value=escape(url),
        headers_value=escape(headers_raw),
        open_attr="open" if headers_raw.strip() else "",
        error_block=error_block,
    )


if __name__ == "__main__":
    app.run(host="0.0.0.0", port=int(os.environ.get("PORT", "7000")))
