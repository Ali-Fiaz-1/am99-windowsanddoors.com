<?php defined("ROOT_PATH") or exit;
/** @var array $SITE @var array $NAV @var array $SERVICES @var array $SEO */
$page_title = $page_title ?? $SITE['name'];
$page_desc  = $page_desc ?? ($SEO['default_desc'] ?: 'Custom glass, aluminium and uPVC windows, doors and architectural installations for homes and businesses in Lahore.');
$canonical  = (isset($_SERVER['HTTP_HOST']) ? ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] : '') . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$origin     = isset($_SERVER['HTTP_HOST']) ? ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] : '';
$og_image   = asset('img/' . ($SEO['default_share'] ?: 'hero-1') . '.webp');
$pub        = published_page();
$page_title = ($pub['seo_title'] ?? '') ?: $page_title;
if ($SEO['title_suffix'] !== '' && !str_contains($page_title, trim($SEO['title_suffix'], ' |-–—'))) $page_title .= ' ' . $SEO['title_suffix'];
$page_desc  = ($pub['meta_desc'] ?? '') ?: $page_desc;
$canonical  = ($pub['canonical'] ?? '') ?: $canonical;
$og_title   = ($pub['og_title'] ?? '') ?: $page_title;
$og_desc    = ($pub['og_desc'] ?? '') ?: $page_desc;
$share      = ($pub['og_image'] ?? '') ?: $og_image;
if (str_starts_with($share, '/') && !str_starts_with($share, '//')) $share = $origin . $share;   // social sites need a full address
$robots     = [!empty($pub['noindex']) ? 'noindex' : '', !empty($pub['nofollow']) ? 'nofollow' : ''];
$robots     = defined('AM99_PREVIEW') || !empty($SEO['discourage']) ? 'noindex, nofollow' : implode(', ', array_filter($robots));
?>
<!doctype html>
<html lang="en-PK" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if ($robots !== ''): ?>
<meta name="robots" content="<?= e($robots) ?>">
<?php endif; ?>
<?php if ($SEO['google_verify'] !== ''): ?><meta name="google-site-verification" content="<?= e($SEO['google_verify']) ?>">
<?php endif; if ($SEO['bing_verify'] !== ''): ?><meta name="msvalidate.01" content="<?= e($SEO['bing_verify']) ?>">
<?php endif; ?>
<meta name="theme-color" content="#14181C">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($og_title) ?>">
<meta property="og:description" content="<?= e($og_desc) ?>">
<meta property="og:image" content="<?= e($share) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('img/favicon-32.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
<script>(function(c){c.replace('no-js','js');try{if(sessionStorage.getItem('am99-intro')||matchMedia('(prefers-reduced-motion: reduce)').matches)c.add('skip-intro')}catch(e){c.add('skip-intro')}})(document.documentElement.classList);</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@300..600&family=Geist+Mono:wght@400;500&display=swap">
<?php if (!empty($preload_hero)): ?>
<link rel="preload" as="image" href="<?= e(asset('img/hero-1-m.webp')) ?>" media="(max-width: 767px)" fetchpriority="high">
<link rel="preload" as="image" href="<?= e(asset('img/hero-1.webp')) ?>" media="(min-width: 768px)" fetchpriority="high">
<?php endif; ?>
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">

<?php // Analytics: nothing is added until an ID is saved in Settings. Never in previews.
if (!defined('AM99_PREVIEW') && $SITE['gtm'] !== ''): ?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s);j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',<?= json_encode($SITE['gtm']) ?>);</script>
<?php endif; if (!defined('AM99_PREVIEW') && $SITE['ga4'] !== ''): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($SITE['ga4']) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',<?= json_encode($SITE['ga4']) ?>);</script>
<?php endif; ?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'HomeAndConstructionBusiness',
    'name' => $SITE['name'],
    'description' => $page_desc,
    'telephone' => substr($SITE['phone_href'], 4),
    'image' => $og_image,
    'logo' => asset('img/logo-am99.png'),
    'parentOrganization' => ['@type' => 'Organization', 'name' => $SITE['parent']],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => preg_replace('/,\s*Lahore\s*$/i', '', $SITE['address']),
        'addressLocality' => 'Lahore',
        'addressRegion' => 'Punjab',
        'addressCountry' => 'PK',
    ],
    'openingHoursSpecification' => [[
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        'opens' => '09:00', 'closes' => '18:00',
    ]],
    'areaServed' => 'Lahore',
    'sameAs' => [$SITE['facebook'], $SITE['instagram']],
] + ($SITE['email'] !== '' ? ['email' => $SITE['email']] : []) + [
], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="<?= e($body_class ?? '') ?>">

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[200] focus:rounded-full focus:bg-gold focus:px-5 focus:py-3 focus:text-ink">Skip to content</a>

