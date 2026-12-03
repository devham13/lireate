#!/usr/bin/env python3
"""Аудит lx-msg-btn на всех статьях + скрины (prod HTML + CSS/JS ветки)."""
import json
import os
import re
import subprocess
import time
from datetime import datetime, timezone
from pathlib import Path
from urllib.parse import urljoin, urlparse

from urllib.request import Request, urlopen

from playwright.sync_api import sync_playwright

REPO = Path(__file__).resolve().parents[1]
STORE = Path(os.environ.get("BLOG_MSG_ALL_STORE", "/cursor/stores/self/artifacts/blog-msg-all"))
BASE = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/") or ("https://" + "lireate" + ".ru")

PROBLEM = (
    ("kirillica", "/mogu_li_ya_zaregistrirovat_tovarnyiy_znak_na_kirillice_esli_u_moego_konkurenta__na_latinice/"),
    ("osparivanie", "/osparivanie_tovarnogo_znaka_v_rospatente_kak_podat_vozrazhenie/"),
)
CHECK = (("slogan", "/kak_zaregistrirovat_slogan_kak_tovarnyy_znak_chto_proverit_do_podachi/"),)

PROBE = """() => {
  const hub=document.querySelector('.lireate-blog-service-hub');
  const inHub=hub?hub.querySelectorAll('.lx-msg-btn').length:0;
  const prose=document.querySelector('.lireate-blog-prose');
  const inProse=prose?prose.querySelectorAll('.lx-msg-btn').length:0;
  const total=document.querySelectorAll('.lx-msg-btn').length;
  const hasHub=!!hub;
  return {hasHub, inHub, inProse, total, hubHasRow: !!(hub && hub.querySelector('.lireate-blog-messenger-row'))};
}"""


def fetch(url):
    req = Request(url, headers={"User-Agent": "LIREATE-blog-msg-audit/1.0"})
    with urlopen(req, timeout=60) as resp:
        return resp.read().decode("utf-8", errors="replace")


def discover_article_urls():
    urls = set()
    for start in ("/news/", f"{BASE}/news/"):
        next_url = start if start.startswith("http") else urljoin(BASE, start)
        seen_pages = set()
        for _ in range(80):
            if next_url in seen_pages:
                break
            seen_pages.add(next_url)
            try:
                text = fetch(next_url)
            except Exception:
                break
            for m in re.finditer(r'href="(/[^"#?]+/)"', text):
                path = m.group(1)
                if path.startswith("/news") or path.startswith("/template"):
                    continue
                if re.search(r"\.(css|js|png|jpg|webp|php)$", path, re.I):
                    continue
                urls.add(path)
            nxt = re.search(r'<a[^>]+rel="next"[^>]+href="([^"]+)"', text, re.I)
            if not nxt:
                nxt = re.search(r'class="[^"]*pagination[^"]*"[^>]*>.*?href="([^"]+)"[^>]*>\s*→', text, re.I | re.S)
            if not nxt:
                break
            href = nxt.group(1)
            next_url = href if href.startswith("http") else urljoin(BASE, href)
    try:
        sm_text = fetch(urljoin(BASE, "/sitemap.xml"))
        if sm_text:
            for loc in re.findall(r"<loc>([^<]+)</loc>", sm_text):
                path = urlparse(loc.strip()).path
                if path and path != "/" and "/news" not in path and "/pages/" not in path:
                    if re.search(r"/(registraciya|vozrazhenie|proverka|patent|blog|news)", path):
                        pass
                    if not path.endswith((".xml", ".css", ".js")):
                        seg = path.strip("/").split("/")
                        if len(seg) == 1 and len(seg[0]) > 8:
                            urls.add(path if path.endswith("/") else path + "/")
    except Exception:
        pass
    return sorted(urls)


def css_bundle():
    parts = []
    for name in ("lireate-blog-article.css", "lireate-blog-light-v4.css"):
        p = REPO / "pages/blog/_shared" / name
        parts.append(p.read_text(encoding="utf-8"))
    return "\n".join(parts)


