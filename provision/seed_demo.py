#!/usr/bin/env python3
"""Seed Pragati Fashion Hub demo catalog — mirrors the live reference store
(pragatienterprisesnet.com) exactly: same categories, products, names, slugs,
prices, images, sellers, banners and home sections.

Media note: image paths point at the canonical files
(uploads/media/2026/*, uploads/media/categories/*, uploads/media/banners/*,
uploads/seller/*). Real photos are mirrored at build time by
.github/workflows/demo-site.yml; provision/gen_placeholders.py provides
offline raster fallbacks committed to storefront/uploads-media/.

Usage: python3 seed_demo.py --app-dir /tmp/app --dolt /tmp/rt/tools-dolt --db-dir /tmp/doltdata/eshop_vendor
Idempotent: deletes and re-creates rows with our known ids/slugs/codes each run.
"""
import argparse, os, subprocess

# (id, slug, name) — exact order/slug of the reference site; ids 10..21 are the
# 12 shown on the home circle row, 22..24 appear on /home/categories.
CATEGORIES = [
    (10, "women-ethnic", "Women Ethnic"),
    (11, "women-western", "Women Western"),
    (12, "lingerie-and-nightwear", "Lingerie & Nightwear"),
    (13, "men", "Men"),
    (14, "kids-and-toys", "Kids & Toys"),
    (15, "home-and-kitchen", "Home & Kitchen"),
    (16, "beauty-and-health", "Beauty & Health"),
    (17, "jewellery-and-accessories", "Jewellery & Accessories"),
    (18, "bags-and-footwear", "Bags & Footwear"),
    (19, "electronics", "Electronics"),
    (20, "sports-and-fitness", "Sports & Fitness"),
    (21, "car-and-motorbike", "Car & Motorbike"),
    (22, "stationery-and-office", "Stationery & Office"),
    (23, "pet-supplies", "Pet Supplies"),
    (24, "grocery", "Grocery"),
]

