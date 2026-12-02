#!/usr/bin/env node
/** v10: motion C 1440 only */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import { spawn } from 'node:child_process';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const rootOut = '/opt/cursor/artifacts/reg-blocks-v10';
const variant = 'c';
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

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});
const page = await browser.newPage();
await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 1 });
const outDir = path.join(rootOut, variant);
const frameDir = path.join(outDir, '_frames_1440');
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

const url = baseUrl + (baseUrl.includes('?') ? '&' : '?') + 'regv=' + variant;
await page.goto(url, { waitUntil: 'networkidle0', timeout: 120000 });
await beat(700);
await page.evaluate(() => {
  const el = document.getElementById('brand-benefits');
  const nav = document.querySelector('.lx-nav-shell');
  const navH = nav ? nav.getBoundingClientRect().height : 88;
  el?.scrollIntoView({ block: 'start', behavior: 'smooth' });
  window.scrollBy(0, -navH - 8);
});
await beat(1100);
await page.click('label[for="lx-reg-brand-tab-product"]');
await beat(900);
await page.click('label[for="lx-reg-brand-tab-franchise"]');
await beat(900);
await page.click('label[for="lx-reg-brand-tab-mp"]');
await beat(800);

await browser.close();
const outFile = path.join(outDir, 'motion-demo-1440.mp4');
await encodeMp4(frameDir, outFile);
fs.rmSync(frameDir, { recursive: true, force: true });
console.log('Wrote', outFile, '~' + (frameIndex / fps).toFixed(1) + 's');