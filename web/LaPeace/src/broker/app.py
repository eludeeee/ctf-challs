import hashlib
import os
import threading
import time

import docker
from flask import Flask, jsonify, request

app = Flask(__name__)
_cli = docker.from_env()

IMAGE = os.environ.get("FOOTHOLD_IMAGE", "lapeace-foothold:latest")
NETWORK = os.environ.get("FOOTHOLD_NETWORK", "lapeace_ctf-net")
IDLE_TIMEOUT = os.environ.get("FOOTHOLD_IDLE_TIMEOUT", "600")
MEM = os.environ.get("FOOTHOLD_MEM", "512m")
PIDS = int(os.environ.get("FOOTHOLD_PIDS", "200"))
MAX_BOXES = int(os.environ.get("FOOTHOLD_MAX", "60"))
MAX_LIFETIME = int(os.environ.get("FOOTHOLD_MAX_LIFETIME", "7200"))
SHARED_TOKEN = os.environ.get("BROKER_TOKEN", "")
LABEL = "ctf.ftbox"

_lock = threading.Lock()


def box_name(user):
    return "ftbox-" + hashlib.sha1(user.encode()).hexdigest()[:12]


def _remove_quiet(name, c):
    """force-remove tolerating races. Footholds run with remove=True, so
    Docker's own autoremove, the _reaper() thread, or a concurrent /ensure
    may already be tearing this container down -> 409 'removal already in
    progress' (or it's already gone -> NotFound). Either way it's leaving;
    just wait for the name to be released so the next run() won't 409 on it."""
    try:
        c.remove(force=True)
    except docker.errors.NotFound:
        return
    except docker.errors.APIError as e:
        if getattr(e, "status_code", None) != 409 \
                and "already in progress" not in str(e).lower():
            raise
    for _ in range(25):
        try:
            _cli.containers.get(name)
        except docker.errors.NotFound:
            return
        time.sleep(0.2)


def _wait_ready(container, tries=25, delay=0.2):
    for _ in range(tries):
        try:
            rc, _ = container.exec_run(
                ["sh", "-c", "curl -sf -o /dev/null http://127.0.0.1:7681/ "
                             "|| nc -z 127.0.0.1 7681"],
            )
            if rc == 0:
                return True
        except docker.errors.APIError:
            pass
        time.sleep(delay)
    return False


@app.route("/ensure", methods=["POST"])
def ensure():
    if SHARED_TOKEN and request.headers.get("X-Broker-Token") != SHARED_TOKEN:
        return jsonify({"error": "forbidden"}), 403
    user = (request.get_json(silent=True) or {}).get("user", "")
    if not user or not isinstance(user, str) or len(user) > 64:
        return jsonify({"error": "bad user"}), 400

    name = box_name(user)
    with _lock:
        try:
            c = _cli.containers.get(name)
            if c.status == "running":
                return jsonify({"box": name}), 200
            _remove_quiet(name, c)
        except docker.errors.NotFound:
            pass

        live = _cli.containers.list(filters={"label": LABEL})
        if len(live) >= MAX_BOXES:
            return jsonify({"error": "capacity", "detail": "too many live footholds"}), 503

        try:
            c = _cli.containers.run(
                IMAGE,
                name=name,
                detach=True,
                remove=True,
                network=NETWORK,
                mem_limit=MEM,
                pids_limit=PIDS,
                cap_drop=["ALL"],
                security_opt=["no-new-privileges:true"],
                environment={"IDLE_TIMEOUT": str(IDLE_TIMEOUT)},
                labels={LABEL: "1", "ctf.ftbox.user": name},
            )
        except docker.errors.ImageNotFound:
            return jsonify({"error": "image missing",
                            "detail": f"build {IMAGE} first"}), 500
        except docker.errors.APIError as e:
            try:
                _cli.containers.get(name)
                return jsonify({"box": name}), 200
            except docker.errors.NotFound:
                return jsonify({"error": "spawn failed", "detail": str(e)}), 500

    _wait_ready(c)
    return jsonify({"box": name}), 200


@app.route("/healthz")
def healthz():
    return jsonify({"ok": True, "image": IMAGE, "network": NETWORK}), 200


def _reaper():
    while True:
        try:
            for c in _cli.containers.list(all=True, filters={"label": LABEL}):
                started = c.attrs.get("State", {}).get("StartedAt", "")
                try:
                    from datetime import datetime, timezone
                    ts = started[:19]
                    age = (datetime.now(timezone.utc)
                           - datetime.fromisoformat(ts).replace(tzinfo=timezone.utc)).total_seconds()
                except Exception:
                    age = 0
                if c.status != "running" or age > MAX_LIFETIME:
                    try:
                        c.remove(force=True)
                    except docker.errors.APIError:
                        pass
        except Exception:
            pass
        time.sleep(60)


threading.Thread(target=_reaper, daemon=True).start()

if __name__ == "__main__":
    app.run(host="0.0.0.0", port=int(os.environ.get("PORT", "8090")))
