<?php
/**
 * Google Business Profile reviews via the Places API (New).
 *
 * - Fetched server-side so the API key never reaches the browser.
 * - Cached in storage/google-reviews.json; a stale cache is served instantly and
 *   refreshed after the response is sent, so page speed is never affected.
 * - Returns null when not configured / never fetched — the page then shows the
 *   fallback reviews from data.php.
 * Note: Google returns at most 5 reviews per place ("most relevant").
 */
declare(strict_types=1);
defined("ROOT_PATH") or exit;

function google_reviews(): ?array
{
    global $CONFIG;
    $g = $CONFIG['google'] ?? [];
    if (empty($g['api_key']) || empty($g['place_id'])) {
        return null;
    }

    $file = ROOT_PATH . '/storage/google-reviews.json';
    $ttl  = max(1, (int) ($g['cache_hours'] ?? 12)) * 3600;
    $cached = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
    $fresh  = $cached && (time() - (int) ($cached['fetched_at'] ?? 0) < $ttl);

    if ($fresh) {
        return google_reviews_shape($cached, $g);
    }
    if ($cached) {
        // Serve stale now, refresh once the page has been sent.
        register_shutdown_function(static function () use ($g, $file) {
            if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
            google_reviews_fetch($g, $file);
        });
        return google_reviews_shape($cached, $g);
    }
    $data = google_reviews_fetch($g, $file);
    return $data ? google_reviews_shape($data, $g) : null;
}

/** Call the API and write the cache. Returns the raw payload or null. */
function google_reviews_fetch(array $g, string $file): ?array
{
    $url = 'https://places.googleapis.com/v1/places/' . rawurlencode($g['place_id']) . '?languageCode=en';
    $headers = [
        'X-Goog-Api-Key: ' . $g['api_key'],
        'X-Goog-FieldMask: displayName,rating,userRatingCount,reviews,googleMapsUri',
    ];

    $body = null;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HTTPHEADER => $headers, CURLOPT_TIMEOUT => 4, CURLOPT_CONNECTTIMEOUT => 3]);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code !== 200) $body = null;
    } else {
        $ctx = stream_context_create(['http' => ['header' => implode("\r\n", $headers), 'timeout' => 4, 'ignore_errors' => false]]);
        $body = @file_get_contents($url, false, $ctx) ?: null;
    }

    $data = $body ? json_decode($body, true) : null;
    if (!is_array($data) || !isset($data['rating'])) {
        error_log('[AM99 reviews] Places API request failed');
        // Touch the cache so a failing key doesn't trigger a request on every page view.
        if (is_file($file)) @touch($file);
        return null;
    }
    $data['fetched_at'] = time();
    $dir = dirname($file);
    if (!is_dir($dir)) @mkdir($dir, 0750, true);
    @file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
    return $data;
}

/** Normalise the API payload for templates. */
function google_reviews_shape(array $d, array $g): array
{
    $min = (int) ($g['min_rating'] ?? 0);
    $reviews = [];
    foreach ($d['reviews'] ?? [] as $r) {
        $rating = (int) ($r['rating'] ?? 0);
        $text = trim((string) ($r['text']['text'] ?? $r['originalText']['text'] ?? ''));
        if ($rating < $min || $text === '') continue;
        $reviews[] = [
            'rating' => $rating,
            'text'   => $text,
            'name'   => (string) ($r['authorAttribution']['displayName'] ?? 'Google user'),
            'photo'  => (string) ($r['authorAttribution']['photoUri'] ?? ''),
            'author_url' => (string) ($r['authorAttribution']['uri'] ?? ''),
            'when'   => (string) ($r['relativePublishTimeDescription'] ?? ''),
            'url'    => (string) ($r['googleMapsUri'] ?? ''),
        ];
    }
    $pid = rawurlencode($g['place_id']);
    return [
        'rating'    => round((float) ($d['rating'] ?? 0), 1),
        'count'     => (int) ($d['userRatingCount'] ?? 0),
        'reviews'   => $reviews,
        'maps_url'  => (string) ($d['googleMapsUri'] ?? ('https://search.google.com/local/reviews?placeid=' . $pid)),
        'write_url' => 'https://search.google.com/local/writereview?placeid=' . $pid,
    ];
}

/** Star row markup for a 0–5 rating (rounded to nearest whole star). */
function stars(float $rating, string $class = 'h-4 w-4'): string
{
    $full = (int) round($rating);
    $out = '<span class="inline-flex" role="img" aria-label="' . e(number_format($rating, 1)) . ' out of 5 stars">';
    for ($i = 1; $i <= 5; $i++) {
        $out .= icon('star', $class . ($i <= $full ? ' text-gold-600' : ' text-ink/15'));
    }
    return $out . '</span>';
}
