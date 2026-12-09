<?php
/**
 * Suggestions: rule-based checks (no paid service). They only advise; nothing here changes content.
 * Each suggestion: id, priority (1 High, 2 Medium, 3 Low), page, problem, why, fix (dashboard address), fixLabel.
 * Text checks (word count, first paragraph, orphan pages, broken links) use the last Link report.
 */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const LOCAL_CHECKLIST = [
    'gbp'       => 'Claim and verify your Google Business Profile',
    'nap'       => 'Use exactly the same name, address and phone number everywhere (website, Google, Facebook, directories)',
    'categories'=> 'Choose the right main and extra categories on Google Business Profile',
    'photos'    => 'Add real photos of your work and your team to Google Business Profile',
    'reviews'   => 'Ask happy clients for Google reviews (never buy or invent them)',
    'citations' => 'List the business in the main Lahore and Pakistan directories',
    'console'   => 'Add the website to Google Search Console and submit /sitemap.xml',
];

function suggest_state(string $key): array
{
    $row = stored($key);
    return $row && $row['v'] !== null ? (json_decode($row['v'], true) ?: []) : [];
}

function suggest_dismiss(string $id, bool $on): void
{
    $d = array_flip(suggest_state('suggest_dismissed'));
    if ($on) $d[$id] = true; else unset($d[$id]);
    collection_save('suggest_dismissed', $d ? array_slice(array_keys($d), -500) : null);
}

function suggest_tick(string $id, bool $on): void
{
    if (!isset(LOCAL_CHECKLIST[$id])) return;
    $d = array_flip(suggest_state('local_checklist'));
    if ($on) $d[$id] = true; else unset($d[$id]);
    collection_save('local_checklist', $d ? array_keys($d) : null);
}

