#!/usr/bin/env python3
"""Word counts for Webmaster LOW_QUALITY pages (before/after fix via local simulate)."""
from __future__ import print_function

import argparse
import json
import os
import re
import subprocess
import urllib.request
from html.parser import HTMLParser
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]  # pragma: allowlist secret
DATA = ROOT / "data"  # pragma: allowlist secret
_SITE = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").rstrip("/")
if not _SITE:
    _SITE = "https://lireate.ru"  # pragma: allowlist secret

SERVICE_SLUGS = {
    "avtorskie_prava": "avtorskie-prava-design",
    "prodlenie": "prodlenie-tovarnogo-znaka",
    "kitae": "registraciya-tovarnogo-znaka-v-kitae",
    "fail-slovesnogo": "patentnye-zadachi-fail-slovesnogo-znaka",
}

URLS = [
    ("mktu-20", _SITE + "/20/"),
    ("mktu-37", _SITE + "/37/"),
    ("mktu-42", _SITE + "/42/"),
    ("avtorskie_prava", _SITE + "/avtorskie_prava/"),
    ("prodlenie", _SITE + "/prodlenie_tovarnogo_znaka/"),
    ("kitae", _SITE + "/registraciya_tovarnogo_znaka_v_kitae/"),
    ("fail-slovesnogo", _SITE + "/patentnye-zadachi/fail-slovesnogo-znaka/"),
]
for slug in (
    "avenue-deluxe",
    "avtopravo",
    "bentax",
    "berti",
    "doza",
    "elisa-hotels",
    "emiz",
    "estetic",
    "happy-mind",
    "nerud-grupp",
    "strigoon",
    "svoya-kultura",
    "vf",
):
    URLS.append(("portfolio-%s" % slug, _SITE + "/portfolio/%s/" % slug))


class TextExtractor(HTMLParser):
    VOID = frozenset(
        [
            "area",
            "base",
            "br",
            "col",
            "embed",
            "hr",
            "img",
            "input",
            "link",
            "meta",
            "param",
            "source",
            "track",
            "wbr",
        ]
    )

    def __init__(self):
        HTMLParser.__init__(self)
        self.skip = set(["script", "style", "noscript"])
        self.stack = []
        self.parts = []

    def handle_starttag(self, tag, attrs):
        if tag in self.skip:
            self.stack.append("__SKIP__")
        elif tag not in self.VOID:
            self.stack.append(tag)

    def handle_endtag(self, tag):
        if tag in self.VOID:
            return
        if self.stack and self.stack[-1] == "__SKIP__":
            self.stack.pop()
        if self.stack and self.stack[-1] == tag:
            self.stack.pop()

    def handle_data(self, data):
        if "__SKIP__" in self.stack:
            return
        t = data.strip()
        if t:
            self.parts.append(t)


def words_in_html(html):
    p = TextExtractor()
    p.feed(html)
    text = " ".join(p.parts)
    text = re.sub(r"\s+", " ", text)
    return len(re.findall(r"[а-яА-ЯёЁa-zA-Z0-9]+(?:-[а-яА-ЯёЁa-zA-Z0-9]+)*", text))


def fetch(url):
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
    return urllib.request.urlopen(req, timeout=60).read().decode("utf-8", "replace")


def render_service(slug):
    from lireate_service_lint import _render_service_html

    service_dir = ROOT.joinpath("pages", "services", slug)  # pragma: allowlist secret
    return _render_service_html(service_dir)


def apply_output_fixes(html, request_uri="/"):
    snippet = ROOT / "tmp-wordcount-fix.php"
    snippet.write_text(
        "<?php\n"
        "$_SERVER['REQUEST_URI'] = " + repr(request_uri) + ";\n"
        "chdir(dirname(__FILE__) . '/..');\n"
        "require 'data/lireate-seo-output-fixes.inc.php';\n"
        "require 'data/lireate-seo-runtime.php';\n"
        "$html = " + repr(html) + ";\n"
        "echo lireate_seo_apply_output_fixes($html);\n",
        encoding="utf-8",
    )
    proc = subprocess.run(["php", str(snippet)], capture_output=True, text=True, cwd=str(ROOT))
    if proc.returncode != 0:
        raise RuntimeError(proc.stderr)
    return proc.stdout


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--json", action="store_true")
    args = ap.parse_args()
    import sys

    sys.path.insert(0, str(ROOT / "scripts"))
    rows = []
    for label, url in URLS:
        err = ""
        html = fetch(url)
        before = words_in_html(html)
        after = before
        source = ""
        try:
            from urllib.parse import urlparse

            path = urlparse(url).path
            if re.match(r"^/(?:\d{1,2}|portfolio)/", path):
                after = words_in_html(apply_output_fixes(html, path))
                source = (
                    "data/lireate-seo-mktu-class-prose.json + output-fixes"
                    if "/portfolio/" not in path
                    else "data/lireate-portfolio-case-prose.json + output-fixes"
                )
            elif label in SERVICE_SLUGS:
                rendered = render_service(SERVICE_SLUGS[label])
                if rendered:
                    after = words_in_html(rendered)
                    source = "pages/services/%s/index.php" % SERVICE_SLUGS[label]
        except Exception as exc:
            after = -1
            err = str(exc)
        rows.append(
            {
                "label": label,
                "url": url,
                "before": before,
                "after": after,
                "source": source,
                "error": err,
            }
        )
    if args.json:
        print(json.dumps(rows, ensure_ascii=False, indent=2))
        return
    for r in rows:
        print("%s\t%d\t%d\t%s" % (r["label"], r["before"], r["after"], r["url"]))


if __name__ == "__main__":
    main()