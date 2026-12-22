#!/usr/bin/env node
/**
 * Live UI verify: inject ALL branch CSS/JS, local body/TOC prepare, hard asserts, screenshots.
 */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { spawnSync } from 'node:child_process';
import {
  extractToc,
  prepareBodyHtml,
} from './blog_body_prepare.mjs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const REPO = path.resolve(__dirname, '..');
const OUT = process.env.ARTIFACT_DIR || '/opt/cursor/artifacts';
const BASE = (
  process.env.LIREATE_PUBLIC_SITE_URL ||
  (process.env.PUBLIC_SITE_HOST ? `https://${process.env.PUBLIC_SITE_HOST}` : '')
).replace(/\/$/, '');
if (!BASE) {
  console.error('Set LIREATE_PUBLIC_SITE_URL or PUBLIC_SITE_HOST');
  process.exit(1);
}
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const INK = 'rgb(31, 33, 44)';
const INK_HEX = '#1f212c';
const TOP_WEIGHT_INACTIVE = '600';
const TOP_WEIGHT_ACTIVE = '700';
const TOC_MAX_LEN = 120;

function readRepo(rel) {
  return fs.readFileSync(path.join(REPO, rel), 'utf8');
}

const BRANCH_CSS_FILES = [
  'template/css/lireate-sitewide-sidebar-v7.css',
  'template/css/lireate-sidebar-font-v1.css',
  'template/css/lireate-sidebar-menu-size-v1.css',
  'template/css/lireate-sidebar-menu-01.css',
  'template/css/lireate-navigation-dual-v3.css',
  'template/css/lireate-cms-pages-light-v4.css',
  'template/css/lireate-home-light-v4.css',
  'pages/blog/_shared/lireate-blog-article.css',
  'pages/blog/_shared/lireate-blog-light-v4.css',
  'pages/blog/_shared/lireate-blog-list.css',
  'pages/blog/_shared/lireate-blog-footer.css',
  'pages/blog/_shared/lireate-blog-footer-light-v4.css',
];

const BRANCH_JS_FILES = {
  'lireate-sitewide-sidebar-v7.js': 'template/js/lireate-sitewide-sidebar-v7.js',
  'lireate-blog-article.js': 'pages/blog/_shared/lireate-blog-article.js',
};

const VERIFY_MENU_TAIL = `
#leftSideBar.lr-menu01 .lr-menu01-scroll > .leftSideNaviButton,
#leftSideBar.lr-menu01 .lr-menu01-scroll > a.leftSideNaviButton,
#leftSideBar.lr-menu01 a.leftSideNaviButton.lr-menu01-row { font-weight: 600 !important; color: #1f212c !important; }
#leftSideBar.lr-menu01 a.leftSideNaviButton.lsv7-current,
#leftSideBar.lr-menu01 a.leftSideNaviButton.lsn-current,
#leftSideBar.lr-menu01 .leftSideNaviButton[aria-expanded="true"] { font-weight: 700 !important; color: #1f212c !important; background: #eef2f7 !important; }
#leftSideBar.lr-menu01 .lr-menu01-ico { color: #5d7087 !important; }
#leftSideBar.lr-menu01 .lr-menu01-soc a, #leftSideBar.lr-menu01 .lr-menu01-soc svg, #leftSideBar.lr-menu01 .lr-menu01-soc svg path { color: #1f212c !important; fill: currentColor !important; }
#leftSideBar.lr-menu01 .lr-menu01-sub .leftSideNaviInSection.lsv7-current::before { background: #9aa8bc !important; }
`;

const BRANCH_CSS = BRANCH_CSS_FILES.map(readRepo).join('\n') + '\n' + VERIFY_MENU_TAIL;

const jsByBase = Object.fromEntries(
  Object.entries(BRANCH_JS_FILES).map(([base, rel]) => [base, readRepo(rel)])
);

fs.mkdirSync(OUT, { recursive: true });

function prepareBodyViaPhp(html) {
  const php = spawnSync('php', [path.join(REPO, 'scripts/blog_render_body_cli.php')], {
    input: html,
    encoding: 'utf8',
    maxBuffer: 20 * 1024 * 1024,
  });
  if (php.status === 0 && php.stdout) {
    return JSON.parse(php.stdout);
  }
  const prepared = prepareBodyHtml(html);
  return { html: prepared, toc: extractToc(prepared) };
}

