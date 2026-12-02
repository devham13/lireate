#!/usr/bin/env node
/** v6 motion demos per variant → artifacts/reg-blocks-v8/{a,b}/motion-demo-*.mp4 */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import { spawn } from 'node:child_process';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const rootOut = '/opt/cursor/artifacts/reg-blocks-v8';
const variants = ['c', 'd', 'e'];
const fps = 2;

function encodeMp4(frameDir, outFile) {
  return new Promise((resolve, reject) => {
    const proc = spawn(
      'ffmpeg',
      ['-y', '-framerate', String(fps), '-i', path.join(frameDir, 'f%04d.jpg'), '-c:v', 'libx264', '-pix_fmt', 'yuv420p', '-movflags', '+faststart', outFile],
      { stdio: 'inherit' }
    );
    proc.on('exit', (code) => (code === 0 ? resolve() : reject(new Error('ffmpeg ' + code))));
  });
}

async function recordViewport(width, height, tag, variant) {
  const browser = await puppeteer.launch({
    executablePath: chrome,
    headless: true,
    args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
  });
  const page = await browser.newPage();
  await page.setViewport({ width, height, deviceScaleFactor: 1 });
  const outDir = path.join(rootOut, variant);
  const frameDir = path.join(outDir, `_frames_${tag}`);
  fs.mkdirSync(outDir, { recursive: true });
  fs.rmSync(frameDir, { recursive: true, force: true });
  fs.mkdirSync(frameDir, { recursive: true });

  let frameIndex = 0;
  const snap = async () => {
    await page.screenshot({
      path: path.join(frameDir, `f${String(frameIndex++).padStart(4, '0')}.jpg`),
      type: 'jpeg',
      quality: 82,
    });
  };
  const beat = async (ms) => {
    await new Promise((r) => setTimeout(r, ms));
    await snap();
  };
  const scrollTo = async (id, waitMs) => {
    await page.evaluate((blockId) => {
      const el = document.getElementById(blockId);
      if (!el) return;
      const nav = document.querySelector('.lx-nav-shell');
      const navH = nav ? nav.getBoundingClientRect().height : 88;
      el.scrollIntoView({ block: 'start', behavior: 'smooth' });
      window.scrollBy(0, -navH - 8);
    }, id);
    await beat(waitMs);
  };

  const url = baseUrl + (baseUrl.includes('?') ? '&' : '?') + 'regv=' + variant;
  await page.goto(url, { waitUntil: 'networkidle0', timeout: 120000 });
  await beat(700);
  await scrollTo('brand-benefits', 1100);
  await beat(500);
  if (variant === 'd') {
    await page.evaluate(() => {
      document.querySelectorAll('[data-lx-reg-e-journey]').forEach((el) => el.classList.add('lx-reg-e-journey--visible'));
    });
    const toggles = await page.$$('[data-lx-reg-d-toggle]');
    if (toggles[1]) {
      await toggles[1].click();
      await beat(900);
    }
    if (toggles[2]) {
      await toggles[2].click();
      await beat(900);
    }
    if (toggles[0]) {
      await toggles[0].click();
      await beat(800);
    }
  } else {
    await page.click('label[for="lx-reg-brand-tab-product"]');
    await beat(900);
    await beat(400);
    await page.click('label[for="lx-reg-brand-tab-franchise"]');
    await beat(900);
    await beat(400);
    await page.click('label[for="lx-reg-brand-tab-mp"]');
    await beat(800);
  }
  await scrollTo('pricing-brief', 1300);
  await beat(500);
  await scrollTo('cases', 1300);
  await beat(500);
  const card = await page.$('#cases .lireate-vk-cases-grid .lireate-vk-case-card');
  if (card) {
    const box = await card.boundingBox();
    if (box) await page.mouse.move(box.x + box.width / 2, box.y + box.height / 2);
    await beat(1100);
    await beat(500);
  }
  await scrollTo('brand-benefits', 1000);
  await beat(800);

  await browser.close();
  const outFile = path.join(outDir, `motion-demo-${tag}.mp4`);
  await encodeMp4(frameDir, outFile);
  fs.rmSync(frameDir, { recursive: true, force: true });
  console.log('Wrote', outFile, '~' + (frameIndex / fps).toFixed(1) + 's');
}

for (const v of variants) {
  await recordViewport(1440, 900, '1440', v);
  await recordViewport(390, 844, '390', v);
}