<?php
/**
 * Create or replace the ONE dashboard account (also how a lost password is reset).
 * Command line only, kept outside the public folder.
 *
 *   Your PC:  php tools/set-admin.php
 *   Server:   ssh -t pexdel "php ~/domains/<this-site>/set-admin.php"   (upload it beside public_html)
 */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$root = null;
foreach ([$argv[1] ?? '', __DIR__ . '/../website', __DIR__ . '/public_html'] as $dir) {
    if ($dir !== '' && is_file($dir . '/includes/config.php')) { $root = realpath($dir); break; }
}
if ($root === null) { fwrite(STDERR, "Cannot find the website folder. Pass it as the first argument.\n"); exit(1); }

require $root . '/includes/config.php';
require $root . '/app/db.php';

$tty = stream_isatty(STDIN);   // must be checked before anything is read

function ask(string $label, bool $hidden = false): string
{
    echo $label;
    global $tty;
    if (!$hidden || !$tty) return rtrim((string) fgets(STDIN), "\r\n");
    if (PHP_OS_FAMILY !== 'Windows' && !function_exists('shell_exec')) {
        // Some hosts switch shell_exec off, so the typing cannot be hidden. Say so rather than fail.
        echo '(this server cannot hide typing; clear the screen afterwards) ';
        return rtrim((string) fgets(STDIN), "\r\n");
    }
    if (PHP_OS_FAMILY === 'Windows') {
        $v = shell_exec('powershell -NoProfile -Command "$s = Read-Host -AsSecureString; [Net.NetworkCredential]::new(\'\', $s).Password"');
        return rtrim((string) $v, "\r\n");
    }
    shell_exec('stty -echo');
    $v = rtrim((string) fgets(STDIN), "\r\n");
    shell_exec('stty echo');
    echo "\n";
    return $v;
}

try {
    $pdo = db();
} catch (PDOException $e) {
    fwrite(STDERR, "Cannot connect to the database. Check includes/config.local.php and that MySQL is running.\n");
    exit(1);
}

$username = trim(ask('Username: '));
if (mb_strlen($username) < 3 || mb_strlen($username) > 60) { fwrite(STDERR, "Username must be 3 to 60 characters.\n"); exit(1); }
$password = ask('Password (at least 12 characters, hidden): ', true);
if (mb_strlen($password) < 12) { fwrite(STDERR, "Password must be at least 12 characters.\n"); exit(1); }
if ($password !== ask('Repeat password: ', true)) { fwrite(STDERR, "The passwords do not match.\n"); exit(1); }

$sql = preg_replace('/^\s*--.*$/m', '', (string) file_get_contents($root . '/database/admin.sql'));
foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) $pdo->exec($statement);

$algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
$pdo->prepare('REPLACE INTO admin_user (id, username, password_hash, updated_at) VALUES (1, ?, ?, NOW())')
    ->execute([$username, password_hash($password, $algo)]);
$pdo->exec('DELETE FROM login_attempts');   // a reset also lifts any lockout
log_activity('account set from command line');

echo "Done. Sign in at /admin with the new username and password.\n";
