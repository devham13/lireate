#!/usr/bin/env node
/** Короткий скринкаст reg-blocks → mp4 (~12–16 c) */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import { spawn } from 'node:child_process';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const outDir = '/opt/cursor/artifacts/reg-blocks-v4';
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const fps = 2;

fs.mkdirSync(outDir, { recursive: true });

function encodeMp4(frameDir, outFile) {
  return new Promise((resolve, reject) => {
    const args = [
      '-y',
      '-framerate',
      String(fps),
      '-i',
      path.join(frameDir, 'f%04d.jpg'),
      '-c:v',
      'libx264',
      '-pix_fmt',
      'yuv420p',
      '-movflags',
      '+faststart',
      outFile,
    ];
    const proc = spawn('ffmpeg', args, { stdio: 'inherit' });
    proc.on('exit', (code) => (code === 0 ? resolve() : reject(new Error('ffmpeg ' + code))));
  });
}

async function recordViewport(width, height, tag) {
  const browser = await puppeteer.launch({
    executablePath: chrome,
    headless: true,
    args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
  });
  const page = await browser.newPage();
  await page.setViewport({ width, height, deviceScaleFactor: 1 });
  const frameDir = path.join(outDir, `_frames_${tag}`);
  fs.rmSync(frameDir, { recursive: true, force: true });
  fs.mkdirSync(frameDir, { recursive: true });

  let frameIndex = 0;
  const snap = async () => {
    const file = path.join(frameDir, `f${String(frameIndex).padStart(4, '0')}.jpg`);
    frameIndex += 1;
    await page.screenshot({ path: file, type: 'jpeg', quality: 82 });
  };
  const pause = (ms) => new Promise((r) => setTimeout(r, ms));
  const beat = async (ms) => {
    await pause(ms);
    await snap();
  };

  await page.goto(baseUrl, { waitUntil: 'networkidle0', timeout: 120000 });
  await beat(700);

  const scrollTo = async (id, waitMs) => {
    await page.evaluate((blockId) => {
      const el = document.getElementById(blockId);
      if (!el) return;
      const nav = document.querySelector('.lx-nav-shell');
      const navH = nav ? nav.getBoundingClientRect().height : 88;
      const top = window.scrollY + el.getBoundingClientRect().top - navH - 16;
      window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
    }, id);
    await beat(waitMs);
    await beat(600);
  };

  await scrollTo('brand-benefits', 1400);
  await page.click('label[for="lx-reg-brand-tab-product"]');
  await beat(900);
  await beat(500);
  await page.click('label[for="lx-reg-brand-tab-franchise"]');
  await beat(900);
  await beat(500);
  await page.click('label[for="lx-reg-brand-tab-mp"]');
  await beat(800);
  await scrollTo('check-prep', 1000);
  await scrollTo('pricing-brief', 1200);
  await scrollTo('cases', 1100);
  const card = await page.$('#cases .lireate-vk-cases-grid .lireate-vk-case-card');
  if (card) {
    const box = await card.boundingBox();
    if (box) {
      await page.mouse.move(box.x + box.width / 2, box.y + box.height / 2);
    }
    await beat(900);
    await beat(500);
  }
  await scrollTo('expertise-notes', 900);
  await beat(1200);
  await beat(800);

  await browser.close();

  const outFile = path.join(outDir, `motion-demo-${tag}.mp4`);
  await encodeMp4(frameDir, outFile);
  fs.rmSync(frameDir, { recursive: true, force: true });
  console.log('Wrote', outFile, 'frames:', frameIndex, `~${(frameIndex / fps).toFixed(1)}s`);
}

await recordViewport(1440, 900, '1440');
await recordViewport(390, 844, '390');