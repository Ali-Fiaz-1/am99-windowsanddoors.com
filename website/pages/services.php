<?php defined("ROOT_PATH") or exit;
/** Services overview — "Services" section of the content doc. */
$P = $CONTENT['services_page'];
$page_title = $P['title'] . ' | AM99';
$page_desc  = mb_strimwidth($P['intro'], 0, 158, '…');
$body_class = 'page-services';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => $P['title'], 'intro' => tx('lead'), 'image' => 'page-services-banner', 'mark' => 'Services', 'eyebrow' => '16 services · 3 specialisms',
    'crumbs' => [['Home', ''], ['Services', null]]];
require ROOT_PATH . '/partials/page-hero.php';
$keys = array_keys($SERVICES);
$SEC = [];
ob_start();
?>

<!-- Lead -->
<section class="relative bg-paper py-24 md:py-32">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60"><span class="label" data-reveal>All Services</span><span class="ml-auto font-mono text-label uppercase" data-reveal>Under one roof</span></div>
    <div class="mt-12 grid gap-12 md:mt-16 lg:grid-cols-12">
      <div class="lg:col-span-6">
        <h2 class="text-h2 font-light text-balance" data-split><?= e(tx('intro_h2')) ?></h2>
        <!-- Photo panel with glass stats -->
        <figure class="relative mt-10 md:mt-14" data-reveal>
          <div class="grid grid-cols-5 gap-3">
            <div class="relative col-span-3 aspect-[4/5] overflow-hidden rounded-[1.5rem]">
              <?= media('card-windows-and-doors', ['class' => 'h-full w-full object-cover', 'sizes' => '(min-width:1024px) 28vw, 60vw']) ?><span class="glass-sheen"></span>
            </div>
            <div class="col-span-2 flex flex-col gap-3">
              <div class="relative flex-1 overflow-hidden rounded-[1.5rem]"><?= media('card-glass-work', ['class' => 'absolute inset-0 h-full w-full object-cover', 'sizes' => '20vw']) ?><span class="glass-sheen"></span></div>
              <div class="relative flex-1 overflow-hidden rounded-[1.5rem]"><?= media('card-other-installations', ['class' => 'absolute inset-0 h-full w-full object-cover', 'sizes' => '20vw']) ?><span class="glass-sheen"></span></div>
            </div>
          </div>
          <figcaption class="liquid absolute inset-x-3 bottom-3 grid grid-cols-3 divide-x divide-white/15 rounded-[1.25rem] py-4 text-center text-white">
            <span><span class="block text-[clamp(1.5rem,2.4vw,2.1rem)] font-light leading-none">20<span class="text-gold">+</span></span><span class="mt-1.5 block font-mono text-[0.5625rem] uppercase tracking-[0.14em] text-white/65">Years</span></span>
            <span><span class="block text-[clamp(1.5rem,2.4vw,2.1rem)] font-light leading-none">16</span><span class="mt-1.5 block font-mono text-[0.5625rem] uppercase tracking-[0.14em] text-white/65">Services</span></span>
            <span><span class="block text-[clamp(1.5rem,2.4vw,2.1rem)] font-light leading-none">3</span><span class="mt-1.5 block font-mono text-[0.5625rem] uppercase tracking-[0.14em] text-white/65">Specialisms</span></span>
          </figcaption>
        </figure>
      </div>
      <div class="self-start lg:sticky lg:top-32 lg:col-span-5 lg:col-start-8">
        <?php foreach (array_keys($P['lead']['paras']) as $i): ?><p class="lead text-ink/75" data-reveal><?= e(tx("intro_p$i")) ?></p><?php endforeach; ?>
        <!-- Specialism index -->
        <div class="mt-10 space-y-3">
          <?php foreach ($SERVICES as $k => $svc): ?>
            <a href="#<?= e($k) ?>" class="liquid-light group flex items-center gap-4 rounded-[1.25rem] p-3 pr-5" data-reveal>
              <span class="h-14 w-14 shrink-0 overflow-hidden rounded-xl"><?= media('card-' . $k, ['class' => 'h-full w-full object-cover', 'sizes' => '56px']) ?></span>
              <span class="flex-1"><span class="block text-lg"><?= e($svc['menu']) ?></span><span class="block font-mono text-[0.625rem] uppercase tracking-[0.14em] text-ink/50"><?= count($svc['items']) ?> services</span></span>
              <span class="grid h-9 w-9 place-items-center rounded-full border border-ink/15 transition-colors group-hover:border-gold group-hover:bg-gold"><?= icon('chev', 'h-4 w-4') ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php $SEC['intro'] = ob_get_clean(); ?>
