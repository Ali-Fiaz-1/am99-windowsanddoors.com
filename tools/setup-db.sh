#!/usr/bin/env bash
# AM99 — one-time database + email setup. Run on the server:
#   ssh -t pexdel "bash ~/domains/dear-lawngreen-pigeon-65.hostingersite.com/setup-db.sh"
# It asks for the MySQL details you created in hPanel, tests them, creates the `enquiries`
# table, and writes includes/config.local.php (readable only by your account).
# The password is typed here and never stored anywhere except that config file.
set -euo pipefail

SITE="$HOME/domains/dear-lawngreen-pigeon-65.hostingersite.com/public_html"
SCHEMA="$SITE/database/schema.sql"
CONF="$SITE/includes/config.local.php"

[ -f "$SCHEMA" ] || { echo "Cannot find $SCHEMA — is the site uploaded?"; exit 1; }

echo
echo "AM99 enquiry database setup"
echo "---------------------------"
read -rp  "Database name (e.g. u705161774_am99):  " DB_NAME
read -rp  "Database user:                         " DB_USER
read -rsp "Database password (hidden):           " DB_PASS; echo
read -rp  "Email to notify on new enquiries (blank = none): " NOTIFY

echo
echo "Testing connection..."
if ! MYSQL_PWD="$DB_PASS" mysql -h localhost -u "$DB_USER" "$DB_NAME" -e "SELECT 1" >/dev/null 2>&1; then
  echo "FAILED: could not connect. Check the name, user and password in hPanel > Databases > Management."
  exit 1
fi
echo "Connection OK."

echo "Creating the enquiries table..."
# hPanel databases already exist and have prefixed names, so skip the CREATE DATABASE / USE lines.
sed -e '/^CREATE DATABASE/d' -e '/^USE /d' "$SCHEMA" | MYSQL_PWD="$DB_PASS" mysql -h localhost -u "$DB_USER" "$DB_NAME"
ROWS=$(MYSQL_PWD="$DB_PASS" mysql -N -h localhost -u "$DB_USER" "$DB_NAME" -e "SELECT COUNT(*) FROM enquiries")
echo "Table ready (rows currently: $ROWS)."

echo "Writing settings..."
export DB_NAME DB_USER DB_PASS NOTIFY
php -r '
$cfg = [
  "base_url" => "",
  "db" => ["host" => "localhost", "name" => getenv("DB_NAME"), "user" => getenv("DB_USER"), "pass" => getenv("DB_PASS")],
  "notify_email" => trim((string) getenv("NOTIFY")),
];
$out = "<?php\n// Server-only settings. Not part of the website zip. Do not share.\nreturn " . var_export($cfg, true) . ";\n";
file_put_contents(getenv("HOME") . "/domains/dear-lawngreen-pigeon-65.hostingersite.com/public_html/includes/config.local.php", $out);
'
chmod 600 "$CONF"
unset DB_PASS
echo
echo "Done. New enquiries will now be saved to MySQL"
[ -n "$NOTIFY" ] && echo "and emailed to: $NOTIFY"
echo "You can close this window."
