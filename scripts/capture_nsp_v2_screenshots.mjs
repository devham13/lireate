/**
 * node scripts/capture_nsp_v2_screenshots.mjs [baseUrl]
 * Default base: http://127.0.0.1:8780
 */
import { chromium } from "playwright";
import path from "path";

const BASE = process.argv[2] || "http://127.0.0.1:8780";
const OUT = "/opt/cursor/artifacts";
const SLUGS = [
  "zapatentovat_nazvanie",
  "registraciya_logotipa",
  "tovarnyy_znak_na_angliyskom_yazyke",
  "uslugi_po_tovarnym_znakam",
];
const VIEWS = [
  { tag: "1440", width: 1440, height: 900 },
  { tag: "390", width: 390, height: 844 },
];

const browser = await chromium.launch();
for (const vp of VIEWS) {
  const context = await browser.newContext({
    viewport: { width: vp.width, height: vp.height },
    deviceScaleFactor: 1,
  });
  const page = await context.newPage();
  for (const slug of SLUGS) {
    const url = `${BASE}/${slug}/`;
    await page.goto(url, { waitUntil: "networkidle", timeout: 120000 });
    await page.waitForTimeout(400);
    const top = path.join(OUT, `v2-${slug}-top-${vp.tag}.png`);
    await page.screenshot({ path: top, fullPage: false });
    const full = path.join(OUT, `v2-${slug}-full-${vp.tag}.png`);
    await page.screenshot({ path: full, fullPage: true });
    console.log("wrote", top, full);
  }
  await context.close();
}
await browser.close();