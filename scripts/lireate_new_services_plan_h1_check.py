#!/usr/bin/env python3
"""Static check: hero h1 CSS must not break words; longest plan tokens listed."""
from __future__ import annotations

import json
import re
import sys
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
PLAN = REPO / "data" / "new-service-pages" / "plan.json"
PROSE = REPO / "pages" / "services" / "_landing" / "lireate-landing-prose.css"


def main() -> int:
    css = PROSE.read_text(encoding="utf-8")
    if "overflow-wrap: anywhere" in css or "word-break: break-all" in css:
        print("FAIL: hero h1 CSS may break words inside tokens")
        return 1
    plan = json.loads(PLAN.read_text(encoding="utf-8"))
    words: list[str] = []
    for row in plan:
        h1 = row.get("h1") or ""
        words.extend(re.findall(r"[^\s]+", h1))
    words.sort(key=len, reverse=True)
    top = words[:15]
    print("OK plan h1 longest tokens:", ", ".join(f"{w}({len(w)})" for w in top))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())