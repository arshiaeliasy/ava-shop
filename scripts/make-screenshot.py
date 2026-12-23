"""
ساخت تصویر screenshot قالب وردپرس (۱۲۰۰×۹۰۰).

این اسکریپت یک نمای ماکاپ ساده از صفحه اصلی فروشگاه می‌سازد؛
همان تصویری که در «نمایش ← پوسته‌ها» کنار نام قالب دیده می‌شود.

اجرا:
    python scripts/make-screenshot.py

نکته: چون کتابخانه Pillow در این محیط از Raqm (شکل‌دهی متن فارسی) پشتیبانی
نمی‌کند، متن تصویر لاتین است. اگر Pillow با پشتیبانی Raqm نصب باشد،
می‌توانید متن‌های فارسی را جایگزین کنید.
"""

from __future__ import annotations

from pathlib import Path

from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parent.parent
THEME_DIR = ROOT / "wp-content" / "themes" / "ava-shop"
FONT_DIR = ROOT / ".tmp" / "fonts"
OUTPUT = THEME_DIR / "screenshot.png"

WIDTH, HEIGHT = 1200, 900

ACCENT = (37, 99, 235)
INK = (20, 22, 26)
MUTED = (92, 100, 112)
SURFACE = (246, 247, 249)
BORDER = (230, 232, 236)
WHITE = (255, 255, 255)
SALE = (217, 45, 32)


def font(name: str, size: int) -> ImageFont.FreeTypeFont:
    path = FONT_DIR / name
    if not path.exists():
        raise FileNotFoundError(
            f"فونت پیدا نشد: {path}\n"
            "فایل‌های Vazirmatn را در .tmp/fonts قرار دهید."
        )
    return ImageFont.truetype(str(path), size)


def rounded(draw: ImageDraw.ImageDraw, box, radius: int, fill, outline=None, width: int = 1) -> None:
    draw.rounded_rectangle(box, radius=radius, fill=fill, outline=outline, width=width)


