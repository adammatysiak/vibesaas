from __future__ import annotations

from pathlib import Path

from PIL import Image, ImageDraw, ImageFont


ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / "docs" / "video" / "vibesaas-2min-walkthrough.gif"
WIDTH = 1280
HEIGHT = 720
SECONDS = 120

SLIDES = [
    (0, 20, "Intro and stack", "Marketing page and stack overview."),
    (20, 45, "Admin panel tour", "Module navigation and tenant-safe operations."),
    (45, 70, "Directory and billing", "Tenant directory plus usage meter views."),
    (70, 95, "AiHub and approvals", "Registry browser and mutation approvals."),
    (95, 110, "Automations in action", "Workflow runs and token budget dashboard."),
    (110, 120, "Portal and close", "Customer portal and deployment options."),
]


def load_font(name: str, size: int) -> ImageFont.ImageFont:
    candidates = [
        f"C:/Windows/Fonts/{name}.ttf",
        f"C:/Windows/Fonts/{name}.TTF",
    ]
    for candidate in candidates:
        path = Path(candidate)
        if path.exists():
            return ImageFont.truetype(str(path), size=size)
    return ImageFont.load_default()


def pick_slide(second: int) -> tuple[int, int, str, str]:
    for start, end, title, body in SLIDES:
        if start <= second < end:
            return start, end, title, body
    return SLIDES[-1]


def frame(second: int, title_font: ImageFont.ImageFont, body_font: ImageFont.ImageFont, meta_font: ImageFont.ImageFont) -> Image.Image:
    image = Image.new("RGB", (WIDTH, HEIGHT), (10, 24, 40))
    draw = ImageDraw.Draw(image)

    draw.rectangle((0, 0, WIDTH, HEIGHT), fill=(10, 24, 40))
    draw.rounded_rectangle((40, 40, WIDTH - 40, HEIGHT - 40), radius=26, fill=(13, 34, 56), outline=(34, 211, 238), width=2)

    start, end, title, body = pick_slide(second)
    draw.text((86, 86), "VIBESAAS WALKTHROUGH", fill=(34, 211, 238), font=meta_font)
    draw.text((86, 150), title, fill=(231, 240, 255), font=title_font)
    draw.text((86, 250), body, fill=(166, 187, 214), font=body_font)

    bar_x, bar_y = 86, HEIGHT - 150
    bar_w, bar_h = WIDTH - 172, 20
    draw.rounded_rectangle((bar_x, bar_y, bar_x + bar_w, bar_y + bar_h), radius=10, fill=(15, 43, 72), outline=(28, 66, 102), width=1)
    progress = max(0.0, min(1.0, second / SECONDS))
    fill_w = int(bar_w * progress)
    draw.rounded_rectangle((bar_x, bar_y, bar_x + fill_w, bar_y + bar_h), radius=10, fill=(14, 165, 233))

    elapsed = f"{second // 60:02d}:{second % 60:02d}"
    draw.text((86, HEIGHT - 112), f"Segment {start}s-{end}s", fill=(198, 212, 231), font=meta_font)
    draw.text((WIDTH - 230, HEIGHT - 112), f"{elapsed} / 02:00", fill=(198, 212, 231), font=meta_font)

    return image


def main() -> None:
    OUT.parent.mkdir(parents=True, exist_ok=True)

    title_font = load_font("arialbd", 64)
    body_font = load_font("arial", 34)
    meta_font = load_font("arial", 24)

    frames = [frame(second, title_font, body_font, meta_font) for second in range(SECONDS)]
    frames[0].save(
        OUT,
        save_all=True,
        append_images=frames[1:],
        duration=1000,
        loop=0,
        optimize=True,
    )

    print(f"Generated {OUT}")


if __name__ == "__main__":
    main()
