#!/usr/bin/env python3
"""Услуги: .lx-nav-shell не скрывается (кроме lx-patent-tool-no-topnav, @media print)."""
import pathlib
import re
import unittest

ROOT = pathlib.Path(__file__).resolve().parents[1]
SCAN_ROOTS = (
    ROOT / "template" / "css",
    ROOT.joinpath("pages", "services", "_shared"),
)
GLOB = "**/*.css"
SHELL_TAIL = re.compile(r"\.lx-nav-shell\s*$", re.I)
FORBIDDEN_BG_UNIFY_HIDE = re.compile(
    r"lireate-svc-body:not\(\.dogovory-layout\)\s*\.lx-nav-shell\s*\{[^}]*display\s*:\s*none",
    re.I | re.S,
)


def _strip_media_print_blocks(css):
    out = []
    i = 0
    n = len(css)
    while i < n:
        m = re.search(r"@media\s+print\b", css[i:], re.I)
        if not m:
            out.append(css[i:])
            break
        j = i + m.start()
        out.append(css[i:j])
        k = i + m.end()
        depth = 0
        opened = False
        while k < n:
            ch = css[k]
            if ch == "{":
                depth += 1
                opened = True
            elif ch == "}":
                depth -= 1
                if opened and depth == 0:
                    k += 1
                    break
            k += 1
        i = k
    return "".join(out)


class LxNavShellVisibleTests(unittest.TestCase):
    def _css_files(self):
        seen = set()
        for base in SCAN_ROOTS:
            if not base.is_dir():
                continue
            for p in sorted(base.glob(GLOB)):
                rp = p.resolve()
                if p.is_file() and rp not in seen:
                    seen.add(rp)
                    yield p
        for p in sorted((ROOT / "pages" / "services").glob("*/assets/lireate-shared/*.css")):
            rp = p.resolve()
            if rp not in seen:
                seen.add(rp)
                yield p

    def test_bg_unify_does_not_hide_service_nav_shell(self):
        path = ROOT / "template/css/lireate-site-warm-v1-bg-unify.css"
        text = path.read_text(encoding="utf-8")
        compact = re.sub(r"\s+", "", text)
        self.assertIsNone(FORBIDDEN_BG_UNIFY_HIDE.search(compact))
        self.assertIn("lxq-patent-tasks:not(.lx-patent-tool-no-topnav)", text)

    def test_bg_unify_prod_checksum(self):
        import hashlib

        path = ROOT / "template/css/lireate-site-warm-v1-bg-unify.css"
        digest = hashlib.md5(path.read_bytes()).hexdigest()
        self.assertEqual(digest, "7f5894e5a5671b9bc555be90c8a2beee")

    def test_no_display_none_on_lx_nav_shell_for_services(self):
        hide_in_block = re.compile(r"display\s*:\s*none", re.I)
        for path in self._css_files():
            if "lireate-no-visible-breadcrumbs" in path.name:
                continue
            text = _strip_media_print_blocks(path.read_text(encoding="utf-8"))
            for m in re.finditer(r"([^{]+)\{([^}]*)\}", text):
                block = m.group(2)
                if not hide_in_block.search(block):
                    continue
                for sel in m.group(1).split(","):
                    sel = sel.strip()
                    if not SHELL_TAIL.search(sel):
                        continue
                    if "lx-patent-tool-no-topnav" in sel:
                        continue
                    self.fail(
                        "display:none on .lx-nav-shell in {0}: {1!r}".format(
                            path.relative_to(ROOT), sel[:120]
                        )
                    )


if __name__ == "__main__":
    unittest.main()