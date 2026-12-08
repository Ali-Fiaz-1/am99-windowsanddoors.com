<?php
/**
 * Contact / quote form handler.
 * Stores enquiries in MySQL (table `enquiries`, see database/schema.sql).
 * If the database is unreachable the enquiry is appended to storage/enquiries.log
 * so no lead is lost. Responds with JSON for fetch() and redirects for plain form posts.
 */
declare(strict_types=1);

require dirname(__DIR__) . '/includes/config.php';

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

function respond(bool $ok, string $message, int $code = 200): never
{
    global $wantsJson;
    if ($wantsJson) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message]);
    } else {
        $ret = (string) ($_POST['return'] ?? '/');
        if (!preg_match('#^/[A-Za-z0-9/_-]*$#', $ret) || str_contains($ret, '//')) $ret = url('') ?: '/';
        $back = $ret . ($ok ? '?sent=1' : '?error=1') . '#contact';
        header('Location: ' . $back, true, 303);
    }
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(false, 'Method not allowed.', 405);
}

// CSRF
if (!csrf_valid((string) ($_POST['csrf'] ?? ''))) {
    respond(false, 'Your session has expired. Please refresh the page and try again.', 419);
}

// Honeypot — bots fill hidden fields; pretend success.
if (!empty($_POST['website'])) {
    respond(true, 'Thank you — your request has been received.');
}

// Simple per-visitor rate limit (by IP): 1 submission per 30 seconds.
$rateFile = ROOT_PATH . '/storage/rate-' . sha1((string) ($_SERVER['REMOTE_ADDR'] ?? '')) . '.stamp';
if (is_file($rateFile) && time() - (int) @filemtime($rateFile) < 30) {
    respond(false, 'Please wait a moment before sending another request.', 429);
}

$clean = static fn($v, int $max) => mb_substr(trim(strip_tags((string) $v)), 0, $max);

$name    = $clean($_POST['name'] ?? '', 120);
$phone   = $clean($_POST['phone'] ?? '', 30);
$email   = $clean($_POST['email'] ?? '', 160);
$service = $clean($_POST['service'] ?? '', 120);
$message = $clean($_POST['message'] ?? '', 3000);
$source  = $clean($_POST['source'] ?? 'website', 40);

$errors = [];
if (mb_strlen($name) < 2) $errors[] = 'name';
if (!preg_match('/^[+\d][\d\s\-()]{6,}$/', $phone)) $errors[] = 'phone';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'email';

// Only accept services from our own list.
$allowed = [];
foreach ($SERVICES as $svc) {
    foreach ($svc['items'] as [$label]) $allowed[] = $label;
}
if ($service !== '' && !in_array($service, $allowed, true)) $service = '';

if ($errors) {
    respond(false, 'Please check the highlighted fields: ' . implode(', ', $errors) . '.', 422);
}

$row = [
    'name' => $name, 'phone' => $phone, 'email' => $email ?: null, 'service' => $service ?: null,
    'message' => $message ?: null, 'source' => $source,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
    'user_agent' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
];

$stored = false;
try {
    $db = $CONFIG['db'];
    $dsn = sprintf('%s:host=%s;port=%d;dbname=%s;charset=%s', $db['driver'], $db['host'], $db['port'], $db['name'], $db['charset']);
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 3,
    ]);
    $stmt = $pdo->prepare('INSERT INTO enquiries (name, phone, email, service, message, source, ip, user_agent)
                           VALUES (:name, :phone, :email, :service, :message, :source, :ip, :user_agent)');
    $stmt->execute($row);
    $stored = true;
} catch (Throwable $e) {
    error_log('[AM99 contact] DB error: ' . $e->getMessage());
}

if (!$stored) {
    $dir = ROOT_PATH . '/storage';
    if (!is_dir($dir)) @mkdir($dir, 0750, true);
    $stored = (bool) @file_put_contents($dir . '/enquiries.log', json_encode($row + ['at' => date('c')], JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
}

// Optional email notification.
if (!empty($CONFIG['notify_email'])) {
    $body = "New quote request from the website\n\n"
        . "Name: {$name}\nPhone: {$phone}\nEmail: " . ($email ?: '-') . "\nService: " . ($service ?: '-') . "\n\n" . ($message ?: '(no message)') . "\n";
    $headers = 'From: ' . $CONFIG['mail_from'] . "\r\n" . ($email ? 'Reply-To: ' . $email . "\r\n" : '') . 'Content-Type: text/plain; charset=utf-8';
    @mail($CONFIG['notify_email'], 'New quote request — ' . $name, $body, $headers);
}

if (!$stored) {
    respond(false, 'Sorry, we could not save your request. Please call us on ' . $SITE['phone'] . '.', 500);
}

@touch($rateFile);
foreach (glob(ROOT_PATH . '/storage/rate-*.stamp') ?: [] as $old) {   // tidy up stale stamps
    if (time() - (int) @filemtime($old) > 3600) @unlink($old);
}
respond(true, 'Thank you — your request has been received. Our team will call you back shortly.');
