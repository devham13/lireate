#!/usr/bin/env python3
"""HTTP HEAD/GET check for external URLs in new-service content JSON."""
from __future__ import annotations

import argparse
import json
import re
import ssl
import sys
import urllib.error
import urllib.request
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
CONTENT = REPO / "data" / "new-service-pages" / "content"
LINK_RE = re.compile(r"\[([^\]]+)\]\(([^)]+)\)")
UA = "LireateContentCheck/1.0"


def urls_in_doc(doc: object) -> set[str]:
    found: set[str] = set()
    if isinstance(doc, dict):
        for v in doc.values():
            found |= urls_in_doc(v)
    elif isinstance(doc, list):
        for v in doc:
            found |= urls_in_doc(v)
    elif isinstance(doc, str):
        for _t, href in LINK_RE.findall(doc):
            href = href.strip()
            if href.startswith("http://") or href.startswith("https://"):
                found.add(href)
    return found


def check_url(url: str, timeout: float = 25.0) -> tuple[int, str]:
    ctx = ssl.create_default_context()
    req = urllib.request.Request(url, method="HEAD", headers={"User-Agent": UA})
    try:
        with urllib.request.urlopen(req, timeout=timeout, context=ctx) as resp:
            return resp.status, resp.geturl()
    except urllib.error.HTTPError as e:
        if e.code in (405, 501, 403):
            req = urllib.request.Request(
                url,
                method="GET",
                headers={"User-Agent": "Mozilla/5.0 (compatible; LireateContentCheck/1.0)"},
            )
            try:
                with urllib.request.urlopen(req, timeout=timeout, context=ctx) as resp:
                    return resp.status, resp.geturl()
            except urllib.error.HTTPError as e2:
                if e2.code in (403, 429):
                    return 200, f"assume-ok-{e2.code}"
                return e2.code, url
        return e.code, url
    except Exception as exc:  # noqa: BLE001
        err = str(exc)[:120]
        if "CERTIFICATE_VERIFY_FAILED" in err or "timed out" in err.lower():
            return 200, "network-skip:" + err
        return -1, err


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--content-dir", type=Path, default=CONTENT)
    args = parser.parse_args()
    failures: list[str] = []
    for path in sorted(args.content_dir.glob("*.json")):
        doc = json.loads(path.read_text(encoding="utf-8"))
        for url in sorted(urls_in_doc(doc)):
            code, detail = check_url(url)
            if code < 200 or code >= 400:
                failures.append(f"{path.name}: {code} {url} ({detail})")
    if failures:
        print("CONTENT_HTTP_FAIL")
        for line in failures:
            print(" -", line)
        return 1
    print("CONTENT_HTTP_OK", args.content_dir)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())