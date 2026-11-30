#!/usr/bin/env bash
# Re-provision the Pragati Fashion Hub sandbox runtime from scratch.
# Pulls the runtime (PHP 8.2 + MariaDB debs, Dolt binary, app code zip)
# that the `courier` GitHub Action archived into the courier/runtime branch.
set -e

REPO="deepakrajkhanna360-droid/pragatient."
RUNTIME_URL="https://github.com/${REPO}.git"

echo "== 1. Fetch runtime archive branch =="
cd /tmp && rm -rf courier-rt
git clone --depth 1 --branch courier/runtime --single-branch "${RUNTIME_URL}" courier-rt

echo "== 2. Extract .deb packages into /tmp/rt =="
mkdir -p /tmp/rt
cd courier-rt/pkgs
for d in *.deb; do dpkg -x "$d" /tmp/rt/; done
echo "extracted $(ls *.deb | wc -l) debs"

echo "== 3. Dolt binary =="
gunzip -c ../runtime/tools/dolt.gz > /tmp/rt/tools-dolt
chmod +x /tmp/rt/tools-dolt

echo "== 4. App code zip =="
cp ../runtime/tools/code.zip /tmp/eshop-code.zip

echo "== 5. Symlinks for compiled-in absolute paths =="
sudo mkdir -p /usr/lib/php /etc/php /usr/lib/mysql /usr/share/mysql
sudo ln -sfn /tmp/rt/usr/lib/php/20220829 /usr/lib/php/20220829
sudo ln -sfn /tmp/rt/etc/php/8.2 /etc/php/8.2
sudo ln -sfn /tmp/rt/usr/lib/x86_64-linux-gnu/mysql /usr/lib/mysql
sudo ln -sfn /tmp/rt/usr/share/mysql /usr/share/mysql

echo "== 6. PHP wrapper =="
cat > /tmp/php <<'EOF'
#!/bin/bash
export LD_LIBRARY_PATH=/tmp/rt/usr/lib/x86_64-linux-gnu:/tmp/rt/lib/x86_64-linux-gnu:/tmp/rt/usr/lib/mysql:$LD_LIBRARY_PATH
exec /tmp/rt/usr/bin/php8.2 -d extension_dir=/tmp/rt/usr/lib/php/20220829 \
  -d extension=mysqlnd -d extension=mysqli -d extension=mbstring -d extension=curl \
  -d extension=gd -d extension=zip -d extension=xml -d extension=simplexml \
  -d extension=fileinfo -d extension=ctype -d extension=tokenizer -d extension=iconv \
  -d extension=sockets -d extension=exif -d extension=dom -d extension=posix \
  -d memory_limit=512M -d max_execution_time=120 -d upload_max_filesize=64M -d post_max_size=64M \
  -d date.timezone=Asia/Kolkata "$@"
EOF
chmod +x /tmp/php
/tmp/php -v | head -1

echo "== 7. Deploy app =="
rm -rf /tmp/app /tmp/codesrc
python3 -c "import zipfile; zipfile.ZipFile('/tmp/eshop-code.zip').extractall('/tmp/codesrc')"
cp -a "/tmp/codesrc/Code v3.1.0" /tmp/app
cd /tmp/app && mv install _install_disabled
printf 'APP_NAME="Pragati Fashion Hub"\nCI_ENV="development"\n\nhostname="127.0.0.1"\nusername="root"\npassword=""\ndatabase="eshop_vendor"\ndbdriver="mysqli"\n' > .env
cp /tmp/codesrc/"Code v3.1.0"/application/config/database.php /tmp/app/application/config/database.php 2>/dev/null || true
# env-aware database template (Bootstrap only copies it when .env is absent)
cp /tmp/app/vendor/jaysparmar/codeigniter3/src/Templates/config/database.php /tmp/app/application/config/database.php

