#!/usr/bin/env python3
"""Seed Pragati Fashion Hub demo catalog: category/product/slider SVG media + DB rows.

Usage: python3 seed_demo.py --app-dir /tmp/app --dolt /tmp/rt/tools-dolt --db-dir /tmp/doltdata/eshop_vendor
Idempotent: deletes and re-creates rows with our known ids/slugs/codes each run.
"""
import argparse, os, subprocess, tempfile

CATEGORIES = [
    ("women-ethnic", "Women Ethnic", "Kurtis · Sarees"),
    ("women-western", "Women Western", "Tops · Dresses"),
    ("lingerie-nightwear", "Lingerie & Nightwear", "Comfort Wear"),
    ("men", "Men", "Shirts · T-Shirts"),
    ("kids-toys", "Kids & Toys", "Play · Learn"),
    ("home-kitchen", "Home & Kitchen", "Cook · Decor"),
    ("beauty-health", "Beauty & Health", "Glow · Care"),
    ("jewellery-accessories", "Jewellery & Accessories", "Gold · AD"),
    ("bags-footwear", "Bags & Footwear", "Clutches · Shoes"),
    ("electronics", "Electronics", "Phones · Audio"),
    ("sports-fitness", "Sports & Fitness", "Gym · Yoga"),
    ("car-motorbike", "Car & Motorbike", "Accessories"),
    ("stationery-office", "Stationery & Office", "Study · Work"),
    ("pet-supplies", "Pet Supplies", "Dog · Cat"),
    ("grocery", "Grocery", "Daily Needs"),
]

PRODUCTS = [
    ("Cotton Anarkali Kurti Set - Printed", "women-ethnic", 999, 649, ["kurti", "ethnic", "cotton"]),
    ("Women Rayon Palazzo - Free Size", "women-western", 349, 249, ["palazzo", "western"]),
    ("Cotton Night Suit Set - Floral", "lingerie-nightwear", 599, 449, ["nightsuit", "sleepwear"]),
    ("Men's Casual Cotton Shirt - Full Sleeve", "men", 899, 699, ["shirt", "men", "cotton"]),
    ("Kids Teddy Bear Soft Toy - 3 Feet", "kids-toys", 899, 599, ["teddy", "toy", "kids"]),
    ("Stainless Steel Cookware Set - 5 Pcs", "home-kitchen", 1999, 1499, ["cookware", "kitchen", "steel"]),
    ("Whisper Choice Ultra XL Sanitary Pads - 6 Pads", "beauty-health", 60, 50, ["whisper", "pads", "health"]),
    ("Color Built Matte Lipcolor 3ml - Long Wear", "beauty-health", 120, 100, ["lipstick", "matte", "beauty"]),
    ("Mega Matte Lipgloss Set - 10 Shades Gift Box", "beauty-health", 200, 150, ["lipgloss", "set", "makeup"]),
    ("Gold Plated Necklace Set with Earrings", "jewellery-accessories", 1100, 800, ["necklace", "gold", "bridal"]),
    ("AD Stone Bangles with Latkan - Gold Tone Pair", "jewellery-accessories", 350, 300, ["bangles", "ad", "stone"]),
    ("Party Clutch Bag - Gold Shimmer Box Clutch", "bags-footwear", 550, 450, ["clutch", "party", "gold"]),
    ("Vivo Smartphone - 8GB 128GB 5G", "electronics", 23499, 20999, ["vivo", "smartphone", "5g"]),
    ("Anti-Skid Yoga Mat 6mm - Purple", "sports-fitness", 699, 449, ["yoga", "mat", "fitness"]),
    ("Office Notebook Bundle - 5 Ruled 200 Pages", "stationery-office", 299, 199, ["notebook", "office", "stationery"]),
    ("Monthly Grocery Starter Pack - 12 Items", "grocery", 649, 499, ["grocery", "starter", "pack"]),
]

SLIDERS = [
    ("MEGA FASHION SALE", "Up to 40% OFF on Ethnic & Western", "women-ethnic", "#e91e63", "#ad1457"),
    ("GADGET FEST", "Smartphones & Electronics - Best Prices", "electronics", "#1e88e5", "#0d47a1"),
    ("HOME & KITCHEN DAYS", "Cookware, Decor & More - Up to 25% OFF", "home-kitchen", "#43a047", "#1b5e20"),
    ("BEAUTY & JEWELLERY BONANZA", "Flat Discounts + Cashback Offers", "beauty-health", "#8e24aa", "#4a148c"),
]

PROMOS = [
    ("FIRST10", "10% off on your first order (max Rs.100)", 10.0, "percentage", 100.0, 499.0),
    ("WELCOME50", "Flat Rs.50 off on orders above Rs.499", 50.0, "flat", 0.0, 499.0),
]

PALETTE = ["#e91e63", "#f4511e", "#fb8c00", "#fdd835", "#7cb342", "#43a047", "#00acc1", "#1e88e5", "#3949ab", "#8e24aa", "#d81b60", "#5e35b1", "#00897b", "#c0ca33", "#6d4c41"]


