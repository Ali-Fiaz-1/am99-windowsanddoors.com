<?php defined("ROOT_PATH") or exit;
/**
 * Partner-brands panel. Defaults to both groups (uPVC profiles + hardware).
 * Optional: $brand_groups = [['title' =>, 'note' =>, 'set' => array]], $brand_head, $brand_id
 */
require_once ROOT_PATH . '/includes/flags.php';
$groups = $brand_groups ?? [
    ['title' => 'uPVC profile systems', 'note' => 'Europe & Turkey', 'set' => $BRANDS],
    ['title' => 'International hardware', 'note' => 'Locks, handles & mechanisms', 'set' => $HARDWARE],
];
$bid = $brand_id ?? 'brands';
$sh  = $brand_head ?? ['label' => 'Partner brands', 'index' => 'Trusted worldwide', 'title' => 'Built with the world’s leading profile and hardware brands', 'intro' => 'We fabricate with premium European and Turkish uPVC systems and fit them with respected international hardware, for insulation, security and a long service life.', 'dark' => true];
$logo = function (array $b): ?string {
    foreach (['svg', 'png', 'webp'] as $x) {
        if (is_file(ROOT_PATH . '/assets/img/brands/' . $b['key'] . '.' . $x)) return asset('img/brands/' . $b['key'] . '.' . $x);
    }
    return null;
};
?>
<section class="relative isolate mx-2 my-2 overflow-hidden rounded-[1.75rem] bg-ink-900 py-20 text-white md:mx-4 md:my-4 md:rounded-[2.5rem] md:py-28" id="<?= e($bid) ?>" aria-label="Partner brands">
  <div class="absolute inset-0 -z-10 bg-[radial-gradient(60%_70%_at_100%_0%,rgba(214,177,91,.20),transparent_60%),radial-gradient(50%_60%_at_0%_100%,rgba(91,107,120,.40),transparent_60%)]"></div>
  <div class="absolute inset-0 -z-10 opacity-[.07]" style="background-image:linear-gradient(to right,#fff 1px,transparent 1px),linear-gradient(to bottom,#fff 1px,transparent 1px);background-size:96px 96px;-webkit-mask-image:radial-gradient(80% 80% at 50% 40%,#000,transparent);mask-image:radial-gradient(80% 80% at 50% 40%,#000,transparent)"></div>
  <div class="container">
    <?php require ROOT_PATH . '/partials/section-head.php'; ?>
    <?php foreach ($groups as $g => $grp): $n = count($grp['set']); ?>
      <div class="mt-14 md:mt-20">
        <div class="flex items-center gap-4 font-mono text-label uppercase text-white/60" data-reveal>
          <span class="text-gold">0<?= $g + 1 ?></span>
          <span class="text-white"><?= e($grp['title']) ?></span>
          <span class="h-px flex-1 bg-white/15"></span>
          <span class="hidden sm:inline"><?= e($grp['note']) ?> · <?= $n ?> brands</span>
        </div>
        <ul class="mt-6 grid grid-cols-2 gap-3 md:mt-8 md:gap-4 <?= $n > 4 ? 'lg:grid-cols-3' : 'lg:grid-cols-4' ?>">
          <?php foreach ($grp['set'] as $i => $b): $src = $logo($b); ?>
            <li class="group relative" data-reveal style="--i:<?= $i ?>">
              <div class="liquid relative flex h-full min-h-[11.5rem] flex-col justify-between overflow-hidden rounded-[1.25rem] p-4 transition-all duration-500 ease-out group-hover:-translate-y-1.5 group-hover:border-gold/60 md:min-h-[13rem] md:rounded-[1.5rem] md:p-6">
                <span class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-gold/0 blur-3xl transition-colors duration-500 group-hover:bg-gold/25"></span>
                <div class="flex items-center justify-between">
                  <?= flag_svg($b['code'], 'h-7 w-7 md:h-8 md:w-8') ?>
                  <span class="font-mono text-[0.625rem] uppercase tracking-[0.14em] text-white/50"><?= e($b['code']) ?></span>
                </div>
                <div class="my-4 flex min-h-[3.25rem] items-center">
                  <?php if ($src): ?>
                    <span class="inline-flex h-12 items-center rounded-lg bg-white px-3 py-1.5 md:h-14"><img src="<?= e($src) ?>" alt="<?= e($b['name']) ?> logo" loading="lazy" decoding="async" class="max-h-full max-w-[9rem] object-contain"></span>
                  <?php else: ?>
                    <span class="text-[clamp(1.5rem,2.6vw,2.25rem)] font-light leading-none tracking-tight"><?= e($b['name']) ?></span>
                  <?php endif; ?>
                </div>
                <div>
                  <span class="block h-px w-8 bg-gold transition-all duration-500 group-hover:w-full"></span>
                  <p class="mt-3 font-mono text-label uppercase text-white/65"><?= e($b['country']) ?></p>
                </div>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>
