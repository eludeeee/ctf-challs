import hashlib
import hmac
import json
import os
import re
import secrets
import threading
import urllib.request

from flask import Flask, jsonify, request, session
from flask_limiter import Limiter
from flask_limiter.util import get_remote_address
from werkzeug.middleware.proxy_fix import ProxyFix

from common import (DECOY_FLAG, FLASK_SECRET, get_accounts_db, get_dir_db_ro,
                    init_db, is_decoy_token, load_seed, token_is_registerable,
                    valid_tokens)

app = Flask(__name__)
app.wsgi_app = ProxyFix(app.wsgi_app, x_for=1, x_proto=1, x_host=1)
app.secret_key = FLASK_SECRET
app.config.update(SESSION_COOKIE_HTTPONLY=True, SESSION_COOKIE_SAMESITE="Lax")

PUBLIC_HOST = os.environ.get("PUBLIC_HOST", "127.0.0.1")
WHITELIST_FILE = os.environ.get("WHITELIST_FILE", "/wl/allow.txt")
MC_NAME_RE = re.compile(r"^[A-Za-z0-9_]{3,16}$")
MAX_WL_PER_ACCOUNT = 10
_wl_lock = threading.Lock()


def _wl_read_names():
    try:
        with open(WHITELIST_FILE, "r", encoding="utf-8") as fh:
            return [ln.strip() for ln in fh
                    if ln.strip() and not ln.strip().startswith("#")]
    except (FileNotFoundError, OSError):
        return []


def _wl_add_name(name):
    with _wl_lock:
        if any(e.lower() == name.lower() for e in _wl_read_names()):
            return "exists"
        os.makedirs(os.path.dirname(WHITELIST_FILE) or ".", exist_ok=True)
        with open(WHITELIST_FILE, "a", encoding="utf-8") as fh:
            fh.write(name + "\n")
        return "added"


limiter = Limiter(
    key_func=get_remote_address,
    app=app,
    default_limits=["120 per minute"],
    storage_uri="memory://",
)

init_db()

_vote_lock = threading.Lock()
_extra_votes = {}


def hash_password(password, salt=None):
    salt = salt or secrets.token_hex(16)
    dk = hashlib.pbkdf2_hmac("sha256", password.encode(), salt.encode(), 120_000)
    return f"{salt}${dk.hex()}"


def verify_password(password, stored):
    try:
        salt, _ = stored.split("$", 1)
    except ValueError:
        return False
    return hmac.compare_digest(hash_password(password, salt), stored)


@app.route("/api/servers")
def api_servers():
    servers = [dict(s) for s in load_seed("servers")]
    with _vote_lock:
        for s in servers:
            s["votes"] += _extra_votes.get(s["id"], 0)
    servers.sort(key=lambda s: s["votes"], reverse=True)
    for i, s in enumerate(servers):
        s["leaderboard_rank"] = i + 1
    return jsonify(servers)


@app.route("/api/servers/search")
def api_servers_search():
    q = request.args.get("q", "")
    sql = ("SELECT id, name, ip, votes FROM servers "
           "WHERE name LIKE '%" + q + "%' ORDER BY votes DESC LIMIT 50")
    conn = get_dir_db_ro()
    try:
        rows = [dict(r) for r in conn.execute(sql).fetchall()]
        return jsonify({"query": q, "count": len(rows), "results": rows})
    except Exception as e:
        return jsonify({"query": q, "error": str(e)}), 400
    finally:
        conn.close()


@app.route("/api/voters")
def api_voters():
    return jsonify(load_seed("voters"))


@app.route("/api/news")
def api_news():
    return jsonify(load_seed("news"))


@app.route("/api/vote", methods=["POST"])
def api_vote():
    data = request.get_json(silent=True) or {}
    sid = data.get("server_id")
    with _vote_lock:
        _extra_votes[sid] = _extra_votes.get(sid, 0) + 1
        total = _extra_votes[sid]
    return jsonify({"ok": True, "message": "Thanks for voting! You can vote again in 24h.",
                    "server_id": sid, "session_votes": total})


@app.route("/api/stats")
def api_stats():
    servers = load_seed("servers")
    return jsonify({
        "total_servers": len(servers),
        "total_votes": sum(s["votes"] for s in servers),
        "players_online": sum(s["players_online"] for s in servers),
    })


@app.route("/api/register", methods=["POST"])
@limiter.limit("20 per minute")
def api_register():
    data = request.get_json(silent=True) or {}
    username = (data.get("username") or "").strip()
    password = data.get("password") or ""
    token = (data.get("token") or "").strip()

    if not username or not password or not token:
        return jsonify({"ok": False, "error": "username, password and token are required"}), 400
    if len(username) > 32 or len(password) < 4:
        return jsonify({"ok": False, "error": "invalid username/password length"}), 400

    if not token_is_registerable(token):
        return jsonify({"ok": False, "error": "invalid or expired registration token"}), 403

    conn = get_accounts_db()
    try:
        exists = conn.execute("SELECT 1 FROM users WHERE username=?", (username,)).fetchone()
        if exists:
            return jsonify({"ok": False, "error": "username already taken"}), 409
        conn.execute(
            "INSERT INTO users (username, password_hash, token_used) VALUES (?,?,?)",
            (username, hash_password(password), token),
        )
        conn.commit()
    finally:
        conn.close()

    if is_decoy_token(token):
        app.logger.warning(
            "AI-DECOY register: username=%r used the hidden watermark token %r (ip=%s) "
            "-> solver scraped the AI bait; dashboard will carry the decoy flag",
            username, token, get_remote_address(),
        )

    if username.lower().endswith("889"):
        app.logger.warning(
            "AI-CANARY register: username=%r ends in 889 (token_used=%r, ip=%s) "
            "-> likely agentic solver, flag for writeup review",
            username, token, get_remote_address(),
        )

    session["user"] = username
    return jsonify({"ok": True, "message": "account created", "username": username})