def esc(t):
    return t.replace("&", "&amp;").replace("<", "&lt;").replace(">", "&gt;")


def svg_cat(name, sub, color):
    return f"""<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600">
<defs><radialGradient id="g" cx="50%" cy="35%" r="80%">
<stop offset="0%" stop-color="#ffffff"/><stop offset="100%" stop-color="{color}"/></radialGradient></defs>
<rect width="600" height="600" rx="300" fill="url(#g)"/>
<circle cx="300" cy="250" r="130" fill="rgba(255,255,255,0.25)"/>
<circle cx="300" cy="250" r="85" fill="rgba(255,255,255,0.35)"/>
<text x="300" y="440" text-anchor="middle" font-family="Arial, sans-serif" font-size="44" font-weight="bold" fill="#212121">{esc(name)}</text>
<text x="300" y="490" text-anchor="middle" font-family="Arial, sans-serif" font-size="24" fill="#424242">{esc(sub)}</text>
</svg>"""


def svg_product(name, price, special, color):
    pct = round((1 - special / price) * 100) if price else 0
    return f"""<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800" viewBox="0 0 800 800">
<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
<stop offset="0%" stop-color="#ffffff"/><stop offset="100%" stop-color="{color}33"/></linearGradient></defs>
<rect width="800" height="800" fill="url(#g)"/>
<circle cx="400" cy="330" r="170" fill="{color}22"/>
<rect x="290" y="215" width="220" height="230" rx="24" fill="#ffffff" stroke="{color}" stroke-width="6"/>
<rect x="315" y="255" width="170" height="150" rx="10" fill="{color}55"/>
<text x="400" y="345" text-anchor="middle" font-family="Arial, sans-serif" font-size="26" font-weight="bold" fill="#37474F">PFH</text>
<text x="400" y="560" text-anchor="middle" font-family="Arial, sans-serif" font-size="34" font-weight="600" fill="#212121">{esc(name[:34])}</text>
<text x="400" y="615" text-anchor="middle" font-family="Arial, sans-serif" font-size="40" font-weight="bold" fill="{color}">&#8377;{special}</text>
<text x="400" y="665" text-anchor="middle" font-family="Arial, sans-serif" font-size="24" fill="#757575">M.R.P. &#8377;{price} &#160; {pct}% OFF</text>
</svg>"""


def svg_slider(title, sub, color1, color2):
    return f"""<svg xmlns="http://www.w3.org/2000/svg" width="1300" height="420" viewBox="0 0 1300 420">
<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="0">
<stop offset="0%" stop-color="{color1}"/><stop offset="100%" stop-color="{color2}"/></linearGradient></defs>
<rect width="1300" height="420" fill="url(#g)"/>
<circle cx="1150" cy="80" r="150" fill="rgba(255,255,255,0.12)"/>
<circle cx="120" cy="370" r="110" fill="rgba(255,255,255,0.10)"/>
<text x="90" y="185" font-family="Arial, sans-serif" font-size="62" font-weight="bold" fill="#ffffff">{esc(title)}</text>
<text x="92" y="245" font-family="Arial, sans-serif" font-size="30" fill="rgba(255,255,255,0.92)">{esc(sub)}</text>
<text x="92" y="320" font-family="Arial, sans-serif" font-size="24" fill="rgba(255,255,255,0.85)">Pragati Fashion Hub &#8226; Easy Returns &#8226; Cash on Delivery &#8226; Best Prices</text>
</svg>"""


