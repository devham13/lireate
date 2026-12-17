#!/usr/bin/env python3
import pathlib
import sys
import tempfile
import unittest

sys.path.insert(0, str(pathlib.Path(__file__).resolve().parent))
import lireate_hosting_service_sidebar_guard as guard
import lireate_sitewide_sidebar_v7_install as sidebar_v7


class SidebarGuardTests(unittest.TestCase):
    def test_detects_v7_head_marker(self):
        with tempfile.TemporaryDirectory() as tmp:
            index = pathlib.Path(tmp) / "index.php"
            index.write_bytes(
                b"<html><head>" + sidebar_v7.HEAD.encode("utf-8") + b"</head><body></body></html>"
            )
            ok, reason = guard.standalone_index_has_sidebar_v7(index)
            self.assertTrue(ok, reason)

    def test_detects_php_render(self):
        with tempfile.TemporaryDirectory() as tmp:
            index = pathlib.Path(tmp) / "index.php"
            index.write_bytes(
                b"<?php lireate_sitewide_sidebar_v7_render(); ?><html></html>"
            )
            ok, _ = guard.standalone_index_has_sidebar_v7(index)
            self.assertTrue(ok)

    def test_accepts_sidebar_opt_out_marker(self):
        with tempfile.TemporaryDirectory() as tmp:
            index = pathlib.Path(tmp) / "index.php"
            index.write_bytes(
                b'<!DOCTYPE html><html><head>'
                + sidebar_v7.SIDEBAR_V7_OPT_OUT_BYTES
                + b'</head><body data-lsv7-opt-out="1" class="sk-page"></body></html>'
            )
            ok, reason = guard.standalone_index_has_sidebar_v7(index)
            self.assertTrue(ok, reason)

    def test_rejects_bare_lsv7_body(self):
        with tempfile.TemporaryDirectory() as tmp:
            index = pathlib.Path(tmp) / "index.php"
            index.write_bytes(b'<html><body class="lsv7-managed"></body></html>')
            ok, reason = guard.standalone_index_has_sidebar_v7(index)
            self.assertFalse(ok)
            self.assertIn("overlay missing", reason)


if __name__ == "__main__":
    unittest.main()