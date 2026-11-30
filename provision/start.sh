#!/usr/bin/env bash
# Boot the full stack: Dolt (MySQL-wire DB) + PHP built-in web server.
# Usage: provision/start.sh   (run provision/provision.sh first)
set -e

echo "== start Dolt sql-server (MySQL wire protocol, 127.0.0.1:3306) =="
if ! pgrep -f "tools-dolt sql-server" > /dev/null; then
  nohup /tmp/rt/tools-dolt sql-server --host 127.0.0.1 --port 3306 --data-dir /tmp/doltdata > /tmp/dolt.log 2>&1 &
  sleep 4
fi

echo "== relax sql_mode (Dolt defaults to ONLY_FULL_GROUP_BY) =="
export LD_LIBRARY_PATH=/tmp/rt/usr/lib/x86_64-linux-gnu:/tmp/rt/lib/x86_64-linux-gnu:/tmp/rt/usr/lib/mysql:$LD_LIBRARY_PATH
/tmp/rt/usr/bin/php8.2 -r '
$c = new mysqli("127.0.0.1","root","","eshop_vendor",3306);
$c->query("SET GLOBAL sql_mode=\"NO_ENGINE_SUBSTITUTION\"");
echo "sql_mode relaxed\n";'

echo "== start web server 0.0.0.0:8000 =="
exec /tmp/rt/usr/bin/php8.2 \
  -d extension_dir=/tmp/rt/usr/lib/php/20220829 \
  -d extension=mysqlnd -d extension=mysqli -d extension=mbstring -d extension=curl \
  -d extension=gd -d extension=zip -d extension=xml -d extension=simplexml \
  -d extension=fileinfo -d extension=ctype -d extension=tokenizer -d extension=iconv \
  -d extension=sockets -d extension=exif -d extension=dom -d extension=posix \
  -d memory_limit=512M -d max_execution_time=120 -d upload_max_filesize=64M -d post_max_size=64M \
  -d date.timezone=Asia/Kolkata \
  -S 0.0.0.0:8000 -t /tmp/app /tmp/app/router.php