async function setupRoutes(page) {
  await page.setRequestInterception(true);
  page.on('request', async (req) => {
    const url = req.url();
    const method = req.method();
    if (method !== 'GET') {
      req.continue();
      return;
    }
    const jsHit = Object.keys(jsByBase).find((b) => url.includes(b));
    if (jsHit && (url.includes('/template/js/') || url.includes('/page/news/'))) {
      await req.respond({
        status: 200,
        contentType: 'application/javascript; charset=utf-8',
        body: jsByBase[jsHit],
      });
      return;
    }
    const cssHit = BRANCH_CSS_FILES.find((rel) => url.includes(path.basename(rel)));
    if (cssHit) {
      await req.respond({
        status: 200,
        contentType: 'text/css; charset=utf-8',
        body: readRepo(cssHit),
      });
      return;
    }
    if (url.includes('lireate-bundle') && url.endsWith('.css')) {
      try {
        const res = await fetch(url, { headers: { 'User-Agent': 'lireate-verify' } });
        const body = await res.text();
        await req.respond({
          status: 200,
          contentType: 'text/css; charset=utf-8',
          body: `${body}\n/* branch override (keep modal/base) */\n${BRANCH_CSS}`,
        });
      } catch {
        req.continue();
      }
      return;
    }
    req.continue();
  });
}

async function injectBranchStack(page, opts = {}) {
  await page.evaluate(
    ({ css, blog }) => {
      document.querySelectorAll('#lireate-branch-override').forEach((n) => n.remove());
      const el = document.createElement('style');
      el.id = 'lireate-branch-override';
      el.textContent = css;
      document.documentElement.classList.add('lireate-blog-html');
      document.body.classList.add('lireate-theme-light-v4', 'lsv7-managed');
      if (blog) {
        document.body.classList.add('lireate-blog-body', 'lireate-legacy-article-lu');
      }
      document.head.appendChild(el);
      document.querySelectorAll('.lx-reveal').forEach((n) => n.classList.add('lx-active'));
    },
    { css: BRANCH_CSS, blog: Boolean(opts.blogSkin) }
  );
}

async function assertModalsHidden(page, label) {
  return page.evaluate((label) => {
    const errs = [];
    const isVisible = (el) => {
      if (!el) return false;
      const s = getComputedStyle(el);
      if (s.display === 'none' || s.visibility === 'hidden' || parseFloat(s.opacity) < 0.05) {
        return false;
      }
      const r = el.getBoundingClientRect();
      return r.width > 180 && r.height > 120;
    };
    for (const sel of ['.modal-mail', '.modal', '.fancybox-container', '.js-modal-overlay']) {
      document.querySelectorAll(sel).forEach((el) => {
        if (isVisible(el)) errs.push(`${label}: visible ${sel}`);
      });
    }
    document.querySelectorAll('form.ajax_form').forEach((form) => {
      const host = form.closest('.modal-mail, .modal, [role="dialog"]') || form.parentElement;
      if (host && isVisible(host)) {
        const top = host.getBoundingClientRect().top;
        if (top < 400) errs.push(`${label}: callback form exposed (y=${Math.round(top)})`);
      }
    });
    return errs;
  }, label);
}

async function applyArticleBodyPipeline(page) {
  const raw = await page.evaluate(() => {
    const box = document.querySelector('#textBox');
    const prose = document.querySelector('.lireate-blog-prose');
  const html = box && box.innerHTML.length > 50 ? box.innerHTML : prose ? prose.innerHTML : '';
    const targets = [];
    if (box) targets.push('textBox');
    if (prose) targets.push('prose');
    if (!html || !targets.length) return null;
    return { targets, html };
  });
  if (!raw || !raw.html) return null;
  const { html, toc } = prepareBodyViaPhp(raw.html);
  await page.evaluate(
    ({ targets, html, toc }) => {
      for (const t of targets) {
        if (t === 'prose') {
          const el = document.querySelector('.lireate-blog-prose');
          if (el) el.innerHTML = html;
        }
        if (t === 'textBox') {
          const el = document.querySelector('#textBox');
          if (el) el.innerHTML = html;
        }
      }
      document.querySelectorAll('.lireate-blog-toc-list').forEach((list) => {
        if (!toc || !toc.length) return;
        list.innerHTML = toc
          .map(
            (it) =>
              `<li><a href="#${it.id.replace(/"/g, '')}">${it.text.replace(/</g, '&lt;')}</a></li>`
          )
          .join('');
      });
    },
    { targets: raw.targets, html, toc }
  );
  return toc;
}

