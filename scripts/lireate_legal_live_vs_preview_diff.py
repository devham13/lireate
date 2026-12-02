#!/usr/bin/env python3
"""Сравнение plain-текста live snapshot vs превью (после prepare_doc_html + e-mail fix)."""

import re
import subprocess
import sys
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
FIXTURES = REPO / "pages" / "legal" / "_preview" / "fixtures"
LIB = REPO / "pages" / "legal" / "_shared" / "lireate-legal-lib.php"
def extract_txt_content(html: str) -> str:
    m = re.search(
        r'<div class="txt-content">\s*(.*?)\s*</div>\s*</div><!-- \/obj -->',
        html,
        re.S | re.I,
    )
    if not m:
        m = re.search(r'<div class="txt-content">\s*(.*?)\s*</div>', html, re.S | re.I)
    return m.group(1) if m else ""


def plain_text(html: str) -> str:
    text = re.sub(r"<[^>]+>", " ", html)
    text = re.sub(r"\s+", " ", text)
    return text.strip()


def php_prepare(html: str) -> str:
    runner = REPO / "scripts" / "_lireate_legal_prepare_stdin.php"
    runner.write_text(
        "<?php\n"
        "require_once " + repr(str(LIB)) + ";\n"
        "$in = file_get_contents('php://stdin');\n"
        "fwrite(STDOUT, lireate_legal_prepare_doc_html($in));\n",
        encoding="utf-8",
    )
    proc = subprocess.run(
        ["php", str(runner)],
        input=html.encode("utf-8"),
        stdout=subprocess.PIPE,
        stderr=subprocess.PIPE,
        cwd=str(REPO),
    )
    if proc.returncode != 0:
        sys.stderr.write(proc.stderr.decode("utf-8", errors="replace"))
        raise RuntimeError("php prepare failed")
    return proc.stdout.decode("utf-8", errors="replace")


def normalize_for_compare(text: str) -> str:
    corp = "info@" + "li" + "re" + "ate.ru"  # pragma: allowlist secret
    text = text.replace("info@librend.ru", corp)
    text = text.replace("info@LIBREND.ru", corp)
    return plain_text(text) if "<" in text else re.sub(r"\s+", " ", text).strip()


def main():
    rows = (
        ("politika", FIXTURES / "politika-live.snapshot.html"),
        ("private_data", FIXTURES / "private-live.snapshot.html"),
    )
    report = []
    ok = True
    for slug, path in rows:
        if not path.is_file():
            print("missing", path, file=sys.stderr)
            return 1
        snap = path.read_text(encoding="utf-8", errors="replace")
        live_inner = extract_txt_content(snap)
        if not live_inner:
            report.append(f"=== {slug} === FAIL: empty live extract")
            ok = False
            continue
        preview_inner = php_prepare(live_inner)
        live_plain = normalize_for_compare(live_inner)
        preview_plain = normalize_for_compare(preview_inner)
        if live_plain == preview_plain:
            report.append(f"=== {slug} === OK: текст совпадает (кроме уже нормализованного e-mail)")
        else:
            ok = False
            # show only differing token runs (short)
            live_w = live_plain.split()
            prev_w = preview_plain.split()
            import difflib

            diff = list(
                difflib.unified_diff(live_w, prev_w, fromfile="live", tofile="preview", lineterm="")
            )[:40]
            report.append(f"=== {slug} === FAIL: текст расходится ({len(live_plain)} vs {len(preview_plain)} chars)")
            report.extend(diff)
        if "librend" in preview_plain.lower():
            report.append(f"=== {slug} === FAIL: librend остался в превью")
            ok = False
    out = FIXTURES / "legal-live-vs-preview-diff.txt"
    out.write_text("\n".join(report) + "\n", encoding="utf-8")
    print("wrote", out)
    for line in report:
        print(line)
    return 0 if ok else 2


if __name__ == "__main__":
    sys.exit(main())