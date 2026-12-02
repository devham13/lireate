#!/usr/bin/env python3
"""List git sources that still expose visible marketing consent checkbox (pre-fix audit)."""

import re
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
MARKETING = re.compile(r'lireate-consent-marketing-combined', re.I)
PD = re.compile(r'name="consent_request"', re.I)
GATE = re.compile(r"lx_consent_show_marketing_checkbox")

SCAN_ROOTS = [
    REPO / "pages",
    REPO / "template",
    REPO / "deploy-patches",
    REPO / "tests/fixtures/live-render",
]

SKIP = re.compile(r"/(lireate-lead-consent-marketing\.js|capture_consent|test_|audit_consent)")


def main():
    rows = []
    for root in SCAN_ROOTS:
        if not root.is_dir():
            continue
        for path in sorted(root.rglob("*")):
            if not path.is_file() or path.suffix not in (".php", ".js", ".patch", ".inc.php", ".html"):
                continue
            rel = path.relative_to(REPO).as_posix()
            if SKIP.search(rel):
                continue
            text = path.read_text(encoding="utf-8", errors="replace")
            if not MARKETING.search(text):
                continue
            if GATE.search(text) and "if (!empty($lx_consent_show_marketing_checkbox)" in text:
                continue
            kind = "marketing+pd" if PD.search(text) else "marketing-only"
            rows.append((rel, kind))
    print("# Consent audit: sources with visible marketing checkbox class\n")
    for rel, kind in rows:
        print("- {0} ({1})".format(rel, kind))
    print("\nTotal: {0}".format(len(rows)))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())