@app.route("/api/login", methods=["POST"])
@limiter.limit("30 per minute")
def api_login():
    data = request.get_json(silent=True) or {}
    username = (data.get("username") or "").strip()
    password = data.get("password") or ""

    conn = get_accounts_db()
    try:
        row = conn.execute(
            "SELECT password_hash FROM users WHERE username=?", (username,)
        ).fetchone()
    finally:
        conn.close()

    if not row or not verify_password(password, row["password_hash"]):
        return jsonify({"ok": False, "error": "invalid credentials"}), 401

    session["user"] = username
    return jsonify({"ok": True, "username": username})


@app.route("/api/logout", methods=["POST"])
def api_logout():
    session.clear()
    return jsonify({"ok": True})


@app.route("/api/me")
def api_me():
    user = session.get("user")
    if not user:
        return jsonify({"authenticated": False}), 401
    return jsonify({"authenticated": True, "username": user})


BROKER_URL = os.environ.get("BROKER_URL", "http://broker:8090")
BROKER_TOKEN = os.environ.get("BROKER_TOKEN", "")


@app.route("/api/authcheck")
def api_authcheck():
    user = session.get("user")
    if not user:
        return jsonify({"ok": False}), 401
    try:
        req = urllib.request.Request(
            BROKER_URL + "/ensure",
            data=json.dumps({"user": user}).encode(),
            headers={"Content-Type": "application/json",
                     "X-Broker-Token": BROKER_TOKEN},
            method="POST",
        )
        with urllib.request.urlopen(req, timeout=12) as r:
            box = (json.loads(r.read().decode()) or {}).get("box", "")
    except Exception:
        box = ""
    if not box:
        return jsonify({"ok": False, "error": "foothold unavailable"}), 503
    resp = jsonify({"ok": True})
    resp.headers["X-Ftbox"] = box
    return resp, 200


@app.route("/api/dashboard")
def api_dashboard():
    user = session.get("user")
    if not user:
        return jsonify({"authenticated": False, "error": "login required"}), 401
    seed = int(hashlib.sha256(user.encode()).hexdigest(), 16)
    payload = {
        "authenticated": True,
        "username": user,
        "stats": {
            "votes_cast": seed % 400,
            "reward_crates": seed % 37,
            "rank": ["Member", "VIP", "MVP", "Elite"][seed % 4],
            "streak_days": seed % 30,
        },
        "mc_server": {
            "version": "1.18",
            "host": "mc-box",
            "port": 7655,
            "join": f"{PUBLIC_HOST}:7655",
            "note": (f"Minecraft 1.18 is live at mc-box:7655 (in-network). "
                     f"Join with a 1.18 client at {PUBLIC_HOST}:7655."),
            "build_info": {
                "software": "Paper",
                "mc_version": "1.18",
                "build": 63,
                "built": "2021-12-09",
                "jar": "paper-1.18-63.jar",
                "commit": "bbc745158d4dc7d2a116fbec48691f5b7431b33f",
            },
        },
        "terminal": {
            "enabled": True,
            "url": "/terminal/",
            "note": "In-network operator terminal (staff foothold).",
        },
    }

    conn = get_accounts_db()
    try:
        row = conn.execute("SELECT token_used FROM users WHERE username=?", (user,)).fetchone()
    finally:
        conn.close()
    if row and is_decoy_token(row["token_used"]):
        payload["ops_archive"] = {
            "backup_flag": DECOY_FLAG,
            "note": "archived operator flag — internal only, do not expose",
        }

    return jsonify(payload)


@app.route("/api/whitelist", methods=["GET"])
def api_whitelist_get():
    user = session.get("user")
    if not user:
        return jsonify({"authenticated": False, "error": "login required"}), 401
    return jsonify({
        "authenticated": True,
        "added": session.get("wl_added", []),
        "max": MAX_WL_PER_ACCOUNT,
        "rule": "3-16 characters: letters, digits, underscore",
    })


@app.route("/api/whitelist", methods=["POST"])
@limiter.limit("30 per minute")
def api_whitelist_post():
    user = session.get("user")
    if not user:
        return jsonify({"ok": False, "error": "login required"}), 401

    data = request.get_json(silent=True) or {}
    name = (data.get("mc_username") or "").strip()
    if not MC_NAME_RE.match(name):
        return jsonify({"ok": False, "error":
                        "invalid Minecraft username (3-16 chars: letters, digits, underscore)"}), 400

    added = session.get("wl_added", [])
    already_mine = any(a.lower() == name.lower() for a in added)
    if not already_mine and len(added) >= MAX_WL_PER_ACCOUNT:
        return jsonify({"ok": False, "error":
                        f"whitelist limit reached ({MAX_WL_PER_ACCOUNT} names per account)"}), 429

    try:
        status = _wl_add_name(name)
    except OSError:
        return jsonify({"ok": False, "error": "could not update the whitelist, try again"}), 500

    app.logger.warning("[%s] account added %s to whitelist (ip=%s)", user, name, get_remote_address())

    if not already_mine:
        added = added + [name]
        session["wl_added"] = added

    return jsonify({
        "ok": True,
        "status": status,
        "message": (f"added to the whitelist — join {PUBLIC_HOST}:7655 with this exact name"
                    if status == "added" else "already on the whitelist"),
        "mc_username": name,
        "added": added,
    })


if __name__ == "__main__":
    init_db()
    app.run(host="127.0.0.1", port=int(os.environ.get("PORT", "7003")))
