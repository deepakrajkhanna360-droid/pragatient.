#!/usr/bin/env python3
"""Generate offline raster fallbacks for every mirrored reference media file.

Real photos come from pragatienterprisesnet.com at Pages build time (see
.github/workflows/demo-site.yml "Mirror reference media"). These fallbacks
keep local/dev builds presentable when that host is unreachable. Paths match
the canonical layout exactly:
  storefront/uploads-media/2026/<file>          -> app uploads/media/2026/
  storefront/uploads-media/categories/<slug>.png -> app uploads/media/categories/
  storefront/uploads-media/banners/<file>        -> app uploads/media/banners/
  storefront/uploads-media/seller/<file>         -> app uploads/seller/
  storefront/uploads-media/pragati-img/<file>    -> app assets/front_end/modern/img/pragati/
"""
import os
from PIL import Image, ImageDraw, ImageFont

REPO = os.path.join(os.path.dirname(__file__), "..", "storefront", "uploads-media")
APP_MEDIA = "/tmp/app/uploads/media"
APP_ASSETS = "/tmp/app/assets/front_end/modern/img/pragati"

def font(size):
    try:
        return ImageFont.load_default(size=size)
    except TypeError:
        return ImageFont.load_default()

def solid(path, size, bg, fg, line1, line2="", radius=0):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    img = Image.new("RGB", size, bg)
    d = ImageDraw.Draw(img)
    if radius:
        d.rounded_rectangle([8, 8, size[0] - 8, size[1] - 8], radius=radius, outline=fg, width=3)
    f1, f2 = font(min(size) // 12), font(min(size) // 20)
    w1 = d.textlength(line1, font=f1)
    d.text(((size[0] - w1) / 2, size[1] * 0.42), line1, fill=fg, font=f1)
    if line2:
        w2 = d.textlength(line2, font=f2)
        d.text(((size[0] - w2) / 2, size[1] * 0.42 + min(size) // 9), line2, fill=fg, font=f2)
    d.text((10, size[1] - 26), "Pragati Fashion Hub", fill=fg, font=font(16))
    img.save(path, quality=88)

def write(rel, data, binary=False):
    for base in (REPO, APP_MEDIA):
        p = os.path.join(base, rel)
        os.makedirs(os.path.dirname(p), exist_ok=True)
        if binary:
            open(p, "wb").write(data)
        else:
            open(p, "w").write(data)

PRODUCTS = [
    ("01-bridal-chuda.jpg", "Bridal Chuda Set"),
    ("02-ad-bangles-latkan.jpg", "AD Stone Bangles"),
    ("03-gold-necklace-set.jpg", "Gold Necklace Set"),
    ("04-party-clutch.jpg", "Party Clutch Bag"),
    ("05-matte-lipgloss-set.jpg", "Matte Lipgloss Set"),
    ("06-matte-lipcolor.jpg", "Matte Lipcolor 3ml"),
    ("07-whisper-choice-xl.jpg", "Whisper Ultra XL"),
]
CATS = ["women-ethnic", "women-western", "lingerie-and-nightwear", "men", "kids-and-toys",
        "home-and-kitchen", "beauty-and-health", "jewellery-and-accessories", "bags-and-footwear",
        "electronics", "sports-and-fitness", "car-and-motorbike", "stationery-and-office",
        "pet-supplies", "grocery"]
BANNERS = [
    ("hero-01-women-ethnic.jpg", "Women Ethnic", "New season styles"),
    ("hero-02-men.jpg", "Men", "Everyday essentials"),
    ("hero-03-home.jpg", "Home & Kitchen", "Upgrades for your home"),
    ("hero-04-beauty-jewellery.jpg", "Beauty & Jewellery", "Festive picks"),
    ("hero-05-sell.jpg", "Sell with us", "Open your store today"),
]
PALETTE = ["#fce4ec", "#e3f2fd", "#e8f5e9", "#fff8e1", "#f3e5f5", "#e0f7fa", "#fff3e0"]

def main():
    for i, (fname, label) in enumerate(PRODUCTS):
        solid(os.path.join(REPO, "2026", fname), (800, 800), PALETTE[i % len(PALETTE)],
              "#5d4037", label, "product photo", radius=24)
        write(os.path.join("2026", fname), open(os.path.join(REPO, "2026", fname), "rb").read(), True)
    # vivo main + second image
    solid(os.path.join(REPO, "2026", "vivo-t4x-5g1.png"), (800, 800), "#eceff1",
          "#263238", "Vivo Smartphone", "product photo", radius=24)
    write(os.path.join("2026", "vivo-t4x-5g1.png"), open(os.path.join(REPO, "2026", "vivo-t4x-5g1.png"), "rb").read(), True)
    solid(os.path.join(REPO, "2026", "11.jpg"), (800, 800), "#f5f5f5", "#455a64",
          "Vivo Smartphone", "in the box", radius=24)
    write(os.path.join("2026", "11.jpg"), open(os.path.join(REPO, "2026", "11.jpg"), "rb").read(), True)

    for i, slug in enumerate(CATS):
        solid(os.path.join(REPO, "categories", slug + ".png"), (300, 300),
              PALETTE[i % len(PALETTE)], "#37474f", slug.replace("-", " ").title(), "", radius=150)
        write(os.path.join("categories", slug + ".png"),
              open(os.path.join(REPO, "categories", slug + ".png"), "rb").read(), True)

    for i, (fname, t, sub) in enumerate(BANNERS):
        solid(os.path.join(REPO, "banners", fname), (1300, 420),
              PALETTE[i % len(PALETTE)], "#4e342e", t, sub)
        write(os.path.join("banners", fname),
              open(os.path.join(REPO, "banners", fname), "rb").read(), True)

    solid(os.path.join(REPO, "seller", "logo_-_pragati_-_512.png"), (512, 512),
          "#ede7f6", "#4527a0", "Pragati", "enterprises", radius=256)
    write(os.path.join("seller", "logo_-_pragati_-_512.png"),
          open(os.path.join(REPO, "seller", "logo_-_pragati_-_512.png"), "rb").read(), True)
    solid(os.path.join(REPO, "seller", "images.png"), (256, 256),
          "#fce4ec", "#880e4f", "Radhika", "Beauty Parlour", radius=128)
    write(os.path.join("seller", "images.png"),
          open(os.path.join(REPO, "seller", "images.png"), "rb").read(), True)

    # header logo + store badges (svg badge is plain text)
    solid(os.path.join(REPO, "pragati-img", "logo-lg.png"), (340, 90),
          "#ffffff", "#6a1b9a", "Pragati Fashion Hub", "", radius=18)
    os.makedirs(os.path.join(APP_ASSETS, "pragati"), exist_ok=True)
    for f in os.listdir(os.path.join(REPO, "pragati-img")):
        open(os.path.join(APP_ASSETS, "pragati", f), "wb").write(
            open(os.path.join(REPO, "pragati-img", f), "rb").read())
    badge = """<svg xmlns="http://www.w3.org/2000/svg" width="220" height="66">
<rect width="220" height="66" rx="10" fill="#000"/>
<text x="110" y="28" text-anchor="middle" font-family="Arial" font-size="14" fill="#fff">Download on the</text>
<text x="110" y="50" text-anchor="middle" font-family="Arial" font-size="18" font-weight="bold" fill="#fff">App Store</text></svg>"""
    write(os.path.join("pragati-img", "app-store-badge.svg"), badge)
    open(os.path.join(APP_ASSETS, "pragati", "app-store-badge.svg"), "w").write(badge)
    print("placeholders written")

if __name__ == "__main__":
    main()
