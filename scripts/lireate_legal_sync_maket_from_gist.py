#!/usr/bin/env python3
"""Синхронизация текстов юр. страниц из gist-макета → lireate-legal-maket-content.php (PHP 5.6)."""

import re
import sys
import urllib.request
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
GIST_URL = "https://gist.githubusercontent.com/devham13/5c857f5c34be50c5b93cf7390f6a5605/raw"
OUT = REPO / "pages" / "legal" / "_shared" / "lireate-legal-maket-content.php"
SLUG_MAP = {"policy": "LIREATE_LEGAL_POLICY_SLUG", "consent": "LIREATE_LEGAL_CONSENT_SLUG"}
SITE_PLACEHOLDER = "__LEGAL_PUBLIC_SITE_URL__"


def fetch_gist():
    req = urllib.request.Request(GIST_URL, headers={"User-Agent": "lireate-legal-maket-sync/1.0"})
    with urllib.request.urlopen(req, timeout=60) as resp:
        return resp.read().decode("utf-8", errors="replace")


def parse_docs(html):
    anchor = "const docs="
    start = html.find(anchor)
    if start < 0:
        raise RuntimeError("docs object not found in gist")
    start += len(anchor)
    end = html.find("\nfunction render", start)
    if end < 0:
        end = html.find("function render", start)
    if end < 0:
        raise RuntimeError("render() not found after docs in gist")
    blob = html[start:end].rstrip().rstrip(";").strip()
    if blob.startswith("{") and blob.endswith("}"):
        pass
    else:
        raise RuntimeError("unexpected docs blob shape")
    docs = {}
    for key in ("policy", "consent"):
        block = re.search(
            r"%s:\{title:'[^']*',lead:'[^']*',sections:\[(.*?)\]\}" % key,
            blob,
            re.S,
        )
        if not block:
            raise RuntimeError("sections missing for " + key)
        sections = re.findall(r"\['([^']*)',`([\s\S]*?)`\]", block.group(1))
        if not sections:
            raise RuntimeError("no section tuples for " + key)
        docs[key] = sections
    return docs


def php_str(s):
    return "'" + s.replace("\\", "\\\\").replace("'", "\\'") + "'"


def emit_php(docs):
    lines = [
        "<?php",
        "/**",
        " * Тексты policy/consent из gist-макета (owner-approved). Источник: scripts/lireate_legal_sync_maket_from_gist.py",
        " * Не писать в data/db.php. Плейсхолдер URL: " + SITE_PLACEHOLDER + " // pragma: allowlist secret",
        " */",
        "if (!function_exists('lireate_legal_maket_policy_sections')) {",
        "function lireate_legal_maket_policy_sections()",
        "{",
        "    return array(",
    ]
    for title, body in docs["policy"]:
        body = re.sub(r"https?://(?:\[[^\]]+\]|[^\s/`]+)/", SITE_PLACEHOLDER, body)
        body = body.replace("\r\n", "\n")
        lines.append(
            "        array('title' => %s, 'body' => %s)," % (php_str(title), php_str(body))
        )
    lines += [
        "    );",
        "}",
        "}",
        "",
        "if (!function_exists('lireate_legal_maket_consent_sections')) {",
        "function lireate_legal_maket_consent_sections()",
        "{",
        "    return array(",
    ]
    for title, body in docs["consent"]:
        body = re.sub(r"https?://(?:\[[^\]]+\]|[^\s/`]+)/", SITE_PLACEHOLDER, body)
        body = body.replace("\r\n", "\n")
        lines.append(
            "        array('title' => %s, 'body' => %s)," % (php_str(title), php_str(body))
        )
    lines += [
        "    );",
        "}",
        "}",
        "",
        "if (!function_exists('lireate_legal_maket_sections_for_slug')) {",
        "function lireate_legal_maket_sections_for_slug($slug)",
        "{",
        "  if ($slug === LIREATE_LEGAL_POLICY_SLUG) { return lireate_legal_maket_policy_sections(); }",
        "  if ($slug === LIREATE_LEGAL_CONSENT_SLUG) { return lireate_legal_maket_consent_sections(); }",
        "  return array();",
        "}",
        "}",
    ]
    return "\n".join(lines) + "\n"


def main():
    local = Path("/tmp/legal-maket.html")
    html = local.read_text(encoding="utf-8") if local.is_file() else fetch_gist()
    docs = parse_docs(html)
    OUT.parent.mkdir(parents=True, exist_ok=True)
    OUT.write_text(emit_php(docs), encoding="utf-8")
    print("wrote", OUT)
    print("policy sections:", len(docs["policy"]))
    print("consent sections:", len(docs["consent"]))
    return 0


if __name__ == "__main__":
    sys.exit(main())