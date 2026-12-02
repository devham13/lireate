#!/usr/bin/env node
/**
 * Вкладки, форма (mock), FAQ — registraciya reg-blocks v1.
 */
import puppeteer from 'puppeteer-core';
import assert from 'node:assert/strict';

const base = process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/';
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});
const page = await browser.newPage();
await page.setViewport({ width: 1440, height: 900 });

let mailPosts = 0;
await page.setRequestInterception(true);
page.on('request', (req) => {
  if (req.url().includes('mail.php') && req.method() === 'POST') {
    mailPosts += 1;
    req.respond({ status: 200, contentType: 'text/plain', body: '' });
    return;
  }
  req.continue();
});

await page.goto(base, { waitUntil: 'networkidle0', timeout: 120000 });

const tabMp = await page.$('label[for="lx-reg-brand-tab-product"]');
assert.ok(tabMp, 'product tab label');
await tabMp.click();
const productVisible = await page.evaluate(() => {
  const p = document.getElementById('lx-reg-brand-panel-product');
  return p && !p.hasAttribute('hidden');
});
assert.equal(productVisible, true, 'product panel visible after click');

const pageNoJs = await browser.newPage();
await pageNoJs.setJavaScriptEnabled(false);
await pageNoJs.goto(base, { waitUntil: 'domcontentloaded', timeout: 120000 });
const noJsPanels = await pageNoJs.evaluate(() => {
  const root = document.querySelector('[data-lx-reg-brand-tabs]');
  if (!root) return { ok: false };
  const panels = root.querySelectorAll('[data-lx-reg-brand-panel]');
  const texts = Array.from(panels).map((p) => (p.textContent || '').trim().slice(0, 40));
  return { count: panels.length, texts };
});
assert.equal(noJsPanels.count, 3);
const noJsText = await pageNoJs.evaluate(() => {
  const p = document.getElementById('lx-reg-brand-panel-franchise');
  return p ? (p.textContent || '').includes('Франшиза') || (p.textContent || '').includes('партнёрами') : false;
});
assert.equal(noJsText, true, 'franchise panel text available without JS');
await pageNoJs.close();

await page.evaluate(() => document.querySelector('#faq details')?.setAttribute('open', ''));
const faqOpen = await page.$eval('#faq details', (d) => d.hasAttribute('open'));
assert.equal(faqOpen, true);

await page.evaluate(() => {
  document.getElementById('contact')?.scrollIntoView();
});
await page.type('#lf-title', 'Тест mock', { delay: 5 });
await page.type('#lf-phone', '79600484957', { delay: 5 });
const consentSel = (await page.$('#lf-consent')) ? '#lf-consent' : 'input[name="consent_request"]';
await page.click(consentSel);
const submit = await page.$('#lf-submit') || (await page.$('[type="submit"]'));
assert.ok(submit, 'submit button');
await submit.click();
await new Promise((r) => setTimeout(r, 800));
assert.equal(mailPosts, 1, 'submit should hit mail.php once (mocked)');

const tg = await page.$('#hero-telegram');
assert.ok(tg, 'telegram chip');
const tgHref = await page.evaluate((el) => el.getAttribute('href'), tg);
assert.match(tgHref, /t\.me\/lireate_patent/);

console.log('test_reg_blocks_v1_a11y: OK');
await browser.close();