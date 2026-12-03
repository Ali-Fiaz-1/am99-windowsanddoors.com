<?php defined("ROOT_PATH") or exit;
/** @var array $REVIEWS @var array $SITE @var array|null $GREVIEWS */
$live = $GREVIEWS && !empty($GREVIEWS['reviews']);
$cards = $live
    ? $GREVIEWS['reviews']
    : array_map(fn($r) => ['rating' => 5, 'text' => $r[0], 'name' => $r[1], 'photo' => '', 'author_url' => '', 'when' => $r[2], 'url' => ''], $REVIEWS);
$readUrl  = $GREVIEWS['maps_url'] ?? $SITE['map_link'];
$writeUrl = $GREVIEWS['write_url'] ?? $SITE['map_link'];
?>
<section class="relative overflow-hidden bg-paper-2 py-24 md:py-36" id="reviews">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60">
      <span class="label" data-reveal>Testimonials</span>
      <span class="ml-auto font-mono text-label uppercase" data-reveal>06 — Client stories</span>
    </div>

    <div class="mt-14 grid gap-10 md:mt-20 lg:grid-cols-12 lg:items-end">
      <div class="lg:col-span-6">
        <h2 class="text-h2 font-light" data-split>What Our Clients Say</h2>
        <p class="mt-5 max-w-md text-ink/65" data-reveal>Homeowners and businesses across Lahore on working with AM99 — from first measurement to final finish.</p>
      </div>

      <!-- Google rating summary -->
      <div class="flex flex-wrap items-center justify-between gap-6 lg:col-span-6 lg:justify-end" data-reveal>
        <a href="<?= e($readUrl) ?>" target="_blank" rel="noopener" class="liquid-light group flex items-center gap-5 rounded-[1.5rem] py-4 pl-5 pr-6">
          <span class="grid h-12 w-12 place-items-center rounded-full bg-white shadow-sm"><?= icon('google', 'h-6 w-6') ?></span>
          <?php if ($GREVIEWS && $GREVIEWS['count'] > 0): ?>
            <span>
              <span class="flex items-center gap-2"><span class="text-3xl font-light leading-none"><?= e(number_format($GREVIEWS['rating'], 1)) ?></span><?= stars($GREVIEWS['rating']) ?></span>
              <span class="mt-1 block text-sm text-ink/60">Based on <?= e(number_format($GREVIEWS['count'])) ?> Google reviews</span>
            </span>
          <?php else: ?>
            <span>
              <span class="block font-medium">Google Business Profile</span>
              <span class="mt-0.5 block text-sm text-ink/60">Read our reviews on Google</span>
            </span>
          <?php endif; ?>
          <?= icon('arrow-ur', 'h-4 w-4 text-ink/40 transition-transform group-hover:rotate-45') ?>
        </a>
        <div class="flex items-center gap-3">
          <button type="button" class="grid h-12 w-12 place-items-center rounded-full border border-ink/20 transition-colors hover:border-ink hover:bg-ink hover:text-paper" data-rev-prev aria-label="Previous review"><?= icon('arrow', 'h-4 w-4 rotate-180') ?></button>
          <button type="button" class="grid h-12 w-12 place-items-center rounded-full border border-ink/20 transition-colors hover:border-ink hover:bg-ink hover:text-paper" data-rev-next aria-label="Next review"><?= icon('arrow', 'h-4 w-4') ?></button>
        </div>
      </div>
    </div>

    <div class="no-scrollbar -mx-5 mt-12 flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth scroll-px-5 px-5 pb-2 md:-mx-8 md:mt-14 md:gap-5 md:scroll-px-8 md:px-8" data-rev-track>
      <?php foreach ($cards as $r): ?>
        <figure class="review-card w-[86%] shrink-0 snap-start sm:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)]" data-reveal>
          <div class="flex items-center justify-between">
            <?= stars((float) $r['rating']) ?>
            <?= icon('google', 'h-5 w-5') ?>
          </div>
          <blockquote class="mt-7 flex-1 text-[1.1875rem] font-light leading-snug text-ink">
            <p class="line-clamp-[8]">“<?= e($r['text']) ?>”</p>
          </blockquote>
          <figcaption class="mt-8 flex items-center gap-4 border-t border-ink/10 pt-5">
            <?php if ($r['photo']): ?>
              <img src="<?= e($r['photo']) ?>" alt="" width="44" height="44" loading="lazy" referrerpolicy="no-referrer" class="h-11 w-11 rounded-full object-cover">
            <?php else: ?>
              <span class="grid h-11 w-11 place-items-center rounded-full bg-ink font-medium text-gold"><?= e(mb_substr($r['name'], 0, 1)) ?></span>
            <?php endif; ?>
            <span class="min-w-0">
              <?php if ($r['author_url']): ?>
                <a href="<?= e($r['author_url']) ?>" target="_blank" rel="noopener nofollow" class="block truncate font-medium hover:underline"><?= e($r['name']) ?></a>
              <?php else: ?>
                <span class="block truncate font-medium"><?= e($r['name']) ?></span>
              <?php endif; ?>
              <span class="block text-sm text-ink/55"><?= e($r['when']) ?></span>
            </span>
          </figcaption>
        </figure>
      <?php endforeach; ?>

      <!-- Write-a-review card -->
      <div class="card-3d relative flex w-[86%] shrink-0 snap-start flex-col justify-between overflow-hidden rounded-2xl bg-ink p-7 text-white sm:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)]" data-reveal>
        <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-gold/20 blur-3xl" aria-hidden="true"></div>
        <div class="relative">
          <span class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1.5 text-sm font-medium text-ink"><?= icon('google', 'h-4 w-4') ?> Google Reviews</span>
          <p class="mt-8 text-2xl font-light leading-snug">Worked with AM99? Share your experience on Google.</p>
          <p class="mt-3 text-sm text-white/55">Your feedback helps other homeowners and businesses in Lahore choose with confidence.</p>
        </div>
        <div class="relative mt-10 flex flex-col gap-2">
          <a href="<?= e($writeUrl) ?>" target="_blank" rel="noopener" class="btn btn-gold w-full"><span>Write a Review</span><span class="arrow">→</span></a>
          <a href="<?= e($readUrl) ?>" target="_blank" rel="noopener" class="btn btn-ghost-light w-full"><span>Read All Reviews</span></a>
        </div>
      </div>
    </div>

    <?php if ($live): ?>
      <p class="mt-6 text-xs text-ink/45">Reviews from Google. Shown as published on our Google Business Profile.</p>
    <?php endif; ?>
  </div>
</section>
