<?php defined("ROOT_PATH") or exit;
/** Service detail page — content from the AM99 Web Content doc (content/pages.json). */
$slug = $ROUTE['params']['slug'];
$S    = service_index()[$slug];
$C    = $CONTENT['services'][$slug];
$CAT  = $SERVICES[$S['cat']];

$page_title = $C['title'] . ' | AM99 Windows & Doors';
$page_desc  = mb_strimwidth($C['intro'], 0, 158, '…');
$body_class = 'page-service';

// Short word for the giant outline mark behind the hero
$mark = preg_replace('/\s*(in Lahore|Doors? & Windows|Windows & Doors|Installation).*$/i', '', $S['label']);
$mark = mb_strlen($mark) > 14 ? strtok($mark, ' ') : $mark;

$siblings = array_values(array_filter($CAT['items'], fn($i) => basename(rtrim($i[1], '/')) !== $slug));
$related  = array_values(array_filter(array_map('service_by_label', $RELATED[$slug] ?? [])));
$procTitle = $C['process']['h2'] ?: 'Our ' . $S['label'] . ' Installation Process';
$overview = $C['overview'];

require ROOT_PATH . '/includes/header.php';

$hero = [
    'title' => $C['title'], 'intro' => $C['intro'], 'image' => svc_img($slug, 'banner'), 'mark' => $mark,
    'eyebrow' => $CAT['title'],
    'crumbs' => [['Home', ''], ['Services', 'services/'], [$CAT['menu'], $CAT['url']], [$S['label'], null]],
];
require ROOT_PATH . '/partials/page-hero.php';

// Each section is captured, then printed in the order (and visibility) set in the dashboard.
$layout = published_services()[$slug]['body'] ?? [];
$SEC = [];
ob_start();
?>

<!-- Overview -->
<section class="relative bg-paper py-24 md:py-32">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60">
      <span class="label" data-reveal>Overview</span>
      <span class="ml-auto font-mono text-label uppercase" data-reveal><?= e($CAT['title']) ?></span>
    </div>
    <div class="mt-12 grid gap-14 md:mt-16 lg:grid-cols-12 lg:gap-10">
      <!-- Imagery -->
      <div class="lg:col-span-5">
        <div class="lg:sticky lg:top-32">
          <figure class="relative">
            <div class="relative aspect-[4/5]" data-clip>
              <div class="arch absolute inset-0 overflow-hidden bg-paper-3">
                <?= media(svc_img($slug, 'feature'), ['class' => 'h-[112%] w-full object-cover', 'sizes' => '(min-width:1024px) 40vw, 100vw', 'attrs' => 'data-parallax="-8"']) ?>
                <span class="glass-sheen"></span>
              </div>
              <span class="arch arch-line"></span>
            </div>
            <figcaption class="liquid absolute inset-x-4 bottom-4 flex items-center justify-between gap-3 rounded-full px-5 py-3 text-sm text-white">
              <span class="truncate"><?= e($S['label']) ?></span>
              <span class="shrink-0 font-mono text-[0.625rem] uppercase tracking-[0.14em] text-gold">Lahore</span>
            </figcaption>
          </figure>
          <div class="mt-4 grid grid-cols-3 gap-3" data-reveal>
            <?php foreach ([['design', 'Custom design'], ['fabric', 'Made to measure'], ['install', 'Expert fitting']] as [$ic, $t]): ?>
              <div class="liquid-light rounded-[1.25rem] p-4 text-center">
                <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-gold/15 text-gold-700"><?= icon($ic, 'h-5 w-5') ?></span>
                <p class="mt-3 text-[0.8125rem] font-medium leading-tight"><?= e($t) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Copy -->
      <div class="lg:col-span-6 lg:col-start-7">
        <h2 class="text-[clamp(1.9rem,3.4vw,3rem)] font-light leading-[1.06] tracking-tight text-balance" data-split><?= e($overview['h2']) ?></h2>
        <?php foreach ($overview['paras'] as $i => $p): ?>
          <p class="<?= $i === 0 ? 'lead mt-8 text-ink/85' : 'mt-5 text-ink/70' ?>" data-reveal><?= e($p) ?></p>
        <?php endforeach; ?>

        <?php if ($overview['list']): ?>
          <div class="liquid-light mt-10 rounded-[1.5rem] p-6 md:p-8" data-reveal>
            <h3 class="font-mono text-label uppercase tracking-[0.16em] text-gold-700"><?= e($overview['list_title'] ?: 'Options') ?></h3>
            <ul class="mt-5 grid gap-3 sm:grid-cols-2">
              <?php foreach ($overview['list'] as $li): ?>
                <li class="card-3d flex items-start gap-3 rounded-2xl bg-white/70 p-4 text-[0.9375rem] font-medium leading-snug">
                  <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-ink text-gold"><?= icon('check', 'h-3.5 w-3.5') ?></span><?= e($li) ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <div class="mt-10 flex flex-wrap gap-3" data-reveal>
          <a href="#contact" class="btn btn-ink"><span>Get a Free Quote</span><span class="arrow">→</span></a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$SEC['overview'] = ob_get_clean();
