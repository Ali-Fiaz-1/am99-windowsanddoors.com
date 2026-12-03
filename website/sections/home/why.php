<?php defined("ROOT_PATH") or exit; /** @var array $WHY */ ?>
<section class="relative isolate mx-2 my-2 overflow-hidden rounded-[1.75rem] bg-ink py-24 text-white md:mx-4 md:my-4 md:rounded-[2.5rem] md:py-36" id="why-us">
  <div class="absolute inset-0 -z-10 bg-[radial-gradient(90%_70%_at_10%_0%,rgba(91,107,120,.45),transparent_60%),radial-gradient(60%_50%_at_100%_100%,rgba(214,177,91,.10),transparent_60%)]"></div>
  <div class="container">
    <div class="section-rule border-white/15 text-white/60">
      <span class="label" data-reveal>Why Choose Us</span>
      <span class="ml-auto font-mono text-label uppercase" data-reveal>03 — The AM99 difference</span>
    </div>

    <div class="mt-14 grid gap-14 md:mt-20 lg:grid-cols-12 lg:gap-10">
      <!-- Left: heading + video -->
      <div class="lg:col-span-5">
        <h2 class="text-h2 font-light text-balance" data-split>Thoughtful Design. Quality Workmanship. Professional Installation.</h2>
        <p class="mt-7 max-w-md text-white/65" data-reveal>Choosing the right glass and window company matters. AM99 focuses on practical solutions, careful execution, and dependable project assistance to help bring your ideas to life.</p>

        <figure class="card-3d relative mt-12 max-w-sm overflow-hidden rounded-[1.25rem] border border-white/10" data-clip>
          <video class="aspect-[9/14] w-full object-cover" muted loop playsinline preload="none"
                 poster="<?= e(asset('img/video-poster.webp')) ?>" data-autoplay-video
                 aria-label="Client demonstration of a commercial glass entrance door opening">
            <source data-src="<?= e(asset('video/glass-entrance.mp4')) ?>" type="video/mp4">
          </video>
          <figcaption class="absolute inset-x-0 bottom-0 flex items-center justify-between bg-gradient-to-t from-ink/90 to-transparent p-5 pt-16">
            <span>
              <span class="block font-mono text-label uppercase text-gold">On site</span>
              <span class="mt-1 block text-sm text-white/85">Commercial Glass Entrance</span>
            </span>
            <span class="grid h-10 w-10 place-items-center rounded-full bg-white/15 backdrop-blur"><?= icon('play', 'h-4 w-4 fill-current') ?></span>
          </figcaption>
        </figure>
      </div>

      <!-- Right: reasons -->
      <div class="flex flex-col lg:col-span-6 lg:col-start-7">
        <div class="grid gap-4 sm:grid-cols-2">
          <?php foreach ($WHY as $i => [$ic, $title, $text]): ?>
            <div class="why-card <?= $i % 2 ? 'sm:mt-12 sm:-mb-12' : '' ?>" data-reveal>
              <div class="flex items-start justify-between">
                <span class="grid h-14 w-14 place-items-center rounded-full border border-gold/40 text-gold"><?= icon($ic, 'h-6 w-6') ?></span>
                <span class="font-mono text-label text-white/40">0<?= $i + 1 ?></span>
              </div>
              <h3 class="mt-10 text-2xl font-light"><?= e($title) ?></h3>
              <p class="mt-3 text-[0.9375rem] leading-relaxed text-white/60"><?= e($text) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="mt-20 flex flex-wrap items-center gap-6" data-reveal>
          <a href="<?= e(url('contact-us/')) ?>" class="btn btn-gold"><span>Request a Free Quote</span><span class="arrow">→</span></a>
          <p class="text-sm text-white/50">Residential &amp; commercial projects across Lahore.</p>
        </div>
      </div>
    </div>
  </div>
</section>
