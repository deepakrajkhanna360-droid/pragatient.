# Deploy Pragati Fashion Hub to a public host

This kit turns the sandbox deployment into a permanent, public website on any PHP hosting
(cPanel / shared hosting / VPS / XAMPP). Total time: ~15 minutes.

## What you need

1. **Your source zip** — `Code v3.1.0.zip` (inside your release asset
   `eshop.Multi.Vendor.PHP.-.admin.v3.1.0.-.Full.Code.zip` on
   `github.com/deepakrajkhanna360-droid/food.webapp/releases` → tag `R#169`).
2. **This repo's `storefront/` layer** — the customer-web controllers + views + router
   (clone `github.com/deepakrajkhanna360-droid/pragatient.` or download as ZIP).
3. **`deploy/db/eshop_vendor-demo.sql`** — full database: schema (72 tables) + demo catalog.

## Steps (cPanel / shared hosting)

1. **Unzip the app**: extract `Code v3.1.0.zip` on your PC → you get a `Code v3.1.0/` folder.
2. **Overlay the storefront layer** (our customer web, same as the sandbox):
   - copy `storefront/controllers/*.php` → `Code v3.1.0/application/controllers/`
   - copy `storefront/views/front-end/modern/` → `Code v3.1.0/application/views/front-end/modern/`
     (merge/overwrite — these are the template + 31 page views)
3. **Disable the installer**: rename `Code v3.1.0/install/` → `_install_disabled/`
4. **Create `.env`** in `Code v3.1.0/` (use your host's DB credentials):
   ```
   APP_NAME="Pragati Fashion Hub"
   CI_ENV="production"
   hostname="localhost"
   username="YOUR_DB_USER"
   password="YOUR_DB_PASS"
   database="YOUR_DB_NAME"
   dbdriver="mysqli"
   ```
5. **Env-aware DB config**: copy
   `vendor/jaysparmar/codeigniter3/src/Templates/config/database.php`
   → `application/config/database.php` (overwrite).
6. **Create the database** in cPanel (MySQL, utf8mb4) and **import**
   `deploy/db/eshop_vendor-demo.sql` via phpMyAdmin.
7. **Upload** everything inside `Code v3.1.0/` to `public_html/` (or a subfolder/addon domain).
8. **PHP requirements**: PHP 8.1+ with `mysqli, gd, curl, mbstring, zip, xml` enabled
   (cPanel → MultiPHP Manager / Select PHP Version).
9. **Point your domain**: addon domain or A-record to the host. Enable AutoSSL for https.

### Start fresh (no demo data)?

Import the blank DB from your zip instead (`eshop Multi Vendor - blank database - v3.1.0.sql`)
and import `countries.sql`, then run the seed statements at the end of
`provision/provision.sh` (license rows + passwords) — or keep the demo dump and delete
products/categories later from Admin → Catalog.

## Steps (VPS with Apache/nginx)

Same as above, but: point the vhost document root at the app folder, `composer` files are
already bundled (`vendor/` is included), and for nginx add a try-files rule to route all
requests to `index.php`. On a **PHP built-in server** (like the sandbox), put
`storefront/router.php` next to `index.php` and run:
`php -S 0.0.0.0:8000 -t . router.php` — it also fixes https behind proxies.

## First login (change immediately)

| Role | URL | Login | Password |
| --- | --- | --- | --- |
| Admin | `/admin` | `admin@gmail.com` | `Pragati@123` |
| Seller | `/seller` | `seller@gmail.com` | `Pragati@123` |
| Delivery | `/delivery-boy` | `delivery@pragati.in` | `Pragati@123` |
| Customer | `/login` | `demo@pragati.in` | `Pragati@123` |

## Mobile apps

- Customer app: `https://YOURDOMAIN/app/v1/api/`
- Seller app: `https://YOURDOMAIN/seller/app/v1/api/`
- Delivery app: `https://YOURDOMAIN/delivery_boy/v1/api/`

Contracts: `api-doc.txt`, `seller-api-doc.txt`, `delivery-boy-api-doc.txt` (in the source zip).

## License note

The WRTeam source zip is Envato-licensed per purchase — it's fine attached to your own
release for your own deployment, but avoid publishing it in additional public places.
Everything in `storefront/` and `provision/` in this repo was written here and is yours.
