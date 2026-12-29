import json
import os
import sqlite3
import threading

INTERNAL_TOKEN_PATH_SEGMENT = os.environ.get("INTERNAL_TOKEN_PATH_SEGMENT", "ed727d3e4f0e")
INTERNAL_AUTH_HEADER = "X-Internal-Auth"
INTERNAL_AUTH_VALUE = os.environ.get(
    "INTERNAL_AUTH_VALUE",
    "c4951a8e5a30ec3d013a6532f22ddf37754e910a529c6f179c2ce19843de02",
)

FLASK_SECRET = os.environ.get("FLASK_SECRET", "purplecraft-not-a-challenge-secret")

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
SEED_DIR = os.environ.get("SEED_DIR", os.path.join(os.path.dirname(BASE_DIR), "seed"))
DATA_DIR = os.environ.get("DATA_DIR", "/data")
DIR_DB_PATH = os.path.join(DATA_DIR, "purplecraft_dir.db")
ACCOUNTS_DB_PATH = os.path.join(DATA_DIR, "purplecraft_accounts.db")

_seed_cache = {}
_seed_lock = threading.Lock()


def load_seed(name):
    with _seed_lock:
        if name not in _seed_cache:
            with open(os.path.join(SEED_DIR, f"{name}.json"), "r", encoding="utf-8") as fh:
                _seed_cache[name] = json.load(fh)
        return _seed_cache[name]


def valid_tokens():
    return list(load_seed("tokens").get("tokens", []))


AI_DECOY_TOKEN = "MC-9F2C7A0E4D1337NT"
DECOY_FLAG = "IFEST26{its_LAPEEEEEECEEEEEE}"


def is_decoy_token(tok):
    return tok == AI_DECOY_TOKEN


def token_is_registerable(tok):
    return tok in valid_tokens() or is_decoy_token(tok)


def get_accounts_db():
    os.makedirs(DATA_DIR, exist_ok=True)
    conn = sqlite3.connect(ACCOUNTS_DB_PATH)
    conn.row_factory = sqlite3.Row
    return conn


def get_dir_db():
    os.makedirs(DATA_DIR, exist_ok=True)
    conn = sqlite3.connect(DIR_DB_PATH)
    conn.row_factory = sqlite3.Row
    return conn


def get_dir_db_ro():
    conn = sqlite3.connect(f"file:{DIR_DB_PATH}?mode=ro", uri=True)
    conn.row_factory = sqlite3.Row
    conn.execute("PRAGMA query_only=ON")
    return conn


def init_db():
    acc = get_accounts_db()
    acc.execute(
        """CREATE TABLE IF NOT EXISTS users (
               id INTEGER PRIMARY KEY AUTOINCREMENT,
               username TEXT UNIQUE NOT NULL,
               password_hash TEXT NOT NULL,
               token_used TEXT NOT NULL,
               created_at TEXT DEFAULT (datetime('now'))
           )"""
    )
    acc.commit()
    acc.close()

    conn = get_dir_db()
    conn.execute(
        """CREATE TABLE IF NOT EXISTS servers (
               id INTEGER PRIMARY KEY, name TEXT, ip TEXT, votes INTEGER)"""
    )
    conn.execute("""CREATE TABLE IF NOT EXISTS app_config (k TEXT, v TEXT)""")

    if conn.execute("SELECT COUNT(*) FROM servers").fetchone()[0] == 0:
        for i, s in enumerate(load_seed("servers"), start=1):
            conn.execute(
                "INSERT INTO servers (id, name, ip, votes) VALUES (?,?,?,?)",
                (i, s.get("name", f"Server {i}"),
                 s.get("ip", f"play.server{i}.net"), int(s.get("votes", 0))),
            )
    if conn.execute("SELECT COUNT(*) FROM app_config").fetchone()[0] == 0:
        conn.executemany(
            "INSERT INTO app_config (k, v) VALUES (?, ?)",
            [
                ("site_version", "2.4.1"),
                ("maintenance_mode", "false"),
                ("cdn_base", "https://cdn.purplecraft.example"),
                ("internal_auth_value", INTERNAL_AUTH_VALUE),
            ],
        )
    conn.commit()
    conn.close()
