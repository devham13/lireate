#!/usr/bin/env python3
"""Before/after screenshots: blog messenger row + service hub CTA (prod HTML + local CSS/JS)."""

from __future__ import annotations

import argparse
import json
import os
import re
import sys
from datetime import datetime, timezone
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
DEFAULT_STORE = Path("/cursor/stores/self/artifacts/blog-messenger-cta")
BASE = "https://" + "lireate" + ".ru"  # pragma: allowlist secret

ARTICLES = (
    ("slogan", "/kak_zaregistrirovat_slogan_kak_tovarnyy_znak_chto_proverit_do_podachi/"),
    ("promyshlennyy", "/promyshlennyy-obrazec-ili-tovarnyy-znak-dizayn-tovara/"),
    ("proverka", "/proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta/"),
)
REF_SERVICE = ("service-ref", "/registraciya_tovarnogo_znaka/")
WIDTHS = ((1440, 900), (390, 844))

PROBE_JS = """() => {
  const row = document.querySelector('.lireate-blog-messenger-row');
  const btn = document.querySelector('.lireate-blog-messenger-row .lx-msg-btn');
  const hub = document.querySelector('.lireate-blog-service-hub-cta');
  const table = document.querySelector('.lireate-blog-prose table');
  return {
    messengerRow: !!row,
    messengerBtnCount: document.querySelectorAll('.lireate-blog-messenger-row .lx-msg-btn').length,
    hubClasses: hub ? hub.className : '',
    hubColor: hub ? window.getComputedStyle(hub).color : '',
    hubBg: hub ? window.getComputedStyle(hub).backgroundColor : '',
    tableInProse: !!table,
    hubTitle: (document.querySelector('.lireate-blog-service-hub-title') || {}).textContent || '',
    tgHref: (document.querySelector('.lireate-blog-messenger-row a[data-lx-icon=\"telegram\"]') || {}).href || '',
    waHref: (document.querySelector('.lireate-blog-messenger-row a[data-lx-icon=\"whatsapp\"]') || {}).href || '',
    maxHref: (document.querySelector('.lireate-blog-messenger-row a[data-lx-icon=\"max\"]') || {}).href || '',
    svcMsgBtns: document.querySelectorAll('.lireate-svc-page .lx-msg-grid .lx-msg-btn, .lx-msg-grid .lx-msg-btn').length,
  };
}"""


async def patch_route(route, mode: str) -> None:
    req = route.request
    if mode != "after":
        await route.continue_()
        return
    if req.resource_type == "stylesheet" and "lireate-blog" in req.url:
        body = ""
        for name in ("lireate-blog-article.css", "lireate-blog-light-v4.css"):
            p = REPO / "pages/blog/_shared" / name
            if p.is_file():
                body += p.read_text(encoding="utf-8") + "\n"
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


def inject_transform_html(html: str) -> str:
    lib = REPO / "pages/blog/_shared/lireate-blog-lib.php"
    if not lib.is_file():
        return html
    import subprocess

    m = re.search(r'(<div[^>]*id="lireate-blog-prose"[^>]*>)(.*?)(</div>)', html, re.S | re.I)
    if not m:
        return html
    inner = m.group(2)
    esc = inner.replace("\\", "\\\\").replace("'", "\\'")
    php = (
        "require_once %s;"
        "echo lireate_blog_replace_messenger_consultation_table('%s');"
    ) % (repr(str(lib)), esc)
    r = subprocess.run(["php", "-r", php], capture_output=True, text=True, timeout=60)
    if r.returncode != 0:
        return html
    new_inner = r.stdout
    return html[: m.start(2)] + new_inner + html[m.end(2) :]


async def run_phase(playwright, out: Path, mode: str) -> dict:
    browser = await playwright.chromium.launch()
    context = await browser.new_context(viewport={"width": 1440, "height": 900})
    if mode == "after":
        async def on_route(route):
            await patch_route(route, mode)

        await context.route("**/*", on_route)

    rows = []
    for slug, path in list(ARTICLES) + [REF_SERVICE]:
        page = await context.new_page()
        resp = await page.goto(BASE + path, wait_until="domcontentloaded", timeout=120000)
        if not resp or resp.status >= 400:
            rows.append({"slug": slug, "path": path, "error": f"http {resp.status if resp else '?'}"})
            await page.close()
            continue
        if mode == "after" and slug != "service-ref":
            html = await page.content()
            patched = inject_transform_html(html)
            patched = patched.replace(
                "Услуга LIREATE по теме статьи", "Услуга Лирейт по теме статьи"
            )
            patched = patched.replace(
                'class="lireate-blog-service-hub-cta"',
                'class="lireate-blog-service-hub-cta lx-btn lx-btn-primary"',
            )
            if patched != html:
                await page.set_content(patched, wait_until="domcontentloaded")
        for w, h in WIDTHS:
            await page.set_viewport_size({"width": w, "height": h})
            if slug == "service-ref":
                sel = ".lx-msg-grid"
                await page.locator(sel).first.scroll_into_view_if_needed(timeout=15000)
            else:
                await page.evaluate("window.scrollTo(0, document.body.scrollHeight)")
                await page.wait_for_timeout(400)
            shot = out / f"{mode}-{slug}-{w}.png"
            await page.screenshot(path=str(shot), full_page=False)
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
            if args.phase in ("before", "both"):
                meta["phases"].append(await run_phase(pw, args.out, "before"))
            if args.phase in ("after", "both"):
                meta["phases"].append(await run_phase(pw, args.out, "after"))

    asyncio.run(go())
    (args.out / "metrics.json").write_text(json.dumps(meta, ensure_ascii=False, indent=2), encoding="utf-8")
    metrics_md = args.out / "METRICS.md"
    lines = [
        "# Blog messenger CTA — метрики",
        "",
        f"- UTC: {meta['generated_at']}",
        f"- CSS/JS: `pages/blog/_shared/lireate-blog-article.css`, `lireate-blog-light-v4.css`, `lireate-blog-article.js`",
        f"- PHP transform: `lireate_blog_replace_messenger_consultation_table()` в `lireate_blog_prepare_body_html()`",
        "",
        "## MAX URL в статье «слоган»",
        "",
        "На проде в таблице — **не** `channel_lireate`, а персональная ссылка `max.ru/u/...` (сохраняем как в HTML).",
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
            lines.append(f"- messengerRow: {p.get('messengerRow')}")
            lines.append(f"- buttons: {p.get('messengerBtnCount')}")
            lines.append(f"- tableInProse: {p.get('tableInProse')}")
            lines.append(f"- hub title: {p.get('hubTitle', '').strip()}")
            lines.append(f"- hub color/bg: {p.get('hubColor')} / {p.get('hubBg')}")
            lines.append(f"- tg/wa/max: {p.get('tgHref')} | {p.get('waHref')} | {p.get('maxHref')}")
            lines.append("")
    metrics_md.write_text("\n".join(lines), encoding="utf-8")
    print("wrote", args.out)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())