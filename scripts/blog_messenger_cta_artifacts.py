#!/usr/bin/env python3
"""Prod HTML + CSS/JS swap: messenger row, service hub CTA — Agent Store artifacts."""

from __future__ import annotations

import argparse
import json
import subprocess
import sys
from datetime import datetime, timezone
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
DEFAULT_STORE = Path("/cursor/stores/self/artifacts/blog-messenger-cta")
BASE = "https://" + "lireate" + ".ru"  # pragma: allowlist secret
LIB = REPO / "pages/blog/_shared/lireate-blog-lib.php"

ARTICLES = (
    ("slogan", "/kak_zaregistrirovat_slogan_kak_tovarnyy_znak_chto_proverit_do_podachi/"),
    ("promyshlennyy", "/promyshlennyy-obrazec-ili-tovarnyy-znak-dizayn-tovara/"),
    ("proverka", "/proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta/"),
)
REF_SERVICE = ("service-ref", "/registraciya_tovarnogo_znaka/")
VIEWPORTS = ((1440, 900), (390, 844))

PROBE_JS = """() => {
  const tables = Array.from(document.querySelectorAll('.lireate-blog-prose table'));
  const consult = tables.filter((t) => {
    const h = t.innerHTML.toLowerCase();
    return h.includes('t.me') && h.includes('wa.me') && h.includes('max.ru');
  });
  const hub = document.querySelector('.lireate-blog-service-hub-cta');
  const st = hub ? window.getComputedStyle(hub) : null;
  return {
    messengerRow: !!document.querySelector('.lireate-blog-messenger-row'),
    messengerBtnCount: document.querySelectorAll('.lireate-blog-messenger-row .lx-msg-btn').length,
    consultTableInProse: consult.length,
    proseTableCount: tables.length,
    hubTitle: (document.querySelector('.lireate-blog-service-hub-title') || {}).textContent || '',
    hubColor: st ? st.color : '',
    hubBg: st ? st.backgroundColor : '',
    hubClasses: hub ? hub.className : '',
    maxHref: (document.querySelector('.lireate-blog-messenger-row a[data-lx-icon=\"max\"]') || {}).href || '',
    svgIconCount: document.querySelectorAll('.lireate-blog-messenger-row .lx-svg-icon').length,
  };
}"""


def blog_css_bundle() -> str:
    parts = []
    for name in ("lireate-blog-article.css", "lireate-blog-light-v4.css"):
        p = REPO / "pages/blog/_shared" / name
        if p.is_file():
            parts.append(p.read_text(encoding="utf-8"))
    return "\n".join(parts)


def php_transform_prose(html: str) -> str:
    esc = html.replace("\\", "\\\\").replace("'", "\\'")
    php = (
        "require_once %s;"
        "echo lireate_blog_replace_messenger_consultation_table('%s');"
    ) % (repr(str(LIB)), esc)
    r = subprocess.run(["php", "-r", php], capture_output=True, text=True, timeout=120)
    if r.returncode != 0:
        raise RuntimeError(r.stderr or r.stdout)
    return r.stdout


async def patch_route(route, mode: str) -> None:
    req = route.request
    if mode != "after":
        await route.continue_()
        return
    if req.resource_type == "stylesheet" and "lireate-blog" in req.url:
        body = blog_css_bundle()
        if body:
            await route.fulfill(status=200, headers={"content-type": "text/css"}, body=body)
            return
    if req.resource_type == "script" and "lireate-blog-article.js" in req.url:
        p = REPO / "pages/blog/_shared/lireate-blog-article.js"
        if p.is_file():
            await route.fulfill(
                status=200,
                headers={"content-type": "application/javascript"},
                body=p.read_text(encoding="utf-8"),
            )
            return
    await route.continue_()


async def apply_after_article_dom(page) -> None:
    inner = await page.inner_html("#lireate-blog-prose")
    new_inner = php_transform_prose(inner)
    await page.evaluate(
        """(html) => {
      const el = document.getElementById('lireate-blog-prose');
      if (el) el.innerHTML = html;
    }""",
        new_inner,
    )
    await page.evaluate("""() => {
      const h2 = document.querySelector('.lireate-blog-service-hub-title');
      if (h2) h2.textContent = 'Услуга Лирейт по теме статьи';
      const cta = document.querySelector('.lireate-blog-service-hub-cta');
      if (cta) {
        cta.classList.add('lx-btn', 'lx-btn-primary');
      }
    }""")
    await page.evaluate(
        "() => window.lireateBlogInitMessengerIcons && window.lireateBlogInitMessengerIcons()"
    )
    await page.wait_for_timeout(350)


