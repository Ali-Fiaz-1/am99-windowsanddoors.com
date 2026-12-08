<?php defined("ROOT_PATH") or exit;
/**
 * Inner-page banner.
 * @var array $hero  title, intro, image, crumbs [[label, url|null]...], eyebrow?, facts? (bool), compact? (bool)
 */
$crumbs  = $hero['crumbs'] ?? [];
$facts   = $hero['facts'] ?? true;
$compact = !empty($hero['compact']);
?>
<section class="relative isolate flex <?= $compact ? 'min-h-[62svh] md:min-h-[560px]' : 'min-h-[78svh] md:min-h-[680px]' ?> flex-col overflow-hidden bg-ink-900 text-white" data-page-hero>
  <div class="absolute inset-0 -z-20" data-hero-media>
    <?= media($hero['image'], ['class' => 'h-full w-full object-cover img-grade', 'eager' => true, 'priority' => true, 'sizes' => '100vw']) ?>
  </div>
  <div class="absolute inset-0 -z-10 bg-[linear-gradient(180deg,rgba(14,17,20,.78)_0%,rgba(14,17,20,.35)_35%,rgba(14,17,20,.55)_65%,rgba(14,17,20,.97)_100%)]"></div>
  <div class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(14,17,20,.75)_0%,rgba(14,17,20,0)_70%)]"></div>
  <div class="absolute inset-0 -z-10 bg-[radial-gradient(80%_60%_at_90%_20%,rgba(241,164,0,.14),transparent_60%)] mix-blend-screen"></div>
  <div class="grain absolute inset-0 -z-10"></div>

  <div class="container relative flex flex-1 flex-col pb-10 pt-[calc(112px+env(safe-area-inset-top))] md:pb-14 lg:pt-[176px]">
    <?php if ($crumbs): ?>
      <nav aria-label="Breadcrumb" data-hero-fade>
        <ol class="liquid inline-flex max-w-full flex-wrap items-center gap-x-2 gap-y-1 rounded-full px-4 py-2 font-mono text-[0.625rem] uppercase tracking-[0.14em] text-white/70">
          <?php foreach ($crumbs as $i => [$label, $href]): ?>
            <li class="flex items-center gap-2">
              <?php if ($i): ?><span class="text-gold" aria-hidden="true">/</span><?php endif; ?>
              <?php if ($href !== null): ?><a href="<?= e(url($href)) ?>" class="-my-3.5 inline-block py-3.5 hover:text-white"><?= e($label) ?></a><?php else: ?><span class="text-white" aria-current="page"><?= e($label) ?></span><?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      </nav>
    <?php endif; ?>

    <div class="mt-auto grid items-end gap-10 pt-12 lg:grid-cols-12">
      <div class="lg:col-span-8">
        <?php if (!empty($hero['eyebrow'])): ?><span class="label text-gold" data-hero-fade><?= e($hero['eyebrow']) ?></span><?php endif; ?>
        <h1 class="mt-5 text-[clamp(2.4rem,5.4vw,5.25rem)] font-light leading-[1.02] tracking-[-0.035em] text-balance" data-hero-title><?= split_words((published_page()['h1'] ?? '') ?: $hero['title']) ?></h1>
        <?php if (!empty($hero['intro'])): ?>
          <p class="mt-6 max-w-2xl text-base leading-relaxed text-white/75 md:text-lg" data-hero-fade><?= e($hero['intro']) ?></p>
        <?php endif; ?>
        <div class="mt-8 flex flex-wrap gap-3" data-hero-fade>
          <a href="<?= e(url($hero['cta_url'] ?? 'contact-us/')) ?>" class="btn btn-gold max-sm:flex-1"><span><?= e($hero['cta'] ?? 'Get a Free Quote') ?></span><span class="arrow">→</span></a>
          <a href="<?= e($GLOBALS['SITE']['phone_href']) ?>" class="btn btn-ghost-light max-sm:flex-1"><span><?= icon('phone', 'h-4 w-4') ?></span><span class="sm:hidden">Call Now</span><span class="hidden sm:inline">Call <?= e($GLOBALS['SITE']['phone']) ?></span></a>
        </div>
      </div>
      <?php if ($facts): ?>
        <div class="hidden lg:col-span-4 lg:block" data-hero-fade>
          <ul class="liquid space-y-3 rounded-[1.5rem] p-6 text-[0.9375rem]">
            <?php foreach (($hero['facts_list'] ?? ['On-site measurement', 'In-house fabrication', 'Professional installation', 'Residential & commercial']) as $f): ?>
              <li class="flex items-center gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-gold/20 text-gold"><?= icon('check', 'h-3.5 w-3.5') ?></span><?= e($f) ?></li>
            <?php endforeach; ?>
            <li class="flex items-center gap-3 border-t border-white/10 pt-4 text-white/60"><?= icon('pin', 'h-4 w-4 text-gold') ?>Lahore · <?= e($GLOBALS['SITE']['hours']) ?></li>
          </ul>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
