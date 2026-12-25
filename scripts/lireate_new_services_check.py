#!/usr/bin/env python3
"""Validate new service content JSON and optional built output."""
from __future__ import annotations

import argparse
import json
import sys
from pathlib import Path

SCRIPTS = Path(__file__).resolve().parent
if str(SCRIPTS) not in sys.path:
    sys.path.insert(0, str(SCRIPTS))

from lireate_new_services_lib import (  # noqa: E402
    BUILT_DIR,
    CONTENT_DIR,
    collect_text_snippets,
    load_plan,
    normalize_url_path,
    plan_by_slug,
    plan_urls,
    text_char_count,
    url_to_slug,
    validate_content,
)


def check_duplicates(docs: list[dict]) -> list[str]:
    errors: list[str] = []
    titles = {}
    h1s = {}
    descs = {}
    for doc in docs:
        slug = doc.get("slug", "")
        for field, bag in (("title", titles), ("h1", h1s), ("description", descs)):
            val = (doc.get(field) or "").strip()
            if val in bag:
                errors.append(f"duplicate {field} {val!r}: {bag[val]} and {slug}")
            else:
                bag[val] = slug
    return errors


def check_internal_links(doc: dict, known_urls: set[str]) -> list[str]:
    import re

    errs: list[str] = []
    link_re = re.compile(r"\[([^\]]+)\]\(([^)]+)\)")

    def walk(val: str, ctx: str) -> None:
        for m in link_re.finditer(val or ""):
            url = m.group(2).strip()
            if url.startswith("https://"):
                continue
            if not url.startswith("/"):
                errs.append(f"{doc.get('slug')}: relative link without slash {url} in {ctx}")
                continue
            norm = normalize_url_path(url)
            slug = url_to_slug(norm)
            if slug and norm not in known_urls and slug not in plan_by_slug():
                errs.append(f"{doc.get('slug')}: unknown plan link {url} in {ctx}")

    def scan(obj, ctx: str) -> None:
        if isinstance(obj, str):
            walk(obj, ctx)
        elif isinstance(obj, list):
            for i, item in enumerate(obj):
                scan(item, f"{ctx}[{i}]")
        elif isinstance(obj, dict):
            for k, v in obj.items():
                scan(v, f"{ctx}.{k}")

    scan(doc, "doc")
    for rel in doc.get("related") or []:
        url = normalize_url_path(rel.get("url", ""))
        if url and not url.startswith("https://") and url_to_slug(url) is None:
            norm = normalize_url_path(url)
            live_ok = (
                "/findtz/",
                "/poisk_tovarnyh_znakov/",
                "/registraciya_tovarnogo_znaka/",
                "/registraciya-tovarnogo-znaka/",
                "/mktu",
                "/patent",
                "/uslugi/",
                "/contacts/",
                "/dogovory/",
                "/team/",
                "/portfolio/",
                "/prodlenie_tovarnogo_znaka/",
                "/registraciya_tovarnogo_znaka_vois/",
                "/private_data",
                "/politika_konfidencialnosti",
                "/registraciya_programm_evm/",
                "/vozrazhenie_protiv_registracii_tovarnogo_znaka/",
                "/spory_po_ispolzovaniju_tovarnogo_znaka/",
                "/annulirovanie_tovarnogo_znaka_chto_eto_i_kak_osuschestvit/",
                "/prekrashhenie_pravovoj_ohrany/",
            )
            if not any(norm.startswith(p) or norm == p for p in live_ok):
                errs.append(f"{doc.get('slug')}: related to unknown {url}")
    return errs


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--built", action="store_true", help="Also verify built folders exist for each content file")
    args = parser.parse_args()

    if not CONTENT_DIR.is_dir():
        print("missing content dir")
        return 1

    docs = []
    errors: list[str] = []
    for path in sorted(CONTENT_DIR.glob("*.json")):
        doc = json.loads(path.read_text(encoding="utf-8"))
        docs.append(doc)
        errors.extend(validate_content(doc, slug=path.stem))
        errors.extend(check_internal_links(doc, plan_urls()))

    errors.extend(check_duplicates(docs))

    plan = plan_by_slug()
    for doc in docs:
        slug = doc.get("slug")
        if slug not in plan:
            errors.append(f"{slug}: not in plan.json")

    if args.built:
        for path in sorted(CONTENT_DIR.glob("*.json")):
            slug = path.stem
            built = BUILT_DIR / slug
            if not (built / "index.php").is_file():
                errors.append(f"missing built output for {slug}")

    if errors:
        for err in errors[:40]:
            print(err)
        if len(errors) > 40:
            print(f"... and {len(errors) - 40} more")
        return 1

    print(f"STATUS: NEW_SERVICES_CHECK_OK ({len(docs)} content files)")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())