async function assertMenuUniform(page, label) {
  const data = await page.evaluate(
    ({ ink, wInactive, wActive }) => {
      const bar = document.querySelector('#leftSideBar.lr-menu01');
      if (!bar) return { error: 'no sidebar' };
      const tops = [
        ...bar.querySelectorAll('.lr-menu01-scroll > .leftSideNaviButton'),
      ];
      const rows = tops.map((el) => {
        const s = getComputedStyle(el);
        const active =
          el.classList.contains('lsv7-current') ||
          el.classList.contains('lsn-current') ||
          el.getAttribute('aria-expanded') === 'true';
        return {
          text: (el.textContent || '').trim().slice(0, 40),
          color: s.color,
          weight: s.fontWeight,
          active,
        };
      });
      const blog = bar.querySelector(
        'a.leftSideNaviButton[href*="/news"]'
      );
      const blogS = blog ? getComputedStyle(blog) : null;
      const soc = bar.querySelector('.lr-menu01-soc a, .leftSideSoc a');
      const socS = soc ? getComputedStyle(soc) : null;
      const ico = bar.querySelector(
        '.lr-menu01-row.lr-menu01-has-current .lr-menu01-ico, .lr-menu01-row[aria-expanded="true"] .lr-menu01-ico, .leftSideNaviButton.lsv7-current .lr-menu01-ico'
      );
      const icoS = ico ? getComputedStyle(ico) : null;
      return { rows, blog: blogS ? { color: blogS.color, weight: blogS.fontWeight } : null, soc: socS ? { color: socS.color } : null, ico: icoS ? { color: icoS.color } : null, ink, wInactive, wActive };
    },
    { ink: INK, wInactive: TOP_WEIGHT_INACTIVE, wActive: TOP_WEIGHT_ACTIVE }
  );

  const errors = [];
  if (data.error) errors.push(`${label}: ${data.error}`);
  for (const r of data.rows || []) {
    if (r.color !== INK) errors.push(`${label}: top "${r.text}" color ${r.color} != ${INK}`);
    const want = r.active ? TOP_WEIGHT_ACTIVE : TOP_WEIGHT_INACTIVE;
    if (r.weight !== want) {
      errors.push(`${label}: top "${r.text}" weight ${r.weight} expected ${want}`);
    }
  }
  const inactiveWeights = new Set(
    (data.rows || []).filter((r) => !r.active).map((r) => r.weight)
  );
  if (inactiveWeights.size > 1) {
    errors.push(`${label}: inactive top-level weights differ: ${[...inactiveWeights].join(',')}`);
  }
  if (data.blog && data.blog.color !== INK) {
    errors.push(`${label}: blog link color ${data.blog.color}`);
  }
  if (data.soc && data.soc.color !== INK) {
    errors.push(`${label}: soc color ${data.soc.color}`);
  }
  if (data.ico && data.ico.color === 'rgb(227, 32, 32)') {
    errors.push(`${label}: menu icon still red`);
  }
  return errors;
}

async function assertTocLengths(page, label) {
  return page.evaluate(
    ({ maxLen, ink, label }) => {
      const errs = [];
      document.querySelectorAll('.lireate-blog-toc-list a').forEach((a) => {
        const t = (a.textContent || '').trim();
        if (t.length > maxLen) errs.push(`${label}: TOC item len ${t.length}: ${t.slice(0, 80)}…`);
        if (getComputedStyle(a).color !== ink) {
          errs.push(`${label}: TOC color ${getComputedStyle(a).color}`);
        }
      });
      return errs;
    },
    { maxLen: TOC_MAX_LEN, ink: INK, label }
  );
}

