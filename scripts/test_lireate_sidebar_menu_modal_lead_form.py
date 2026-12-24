#!/usr/bin/env python3
"""Regression: sidebar menu modal must not treat hidden fallback form as inline lead."""
from __future__ import print_function

import os
import pathlib
import sys
import unittest

REPO = pathlib.Path(__file__).resolve().parent.parent
JS = REPO / "template/js/lireate-sidebar-menu-modal.js"
SHARED_INC = REPO / "pages/services/_shared/lireate-sitewide-sidebar-v7.inc.php"
INSTALL = REPO / "scripts/lireate_sitewide_sidebar_v7_install.py"

PATENT_TOOL_SLUGS = (
    "patentnye-zadachi",
    "patentnye-zadachi-adres-zayavitelya",
    "patentnye-zadachi-fail-slovesnogo-znaka",
    "patentnye-zadachi-kontakty-fips",
    "patentnye-zadachi-oplata-patentnyh-poshlin",
    "patentnye-zadachi-oplata-uslug-fips",
    "patentnye-zadachi-poisk-platezha-evm",
    "patentnye-zadachi-poshliny-izmeneniya",
    "patentnye-zadachi-poshliny-prodlenie",
    "patentnye-zadachi-poshliny-registraciya",
    "patentnye-zadachi-redaktor-mktu",
    "patentnye-zadachi-sokrashchenie-mktu",
    "patentnye-zadachi-starye-zayavki",
)

MODAL_QS = "20261224m02"


def _has_playwright():
    try:
        import playwright  # noqa: F401
        return True
    except ImportError:
        return False


def _site_base():
    url = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    if not url:
        raise unittest.SkipTest("LIREATE_PUBLIC_SITE_URL not set")
    return url


class SidebarMenuModalLeadFormTests(unittest.TestCase):
    def test_modal_js_filters_hidden_and_modal_forms(self):
        text = JS.read_text(encoding="utf-8")
        self.assertIn("findVisibleInlineLeadForm", text)
        self.assertIn("isExcludedInlineLeadForm", text)
        self.assertIn("lr01-sidebar-lead-modal", text)
        self.assertIn("offsetParent", text)
        self.assertNotIn('qs("form.lx-mail-lead-form")', text)

    def test_shared_sitewide_inc_uses_modal_qs(self):
        text = SHARED_INC.read_text(encoding="utf-8")
        self.assertIn("LIREATE_SIDEBAR_MENU_MODAL_QS", text)
        self.assertIn(MODAL_QS, text)

    def test_installer_modal_qs_separate_from_assets(self):
        text = INSTALL.read_text(encoding="utf-8")
        self.assertIn('MODAL_ASSET_QS = "' + MODAL_QS + '"', text)
        self.assertIn("lireate-sidebar-menu-modal.js?v=' + MODAL_ASSET_QS", text)

    def test_patent_tool_footers_use_modal_qs(self):
        for slug in PATENT_TOOL_SLUGS:
            path = REPO / "pages/services" / slug / "blocks/lireate-patent-tool-footer.inc.php"
            self.assertTrue(path.is_file(), msg=str(path))
            body = path.read_text(encoding="utf-8")
            self.assertIn("LIREATE_SIDEBAR_MENU_MODAL_QS", body, msg=slug)
            self.assertIn(MODAL_QS, body, msg=slug)


@unittest.skipUnless(_has_playwright(), "playwright not installed")
class SidebarMenuModalPlaywrightTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        from playwright.sync_api import sync_playwright

        cls._pw = sync_playwright().start()
        cls.browser = cls._pw.chromium.launch(headless=True)
        try:
            cls.base = _site_base()
        except unittest.SkipTest:
            cls._pw.stop()
            raise
        cls.modal_js = JS.read_text(encoding="utf-8")

    @classmethod
    def tearDownClass(cls):
        cls.browser.close()
        cls._pw.stop()

    def _prepare_page(self, page):
        page.route("**/mail.php**", lambda route: route.abort())
        page.route("**/lireate-sidebar-menu-modal.js*", self._fulfill_modal_js)

    def _open_sidebar_phone_and_click_lead(self, page):
        page.wait_for_selector("#leftSideBar", timeout=30000)
        sidebar = page.locator("#leftSideBar")
        if page.viewport_size and page.viewport_size["width"] < 768:
            toggle = page.locator(".lsv7-mobile-toggle").first
            if toggle.count() and toggle.is_visible():
                toggle.click()
                page.wait_for_timeout(400)
        toggle_phone = sidebar.locator(".js-lr-phone-toggle")
        toggle_phone.click()
        panel = sidebar.locator("#lr-menu01-phone-panel")
        page.wait_for_timeout(350)
        panel.locator(".js-modal-form").click(force=True)

    def _fulfill_modal_js(self, route):
        route.fulfill(
            status=200,
            content_type="application/javascript; charset=utf-8",
            body=self.modal_js,
        )

    def _assert_cms_modal_open(self, page):
        page.wait_for_timeout(500)
        visible = page.locator(".modal-mail.in, .modal-mail.show, .modal.fade.in").first
        if visible.count() == 0:
            visible = page.locator(".modal-mail").filter(
                has=page.locator(':visible >> nth=0')
            ).first
        self.assertGreater(
            page.locator(".modal-mail:visible").count(),
            0,
            "CMS .modal-mail should be visible",
        )

    def _assert_inline_scroll_not_modal(self, page):
        page.wait_for_timeout(500)
        modal_open = page.locator("#lr01-sidebar-lead-modal.is-open").count()
        self.assertEqual(modal_open, 0, "should not open fallback on service longread")
        inline = page.locator("#lireate-lead-form, form.lx-mail-lead-form").filter(
            has_not=page.locator("#lr01-sidebar-lead-form")
        ).first
        self.assertGreater(inline.count(), 0, "inline lead form expected")

    def test_patent_hub_and_subpage_fallback_modal(self):
        for path, width in (
            ("/patentnye-zadachi/", 1440),
            ("/patentnye-zadachi/", 390),
            ("/patentnye-zadachi/poshliny-registraciya/", 1440),
            ("/patentnye-zadachi/poshliny-registraciya/", 390),
        ):
            ctx = self.browser.new_context(viewport={"width": width, "height": 900})
            page = ctx.new_page()
            self._prepare_page(page)
            page.goto(self.base + path, wait_until="load", timeout=90000)
            page.wait_for_selector("#lr01-sidebar-lead-modal", state="attached", timeout=30000)
            self._open_sidebar_phone_and_click_lead(page)
            page.wait_for_selector(
                "#lr01-sidebar-lead-modal.is-open", state="visible", timeout=15000
            )
            ctx.close()

    def test_cms_home_and_team_modal(self):
        for path, width in (("/", 1440), ("/team", 390)):
            ctx = self.browser.new_context(viewport={"width": width, "height": 900})
            page = ctx.new_page()
            self._prepare_page(page)
            page.goto(self.base + path, wait_until="load", timeout=90000)
            self._open_sidebar_phone_and_click_lead(page)
            self._assert_cms_modal_open(page)
            ctx.close()

    def test_registraciya_tz_inline_lead(self):
        for width in (1440, 390):
            ctx = self.browser.new_context(viewport={"width": width, "height": 900})
            page = ctx.new_page()
            self._prepare_page(page)
            page.goto(
                self.base + "/registraciya_tovarnogo_znaka/",
                wait_until="load",
                timeout=90000,
            )
            self._open_sidebar_phone_and_click_lead(page)
            self._assert_inline_scroll_not_modal(page)
            ctx.close()


if __name__ == "__main__":
    unittest.main()