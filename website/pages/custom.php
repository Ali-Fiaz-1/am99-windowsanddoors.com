<?php defined('ROOT_PATH') or exit;
/** A page written in the dashboard. */
$P = published_page();
$B = $P['body'];
$name = $P['h1'];
$page_title = $P['seo_title'] ?: $name;
$page_desc  = $P['meta_desc'];
$body_class = 'page-custom';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => $name, 'intro' => $B['intro'] ?? '', 'image' => $B['image'] ?? 'page-services-banner', 'compact' => true, 'facts' => false,
    'crumbs' => [['Home', ''], [$name, null]]];
require ROOT_PATH . '/partials/page-hero.php';
?>
<article class="relative bg-paper py-20 md:py-28">
  <div class="container"><div class="mx-auto max-w-3xl"><div class="prose-am" data-reveal><?= $B['html'] ?? '' ?></div></div></div>
</article>
<?php
$quote = ['index' => 'Contact', 'source' => 'page'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