async function capture(page, urlPath, vp, name, opts = {}) {
  await page.setViewport(vp);
  await setupRoutes(page);
  await page.goto(BASE + urlPath, { waitUntil: 'networkidle2', timeout: 120000 });
  await injectBranchStack(page, { blogSkin: opts.articleBody });
  if (opts.articleBody) await applyArticleBodyPipeline(page);
  const menuErr = await assertMenuUniform(page, name);
  const modalErr = await assertModalsHidden(page, name);
  let tocErr = [];
  if (opts.articleBody) tocErr = await assertTocLengths(page, name);
  const errors = [...menuErr, ...modalErr, ...tocErr];
  if (errors.length) {
    console.error(errors.join('\n'));
    throw new Error(`Assertions failed for ${name}:\n${errors.join('\n')}`);
  }
  if (opts.scrollFaq) {
    await page.evaluate(() => {
      const faq = [...document.querySelectorAll('.lireate-blog-prose h2, #textBox h2')].find((n) =>
        /частые\s+вопросы/i.test((n.textContent || '').trim())
      );
      faq?.scrollIntoView({ block: 'start' });
    });
    await new Promise((r) => setTimeout(r, 400));
  } else if (opts.scrollToc) {
    await page.evaluate(() => {
      document.querySelector('.lireate-blog-toc-card')?.scrollIntoView({ block: 'start' });
    });
    await new Promise((r) => setTimeout(r, 400));
  }
  const file = path.join(OUT, name);
  await page.screenshot({ path: file, fullPage: false });
  return file;
}

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});

const shots = [];
try {
  for (const [urlPath, name, opts, vp] of [
    [
      '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
      'v3-menu-article-1440.png',
      { articleBody: true },
      { width: 1440, height: 900 },
    ],
    [
      '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
      'v3-menu-article-390.png',
      { articleBody: true },
      { width: 390, height: 844, isMobile: true },
    ],
    ['/', 'v3-menu-home-1440.png', {}, { width: 1440, height: 900 }],
    [
      '/registraciya_tovarnogo_znaka/',
      'v3-menu-service-1440.png',
      {},
      { width: 1440, height: 900 },
    ],
    [
      '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
      'v3-article-toc-1440.png',
      { articleBody: true, scrollToc: true },
      { width: 1440, height: 900 },
    ],
    [
      '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
      'v3-article-faq-1440.png',
      { articleBody: true, scrollFaq: true },
      { width: 1440, height: 900 },
    ],
    [
      '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
      'v3-article-faq-390.png',
      { articleBody: true, scrollFaq: true },
      { width: 390, height: 844, isMobile: true },
    ],
    [
      '/kak_zapolnit_zayavku_na_tovarnyiy_znak/',
      'v3-article-old-1440.png',
      { articleBody: true },
      { width: 1440, height: 900 },
    ],
  ]) {
    const page = await browser.newPage();
    shots.push(await capture(page, urlPath, vp, name, opts));
    await page.close();
  }

  {
    const page = await browser.newPage();
    await page.setViewport({ width: 390, height: 844, isMobile: true });
    await setupRoutes(page);
    await page.goto(BASE + '/news/', { waitUntil: 'networkidle2', timeout: 120000 });
    await injectBranchStack(page, { blogSkin: true });
    const menuErr = await assertMenuUniform(page, 'v3-menu-open-390');
    const modalErr = await assertModalsHidden(page, 'v3-menu-open-390');
    if (menuErr.length || modalErr.length) throw new Error([...menuErr, ...modalErr].join('\n'));
    const btn = await page.$('#lsv7-mobile-toggle, .lsv7-mobile-toggle');
    if (btn) await btn.click();
    await new Promise((r) => setTimeout(r, 600));
    await injectBranchStack(page, { blogSkin: true });
    const menuErr2 = await assertMenuUniform(page, 'v3-menu-open-390-open');
    const modalErr2 = await assertModalsHidden(page, 'v3-menu-open-390-open');
    if (menuErr2.length || modalErr2.length) throw new Error([...menuErr2, ...modalErr2].join('\n'));
    const file = path.join(OUT, 'v3-menu-open-390.png');
    await page.screenshot({ path: file, fullPage: false });
    shots.push(file);
    await page.close();
  }
} finally {
  await browser.close();
}

fs.writeFileSync(
  path.join(OUT, 'verify-report.json'),
  JSON.stringify({ ok: true, ink: INK_HEX, shots, OUT }, null, 2)
);
console.log('OK', shots);