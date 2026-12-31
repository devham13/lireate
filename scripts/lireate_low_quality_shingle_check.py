#!/usr/bin/env python3
"""4-gram Jaccard between prose bodies of LOW_QUALITY fix pages."""
from __future__ import print_function

import json
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]  # pragma: allowlist secret
DATA = ROOT / "data"  # pragma: allowlist secret
def _service_path(*parts):
    return ROOT.joinpath("pages", "services", *parts)  # pragma: allowlist secret


SERVICES = {
    "avtorskie_prava": _service_path("avtorskie-prava-design", "index.php"),
    "prodlenie": _service_path("prodlenie-tovarnogo-znaka", "index.php"),
    "kitae": _service_path("registraciya-tovarnogo-znaka-v-kitae", "index.php"),
    "fail-slovesnogo": _service_path(
        "patentnye-zadachi-fail-slovesnogo-znaka", "index.php"
    ),
}


def words(text):
    return re.findall(
        r"[а-яА-ЯёЁa-zA-Z0-9]+(?:-[а-яА-ЯёЁa-zA-Z0-9]+)*", text.lower()
    )


def shingles4(wlist):
    if len(wlist) < 4:
        return set()
    return set(tuple(wlist[i : i + 4]) for i in range(len(wlist) - 3))


def jaccard(a, b):
    if not a or not b:
        return 0.0
    inter = len(a & b)
    union = len(a | b)
    return float(inter) / union if union else 0.0


def mktu_text(class_id):
    j = json.loads((DATA / "lireate-seo-mktu-class-prose.json").read_text("utf-8"))
    obj = j[str(class_id)]
    parts = list(obj.get("description_paragraphs", []))
    for sec in obj.get("extra_sections", []):
        parts.extend(sec.get("paragraphs", []))
        parts.extend(sec.get("list", []))
    return " ".join(parts)


def portfolio_text(slug):
    j = json.loads((DATA / "lireate-portfolio-case-prose.json").read_text("utf-8"))
    obj = j[slug]
    parts = []
    for sec in obj.get("sections", []):
        parts.extend(sec.get("paragraphs", []))
        parts.extend(sec.get("list", []))
    return " ".join(parts)


def service_text(path):
    html = path.read_text("utf-8", errors="replace")
    html = re.sub(r"<\?(?:php|=).*?\?>", " ", html, flags=re.S)
    html = re.sub(r"<script[^>]*>.*?</script>", " ", html, flags=re.S | re.I)
    html = re.sub(r"<style[^>]*>.*?</style>", " ", html, flags=re.S | re.I)
    html = re.sub(r"<[^>]+>", " ", html)
    return re.sub(r"\s+", " ", html)


def main():
    bodies = {}
    for cid in ("20", "37", "42"):
        bodies["mktu-%s" % cid] = mktu_text(cid)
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
        bodies["portfolio-%s" % slug] = portfolio_text(slug)
    for label, path in SERVICES.items():
        bodies[label] = service_text(path)

    sh = {k: shingles4(words(v)) for k, v in bodies.items()}
    pairs = []
    keys = sorted(sh.keys())
    for i, a in enumerate(keys):
        for b in keys[i + 1 :]:
            j = jaccard(sh[a], sh[b])
            if j >= 0.15:
                pairs.append((j, a, b))
    pairs.sort(reverse=True)
    if pairs:
        print("WARN: high 4-gram Jaccard (>= 0.15):")
        for j, a, b in pairs[:20]:
            print("  %.3f  %s  <->  %s" % (j, a, b))
        return 1
    print("OK: no page pair exceeds 0.15 shingle Jaccard")
    return 0


if __name__ == "__main__":
    sys.exit(main())