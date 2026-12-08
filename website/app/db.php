<?php
declare(strict_types=1);
defined('ROOT_PATH') or exit;

/** Shared PDO connection built from $CONFIG['db']. Throws if the database is unreachable. */
function db(): PDO
{
    global $CONFIG;
    static $pdo = null;
    if ($pdo === null) {
        $c = $CONFIG['db'];
        $pdo = new PDO(
            sprintf('%s:host=%s;port=%d;dbname=%s;charset=%s', $c['driver'], $c['host'], $c['port'], $c['name'], $c['charset']),
            $c['user'],
            $c['pass'],
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_TIMEOUT            => 3,
            ]
        );
    }
    return $pdo;
}

function log_activity(string $action, ?string $detail = null): void
{
    db()->prepare('INSERT INTO activity (action, detail, ip) VALUES (?, ?, ?)')
        ->execute([$action, $detail, $_SERVER['REMOTE_ADDR'] ?? null]);
}
