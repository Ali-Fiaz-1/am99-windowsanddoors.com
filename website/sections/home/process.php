<?php defined("ROOT_PATH") or exit; /** @var array $PROCESS */ ?>
<section class="relative bg-paper py-24 md:py-36" id="process">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60">
      <span class="label" data-reveal>How It Works</span>
      <span class="ml-auto font-mono text-label uppercase" data-reveal>04 — Our process</span>
    </div>

    <div class="mt-14 grid gap-8 md:mt-20 lg:grid-cols-12">
      <h2 class="text-h2 font-light text-balance lg:col-span-7" data-split>A Clear Process from First Consultation to Final Installation</h2>
      <p class="self-end text-ink/70 lg:col-span-4 lg:col-start-9" data-reveal>Every successful installation starts with understanding the project. Our four-step process helps ensure that the right specifications, materials, and measurements come together for a well-finished result.</p>
    </div>

    <div class="relative mt-20 md:mt-28" data-process>
      <!-- Track (desktop: horizontal, mobile: vertical) -->
      <div class="absolute left-[27px] top-0 h-full w-px bg-ink/15 md:left-0 md:top-[27px] md:h-px md:w-full">
        <i class="absolute inset-0 block origin-top scale-y-0 bg-gold md:origin-left md:scale-x-0 md:scale-y-100" data-process-line></i>
      </div>
      <ol class="relative grid gap-12 md:grid-cols-4 md:gap-8">
        <?php foreach ($PROCESS as [$num, $title, $text]): ?>
          <li class="relative pl-20 md:pl-0" data-step>
            <span class="absolute left-0 top-0 grid h-14 w-14 place-items-center rounded-full border border-ink/20 bg-paper font-mono text-sm transition-colors duration-500 md:static" data-step-dot><?= e($num) ?></span>
            <h3 class="text-h3 font-light md:mt-10"><?= e($title) ?></h3>
            <p class="mt-3 max-w-xs text-ink/65"><?= e($text) ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