<!-- Loader: a misted glass window over the page.
     First visit: condensation drips run down the glass while the AM99 logo is wiped clear in the mist
     (left → right, driven by real load progress) and a gold frame draws round the pane. Then the logo glints,
     a light reflection sweeps across and the mist clears outward from the logo.
     Later pages: the mist clears straight away (CSS only). Leaving a page: the glass mists over again. -->
<?php if (!defined('AM99_PREVIEW')): // the intro would only get in the way of a preview ?>
<div class="loader" id="loader" aria-hidden="true">
  <div class="loader-frost">
    <img src="<?= e(loader_image()) ?>" alt="" class="loader-bg" width="720" height="405" decoding="async" fetchpriority="high">
    <?php foreach ([[9, -4, 46, 7.5, .3, 3], [23, 8, 34, 9, 1.6, 2], [41, -6, 62, 8.5, .9, 4], [58, 14, 28, 7, 2.4, 2], [74, -3, 52, 9.5, .5, 3], [88, 20, 38, 8, 1.9, 3]] as [$x, $y, $len, $d, $dl, $w]): ?>
      <span class="drip" style="--x:<?= $x ?>%;--y:<?= $y ?>%;--len:<?= $len ?>vh;--d:<?= $d ?>s;--delay:<?= $dl ?>s;--w:<?= $w ?>px"></span>
    <?php endforeach; ?>
  </div>
  <div class="loader-window"><img src="<?= e(loader_image(true)) ?>" alt="" class="loader-sharp" width="1280" height="720" decoding="async"></div>
  <svg class="loader-frame" data-loader-frame><rect data-loader-rect pathLength="1" /></svg>
  <div class="loader-sweep"></div>
  <div class="loader-core">
    <img src="<?= e(asset('img/logo-am99.png')) ?>" alt="" width="707" height="346" class="loader-logo">
    <div class="loader-status">
      <span class="loader-count" data-loader-count>000</span>
      <span class="loader-rule"></span>
      <span class="loader-tag">Glass <b>·</b> Windows <b>·</b> Doors</span>
    </div>
  </div>
</div>
<?php endif; ?>


