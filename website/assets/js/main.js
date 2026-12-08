/* AM99 Windows & Doors — interactions & motion
 * GSAP 3 + ScrollTrigger + Lenis. Everything degrades gracefully:
 * content is only hidden for animation once GSAP has loaded (html.anim-ready),
 * and reduced-motion users get the static page.
 */
(() => {
  'use strict';

  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const root = document.documentElement;
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const hasGSAP = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';
  const animate = hasGSAP && !reduce;

  let lenis = null;

  /* ------------------------------------------------------------------ */
  /* Setup                                                              */
  /* ------------------------------------------------------------------ */
  if (animate) {
    gsap.registerPlugin(ScrollTrigger);
    gsap.defaults({ ease: 'expo.out', duration: 1.1 });
    root.classList.add('anim-ready');

    if (typeof window.Lenis !== 'undefined') {
      lenis = new Lenis({ duration: 1.15, easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true });
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add((time) => lenis.raf(time * 1000));
      gsap.ticker.lagSmoothing(0);
    }
  }

  const scrollToTarget = (target) => {
    const offset = -80;
    if (lenis) lenis.scrollTo(target, { offset, duration: 1.4 });
    else {
      const el = typeof target === 'number' ? null : target;
      const y = el ? el.getBoundingClientRect().top + window.scrollY + offset : target;
      window.scrollTo({ top: y, behavior: reduce ? 'auto' : 'smooth' });
    }
  };

  // In-page anchors
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href^="#"]');
    if (!a) return;
    const id = a.getAttribute('href');
    if (id.length < 2) return;
    const el = document.getElementById(id.slice(1));
    if (!el) return;
    e.preventDefault();
    scrollToTarget(el);
  });

  /* ------------------------------------------------------------------ */
  /* Split headings: [data-split] → masked words                         */
  /* ------------------------------------------------------------------ */
  $$('[data-split]').forEach((el) => {
    const words = el.textContent.trim().split(/\s+/);
    el.setAttribute('aria-label', el.textContent.trim());
    el.innerHTML = words.map((w) => `<span class="split-line inline-block align-top" aria-hidden="true"><span>${w.replace(/&/g, '&amp;').replace(/</g, '&lt;')}</span></span>`).join(' ');
  });

  /* ------------------------------------------------------------------ */
  /* Header                                                              */
  /* ------------------------------------------------------------------ */
  const header = $('#siteHeader');
  let lastY = window.scrollY;
  let menuOpen = false;
  const onScroll = () => {
    const y = window.scrollY;
    header.classList.toggle('is-scrolled', y > 40);
    const goingDown = y > lastY;
    header.classList.toggle('is-hidden', goingDown && y > 500 && !menuOpen && !header.matches(':hover'));
    lastY = y;
    $('#toTop')?.classList.toggle('is-on', y > window.innerHeight);
    $('#waFab')?.classList.toggle('is-on', y > window.innerHeight * 0.6 || !$('[data-hero]'));
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  $('#toTop')?.addEventListener('click', () => scrollToTarget(0));

  // Mega menu aria state
  $$('[data-mega]').forEach((li) => {
    const trigger = li.querySelector('a');
    const set = (v) => trigger.setAttribute('aria-expanded', String(v));
    li.addEventListener('mouseenter', () => set(true));
    li.addEventListener('mouseleave', () => { set(false); li.classList.remove('is-open'); });
    li.addEventListener('focusin', () => set(true));
    li.addEventListener('focusout', (e) => { if (!li.contains(e.relatedTarget)) set(false); });
    li.addEventListener('keydown', (e) => { if (e.key === 'Escape') { set(false); trigger.focus(); li.classList.remove('is-open'); trigger.blur(); } });
  });

  /* ------------------------------------------------------------------ */
  /* Mobile menu                                                         */
  /* ------------------------------------------------------------------ */
  const mMenu = $('#mobileMenu');
  const mOpenBtn = $('#menuOpen');
  const mCloseBtn = $('#menuClose');
  const openMenu = () => {
    menuOpen = true;
    mMenu.classList.add('is-open');
    mOpenBtn.setAttribute('aria-expanded', 'true');
    lenis?.stop();
    document.body.style.overflow = 'hidden';
    if (animate) {
      gsap.fromTo(mMenu, { clipPath: 'inset(0 0 100% 0)' }, { clipPath: 'inset(0 0 0% 0)', duration: 0.8, ease: 'expo.inOut' });
      gsap.fromTo($$('.m-anim', mMenu), { y: 24, opacity: 0 }, { y: 0, opacity: 1, stagger: 0.05, delay: 0.35, duration: 0.8 });
    } else mMenu.style.clipPath = 'none';
    setTimeout(() => mCloseBtn.focus(), 50);
  };
  const closeMenu = () => {
    if (!menuOpen) return;
    menuOpen = false;
    mOpenBtn.setAttribute('aria-expanded', 'false');
    lenis?.start();
    document.body.style.overflow = '';
    const done = () => { mMenu.classList.remove('is-open'); mOpenBtn.focus(); };
    if (animate) gsap.to(mMenu, { clipPath: 'inset(0 0 100% 0)', duration: 0.6, ease: 'expo.inOut', onComplete: done });
    else { mMenu.style.clipPath = ''; done(); }
  };
  mOpenBtn?.addEventListener('click', openMenu);
  mCloseBtn?.addEventListener('click', closeMenu);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMenu(); });
  mMenu?.addEventListener('click', (e) => { if (e.target.closest('a')) closeMenu(); });
  window.addEventListener('resize', () => { if (window.innerWidth >= 1024) closeMenu(); });

  const svcToggle = $('#mSvcToggle');
  const svcPanel = $('#mSvcPanel');
  svcToggle?.addEventListener('click', () => {
    const open = svcToggle.getAttribute('aria-expanded') !== 'true';
    svcToggle.setAttribute('aria-expanded', String(open));
    svcToggle.querySelector('svg').style.transform = open ? 'rotate(180deg)' : '';
    if (animate) gsap.to(svcPanel, { height: open ? 'auto' : 0, duration: 0.6, ease: 'expo.out' });
    else svcPanel.style.height = open ? 'auto' : '0';
  });
  $$('[data-group]').forEach((g) => {
    const on = () => { $$('[data-group]').forEach((x) => x.classList.remove('is-active')); g.classList.add('is-active'); };
    g.addEventListener('touchstart', on, { passive: true });
    g.addEventListener('mouseenter', on);
  });

  /* ------------------------------------------------------------------ */
  /* Hero slideshow                                                      */
  /* ------------------------------------------------------------------ */
  const hero = $('[data-hero]');
  const initHeroSlider = () => {
    if (!hero) return;
    const slides = $$('[data-slide]', hero);
    const dots = $$('[data-hero-dot]', hero);
    const idxEl = $('[data-hero-index]', hero);
    const capEl = $('[data-hero-caption]', hero);
    const DURATION = 6.5;
    let current = 0;
    let progressTween = null;
    let timer = null;
    let paused = false;

    const subEl = $('[data-hero-sub]', hero);

    // Slides 2–3 ship without a real src (keeps the first paint light); fetch them right after load.
    const loadSlide = (s) => {
      $$('source[data-srcset]', s).forEach((el) => { el.srcset = el.dataset.srcset; el.removeAttribute('data-srcset'); });
      $$('img[data-src]', s).forEach((im) => { im.src = im.dataset.src; im.removeAttribute('data-src'); });
    };
    const loadRest = () => slides.forEach(loadSlide);
    if (document.readyState === 'complete') setTimeout(loadRest, 300);
    else window.addEventListener('load', () => setTimeout(loadRest, 300), { once: true });

    const setDots = (i) => dots.forEach((d, n) => {
      const bar = d.querySelector('i');
      d.classList.toggle('is-current', n === i);
      d.setAttribute('aria-current', n === i ? 'true' : 'false');
      if (animate) gsap.set(bar, { scaleX: n < i ? 1 : 0 });
      else bar.style.transform = `scaleX(${n <= i ? 1 : 0})`;
    });

    const runProgress = () => {
      if (!animate) return;
      progressTween?.kill();
      const bar = dots[current]?.querySelector('i');
      progressTween = gsap.fromTo(bar, { scaleX: 0 }, { scaleX: 1, duration: DURATION, ease: 'none', paused, onComplete: () => go(current + 1) });
    };

    const go = (next) => {
      next = (next + slides.length) % slides.length;
      if (next === current) return;
      const prev = slides[current];
      const incoming = slides[next];
      current = next;
      // make sure the incoming slide's image is requested (normally already fetched after load)
      loadSlide(incoming);
      $$('img', incoming).forEach((im) => { im.loading = 'eager'; });
      if (animate) {
        gsap.set(incoming, { zIndex: 2 });
        gsap.set(prev, { zIndex: 1 });
        gsap.fromTo(incoming, { opacity: 0 }, { opacity: 1, duration: 1.6, ease: 'power2.inOut', onComplete: () => { prev.classList.remove('is-active'); gsap.set(prev, { opacity: 0 }); } });
        gsap.fromTo($('img', incoming), { scale: 1.14 }, { scale: 1, duration: DURATION + 2, ease: 'none' });
        gsap.fromTo(capEl, { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: 0.8, delay: 0.3 });
      } else {
        prev.classList.remove('is-active');
      }
      incoming.classList.add('is-active');
      idxEl.textContent = String(current + 1).padStart(2, '0');
      capEl.textContent = incoming.dataset.caption || '';
      if (subEl) subEl.textContent = incoming.dataset.meta || '';
      setDots(current);
      if (animate) runProgress();
    };

    dots.forEach((d) => d.addEventListener('click', () => go(Number(d.dataset.heroDot))));

    if (animate) {
      gsap.fromTo($('img', slides[0]), { scale: 1.14 }, { scale: 1, duration: DURATION + 2, ease: 'none' });
      setDots(0);
      runProgress();
      ScrollTrigger.create({
        trigger: hero, start: 'top top', end: 'bottom top',
        onLeave: () => { paused = true; progressTween?.pause(); },
        onEnterBack: () => { paused = false; progressTween?.resume(); },
      });
      document.addEventListener('visibilitychange', () => {
        if (document.hidden) progressTween?.pause(); else if (!paused) progressTween?.resume();
      });
    } else {
      setDots(0);
      if (!reduce) timer = setInterval(() => go(current + 1), DURATION * 1000);
    }
  };

  const heroIntro = () => {
    const top = hero || $('[data-page-hero]');
    if (!top || !animate) return;
    const tl = gsap.timeline({ defaults: { ease: 'expo.out' }, delay: seen ? 0.25 : 0 });
    tl.fromTo('[data-hero-media]', { scale: 1.08 }, { scale: 1, duration: 2.2 }, 0)
      .to('[data-hero-title] .split-line > span', { y: 0, stagger: 0.06, duration: 1.4 }, 0.35)
      .fromTo('[data-hero-fade]', { y: 26, opacity: 0 }, { y: 0, opacity: 1, stagger: 0.1, duration: 1.2 }, 0.75);

    // Scroll-out parallax
    gsap.to('[data-hero-media]', { yPercent: 18, ease: 'none', scrollTrigger: { trigger: top, start: 'top top', end: 'bottom top', scrub: true } });
  };

  /* ------------------------------------------------------------------ */
  /* Loader — misted glass window                                        */
  /*  · first visit: gold frame draws around the pane with real loading,  */
  /*    then a light sweep and the mist clears from the centre            */
  /*  · later pages: mist clears in CSS (see .skip-intro)                 */
  /*  · internal navigation: the glass mists over, then the next page     */
  /*    clears it                                                         */
  /* ------------------------------------------------------------------ */
  const loader = $('#loader');
  const startPage = () => { heroIntro(); initHeroSlider(); };
  const seen = root.classList.contains('skip-intro');
  try { sessionStorage.setItem('am99-intro', '1'); } catch (_) { /* private mode */ }

  const frameSvg = loader ? $('[data-loader-frame]', loader) : null;
  const frameRect = loader ? $('[data-loader-rect]', loader) : null;
  const sizeFrame = () => {
    if (!frameSvg) return;
    const w = window.innerWidth, h = window.innerHeight, m = w < 768 ? 10 : 18;
    if (w < 80 || h < 80) return; // window not laid out yet (e.g. background tab)
    frameSvg.setAttribute('viewBox', `0 0 ${w} ${h}`);
    Object.entries({ x: m, y: m, width: w - m * 2, height: h - m * 2, rx: w < 768 ? 34 : 24 })
      .forEach(([k, v]) => frameRect.setAttribute(k, v));
  };

  const firstVisitIntro = () => {
    const countEl = $('[data-loader-count]', loader);
    sizeFrame();
    window.addEventListener('resize', sizeFrame);
    lenis?.stop();
    // Track what the first screen actually needs: eager images + web fonts.
    const pending = $$('img').filter((im) => im.loading !== 'lazy' && !im.complete);
    let total = pending.length + 1;
    let done = 0;
    const tick = () => { done = Math.min(total, done + 1); };
    pending.forEach((im) => { im.addEventListener('load', tick, { once: true }); im.addEventListener('error', tick, { once: true }); });
    (document.fonts?.ready || Promise.resolve()).then(tick);

    const state = { shown: 0 };
    const t0 = performance.now();
    const MIN = 1100, MAX = 3200;
    const finish = () => {
      gsap.ticker.remove(update);
      countEl.textContent = '100';
      const sweep = $('.loader-sweep', loader);
      gsap.set(sweep, { skewX: -12, xPercent: -60 });
      const frost = $('.loader-frost', loader);
      const win = $('.loader-window', loader);
      const logo = $('.loader-logo', loader);
      const tl = gsap.timeline({ onComplete: () => { loader.style.visibility = 'hidden'; lenis?.start(); window.removeEventListener('resize', sizeFrame); } });
      // 1 · finish the wipe and close the frame
      tl.to(loader, { '--wipe': '112%', duration: 0.3, ease: 'power2.out' }, 0)
        .to(frameRect, { strokeDashoffset: 0, duration: 0.3, ease: 'none' }, 0)
      // 2 · the wiped logo catches the light (glint), status fades
        .to(logo, { opacity: 0.95, duration: 0.25, ease: 'power2.out' }, 0.25)
        .to('.loader-sharp', { filter: 'brightness(1.9) contrast(1.05) saturate(1.1)', duration: 0.25, ease: 'power2.out' }, 0.25)
        .to('.loader-status', { opacity: 0, y: 8, duration: 0.4, ease: 'power2.in' }, 0.25)
        .to(logo, { opacity: 0, duration: 0.6, ease: 'power2.inOut' }, 0.55)
      // 3 · a reflection sweeps across the pane
        .to(sweep, { opacity: 1, duration: 0.25 }, 0.4)
        .to(sweep, { xPercent: 60, duration: 1.15, ease: 'power2.inOut' }, 0.4)
        .to(sweep, { opacity: 0, duration: 0.35 }, 1.2)
      // 4 · the mist clears outward from the logo while the pane drifts towards you
        .to(loader, { '--clear': '140%', duration: 1.45, ease: 'power3.inOut' }, 0.6)
        .to(frost, { scale: 1.06, duration: 1.45, ease: 'power2.inOut' }, 0.6)
        .to(win, { opacity: 0, duration: 0.5, ease: 'power2.inOut' }, 0.7)
        .to(frameSvg, { opacity: 0, duration: 0.7, ease: 'power2.out' }, 0.85)
        .add(startPage, 1.05);
    };
    const update = () => {
      const elapsed = performance.now() - t0;
      const real = done / total;
      const timeCap = Math.min(1, elapsed / MIN);          // never faster than MIN
      const target = elapsed > MAX ? 1 : Math.min(real, timeCap);
      state.shown += (target - state.shown) * 0.12;
      if (target === 1 && state.shown > 0.995) state.shown = 1;
      countEl.textContent = String(Math.round(state.shown * 100)).padStart(3, '0');
      frameRect.style.strokeDashoffset = String(1 - state.shown);
      loader.style.setProperty('--wipe', (-12 + state.shown * 112).toFixed(2) + '%'); // logo wiped clear with progress
      if (state.shown >= 1) finish();
    };
    gsap.fromTo('.loader-logo', { opacity: 0, scale: 0.97 }, { opacity: 0.22, scale: 1, duration: 1.1, ease: 'expo.out' });
    gsap.fromTo('.loader-status', { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.9, delay: 0.2, ease: 'expo.out' });
    gsap.ticker.add(update);
  };

  if (!loader) startPage();
  else if (!animate) { loader.remove(); startPage(); }
  else if (seen) startPage();
  else firstVisitIntro();

  // Mist the glass over before leaving for another page on this site.
  let leaving = false;
  const closeDoorsAndGo = (href) => {
    if (!loader || !animate) { window.location.href = href; return; }
    if (leaving) return;
    leaving = true;
    loader.classList.add('is-closing');
    loader.style.visibility = 'visible';
    gsap.killTweensOf(loader);
    gsap.fromTo(loader, { '--clear': '140%' }, { '--clear': '-20%', duration: 0.55, ease: 'power2.inOut', onComplete: () => { window.location.href = href; } });
  };
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    if (a.target && a.target !== '_self') return;
    if (a.hasAttribute('download') || a.getAttribute('href').startsWith('#')) return;
    const u = new URL(a.href, location.href);
    if (u.origin !== location.origin || /\.(pdf|jpe?g|png|webp|mp4|zip)$/i.test(u.pathname)) return;
    if (u.pathname === location.pathname && u.hash) return; // same-page anchor
    e.preventDefault();
    closeDoorsAndGo(u.href);
  });
  // Coming back via the browser's back button restores a cached page — clear the glass.
  window.addEventListener('pageshow', (e) => {
    if (!e.persisted || !loader) return;
    leaving = false;
    loader.classList.remove('is-closing');
    loader.style.visibility = 'hidden';
    loader.style.setProperty('--clear', '140%');
  });

  /* ------------------------------------------------------------------ */
  /* Scroll animations                                                   */
  /* ------------------------------------------------------------------ */
  if (animate) {
    // Generic reveals
    ScrollTrigger.batch('[data-reveal]', {
      start: 'top 88%',
      once: true,
      onEnter: (els) => gsap.to(els, { opacity: 1, y: 0, stagger: 0.09, duration: 1.2, overwrite: true }),
    });

    // Split headings (not hero)
    $$('[data-split]').forEach((el) => {
      gsap.to($$('.split-line > span', el), { y: 0, stagger: 0.045, duration: 1.3, scrollTrigger: { trigger: el, start: 'top 85%', once: true } });
    });

    // Clip reveals
    $$('[data-clip]').forEach((el) => {
      const media = el.querySelector('img, video');
      gsap.to(el, { clipPath: 'inset(0% 0 0 0)', duration: 1.5, ease: 'expo.inOut', scrollTrigger: { trigger: el, start: 'top 85%', once: true } });
      if (media && !media.hasAttribute('data-parallax')) gsap.fromTo(media, { scale: 1.25 }, { scale: 1, duration: 1.8, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 85%', once: true } });
    });

    // Parallax media
    $$('[data-parallax]').forEach((el) => {
      const amt = parseFloat(el.dataset.parallax) || -10;
      gsap.fromTo(el, { yPercent: 0 }, { yPercent: amt, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
    });

    // Word fill
    $$('[data-fill]').forEach((el) => {
      gsap.to($$('.fill-word', el), { opacity: 1, stagger: 0.08, ease: 'none', scrollTrigger: { trigger: el, start: 'top 80%', end: 'bottom 45%', scrub: true } });
    });

    // Marquee — speeds up / reverses with scroll velocity
    $$('[data-marquee]').forEach((track) => {
      const loop = gsap.to(track, { xPercent: -50, duration: 40, ease: 'none', repeat: -1 });
      let dir = 1;
      ScrollTrigger.create({
        trigger: track, start: 'top bottom', end: 'bottom top',
        onUpdate: (self) => {
          const v = self.getVelocity();
          if (v !== 0) dir = v > 0 ? 1 : -1;
          const boost = Math.min(Math.abs(v) / 300, 5);
          gsap.to(loop, { timeScale: dir * (1 + boost), duration: 0.3, overwrite: true, onComplete: () => gsap.to(loop, { timeScale: dir, duration: 1.2 }) });
        },
        onToggle: (self) => (self.isActive ? loop.resume() : loop.pause()),
      });
    });

    const mm = gsap.matchMedia();
    mm.add('(min-width: 768px)', () => {
      // Service cards drift at different speeds
      $$('[data-svc-speed]').forEach((card) => {
        const s = parseFloat(card.dataset.svcSpeed) || 0;
        if (!s) return;
        gsap.fromTo(card, { y: 0 }, { y: s, ease: 'none', scrollTrigger: { trigger: card.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
      });
      // Process line (horizontal)
      const line = $('[data-process-line]');
      if (line) gsap.fromTo(line, { scaleX: 0 }, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: '[data-process]', start: 'top 75%', end: 'bottom 55%', scrub: true } });
    });
    mm.add('(max-width: 767px)', () => {
      const line = $('[data-process-line]');
      if (line) gsap.fromTo(line, { scaleY: 0, scaleX: 1 }, { scaleY: 1, ease: 'none', scrollTrigger: { trigger: '[data-process]', start: 'top 70%', end: 'bottom 60%', scrub: true } });
    });

    // Process steps
    $$('[data-step]').forEach((step) => {
      const dot = $('[data-step-dot]', step);
      gsap.fromTo(step, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 1.2, scrollTrigger: { trigger: step, start: 'top 82%', once: true } });
      ScrollTrigger.create({
        trigger: step, start: 'top 62%',
        onEnter: () => dot.classList.add('!bg-gold', '!border-gold'),
        onLeaveBack: () => dot.classList.remove('!bg-gold', '!border-gold'),
      });
    });

    // Counters
    $$('[data-count]').forEach((el) => {
      const end = parseInt(el.dataset.count, 10) || 0;
      const obj = { v: 0 };
      el.textContent = '0';
      ScrollTrigger.create({
        trigger: el, start: 'top 90%', once: true,
        onEnter: () => gsap.to(obj, { v: end, duration: 2.2, ease: 'power3.out', onUpdate: () => { el.textContent = Math.round(obj.v).toLocaleString('en-US'); } }),
      });
    });

    // Refresh once fonts & late images settle
    document.fonts?.ready.then(() => ScrollTrigger.refresh());
    window.addEventListener('load', () => ScrollTrigger.refresh());
  }

  /* ------------------------------------------------------------------ */
  /* Project hover preview (desktop)                                     */
  /* ------------------------------------------------------------------ */
  const preview = $('[data-proj-preview]');
  if (preview && hasGSAP && finePointer) {
    const xTo = gsap.quickTo(preview, 'x', { duration: 0.5, ease: 'power3' });
    const yTo = gsap.quickTo(preview, 'y', { duration: 0.5, ease: 'power3' });
    const imgs = $$('[data-preview]', preview);
    // Warm the hover photos once the page has finished loading, so the first hover is instant but nothing competes with first paint.
    const warmPreviews = () => setTimeout(() => imgs.forEach((im) => { im.loading = 'eager'; }), 1200);
    if (document.readyState === 'complete') warmPreviews();
    else window.addEventListener('load', warmPreviews, { once: true });
    const list = $('[data-proj-list]');
    gsap.set(preview, { scale: 0.9, opacity: 0, rotate: 0 });

    let mx = -1, my = -1;       // last known pointer position
    let shown = false;
    let current = null;         // project index currently displayed
    let raf = 0;

    const show = (idx) => {
      if (idx !== current) {
        imgs.forEach((im) => im.classList.toggle('is-on', im.dataset.preview === idx));
        current = idx;
      }
      if (!shown) {
        shown = true;
        gsap.to(preview, { opacity: 1, scale: 1, rotate: -3, duration: 0.45, ease: 'power3.out', overwrite: 'auto' });
      }
    };
    const hide = () => {
      if (!shown) return;
      shown = false;
      current = null;
      gsap.to(preview, { opacity: 0, scale: 0.9, rotate: 0, duration: 0.3, ease: 'power2.in', overwrite: 'auto' });
    };
    // Decide from what is *actually under the pointer* — works after fast moves and while scrolling.
    const sync = () => {
      raf = 0;
      if (mx < 0) return hide();
      const row = document.elementFromPoint(mx, my)?.closest('[data-proj]');
      if (row && list.contains(row)) { xTo(mx + 30); yTo(my - 120); show(row.dataset.proj); }
      else hide();
    };
    const queue = () => { if (!raf) raf = requestAnimationFrame(sync); };

    window.addEventListener('mousemove', (e) => { mx = e.clientX; my = e.clientY; queue(); }, { passive: true });
    window.addEventListener('scroll', queue, { passive: true });          // page moves under a still cursor
    lenis?.on('scroll', queue);
    list.addEventListener('mouseleave', hide);
    document.addEventListener('mouseleave', () => { mx = -1; hide(); });   // pointer left the window
    window.addEventListener('blur', () => { mx = -1; hide(); });
    document.addEventListener('visibilitychange', () => { if (document.hidden) { mx = -1; hide(); } });
    window.addEventListener('pagehide', hide);
  }

  /* ------------------------------------------------------------------ */
  /* Reviews slider                                                      */
  /* ------------------------------------------------------------------ */
  const track = $('[data-rev-track]');
  if (track) {
    const step = () => (track.firstElementChild?.getBoundingClientRect().width || 300) + 20;
    const next = () => {
      const max = track.scrollWidth - track.clientWidth - 4;
      track.scrollTo({ left: track.scrollLeft >= max ? 0 : track.scrollLeft + step(), behavior: 'smooth' });
    };
    $('[data-rev-next]')?.addEventListener('click', next);
    $('[data-rev-prev]')?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    let auto = null;
    const startAuto = () => { if (!reduce && !auto) auto = setInterval(next, 5500); };
    const stopAuto = () => { clearInterval(auto); auto = null; };
    ['mouseenter', 'touchstart', 'focusin'].forEach((ev) => track.addEventListener(ev, stopAuto, { passive: true }));
    track.addEventListener('mouseleave', startAuto);
    new IntersectionObserver(([en]) => (en.isIntersecting ? startAuto() : stopAuto()), { threshold: 0.3 }).observe(track);
  }

  /* ------------------------------------------------------------------ */
  /* FAQ accordion                                                       */
  /* ------------------------------------------------------------------ */
  $$('[data-faq]').forEach((wrap) => {
    const items = $$('.faq-item', wrap);
    const setItem = (item, open) => {
      const btn = $('.faq-btn', item);
      const panel = $('.faq-panel', item);
      item.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', String(open));
      if (hasGSAP && !reduce) gsap.to(panel, { height: open ? 'auto' : 0, duration: 0.7, ease: 'expo.out', onComplete: () => ScrollTrigger.refresh() });
      else panel.style.height = open ? 'auto' : '0';
    };
    items.forEach((item) => {
      $('.faq-btn', item).addEventListener('click', () => {
        const willOpen = !item.classList.contains('is-open');
        items.forEach((other) => { if (other !== item && other.classList.contains('is-open')) setItem(other, false); });
        setItem(item, willOpen);
      });
    });
  });

  /* ------------------------------------------------------------------ */
  /* Lazy video autoplay + lazy map                                      */
  /* ------------------------------------------------------------------ */
  $$('[data-autoplay-video]').forEach((video) => {
    let loaded = false;
    new IntersectionObserver(([en]) => {
      if (en.isIntersecting) {
        if (!loaded) {
          $$('source[data-src]', video).forEach((s) => { s.src = s.dataset.src; });
          video.load();
          loaded = true;
        }
        if (!reduce) video.play().catch(() => {});
      } else if (loaded) video.pause();
    }, { rootMargin: '200px 0px', threshold: 0.1 }).observe(video);
  });

  $$('[data-map]').forEach((box) => {
    new IntersectionObserver(([en], obs) => {
      if (!en.isIntersecting) return;
      obs.disconnect();
      const f = document.createElement('iframe');
      f.src = box.dataset.map;
      f.title = box.dataset.mapTitle || 'Map';
      f.loading = 'lazy';
      f.referrerPolicy = 'no-referrer-when-downgrade';
      f.className = 'h-full w-full border-0 ' + (box.hasAttribute('data-map-light') ? 'grayscale-[.35]' : 'grayscale-[.85] invert-[.9] hue-rotate-180 contrast-[.9]');
      f.allowFullscreen = true;
      box.innerHTML = '';
      box.appendChild(f);
    }, { rootMargin: '400px 0px' }).observe(box);
  });

  /* ------------------------------------------------------------------ */
  /* Contact form                                                        */
  /* ------------------------------------------------------------------ */
  $$('select', document).forEach((s) => {
    const sync = () => s.classList.toggle('has-value', !!s.value);
    s.addEventListener('change', sync); sync();
  });

  $$('[data-contact-form]').forEach((form) => {
    const status = $('[data-form-status]', form);
    const btnText = $('[data-submit-text]', form);
    const btn = $('[data-submit]', form);
    const showStatus = (msg, ok) => {
      status.textContent = msg;
      status.className = 'mt-6 rounded-xl border px-4 py-3 text-sm ' + (ok ? 'border-gold/40 bg-gold/10 text-gold-300' : 'border-red-400/40 bg-red-400/10 text-red-200');
    };
    const validate = () => {
      let ok = true;
      const rules = {
        name: (v) => v.trim().length >= 2,
        phone: (v) => /^[+\d][\d\s\-()]{6,}$/.test(v.trim()),
        email: (v) => v.trim() === '' || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()),
      };
      Object.entries(rules).forEach(([name, fn]) => {
        const input = form.elements[name];
        const valid = fn(input.value);
        input.closest('.field').classList.toggle('is-invalid', !valid);
        input.setAttribute('aria-invalid', String(!valid));
        if (!valid && ok) { input.focus(); ok = false; }
      });
      return ok;
    };
    form.addEventListener('input', (e) => e.target.closest('.field')?.classList.remove('is-invalid'));
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!validate()) return;
      btn.disabled = true;
      const original = btnText.textContent;
      btnText.textContent = 'Sending…';
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
          showStatus(data.message || 'Thank you — your request has been received.', true);
          form.reset();
          $$('select', form).forEach((s) => s.classList.remove('has-value'));
        } else {
          showStatus(data.message || 'Sorry, something went wrong. Please call us instead.', false);
        }
      } catch (_) {
        showStatus('Network error — please try again or call us.', false);
      } finally {
        btn.disabled = false;
        btnText.textContent = original;
      }
    });
  });

  /* ------------------------------------------------------------------ */
  /* Inner pages: filters, FAQ search, lightbox, reading progress        */
  /* ------------------------------------------------------------------ */
  const refresh = () => { if (hasGSAP) ScrollTrigger.refresh(); };
  const showItems = (els) => { if (hasGSAP && !reduce) gsap.fromTo(els, { opacity: 0, y: 24 }, { opacity: 1, y: 0, stagger: 0.06, duration: 0.8, overwrite: true }); };

  // Project filter
  const projButtons = $$('[data-filter]');
  projButtons.forEach((b) => b.addEventListener('click', () => {
    projButtons.forEach((x) => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', String(x === b)); });
    const f = b.dataset.filter;
    const shown = [];
    $$('.proj-card').forEach((c) => {
      const on = f === 'all' || c.dataset.cats.split(' ').includes(f);
      c.classList.toggle('is-hidden', !on);
      if (on) shown.push(c);
    });
    showItems(shown); refresh();
  }));

  // Blog category filter
  const postButtons = $$('[data-post-filter]');
  postButtons.forEach((b) => b.addEventListener('click', () => {
    postButtons.forEach((x) => x.classList.toggle('is-active', x === b));
    const f = b.dataset.postFilter;
    const shown = [];
    $$('[data-post-cats]').forEach((c) => {
      const on = f === 'all' || c.dataset.postCats.split('|').includes(f);
      c.classList.toggle('is-hidden', !on);
      if (on) shown.push(c);
    });
    showItems(shown); refresh();
  }));

  // FAQ search
  const faqSearch = $('[data-faq-search]');
  if (faqSearch) {
    const empty = $('[data-faq-empty]');
    faqSearch.addEventListener('input', () => {
      const q = faqSearch.value.trim().toLowerCase();
      let any = false;
      $$('.faq-item').forEach((it) => {
        const on = !q || it.textContent.toLowerCase().includes(q);
        it.style.display = on ? '' : 'none';
        if (on) { any = true; it.style.opacity = 1; it.style.transform = 'none'; }
      });
      $$('[data-faq-group]').forEach((g) => { g.style.display = q ? 'none' : ''; });
      empty?.classList.toggle('hidden', any);
      refresh();
    });
  }

  // Copy link
  $$('[data-copy-link]').forEach((b) => b.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(b.dataset.copyLink); b.classList.add('!bg-gold'); setTimeout(() => b.classList.remove('!bg-gold'), 1200); } catch (_) { /* no clipboard */ }
  }));

  // Reading progress
  const rp = $('[data-read-progress]');
  if (rp) {
    const art = $('.prose-am');
    const upd = () => {
      const r = art.getBoundingClientRect();
      const p = Math.min(1, Math.max(0, (window.innerHeight * 0.3 - r.top) / (r.height - window.innerHeight * 0.4)));
      rp.style.transform = `scaleX(${p})`;
    };
    window.addEventListener('scroll', upd, { passive: true }); upd();
  }

  // Glass lightbox (images grouped by data-lightbox, or a single video)
  const lbLinks = $$('[data-lightbox]');
  const videoBtns = $$('[data-video-open]');
  if (lbLinks.length || videoBtns.length) {
    const lb = document.createElement('div');
    lb.className = 'lb';
    lb.setAttribute('role', 'dialog');
    lb.setAttribute('aria-modal', 'true');
    lb.setAttribute('aria-label', 'Image viewer');
    lb.innerHTML = `
      <div class="lb-stage" data-lb-stage></div>
      <button type="button" class="lb-close liquid grid h-12 w-12 place-items-center rounded-full text-white" aria-label="Close"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
      <div class="lb-bar liquid text-white">
        <button type="button" class="grid h-11 w-11 place-items-center rounded-full hover:bg-white/10" data-lb-prev aria-label="Previous">←</button>
        <span class="min-w-0 truncate px-3 text-sm" data-lb-cap></span>
        <span class="shrink-0 font-mono text-[0.625rem] uppercase tracking-[0.14em] text-white/60" data-lb-count></span>
        <button type="button" class="grid h-11 w-11 place-items-center rounded-full hover:bg-white/10" data-lb-next aria-label="Next">→</button>
      </div>`;
    document.body.appendChild(lb);
    const stage = $('[data-lb-stage]', lb);
    const cap = $('[data-lb-cap]', lb);
    const count = $('[data-lb-count]', lb);
    let items = []; let idx = 0; let lastFocus = null;

    const render = () => {
      const it = items[idx];
      stage.innerHTML = '';
      if (it.video) {
        const v = document.createElement('video');
        v.src = it.video; v.poster = it.poster || ''; v.controls = true; v.playsInline = true; v.preload = 'metadata';
        stage.appendChild(v);
      } else {
        const im = new Image(); im.src = it.src; im.alt = it.cap || ''; im.decoding = 'async';
        stage.appendChild(im);
        if (hasGSAP && !reduce) gsap.fromTo(im, { opacity: 0, scale: 0.97 }, { opacity: 1, scale: 1, duration: 0.5, ease: 'expo.out' });
      }
      cap.textContent = it.cap || '';
      count.textContent = items.length > 1 ? `${idx + 1} / ${items.length}` : '';
      $$('[data-lb-prev],[data-lb-next]', lb).forEach((b) => { b.style.visibility = items.length > 1 ? 'visible' : 'hidden'; });
    };
    const open = (list, i) => {
      items = list; idx = Math.max(0, i); lastFocus = document.activeElement;
      render(); lb.classList.add('is-open'); lenis?.stop(); document.body.style.overflow = 'hidden';
      setTimeout(() => $('.lb-close', lb).focus(), 50);
    };
    const close = () => {
      lb.classList.remove('is-open'); lenis?.start(); document.body.style.overflow = '';
      setTimeout(() => { stage.innerHTML = ''; }, 400);
      lastFocus?.focus?.();
    };
    const step = (d) => { idx = (idx + d + items.length) % items.length; render(); };

    lbLinks.forEach((a) => a.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const group = $$(`[data-lightbox="${a.dataset.lightbox}"]`);
      open(group.map((g) => ({ src: g.href, cap: g.dataset.caption })), group.indexOf(a));
    }));
    videoBtns.forEach((b) => b.addEventListener('click', () => open([{ video: b.dataset.videoOpen, poster: b.dataset.videoPoster, cap: 'Commercial Glass Entrance — door operation' }], 0)));
    $('.lb-close', lb).addEventListener('click', close);
    $('[data-lb-prev]', lb).addEventListener('click', () => step(-1));
    $('[data-lb-next]', lb).addEventListener('click', () => step(1));
    lb.addEventListener('click', (e) => { if (e.target === lb || e.target === stage) close(); });
    document.addEventListener('keydown', (e) => {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') step(-1);
      if (e.key === 'ArrowRight') step(1);
    });
    let sx = null;
    lb.addEventListener('touchstart', (e) => { sx = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', (e) => { if (sx === null) return; const dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50 && items.length > 1) step(dx < 0 ? 1 : -1); sx = null; });
  }
})();