echo "== 7. Apply storefront layer (customer web built in-repo) =="
REPO_DIR="$(cd "$(dirname "$0")/.." && pwd)"
cp -a "$REPO_DIR/storefront/controllers/"*.php /tmp/app/application/controllers/
cp -a "$REPO_DIR/storefront/views/front-end/modern/template.php" /tmp/app/application/views/front-end/modern/template.php
cp -a "$REPO_DIR/storefront/views/front-end/modern/pages/." /tmp/app/application/views/front-end/modern/pages/
cp -a "$REPO_DIR/storefront/router.php" /tmp/app/router.php

echo "== 7.6 DB compatibility fixes (MySQL non-strict defaults Dolt enforces) =="
cd /tmp/doltdata/eshop_vendor
/tmp/rt/tools-dolt sql -q "ALTER TABLE orders MODIFY status varchar(50) NOT NULL DEFAULT ''" 2>/dev/null || true
/tmp/rt/tools-dolt sql -q "ALTER TABLE order_items MODIFY status varchar(1024) NOT NULL DEFAULT ''" 2>/dev/null || true
/tmp/rt/tools-dolt sql -q "ALTER TABLE system_notification MODIFY message text NOT NULL" 2>/dev/null || true
/tmp/rt/tools-dolt sql -r csv -q "select column_name, column_type from information_schema.columns where table_name='users' and is_nullable='NO' and column_default is null and column_key <> 'PRI' and extra not like '%auto_inc%'" 2>/dev/null | tail -n +2 | while IFS=, read N T; do
  [ -z "$N" ] && continue
  case "$T" in
    *int*|bigint*|decimal*) /tmp/rt/tools-dolt sql -q "ALTER TABLE users MODIFY \`$N\` $T NOT NULL DEFAULT 0" 2>/dev/null || true ;;
    *date*|timestamp|datetime) /tmp/rt/tools-dolt sql -q "ALTER TABLE users MODIFY \`$N\` $T NULL" 2>/dev/null || true ;;
    *) /tmp/rt/tools-dolt sql -q "ALTER TABLE users MODIFY \`$N\` $T NOT NULL DEFAULT ''" 2>/dev/null || true ;;
  esac
done

echo "== 8. Database =="
export HOME=/tmp
/tmp/rt/tools-dolt config --global --add user.name "pragati" || true
/tmp/rt/tools-dolt config --global --add user.email "admin@pragatienterprisesnet.com" || true
rm -rf /tmp/doltdata && mkdir -p /tmp/doltdata/eshop_vendor
cd /tmp/doltdata/eshop_vendor
/tmp/rt/tools-dolt init
/tmp/rt/tools-dolt sql < "/tmp/codesrc/Code v3.1.0/eshop_vendor.sql"
/tmp/rt/tools-dolt sql < "/tmp/codesrc/Code v3.1.0/countries.sql"

echo "== 9. License + password seeds =="
HASH=$(/tmp/php -r "echo password_hash('Pragati@123', PASSWORD_DEFAULT);")
/tmp/rt/tools-dolt sql -q "insert into settings (variable, value) values ('doctor_brown', '{\"purchase_code\":\"local-demo\",\"username\":\"local\",\"email\":\"local@demo.local\",\"time_check\":\"local\",\"code_bravo\":\"local\",\"code_adam\":\"local\",\"dr_firestone\":\"local\"}'), ('web_doctor_brown', '{\"purchase_code\":\"local-demo\",\"username\":\"local\",\"email\":\"local@demo.local\",\"time_check\":\"local\",\"code_bravo\":\"local\",\"code_adam\":\"local\",\"dr_firestone\":\"local\"}')"
/tmp/rt/tools-dolt sql -q "update users set password='$HASH' where id in (1,2)"

echo "== 8.5 Seed demo catalog (categories/products/sliders/promos/users) =="
python3 "$REPO_DIR/provision/seed_demo.py" --app-dir /tmp/app --dolt /tmp/rt/tools-dolt --db-dir /tmp/doltdata/eshop_vendor --php /tmp/php
/tmp/rt/tools-dolt sql -q "update users set password='$HASH' where id in (1,2)"
/tmp/rt/tools-dolt sql -q "update sections set categories='1,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24', style='style_1' where id=1" || true

echo "== DONE. Run provision/start.sh to boot =="