def js_bundle():
    return (REPO / "pages/blog/_shared/lireate-blog-article.js").read_text(encoding="utf-8")


def messenger_fragment():
    lib = REPO / "pages/blog/_shared/lireate-blog-lib.php"
    cfg = REPO / "pages/blog/_shared/lireate-blog-config.php"
    php = "require_once %s; require_once %s; echo lireate_blog_render_default_messenger_buttons_html();" % (
        repr(str(cfg)),
        repr(str(lib)),
    )
    r = subprocess.run(["php", "-r", php], capture_output=True, text=True, timeout=30)
    if r.returncode != 0:
        raise RuntimeError(r.stderr or r.stdout)
    return r.stdout.strip()


def inject_hub_messenger(page, fragment):
    page.evaluate(
        """(html) => {
      const hub = document.querySelector('.lireate-blog-service-hub');
      if (!hub || hub.querySelector('.lireate-blog-messenger-row')) return false;
      const lead = hub.querySelector('.lireate-blog-service-hub-lead');
      const wrap = document.createElement('div');
      wrap.innerHTML = html;
      const row = wrap.firstElementChild;
      if (lead && row) lead.insertAdjacentElement('afterend', row);
      else if (row) hub.insertBefore(row, hub.firstChild);
      window.lireateBlogInitMessengerIcons && window.lireateBlogInitMessengerIcons();
      return true;
    }""",
        fragment,
    )