# (id, slug, name, cat_slug, price, special, seller, image, other_images, tags,
#  warranty, guarantee, is_returnable, is_cancelable, cancelable_till,
#  short_description, description_html)
P_VIVO = 2      # Pragati enterprises (existing seller user 2)
P_RADHIKA = 20  # replaced at runtime with the actual Radhika user id
PRODUCTS = [
    (100, "vivo-smartphone", "Vivo Smartphone", "electronics", 23499, 20999, P_VIVO,
     "uploads/media/2026/vivo-t4x-5g1.png", ["uploads/media/2026/11.jpg"],
     ["Smartphone"], "1 year", "06 month", 0, 0, "",
     "Vivo Smartphone",
     "<p>On sale</p>"),
    (101, "bridal-chuda-set-red-and-gold-kundan-punjabi-chura",
     "Bridal Chuda Set - Red and Gold Kundan Punjabi Chura", "women-ethnic", 400, 350, P_RADHIKA,
     "uploads/media/2026/01-bridal-chuda.jpg", [],
     ["bridal chuda", "chura", "punjabi chura", "bangles", "wedding", "red chuda", "kundan"],
     "", "", 1, 1, "Received",
     "Traditional Punjabi bridal chura in deep red with gold-tone kundan stone work. Complete set for both hands.",
     "<p>A classic red and gold bridal chura, the kind worn by Punjabi brides on the wedding day and through the first months after.</p>"
     "<ul><li>Deep red bangles finished with gold-tone borders</li>"
     "<li>Kundan-style stone work on the wide bangles</li>"
     "<li>Full set for both hands, strung and ready to wear</li>"
     "<li>Light on the wrist and comfortable for long wear</li></ul>"
     "<p><strong>Care:</strong> store in a cool dry place, away from direct sunlight.</p>"
     "<p><strong>Please note:</strong> the colour may look slightly different on different screens.</p>"),
    (102, "ad-stone-bangles-with-latkan-gold-tone-pair",
     "AD Stone Bangles with Latkan - Gold Tone Pair", "jewellery-and-accessories", 350, 300, P_RADHIKA,
     "uploads/media/2026/02-ad-bangles-latkan.jpg", [],
     ["ad bangles", "latkan", "gold tone", "stone bangles", "pair"],
     "", "", 1, 1, "Received",
     "Gold-tone AD stone bangles with delicate latkan drops. Comes as a pair, one for each hand.",
     "<p>A pair of gold-tone bangles studded with AD stones and finished with delicate latkan drops that catch the light as you move.</p>"
     "<ul><li>AD stones set in gold-tone metal</li>"
     "<li>Comes as a pair, one for each hand</li>"
     "<li>Slip-on design, no clasp needed</li></ul>"
     "<p><strong>Please note:</strong> avoid contact with perfume and water to keep the shine longer.</p>"),
    (103, "gold-plated-necklace-set-with-earrings-traditional-design",
     "Gold Plated Necklace Set with Earrings - Traditional Design", "jewellery-and-accessories", 1100, 800, P_RADHIKA,
     "uploads/media/2026/03-gold-necklace-set.jpg", [],
     ["necklace set", "gold plated", "traditional", "earrings", "jewellery set"],
     "", "", 1, 1, "Received",
     "Gold plated necklace set with a pair of matching earrings, cast in a traditional design.",
     "<p>Gold plated necklace set with a pair of matching earrings, cast in a traditional design that pairs well with sarees and lehengas.</p>"
     "<ul><li>Gold plating over copper alloy</li>"
     "<li>Necklace with a pair of matching earrings</li>"
     "<li>Adjustable length for a comfortable fit</li></ul>"
     "<p><strong>Care:</strong> store in the pouch provided, away from moisture.</p>"),
    (104, "party-clutch-bag-gold-shimmer-box-clutch",
     "Party Clutch Bag - Gold Shimmer Box Clutch", "bags-and-footwear", 550, 450, P_RADHIKA,
     "uploads/media/2026/04-party-clutch.jpg", [],
     ["clutch", "party bag", "gold clutch", "box clutch", "wedding"],
     "", "", 1, 1, "Received",
     "Hard-shell box clutch with a gold shimmer finish for parties and weddings.",
     "<p>A hard-shell box clutch with a gold shimmer finish — the kind of bag that carries the essentials and still steals a glance.</p>"
     "<ul><li>Fits phone, lipstick and a few cards</li>"
     "<li>Detachable sling chain</li>"
     "<li>Secure spin clasp lock</li></ul>"),
    (105, "mega-matte-lipgloss-set-10-shades-in-a-gift-box",
     "Mega Matte Lipgloss Set - 10 Shades in a Gift Box", "beauty-and-health", 200, 150, P_RADHIKA,
     "uploads/media/2026/05-matte-lipgloss-set.jpg", [],
     ["lipgloss", "matte", "lip set", "gift box", "makeup set"],
     "", "", 1, 1, "Received",
     "Ten matte lipgloss shades in one gift box — from everyday nudes to deep berries.",
     "<p>Ten matte lipgloss shades in one gift box — from everyday nudes to deep berries, so there is a shade for every outfit.</p>"
     "<ul><li>10 shades included</li>"
     "<li>Matte finish, non-sticky formula</li>"
     "<li>The box makes it a ready gift</li></ul>"),
    (106, "color-built-matte-lipcolor-3ml-long-wear-liquid-lipstick",
     "Color Built Matte Lipcolor 3ml - Long Wear Liquid Lipstick", "beauty-and-health", 120, 100, P_RADHIKA,
     "uploads/media/2026/06-matte-lipcolor.jpg", [],
     ["lipstick", "liquid lipcolor", "matte", "long wear"],
     "", "", 1, 1, "Received",
     "A long-wear liquid lipcolor in a 3ml wand with full matte coverage.",
     "<p>A long-wear liquid lipcolor in a 3ml wand. One swipe gives full matte coverage that stays through meals.</p>"
     "<ul><li>3ml applicator wand</li>"
     "<li>Transfer-resistant matte finish</li></ul>"),
    (107, "whisper-choice-ultra-xl-sanitary-pads-6-pads-heavy-flow",
     "Whisper Choice Ultra XL Sanitary Pads - 6 Pads, Heavy Flow", "beauty-and-health", 50, 0, P_RADHIKA,
     "uploads/media/2026/07-whisper-choice-xl.jpg", [],
     ["whisper", "sanitary pads", "ultra xl", "heavy flow"],
     "", "", 1, 1, "Received",
     "Whisper Choice Ultra XL sanitary pads with wings, sized for heavy flow days. Pack of 6.",
     "<p>Whisper Choice Ultra XL sanitary pads with wings, sized for heavy flow days.</p>"
     "<ul><li>Ultra XL length for heavy flow</li>"
     "<li>Dry-top sheet keeps the surface dry</li>"
     "<li>Pack of 6 pads</li></ul>"),
]

# (file, link) — exact banners of the reference site
SLIDERS = [
    ("hero-01-women-ethnic.jpg", "products/category/women-ethnic"),
    ("hero-02-men.jpg", "products/category/men"),
    ("hero-03-home.jpg", "products/category/home-and-kitchen"),
    ("hero-04-beauty-jewellery.jpg", "products/category/beauty-and-health"),
    ("hero-05-sell.jpg", "seller/auth/sign_up"),
]