def main() -> None:
    image = Image.new("RGB", (WIDTH, HEIGHT), WHITE)
    draw = ImageDraw.Draw(image)

    bold_xl = font("Vazirmatn-Bold.ttf", 62)
    bold_l = font("Vazirmatn-Bold.ttf", 30)
    bold_m = font("Vazirmatn-Bold.ttf", 22)
    medium = font("Vazirmatn-Medium.ttf", 18)
    regular = font("Vazirmatn-Regular.ttf", 16)
    small = font("Vazirmatn-Regular.ttf", 14)

    # ---------------------------------------------------------------- هدر
    draw.rectangle((0, 0, WIDTH, 76), fill=WHITE)
    draw.line((0, 76, WIDTH, 76), fill=BORDER, width=1)

    rounded(draw, (48, 18, 90, 60), 12, ACCENT)
    draw.text((61, 26), "A", font=bold_m, fill=WHITE)
    draw.text((104, 20), "AVA SHOP", font=bold_m, fill=INK)
    draw.text((104, 46), "minimal clothing & accessories", font=small, fill=MUTED)

    nav = ["Shop", "Women", "Men", "Accessories", "Journal"]
    x = 400
    for item in nav:
        draw.text((x, 30), item, font=medium, fill=INK)
        x += draw.textlength(item, font=medium) + 34

    # آیکون‌های سمت راست
    draw.ellipse((1040, 26, 1074, 60), outline=BORDER, width=2)
    draw.line((1050, 43, 1064, 43), fill=INK, width=2)
    draw.line((1057, 36, 1057, 50), fill=INK, width=2)
    rounded(draw, (1090, 24, 1152, 62), 10, ACCENT)
    draw.text((1103, 33), "Cart 2", font=small, fill=WHITE)

    # ---------------------------------------------------------------- هیرو
    draw.rectangle((0, 77, WIDTH, 470), fill=SURFACE)

    rounded(draw, (48, 122, 236, 156), 17, (238, 243, 255))
    draw.text((66, 130), "Fast delivery in Iran", font=small, fill=ACCENT)

    draw.text((48, 180), "Buy simple, wear easy", font=bold_xl, fill=INK)
    draw.text((48, 260), "A curated selection of quality clothing", font=regular, fill=MUTED)
    draw.text((48, 288), "and accessories - secure checkout, easy returns.", font=regular, fill=MUTED)

    rounded(draw, (48, 336, 240, 388), 10, ACCENT)
    draw.text((84, 350), "Browse products", font=medium, fill=WHITE)
    rounded(draw, (256, 336, 420, 388), 10, WHITE, outline=BORDER, width=2)
    draw.text((292, 350), "Contact us", font=medium, fill=INK)

    for index, label in enumerate(["Secure payment", "24h shipping", "7-day returns"]):
        draw.text((48 + index * 200, 412), f"- {label}", font=small, fill=MUTED)

    # کارت تصویر هیرو
    rounded(draw, (620, 122, 1152, 440), 22, WHITE, outline=BORDER, width=2)
    draw.rectangle((640, 142, 1132, 372), fill=(238, 240, 244))
    draw.text((762, 240), "hero image", font=medium, fill=(150, 156, 166))
    for index, (label, value) in enumerate(
        [("4.9/5 rating", "1,200+ reviews"), ("Free shipping", "orders over 2M"), ("Support", "9am - 9pm")]
    ):
        left = 648 + index * 162
        draw.text((left, 394), label, font=small, fill=INK)
        draw.text((left, 414), value, font=small, fill=MUTED)

    # ------------------------------------------------------- شبکه محصولات
    draw.text((48, 500), "Featured products", font=bold_l, fill=INK)
    draw.text((1000, 508), "View all", font=medium, fill=ACCENT)

    products = [
        ("Classic shirt", "1,250,000", "990,000", True),
        ("Cotton t-shirt", "480,000", None, False),
        ("Slim jeans", "1,890,000", None, False),
        ("Leather bag", "2,900,000", "2,690,000", True),
    ]

    card_w, card_h = 258, 320
    for index, (name, price, sale, is_sale) in enumerate(products):
        left = 48 + index * (card_w + 26)
        top = 556
        rounded(draw, (left, top, left + card_w, top + card_h), 14, WHITE, outline=BORDER, width=2)
        rounded(draw, (left + 1, top + 1, left + card_w - 1, top + 178), 14, (240, 242, 246))

        shade = 214 + index * 8
        draw.rectangle((left + 70, top + 46, left + card_w - 70, top + 132), fill=(shade, shade + 2, shade + 6))

        if is_sale:
            rounded(draw, (left + 12, top + 12, left + 62, top + 38), 13, SALE)
            draw.text((left + 20, top + 17), "-21%", font=small, fill=WHITE)

        draw.text((left + 16, top + 194), name, font=medium, fill=INK)

        if sale:
            draw.text((left + 16, top + 226), f"{sale} IRT", font=bold_m, fill=INK)
            draw.text((left + 16, top + 254), price, font=small, fill=(150, 156, 166))
            draw.line((left + 16, top + 262, left + 16 + draw.textlength(price, font=small), top + 262), fill=(150, 156, 166), width=1)
        else:
            draw.text((left + 16, top + 226), f"{price} IRT", font=bold_m, fill=INK)

        rounded(draw, (left + 16, top + 282, left + card_w - 16, top + 310), 8, ACCENT)
        draw.text((left + 78, top + 288), "Add to cart", font=small, fill=WHITE)

    # ---------------------------------------------------------------- فوتر
    draw.rectangle((0, 856, WIDTH, 900), fill=INK)
    draw.text((48, 868), "AVA SHOP - minimal commerce theme for WordPress + WooCommerce", font=small, fill=(200, 205, 214))
    draw.text((1010, 868), "v1.0.0", font=small, fill=(200, 205, 214))

    THEME_DIR.mkdir(parents=True, exist_ok=True)
    image.save(OUTPUT, "PNG", optimize=True)
    # خروجی کنسول عمداً لاتین است تا در ترمینال‌های cp1252 خطا ندهد.
    print(f"[ok] screenshot written: {OUTPUT} ({image.width}x{image.height})")


if __name__ == "__main__":
    main()
