#!/usr/bin/env python3
"""Guards for site-wide warm rollout."""

from __future__ import annotations

import json
import os
import re
import sys
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
SITE_WARM = REPO / "template" / "css" / "lireate-site-warm-v1.css"
BG_UNIFY = REPO / "template" / "css" / "lireate-site-warm-v1-bg-unify.css"
EXCL = REPO / "data" / "lireate-warm-exclusions.generated.php"
LIB = REPO / "pages" / "_shared" / "lireate-site-warm-v1-lib.php"
FONT_CSS = REPO / "template/css/lireate-home-font-v1.css"

LINK_RGB = {"rgb(15, 75, 184)", "rgb(25, 90, 203)"}
AUDIT_PAGES = (
    ("/team/", 1440),
    ("/team/", 390),
    ("/news/", 1440),
    ("/registraciya_tovarnogo_znaka/", 390),
)

BUTTON_AUDIT_JS = """
() => {
  const linkRgb = new Set(%s);
  const selectors = [
    '.lireate-blog-list-pill--solid',
    '.lireate-team-pill--solid',
    '.lx-btn-primary',
    'a.lx-btn-primary',
    '.btn.primary',
    'button.lx-btn-primary',
    '.lireate-blog-list-filter.is-active',
    'a.leftSideLogo',
    '.lireate-blog-list-card-title a',
    '.lh4-brand',
    'a.lireate-team-pill--solid',
    'a.lireate-blog-list-pill--solid',
    'a.lireate-blog-list-pill--outline',
  ];
  const errors = [];
  selectors.forEach((sel) => {
    document.querySelectorAll(sel).forEach((el) => {
      const cs = getComputedStyle(el);
      const color = cs.color;
      const text = (el.textContent || '').trim().slice(0, 40);
      const bg = cs.backgroundColor;
      if (linkRgb.has(color)) {
        errors.push({ sel, color, bg, text });
      }
      if (sel.includes('card-title') && linkRgb.has(color)) {
        errors.push({ sel: sel + ':title', color, text });
      }
    });
  });
  const sw = Math.max(document.documentElement.scrollWidth, document.body.scrollWidth);
  const cw = document.documentElement.clientWidth;
  const hscroll = sw > cw + 1;
  return { errors, hscroll, scrollWidth: sw, clientWidth: cw };
}
""" % json.dumps(list(LINK_RGB))


