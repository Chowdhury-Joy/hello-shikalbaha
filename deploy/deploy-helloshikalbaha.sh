#!/bin/bash
# Deploys the Hello Shikalbaha PHP + MySQL site (github.com/Chowdhury-Joy/hello-shikalbaha)
# as its own OpenLiteSpeed site on the ChamberQ VPS. Run as root. Safe to run again.
#
# What it touches: /home/helloshikalbaha.com, a new Linux user "helloshikalbaha", a new database and
# database user "helloshikalbaha", the vhost folder conf/vhosts/helloshikalbaha.com, and two additions
# to httpd_config.conf (the vhost block and the listener maps). It backs up httpd_config.conf first.
# ChamberQ's files, vhost, database and users are not touched.
set -euo pipefail

D=helloshikalbaha.com
APP_USER=helloshikalbaha
DB_NAME=helloshikalbaha
DB_USER=helloshikalbaha
REPO=https://github.com/Chowdhury-Joy/hello-shikalbaha.git
BRANCH=${BRANCH:-claude/php-mysql-backend}   # change to main once the pull request is merged
HOME_DIR=/home/$D
APP=$HOME_DIR/app
LSWS=/usr/local/lsws
CONF=$LSWS/conf/httpd_config.conf
TS=$(date +%Y%m%d-%H%M%S)

[ "$(id -u)" = 0 ] || { echo "Run this as root."; exit 1; }
for c in git openssl curl; do command -v $c >/dev/null || { echo "$c is not installed; stopping before any change."; exit 1; }; done
[ -f "$CONF" ] || { echo "OpenLiteSpeed config not found at $CONF; stopping."; exit 1; }

# 1. Check the branch exists on GitHub (public repository, no key needed)
git ls-remote --heads "$REPO" "$BRANCH" | grep -q . || { echo "Branch $BRANCH not found in $REPO; stopping before any change."; exit 1; }

# 2. Pick OpenLiteSpeed's PHP: newest lsphp 8.1 or later that has MySQL (pdo_mysql)
PHPDIR=""
for d in $(ls -d $LSWS/lsphp8[1-9] 2>/dev/null | sort -V -r); do
  if [ -x "$d/bin/php" ] && "$d/bin/php" -m 2>/dev/null | grep -qi '^pdo_mysql$'; then PHPDIR=$d; break; fi
done
[ -n "$PHPDIR" ] || { echo "No lsphp 8.1+ with pdo_mysql found under $LSWS. Install one in CyberPanel (PHP 8.2 or 8.3), then run again."; exit 1; }
PHPBIN=$PHPDIR/bin/php
echo "PHP: $PHPDIR ($($PHPBIN -r 'echo PHP_VERSION;'))"
"$PHPBIN" -m | grep -qi '^gd$' || echo "Note: the gd module is missing, so photos are kept as uploaded JPEGs only (no resize, location data kept). Install lsphp's gd package to fix."

# 3. Linux user that runs the site's PHP (no login)
id "$APP_USER" >/dev/null 2>&1 || useradd --system --home-dir "$HOME_DIR" --no-create-home --shell /usr/sbin/nologin "$APP_USER"

# 4. Code
cp -a "$CONF" "/root/httpd_config.conf.bak-$TS"
echo "Backup: /root/httpd_config.conf.bak-$TS"
mkdir -p "$HOME_DIR/logs"
if [ -d "$APP/.git" ]; then
  git -C "$APP" fetch --depth 1 origin "$BRANCH"
  git -C "$APP" checkout -q -B "$BRANCH" FETCH_HEAD
else
  [ -e "$APP" ] && { mv "$APP" "$APP.old-$TS"; echo "Moved old $APP aside"; }
  git clone --depth 1 --branch "$BRANCH" "$REPO" "$APP"
fi
git config --global --add safe.directory "$APP" 2>/dev/null || true
echo "Site version: $(git -C "$APP" log -1 --format='%h %s')"

# 5. Database and its user (random password, kept only in config/config.php)
MYSQL=(mysql)
if ! mysql -e 'SELECT 1' >/dev/null 2>&1; then
  if [ -f /etc/cyberpanel/mysqlPassword ]; then MYSQL=(mysql -uroot "-p$(cat /etc/cyberpanel/mysqlPassword)"); fi
fi
"${MYSQL[@]}" -e 'SELECT 1' >/dev/null || { echo "Cannot reach MySQL/MariaDB as root; stopping."; exit 1; }

CFG=$APP/config/config.php
if [ -f "$CFG" ]; then
  echo "Keeping existing $CFG"
  SETUP_TOKEN=$("$PHPBIN" -r '$c = require $argv[1]; echo $c["setup_token"];' "$CFG")
else
  DB_PASS=$(openssl rand -hex 24)
  APP_SECRET=$(openssl rand -hex 32)
  SETUP_TOKEN=$(openssl rand -hex 12)
  "${MYSQL[@]}" <<SQL
CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
CREATE USER IF NOT EXISTS '$DB_USER'@'127.0.0.1' IDENTIFIED BY '$DB_PASS';
ALTER USER '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
ALTER USER '$DB_USER'@'127.0.0.1' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL
  cat > "$CFG" <<EOF
<?php
// Written by deploy-helloshikalbaha.sh on $TS. Not in git.
return [
    'base_url' => 'https://$D',
    'db' => ['host' => '127.0.0.1', 'port' => 3306, 'name' => '$DB_NAME', 'user' => '$DB_USER', 'pass' => '$DB_PASS'],
    'app_secret' => '$APP_SECRET',
    'setup_token' => '$SETUP_TOKEN',
    'trust_cloudflare' => true,
    'debug' => false,
    'storage_dir' => dirname(__DIR__) . '/storage',
];
EOF
fi

