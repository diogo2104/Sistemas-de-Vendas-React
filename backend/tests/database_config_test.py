"""Run with Python 3 and PHP CLI; no database or real credentials required."""

import json
import os
from pathlib import Path
import subprocess
import unittest


CONFIG = Path(__file__).resolve().parents[1] / "config" / "database.php"
PHP_CODE = (
    'register_shutdown_function(function () {'
    'fwrite(STDERR, "HTTP=" . http_response_code());'
    '}); require $argv[1];'
)


class DatabaseConfigTest(unittest.TestCase):
    def test_invalid_configuration_returns_generic_error(self):
        cases = [
            ("missing host", "DB_HOST", None),
            ("empty password", "DB_PASSWORD", ""),
            ("invalid port", "DB_PORT", "65536"),
            ("invalid database name", "DB_NAME", "test;invalid"),
            ("invalid host", "DB_HOST", "127.0.0.1;port=1"),
        ]
        for label, key, value in cases:
            with self.subTest(case=label):
                env = os.environ.copy()
                env.update(
                    DB_HOST="127.0.0.1",
                    DB_NAME="test_db",
                    DB_USER="test_user",
                    DB_PASSWORD="dummy-not-real",
                    DB_PORT="3306",
                )
                if value is None:
                    env.pop(key, None)
                else:
                    env[key] = value
                result = subprocess.run(
                    ["php", "-r", PHP_CODE, str(CONFIG)],
                    env=env,
                    capture_output=True,
                    text=True,
                    timeout=5,
                    check=True,
                )
                self.assertEqual(
                    json.loads(result.stdout),
                    {"erro": "Erro ao conectar ao banco de dados"},
                )
                self.assertIn("HTTP=500", result.stderr)
                self.assertNotIn("dummy-not-real", result.stdout + result.stderr)


if __name__ == "__main__":
    unittest.main(verbosity=2)
