<?php
/**
 * Digital Teenz Academy – premium animation layer
 * Usage: put this file in /resources/views/includes/ and add, just before </body> in public-layout.php:
 *     <?php include __DIR__ . '/../includes/animations.php'; ?>
 * Stack: GSAP 3 + ScrollTrigger + Lenis (smooth scroll). No other changes needed.
 */
?>
<style>
  /* ---------- Animation layer styles ---------- */
  html.lenis, html.lenis body { height: auto; }
  .lenis.lenis-smooth { scroll-behavior: auto !important; }
  .lenis.lenis-stopped { overflow: hidden; }
  body { overflow-x: clip; }

  #dt-progress {
    position: fixed; top: 0; left: 0; height: 3px; width: 100%;
    background: linear-gradient(90deg, #070049, #3b82f6);
    transform-origin: 0 50%; transform: scaleX(0); z-index: 9999; pointer-events: none;
  }
  #dt-preloader {
    position: fixed; inset: 0; z-index: 10000; background: #070049;
    display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 18px;
  }
  #dt-preloader .dt-pre-logo {
    font-family: var(--font-heading); font-weight: 700; font-size: clamp(1.35rem, 4vw, 1.75rem); line-height: 1.2; color: #fff; letter-spacing: .02em; overflow: hidden; text-align: center; padding: 0 1rem;
  }
  #dt-preloader .dt-pre-logo span { display: inline-block; transform: translateY(110%); }
  #dt-preloader .dt-pre-bar { width: 160px; height: 2px; background: rgba(255,255,255,.15); overflow: hidden; }
  #dt-preloader .dt-pre-bar i { display: block; height: 100%; width: 100%; background: #3b82f6; transform: scaleX(0); transform-origin: 0 50%; }

  .dt-word-wrap { display: inline-block; overflow: hidden; vertical-align: top; padding-bottom: .12em; margin-bottom: -.12em; }
  .dt-word { display: inline-block; will-change: transform; }
  .text-gradient-gold .dt-word {
    background: linear-gradient(135deg, #070049 0%, #2563eb 50%, #1d4ed8 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .dt-line { transform-origin: 0 50%; }
  .dt-card-hover { transition: box-shadow .4s ease; will-change: transform; transform-style: preserve-3d; }
  .dt-img-zoom { overflow: hidden; }
  .dt-img-zoom img { transition: transform .9s cubic-bezier(.2,.7,.2,1); }
  .dt-img-zoom:hover img { transform: scale(1.08); }

  header.dt-header-hidden { transform: translateY(calc(-100% - 20px)); }
  header { transition: transform .5s cubic-bezier(.2,.7,.2,1), box-shadow .4s ease, background-color .4s ease; }
  header.dt-header-scrolled { box-shadow: 0 8px 30px rgba(7,0,73,.12); }

  .dt-shine { position: relative; overflow: hidden; }
  .dt-shine::after {
    content: ""; position: absolute; top: 0; left: -120%; width: 60%; height: 100%;
    background: linear-gradient(100deg, transparent, rgba(255,255,255,.45), transparent);
    transform: skewX(-20deg); transition: left .8s ease;
  }
  .dt-shine:hover::after { left: 140%; }

  @media (prefers-reduced-motion: reduce) {
    #dt-preloader { display: none !important; }
  }
</style>

<div id="dt-progress"></div>
<div id="dt-preloader" aria-hidden="true">
  <div class="dt-pre-logo"><?php foreach (str_split('Digital Teenz Academy') as $ch): ?><span><?= $ch === ' ' ? '&nbsp;' : htmlspecialchars($ch) ?></span><?php endforeach; ?></div>
  <div class="dt-pre-bar"><i></i></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
<script>
(function () {
  if (!window.gsap) return;
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce) { document.getElementById('dt-preloader')?.remove(); return; }

  gsap.registerPlugin(ScrollTrigger);
  const $  = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const isTouch = matchMedia('(hover: none)').matches;

  /* ---- Selectors mapped to Digital Teenz Academy markup ---- */
  const SELECTORS = {
    header: 'header',
    sections: 'main > section',
    cards: '.freaky-card, .card, #testimonials article',
    buttons: 'a[class*="btn"], button[class*="btn"], .btn, button[type="submit"]',
    formFields: '#public-enquiry-form input:not([type="hidden"]):not([name="website_url"]), #public-enquiry-form select, #public-enquiry-form textarea, form input:not([type="hidden"]):not([name="website_url"]), form select, form textarea',
  };

  /* ---------- Smooth scroll ---------- */
  const lenis = new Lenis({ duration: 1.15, easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true });
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add(t => lenis.raf(t * 1000));
  gsap.ticker.lagSmoothing(0);
  lenis.stop();

  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const id = a.getAttribute('href');
      if (id.length > 1 && $(id)) { e.preventDefault(); lenis.scrollTo(id, { offset: -80, duration: 1.4 }); }
    });
  });

  /* ---------- Helpers ---------- */
  function splitWords(el) {
    if (!el || el.dataset.dtSplit) return [];
    el.dataset.dtSplit = '1';
    const walk = node => {
      Array.from(node.childNodes).forEach(n => {
        if (n.nodeType === 3) {
          const frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(part => {
            if (!part.trim()) { frag.appendChild(document.createTextNode(part)); return; }
            const wrap = document.createElement('span'); wrap.className = 'dt-word-wrap';
            const w = document.createElement('span'); w.className = 'dt-word'; w.textContent = part;
            wrap.appendChild(w); frag.appendChild(wrap);
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1) walk(n);
      });
    };
    walk(el);
    return $$('.dt-word', el);
  }

  function reveal(targets, trigger, opts = {}) {
    if (!targets || (targets.length === 0)) return;
    gsap.from(targets, Object.assign({
      y: 48, opacity: 0, duration: 1, ease: 'power3.out', stagger: 0.12,
      scrollTrigger: { trigger, start: 'top 85%', once: true },
    }, opts));
  }

  /* ---------- Header: hide on scroll down, show on scroll up ---------- */
  const header = $(SELECTORS.header);
  if (header) {
    let last = 0;
    lenis.on('scroll', ({ scroll, direction }) => {
      header.classList.toggle('dt-header-scrolled', scroll > 20);
      if (scroll > 300 && direction === 1 && scroll > last) header.classList.add('dt-header-hidden');
      else if (direction === -1) header.classList.remove('dt-header-hidden');
      last = scroll;
    });
  }

  /* ---------- Scroll progress ---------- */
  gsap.to('#dt-progress', { scaleX: 1, ease: 'none',
    scrollTrigger: { trigger: document.documentElement, start: 'top top', end: 'bottom bottom', scrub: 0.3 } });

  /* ---------- Hero ---------- */
  function heroIntro() {
    const hero = $$(SELECTORS.sections)[0];
    if (!hero) return;
    const activeSlide = $('.hero-slide.active', hero) || hero;
    const h1 = $('h1', activeSlide);
    const words = splitWords(h1);
    const sub = $$('p', activeSlide);
    const btns = $$(SELECTORS.buttons, activeSlide);
    const tag = $('.section-label, [class*="badge"], [class*="tag"], [class*="eyebrow"]', activeSlide);

    const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });
    if (tag) tl.from(tag, { y: 20, opacity: 0, duration: .8 }, 0);
    if (words.length) tl.from(words, { yPercent: 115, rotate: 4, duration: 1.2, stagger: .07 }, .1);
    if (sub.length) tl.from(sub, { y: 30, opacity: 0, duration: 1, stagger: .1 }, .5);
    if (btns.length) tl.from(btns, { y: 30, opacity: 0, scale: .94, duration: .9, stagger: .12, clearProps: 'transform,opacity' }, .7);

    // background parallax + slow zoom
    const bg = $('img, [class*="bg"], video', activeSlide);
    if (bg) {
      gsap.fromTo(bg, { scale: 1.12 }, { scale: 1, duration: 2.4, ease: 'power2.out' });
      gsap.to(bg, { yPercent: 12, ease: 'none',
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
    }
    gsap.to($$('h1, h1 + p', activeSlide), { yPercent: -8, opacity: .6, ease: 'none',
      scrollTrigger: { trigger: hero, start: 'center top', end: 'bottom top', scrub: true } });
  }

  /* ---------- Generic per-section choreography ---------- */
  function sections() {
    $$(SELECTORS.sections).forEach((sec, i) => {
      if (i === 0 && sec.classList.contains('hero-slider')) return; // hero handled separately
      const eyebrow = $('.section-label, [class*="eyebrow"], [class*="label"], [class*="kicker"]', sec);
      const h2 = $('h2', sec);
      const nextEl = h2 ? h2.nextElementSibling : null;
      const intro = nextEl && nextEl.tagName === 'P'
        ? nextEl
        : (nextEl && nextEl.nextElementSibling && nextEl.nextElementSibling.tagName === 'P' ? nextEl.nextElementSibling : null);
      const rule = $('.section-divider, .section-divider-center, [class*="line"], [class*="divider"], [class*="underline"]', sec);

      const tl = gsap.timeline({ scrollTrigger: { trigger: sec, start: 'top 92%', once: true }, defaults: { ease: 'power3.out' } });
      if (eyebrow) tl.from(eyebrow, { y: 16, opacity: 0, duration: .7 }, 0);
      if (h2) { const w = splitWords(h2); if (w.length) tl.from(w, { yPercent: 110, duration: 1, stagger: .05 }, .05); }
      if (rule) tl.from(rule, { scaleX: 0, transformOrigin: '0 50%', duration: .9, ease: 'power2.inOut' }, .3);
      if (intro) tl.from(intro, { y: 24, opacity: 0, duration: .9 }, .3);

      // empty-state boxes ("Placement records will be updated shortly")
      $$('[class*="empty"], [class*="placeholder"], .container-main > div[style*="text-align: center"][style*="padding: 3rem"]', sec)
        .forEach(b => reveal(b, b, { y: 24, duration: .9 }));
    });
  }

  /* ---------- Cards: stagger-in + 3D tilt + glow ---------- */
  function cards() {
    $$(SELECTORS.sections).forEach(sec => {
      const list = $$(SELECTORS.cards, sec).filter(c => !c.closest('form') && c.offsetHeight > 80
        && !$$(SELECTORS.cards, c).length); // leaf-most cards only
      if (!list.length) return;
      list.forEach(c => {
        if (c.classList.contains('freaky-card')) {
          c.classList.remove('reveal-init');
          c.classList.add('is-revealed');
        }
      });
      reveal(list, list[0], { y: 70, rotateX: -8, transformPerspective: 900, duration: 1.1, stagger: .14,
        clearProps: 'transform,opacity' });

      list.forEach(card => {
        card.classList.add('dt-card-hover');
        const img = $('img', card); if (img && img.parentElement) img.parentElement.classList.add('dt-img-zoom');
        if (isTouch || card.classList.contains('freaky-card')) return;
        const rx = gsap.quickTo(card, 'rotationX', { duration: .5, ease: 'power3.out' });
        const ry = gsap.quickTo(card, 'rotationY', { duration: .5, ease: 'power3.out' });
        const ty = gsap.quickTo(card, 'y', { duration: .5, ease: 'power3.out' });
        card.addEventListener('mousemove', e => {
          const r = card.getBoundingClientRect();
          const px = (e.clientX - r.left) / r.width - .5, py = (e.clientY - r.top) / r.height - .5;
          gsap.set(card, { transformPerspective: 900 });
          ry(px * 8); rx(-py * 8); ty(-8);
          card.style.boxShadow = '0 24px 50px -12px rgba(7,0,73,.25)';
        });
        card.addEventListener('mouseleave', () => { rx(0); ry(0); ty(0); card.style.boxShadow = ''; });
      });
    });
  }

  /* ---------- Counters (500+, 6+, 95%) ---------- */
  function counters() {
    $$('*').filter(el => el.children.length === 0 && /^\s*\d+(\.\d+)?\s*[+%k]?\s*$/i.test(el.textContent)).forEach(el => {
      const txt = el.textContent.trim();
      const m = txt.match(/^(\d+(?:\.\d+)?)(.*)$/); if (!m) return;
      const end = parseFloat(m[1]), suffix = m[2], dec = (m[1].split('.')[1] || '').length;
      const o = { v: 0 };
      el.textContent = '0' + suffix;
      gsap.to(o, { v: end, duration: 2.2, ease: 'power2.out',
        scrollTrigger: { trigger: el, start: 'top 90%', once: true },
        onUpdate: () => el.textContent = o.v.toFixed(dec) + suffix });
    });
  }

  /* ---------- Feature checklist (slide from right) ---------- */
  function features() {
    $$('#why-us .flex.flex-col > div, [class*="feature"], [class*="why"] li, [class*="check"]').forEach(el => {
      if (el.closest('form')) return;
      gsap.from(el, { x: 60, opacity: 0, duration: .9, ease: 'power3.out',
        scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
    });
  }

  /* ---------- Testimonial: soft float ---------- */
  function testimonial() {
    $$('#testimonials article, [class*="testimonial"], [class*="review"]').forEach(el => {
      const stars = $$('.stars span, svg, [class*="star"]', el);
      if (!stars.length) return;
      gsap.from(stars, { scale: 0, opacity: 0, stagger: .08, duration: .6, ease: 'back.out(2)',
        scrollTrigger: { trigger: el, start: 'top 85%', once: true } });
    });
  }

  /* ---------- Enquiry form ---------- */
  function form() {
    const f = $('#public-enquiry-form') || $('form'); if (!f) return;
    reveal($$(SELECTORS.formFields, f).map(x => x.closest('div') || x), f,
      { y: 30, duration: .8, stagger: .09, start: 'top 80%' });
    $$(SELECTORS.formFields, f).forEach(inp => {
      inp.addEventListener('focus', () => gsap.to(inp, { scale: 1.015, duration: .3, ease: 'power2.out' }));
      inp.addEventListener('blur',  () => gsap.to(inp, { scale: 1, duration: .3 }));
    });
  }

  /* ---------- Buttons: magnetic + shine ---------- */
  function buttons() {
    $$(SELECTORS.buttons).forEach(btn => {
      btn.classList.add('dt-shine');
      if (isTouch || btn.closest('.hero-actions')) return;
      const xTo = gsap.quickTo(btn, 'x', { duration: .5, ease: 'power3.out' });
      const yTo = gsap.quickTo(btn, 'y', { duration: .5, ease: 'power3.out' });
      btn.addEventListener('mousemove', e => {
        const r = btn.getBoundingClientRect();
        xTo((e.clientX - (r.left + r.width / 2)) * .25);
        yTo((e.clientY - (r.top + r.height / 2)) * .35);
      });
      btn.addEventListener('mouseleave', () => { xTo(0); yTo(0); });
    });
  }

  /* ---------- Footer ---------- */
  function footer() {
    const f = $('footer'); if (!f) return;
    reveal($$('footer .grid > div, footer [class*="col"]', f), f, { y: 40, stagger: .12, start: 'top 92%' });
  }

  /* ---------- Preloader → intro ---------- */
  let initialized = false;
  function init() {
    if (initialized) return;
    initialized = true;
    sections(); cards(); counters(); features(); testimonial(); form(); buttons(); footer();
    ScrollTrigger.refresh();
  }

  const pre = $('#dt-preloader');
  const pl = gsap.timeline({ onComplete: () => { pre.remove(); lenis.start(); heroIntro(); } });
  pl.to('#dt-preloader .dt-pre-logo span', { y: 0, duration: .7, stagger: .04, ease: 'power3.out' })
    .to('#dt-preloader .dt-pre-bar i', { scaleX: 1, duration: .8, ease: 'power2.inOut' }, '-=.3')
    .to('#dt-preloader', { yPercent: -100, duration: .9, ease: 'power4.inOut' }, '+=.1');

  window.addEventListener('load', init);
  if (document.readyState === 'complete') init();
})();
</script>
