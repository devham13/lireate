#!/usr/bin/env python3
"""Extract A/B/D from plan branch, build passing quality, run browser_qa (390+1440)."""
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
TRIAL_CONTENT = Path("/tmp/lireate-nsp-plan-content")
TRIAL_BUILT = Path("/tmp/lireate-nsp-plan-built")
GROUPS = ("A", "B", "D")


def git_show(path: str) -> bytes | None:
    r = subprocess.run(
        ["git", "show", f"{PLAN_REF}:{path}"],
        cwd=REPO,
        capture_output=True,
    )
    if r.returncode != 0:
        return None
    return r.stdout


def plan_slugs() -> list[str]:
    rows = json.loads(PLAN.read_text(encoding="utf-8"))
    out: list[str] = []
    for row in rows:
        if row.get("group") not in GROUPS:
            continue
        slug = (row.get("slug") or "").strip()
        if slug:
            out.append(slug)
    return sorted(set(out))


def extract_content(slugs: list[str]) -> tuple[list[str], list[str]]:
    TRIAL_CONTENT.mkdir(parents=True, exist_ok=True)
    for old in TRIAL_CONTENT.glob("*.json"):
        old.unlink()
    found: list[str] = []
    missing: list[str] = []
    for slug in slugs:
        raw = git_show(f"{CONTENT_PREFIX}/{slug}.json")
        if raw is None:
            missing.append(slug)
            continue
        (TRIAL_CONTENT / f"{slug}.json").write_bytes(raw)
        found.append(slug)
    return found, missing


def quality_pass(slugs: list[str]) -> tuple[list[str], dict[str, str]]:
    ok: list[str] = []
    fail: dict[str, str] = {}
    env = os.environ.copy()
    env["LIREATE_NSP_CONTENT_DIR"] = str(TRIAL_CONTENT)
    for slug in slugs:
        r = subprocess.run(
            [sys.executable, str(SCRIPTS / "lireate_new_services_quality.py"), slug],
            cwd=REPO,
            env=env,
            capture_output=True,
            text=True,
        )
        if r.returncode == 0:
            ok.append(slug)
        else:
            tail = (r.stdout or r.stderr or "").strip().splitlines()
            fail[slug] = tail[-3:] if tail else ["quality fail"]
    return ok, fail


def main() -> int:
    subprocess.run(["git", "fetch", "origin", "cursor/new-services-plan"], cwd=REPO, check=False)
    slugs = plan_slugs()
    found, missing_remote = extract_content(slugs)
    quality_ok, quality_fail = quality_pass(found)

    if TRIAL_BUILT.exists():
        import shutil

        shutil.rmtree(TRIAL_BUILT)
    TRIAL_BUILT.mkdir(parents=True)
    env = os.environ.copy()
    env["LIREATE_NSP_CONTENT_DIR"] = str(TRIAL_CONTENT)
    env["LIREATE_NSP_BUILT_DIR"] = str(TRIAL_BUILT)
    env["LIREATE_NSP_SKIP_SITEMAP"] = "1"

    build_fail: dict[str, str] = {}
    for slug in quality_ok:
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
        if r.returncode != 0:
            build_fail[slug] = (r.stderr or r.stdout or "build fail")[-400:]

    subprocess.run(
        [
            sys.executable,
            "-c",
            "import os, sys; sys.path.insert(0, %r); os.environ['LIREATE_NSP_CONTENT_DIR']=%r; "
            "os.environ['LIREATE_NSP_BUILT_DIR']=%r; from pathlib import Path; "
            "from lireate_new_services_build import build_catalog; "
            "build_catalog(set(p.stem for p in Path(%r).glob('*.json')))"
            % (str(SCRIPTS), TRIAL_CONTENT, TRIAL_BUILT, TRIAL_CONTENT),
        ],
        cwd=SCRIPTS,
        env=env,
    )

    built_slugs = sorted(
        p.name
        for p in TRIAL_BUILT.iterdir()
        if p.is_dir() and p.name != "_lireate_nsp_shared" and (p / "index.php").is_file()
    )
    qa_r = subprocess.run(
        [
            sys.executable,
            str(SCRIPTS / "lireate_new_services_browser_qa.py"),
            "--start-server",
            "--port",
            "8784",
            "--widths",
            "390,1440",
        ],
        cwd=REPO,
        env={**env, "LIREATE_NSP_BUILT_DIR": str(TRIAL_BUILT)},
    )

    print("PLAN_BUILD_SUMMARY")
    print(" groups", ",".join(GROUPS))
    print(" plan_slugs", len(slugs))
    print(" content_on_branch", len(found), "missing_remote", len(missing_remote))
    print(" quality_ok", len(quality_ok), "quality_fail", len(quality_fail))
    print(" built_pages", len(built_slugs), "build_fail", len(build_fail))
    if missing_remote:
        print("MISSING_REMOTE", len(missing_remote))
    if quality_fail:
        print("QUALITY_FAIL")
        for s, msg in sorted(quality_fail.items())[:30]:
            print(" -", s, msg)
    if build_fail:
        print("BUILD_FAIL")
        for s, msg in sorted(build_fail.items())[:30]:
            print(" -", s, msg)
    return qa_r.returncode


if __name__ == "__main__":
    raise SystemExit(main())