# 6. Tables and starting content (only into an empty database), then any new migrations
"$PHPBIN" "$APP/tools/migrate.php"

# 7. Permissions: code read-only for the site user; storage and config readable only by it
mkdir -p "$APP/storage/uploads" "$APP/storage/sessions"
chown -R root:root "$APP"
chown -R "$APP_USER:$APP_USER" "$APP/storage"
chmod -R go-w "$APP"
chmod 750 "$APP/storage"
chown root:"$APP_USER" "$CFG" && chmod 640 "$CFG"
chmod 755 "$HOME_DIR"
chown -R "$APP_USER:$APP_USER" "$HOME_DIR/logs"

# 8. Vhost: docroot is app/public; PHP runs as $APP_USER; every non-file goes to index.php
SOCK=helloshikalbaha
mkdir -p "$LSWS/conf/vhosts/$D"
cat > "$LSWS/conf/vhosts/$D/vhost.conf" <<VH
docRoot                   \$VH_ROOT/app/public
vhDomain                  \$VH_NAME
vhAliases                 www.\$VH_NAME
enableGzip                1
enableBr                  1

index  {
  useServer               0
  indexFiles              index.php
}

extprocessor $SOCK {
  type                    lsapi
  address                 UDS://tmp/lshttpd/$SOCK.sock
  maxConns                10
  env                     LSAPI_CHILDREN=10
  initTimeout             60
  retryTimeout            0
  persistConn             1
  respBuffer              0
  autoStart               1
  path                    $PHPDIR/bin/lsphp
  extUser                 $APP_USER
  extGroup                $APP_USER
  memSoftLimit            1024M
  memHardLimit            1024M
  procSoftLimit           400
  procHardLimit           500
}

scripthandler  {
  add                     lsapi:$SOCK php
}

phpIniOverride  {
  php_admin_value post_max_size 16M
  php_admin_value upload_max_filesize 10M
  php_admin_flag expose_php off
  php_admin_flag display_errors off
}

rewrite  {
  enable                  1
  autoLoadHtaccess        0
  rules                   <<<END_rules
RewriteCond %{DOCUMENT_ROOT}%{REQUEST_URI} !-f
RewriteRule ^ /index.php [L]
END_rules
}

context /.git/ {
  location                \$DOC_ROOT/.git/
  allowBrowse             0
}

errorlog \$VH_ROOT/logs/error.log {
  useServer               0
  logLevel                WARN
  rollingSize             10M
}

accesslog \$VH_ROOT/logs/access.log {
  useServer               0
  rollingSize             10M
  keepDays                10
}
VH
chown -R lsadm:lsadm "$LSWS/conf/vhosts/$D" 2>/dev/null || true

# 9. Register the vhost (once) and map both names on every listener (once)
if ! grep -q "^virtualhost $D " "$CONF"; then
cat >> "$CONF" <<EOF

virtualhost $D {
  vhRoot                  /home/$D
  configFile              \$SERVER_ROOT/conf/vhosts/\$VH_NAME/vhost.conf
  allowSymbolLink         1
  enableScript            1
  restrained              1
}
EOF
fi
if ! grep -qE "^\s*map\s+$D\s" "$CONF"; then
  awk -v m="  map                     $D $D, www.$D" '{print} /^listener[[:space:]].*\{/ {print m}' "$CONF" > /tmp/httpd_config.new
  cat /tmp/httpd_config.new > "$CONF"
fi
echo "Listener maps now:"; grep -nE "^listener|map .*$D" "$CONF"

# 10. Update command for later: "update-helloshikalbaha" pulls the newest code and upgrades the database
cat > /usr/local/bin/update-helloshikalbaha <<UPD
#!/bin/bash
set -euo pipefail
APP=$APP
git -C "\$APP" fetch --depth 1 origin "\$(git -C "\$APP" rev-parse --abbrev-ref HEAD)"
git -C "\$APP" reset -q --hard FETCH_HEAD
chown -R root:root "\$APP" && chown -R $APP_USER:$APP_USER "\$APP/storage"
chown root:$APP_USER "\$APP/config/config.php" && chmod 640 "\$APP/config/config.php"
$PHPBIN "\$APP/tools/migrate.php"
$LSWS/bin/lswsctrl restart >/dev/null
git -C "\$APP" log -1 --format='Now on: %h %s'
UPD
chmod 755 /usr/local/bin/update-helloshikalbaha

# 11. Check config, restart gracefully, test locally
$LSWS/bin/openlitespeed -t 2>&1 | tail -5 || true
$LSWS/bin/lswsctrl restart
sleep 3
t() { printf "%-34s %s\n" "$1" "$(curl -sk -o /dev/null -w '%{http_code}' --resolve $D:443:127.0.0.1 "https://$D$1" || echo 'no answer')"; }
echo "Local test (want 200, 200, 200, 200, 302 or 303, and 403 or 404 for .git):"
t /; t /mosques.html; t /styles.css; t /api/problems; t /admin; t /.git/config
printf "%-34s %s\n" "http://www.$D/" "$(curl -s -o /dev/null -w '%{http_code}' -H "Host: www.$D" http://127.0.0.1/ || echo 'no answer')"

echo
echo "Done. Create the first admin at https://$D/admin/setup"
echo "Setup code: $SETUP_TOKEN"
echo "Later updates: run update-helloshikalbaha"
echo "Rollback if needed: cp /root/httpd_config.conf.bak-$TS $CONF && $LSWS/bin/lswsctrl restart"
