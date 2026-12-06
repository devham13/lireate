import { chromium } from 'playwright';
import { spawn } from 'child_process';
import { fileURLToPath } from 'url';
import path from 'path';

const root = path.dirname(fileURLToPath(import.meta.url));
const port = process.argv[2] || '9888';
const prId = process.argv[3] || 'pr';
const baseUrl = `http://127.0.0.1:${port}/`;

const server = spawn('php', ['-S', `127.0.0.1:${port}`, 'router.php'], {
  cwd: root,
  stdio: 'ignore',
});

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function main() {
  await sleep(800);
  const browser = await chromium.launch();
  const blockSlow = (page) =>
    page.route('**/*', (route) => {
      const url = route.request().url();
      if (/fonts\.googleapis|fonts\.gstatic|unpkg\.com|mc\.yandex|googletagmanager|mail\.ru|facebook/.test(url)) {
        return route.abort();
      }
      return route.continue();
    });
  for (const [tag, vp] of [
    ['1440', { width: 1440, height: 900 }],
    ['390', { width: 390, height: 844 }],
  ]) {
    const page = await browser.newPage({ viewport: vp });
    await blockSlow(page);
    await page.goto(baseUrl, { waitUntil: 'domcontentloaded', timeout: 60000 });
    await sleep(1500);
    await page.screenshot({
      path: `/opt/cursor/artifacts/lireate-com-${prId}-full-${tag}.png`,
      fullPage: true,
      timeout: 120000,
      animations: 'disabled',
    });
  }

  const detail = await browser.newPage({ viewport: { width: 1440, height: 900 } });
  await blockSlow(detail);
  await detail.goto(baseUrl, { waitUntil: 'domcontentloaded', timeout: 60000 });
  await sleep(1000);

  if (prId.includes('01') || prId.includes('pr01')) {
    const el = await detail.$('#services');
    if (el) {
      await el.screenshot({ path: `/opt/cursor/artifacts/lireate-com-${prId}-detail-1440.png` });
    }
  } else if (prId.includes('02') || prId.includes('pr02')) {
    const el = await detail.$('#face .lcom-msg-wrap') || (await detail.$('#face'));
    if (el) {
      await el.screenshot({ path: `/opt/cursor/artifacts/lireate-com-${prId}-detail-1440.png` });
    }
  } else if (prId.includes('03') || prId.includes('pr03')) {
    const openBtn = await detail.$('#formButton');
    if (openBtn) {
      await openBtn.click({ timeout: 5000 });
    } else {
      await detail.click('.js-open-appearForm', { timeout: 5000 }).catch(() => {});
    }
    await sleep(600);
    const el = await detail.$('#appearBox-container');
    if (el) {
      await el.screenshot({ path: `/opt/cursor/artifacts/lireate-com-${prId}-detail-1440.png` });
    }
    for (const tag of ['1440', '390']) {
      const vp = tag === '1440' ? { width: 1440, height: 900 } : { width: 390, height: 844 };
      const p2 = await browser.newPage({ viewport: vp });
      await blockSlow(p2);
      await p2.goto(baseUrl, { waitUntil: 'domcontentloaded' });
      await sleep(800);
      await p2.click('#formButton, .js-open-appearForm').catch(() => {});
      await sleep(500);
      await p2.screenshot({
        path: `/opt/cursor/artifacts/lireate-com-${prId}-popup-${tag}.png`,
        fullPage: true,
      });
    }
  }

  await browser.close();
  server.kill();
  console.log('saved', prId);
}

main().catch((e) => {
  server.kill();
  console.error(e);
  process.exit(1);
});