<header class="site-header" id="siteHeader">
  <!-- Info bar -->
  <div class="hdr-top hidden overflow-hidden border-b border-white/10 lg:block">
    <div class="container flex h-11 items-center justify-between font-mono text-[0.6875rem] uppercase tracking-[0.12em] text-white/60">
      <div class="flex items-center gap-8">
        <span class="flex items-center gap-2"><?= icon('pin', 'h-3.5 w-3.5 text-gold') ?><?= e($SITE['address']) ?></span>
        <span class="flex items-center gap-2"><?= icon('clock', 'h-3.5 w-3.5 text-gold') ?><?= e($SITE['hours']) ?></span>
      </div>
      <div class="flex items-center gap-6">
        <a href="<?= e($SITE['phone_href']) ?>" class="link-u text-white/80 hover:text-white">Call: <?= e($SITE['phone']) ?></a>
        <span class="flex items-center gap-4">
          <a href="<?= e($SITE['facebook']) ?>" target="_blank" rel="noopener" aria-label="AM99 on Facebook" class="hover:text-gold"><?= icon('facebook', 'h-3.5 w-3.5') ?></a>
          <a href="<?= e($SITE['instagram']) ?>" target="_blank" rel="noopener" aria-label="AM99 on Instagram" class="hover:text-gold"><?= icon('instagram', 'h-3.5 w-3.5') ?></a>
          <a href="<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp" class="hover:text-gold"><?= icon('whatsapp', 'h-3.5 w-3.5') ?></a>
        </span>
      </div>
    </div>
  </div>

  <!-- Main bar -->
  <div class="hdr-bar container pt-3 lg:pt-4">
    <div class="hdr-capsule liquid flex h-[64px] items-center justify-between gap-6 rounded-full pl-5 pr-2 lg:h-[72px] lg:pl-7">
      <span class="hdr-glass" aria-hidden="true"></span>
      <a href="<?= e(url()) ?>" class="relative z-10 shrink-0" aria-label="<?= e($SITE['name']) ?> — Home">
        <img src="<?= e(asset('img/logo-am99.png')) ?>" alt="<?= e($SITE['name']) ?>" width="707" height="346" class="h-10 w-auto lg:h-12">
      </a>

      <nav class="hidden lg:block" aria-label="Main">
        <ul class="flex items-center gap-9">
          <?php foreach ($NAV as $item): ?>
            <?php if (!empty($item['mega'])): ?>
              <li class="has-mega relative" data-mega>
                <a href="<?= e(url($item[1])) ?>" class="nav-link inline-flex items-center gap-1.5" aria-haspopup="true" aria-expanded="false" <?= is_current($item[1]) ? 'aria-current="page"' : '' ?>>
                  <?= e($item[0]) ?><?= icon('chev', 'h-3.5 w-3.5 transition-transform duration-300') ?>
                </a>
                <div class="mega">
                  <div class="liquid liquid-deep grid grid-cols-[1fr_1fr_1fr_0.9fr] gap-2 rounded-[1.75rem] p-3">
                    <?php foreach ($SERVICES as $svc): ?>
                      <div class="rounded-xl p-3">
                        <a href="<?= e(url($svc['url'])) ?>" class="mb-2 flex items-center gap-2 px-3 pb-3 font-mono text-label uppercase text-gold">
                          <?= e($svc['menu']) ?>
                        </a>
                        <ul>
                          <?php foreach ($svc['items'] as [$label, $href]): ?>
                            <li><a class="mega-link" href="<?= e(url($href)) ?>"><span><?= e($label) ?></span><?= icon('arrow', 'h-4 w-4 shrink-0') ?></a></li>
                          <?php endforeach; ?>
                        </ul>
                      </div>
                    <?php endforeach; ?>
                    <div class="relative flex flex-col justify-end overflow-hidden rounded-xl p-6">
                      <?= img('svc-glass-work', '', ['class' => 'absolute inset-0 h-full w-full rounded-xl object-cover opacity-45', 'sizes' => '300px']) ?>
                      <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/70 to-transparent"></div>
                      <div class="relative">
                        <p class="mb-5 text-xl leading-tight text-white">Not sure which system suits your space?</p>
                        <div class="flex flex-col gap-2">
                          <a href="<?= e(url('contact-us/')) ?>" class="btn btn-gold w-full"><span>Get a Free Quote</span></a>
                          <a href="<?= e(url('services/')) ?>" class="btn btn-ghost-light w-full"><span>All Services</span></a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </li>
            <?php else: ?>
              <li><a href="<?= e(url($item[1])) ?>" class="nav-link" <?= is_current($item[1]) ? 'aria-current="page"' : '' ?>><?= e($item[0]) ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </nav>

      <div class="flex items-center gap-3">
        <a href="<?= e($SITE['phone_href']) ?>" class="hidden items-center gap-2.5 text-sm text-white/85 hover:text-white xl:inline-flex">
          <span class="liquid grid h-10 w-10 place-items-center rounded-full"><?= icon('phone', 'h-4 w-4 text-gold') ?></span>
          <?= e($SITE['phone']) ?>
        </a>
        <a href="<?= e(url('contact-us/')) ?>" class="btn btn-gold btn-3d hidden sm:inline-flex"><span>Get a Quote</span><span class="arrow">→</span></a>
        <button type="button" class="liquid relative z-10 grid h-12 w-12 place-items-center rounded-full lg:hidden" id="menuOpen" aria-label="Open menu" aria-controls="mobileMenu" aria-expanded="false">
          <span class="flex w-5 flex-col gap-[5px]"><i class="block h-px w-full bg-white"></i><i class="block h-px w-full bg-white"></i><i class="ml-auto block h-px w-3/5 bg-white"></i></span>
        </button>
      </div>
    </div>
  </div>