ob_start();
$why = ['label' => 'Why AM99', 'index' => $S['label'], 'title' => $C['why']['h2'], 'items' => $C['why']['items']];
if ($why['items']) require ROOT_PATH . '/partials/why.php';
$SEC['why'] = ob_get_clean();
ob_start();

if ($slug === "upvc-doors-and-windows") { require ROOT_PATH . "/partials/brands.php"; }
if (in_array($slug, ["aluminium-doors-and-windows", "main-entrance-doors"], true)) { require ROOT_PATH . "/sections/home/hardware.php"; }

$SEC['partners'] = ob_get_clean();
ob_start();
$proc = ['title' => $procTitle, 'intro' => $C['process']['intro'], 'steps' => $C['process']['steps'], 'index' => '4 steps'];
if ($proc['steps']) require ROOT_PATH . '/partials/process.php';
$SEC['process'] = ob_get_clean();
ob_start();
?>

<!-- More from this category + related -->
<section class="relative bg-paper-2 py-24 md:py-32">
  <div class="container">
    <?php $sh = ['label' => 'More from ' . $CAT['menu'], 'index' => count($CAT['items']) . ' services', 'title' => 'More from ' . $CAT['menu'], 'intro' => 'Explore other ' . strtolower($CAT['title']) . ' solutions we design, fabricate and install in Lahore.']; require ROOT_PATH . '/partials/section-head.php'; ?>
    <div class="mt-14 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach (array_slice($siblings, 0, 3) as $i => [$label, $href]):
          $sl = basename(rtrim($href, '/'));
          $card = ['slug' => $sl, 'desc' => $CONTENT['services'][$sl]['intro'] ?? '', 'num' => '0' . ($i + 1)];
          require ROOT_PATH . '/partials/service-card.php';
      endforeach; ?>
    </div>

    <?php if ($related): ?>
      <div class="liquid-light mt-20 rounded-[1.75rem] p-6 md:p-10" data-reveal>
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div>
            <span class="label text-ink/60">Often paired with</span>
            <h3 class="mt-3 text-[clamp(1.6rem,2.6vw,2.25rem)] font-light leading-tight">Other Services You May Need</h3>
          </div>
          <a href="<?= e(url('services/')) ?>" class="btn btn-ghost-dark"><span>All Services</span><span class="arrow">→</span></a>
        </div>
        <div class="mt-8 grid gap-3 md:grid-cols-3">
          <?php foreach ($related as $r): ?>
            <a href="<?= e(url($r['url'])) ?>" class="card-3d group flex items-center gap-4 rounded-[1.25rem] bg-white/70 p-3 pr-5 transition-colors hover:bg-white">
              <span class="h-16 w-16 shrink-0 overflow-hidden rounded-xl"><?= media(svc_img($r['slug'], 'feature'), ['class' => 'h-full w-full object-cover transition-transform duration-700 group-hover:scale-110', 'sizes' => '64px']) ?></span>
              <span class="min-w-0 flex-1">
                <span class="block font-mono text-[0.625rem] uppercase tracking-[0.14em] text-ink/50"><?= e($SERVICES[$r['cat']]['title']) ?></span>
                <span class="mt-1 block font-medium leading-snug"><?= e($r['label']) ?></span>
              </span>
              <?= icon('arrow-ur', 'h-4 w-4 shrink-0 text-ink/40 transition-transform group-hover:rotate-45 group-hover:text-gold-700') ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php
$SEC['more'] = ob_get_clean();
ob_start();
$faq = ['title' => 'Answers to Common Questions', 'items' => array_map(fn($f) => [$f['q'], $f['a']], $C['faq']['items']), 'image' => svc_img($slug, 'banner'), 'index' => $S['label']];
if ($faq['items']) require ROOT_PATH . '/partials/faq.php';
$SEC['faq'] = ob_get_clean();
ob_start();

if ($C['cta']['h2']) {
    $cta = ['title' => $C['cta']['h2'], 'paras' => $C['cta']['paras'], 'image' => svc_img($slug, 'banner')];
    require ROOT_PATH . '/partials/cta-band.php';
}

$SEC['cta'] = ob_get_clean();
ob_start();
$quote = ['title' => 'Request a Free Quote', 'intro' => 'Tell us about your ' . strtolower($S['label']) . ' project and our team will call you back to discuss measurements, options and pricing.', 'service' => $S['label'], 'index' => 'Contact', 'source' => $slug];
require ROOT_PATH . '/sections/home/contact.php';
$SEC['quote'] = ob_get_clean();

foreach ($layout['order'] ?? array_keys($SEC) as $key) {
    if (!in_array($key, $layout['hidden'] ?? [], true)) echo $SEC[$key] ?? '';
}

require ROOT_PATH . '/includes/footer.php';
