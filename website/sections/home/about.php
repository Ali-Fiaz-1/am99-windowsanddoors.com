<?php defined("ROOT_PATH") or exit; /** @var array $ABOUT_POINTS */ ?>
<section class="relative bg-paper py-24 md:py-36" id="about">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60">
      <span class="label" data-reveal>About AM99</span>
      <span class="ml-auto font-mono text-label uppercase" data-reveal>01 — Who we are</span>
    </div>

    <h2 class="mx-auto mt-14 max-w-5xl text-center text-h2 font-light text-balance md:mt-20" data-fill>
      <?= fill_words('Bringing Quality Glass and Window Solutions to Every Space — designed, fabricated and installed with care.') ?>
    </h2>

    <div class="mt-20 grid gap-12 md:mt-28 lg:grid-cols-12 lg:gap-8">
      <!-- Imagery -->
      <div class="relative lg:col-span-6">
        <div class="grid grid-cols-12 items-end gap-3 sm:gap-5">
          <!-- Main arched "window" -->
          <figure class="relative col-span-8">
            <div class="relative aspect-[3/4]" data-clip>
              <div class="arch absolute inset-0 overflow-hidden bg-paper-3">
                <?= img('about-arched-interior', 'Pair of white arched windows in a bright cream room', ['class' => 'h-[115%] w-full object-cover object-[62%_50%]', 'sizes' => '(min-width:1024px) 34vw, 66vw', 'attrs' => 'data-parallax="-10"']) ?>
                <span class="glass-sheen" aria-hidden="true"></span>
              </div>
              <span class="arch arch-line" aria-hidden="true"></span>
            </div>
            <figcaption class="absolute inset-x-3 bottom-3 flex items-center justify-between gap-2 liquid rounded-full px-4 py-2.5 text-[0.8125rem] text-white sm:inset-x-4 sm:bottom-4">
              <span class="truncate">Arched windows</span>
              <span class="shrink-0 font-mono text-[0.625rem] uppercase tracking-[0.14em] text-gold">Lahore</span>
            </figcaption>
          </figure>

          <!-- Side column: seal + second arch -->
          <div class="col-span-4 flex flex-col gap-3 sm:gap-5">
            <div class="relative grid aspect-square place-items-center rounded-full bg-ink text-white shadow-xl shadow-ink/20" data-reveal>
              <svg class="seal-ring absolute inset-0 h-full w-full text-gold" viewBox="0 0 200 200" aria-hidden="true">
                <defs><path id="sealPath" d="M100,100 m-80,0 a80,80 0 1,1 160,0 a80,80 0 1,1 -160,0"/></defs>
                <text font-size="12.5" fill="currentColor" font-family="Geist Mono, ui-monospace, monospace" textLength="498" lengthAdjust="spacing">
                  <textPath href="#sealPath">GLASS ✦ WINDOWS ✦ DOORS ✦ FABRICATION ✦ INSTALLATION ✦</textPath>
                </text>
              </svg>
              <div class="text-center">
                <p class="text-[clamp(1.6rem,3.4vw,2.6rem)] font-light leading-none"><span data-count="20">20</span><span class="text-gold">+</span></p>
                <p class="mt-1 font-mono text-[0.5625rem] uppercase tracking-[0.14em] text-white/60 sm:text-[0.625rem]">Years</p>
              </div>
            </div>
            <div class="relative aspect-[3/4]" data-clip>
              <div class="arch absolute inset-0 overflow-hidden bg-paper-3">
                <?= img('about-medical-complex', 'Modern commercial building façade with rows of framed glazing', ['class' => 'h-full w-full object-cover', 'sizes' => '(min-width:1024px) 17vw, 33vw']) ?>
                <span class="glass-sheen" aria-hidden="true"></span>
              </div>
              <span class="arch arch-line !inset-[6px]" aria-hidden="true"></span>
            </div>
          </div>
        </div>

        <!-- Property types -->
        <div class="mt-3 grid grid-cols-2 gap-3 sm:mt-5 sm:gap-5" data-reveal>
          <div class="liquid-light rounded-[1.25rem] p-4 sm:p-5">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-gold/15 text-gold-700"><?= icon('design', 'h-5 w-5') ?></span>
            <p class="mt-4 font-medium">Residential</p>
            <p class="mt-1 text-sm text-ink/60">Houses &amp; apartments</p>
          </div>
          <div class="liquid-light rounded-[1.25rem] p-4 sm:p-5">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-gold/15 text-gold-700"><?= icon('fabric', 'h-5 w-5') ?></span>
            <p class="mt-4 font-medium">Commercial</p>
            <p class="mt-1 text-sm text-ink/60">Offices, retail &amp; buildings</p>
          </div>
        </div>
      </div>

      <!-- Copy -->
      <div class="flex flex-col lg:col-span-5 lg:col-start-8">
        <p class="lead text-ink/80" data-reveal>
          AM99 provides glass, aluminium, uPVC window and door solutions, and specialized installations for residential and commercial properties in Lahore. From modern window systems and custom glass features to functional doors and architectural installations, we help turn your requirements into practical, well-finished results.
        </p>
        <p class="mt-5 text-ink/65" data-reveal>
          We focus on understanding each project, selecting suitable materials, taking accurate measurements, and delivering installations that complement the space and its intended use.
        </p>

        <ul class="mt-10">
          <?php foreach ($ABOUT_POINTS as $i => $pt): ?>
            <li class="flex items-center gap-5 border-t border-ink/15 py-4 last:border-b" data-reveal>
              <span class="font-mono text-label text-gold-600">0<?= $i + 1 ?></span>
              <span class="text-lg"><?= e($pt) ?></span>
              <?= icon('check', 'ml-auto h-4 w-4 text-gold-600') ?>
            </li>
          <?php endforeach; ?>
        </ul>

        <div class="mt-10 flex flex-wrap gap-3" data-reveal>
          <a href="<?= e(url('about-us/')) ?>" class="btn btn-ink"><span>Discover More</span><span class="arrow">→</span></a>
          <a href="<?= e(url('contact-us/')) ?>" class="btn btn-ghost-dark"><span>Talk to our team</span></a>
        </div>
      </div>
    </div>
  </div>
</section>
