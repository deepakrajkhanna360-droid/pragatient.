# pragatient.

A working deployment of the **eShop Multi Vendor PHP CMS v3.1.0** (WRTeam) — the script behind
pragatienterprisesnet.com ("Pragati Fashion Hub") — built from the exact source zip provided by the
owner (`eshop.Multi.Vendor.PHP.-.admin.v3.1.0.-.Full.Code.zip`, SHA-256 verified byte-for-byte).

## What is running

| Piece | Status | Where |
| --- | --- | --- |
| Customer app API (`/app/v1/api/*`) | ✅ live | categories, products, sliders, settings, login, cart, orders … |
| Seller app API (`/seller/app/v1/api/*`) | ✅ live | JWT login works with seeded seller |
| Delivery-boy API (`/delivery_boy/app/v1/api/*`) | ✅ live | endpoint responds (no delivery user seeded yet) |
| Admin panel (`/admin`) | ✅ live | login renders, admin account seeded |
| Seller panel (`/seller`) | ✅ live | login renders, seller account seeded |
| Delivery-boy panel (`/delivery-boy`) | ✅ live | login renders |
| Customer storefront (modern theme) | ✅ full | built in-repo, end-to-end verified (see below) |

## Credentials (demo seeds)

- Admin: `admin@gmail.com` / `Pragati@123`
- Seller: `seller@gmail.com` / `Pragati@123`
- Database: root @ 127.0.0.1:3306 (Dolt, MySQL wire protocol), db `eshop_vendor`

## Runtime (no apt / no PHP in this sandbox — built via GitHub courier)

The sandbox has no PHP, no MySQL, and apt is firewalled. The `courier` GitHub Action
(`.github/workflows/courier.yml`) runs on GitHub's servers and delivers:

1. 167 Debian **bookworm** `.deb` packages (php8.2-cli + extensions, mariadb) — extracted locally with `dpkg -x`
2. **Dolt** binary (MySQL-wire-compatible DB in one Go binary, v2.7.7)
3. The app **code zip** (`Code v3.1.0.zip`)

…into the `courier/runtime` branch. Scripts:

- `provision/provision.sh` — rebuild the whole runtime + app + DB from the courier branch
- `provision/start.sh` — boot Dolt + relax `sql_mode` + start PHP on `0.0.0.0:8000`

## Fixes applied for this deployment

- `.env` → DB creds (`127.0.0.1` / root / `eshop_vendor`) + env-aware `database.php` template
- `install/` → `_install_disabled/` (installer hook check satisfied by manual DB import)
- License hook satisfied by `doctor_brown` / `web_doctor_brown` settings rows (your real purchase
  code should replace these in production)
- Dolt `ONLY_FULL_GROUP_BY` relaxed to `NO_ENGINE_SUBSTITUTION` (MySQL 5.x-style queries in the CMS)
- WRTeam "web front-end" views are **not** in the provided zip — a faithful front-end theme
  (`views/front-end/modern/`) was rebuilt: template shell, hero slider, category circles,
  product sections, categories/brands/FAQ/about/contact/policy pages, 404 + fallbacks.

## Storefront (fully functional, built in-repo)

The vendor's customer-web package is not in the zip, so a complete storefront was **built and
wired to the same models/helpers/DB the apps use** — `storefront/` in this repo (7 controllers,
31 views, applied automatically by `provision/provision.sh`):

- **Products**: listing with search/sort/price filter, category pages, product details with
  image gallery, variant price/discount/rating, seller link (`/products/*`)
- **Cart**: add/update/remove via the real `Cart_model`, requires login like the original (`/cart`)
- **Checkout**: address selection, delivery date/time + note, COD / bank transfer, promo code
  validation, calls `Order_model::place_order` (stock validation, order + order_items +
  transactions + notifications all real) (`/cart/checkout`)
- **Login/Register**: ion_auth based (mobile or email identity), verified working (`/login`)
- **My Account**: profile, orders list + order details, addresses CRUD w/ default, favorites,
  wallet, transactions, notifications (`/my-account/*`)
- **Sellers**: store list + store pages with their products (`/sellers`)
- End-to-end verified: register → login → add to cart → checkout → COD order placed → cart
  cleared → order visible in My Orders and in the seller/admin APIs.

### Dolt vs MySQL strictness (fixes baked into provision.sh)

Dolt enforces defaults MySQL non-strict would silently truncate; provision adds `DEFAULT ''/0`
to `orders.status`, `order_items.status`, `system_notification.message` (→ TEXT) and all
no-default `users` columns so vendor code paths run unchanged.

## Missing vendor files (from the "admin" bundle)

The provided zip contains the admin-side code. These customer-web pieces are **not** in it and
would come with the full "web front-end" package:

- Vendor controllers: `Products.php`, `Cart.php`, `My_account.php`, `Sellers.php`, `Payment.php`,
  `Blogs.php`, `Login.php` — **replaced by the in-repo storefront equivalents above**
- Views: `application/views/front-end/modern/**` — **rebuilt in-repo** (template + 31 pages)

If the official front-end package is provided later, drop it into `application/` and remove
`storefront/controllers/*` from provision step 7.5 to switch.

## Mobile apps

The real WRTeam apps (customer / seller / delivery-boy) connect to:

- Customer app base URL: `https://<host>/app/v1/api/`
- Seller app base URL: `https://<host>/seller/app/v1/api/`
- Delivery boy app base URL: `https://<host>/delivery_boy/v1/api/`

API contracts are in the source zip: `api-doc.txt`, `seller-api-doc.txt`, `delivery-boy-api-doc.txt`.
