import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))

import web1_app


def test_parse_headers_accepts_valid_pairs():
    assert web1_app.parse_headers("X-Test: 1\nAuthorization: Bearer abc") == [
        ("X-Test", "1"),
        ("Authorization", "Bearer abc"),
    ]


def test_render_timeout_and_retry_settings_are_configurable():
    assert isinstance(web1_app.RENDER_TIMEOUT, int)
    assert web1_app.RENDER_TIMEOUT > 0
    assert isinstance(web1_app.RENDER_RETRIES, int)
    assert web1_app.RENDER_RETRIES >= 1
