<?php defined("ROOT_PATH") or exit; /** @var array $SERVICES */ ?>
<section class="relative bg-paper py-24 md:py-36" id="services">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60">
      <span class="label" data-reveal>Our Services</span>
      <span class="ml-auto font-mono text-label uppercase" data-reveal>02 — What we do</span>
    </div>

    <div class="mt-14 grid gap-8 md:mt-20 lg:grid-cols-12">
      <h2 class="text-h2 font-light text-balance lg:col-span-7" data-split>Complete Glass, Windows &amp; Door Solutions in Lahore</h2>
      <div class="flex flex-col justify-end gap-7 lg:col-span-4 lg:col-start-9">
        <p class="text-ink/70" data-reveal>Whether you're upgrading your home, designing a modern office, or planning a commercial project, AM99 offers a range of glass, window, door, and architectural installation solutions.</p>
        <a href="<?= e(url('services/')) ?>" class="btn btn-ink self-start" data-reveal><span>View All Services</span><span class="arrow">→</span></a>
      </div>
    </div>

    <div class="mt-16 grid gap-5 md:mt-24 md:grid-cols-3 md:gap-6">
      <?php $n = 0; foreach ($SERVICES as $key => $svc): $n++; ?>
        <div class="<?= $n === 2 ? 'md:mt-16' : '' ?>" data-svc-speed="<?= [0, -40, 30][$n - 1] ?? 0 ?>">
        <article class="svc-card group min-h-[540px] md:min-h-[640px]" data-reveal>
          <?= img($svc['image'], $svc['alt'], ['class' => 'svc-img', 'sizes' => '(min-width:768px) 33vw, 100vw']) ?>
          <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/55 to-ink/10"></div>
          <span class="glass-sheen opacity-60" aria-hidden="true"></span>
          <div class="relative flex h-full min-h-[inherit] flex-col p-7 md:p-8">
            <div class="flex items-center justify-between font-mono text-label uppercase text-white/70">
              <span>0<?= $n ?></span>
              <span><?= str_pad((string) count($svc['items']), 2, '0', STR_PAD_LEFT) ?> services</span>
            </div>
            <div class="mt-auto">
              <h3 class="text-[clamp(2rem,3.2vw,2.75rem)] font-light leading-none tracking-tight"><?= e($svc['title']) ?></h3>
              <ul class="svc-list mt-7">
                <?php foreach ($svc['items'] as [$label, $href]): ?>
                  <li><a href="<?= e(url($href)) ?>"><span><?= e($label) ?></span><?= icon('arrow-ur', 'h-4 w-4') ?></a></li>
                <?php endforeach; ?>
              </ul>
              <a href="<?= e(url($svc['url'])) ?>" class="btn btn-gold mt-7 w-full"><span>View <?= e($svc['menu']) ?></span><span class="arrow">→</span></a>
            </div>
          </div>
        </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
