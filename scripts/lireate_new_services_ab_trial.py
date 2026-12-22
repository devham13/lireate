#!/usr/bin/env python3
"""Trial build plan groups A+B from origin/cursor/new-services-plan (no commit)."""
from __future__ import annotations

import json
import os
import subprocess
import sys
from pathlib import Path

SCRIPTS = Path(__file__).resolve().parent
REPO = SCRIPTS.parent
PLAN = REPO / "data" / "new-service-pages" / "plan.json"
PLAN_REF = "origin/cursor/new-services-plan"
CONTENT_PREFIX = "data/new-service-pages/content"
TRIAL_CONTENT = Path("/tmp/lireate-nsp-ab-content")
TRIAL_BUILT = Path("/tmp/lireate-nsp-ab-built")


def git_show(path: str) -> bytes | None:
    r = subprocess.run(
        ["git", "show", f"{PLAN_REF}:{path}"],
        cwd=REPO,
        capture_output=True,
    )
    if r.returncode != 0:
        return None
    return r.stdout


def ab_slugs() -> list[str]:
    rows = json.loads(PLAN.read_text(encoding="utf-8"))
    out: list[str] = []
    for row in rows:
        if row.get("group") not in ("A", "B"):
            continue
        slug = (row.get("slug") or "").strip()
        if slug:
            out.append(slug)
    return sorted(set(out))


def extract_content(slugs: list[str]) -> list[str]:
    TRIAL_CONTENT.mkdir(parents=True, exist_ok=True)
    for old in TRIAL_CONTENT.glob("*.json"):
        old.unlink()
    ok: list[str] = []
    for slug in slugs:
        raw = git_show(f"{CONTENT_PREFIX}/{slug}.json")
        if raw is None:
            continue
        (TRIAL_CONTENT / f"{slug}.json").write_bytes(raw)
        ok.append(slug)
    return ok


def main() -> int:
    slugs = ab_slugs()
    found = extract_content(slugs)
    if not found:
        print("AB_TRIAL_FAIL: no content extracted from", PLAN_REF)
        return 1

    if TRIAL_BUILT.exists():
        import shutil

        shutil.rmtree(TRIAL_BUILT)
    TRIAL_BUILT.mkdir(parents=True)

    env = os.environ.copy()
    env["LIREATE_NSP_CONTENT_DIR"] = str(TRIAL_CONTENT)
    env["LIREATE_NSP_BUILT_DIR"] = str(TRIAL_BUILT)
    env["LIREATE_NSP_SKIP_SITEMAP"] = "1"
    built_ok: list[str] = []
    build_fail: list[str] = []
    for slug in found:
        r = subprocess.run(
            [
                sys.executable,
                str(SCRIPTS / "lireate_new_services_build.py"),
                "--only",
                slug,
                "--skip-catalog",
            ],
            cwd=REPO,
            env=env,
            capture_output=True,
            text=True,
        )
        if r.returncode == 0:
            built_ok.append(slug)
        else:
            build_fail.append(slug)
    env["LIREATE_NSP_SKIP_SITEMAP"] = "1"
    subprocess.run(
        [
            sys.executable,
            "-c",
            "import os; os.environ.setdefault('LIREATE_NSP_CONTENT_DIR', '%s'); os.environ.setdefault('LIREATE_NSP_BUILT_DIR', '%s'); "
            "from lireate_new_services_build import build_catalog; "
            "from pathlib import Path; "
            "build_catalog(set(p.stem for p in Path('%s').glob('*.json')))"
            % (TRIAL_CONTENT, TRIAL_BUILT, TRIAL_CONTENT),
        ],
        cwd=SCRIPTS,
        env=env,
    )

    print("AB_TRIAL_BUILT", len(built_ok), "slugs in", TRIAL_BUILT)
    if build_fail:
        print("AB_TRIAL_BUILD_FAIL", len(build_fail), "slugs")
        for slug in build_fail[:40]:
            print(" -", slug)
        if len(build_fail) > 40:
            print(" ...", len(build_fail) - 40, "more")
    missing = sorted(set(slugs) - set(found))
    if missing:
        print("AB_TRIAL_MISSING", len(missing), "slugs without content on", PLAN_REF)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())