<?php foreach ($P['groups'] as $gi => $g): $k = $keys[$gi]; $svc = $SERVICES[$k]; $dark = $gi === 1; ob_start(); ?>
  <section id="<?= e($k) ?>" class="relative scroll-mt-28 <?= $dark ? 'mx-2 my-2 overflow-hidden rounded-[1.75rem] bg-ink text-white md:mx-4 md:my-4 md:rounded-[2.5rem]' : ($gi === 2 ? 'bg-paper' : 'bg-paper-2') ?> py-24 md:py-32">
    <?php if ($dark): ?><div class="absolute inset-0 -z-0 bg-[radial-gradient(70%_60%_at_100%_0%,rgba(91,107,120,.45),transparent_60%)]"></div><?php endif; ?>
    <div class="container relative">
      <?php $sh = ['label' => $svc['title'], 'index' => '0' . ($gi + 1) . ' / 03', 'title' => tx("group{$gi}_h2"), 'intro' => tx("group{$gi}_p"), 'dark' => $dark]; require ROOT_PATH . '/partials/section-head.php'; ?>
      <div class="mt-14 grid gap-4 md:mt-16 md:grid-cols-2 <?= count($g['items']) > 4 ? 'lg:grid-cols-3' : 'xl:grid-cols-4' ?>">
        <?php foreach ($svc['items'] as $i => [$label, $href]): $sl = basename(rtrim($href, '/')); $d = $g['items'][$i]['d'] ?? ''; ?>
          <a href="<?= e(url($href)) ?>" class="<?= $dark ? 'liquid' : 'liquid-light' ?> group flex flex-col overflow-hidden rounded-[1.5rem] p-3" data-reveal>
            <span class="relative block aspect-[16/10] overflow-hidden rounded-[1.1rem]">
              <?= media(svc_img($sl, 'feature'), ['class' => 'h-full w-full object-cover transition-transform duration-[1.2s] ease-expo group-hover:scale-105', 'sizes' => '(min-width:1024px) 30vw, (min-width:768px) 45vw, 100vw']) ?>
              <span class="glass-sheen opacity-60"></span>
              <span class="liquid-chip absolute left-3 top-3"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            </span>
            <span class="flex flex-1 flex-col px-3 pb-3 pt-5">
              <span class="flex items-start justify-between gap-4">
                <span class="text-[1.375rem] font-light leading-tight"><?= e($label) ?></span>
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border <?= $dark ? 'border-white/20' : 'border-ink/15' ?> transition-all duration-500 group-hover:rotate-45 group-hover:border-gold group-hover:bg-gold group-hover:text-ink"><?= icon('arrow-ur', 'h-4 w-4') ?></span>
              </span>
              <span class="mt-3 line-clamp-4 text-[0.9375rem] leading-relaxed <?= $dark ? 'text-white/60' : 'text-ink/65' ?>"><?= e($d) ?></span>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="mt-10" data-reveal><a href="<?= e(url($svc['url'])) ?>" class="btn <?= $dark ? 'btn-gold' : 'btn-ink' ?>"><span>View <?= e($svc['menu']) ?></span><span class="arrow">→</span></a></div>
    </div>
  </section>
<?php $SEC["group$gi"] = ob_get_clean(); endforeach; ?>

<?php
ob_start();
$why = ['title' => tx('why_h2'), 'intro' => tx('why_p'),
    'items' => array_map(fn($w) => ['t' => $w[1], 'd' => $w[2], 'icon' => $w[0]], $WHY), 'index' => 'The AM99 difference'];
require ROOT_PATH . '/partials/why.php';
$SEC['why'] = ob_get_clean();
ob_start();

$quote = ['index' => 'Contact', 'source' => 'services'];
require ROOT_PATH . '/sections/home/contact.php';
$SEC['quote'] = ob_get_clean();
print_sections($SEC);
require ROOT_PATH . '/includes/footer.php';
