# Demo video assets

The canonical walkthrough artifact is:

- `vibesaas-2min-walkthrough.gif`

## Regenerate

```bash
npm run demo:video
```

Playwright mode (`npm run demo:video`) records a WebM from `walkthrough-slides.html` when Playwright ffmpeg is installed.

Bundled-python fallback:

```bash
python scripts/render-demo-video.py
```

The fallback generates the same 2-minute walkthrough as an animated GIF.
