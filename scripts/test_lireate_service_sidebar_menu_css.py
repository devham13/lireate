#!/usr/bin/env python3
"""Standalone service pages with sidebar V7 must load lireate-sidebar-menu-01.css."""

import os
import subprocess
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
SERVICES = REPO / "pages" / "services"


def _render_index(index_path: Path) -> str:
    env = os.environ.copy()
    host = env.get("LIREATE_LINT_HTTP_HOST", "example.test")
    env["HTTP_HOST"] = host
    proc = subprocess.run(
        ["php", "-d", "display_errors=0", str(index_path)],
        cwd=str(REPO),
        capture_output=True,
        text=True,
        env=env,
        timeout=30,
        check=False,
    )
    if proc.returncode != 0:
        raise RuntimeError(
            "php render failed for {0}: {1}".format(index_path, proc.stderr[:500])
        )
    return proc.stdout


class ServiceSidebarMenuCssTests(unittest.TestCase):
    def test_indexes_with_sidebar_v7_include_menu_01_in_rendered_html(self):
        for index in sorted(SERVICES.glob("*/index.php")):
            if index.parent.name.startswith("_"):
                continue
            raw = index.read_text(encoding="utf-8")
            if "lireate_sitewide_sidebar_v7_render" not in raw:
                continue
            html = _render_index(index)
            self.assertIn(
                "lireate-sidebar-menu-01.css",
                html,
                msg=str(index.parent.name),
            )
            self.assertIn(
                "lireate-sitewide-sidebar-v7.css",
                html,
                msg=str(index.parent.name),
            )

    def test_dogovory_index_declares_sidebar_css_explicitly(self):
        raw = (SERVICES / "dogovory/index.php").read_text(encoding="utf-8")
        self.assertIn("lireate-sidebar-menu-01.css", raw)
        self.assertIn("lireate-sidebar-v7-explicit", raw)

    def test_zashchita_index_declares_sidebar_css_explicitly(self):
        raw = (SERVICES / "zashchita-avtorskih-prav/index.php").read_text(encoding="utf-8")
        self.assertIn("lireate-sidebar-menu-01.css", raw)
        self.assertIn("lireate-sidebar-v7-explicit", raw)


if __name__ == "__main__":
    unittest.main()