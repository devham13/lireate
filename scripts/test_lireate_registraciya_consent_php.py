#!/usr/bin/env python3
"""PHP render: landing contact form — only PD consent checkbox (no marketing UI)."""

from __future__ import print_function

import subprocess
import sys
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
BLOCK = REPO / "pages/services/registraciya-tovarnogo-znaka/blocks/lireate-contact-form.inc.php"
SERVICE = REPO / "pages/services/registraciya-tovarnogo-znaka"


def main():
    import shutil

    if not shutil.which("php"):
        print("SKIP: php not in PATH (run in CI php56)")
        return 0
    php = """
$lireate_phone_tel = 'tel:+79600484957';
$lireate_phone_display = '+7 (960) 048-49-57';
$lireate_telegram = 'https://t.me/lireate_patent';
$lireate_whatsapp = 'https://wa.me/79600484957';
$lireate_max = 'https://max.ru/channel_lireate';
chdir(%r);
$_SERVER['DOCUMENT_ROOT'] = %r;
include %r;
""" % (str(SERVICE), str(SERVICE), str(BLOCK))
    proc = subprocess.run(
        ["php", "-r", php],
        stdout=subprocess.PIPE,
        stderr=subprocess.PIPE,
        cwd=str(REPO),
    )
    if proc.returncode != 0:
        sys.stderr.write(proc.stderr.decode("utf-8", "replace"))
        raise SystemExit(proc.returncode)
    html = proc.stdout.decode("utf-8", "replace")
    for needle in (
        'name="consent_request"',
        "/private_data",
        "/politika_konfidencialnosti",
        'id="lf-consent"',
        'name="consent_marketing_data"',
    ):
        if needle not in html:
            print("FAIL missing:", needle)
            return 1
    if "lireate-consent-marketing-combined" in html:
        print("FAIL: marketing checkbox must be hidden on registraciya landing")
        return 1
    print("ok registraciya consent php render")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())