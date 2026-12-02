#!/usr/bin/env node
/**
 * Probe modal-request on /registraciya_tovarnogo_znaka/ (desktop 1440 + mobile 390).
 * Output: /opt/cursor/artifacts/modal-reg-qa-20261202/
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const outDir = process.argv[2] || '/opt/cursor/artifacts/modal-reg-qa-20261202';
fs.mkdirSync(outDir, { recursive: true });

const base = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
if (!base) {
  console.error('LIREATE_PUBLIC_SITE_URL required');
  process.exit(1);
}
const url = `${base}/registraciya_tovarnogo_znaka/?utm_source=test&utm_medium=qa&utm_campaign=modal-reg`;
const TEST_NAME = 'ТЕСТ Лирейт modal-reg 02.12';
const PHONE = '+7 900 000-00-10';

const TRIGGER_SELECTORS = [
  { id: 'dock-lead', selector: 'a.lx-dock-lead[title*="заявк" i], a.lx-dock-lead' },
  { id: 'mobile-bar-lead', selector: '.lx-mobile-bar-btn--primary[data-lx-svc-lead], .lx-mobile-bar a[href="#contact"]' },
  { id: 'cta-smeta', selector: 'a.lx-cta-glow[href="#contact"]' },
  { id: 'nav-consult', selector: '.lx-nav-pill a.lx-btn-primary[href="#contact"]' },
  { id: 'js-modal-form', selector: '.js-modal-form' },
  { id: 'topBarRequest', selector: '.topBarRequest, .js-modal-form[data-tomail*="заявк" i]' },
];

async function runViewport(browser, name, width, height) {
  const ctx = await browser.newContext({
    viewport: { width, height },
    userAgent:
      'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
  });
  const page = await ctx.newPage();
  const consoleErr = [];
  page.on('console', (msg) => {
    if (msg.type() === 'error') consoleErr.push(msg.text());
  });
  page.on('pageerror', (err) => consoleErr.push(String(err)));

  await page.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
  await page.waitForTimeout(1500);

  const inv = await page.evaluate(() => ({
    jsModalCount: document.querySelectorAll('.js-modal-form').length,
    modalMail: !!document.querySelector('.modal-mail, .modal.show'),
    contactForm: !!document.getElementById('lireate-lead-form'),
    dockLead: !!document.querySelector('.lx-dock-lead'),
  }));

  await page.screenshot({ path: path.join(outDir, `${name}-before.png`), fullPage: false });

  const triggerResults = [];
  for (const t of TRIGGER_SELECTORS) {
    const loc = page.locator(t.selector);
    const count = await loc.count();
    let visible = 0;
    if (count) visible = await loc.first().isVisible().catch(() => false);
    triggerResults.push({ ...t, count, visible });
  }

  let modalOpened = false;
  let mailResult = null;
  let successText = '';

  const tryOpen = async () => {
    const dock = page.locator('a.lx-dock-lead').first();
    if (await dock.count()) {
      await dock.scrollIntoViewIfNeeded().catch(() => {});
      await dock.click({ timeout: 10000 }).catch(() => {});
      await page.waitForTimeout(800);
    }
    modalOpened = await page
      .locator('.modal-mail.show, .modal.in, .modal.show, [role="dialog"].lx-svc-request-modal:not([hidden]), .lx-svc-request-modal.is-open')
      .first()
      .isVisible()
      .catch(() => false);
    if (!modalOpened) {
      const contactInView = await page.evaluate(() => {
        const c = document.getElementById('contact');
        if (!c) return false;
        const r = c.getBoundingClientRect();
        return r.top < window.innerHeight * 0.5 && r.bottom > 0;
      });
      if (contactInView) modalOpened = false;
    }
  };

  await tryOpen();

  let form = page.locator(
    '.modal.show form.ajax_form, .modal-mail.show form.ajax_form, .lx-svc-request-modal form, .lx-svc-request-modal__form'
  );
  if (!(await form.count())) {
    form = page.locator('#lireate-lead-form');
  }

  if (await form.count()) {
    const inModal = await form
      .first()
      .evaluate((el) => {
        return !!(el.closest('.modal, .lx-svc-request-modal'));
      })
      .catch(() => false);

    await form.locator('input[name="tel"], input[name="phone"]').first().fill(PHONE, { force: true }).catch(() => {});
    await form.locator('input[name="name"]').first().fill(TEST_NAME, { force: true }).catch(() => {});
    const consent = form.locator('input[name="consent_request"], input[name="pd_agree"]').first();
    if (await consent.count()) await consent.check({ force: true }).catch(() => {});

    const mailWait = page.waitForResponse((r) => r.url().includes('/mail.php'), { timeout: 60000 }).catch(() => null);
    const submit = form.locator('button[type="submit"], .lx-form-submit, input[type="submit"]').first();
    await submit.click({ force: true }).catch((e) => {
      mailResult = { submitError: e.message };
    });
    const resp = await mailWait;
    if (resp) {
      const body = (await resp.text().catch(() => '')).slice(0, 200);
      mailResult = { url: resp.url(), status: resp.status(), body };
    }
    successText = await page
      .locator('.m_success, .lx-form-success.is-visible, #lf-success.is-visible')
      .first()
      .textContent()
      .catch(() => '');
  }

  await page.screenshot({ path: path.join(outDir, `${name}-after.png`), fullPage: false });

  const report = {
    viewport: name,
    width,
    height,
    url,
    inventory: inv,
    triggers: triggerResults,
    modalOpened,
    mailResult,
    successText: (successText || '').trim().slice(0, 200),
    consoleErrors: consoleErr.slice(0, 20),
  };
  fs.writeFileSync(path.join(outDir, `${name}.json`), JSON.stringify(report, null, 2));
  await ctx.close();
  return report;
}

const browser = await chromium.launch({ headless: true });
const d = await runViewport(browser, 'desktop-1440', 1440, 900);
const m = await runViewport(browser, 'mobile-390', 390, 844);
await browser.close();
fs.writeFileSync(path.join(outDir, 'summary.json'), JSON.stringify({ desktop: d, mobile: m }, null, 2));
console.log(JSON.stringify({ desktop: d, mobile: m }, null, 2));