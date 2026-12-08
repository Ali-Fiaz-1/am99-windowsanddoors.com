<?php
/**
 * Editable page text for the home, about and service group pages.
 * Built-in wording lives here; the dashboard publishes replacements, read through tx().
 */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const WHY_TITLE = 'Thoughtful Design. Quality Workmanship. Professional Installation.';
const WHY_INTRO = 'Choosing the right glass and window company matters. AM99 focuses on practical solutions, careful execution, and dependable project assistance to help bring your ideas to life.';
const PROC_TITLE = 'A Clear Process from First Consultation to Final Installation';
const PROC_INTRO = 'Every successful installation starts with understanding the project. Our four-step process helps ensure that the right specifications, materials, and measurements come together for a well-finished result.';

/** section => [name, [key => [label, built-in text]]] for 'home', 'about', or a category slug. */
function text_sections(string $kind): array
{
    if ($kind === 'home') {
        return [
            'hero' => ['Top banner (always first)', [
                'badge' => ['Small label', "Lahore's glass, window & door specialists"],
                'lead' => ['Introduction', 'Transform your residential or commercial space with custom glass installations, aluminium and uPVC windows, doors, and architectural solutions designed around your needs.'],
            ]],
            'about' => ['About AM99', [
                'about_h2' => ['Heading', 'Bringing Quality Glass and Window Solutions to Every Space — designed, fabricated and installed with care.'],
                'about_lead' => ['First paragraph', 'AM99 provides glass, aluminium, uPVC window and door solutions, and specialized installations for residential and commercial properties in Lahore. From modern window systems and custom glass features to functional doors and architectural installations, we help turn your requirements into practical, well-finished results.'],
                'about_p2' => ['Second paragraph', 'We focus on understanding each project, selecting suitable materials, taking accurate measurements, and delivering installations that complement the space and its intended use.'],
            ]],
            'ticker' => ['Moving service names', []],
            'services' => ['Services', [
                'services_h2' => ['Heading', 'Complete Glass, Windows & Door Solutions in Lahore'],
                'services_p' => ['Paragraph', "Whether you're upgrading your home, designing a modern office, or planning a commercial project, AM99 offers a range of glass, window, door, and architectural installation solutions."],
            ]],
            'why' => ['Why choose us', ['why_h2' => ['Heading', WHY_TITLE], 'why_p' => ['Paragraph', WHY_INTRO]]],
            'brands' => ['Partner brands', []],
            'process' => ['Process', ['process_h2' => ['Heading', PROC_TITLE], 'process_p' => ['Paragraph', PROC_INTRO]]],
            'stats' => ['Numbers', []],
            'projects' => ['Projects', [
                'projects_h2' => ['Heading', 'Recent Window & Door Installations'],
                'projects_p' => ['Paragraph', 'Every frame is measured on site and fabricated to size — from single windows to full façades for homes, offices and commercial buildings.'],
            ]],
            'reviews' => ['Testimonials', [
                'reviews_h2' => ['Heading', 'What Our Clients Say'],
                'reviews_p' => ['Paragraph', 'Homeowners and businesses across Lahore on working with AM99 — from first measurement to final finish.'],
            ]],
            'faq' => ['FAQs', [
                'faq_h2' => ['Heading', 'Answers to Common Questions'],
                'faq_p' => ['Paragraph', 'Planning new windows or doors? Here are the questions we hear most often. Still unsure? Our team is one call away.'],
            ]],
            'insights' => ['Blog', [
                'insights_h2' => ['Heading', 'News, Tips & Updates'],
                'insights_p' => ['Paragraph', 'Advice on choosing, caring for and upgrading your windows and doors.'],
            ]],
            'contact' => ['Quote form', []],
        ];
    }

    static $content = null;
    $content ??= json_decode((string) file_get_contents(ROOT_PATH . '/content/pages.json'), true) ?: [];

    if ($kind === 'about') {
        $a = $content['about'];
        $story = ['story_h2' => ['Heading', $a['h2']]];
        foreach ($a['paras'] as $i => $p) $story["para$i"] = ['Paragraph ' . ($i + 1), $p];
        return [
            'hero' => ['Top banner (always first)', ['lead' => ['Introduction', $a['intro']]]],
            'story' => ['Our story', $story],
            'promise' => ['Our promise', [
                'tagline' => ['Large statement', $a['tagline']],
                'group_p' => ['Group paragraph', 'All projects undertaken by AM99 Group contribute to and enhance the portfolio, experience, and credibility of AM99 Windows and Doors.'],
            ]],
            'stats' => ['Numbers', []],
            'why' => ['Why choose us', ['why_h2' => ['Heading', WHY_TITLE], 'why_p' => ['Paragraph', WHY_INTRO]]],
            'explore' => ['What we do', ['explore_h2' => ['Heading', 'Complete Glass, Window & Door Solutions Under One Roof']]],
            'quote' => ['Quote form', []],
        ];
    }

    // Service group pages
    $titles = ['windows-and-doors' => ['Windows & Doors', 0], 'glass-work' => ['Glass Work', 1], 'other-installations' => ['Other Installations', 2]];
    if (!isset($titles[$kind])) return [];
    [$name, $index] = $titles[$kind];
    $group = $content['services_page']['groups'][$index];
    $d = $content['categories'][$kind] ?? null;
    return [
        'hero' => ['Top banner (always first)', ['lead' => ['Introduction', $d['intro'] ?? $group['intro']]]],
        'list' => ['Service cards', [
            'list_h2' => ['Heading', $d['services']['h2'] ?? "Our $name Services"],
            'list_p' => ['Paragraph', ($d['services']['intro'] ?? '') ?: $group['intro']],
        ]],
        'why' => ['Why choose us', ['why_h2' => ['Heading', WHY_TITLE], 'why_p' => ['Paragraph', WHY_INTRO]]],
        'process' => ['Process', ['process_h2' => ['Heading', $d['process']['h2'] ?? PROC_TITLE], 'process_p' => ['Paragraph', $d['process']['intro'] ?? PROC_INTRO]]],
        'explore' => ['Other services', ['explore_h2' => ['Heading', 'Explore Our Other Services']]],
        'quote' => ['Quote form', []],
    ];
}

/** Which set of texts a page path uses, or null if it has none. */
function text_kind(string $path): ?string
{
    if ($path === '') return 'home';
    if ($path === 'about-us/') return 'about';
    return preg_match('#^services/([a-z-]+)/$#', $path, $m) ? $m[1] : null;
}

/** Text for the page being shown: published wording, else built-in. */
function tx(string $key): string
{
    global $ROUTE;
    $own = published_page()['body']['texts'][$key] ?? '';
    if ($own !== '') return $own;
    $kind = match ($ROUTE['page'] ?? '') { 'home' => 'home', 'about' => 'about', 'category' => $ROUTE['params']['cat'], default => '' };
    foreach (text_sections($kind) as [, $fields]) {
        if (isset($fields[$key])) return $fields[$key][1];
    }
    return '';
}

/** Print captured sections in the published order, skipping hidden ones. */
function print_sections(array $sections): void
{
    $layout = published_page()['body'] ?? [];
    $order = array_unique(array_merge($layout['order'] ?? [], array_keys($sections)));
    foreach ($order as $key) {
        if (!in_array($key, $layout['hidden'] ?? [], true)) echo $sections[$key] ?? '';
    }
}
