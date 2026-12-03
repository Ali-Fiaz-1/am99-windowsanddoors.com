<?php defined("ROOT_PATH") or exit; /** @var array $PROJECTS */ ?>
<section class="relative bg-paper py-24 md:py-36" id="projects">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60">
      <span class="label" data-reveal>Our Projects</span>
      <span class="ml-auto font-mono text-label uppercase" data-reveal>05 — Selected work</span>
    </div>

    <div class="mt-14 grid gap-8 md:mt-20 lg:grid-cols-12">
      <div class="lg:col-span-5 lg:col-start-6">
        <h2 class="text-h2 font-light text-balance" data-split>Recent Window &amp; Door Installations</h2>
        <div class="mt-8 flex flex-wrap gap-3" data-reveal>
          <a href="<?= e(url('projects/')) ?>" class="btn btn-ink"><span>View All Projects</span><span class="arrow">→</span></a>
          <a href="<?= e(url('contact-us/')) ?>" class="btn btn-ghost-dark"><span>Start Your Project</span></a>
        </div>
      </div>
    </div>

    <!-- Project list (desktop shows floating preview on hover) -->
    <div class="relative isolate mt-16 md:mt-24" data-proj-list>
      <?php foreach ($PROJECTS as $i => [$name, $img, $type, $tags, $alt]): ?>
        <a href="<?= e(url('projects/')) ?>" class="proj-row group" data-proj="<?= $i ?>" data-reveal>
          <span class="col-span-12 overflow-hidden rounded-xl md:hidden">
            <?= img($img, $alt, ['class' => 'aspect-[16/10] w-full object-cover', 'sizes' => '100vw']) ?>
          </span>
          <span class="col-span-1 hidden font-mono text-label text-ink/45 md:block">0<?= $i + 1 ?></span>
          <span class="proj-name col-span-10 text-[clamp(1.375rem,2.4vw,2.125rem)] font-light tracking-tight md:col-span-5"><?= e($name) ?></span>
          <span class="col-span-12 flex flex-wrap gap-2 md:col-span-4">
            <?php foreach ($tags as $t): ?><span class="tag"><?= e($t) ?></span><?php endforeach; ?>
          </span>
          <span class="col-span-2 hidden items-center justify-end gap-4 md:flex">
            <span class="font-mono text-label uppercase text-ink/50"><?= e($type) ?></span>
            <span class="grid h-10 w-10 place-items-center rounded-full border border-ink/20 transition-all duration-500 group-hover:rotate-45 group-hover:border-gold group-hover:bg-gold"><?= icon('arrow-ur', 'h-4 w-4') ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Paired gallery -->
    <div class="mt-16 grid gap-5 md:mt-24 md:grid-cols-12">
      <div class="overflow-hidden rounded-[1.25rem] md:col-span-5" data-clip>
        <?= img('proj-glass-entrance-interior', 'Interior view of a glass entrance with polished pull handles', ['class' => 'aspect-[4/5] h-full w-full object-cover', 'sizes' => '(min-width:768px) 40vw, 100vw']) ?>
      </div>
      <div class="flex flex-col gap-5 md:col-span-7">
        <div class="overflow-hidden rounded-[1.25rem]" data-clip>
          <?= img('gallery-residential-entrance', 'Modern residential entrance with a glass door and stone surround', ['class' => 'aspect-[16/11] w-full object-cover object-[50%_35%]', 'sizes' => '(min-width:768px) 58vw, 100vw']) ?>
        </div>
        <p class="max-w-md text-ink/60 md:ml-auto" data-reveal>Every frame is measured on site and fabricated to size — from single windows to full façades for homes, offices and commercial buildings.</p>
      </div>
    </div>
  </div>

  <div class="proj-preview" data-proj-preview aria-hidden="true">
    <?php foreach ($PROJECTS as $i => $p): ?>
      <?= img($p[1], '', ['sizes' => '340px', 'attrs' => 'data-preview="' . $i . '"']) ?>
    <?php endforeach; ?>
  </div>
</section>
