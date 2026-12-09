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
    'crumbs' => !empty($B['area']) ? array_merge([['Home', '']], !empty(published_all()['areas/']) ? [['Areas', 'areas/']] : [], [[$name, null]]) : [['Home', ''], [$name, null]]];
require ROOT_PATH . '/partials/page-hero.php';
?>
<?php
$isArea = !empty($B['area']);
$isHub = !empty($B['areas_hub']);
?>
<article class="relative bg-paper py-20 md:py-28">
  <div class="container"><div class="mx-auto max-w-3xl"><div class="prose-am" data-reveal><?= $B['html'] ?? '' ?></div></div></div>
</article>
<?php
if ($isHub):
    $list = [];
    foreach (published_all() as $path => $row) if (!empty($row['body']['area']) && preg_match('#^areas/[^/]+/$#', (string) $path)) $list[] = [$path, $row];
    usort($list, fn($a, $b) => strcmp($a[1]['h1'], $b[1]['h1']));
    if ($list): ?>
<section class="relative bg-paper pb-24 md:pb-32">
  <div class="container"><div class="mx-auto grid max-w-5xl gap-6 md:grid-cols-2">
    <?php foreach ($list as [$path, $row]): ?>
      <a href="<?= e(url($path)) ?>" class="card-3d block rounded-[1.25rem] bg-white p-7" data-reveal>
        <h2 class="text-[1.5rem] font-light leading-tight tracking-tight"><?= e($row['h1']) ?></h2>
        <?php if (!empty($row['body']['intro'])): ?><p class="mt-3 line-clamp-3 text-ink/65"><?= e($row['body']['intro']) ?></p><?php endif; ?>
        <span class="mt-4 inline-flex items-center gap-2 font-mono text-label uppercase text-ink/80"><span class="link-u">See the area</span><?= icon('arrow', 'h-3.5 w-3.5') ?></span>
      </a>
    <?php endforeach; ?>
  </div></div>
</section>
<?php endif; endif;

if ($isArea):
    $idx = service_index();
    $svcs = array_values(array_filter(array_map(fn($s) => $idx[$s] ?? null, $B['services'] ?? [])));
    if ($svcs): ?>
<section class="relative bg-paper pb-20 md:pb-28">
  <div class="container">
    <h2 class="text-h2 font-light text-balance" data-reveal>Services we offer in <?= e($name) ?></h2>
    <div class="mt-10 grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($svcs as $s) { $card = ['slug' => $s['slug']]; require ROOT_PATH . '/partials/service-card.php'; } ?>
    </div>
  </div>
</section>
<?php endif;
    $shown = array_values(array_filter($PROJECT_LIST, fn($p) => in_array($p[0], $B['projects'] ?? [], true)));
    if ($shown): ?>
<section class="relative bg-paper pb-20 md:pb-28">
  <div class="container">
    <h2 class="text-h2 font-light text-balance" data-reveal>Projects in <?= e($name) ?></h2>
    <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($shown as $p): ?>
        <figure data-reveal>
          <div class="card-3d overflow-hidden rounded-[1.25rem]"><?= media($p[3][0], ['class' => 'h-full w-full object-cover', 'alt' => $p[4], 'sizes' => '(min-width:1024px) 33vw, 100vw']) ?></div>
          <figcaption class="mt-4 text-lg font-light"><?= e($p[0]) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif;
    if (!empty($B['faqs'])) { $faq = ['title' => 'Questions about ' . $name, 'items' => $B['faqs'], 'label' => 'FAQs']; require ROOT_PATH . '/partials/faq.php'; }
    $near = [];
    foreach ($B['nearby'] ?? [] as $np) if (!empty(published_all()[$np]['body']['area'])) $near[$np] = published_all()[$np]['h1'];
    if ($near): ?>
<section class="relative bg-paper pb-20 md:pb-28">
  <div class="container">
    <h2 class="text-h2 font-light text-balance" data-reveal>Nearby areas</h2>
    <ul class="mt-8 flex flex-wrap gap-3">
      <?php foreach ($near as $np => $label): ?><li><a href="<?= e(url($np)) ?>" class="btn btn-ghost-dark"><span><?= e($label) ?></span></a></li><?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; endif;
$quote = ['index' => 'Contact', 'source' => $isArea ? 'area-' . basename(rtrim((string) ($GLOBALS['ROUTE']['path'] ?? ''), '/')) : 'page'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
