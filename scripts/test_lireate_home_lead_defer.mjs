/**
 * Home lead form: defer on lireate-lead-mail.js must not block submit (jQuery ajax_form on prod).
 * Intercepts POST /mail.php — no real lead.
 */
import fs from 'node:fs';
import puppeteer from 'puppeteer-core';

const LIVE_HOME = process.env.LIREATE_LIVE_HOME || '';
if (!LIVE_HOME) {
  throw new Error('Set LIREATE_LIVE_HOME for defer form check');
}

async function main() {
  const chrome =
    process.env.CHROME_PATH ||
    ['/usr/bin/google-chrome-stable', '/usr/bin/chromium', '/usr/bin/chromium-browser'].find((p) =>
      fs.existsSync(p),
    );
  if (!chrome) throw new Error('Chrome missing');
  const browser = await puppeteer.launch({
    executablePath: chrome,
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
  });
  const page = await browser.newPage();
  let mailPosted = false;
  await page.setRequestInterception(true);
  page.on('request', (req) => {
    if (req.url().includes('/mail.php') && req.method() === 'POST') {
      mailPosted = true;
      req.respond({
        status: 200,
        contentType: 'application/json',
        body: '["success"]',
      });
      return;
    }
    req.continue();
  });
  await page.goto(LIVE_HOME, { waitUntil: 'networkidle2', timeout: 120000 });
  await page.evaluate(() => {
    const el = document.getElementById('lh4-contact') || document.getElementById('lh4-lead-form');
    if (el && el.scrollIntoView) {
      el.scrollIntoView({ block: 'center' });
    }
  });
  const formOk = await page.evaluate(() => {
    const form = document.getElementById('lh4-lead-form');
    return !!(form && document.querySelector('script[src*="lireate-lead-mail"]'));
  });
  if (!formOk) {
    throw new Error('lh4-lead-form or lead-mail script missing on live home');
  }
  await page.waitForSelector('#lh4-lead-form input[name="tel"]', { timeout: 15000 });
  await page.type('#lh4-name', 'Тест defer', { delay: 20 });
  await page.type('#lh4-phone', '79600484957', { delay: 20 });
  await page.click('#lh4-consent');
  const hasJquery = await page.evaluate(() => typeof window.jQuery !== 'undefined' || typeof window.$ !== 'undefined');
  await page.click('#lh4-lead-form button[type="submit"]');
  await new Promise((r) => setTimeout(r, 2500));
  await browser.close();
  const report = {
    checked_at: new Date().toISOString(),
    mail_post_intercepted: mailPosted,
    jquery_present: hasJquery,
    note: 'PR добавляет defer только на lead-mail.js; отправка главной на проде идёт через jQuery .ajax_form в main.js, не через window.lireateLeadMail.',
  };
  fs.mkdirSync('reports/seo-20261209', { recursive: true });
  fs.writeFileSync('reports/seo-20261209/lead-form-defer-check.json', JSON.stringify(report, null, 2));
  if (!mailPosted) {
    throw new Error('mail.php was not POSTed on simulated submit');
  }
  console.log('OK lead form defer check', report);
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});