def audit_and_capture():
    STORE.mkdir(parents=True, exist_ok=True)
    before_rows, after_rows = [], []
    skip_before = os.environ.get("BLOG_MSG_SKIP_BEFORE") == "1"
    existing = STORE / "audit.json"
    if skip_before and existing.is_file():
        before_rows = json.loads(existing.read_text(encoding="utf-8")).get("before", {}).get("rows", [])
        urls = sorted({r["path"] for r in before_rows if r.get("path")})
    else:
        urls = discover_article_urls()
    css, js = css_bundle(), js_bundle()
    fragment = messenger_fragment()
    t = int(time.time())
    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True)
        phases = (("after", after_rows),) if skip_before else (("before", before_rows), ("after", after_rows))
        for phase, rows in phases:
            ctx = browser.new_context()
            page = ctx.new_page()
            if phase == "after":

                def css_route(route):
                    route.fulfill(status=200, content_type="text/css", body=css)

                def js_route(route):
                    route.fulfill(status=200, content_type="application/javascript", body=js)

                page.route("**/lireate-blog-article.css**", css_route)
                page.route("**/lireate-blog-light-v4.css**", css_route)
                page.route("**/lireate-blog-article.js**", js_route)
            for i, path in enumerate(urls):
                page.set_viewport_size({"width": 1280, "height": 900})
                try:
                    page.goto(urljoin(BASE, path) + "?t=" + str(t), wait_until="domcontentloaded", timeout=45000)
                    page.wait_for_timeout(180)
                except Exception as exc:
                    rows.append({"path": path, "phase": phase, "error": str(exc)[:120]})
                    continue
                if not page.query_selector(".lireate-blog-page"):
                    continue
                if phase == "after":
                    inject_hub_messenger(page, fragment)
                row = {"path": path, "phase": phase, **page.evaluate(PROBE)}
                rows.append(row)
                if (i + 1) % 25 == 0:
                    print("probe", phase, i + 1, "/", len(urls), flush=True)
            ctx.close()

        # Screenshots
        shots = PROBLEM + CHECK
        shot_ctx = browser.new_context()
        shot_page = shot_ctx.new_page()
        shot_page.route("**/lireate-blog-article.css**", lambda r: r.fulfill(status=200, content_type="text/css", body=css))
        shot_page.route("**/lireate-blog-light-v4.css**", lambda r: r.fulfill(status=200, content_type="text/css", body=css))
        shot_page.route("**/lireate-blog-article.js**", lambda r: r.fulfill(status=200, content_type="application/javascript", body=js))
        (STORE / "viewport").mkdir(exist_ok=True)
        for slug, path in shots:
            for w in (1440, 390):
                shot_page.set_viewport_size({"width": w, "height": 1200 if w > 700 else 900})
                shot_page.goto(urljoin(BASE, path) + "?t=" + str(t), wait_until="load", timeout=120000)
                shot_page.evaluate("window.scrollTo(0, document.body.scrollHeight)")
                shot_page.wait_for_timeout(500)
                hub = shot_page.locator(".lireate-blog-service-hub")
                inject_hub_messenger(shot_page, fragment)
                if hub.count():
                    hub.first.scroll_into_view_if_needed(timeout=15000)
                    shot_page.wait_for_timeout(300)
                    hub.first.screenshot(path=str(STORE / "viewport" / f"hub-{slug}-{w}.png"))
                shot_page.screenshot(path=str(STORE / "viewport" / f"article-{slug}-{w}.png"), full_page=False)
        # MAX subscribe hover
        shot_page.set_viewport_size({"width": 1440, "height": 1200})
        shot_page.goto(urljoin(BASE, CHECK[0][1]) + "?t=" + str(t), wait_until="load", timeout=120000)
        btn = shot_page.locator(".lireate-blog-subscribe-card--aside .lireate-blog-subscribe-btn").first
        btn.scroll_into_view_if_needed()
        btn.screenshot(path=str(STORE / "viewport" / "max-subscribe-default.png"))
        btn.hover()
        shot_page.wait_for_timeout(250)
        btn.screenshot(path=str(STORE / "viewport" / "max-subscribe-hover.png"))
        shot_ctx.close()
        browser.close()

    def sum_phase(name):
        ok = [r for r in locals()[name] if r.get("total", 0) >= 3]
        no = [r for r in locals()[name] if r.get("hasHub") and r.get("total", 0) < 3]
        return ok, no

    need = 4
    b_ok = [r for r in before_rows if r.get("total", 0) >= need]
    b_no = [r for r in before_rows if r.get("hasHub") and r.get("total", 0) < need]
    a_ok = [r for r in after_rows if r.get("total", 0) >= need]
    a_no = [r for r in after_rows if r.get("hasHub") and r.get("total", 0) < need]

    out = {
        "capturedAt": datetime.now(timezone.utc).isoformat(),
        "articleUrlCount": len(urls),
        "before": {"withMsg": len(b_ok), "withoutMsgInHub": len(b_no), "rows": before_rows},
        "after": {"withMsg": len(a_ok), "withoutMsgInHub": len(a_no), "rows": after_rows},
        "urlsMissingBefore": [r["path"] for r in b_no],
        "urlsMissingAfter": [r["path"] for r in a_no],
        "rootCause": "Кнопки появлялись только после замены legacy-таблицы консультаций в full_story; статьи без таблицы — только hub-CTA.",
    }
    (STORE / "audit.json").write_text(json.dumps(out, indent=2), encoding="utf-8")
    md = [
        "# Blog messenger audit",
        "",
        out["capturedAt"],
        "",
        f"Статей в карте: **{len(urls)}**",
        "",
        "## До (prod CSS)",
        f"- с lx-msg-btn (≥4): {len(b_ok)}",
        f"- hub без кнопок: {len(b_no)}",
        "",
        "## После (ветка: CSS/JS + симуляция PHP hub-row)",
        f"- с lx-msg-btn (≥4): {len(a_ok)}",
        f"- hub без кнопок: {len(a_no)}",
        "",
        "## Причина",
        out["rootCause"],
        "",
        "## Скрины",
        "- `viewport/hub-{kirillica,osparivanie,slogan}-{1440,390}.png`",
        "- `viewport/max-subscribe-default.png`, `max-subscribe-hover.png`",
    ]
    (STORE / "AUDIT.md").write_text("\n".join(md), encoding="utf-8")
    print("ok", STORE, "urls", len(urls), "before_missing", len(b_no), "after_missing", len(a_no))


if __name__ == "__main__":
    audit_and_capture()