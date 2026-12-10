import { chromium } from 'playwright';

const base = process.argv[2] || 'http://127.0.0.1:9888';

const sections = [
  { id: 'face', name: 'hero', metrics: (r) => ({ forms: r.querySelectorAll('#face form').length, h1: r.querySelectorAll('#face h1').length }) },
  { id: 'services', name: 'pricing', metrics: (r) => ({ price_blocks: r.querySelectorAll('#services .services-box').length }) },
  { id: 'rewievs', name: 'reviews', metrics: (r) => ({ cards: r.querySelectorAll('#rewievs .review').length, imgs: r.querySelectorAll('#rewievs .img_box').length }) },
  { id: 'lcom-cases', name: 'cases', metrics: (r) => ({ cards: r.querySelectorAll('#lcom-cases .lcom-vk-case-card').length }) },
  { id: 'team', name: 'team', metrics: (r) => ({ slides: r.querySelectorAll('#team .team-slider .swiper-slide').length, team_img: r.querySelectorAll('#team .team-img').length }) },
  { id: 'portfolio2', name: 'portfolio', metrics: (r) => ({ marks: r.querySelectorAll('#portfolio2 .trade_mark_link, #portfolio_box .trade_mark_link').length }) },
  { id: 'youtube', name: 'rutube', metrics: (r) => ({ iframes: r.querySelectorAll('#youtube iframe').length }) },
  { id: 'about', name: 'about', metrics: (r) => ({ doc_rows: r.querySelectorAll('#about .doc').length }) },
  { id: 'politics', name: 'footer_legal', metrics: (r) => ({ links: r.querySelectorAll('#politics a').length }) },
];

async function measure(path) {
  const browser = await chromium.launch();
  const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
  await page.goto(base + path, { waitUntil: 'domcontentloaded', timeout: 90000 });
  await page.waitForTimeout(2000);
  const popup = await page.evaluate(() => ({
    appearBox: document.querySelectorAll('#appearBox-container').length,
    messenger_buttons: document.querySelectorAll('#appearBox-container .write-us a').length,
  }));
  const out = { path, sections: {}, popup };
  for (const s of sections) {
    out.sections[s.name] = await page.evaluate(({ sid, fnBody }) => {
      const sectionEl = document.getElementById(sid);
      if (!sectionEl) {
        return { missing: true };
      }
      const m = new Function('r', `return (${fnBody})(r)`);
      return m(sectionEl);
    }, { sid: s.id, fnBody: s.metrics.toString() });
  }
  await browser.close();
  return out;
}

const ru = await measure('/');
const en = await measure('/en/');
console.log(JSON.stringify({ ru, en }, null, 2));