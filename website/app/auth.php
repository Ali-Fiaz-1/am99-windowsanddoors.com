<?php
/** Single-admin authentication: session, CSRF, lockout. */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const ADMIN_IDLE_SECONDS = 3600;
const LOGIN_MAX_TRIES    = 5;
const LOGIN_LOCK_SECONDS = 900;

function admin_session_start(): void
{
    $dir = ROOT_PATH . '/storage/sessions';   // own folder, so other sites' cleanup cannot affect it
    if (!is_dir($dir)) mkdir($dir, 0700, true);
    session_save_path($dir);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', (string) ADMIN_IDLE_SECONDS);
    ini_set('session.gc_probability', '1');
    ini_set('session.gc_divisor', '100');
    session_name('am99_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_URL . '/admin',
        'secure'   => true,                   // browsers also accept this on http://localhost
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function admin_csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function admin_csrf_ok(): bool
{
    $sent = $_POST['csrf'] ?? '';
    return is_string($sent) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $sent);
}

/** The signed-in username, or null. Checked on every request, server side. */
function admin_user(): ?string
{
    if (empty($_SESSION['admin'])) return null;
    $row = db()->query('SELECT username, password_hash FROM admin_user WHERE id = 1')->fetch();
    // Signed out when idle too long, or when the account was replaced / password reset.
    if (!$row
        || time() - (int) ($_SESSION['seen'] ?? 0) > ADMIN_IDLE_SECONDS
        || !hash_equals((string) $_SESSION['admin'], hash('sha256', $row['password_hash']))) {
        admin_logout();
        return null;
    }
    $_SESSION['seen'] = time();
    return $row['username'];
}

/**
 * Count this attempt before checking the password (so parallel requests cannot slip past).
 * Returns false when either the IP or the username is locked.
 */
function login_reserve(array $keys): bool
{
    $pdo = db();
    $now = time();
    $allowed = true;
    $pdo->beginTransaction();
    foreach ($keys as $k) {
        $pdo->prepare('INSERT IGNORE INTO login_attempts (k) VALUES (?)')->execute([$k]);
        $q = $pdo->prepare('SELECT tries, last_try, locked_until FROM login_attempts WHERE k = ? FOR UPDATE');
        $q->execute([$k]);
        $r = $q->fetch();
        if ((int) $r['locked_until'] > $now) { $allowed = false; continue; }
        $tries = ($now - (int) $r['last_try'] > LOGIN_LOCK_SECONDS || (int) $r['locked_until'] > 0) ? 1 : (int) $r['tries'] + 1;
        $lock  = $tries >= LOGIN_MAX_TRIES ? $now + LOGIN_LOCK_SECONDS : 0;   // this try is still checked
        $pdo->prepare('UPDATE login_attempts SET tries = ?, last_try = ?, locked_until = ? WHERE k = ?')
            ->execute([$tries, $now, $lock, $k]);
    }
    $pdo->commit();
    return $allowed;
}

/** Returns null on success, otherwise the message to show. */
function admin_login(string $username, string $password): ?string
{
    $keys = [
        hash('sha256', 'ip:' . ($_SERVER['REMOTE_ADDR'] ?? '')),
        hash('sha256', 'user:' . mb_strtolower($username)),
    ];
    sort($keys);   // fixed lock order avoids deadlocks
    $locked = 'Too many wrong attempts. Try again in 15 minutes.';
    if (!login_reserve($keys)) return $locked;

    $row = db()->query('SELECT username, password_hash FROM admin_user WHERE id = 1')->fetch();
    // Always verify against some hash so a wrong username takes as long as a wrong password.
    $dummy = '$argon2id$v=19$m=65536,t=4,p=1$c29tZXNhbHRzb21lc2FsdA$GpZ3sK/oH9p9VIiV56H3k5c5H2z0yXH8pZ1h0m5Cq3E';
    $passOk = password_verify($password, $row['password_hash'] ?? $dummy);
    $userOk = $row && hash_equals(mb_strtolower($row['username']), mb_strtolower($username));
    if (!$passOk || !$userOk) {
        log_activity('login failed');
        return 'Wrong username or password.';
    }

    $del = db()->prepare('DELETE FROM login_attempts WHERE k IN (?, ?)');
    $del->execute($keys);
    session_regenerate_id(true);
    $_SESSION = ['admin' => hash('sha256', $row['password_hash']), 'seen' => time()];
    log_activity('signed in');
    return null;
}

function admin_logout(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}