</header>

<!-- Mobile menu: grouped service cards (per client's mobile screenshot) -->
<div class="m-menu" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Menu">
  <div class="shrink-0 px-5 pt-[calc(0.75rem+env(safe-area-inset-top))]">
    <div class="liquid liquid-deep flex h-[64px] items-center justify-between rounded-full pl-5 pr-2">
      <a href="<?= e(url()) ?>" aria-label="Home"><img src="<?= e(asset('img/logo-am99.png')) ?>" alt="<?= e($SITE['name']) ?>" width="707" height="346" class="h-10 w-auto"></a>
      <button type="button" id="menuClose" class="liquid grid h-12 w-12 place-items-center rounded-full text-white" aria-label="Close menu"><?= icon('close', 'h-5 w-5') ?></button>
    </div>
  </div>
  <div class="flex-1 overflow-y-auto overscroll-contain px-5 pb-[calc(2rem+env(safe-area-inset-bottom))] pt-5" data-lenis-prevent>
    <ul class="flex flex-col gap-2.5">
      <?php foreach ($NAV as $item): ?>
        <?php if (!empty($item['mega'])): ?>
          <li class="m-anim">
            <button type="button" class="m-item" id="mSvcToggle" aria-expanded="false" aria-controls="mSvcPanel">
              <?= e($item[0]) ?> <?= icon('chev', 'h-4 w-4 transition-transform duration-300') ?>
            </button>
            <div id="mSvcPanel" class="h-0 overflow-hidden">
              <div class="liquid-light mt-2.5 flex flex-col gap-3 rounded-[1.5rem] p-3">
                <?php foreach ($SERVICES as $key => $svc): ?>
                  <div class="m-group" data-group>
                    <a href="<?= e(url($svc['url'])) ?>" class="!mb-2 !block !py-0 !text-xl font-semibold !text-ink before:!hidden"><?= e($svc['menu']) ?></a>
                    <?php foreach ($svc['items'] as [$label, $href]): ?>
                      <a href="<?= e(url($href)) ?>"><?= e($label) ?></a>
                    <?php endforeach; ?>
                  </div>
                <?php endforeach; ?>
                <a href="<?= e(url('services/')) ?>" class="btn btn-ink w-full"><span>All Services</span><span class="arrow">→</span></a>
              </div>
            </div>
          </li>
        <?php else: ?>
          <li class="m-anim"><a href="<?= e(url($item[1])) ?>" class="m-item" <?= is_current($item[1]) ? 'aria-current="page"' : '' ?>><?= e($item[0]) ?></a></li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
    <div class="m-anim mt-6 grid grid-cols-2 gap-2.5">
      <a href="<?= e($SITE['phone_href']) ?>" class="btn btn-ghost-dark"><span><?= icon('phone', 'h-4 w-4') ?></span><span>Call</span></a>
      <a href="<?= e(url('contact-us/')) ?>" class="btn btn-gold"><span>Get a Quote</span></a>
    </div>
    <div class="m-anim mt-6 space-y-2 text-sm text-ink/60">
      <p class="flex gap-2"><?= icon('pin', 'mt-0.5 h-4 w-4 shrink-0 text-gold-600') ?><?= e($SITE['address']) ?></p>
      <p class="flex gap-2"><?= icon('clock', 'mt-0.5 h-4 w-4 shrink-0 text-gold-600') ?><?= e($SITE['hours']) ?></p>
    </div>
  </div>
</div>

<main id="main">
