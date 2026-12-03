#!/usr/bin/env python3
"""Скрины v2: hub padding, phone nowrap, hover для PR #233."""
import os
import subprocess
import time
from pathlib import Path

from playwright.sync_api import sync_playwright

REPO = Path(__file__).resolve().parents[1]
STORE = Path(os.environ.get("BLOG_MSG_V2_STORE", "/cursor/stores/self/artifacts/blog-msg-all-v2"))
BASE = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/") or ("https://" + "lireate" + ".ru")

ARTICLES = (
    ("kirillica", "/mogu_li_ya_zaregistrirovat_tovarnyiy_znak_na_kirillice_esli_u_moego_konkurenta__na_latinice/"),
    ("osparivanie", "/osparivanie_tovarnogo_znaka_v_rospatente_kak_podat_vozrazhenie/"),
)
WIDTHS = (1024, 1280, 1440, 1920, 2560, 390)


def css_bundle():
    return "\n".join(
        (REPO / "pages/blog/_shared" / n).read_text(encoding="utf-8")
        for n in ("lireate-blog-article.css", "lireate-blog-light-v4.css")
    )


def js_bundle():
    return (REPO / "pages/blog/_shared/lireate-blog-article.js").read_text(encoding="utf-8")


def messenger_fragment():
    php = (
        "require_once %s; require_once %s; echo lireate_blog_render_default_messenger_buttons_html();"
        % (
            repr(str(REPO / "pages/blog/_shared/lireate-blog-config.php")),
            repr(str(REPO / "pages/blog/_shared/lireate-blog-lib.php")),
        )
    )
    r = subprocess.run(["php", "-r", php], capture_output=True, text=True, timeout=30)
    if r.returncode != 0:
        raise RuntimeError(r.stderr or r.stdout)
    return r.stdout.strip()


def inject_hub(page, fragment):
    page.evaluate(
        """(html) => {
      const hub = document.querySelector('.lireate-blog-service-hub');
      if (!hub || hub.querySelector('.lireate-blog-messenger-row')) return;
      const lead = hub.querySelector('.lireate-blog-service-hub-lead');
      const wrap = document.createElement('div');
      wrap.innerHTML = html;
      const row = wrap.firstElementChild;
      if (lead && row) lead.insertAdjacentElement('afterend', row);
      window.lireateBlogInitMessengerIcons && window.lireateBlogInitMessengerIcons();
    }""",
        fragment,
    )


def main():
    STORE.mkdir(parents=True, exist_ok=True)
    (STORE / "viewport").mkdir(exist_ok=True)
    css, js, frag = css_bundle(), js_bundle(), messenger_fragment()
    t = int(time.time())
    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True)
        ctx = browser.new_context()
        page = ctx.new_page()
        page.route("**/lireate-blog-article.css**", lambda r: r.fulfill(status=200, content_type="text/css", body=css))
        page.route("**/lireate-blog-light-v4.css**", lambda r: r.fulfill(status=200, content_type="text/css", body=css))
        page.route("**/lireate-blog-article.js**", lambda r: r.fulfill(status=200, content_type="application/javascript", body=js))

        for slug, path in ARTICLES:
            for w in WIDTHS:
                if w in (1024, 1280, 2560):
                    if slug != "kirillica":
                        continue
                elif w in (1440, 1920, 390):
                    pass
                else:
                    continue
                page.set_viewport_size({"width": w, "height": 1200 if w > 700 else 900})
                page.goto(BASE + path + "?t=" + str(t), wait_until="load", timeout=120000)
                inject_hub(page, frag)
                hub = page.locator(".lireate-blog-service-hub").first
                hub.scroll_into_view_if_needed(timeout=15000)
                page.wait_for_timeout(200)
                hub.screenshot(path=str(STORE / "viewport" / f"hub-{slug}-{w}.png"))

        page.set_viewport_size({"width": 1440, "height": 1200})
        page.goto(BASE + ARTICLES[0][1] + "?t=" + str(t), wait_until="load", timeout=120000)
        inject_hub(page, frag)
        sub = page.locator(".lireate-blog-subscribe-card--aside .lireate-blog-subscribe-btn").first
        sub.scroll_into_view_if_needed()
        sub.screenshot(path=str(STORE / "viewport" / "max-subscribe-default.png"))
        sub.hover()
        page.wait_for_timeout(220)
        sub.screenshot(path=str(STORE / "viewport" / "max-subscribe-hover.png"))

        btn = page.locator('.lireate-blog-service-hub .lx-msg-btn[data-lx-icon="whatsapp"]').first
        btn.scroll_into_view_if_needed()
        btn.screenshot(path=str(STORE / "viewport" / "hub-btn-default.png"))
        btn.hover()
        page.wait_for_timeout(220)
        btn.screenshot(path=str(STORE / "viewport" / "hub-btn-hover.png"))
        ctx.close()
        browser.close()
    print("ok", STORE)


if __name__ == "__main__":
    main()