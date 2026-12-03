<?php defined("ROOT_PATH") or exit; /** @var array $post */ ?>
<article class="post-card group" data-reveal>
  <a href="<?= e(url($post['url'])) ?>" class="block">
    <div class="card-3d relative overflow-hidden rounded-[1.25rem]">
      <?= media($post['img'], ['alt' => $post['title'], 'class' => 'post-img aspect-[16/11] w-full object-cover', 'sizes' => '(min-width:768px) 33vw, 100vw']) ?>
      <span class="liquid-chip absolute left-3 top-3"><?= e($post['cats'][0]) ?></span>
    </div>
    <div class="mt-6 flex items-center gap-3 font-mono text-label uppercase text-ink/50">
      <time datetime="<?= e($post['iso']) ?>"><?= e($post['date']) ?></time><span class="h-1 w-1 rounded-full bg-gold"></span><span><?= (int) $post['read'] ?> min read</span>
    </div>
    <h3 class="mt-3 text-[1.5rem] font-light leading-tight tracking-tight transition-colors group-hover:text-gold-700"><?= e($post['title']) ?></h3>
    <p class="mt-3 text-[0.9375rem] text-ink/65"><?= e($post['excerpt']) ?></p>
    <span class="mt-5 inline-flex items-center gap-2 font-mono text-label uppercase"><span class="link-u">Read More</span><?= icon('arrow', 'h-3.5 w-3.5 transition-transform group-hover:translate-x-1') ?></span>
  </a>
</article>