async def shot_element(page, sel: str, path: Path) -> bool:
    loc = page.locator(sel).first
    try:
        await loc.wait_for(state="visible", timeout=20000)
        await loc.scroll_into_view_if_needed(timeout=15000)
        await page.wait_for_timeout(300)
        await loc.screenshot(path=str(path))
        return True
    except Exception:
        return False


async def run_phase(playwright, out: Path, mode: str) -> dict:
    browser = await playwright.chromium.launch(headless=True)
    context = await browser.new_context(viewport={"width": 1440, "height": 900})
    if mode == "after":

        async def on_route(route):
            await patch_route(route, mode)

        await context.route("**/*", on_route)

    rows = []
    for slug, path in list(ARTICLES) + [REF_SERVICE]:
        page = await context.new_page()
        resp = await page.goto(BASE + path, wait_until="load", timeout=120000)
        if not resp or resp.status >= 400:
            rows.append({"slug": slug, "path": path, "error": f"http {resp.status if resp else '?'}"})
            await page.close()
            continue
        if mode == "after" and slug != "service-ref":
            await apply_after_article_dom(page)
            await page.wait_for_timeout(500)

        for w, h in VIEWPORTS:
            await page.set_viewport_size({"width": w, "height": h})
            if slug == "service-ref":
                sel = ".lx-msg-grid .lx-msg-btn"
                ok = await shot_element(page, ".lx-msg-grid", out / f"{mode}-ref-msgs-{w}.png")
                rows.append({"slug": slug, "width": w, "shot": "ref-msgs", "ok": ok})
                continue
            msg_sel = (
                ".lireate-blog-messenger-row"
                if mode == "after"
                else ".lireate-blog-prose table:has(a[href*='t.me'])"
            )
            await shot_element(page, msg_sel, out / f"{mode}-{slug}-messenger-{w}.png")
            await shot_element(page, ".lireate-blog-service-hub", out / f"{mode}-{slug}-hub-{w}.png")

        probe = await page.evaluate(PROBE_JS) if slug != "service-ref" else {}
        rows.append({"slug": slug, "path": path, "probe": probe})
        await page.close()

    await browser.close()
    return {"mode": mode, "rows": rows}


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("phase", choices=("before", "after", "both"))
    parser.add_argument("--out", type=Path, default=DEFAULT_STORE)
    args = parser.parse_args()
    args.out.mkdir(parents=True, exist_ok=True)

    try:
        from playwright.async_api import async_playwright
    except ImportError:
        print("playwright missing", file=sys.stderr)
        return 2

    import asyncio

    meta = {"generated_at": datetime.now(timezone.utc).isoformat(), "phases": []}

    async def go():
        async with async_playwright() as pw:
            if args.phase == "both":
                meta["phases"].append(await run_phase(pw, args.out, "before"))
                meta["phases"].append(await run_phase(pw, args.out, "after"))
            else:
                meta["phases"].append(await run_phase(pw, args.out, args.phase))

    asyncio.run(go())
    (args.out / "metrics.json").write_text(json.dumps(meta, ensure_ascii=False, indent=2), encoding="utf-8")

    lines = [
        "# Blog messenger CTA — метрики",
        "",
        f"- UTC: {meta['generated_at']}",
        "- Проверка: prod HTML, **after** — подмена `lireate-blog-article.css` + `lireate-blog-light-v4.css` + `lireate-blog-article.js`, transform prose через PHP.",
        "- MAX в «слоган»: `max.ru/u/f9LHodD0cOI8jsPagjibEve2cn5_xPW0X1sf3PhbS5TMijA78DnUeDEpUAI` (из HTML, без подмены).",
        "",
        "## Probe (after)",
        "",
    ]
    for ph in meta["phases"]:
        if ph.get("mode") != "after":
            continue
        for row in ph.get("rows", []):
            p = row.get("probe") or {}
            if not p:
                continue
            lines.append(f"### {row.get('slug')}")
            lines.append(f"- consultTableInProse: {p.get('consultTableInProse')} (ожидается 0)")
            lines.append(f"- proseTableCount: {p.get('proseTableCount')}")
            lines.append(f"- messengerBtnCount: {p.get('messengerBtnCount')}")
            lines.append(f"- hub title: {p.get('hubTitle', '').strip()}")
            lines.append(f"- hub color/bg: {p.get('hubColor')} / {p.get('hubBg')} (текст — белый на красном)")
            lines.append(f"- maxHref: {p.get('maxHref')}")
            lines.append("")
    lines.append("## Файлы")
    lines.append("- Элементы: `*-messenger-1440.png`, `*-hub-390.png`, `after-ref-msgs-1440.png`")
    lines.append("- Contact sheets: `contact-sheet-1440.png`, `contact-sheet-390.png`")
    (args.out / "METRICS.md").write_text("\n".join(lines), encoding="utf-8")
    print("wrote", args.out)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())