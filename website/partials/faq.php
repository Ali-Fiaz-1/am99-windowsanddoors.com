<?php defined("ROOT_PATH") or exit;
/**
 * FAQ accordion with FAQPage schema.
 * @var array $faq  title, intro?, items [[q, a]...], image?, label?, index?, search? (bool), groups? [[name, items]]
 */
$GLOBALS['faq_rendered'] = true;
$groups = $faq['groups'] ?? [['', $faq['items']]];
$all = array_merge(...array_map(fn($g) => $g[1], $groups));
$n = 0;
?>
<section class="relative bg-paper py-24 md:py-32" id="faqs">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60">
      <span class="label" data-reveal><?= e($faq['label'] ?? 'FAQs') ?></span>
      <?php if (!empty($faq['index'])): ?><span class="ml-auto font-mono text-label uppercase" data-reveal><?= e($faq['index']) ?></span><?php endif; ?>
    </div>
    <div class="mt-12 grid gap-14 md:mt-16 lg:grid-cols-12 lg:gap-10">
      <div class="lg:col-span-4">
        <div class="lg:sticky lg:top-32">
          <h2 class="text-h2 font-light text-balance" data-split><?= e($faq['title']) ?></h2>
          <p class="mt-6 text-ink/65" data-reveal><?= e($faq['intro'] ?? 'Planning new windows or doors? Here are the questions we hear most often. Still unsure? Our team is one call away.') ?></p>
          <div class="mt-8 flex flex-wrap gap-3" data-reveal>
            <a href="<?= e($GLOBALS['SITE']['phone_href']) ?>" class="btn btn-ink"><span><?= icon('phone', 'h-4 w-4') ?></span><span><?= e($GLOBALS['SITE']['phone']) ?></span></a>
            <a href="<?= e($GLOBALS['SITE']['whatsapp']) ?>" target="_blank" rel="noopener" class="btn btn-ghost-dark"><span><?= icon('whatsapp', 'h-4 w-4') ?></span><span>WhatsApp</span></a>
          </div>
          <?php if (!empty($faq['image'])): ?>
            <div class="relative mt-12 hidden aspect-[4/3] lg:block" data-clip>
              <div class="arch absolute inset-0 overflow-hidden"><?= media($faq['image'], ['class' => 'h-full w-full object-cover', 'sizes' => '33vw']) ?><span class="glass-sheen"></span></div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="lg:col-span-7 lg:col-start-6">
        <?php if (!empty($faq['search'])): ?>
          <label class="liquid-light mb-8 flex items-center gap-3 rounded-full px-5 py-3.5" data-reveal>
            <svg class="h-5 w-5 shrink-0 text-ink/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <span class="sr-only">Search questions</span>
            <input type="search" placeholder="Search questions — e.g. double glazing, measurement, hours" class="w-full bg-transparent text-base outline-none placeholder:text-ink/40" data-faq-search>
          </label>
          <p class="mb-6 hidden text-ink/60" data-faq-empty>No questions match. <a href="<?= e(url('contact-us/')) ?>" class="link-u text-ink">Ask our team →</a></p>
        <?php endif; ?>
        <div data-faq>
          <?php foreach ($groups as [$gname, $items]): ?>
            <?php if ($gname): ?><h3 class="mb-2 mt-10 font-mono text-label uppercase tracking-[0.16em] text-gold-700 first:mt-0" data-faq-group><?= e($gname) ?></h3><?php endif; ?>
            <?php foreach ($items as [$q, $a]): $open = $n === 0; ?>
              <div class="faq-item <?= $open ? 'is-open' : '' ?>" data-reveal>
                <h3>
                  <button type="button" class="faq-btn" aria-expanded="<?= $open ? 'true' : 'false' ?>" aria-controls="faq-<?= $n ?>" id="faq-q-<?= $n ?>">
                    <span class="flex gap-5"><span class="mt-1.5 font-mono text-label text-gold-600"><?= str_pad((string) ($n + 1), 2, '0', STR_PAD_LEFT) ?></span><span><?= e($q) ?></span></span>
                    <span class="faq-icon" aria-hidden="true"></span>
                  </button>
                </h3>
                <div class="faq-panel" id="faq-<?= $n ?>" role="region" aria-labelledby="faq-q-<?= $n ?>" <?= $open ? 'style="height:auto"' : '' ?>>
                  <p class="max-w-2xl pb-7 pl-11 text-ink/70"><?= e($a) ?></p>
                </div>
              </div>
            <?php $n++; endforeach; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <script type="application/ld+json"><?= json_encode([
      '@context' => 'https://schema.org', '@type' => 'FAQPage',
      'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $all),
  ], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</section>