class SiteWarmTests(unittest.TestCase):
    def test_site_warm_tokens(self):
        css = SITE_WARM.read_text(encoding="utf-8").lower()
        self.assertIn("lireate-site-warm-v1-install:v1", css)
        self.assertIn("--lsw-page:#f8f6f2", css.replace(" ", ""))
        self.assertIn("overflow-x:clip", css.replace(" ", ""))
        self.assertNotRegex(css, r"body[^{]*\{[^}]*overflow-x:\s*hidden")
        self.assertNotRegex(
            css,
            r"body\.lireate-site-warm-v1\s+a:not\(",
        )
        self.assertIn(".lireate-blog-prose a:link", css)

    def test_exclusions_count(self):
        text = EXCL.read_text(encoding="utf-8")
        slugs = re.findall(r"'([a-z0-9_]+)'", text)
        self.assertGreaterEqual(len(slugs), 178)
        self.assertIn("zapatentovat_nazvanie", slugs)

    def test_lib_path_excludes_catalog(self):
        lib = LIB.read_text(encoding="utf-8")
        self.assertIn("uslugi_po_tovarnym_znakam", lib)
        self.assertNotIn("'/avtorskie_prava/'", lib)
        self.assertIn("lireate_site_warm_v1_print_styles", lib)
        self.assertIn("20261225-warmv8b", lib)
        self.assertIn("lireate-site-warm-v1-bg-unify.css", lib)

    def test_docs_page_warm_hook(self):
        docs = REPO / "template/page/docs/lireate-docs-page.inc.php"
        text = docs.read_text(encoding="utf-8")
        self.assertIn("lireate-template-warm-v1-head.inc.php", text)
        self.assertNotIn("lireate-company-pages-v5.css", text)
        self.assertNotIn("lireate-company-v5", text)

    def test_docs_bg_unify_milk_wrappers(self):
        css = BG_UNIFY.read_text(encoding="utf-8").replace(" ", "")
        self.assertIn(".wrapper-ap", css)
        self.assertIn("lireate-site-warm-v1.lireate-docs-body", css)

    def test_avtorskie_standalone_warm_head(self):
        ap = REPO / "pages/services/avtorskie-prava-design/index.php"
        head = REPO / (
            "pages/services/avtorskie-prava-design/assets/lireate-shared/"
            "lireate-service-warm-v1-head.inc.php"
        )
        head_text = head.read_text(encoding="utf-8")
        self.assertIn("assets/lireate-shared/lireate-service-warm-v1-head.inc.php", ap.read_text(encoding="utf-8"))
        self.assertIn("lireate-avtorskie-milk-install:v2", head_text)
        self.assertIn("lireate-home-font-v1.css", head_text)
        self.assertNotIn("lireate_site_warm_v1_print_styles", head_text)

    def test_avtorskie_milk_css_scope(self):
        css = (REPO / "template/css/lireate-site-warm-v1-milk-avtorskie.css").read_text(encoding="utf-8")
        self.assertIn("lireate-avtorskie-milk-install:v2", css)
        self.assertIn("sk-ap-block--light", css)
        self.assertIn("lireate-avtorskie-milk-v1", css)
        self.assertNotRegex(css, r"\.sk-hero--slopek[^{]*\{[^}]*background")

    def test_bg_unify_tokens(self):
        css = BG_UNIFY.read_text(encoding="utf-8").lower()
        self.assertIn("lireate-site-warm-v1-bg-unify-install:v1", css)
        self.assertIn("--lsw-page", css)
        self.assertIn("lx-related-card", css)
        self.assertIn("lx-photo-v4.lx-section", css.replace(" ", ""))
        self.assertNotIn("lireate-svc-body:not(.dogovory-layout).lx-nav-shell{display:none", css.replace(" ", ""))
        self.assertIn("brand-benefits.lx-reg-brand--vc::before", css.replace(" ", ""))

    def test_company_v5_single_canvas_rules(self):
        css = SITE_WARM.read_text(encoding="utf-8")
        self.assertIn("Company v5", css)
        self.assertIn(".lireate-team-wrap", css)
        self.assertIn("background: transparent !important", css)

    def test_company_v5_badge_red_no_green_pill(self):
        css = SITE_WARM.read_text(encoding="utf-8")
        self.assertIn("span.lireate-team-badge", css)
        self.assertIn("-webkit-text-fill-color: #fff", css)
        self.assertIn("a.lireate-team-pill.lireate-team-pill--solid", css)
        self.assertIn("var(--lsw-card)", css)


class SiteWarmBrowserTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        try:
            from playwright.sync_api import sync_playwright  # noqa: F401
        except ImportError:
            raise unittest.SkipTest("playwright not installed")

    def test_button_text_not_link_blue_on_live(self):
        from playwright.sync_api import sync_playwright

        live = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
        if not live:
            raise unittest.SkipTest("LIREATE_PUBLIC_SITE_URL not set")

        warm = SITE_WARM.read_text(encoding="utf-8")
        font = FONT_CSS.read_text(encoding="utf-8").replace(
            "url('/template/", "url('{0}/template/".format(live)
        )
        failures = []
        with sync_playwright() as p:
            browser = p.chromium.launch(args=["--no-sandbox"])
            for path, width in AUDIT_PAGES:
                height = 900 if width > 400 else 844
                page = browser.new_page(viewport={"width": width, "height": height})
                page.goto(live + path, wait_until="domcontentloaded", timeout=120000)
                page.wait_for_timeout(2000)
                bg = BG_UNIFY.read_text(encoding="utf-8")
                page.add_style_tag(content=font + "\n" + warm + "\n" + bg)
                page.evaluate(
                    "document.body.classList.add('lireate-site-warm-v1','lireate-theme-light-v4')"
                )
                page.wait_for_timeout(500)
                audit = page.evaluate(BUTTON_AUDIT_JS)
                if audit.get("hscroll"):
                    failures.append(
                        "hscroll {0} @ {1}px sw={2}".format(
                            path, width, audit.get("scrollWidth")
                        )
                    )
                for err in audit.get("errors") or []:
                    failures.append(
                        "{0} @ {1}: {2} color={3} text={4!r}".format(
                            path, width, err.get("sel"), err.get("color"), err.get("text")
                        )
                    )
                page.close()
            browser.close()
        if failures:
            self.fail("warm button audit:\\n" + "\\n".join(failures[:20]))


if __name__ == "__main__":
    unittest.main()