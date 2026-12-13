import { chromium } from "playwright";
import fs from "fs";
import path from "path";

const base =
  process.env.LIREATE_BASE_URL ||
  process.env.LIREATE_PUBLIC_SITE_URL ||
  "http://127.0.0.1";
const outDir = process.env.LIREATE_MENU01_ARTIFACTS || "/opt/cursor/artifacts";
const pages = [
  { slug: "home", url: `${base}/` },
  { slug: "rtz", url: `${base}/registraciya_tovarnogo_znaka/` },
];

const viewports = [
  { tag: "desktop-1440x900", width: 1440, height: 900, mobileMenu: false },
  { tag: "mobile-390x844", width: 390, height: 844, mobileMenu: true },
];

const issues = [];

function note(msg) {
  issues.push(msg);
}

async function checkDom(page) {
  const counts = await page.evaluate(() => ({
    sidebars: document.querySelectorAll("#leftSideBar").length,
    navs: document.querySelectorAll("#leftSideNav").length,
    collapse: document.querySelectorAll("#collapseSide").length,
    htmlEnd: (document.documentElement.outerHTML.match(/<\/html>/gi) || []).length,
  }));
  if (counts.sidebars !== 1) note(`#leftSideBar count=${counts.sidebars}`);
  if (counts.navs !== 1) note(`#leftSideNav count=${counts.navs}`);
  if (counts.collapse > 1) note(`#collapseSide count=${counts.collapse}`);
  if (counts.htmlEnd !== 1) note(`</html> count=${counts.htmlEnd}`);
  const bodyText = await page.content();
  if (/fatal error|parse error/i.test(bodyText)) note("Fatal/Parse error in HTML");
  if (bodyText.includes("Все услуги")) note('Found forbidden menu item "Все услуги"');
}

async function sampleStyles(page) {
  return page.evaluate(() => {
    const bar = document.querySelector("#leftSideBar.lr-menu01");
    if (!bar) return { missing: true };
    const cs = getComputedStyle(bar);
    const title = bar.querySelector(".lr-menu01-section-title");
    const row = bar.querySelector(".lr-menu01-row");
    const sub = bar.querySelector(".lr-menu01-sub .leftSideNaviInSection");
    const pick = (el) =>
      el
        ? {
            fontSize: getComputedStyle(el).fontSize,
            fontWeight: getComputedStyle(el).fontWeight,
            height: el.getBoundingClientRect().height,
          }
        : null;
    return {
      width: cs.width,
      title: pick(title),
      row: pick(row),
      sub: pick(sub),
    };
  });
}

async function capture(ctx, pageConf, vp) {
  const page = await ctx.newPage();
  await page.setViewportSize({ width: vp.width, height: vp.height });
  await page.goto(pageConf.url, { waitUntil: "networkidle", timeout: 120000 });
  await checkDom(page);
  if (vp.mobileMenu) {
    const toggle = page.locator("#lsv7-mobile-toggle");
    if (await toggle.count()) {
      await toggle.click();
      await page.waitForTimeout(400);
    }
  }
  const file = path.join(outDir, `${pageConf.slug}-${vp.tag}.png`);
  await page.screenshot({ path: file, fullPage: false });
  const styles = await sampleStyles(page);
  const report = path.join(outDir, `${pageConf.slug}-${vp.tag}-styles.json`);
  fs.writeFileSync(report, JSON.stringify(styles, null, 2));
  await page.close();
}

fs.mkdirSync(outDir, { recursive: true });

const browser = await chromium.launch();
const context = await browser.newContext({
  ignoreHTTPSErrors: true,
  extraHTTPHeaders: { "Cache-Control": "no-cache", Pragma: "no-cache" },
});

for (const pageConf of pages) {
  for (const vp of viewports) {
    await capture(context, pageConf, vp);
  }
}

await browser.close();

const reportPath = path.join(outDir, "qa-menu01-issues.json");
fs.writeFileSync(reportPath, JSON.stringify({ base, issues }, null, 2));
if (issues.length) {
  console.error("QA issues:", issues);
  process.exit(2);
}
console.log("QA OK", outDir);