PROMOS = [
    ("FIRST10", "10% off on your first order (max Rs.100)", 10.0, "percentage", 100.0, 499.0),
    ("WELCOME50", "Flat Rs.50 off on orders above Rs.499", 50.0, "flat", 0.0, 499.0),
]

def sq(s):
    return s.replace("\\", "\\\\").replace("'", "''")

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--app-dir", default="/tmp/app")
    ap.add_argument("--dolt", default="/tmp/rt/tools-dolt")
    ap.add_argument("--db-dir", default="/tmp/doltdata/eshop_vendor")
    ap.add_argument("--php", default="/tmp/php")
    args = ap.parse_args()

    def dolt(q):
        env = {**os.environ, "HOME": "/tmp"}
        r = subprocess.run([args.dolt, "sql", "-q", q], cwd=args.db_dir, env=env,
                           capture_output=True, text=True)
        return r

    PWHASH = subprocess.run(
        [args.php, "-r", "echo password_hash('Pragati@123', PASSWORD_DEFAULT);"],
        capture_output=True, text=True).stdout.strip() or "$2y$10$abcdefghijklmnopqrstuv"

    stmts = []
    stmts.append("ALTER TABLE products MODIFY extra_description varchar(2048) NULL")
    stmts.append("ALTER TABLE categories MODIFY status tinyint NULL")

    # cleanup previous run
    old_slugs = None  # legacy pfh-* rows removed via LIKE below
    cat_slugs = ",".join(f"'{s}'" for _, s, _ in CATEGORIES)
    stmts += [
        "DELETE FROM product_variants WHERE product_id >= 100",
        "DELETE FROM products WHERE id >= 100 OR slug LIKE 'pfh-%'",
        f"DELETE FROM categories WHERE id >= 10 OR slug IN ({cat_slugs})",
        "UPDATE categories SET status = 0 WHERE id < 10",
        "DELETE FROM sliders WHERE image LIKE '%2026-demo%' OR image LIKE 'uploads/media/banners%' OR image LIKE '%hero-%'",
        "DELETE FROM sections WHERE id >= 1",
        "DELETE FROM promo_codes WHERE promo_code IN ('FIRST10','WELCOME50')",
        "DELETE FROM users_groups WHERE user_id IN (SELECT id FROM (SELECT id FROM users WHERE email IN ('demo@pragati.in','delivery@pragati.in','radhika@pragati.in')) x)",
        "DELETE FROM seller_data WHERE user_id IN (SELECT id FROM (SELECT id FROM users WHERE email='radhika@pragati.in') x)",
        "DELETE FROM users WHERE email IN ('demo@pragati.in','delivery@pragati.in','radhika@pragati.in')",
    ]

    # categories — canonical icons live at uploads/media/categories/<slug>.png
    for cid, slug, name in CATEGORIES:
        img = f"uploads/media/categories/{slug}.png"
        stmts.append(
            f"INSERT INTO categories (id, parent_id, name, slug, image, row_order, banner, status) "
            f"VALUES ({cid},0,'{sq(name)}','{slug}','{img}',{cid-10},'{img}',1)"
        )

    # sellers: user 2 = Pragati enterprises (vivo), new user = Radhika Beauty Parlour
    stmts.append(
        "UPDATE seller_data SET store_name='Pragati enterprises', "
        "store_description='Mobile and accessories', logo='uploads/seller/logo_-_pragati_-_512.png', "
        "slug='pragati-enterprises', status=1, category_ids='19' WHERE id=1"
    )
    stmts.append(
        f"INSERT INTO users (username, mobile, email, password, active, type, country_code, balance) "
        f"VALUES ('Radhika Beauty Parlour','9876543222','radhika@pragati.in','{PWHASH}',1,'phone','91',0)"
    )
    stmts.append("UPDATE users SET status=1 WHERE email='radhika@pragati.in'")
    stmts.append("INSERT INTO users_groups (user_id, group_id) SELECT id, 4 FROM users WHERE email='radhika@pragati.in'")
    stmts.append(
        "INSERT INTO seller_data (user_id, slug, category_ids, store_name, store_description, logo, authorized_signature, status, no_of_ratings, rating) "
        "SELECT id,'radhika-beauty-parlour-and-cosmetics','10,11,12,13,14,15,16,17,18,20,21,22,23,24',"
        "'Radhika Beauty Parlour and cosmetics','Beauty, jewellery and ethnic wear','uploads/seller/images.png','',1,0,0 "
        "FROM users WHERE email='radhika@pragati.in'"
    )
    # phase 1 executes now so the Radhika user row exists before id resolution
    def run_batch(batch):
        ok = fail = 0
        for s in batch:
            r = dolt(s)
            out = (r.stdout or "")
            if r.returncode != 0 or "Error" in out or "error" in (r.stderr or "").lower():
                fail += 1
                print("FAIL:", s[:120], "->", (out or r.stderr or "").strip()[:220])
            else:
                ok += 1
        return ok, fail

    ok1, fail1 = run_batch(stmts)
    stmts = []

    # resolve Radhika's user id for product ownership (single-row bordered output)
    env = {**os.environ, "HOME": "/tmp"}
    rr = subprocess.run([args.dolt, "sql", "-q", "SELECT id FROM users WHERE email='radhika@pragati.in'"],
                        cwd=args.db_dir, env=env, capture_output=True, text=True)
    import re as _re
    m = _re.findall(r"\|\s*(\d+)\s*\|", rr.stdout or "")
    if not m:
        raise SystemExit("could not resolve radhika user id; aborting to avoid dangling seller refs")
    rid = int(m[0])

    # products — canonical photos live at uploads/media/2026/*
    for (pid, slug, name, cslug, price, special, seller, image, other_images, tags,
         warranty, guarantee, ret, cancel, cancel_till, shortdesc, desc) in PRODUCTS:
        cid = next(c[0] for c in CATEGORIES if c[1] == cslug)
        seller_id = rid if seller == P_RADHIKA else 2
        tag_json = "[" + ",".join(f'"{t}"' for t in tags) + "]"
        other_json = "[" + ",".join(f'"{o}"' for o in other_images) + "]"
        stmts.append(
            f"INSERT INTO products (id, type, category_id, seller_id, name, slug, short_description, description, "
            f"image, other_images, tags, warranty_period, guarantee_period, is_returnable, is_cancelable, cancelable_till, "
            f"cod_allowed, is_prices_inclusive_tax, total_allowed_quantity, minimum_order_quantity, status) "
            f"VALUES ({pid},'simple_product',{cid},{seller_id},'{sq(name)}','{slug}','{sq(shortdesc)}','{sq(desc)}',"
            f"'{image}','{other_json}','{sq(tag_json)}','{sq(warranty)}','{sq(guarantee)}',{ret},{cancel},"
            f"'{sq(cancel_till)}',1,1,10,1,1)"
        )
        stmts.append(
            f"INSERT INTO product_variants (product_id, price, special_price, stock, sku, status) "
            f"VALUES ({pid},{price},{special},100,'PFH-{pid}',1)"
        )

    # hero banners — canonical files at uploads/media/banners/
    for i, (fname, link) in enumerate(SLIDERS):
        stmts.append(
            f"INSERT INTO sliders (type, type_id, link, image) "
            f"VALUES ('slider_url',0,'{link}','uploads/media/banners/{fname}')"
        )

    # home sections — reference layout: New Arrivals (vivo only) + Products For You (all)
    stmts.append(
        "INSERT INTO sections (id, row_order, title, slug, short_description, style, product_ids, categories, product_type) "
        "VALUES (1,1,'New Arrivals','new-arrivals','Just added to the store','style_1','100',NULL,'')"
    )
    stmts.append(
        "INSERT INTO sections (id, row_order, title, slug, short_description, style, product_ids, categories, product_type) "
        f"VALUES (2,2,'Products For You','products-for-you','','style_1',NULL,'10,11,12,13,14,15,16,17,18,19,20,21','')"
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
    stmts.append("UPDATE settings SET value = REPLACE(value, 'eShop - ecommerce', 'Pragati Fashion Hub') WHERE variable IN ('web_settings','system_settings')")
    stmts.append("UPDATE settings SET value = JSON_SET(value, '$.app_name', 'Pragati Fashion Hub') WHERE variable = 'system_settings' AND JSON_VALID(value)")
    stmts.append("UPDATE settings SET value = REPLACE(value, 'eshop@gmail.com', 'support@pragatienterprisesnet.com') WHERE variable = 'web_settings'")
    stmts.append("UPDATE settings SET value = JSON_SET(value, '$.logo', 'assets/front_end/modern/img/pragati/logo-lg.png') WHERE variable = 'web_settings' AND JSON_VALID(value)")

    ok2, fail2 = run_batch(stmts)
    print(f"statements OK: {ok1 + ok2}, FAILED: {fail1 + fail2} (Radhika seller user_id = {rid})")

if __name__ == "__main__":
    main()
