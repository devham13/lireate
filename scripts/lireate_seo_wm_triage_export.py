#!/usr/bin/env python3
"""Export WM LOW_QUALITY + DUPLICATE paths to docs/seo-audit-2026-12/wm-triage.csv (paths only)."""

from __future__ import print_function

import csv
import os
import re
from pathlib import Path

REPO = Path(__file__).resolve().parent.parent
_default_store = REPO / "docs" / "seo-audit-2026-12" / "_wm_excluded.import.csv"
_store_env = os.environ.get("LIREATE_WM_TRIAGE_STORE", "").strip()
STORE = Path(_store_env) if _store_env else _default_store
OUT = REPO / "docs" / "seo-audit-2026-12" / "wm-triage.csv"


def path_only(url):
    if not url:
        return ""
    m = re.search(r"//[^/]+(/[^?,]*)", url)
    if m:
        return m.group(1) or "/"
    return url.split("?")[0]


def recommend(p, status):
    if status == "DUPLICATE":
        if re.match(r"^/\d+$", p):
            return "canonical_trailing_slash", "МКТУ без слэша — дубль с /N/"
        if p == "/&test":
            return "robots_cleanparam", "Тестовый query-параметр"
        return "canonical_review", "Сверить canonical/title с парным URL"
    if status == "LOW_QUALITY":
        if re.match(r"^/\d+/$", p):
            return "enrich_mktu_intro", "Расширить intro/FAQ класса МКТУ"
        if p.startswith("/portfolio"):
            return "portfolio_meta", "Усилить title/description кейса"
        if p == "/avtor/":
            return "person_schema_content", "Person schema + экспертный блок"
        return "blog_enrich", "Answer-first экран + ссылка на услугу"
    return "monitor", ""


def main():
    if not STORE.is_file():
        print("BLOCKER: missing store", STORE)
        return 2
    rows = []
    with STORE.open(encoding="utf-8") as fh:
        for r in csv.DictReader(fh):
            st = r.get("excluded_url_status", "")
            if st not in ("LOW_QUALITY", "DUPLICATE"):
                continue
            p = path_only(r.get("url", ""))
            act, why = recommend(p, st)
            rows.append((p, st, act, why, "queued"))
    OUT.parent.mkdir(parents=True, exist_ok=True)
    with OUT.open("w", encoding="utf-8", newline="") as fh:
        w = csv.writer(fh)
        w.writerow(["path", "wm_status", "recommended_action", "rationale", "repo_action_status"])
        w.writerows(rows)
    print("STATUS: WM_TRIAGE_EXPORT_OK rows={0}".format(len(rows)))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())