/** All current suggestions, High first. */
function suggest_all(): array
{
    global $SITE, $SEO;
    $out = [];
    $add = function (string $check, int $prio, string $page, string $problem, string $why, string $fix, string $fixLabel = 'Fix') use (&$out) {
        $out[] = ['id' => substr(sha1($check . '|' . $page . '|' . $problem), 0, 16), 'prio' => $prio, 'page' => $page, 'problem' => $problem, 'why' => $why, 'fix' => $fix, 'fixLabel' => $fixLabel];
    };
    $pages = db()->query("SELECT id, path, url_path, type, h1, seo_title, meta_desc, focus_keyword, noindex, updated_at FROM pages WHERE status = 'published' ORDER BY path")->fetchAll();
    $report = link_report_load();
    $info = $report['info'] ?? [];
    $edit = fn(array $p) => 'pages/' . $p['id'];
    $label = fn(array $p) => ($p['h1'] ?: '/' . ($p['url_path'] ?? $p['path'])) . ' (/' . ($p['url_path'] ?? $p['path']) . ')';
    $dupes = ['seo_title' => [], 'meta_desc' => [], 'h1' => []];
    foreach ($pages as $p) foreach ($dupes as $f => $_) if ($p[$f] !== '') $dupes[$f][mb_strtolower($p[$f])][] = $p['id'];
    $names = ['seo_title' => 'SEO title', 'meta_desc' => 'meta description', 'h1' => 'H1'];

    // 1. Missing or duplicate title, description, H1
    foreach ($pages as $p) {
        $a = $label($p);
        foreach ($names as $f => $n) {
            if ($p[$f] === '') $add('missing', 1, $a, "The $n is empty.", 'Google and visitors see this first. Without it Google makes up its own.', $edit($p));
            elseif (count($dupes[$f][mb_strtolower($p[$f])]) > 1) $add('dupe', 1, $a, "The $n is the same as on another page.", 'Pages that look the same in search results compete with each other.', $edit($p));
        }
        // 2. Lengths
        $t = mb_strlen($p['seo_title']);
        $d = mb_strlen($p['meta_desc']);
        if ($t > 60) $add('title-long', 2, $a, "The SEO title is $t characters (60 fits in Google).", 'The end of a long title is cut off in search results.', $edit($p));
        if ($d > 160) $add('desc-long', 2, $a, "The meta description is $d characters (160 fits).", 'The end is cut off in search results.', $edit($p));
        elseif ($d >= 150 && !preg_match('/[.!?]$/u', $p['meta_desc'])) $add('desc-cut', 2, $a, "The meta description is $d characters and does not end like a sentence.", 'It may have been cut off in the middle. Check it reads as a complete sentence.', $edit($p));
        elseif ($d > 0 && $d < 110) $add('desc-short', 2, $a, "The meta description is only $d characters (aim for 110 to 160).", 'A short description wastes space that could persuade people to click.', $edit($p));
        // 6. Focus keyword
        $kw = mb_strtolower(trim($p['focus_keyword']));
        if ($kw !== '') {
            $first = mb_strtolower($info[$p['url_path'] ?? $p['path']][1] ?? '');
            $slug = str_replace('-', ' ', strtolower($p['url_path'] ?? $p['path']));
            foreach (['SEO title' => mb_strtolower($p['seo_title']), 'H1' => mb_strtolower($p['h1']), 'address' => $slug] as $where => $text) {
                if (!str_contains($text, $kw)) $add('kw', 2, $a, "The focus keyword “{$p['focus_keyword']}” is not in the $where.", 'Pages rank best when the main phrase appears in the title, heading, first paragraph and address.', $edit($p));
            }
            if ($first !== '' && !str_contains($first, $kw)) $add('kw', 2, $a, "The focus keyword “{$p['focus_keyword']}” is not in the first paragraph.", 'Pages rank best when the main phrase appears in the title, heading, first paragraph and address.', $edit($p));
        }
        // 9. Thin pages
        $words = $info[$p['url_path'] ?? $p['path']][0] ?? null;
        if ($words !== null && $words < 600 && !$p['noindex']) $add('thin', 2, $a, "The page has about $words words (aim for at least 600).", 'Short pages rarely rank for competitive searches.', $edit($p));
        // 10. Old pages
        if (strtotime($p['updated_at']) < strtotime('-6 months')) $add('old', 3, $a, 'This page has not been updated for over 6 months.', 'Fresh pages tell Google and visitors the business is active.', $edit($p));
    }
    // 7. Same focus keyword on two pages
    $kws = [];
    foreach ($pages as $p) if (trim($p['focus_keyword']) !== '') $kws[mb_strtolower(trim($p['focus_keyword']))][] = $p;
    foreach ($kws as $kw => $list) if (count($list) > 1) foreach ($list as $p) $add('kw-dupe', 2, $label($p), "Another page uses the same focus keyword “$kw”.", 'Two pages aiming at one phrase compete with each other. Give each page its own.', $edit($p));

    // Area pages that copy each other
    foreach (area_pages() as $a) {
        [$same, $with] = area_most_similar($a['text'], $a['id']);
        if ($same >= 0.4) $add('area-copy', 2, $a['name'] . ' (/' . $a['path'] . ')', 'About ' . round($same * 100) . "% of the text matches the page for $with.", 'Location pages copied with only the place name changed can hurt rankings.', 'pages/' . $a['id']);
    }

    // 3 and 5. Links
    if ($report === null) {
        $add('links-run', 3, 'Whole website', 'The link check has not been run yet.', 'It finds broken links, redirect chains and pages nobody links to, and it also unlocks the word-count and keyword checks.', 'links', 'Run it');
    } else {
        foreach ($report['broken'] as $b) $add('broken', 1, $b['to'], 'Broken link (' . ($b['status'] ?: 'no answer') . ') found on ' . implode(', ', $b['from']) . '.', 'Visitors reach an error page and Google sees a poorly kept site.', 'links');
        foreach ($report['redirected'] as $b) $add($b['chain'] ? 'chain' : 'redirected-link', 1, $b['to'], ($b['chain'] ? 'Link to a redirect that redirects again' : 'Link to a redirected address') . ' (found on ' . implode(', ', $b['from']) . ').', 'Each extra step slows the visitor and weakens the link. Link straight to the new address.', 'links');
        foreach ($report['orphans'] as $o) $add('orphan', 1, $o['name'] . ' (' . $o['page'] . ')', 'No other page links to this page.', 'Google finds pages by following links. A page nobody links to may never rank.', 'links');
    }

    // 4. Images
    foreach (media_list() as $m) {
        if ($m['alt'] === '') $add('alt', 2, $m['name'], 'This picture has no alt text.', 'Alt text helps people using screen readers and helps Google understand the picture.', 'media?show=missing');
        if ($m['kb'] > 400) $add('big-image', 2, $m['name'], 'This picture is large (' . $m['kb'] . ' KB).', 'Big pictures slow the page down, especially on phones.', 'media');
    }

    // 10. Blog freshness
    $latest = '';
    foreach (builtin('POSTS') as $p) $latest = max($latest, $p['iso']);
    foreach (db()->query("SELECT path, body FROM pages WHERE type = 'post' AND status = 'published'") as $r) {
        $m = post_meta($r['path'], json_decode($r['body'] ?? '', true) ?: []);
        $latest = max($latest, $m['iso'] ?? '');
    }
    if ($latest === '' || strtotime($latest) < strtotime('-30 days')) $add('blog-old', 3, 'Blog', $latest === '' ? 'There are no blog posts.' : 'The newest blog post is from ' . date('j M Y', strtotime($latest)) . '.', 'Regular posts give Google new pages to show and visitors a reason to return.', 'blog', 'Write a post');

    // 12. Whole-site
    if (!empty($SEO['discourage'])) $add('blocked', 1, 'Whole website', 'The website is set to ask search engines not to list it.', 'While this is on, the site will not appear on Google. Turn it off when the site is ready.', 'seo');
    if (($SEO['google_verify'] ?? '') === '') $add('console', 1, 'Whole website', 'No Google Search Console code is saved.', 'Search Console shows how Google sees the site and lets you send it the sitemap.', 'seo');
    if ($SITE['ga4'] === '' && $SITE['gtm'] === '') $add('analytics', 1, 'Whole website', 'No Google Analytics or Tag Manager ID is saved.', 'Without it you cannot see how many people visit or where they come from.', 'settings');
    $privacy = false;
    foreach ($pages as $p) if (str_contains($p['path'], 'privacy')) $privacy = true;
    if (!$privacy) $add('privacy', 1, 'Whole website', 'There is no privacy policy page.', 'The contact form collects names and phone numbers, so visitors should be told how they are used.', 'pages', 'Create it');

    $hidden = array_flip(suggest_state('suggest_dismissed'));
    foreach ($out as $i => $s) $out[$i]['dismissed'] = isset($hidden[$s['id']]);
    usort($out, fn($a, $b) => [$a['dismissed'], $a['prio']] <=> [$b['dismissed'], $b['prio']]);
    return $out;
}
