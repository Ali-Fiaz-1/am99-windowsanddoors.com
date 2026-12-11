<?php
/**
 * AM99 Windows & Doors — site configuration.
 * Put server-specific values (DB password, base URL) in config.local.php,
 * which overrides anything below and must not be committed or shared.
 */

declare(strict_types=1);

// No PHP session on purpose: a session cookie makes every page "no-store" and uncacheable.
// The contact form uses a stateless signed token instead (see csrf_token() / csrf_valid()).

$CONFIG = [
    // '' when the site sits at the domain root; '/subfolder' otherwise.
    'base_url' => '',
    'env'      => 'production',

    'db' => [
        'driver'   => 'mysql',
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'name'     => 'am99_site',
        'user'     => 'root',
        'pass'     => '',
        'charset'  => 'utf8mb4',
    ],

    // Google Business Profile reviews (Places API — New). Fill both in config.local.php.
    // place_id: find it at https://developers.google.com/maps/documentation/places/web-service/place-id
    'google' => [
        'api_key'     => '',
        'place_id'    => '',
        'cache_hours' => 12,
        'min_rating'  => 0,   // e.g. 4 to show only 4★ and 5★ reviews
    ],

    // Where new enquiries are emailed (leave empty to only store them).
    'notify_email' => '',
    'mail_from'    => 'no-reply@am99-windowsanddoors.com',
];

if (is_file(__DIR__ . '/config.local.php')) {
    $local = require __DIR__ . '/config.local.php';
    if (is_array($local)) {
        $CONFIG = array_replace_recursive($CONFIG, $local);
    }
}

define('BASE_URL', rtrim((string) $CONFIG['base_url'], '/'));
define('ROOT_PATH', dirname(__DIR__));

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/published.php';
require_once __DIR__ . '/texts.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/collections.php';
apply_collections();
published_add_services($SERVICES);
published_add_posts($POSTS);
require_once __DIR__ . '/google_reviews.php';
