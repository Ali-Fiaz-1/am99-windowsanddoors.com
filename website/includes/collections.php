<?php
/**
 * Shared content (settings, menus, lists) that the dashboard can replace.
 * The built-in values stay in data.php; a published value of the same key takes its place.
 */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const ICON_CHOICES = ['design', 'fabric', 'install', 'support', 'check', 'clock', 'pin', 'phone'];

/**
 * key => [screen, label, variable, shape, columns]
 * shape: 'map' (one set of fields), 'rows' (list of rows), 'values' (list of single strings)
 * columns: field => [label, type]. type: text, long, number, check, tags, icon, image, images, cats
 */
function collections(): array
{
    return [
        'site' => ['settings', 'Company details', 'SITE', 'map', [
            'name' => ['Company name', 'text'], 'tagline' => ['Footer line', 'long'], 'address' => ['Address', 'long'],
            'hours' => ['Opening hours (shown text)', 'text'], 'phone' => ['Phone (shown)', 'text'],
            'phone_href' => ['Phone link (tel:+92…)', 'text'], 'whatsapp' => ['WhatsApp link (https://wa.me/…)', 'text'],
            'email' => ['Email (optional)', 'text'], 'facebook' => ['Facebook address', 'text'], 'instagram' => ['Instagram address', 'text'],
            'map_link' => ['Google Maps link', 'text'], 'map_embed' => ['Google Maps embed address', 'text'],
            'ga4' => ['Google Analytics 4 ID (G-…)', 'text'], 'gtm' => ['Google Tag Manager ID (GTM-…)', 'text'],
        ]],
        'seo' => ['seo', 'Search engines and sharing', 'SEO', 'map', [
            'discourage' => ['Ask search engines not to list the website (use while it is being built; turns off Google)', 'check'],
            'title_suffix' => ['Ending added to page titles, e.g. | AM99 Windows & Doors (empty = titles stay as they are)', 'text'],
            'default_desc' => ['Description for pages that have none', 'long'],
            'default_share' => ['Picture shown when a page is shared (when a page has no picture of its own)', 'image'],
            'google_verify' => ['Google Search Console code (only the code, not the whole tag)', 'text'],
            'bing_verify' => ['Bing Webmaster code', 'text'],
            'robots_extra' => ['Extra robots.txt lines (User-agent, Allow, Disallow). /admin and /api are always blocked.', 'lines'],
        ]],
        'nav' => ['menus', 'Header menu', 'NAV', 'rows', ['0' => ['Label', 'text'], '1' => ['Address (e.g. about-us/)', 'text'], 'mega' => ['Opens the services menu', 'check']]],
        'footer' => ['menus', 'Footer “Quick Links”', 'FOOTER_LINKS', 'rows', ['0' => ['Label', 'text'], '1' => ['Address', 'text']]],
        'why' => ['blocks', 'Why choose us cards', 'WHY', 'rows', ['0' => ['Icon', 'icon'], '1' => ['Title', 'text'], '2' => ['Text', 'long']]],
        'process' => ['blocks', 'Process steps', 'PROCESS', 'rows', ['0' => ['Number', 'text'], '1' => ['Title', 'text'], '2' => ['Text', 'long']]],
        'stats' => ['blocks', 'Counters (only real figures)', 'STATS', 'rows', ['0' => ['Number', 'number'], '1' => ['After the number', 'text'], '2' => ['Label', 'text']]],
        'about_points' => ['blocks', 'Home “About” points', 'ABOUT_POINTS', 'values', ['0' => ['Point', 'text']]],
        'ticker' => ['blocks', 'Moving service names', 'TICKER', 'values', ['0' => ['Name', 'text']]],
        'brands' => ['blocks', 'uPVC profile brands', 'BRANDS', 'rows', ['key' => ['Logo file name', 'text'], 'name' => ['Brand', 'text'], 'country' => ['Country', 'text'], 'code' => ['Flag code (DE, BE, TR, IT, CN)', 'text']]],
        'hardware' => ['blocks', 'Hardware brands', 'HARDWARE', 'rows', ['key' => ['Logo file name', 'text'], 'name' => ['Brand', 'text'], 'country' => ['Country', 'text'], 'code' => ['Flag code', 'text']]],
        'faqs' => ['faqs', 'Home page and FAQs page (“Glass, Windows & Doors”)', 'FAQS', 'rows', ['0' => ['Question', 'text'], '1' => ['Answer', 'long']]],
        'faq_more' => ['faqs', 'Questions placed on other pages', 'FAQ_MORE', 'rows', ['0' => ['Question', 'text'], '1' => ['Answer', 'long'], '2' => ['Pages to show it on (page addresses such as about-us/ or windows-and-doors/, separated by commas)', 'tags']]],
        'faq_page' => ['faqs', 'FAQs page (“General”)', 'FAQ_PAGE', 'rows', ['0' => ['Question', 'text'], '1' => ['Answer', 'long']]],
        'reviews' => ['testimonials', 'Testimonials', 'REVIEWS', 'rows', ['0' => ['What they said', 'long'], '1' => ['Name', 'text'], '2' => ['Role / place', 'text'], '3' => ['Real client, permission received', 'check']]],
        'projects' => ['projects', 'Projects page', 'PROJECT_LIST', 'rows', ['0' => ['Title', 'text'], '1' => ['Type (Residential, Commercial)', 'text'], '2' => ['Service groups', 'cats'], '3' => ['Photos (first is the cover)', 'images'], '4' => ['Alt text', 'text'], '5' => ['Has the entrance video', 'video']]],
        'home_projects' => ['projects', 'Home page project list', 'PROJECTS', 'rows', ['0' => ['Title', 'text'], '1' => ['Photo', 'image'], '2' => ['Type', 'text'], '3' => ['Tags (comma separated)', 'tags'], '4' => ['Alt text', 'text']]],
        'gallery' => ['projects', 'Installation gallery', 'PROJECT_GALLERY', 'values', ['0' => ['Photo', 'image']]],
    ];
}

/** Replace built-in values with published ones. Called once, right after data.php. */
function apply_collections(): void
{
    $data = published_all()['_data'] ?? [];
    foreach (collections() as $key => [, , $var, $shape]) {
        if (!isset($data[$key])) continue;
        // Testimonials appear only with the "real client, permission received" tick.
        if ($key === 'reviews') $data[$key] = array_values(array_filter($data[$key], fn($row) => !empty($row[3])));
        $GLOBALS[$var] = $shape === 'map' ? array_replace($GLOBALS[$var] ?? [], $data[$key]) : $data[$key];
    }
}
