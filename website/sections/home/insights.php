<?php defined("ROOT_PATH") or exit; /** @var array $POSTS */ ?>
<section class="relative bg-paper-2 py-24 md:py-36" id="insights">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60">
      <span class="label" data-reveal>Latest Insights</span>
      <span class="ml-auto font-mono text-label uppercase" data-reveal>08 — Journal</span>
    </div>

    <div class="mt-14 flex flex-wrap items-end justify-between gap-8 md:mt-20">
      <div class="max-w-2xl">
        <h2 class="text-h2 font-light" data-split>News, Tips &amp; Updates</h2>
        <p class="mt-5 text-ink/65" data-reveal>Advice on choosing, caring for and upgrading your windows and doors.</p>
      </div>
      <a href="<?= e(url('blog/')) ?>" class="btn btn-ghost-dark" data-reveal><span>View All Articles</span><span class="arrow">→</span></a>
    </div>

    <div class="mt-14 grid gap-10 md:grid-cols-3 md:gap-6">
      <?php foreach (array_slice($POSTS, 0, 3) as $post) require ROOT_PATH . '/partials/post-card.php'; ?>
    </div>
  </div>
</section>
