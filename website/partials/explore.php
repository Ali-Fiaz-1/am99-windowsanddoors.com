<?php defined("ROOT_PATH") or exit;
/**
 * "Explore what we offer" — the three service categories as large image cards.
 * @var array $explore  title?, label?
 */
$blurbs = [
    'windows-and-doors' => 'Customised UPVC and aluminium windows and doors, including thermal break systems and main entrance doors.',
    'glass-work' => 'Double glazed, laminated, decorative and mirror glass, stained glass panels and curtain wall glazing.',
    'other-installations' => 'Conservatories, skylights, office partitions, railings, shower cabins and construction services.',
];
?>
<section class="relative bg-paper-2 py-24 md:py-32">
  <div class="container">
    <?php $sh = ['label' => $explore['label'] ?? 'What We Install', 'title' => $explore['title'] ?? 'Explore Our Services', 'intro' => 'Everything is measured on site, fabricated to size and installed by our own team.']; require __DIR__ . '/section-head.php'; ?>
    <div class="mt-14 grid gap-5 md:mt-20 md:grid-cols-3">
      <?php $n = 0; foreach ($GLOBALS['SERVICES'] as $key => $svc): $n++; ?>
        <a href="<?= e(url($svc['url'])) ?>" class="card-3d group relative isolate block min-h-[420px] overflow-hidden rounded-[1.5rem] text-white md:min-h-[520px]" data-reveal>
          <?= media('card-' . $key, ['class' => 'absolute inset-0 -z-10 h-full w-full object-cover transition-transform duration-[1.2s] ease-expo group-hover:scale-105', 'sizes' => '(min-width:768px) 33vw, 100vw']) ?>
          <div class="absolute inset-0 -z-10 bg-gradient-to-t from-ink via-ink/40 to-transparent"></div>
          <div class="flex h-full min-h-[inherit] flex-col justify-between p-5">
            <div class="flex justify-between"><span class="liquid-chip">0<?= $n ?></span><span class="liquid-chip"><?= count($svc['items']) ?> services</span></div>
            <div class="liquid rounded-[1.25rem] p-5">
              <h3 class="text-[1.75rem] font-light leading-tight"><?= e($svc['menu']) ?></h3>
              <p class="mt-2 text-sm text-white/70"><?= e($blurbs[$key]) ?></p>
              <span class="mt-4 inline-flex items-center gap-2 font-mono text-label uppercase text-gold">View services <?= icon('arrow', 'h-3.5 w-3.5 transition-transform group-hover:translate-x-1') ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
