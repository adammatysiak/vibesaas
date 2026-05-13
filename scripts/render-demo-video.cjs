const fs = require('fs');
const path = require('path');

if (!process.env.PLAYWRIGHT_BROWSERS_PATH) {
  process.env.PLAYWRIGHT_BROWSERS_PATH = path.resolve(__dirname, '..', '.playwright');
}

const { chromium } = require('@playwright/test');

async function launchBrowser() {
  const preferredChannels = ['msedge', 'chrome'];

  for (const channel of preferredChannels) {
    try {
      return await chromium.launch({ channel, headless: true });
    } catch (_) {
      // Try next available browser channel.
    }
  }

  return chromium.launch({ headless: true });
}

async function main() {
  const root = path.resolve(__dirname, '..');
  const videoDir = path.join(root, 'docs', 'video');
  const slideDeckPath = path.join(videoDir, 'walkthrough-slides.html');
  const targetPath = path.join(videoDir, 'vibesaas-2min-walkthrough.webm');

  fs.mkdirSync(videoDir, { recursive: true });

  if (!fs.existsSync(slideDeckPath)) {
    throw new Error(`Missing slideshow file: ${slideDeckPath}`);
  }

  if (fs.existsSync(targetPath)) {
    fs.unlinkSync(targetPath);
  }

  const browser = await launchBrowser();
  const context = await browser.newContext({
    viewport: { width: 1280, height: 720 },
    recordVideo: { dir: videoDir, size: { width: 1280, height: 720 } },
  });

  const page = await context.newPage();
  const url = `file:///${slideDeckPath.replace(/\\/g, '/')}`;

  await page.goto(url);
  await page.waitForTimeout(121000);
  await context.close();
  await browser.close();

  const newestVideo = fs
    .readdirSync(videoDir)
    .filter((file) => file.endsWith('.webm'))
    .map((file) => ({
      file,
      path: path.join(videoDir, file),
      mtimeMs: fs.statSync(path.join(videoDir, file)).mtimeMs,
    }))
    .sort((a, b) => b.mtimeMs - a.mtimeMs)[0];

  if (!newestVideo) {
    throw new Error('Playwright did not emit any .webm file.');
  }

  fs.renameSync(newestVideo.path, targetPath);
  // eslint-disable-next-line no-console
  console.log(`Rendered walkthrough video: ${targetPath}`);
}

main().catch((error) => {
  // eslint-disable-next-line no-console
  console.error(error);
  process.exit(1);
});
