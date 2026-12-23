#!/usr/bin/env python3
"""Regenerate data/lireate-warm-exclusions.generated.php from new-service-pages plan."""

from __future__ import annotations

import json
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
PLAN = REPO / "data" / "new-service-pages" / "plan.json"
OUT = REPO / "data" / "lireate-warm-exclusions.generated.php"

HEADER = """<?php
/**
 * Slugs excluded from site-wide warm CSS (PR #291 new-service-pages).
 * @generated — run: python3 scripts/lireate_warm_exclusions_codegen.py
 */
"""


def main():
    rows = json.loads(PLAN.read_text(encoding="utf-8"))
    slugs = []
    for row in rows:
        slug = (row.get("slug") or "").strip()
        if slug:
            slugs.append(slug)
    slugs = sorted(set(slugs))
    if len(slugs) < 170:
        raise SystemExit("expected ~178 slugs, got {0}".format(len(slugs)))

    lines = [HEADER, "if (!function_exists('lireate_warm_excluded_new_service_slugs')) {\n"]
    lines.append("    function lireate_warm_excluded_new_service_slugs()\n    {\n")
    lines.append("        static $slugs = null;\n")
    lines.append("        if ($slugs !== null) {\n")
    lines.append("            return $slugs;\n")
    lines.append("        }\n")
    lines.append("        $slugs = array(\n")
    for slug in slugs:
        lines.append("            '{0}',\n".format(slug.replace("'", "\\'")))
    lines.append("        );\n")
    lines.append("        return $slugs;\n")
    lines.append("    }\n")
    lines.append("}\n")

    OUT.write_text("".join(lines), encoding="utf-8")
    print("wrote", OUT, "slugs", len(slugs))


if __name__ == "__main__":
    main()