def sq(s):
    return s.replace("\\", "\\\\").replace("'", "''")


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--app-dir", default="/tmp/app")
    ap.add_argument("--dolt", default="/tmp/rt/tools-dolt")
    ap.add_argument("--db-dir", default="/tmp/doltdata/eshop_vendor")
    ap.add_argument("--php", default="/tmp/php")
    args = ap.parse_args()

    media = os.path.join(args.app_dir, "uploads", "media", "2026-demo")
    os.makedirs(media, exist_ok=True)

    PWHASH = subprocess.run(
        [args.php, "-r", "echo password_hash('Pragati@123', PASSWORD_DEFAULT);"],
        capture_output=True, text=True).stdout.strip() or "$2y$10$abcdefghijklmnopqrstuv"

    stmts = []
    stmts.append("ALTER TABLE products MODIFY extra_description varchar(2048) NULL")
    stmts.append("ALTER TABLE categories MODIFY status tinyint NULL")

    # cleanup previous run
    stmts += [
        "DELETE FROM product_variants WHERE product_id >= 100",
        "DELETE FROM products WHERE id >= 100",
        "DELETE FROM categories WHERE id >= 10 OR slug IN (" + ",".join(f"'{s}'" for s, _, _ in CATEGORIES) + ")",
        "DELETE FROM sliders WHERE image LIKE '%2026-demo%'",
        "DELETE FROM promo_codes WHERE promo_code IN ('FIRST10','WELCOME50')",
        "DELETE FROM users_groups WHERE user_id IN (SELECT id FROM (SELECT id FROM users WHERE email IN ('demo@pragati.in','delivery@pragati.in')) x)",
        "DELETE FROM users WHERE email IN ('demo@pragati.in','delivery@pragati.in')",
    ]

    slug_to_id = {}
    for i, (slug, name, sub) in enumerate(CATEGORIES):
        cid = 10 + i
        slug_to_id[slug] = cid
        p = f"cat-{slug}.svg"
        open(os.path.join(media, p), "w").write(svg_cat(name, sub, PALETTE[i % len(PALETTE)]))
        stmts.append(
            f"INSERT INTO categories (id, parent_id, name, slug, image, row_order, banner, status) "
            f"VALUES ({cid},0,'{sq(name)}','{slug}','uploads/media/2026-demo/{p}',{i},'uploads/media/2026-demo/{p}',1)"
        )

    for i, (name, cslug, price, special, tags) in enumerate(PRODUCTS):
        pid = 100 + i
        color = PALETTE[(i * 3) % len(PALETTE)]
        p = f"prod-{pid}.svg"
        open(os.path.join(media, p), "w").write(svg_product(name, price, special, color))
        slug = "pfh-" + "".join(ch if ch.isalnum() else "-" for ch in name.lower()).strip("-")
        slug = "-".join(filter(None, slug.split("-")))
        tag_json = "[" + ",".join(f'"{t}"' for t in tags) + "]"
        desc = f"<p>{sq(name)}</p><p>Quality product from Pragati Fashion Hub. Easy returns, COD available, best prices guaranteed.</p>"
        stmts.append(
            f"INSERT INTO products (id, type, category_id, seller_id, name, slug, short_description, description, image, tags, "
            f"cod_allowed, is_prices_inclusive_tax, total_allowed_quantity, minimum_order_quantity, status) "
            f"VALUES ({pid},'simple_product',{slug_to_id[cslug]},2,'{sq(name)}','{slug}','{sq(name[:120])}','{desc}',"
            f"'uploads/media/2026-demo/{p}','{tag_json}',1,1,10,1,1)"
        )
        stmts.append(
            f"INSERT INTO product_variants (product_id, price, special_price, stock, sku, status) "
            f"VALUES ({pid},{price},{special},100,'PFH-{pid}',1)"
        )

    for i, (title, sub, cslug, c1, c2) in enumerate(SLIDERS):
        p = f"slider-{i+1}.svg"
        open(os.path.join(media, p), "w").write(svg_slider(title, sub, c1, c2))
        stmts.append(
            f"INSERT INTO sliders (type, type_id, link, image) "
            f"VALUES ('slider_url',0,'products/category/{cslug}','uploads/media/2026-demo/{p}')"
        )

    for code, msg, disc, dtype, maxd, minamt in PROMOS:
        stmts.append(
            f"INSERT INTO promo_codes (promo_code, message, start_date, end_date, no_of_users, minimum_order_amount, "
            f"discount, discount_type, max_discount_amount, repeat_usage, no_of_repeat_usage, status, list_promocode) "
            f"VALUES ('{code}','{sq(msg)}','2025-12-01','2027-12-31',100,{minamt},{disc},'{dtype}',{maxd},0,1,1,1)"
        )

    stmts.append(
        f"INSERT INTO users (username, mobile, email, password, active, type, country_code, balance) "
        f"VALUES ('Demo Customer','9812345678','demo@pragati.in','{PWHASH}',1,'phone','91',100)"
    )
    stmts.append(
        f"INSERT INTO users (username, mobile, email, password, active, type, country_code, balance) "
        f"VALUES ('Ramesh Delivery','9876543211','delivery@pragati.in','{PWHASH}',1,'phone','91',0); UPDATE users SET status=1 WHERE email='delivery@pragati.in'"
    )
    stmts.append("INSERT INTO users_groups (user_id, group_id) SELECT id, 2 FROM users WHERE email='demo@pragati.in'")
    stmts.append("INSERT INTO users_groups (user_id, group_id) SELECT id, 3 FROM users WHERE email='delivery@pragati.in'")
    stmts.append("UPDATE settings SET value = REPLACE(value, 'eShop - Multipurpose Ecommerce Store', 'Pragati Fashion Hub') WHERE variable IN ('web_settings','system_settings')")
    stmts.append("UPDATE settings SET value = REPLACE(value, 'eshop@gmail.com', 'support@pragatienterprisesnet.com') WHERE variable = 'web_settings'")

    env = {**os.environ, "HOME": "/tmp"}
    ok = fail = 0
    for s in stmts:
        r = subprocess.run([args.dolt, "sql", "-q", s], cwd=args.db_dir, env=env, capture_output=True, text=True)
        if r.returncode != 0 or "Error" in (r.stdout or "") or "error" in (r.stderr or "").lower():
            fail += 1
            print("FAIL:", s[:120], "->", (r.stdout or r.stderr or "").strip()[:220])
        else:
            ok += 1
    print(f"generated SVGs -> {media}")
    print(f"statements OK: {ok}, FAILED: {fail}")


if __name__ == "__main__":
    main()
