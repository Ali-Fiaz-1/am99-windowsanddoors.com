<?php defined("ROOT_PATH") or exit;
/** @var array $SITE @var array $SERVICES @var array|null $GREVIEWS */
$slides = [
    ['hero-1', 'Modern residence at dusk with large black-framed glazing glowing from inside', 'Dark-Framed Glazing', 'Windows & Doors · Lahore'],
    ['hero-2', 'Elegant cream residence with tall white arched windows in soft daylight', 'Arched Window Design', 'Windows & Doors · Lahore'],
    ['hero-3', 'Cream two-storey home with white gridded windows and a glazed entrance', 'Gridded uPVC Windows', 'Windows & Doors · Lahore'],
];
?>
<section class="relative isolate flex min-h-[100svh] flex-col overflow-hidden bg-ink-900 text-white" id="hero" data-hero>
  <!-- Slides -->
  <!-- Slide 1 is the LCP image. Slides 2–3 are fetched by main.js right after page load (data-src / data-srcset). -->
  <div class="absolute inset-0 -z-20" data-hero-media>
    <?php foreach ($slides as $i => [$img, $alt, $cap, $meta]): ?>
      <div class="hero-slide <?= $i === 0 ? 'is-active' : '' ?>" data-slide data-caption="<?= e($cap) ?>" data-meta="<?= e($meta) ?>">
        <picture>
          <source media="(max-width: 767px)" <?= $i === 0 ? 'srcset' : 'data-srcset' ?>="<?= e(asset('img/' . $img . '-m.webp')) ?>">
          <img <?= $i === 0 ? 'src' : 'data-src' ?>="<?= e(asset('img/' . $img . '.webp')) ?>" <?= $i === 0 ? '' : 'src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" ' ?>alt="<?= e($alt) ?>" width="1280" height="720"
               loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" <?= $i === 0 ? 'fetchpriority="high"' : '' ?> decoding="async" class="img-grade">
        </picture>
      </div>
    <?php endforeach; ?>
  </div>
  <!-- Dusk grade -->
  <div class="absolute inset-0 -z-10 bg-[linear-gradient(180deg,rgba(14,17,20,.72)_0%,rgba(14,17,20,.2)_30%,rgba(14,17,20,.45)_60%,rgba(14,17,20,.96)_100%)]"></div>
  <div class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(14,17,20,.7)_0%,rgba(14,17,20,0)_65%)]"></div>
  <div class="absolute inset-0 -z-10 bg-[radial-gradient(90%_70%_at_88%_30%,rgba(241,164,0,.16),transparent_60%)] mix-blend-screen"></div>
  <div class="grain absolute inset-0 -z-10"></div>


  <div class="container relative flex flex-1 flex-col pb-5 pt-[calc(104px+env(safe-area-inset-top))] md:pb-8 lg:pt-[168px]">
    <!-- Top row -->
    <div class="flex flex-wrap items-center justify-between gap-3" data-hero-fade>
      <span class="glass-pill">
        <span class="relative flex h-2 w-2"><span class="absolute inset-0 animate-ping rounded-full bg-gold opacity-60"></span><span class="relative h-2 w-2 rounded-full bg-gold"></span></span>
        <span class="font-mono text-[0.6875rem] uppercase tracking-[0.14em] text-white/85">Lahore's glass, window &amp; door specialists</span>
      </span>
      <?php if ($GREVIEWS && $GREVIEWS['count'] > 0): ?>
        <a href="<?= e($GREVIEWS['maps_url']) ?>" target="_blank" rel="noopener" class="glass-pill hidden hover:bg-white/15 md:inline-flex">
          <?= icon('google', 'h-4 w-4') ?>
          <span class="font-medium"><?= e(number_format($GREVIEWS['rating'], 1)) ?></span>
          <span class="flex text-gold"><?php for ($s = 0; $s < 5; $s++) echo icon('star', 'h-3.5 w-3.5'); ?></span>
          <span class="text-sm text-white/70"><?= e(number_format($GREVIEWS['count'])) ?> Google reviews</span>
        </a>
      <?php endif; ?>
    </div>

    <div class="mt-auto grid items-end gap-8 pt-8 lg:grid-cols-12 lg:gap-10">
      <div class="lg:col-span-8">
        <h1 class="text-display font-light text-balance" data-hero-title>
          <?= split_words('Glass, Windows & Door Solutions in Lahore') ?>
        </h1>
        <p class="mt-5 max-w-xl text-base leading-relaxed text-white/75 md:mt-7 md:text-lg" data-hero-fade>
          Transform your residential or commercial space with custom glass installations, aluminium and uPVC windows, doors, and architectural solutions designed around your needs.
        </p>
        <div class="mt-7 flex flex-wrap gap-3 md:mt-9" data-hero-fade>
          <a href="<?= e(url('contact-us/')) ?>" class="btn btn-gold max-sm:flex-1"><span>Get a Free Quote</span><span class="arrow">→</span></a>
          <a href="<?= e($SITE['phone_href']) ?>" class="btn btn-ghost-light max-sm:flex-1 backdrop-blur-sm"><span><?= icon('phone', 'h-4 w-4') ?></span><span class="sm:hidden">Call Now</span><span class="hidden sm:inline">Call <?= e($SITE['phone']) ?></span></a>
        </div>
        <!-- Trust row -->
        <dl class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3 md:mt-10" data-hero-fade>
          <div class="flex items-baseline gap-2"><dt class="sr-only">Experience</dt><dd class="text-2xl font-light">20<span class="text-gold">+</span></dd><span class="font-mono text-[0.625rem] uppercase leading-tight tracking-[0.12em] text-white/55">Years<br>experience</span></div>
          <span class="h-8 w-px bg-white/15" aria-hidden="true"></span>
          <div class="flex items-baseline gap-2"><dt class="sr-only">Projects</dt><dd class="text-2xl font-light">500<span class="text-gold">+</span></dd><span class="font-mono text-[0.625rem] uppercase leading-tight tracking-[0.12em] text-white/55">Projects<br>completed</span></div>
          <span class="hidden h-8 w-px bg-white/15 sm:block" aria-hidden="true"></span>
          <div class="hidden items-baseline gap-2 sm:flex"><dt class="sr-only">Services</dt><dd class="text-2xl font-light">16</dd><span class="font-mono text-[0.625rem] uppercase leading-tight tracking-[0.12em] text-white/55">Specialist<br>services</span></div>
        </dl>
      </div>

      <!-- Slide card with thumbnails (tablet/desktop) -->
      <div class="hidden md:block lg:col-span-4" data-hero-fade>
        <div class="liquid rounded-[1.5rem] p-4">
          <div class="flex items-center justify-between px-1 font-mono text-[0.625rem] uppercase tracking-[0.14em] text-white/55">
            <span>Recent installations</span>
            <span><span data-hero-index class="text-white">01</span> / 0<?= count($slides) ?></span>
          </div>
          <p class="mt-2 px-1 text-lg leading-snug text-white" data-hero-caption><?= e($slides[0][2]) ?></p>
          <p class="px-1 text-sm text-white/50" data-hero-sub><?= e($slides[0][3]) ?></p>
          <div class="mt-4 grid grid-cols-3 gap-2">
            <?php foreach ($slides as $i => $s): ?>
              <button type="button" class="group relative overflow-hidden rounded-lg text-left" data-hero-dot="<?= $i ?>" aria-label="Show <?= e($s[2]) ?>">
                <img src="<?= e(asset('img/' . $s[0] . '-thumb.webp')) ?>" alt="" width="320" height="180" loading="lazy" decoding="async"
                     class="aspect-[4/3] w-full object-cover opacity-50 transition-all duration-500 group-hover:opacity-90 group-[.is-current]:opacity-100">
                <span class="absolute inset-x-0 bottom-0 h-[3px] bg-white/20"><i class="block h-full origin-left scale-x-0 bg-gold"></i></span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Service tiles -->
    <div class="no-scrollbar -mx-5 mt-6 flex snap-x snap-mandatory scroll-px-5 gap-3 overflow-x-auto px-5 md:mx-0 md:mt-10 md:grid md:grid-cols-3 md:overflow-visible md:px-0" data-hero-fade>
      <?php $n = 0; foreach ($SERVICES as $svc): $n++; ?>
        <a href="<?= e(url($svc['url'])) ?>" class="hero-tile group w-[78%] shrink-0 snap-start sm:w-[46%] md:w-auto">
          <span class="relative h-14 w-14 shrink-0 overflow-hidden rounded-xl">
            <img src="<?= e(asset('img/' . $svc['image'] . '-thumb.webp')) ?>" alt="" width="240" height="180" loading="eager" decoding="async" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">
          </span>
          <span class="min-w-0 flex-1">
            <span class="block font-mono text-[0.625rem] uppercase tracking-[0.14em] text-white/50">0<?= $n ?> · <?= count($svc['items']) ?> services</span>
            <span class="mt-1 block truncate text-[1.0625rem] text-white"><?= e($svc['title']) ?></span>
          </span>
          <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-white/20 transition-all duration-500 group-hover:rotate-45 group-hover:border-gold group-hover:bg-gold group-hover:text-ink"><?= icon('arrow-ur', 'h-4 w-4') ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
