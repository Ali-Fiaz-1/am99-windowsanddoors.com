<?php defined("ROOT_PATH") or exit;
/** Service category page. Glass Work & Other Installations come from their own doc sections;
 *  Windows and Doors uses its section of the Services page (as the current site does). */
$key = $ROUTE['params']['cat'];
$CAT = $SERVICES[$key];
$groupIdx = array_search($key, array_keys($SERVICES), true);
$group = $CONTENT['services_page']['groups'][$groupIdx];

if (isset($CONTENT['categories'][$key])) {
    $D = $CONTENT['categories'][$key];
    $title = $D['title']; $intro = $D['intro'];
    $listTitle = $D['services']['h2']; $listIntro = $D['services']['intro'];
    $descs = array_column($D['services']['items'], 'd');
    $proc = ['title' => $D['process']['h2'], 'intro' => $D['process']['intro'], 'steps' => $D['process']['steps'], 'index' => '4 steps'];
} else {
    $title = $group['h2']; $intro = $group['intro'];
    $listTitle = 'Our ' . $CAT['title'] . ' Services'; $listIntro = '';
    $descs = array_column($group['items'], 'd');
    $proc = ['title' => 'A Clear Process from First Consultation to Final Installation', 'intro' => 'Every successful installation starts with understanding the project. Our four-step process helps ensure that the right specifications, materials, and measurements come together for a well-finished result.', 'steps' => array_map(fn($p) => ['t' => $p[1], 'd' => $p[2]], $PROCESS), 'index' => '4 steps'];
}

$page_title = $title . ' | AM99 Windows & Doors';
$page_desc  = mb_strimwidth($intro, 0, 158, '…');
$body_class = 'page-category';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => $title, 'intro' => tx('lead'), 'image' => 'cat-' . $key . '-banner', 'mark' => $CAT['menu'] === 'Windows and Doors' ? 'Windows' : strtok($CAT['menu'], ' '),
    'eyebrow' => count($CAT['items']) . ' specialist services',
    'crumbs' => [['Home', ''], ['Services', 'services/'], [$CAT['menu'], null]]];
require ROOT_PATH . '/partials/page-hero.php';
$SEC = [];
ob_start();
?>

<!-- Service index -->
<section class="relative bg-paper py-24 md:py-32">
  <div class="container">
    <?php $sh = ['label' => $CAT['title'], 'index' => str_pad((string) count($CAT['items']), 2, '0', STR_PAD_LEFT) . ' services', 'title' => tx('list_h2'), 'intro' => tx('list_p')]; require ROOT_PATH . '/partials/section-head.php'; ?>

    <!-- Quick jump chips -->
    <div class="no-scrollbar -mx-5 mt-10 flex gap-2 overflow-x-auto px-5 md:mx-0 md:flex-wrap md:px-0" data-reveal>
      <?php foreach ($CAT['items'] as [$label, $href]): ?>
        <a href="<?= e(url($href)) ?>" class="liquid-light shrink-0 rounded-full px-4 py-2.5 text-sm font-medium transition-colors hover:text-gold-700"><?= e($label) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="mt-14 grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($CAT['items'] as $i => [$label, $href]):
          $card = ['slug' => basename(rtrim($href, '/')), 'desc' => $descs[$i] ?? '', 'num' => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)];
          require ROOT_PATH . '/partials/service-card.php';
      endforeach; ?>
    </div>
  </div>
</section>

<?php
$SEC['list'] = ob_get_clean();
ob_start();
$why = ['title' => tx('why_h2'), 'intro' => tx('why_p'),
    'items' => array_map(fn($w) => ['t' => $w[1], 'd' => $w[2], 'icon' => $w[0]], $WHY), 'index' => 'The AM99 difference'];
require ROOT_PATH . '/partials/why.php';
$SEC['why'] = ob_get_clean();

ob_start();
$proc['title'] = tx('process_h2');
$proc['intro'] = tx('process_p');
require ROOT_PATH . '/partials/process.php';
$SEC['process'] = ob_get_clean();
ob_start();

$explore = ['title' => tx('explore_h2')];
require ROOT_PATH . '/partials/explore.php';
$SEC['explore'] = ob_get_clean();
ob_start();

$quote = ['intro' => 'Share a few details about your ' . strtolower($CAT['title']) . ' project and our team will call you back.', 'index' => 'Contact', 'source' => $key];
require ROOT_PATH . '/sections/home/contact.php';
$SEC['quote'] = ob_get_clean();
print_sections($SEC);

require ROOT_PATH . '/includes/footer.php';
