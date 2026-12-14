"""Exercise the real HTTP helper over a loopback PHP server, without MySQL."""
import json
import os
from pathlib import Path
import socket
import subprocess
import tempfile
import time
import urllib.error
import urllib.request

HELPER = Path(__file__).resolve().parents[1] / "config" / "http.php"
ORIGIN = "http://localhost:5173"
FIXTURE = """<?php
require getenv('HTTP_TEST_HELPER');
api_request(['POST']);
$data = api_json_body();
if (($data['fail'] ?? false) === true) {
    api_server_error('Erro interno.');
}
echo json_encode(['id' => api_id($data['id'] ?? null), 'text' => api_text($data['text'] ?? '')]);
"""


def run():
    with tempfile.TemporaryDirectory() as directory:
        Path(directory, "index.php").write_text(FIXTURE, encoding="utf-8")
        with socket.socket() as sock:
            sock.bind(("127.0.0.1", 0))
            port = sock.getsockname()[1]
        env = dict(os.environ, HTTP_TEST_HELPER=str(HELPER), API_ALLOWED_ORIGINS=ORIGIN)
        server = subprocess.Popen(["php", "-S", f"127.0.0.1:{port}", "-t", directory],
                                  env=env, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
        try:
            for _ in range(50):
                try:
                    with socket.create_connection(("127.0.0.1", port), timeout=0.2):
                        break
                except OSError:
                    time.sleep(0.1)
            else:
                raise RuntimeError("PHP test server did not start")

            def request(method, body=None, origin=ORIGIN, content_type="application/json", requested=None):
                headers = {"Content-Type": content_type}
                if origin is not None:
                    headers["Origin"] = origin
                if requested is not None:
                    headers["Access-Control-Request-Method"] = requested
                req = urllib.request.Request(f"http://127.0.0.1:{port}/", data=body, headers=headers, method=method)
                try:
                    response = urllib.request.urlopen(req, timeout=5)
                except urllib.error.HTTPError as error:
                    response = error
                with response:
                    return response.status, response.headers, response.read()

            cases = [
                ("OPTIONS", None, ORIGIN, "application/json", "POST", 204),
                ("OPTIONS", None, ORIGIN, "application/json", "DELETE", 405),
                ("POST", b'{}', "https://unapproved.example", "application/json", None, 403),
                ("GET", None, ORIGIN, "application/json", None, 405),
                ("POST", b'{}', ORIGIN, "text/plain", None, 415),
                ("POST", b'{"id":1,"text":"' + b'a' * 1048576 + b'"}', ORIGIN, "application/json", None, 413),
                ("POST", b'{"id":1,"nested":' + b'[' * 70 + b'0' + b']' * 70 + b'}', ORIGIN, "application/json", None, 400),
                ("POST", b'{', ORIGIN, "application/json", None, 400),
                ("POST", b'[]', ORIGIN, "application/json", None, 400),
                ("POST", b'{"id":0}', ORIGIN, "application/json", None, 400),
                ("POST", b'{"id":[]}', ORIGIN, "application/json", None, 400),
                ("POST", b'{"id":1,"text":[]}', ORIGIN, "application/json", None, 400),
                ("POST", b'{"id":2,"text":" ok "}', ORIGIN, "application/json; charset=utf-8", None, 200),
                ("POST", b'{"id":2,"text":" ok "}', None, "application/json", None, 200),
                ("POST", b'{"fail":true}', ORIGIN, "application/json", None, 500),
            ]
            for method, body, origin, media, requested, expected in cases:
                status, headers, result = request(method, body, origin, media, requested)
                assert status == expected, (method, body, status, expected)
                assert headers.get("Access-Control-Allow-Origin") == (ORIGIN if origin == ORIGIN else None)
                assert headers.get("Cache-Control") == "no-store"
                if expected == 200:
                    assert json.loads(result) == {"id": 2, "text": "ok"}
                elif expected >= 400:
                    assert set(json.loads(result)) == {"erro"}
                else:
                    assert result == b""
            print(f"HTTP helper: {len(cases)} scenarios passed")
        finally:
            server.terminate()
            server.wait(timeout=5)


if __name__ == "__main__":
    run()
