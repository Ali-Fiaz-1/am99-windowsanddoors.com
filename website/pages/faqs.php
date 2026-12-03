<?php defined("ROOT_PATH") or exit;
/** FAQs — current site's FAQ page + the services FAQs from the content doc, searchable. */
$page_title = 'Frequently Asked Questions | AM99 Windows & Doors Lahore';
$page_desc  = 'Answers about our window, door and glass systems, site measurements, installation, quotes and working hours.';
$body_class = 'page-faqs';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => 'Frequently Asked Questions', 'intro' => 'Quick answers about our systems, site visits, installation and quotes.', 'image' => 'page-faqs-banner', 'mark' => 'FAQs', 'eyebrow' => count($FAQ_PAGE) + count($FAQS) . ' answers',
    'crumbs' => [['Home', ''], ['FAQs', null]], 'compact' => true, 'facts' => false];
require ROOT_PATH . '/partials/page-hero.php';

$faq = ['title' => 'Answers to Common Questions', 'search' => true, 'image' => 'gallery-gold-grid', 'label' => 'FAQs', 'index' => 'Search or browse',
    'groups' => [['General', $FAQ_PAGE], ['Glass, Windows & Doors', $FAQS]]];
require ROOT_PATH . '/partials/faq.php';

$explore = ['title' => 'Explore What We Offer'];
require ROOT_PATH . '/partials/explore.php';

$quote = ['index' => 'Contact', 'source' => 'faqs'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
