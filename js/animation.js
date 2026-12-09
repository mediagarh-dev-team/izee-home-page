/* =========================================================
   IZee – Premium on-scroll animations  (js/animation.js)
   - Zero HTML changes needed: sab elements selectors se target hote hain
   - Only transform-safe props use hote hain (opacity + translate + scale + clip-path)
     => hover ke `transform` se conflict nahi, aur layout shift nahi
   - Sections par overflow-x clip hai (style.css) => mobile par horizontal scrollbar nahi aata
   - prefers-reduced-motion par poora script skip ho jaata hai
   ========================================================= */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduceMotion || !('IntersectionObserver' in window)) return;

  /* ---------------------------------------------------------
     1. CSS (script ke saath inject hota hai)
     --------------------------------------------------------- */
  var CSS = [
    ':root{--ax-y:44px;--ax-x:64px;--ax-dur:.95s;--ax-ease:cubic-bezier(.22,.78,.24,1)}',
    '@media (max-width:767.98px){:root{--ax-y:28px;--ax-x:30px;--ax-dur:.8s}}',

    /* hidden state (reveal se pehle) */
    '.ax:not(.ax-in){opacity:0;translate:var(--tx,0) var(--ty,0);scale:var(--ts,1)}',
    '.ax-up{--ty:var(--ax-y)}',
    '.ax-down{--ty:calc(var(--ax-y) * -1)}',
    '.ax-left{--tx:calc(var(--ax-x) * -1)}',
    '.ax-right{--tx:var(--ax-x)}',
    '.ax-zoom{--ts:.92}',
    '.ax-pop{--ts:.3}',
    '.ax-reveal:not(.ax-in){clip-path:inset(100% 0 0 0)}',

    /* reveal animation (end state = natural state, isliye cleanup ke baad jump nahi) */
    '.ax-in{animation:ax-in var(--dur,var(--ax-dur)) var(--ax-ease) var(--delay,0s) backwards}',
    '.ax-reveal.ax-in{animation-name:ax-reveal}',
    '@keyframes ax-in{from{opacity:0;translate:var(--tx,0) var(--ty,0);scale:var(--ts,1)}to{opacity:1;translate:0 0;scale:1}}',
    '@keyframes ax-reveal{from{opacity:0;clip-path:inset(100% 0 0 0);scale:1.06}to{opacity:1;clip-path:inset(0 0 0 0);scale:1}}',

    /* heading underline grow */
    '.ax-in.section-title::after,.ax-in.hire__title::after,.ax-in.rank-banner__title::after{',
    'transform-origin:left center;animation:ax-bar .6s var(--ax-ease) calc(var(--delay,0s) + .25s) backwards}',
    '@keyframes ax-bar{from{transform:scaleX(0)}to{transform:scaleX(1)}}',

    /* milestone timeline line draw (desktop) */
    '.ax-line .swiper-wrapper::before{transform-origin:left center}',
    '.ax-line:not(.ax-line-in) .swiper-wrapper::before{transform:scaleX(0)}',
    '.ax-line.ax-line-in .swiper-wrapper::before{animation:ax-bar 1.5s var(--ax-ease) .1s backwards}'
  ].join('');

  var styleEl = document.createElement('style');
  styleEl.id = 'ax-css';
  styleEl.textContent = CSS;
  document.head.appendChild(styleEl);

  /* ---------------------------------------------------------
     2. SECTION-WISE RULES
        R(selector, type, { delay, stagger, dur, now })
        type  : up | down | left | right | zoom | pop | fade | reveal | line
        delay : base delay (s)      stagger : same batch ke elements ke beech gap (s)
        now   : true => viewport mein aate hi (hero ke liye)
     --------------------------------------------------------- */
  var isTablet = window.matchMedia('(max-width: 991.98px)').matches;
  var rules = [];
  function R(sel, type, o) {
    rules.push({ sel: sel, type: type, o: o || {} });
  }

  /* ---- HERO (page load sequence) ---- */
  var h = isTablet ? 0.35 : 1;
  R('.hero__card', 'fade', { now: true, dur: '1.1s', stagger: 0 });
  R('.hero__badge', 'up', { now: true, delay: 0.25 * h, stagger: 0 });
  R('.hero__title', 'up', { now: true, delay: 0.4 * h, stagger: 0, dur: '1.1s' });
  R('.hero__actions .btn-hero', 'up', { now: true, delay: 0.6 * h, stagger: 0.1 });
  R('.hero__nurture', isTablet ? 'up' : 'right', { now: true, delay: 0.8 * h, stagger: 0 });
  R('.hero__nurture-list li', 'up', { now: true, delay: 1 * h, stagger: 0.08 });

  /* ---- STORY + EXPERIENCE ---- */
  R('.story__text .section-title', 'up');
  R('.story__text > p', 'up', { delay: 0.1, stagger: 0.12 });
  R('.collab', 'up', { delay: 0.15 });
  R('.story__media', isTablet ? 'up' : 'right', { delay: 0.1 });
  R('.exp__head .section-title', 'up');
  R('.exp__intro', 'up', { delay: 0.12 });
  if (isTablet) {
    R('.exp-slider', 'up', { delay: 0.1 });
  } else {
    R('.exp-card', 'up', { stagger: 0.13, dur: '1s' });
  }

  /* ---- RANKING + ENQUIRE ---- */
  R('.rank-banner', 'up', { dur: '1s' });
  R('.rank-banner__sketch', 'fade', { delay: 0.3 });
  R('.rank-banner__badge img', 'zoom', { delay: 0.25 });
  R('.rank-banner__title', 'up', { delay: 0.35 });
  R('.rank-banner__toi', 'zoom', { delay: 0.5 });
  R('.ranking__info .section-title', 'up');
  R('.ranking__lead', 'up', { delay: 0.1 });
  R('.award-card', 'up', { delay: 0.1, stagger: 0.1 });
  R('.enq', isTablet ? 'up' : 'right', { delay: 0.1 });

  /* ---- IBM EDGE ---- */
  R('.edge__intro .section-title', 'up');
  R('.edge__intro p', 'up', { delay: 0.1 });
  R('.edge__logo', isTablet ? 'up' : 'zoom', { delay: 0.2 });
  R('.edge-item', 'zoom', { stagger: 0.1, dur: '1s' });
  R('.edge-item__caption', 'up', { delay: 0.55 });

  /* ---- PLACEMENT HIREATHON ---- */
  R('.hire__logo', 'left');
  R('.hire__divider', 'fade', { delay: 0.1 });
  R('.hire__title', 'up', { delay: 0.15 });
  R('.hire__viewport', 'up', { delay: 0.2, dur: '1.1s' });

  /* ---- MILESTONE JOURNEY ---- */
  R('.journey__head .section-title', 'up');
  R('.journey__lead', 'up', { delay: 0.1 });
  if (isTablet) {
    R('.ms-slider', 'up', { delay: 0.1 });
  } else {
    R('.ms-slider', 'line');
    R('.ms-item--top .ms-card', 'down', { stagger: 0.14 });
    R('.ms-item--bottom .ms-card', 'up', { delay: 0.07, stagger: 0.14 });
    R('.ms-node__dot', 'pop', { delay: 0.15, stagger: 0.07 });
  }

  /* ---- ACCREDITATIONS ---- */
  R('.accr__head .section-title', 'up');
  R('.accr__lead', 'up', { delay: 0.1 });
  R('.accr-card', 'up', { stagger: 0.08 });

  /* ---- DEGREE PROGRAMS ---- */
  R('.deg__head .section-title', 'up');
  R('.deg__lead', 'up', { delay: 0.1 });
  R('.deg-tabs', 'up', { delay: 0.15 });
  R('.deg-slider', 'up', { delay: 0.25 });

  /* ---- CTA ENGINEERING ---- */
  R('.cta-eng', 'zoom', { dur: '1.1s' });
  R('.cta-eng__grid', 'fade', { delay: 0.3 });
  R('.cta-eng__title', 'up', { delay: 0.25 });
  R('.cta-eng__text', 'up', { delay: 0.4 });
  R('.cta-eng__actions .cta-btn', 'up', { delay: 0.55, stagger: 0.1 });
  R('.cta-eng__students', 'up', { delay: 0.5, dur: '1.2s' });

  /* ---- IZEE IMPACT ---- */
  R('.impact__head .section-title', 'up');
  R('.impact__lead', 'up', { delay: 0.1 });
  R('.impact-card', 'zoom', { stagger: 0.1, dur: '1s' });

  /* ---- PLACEMENTS / TOP RECRUITERS ---- */
  R('.rec__head .section-title', 'up');
  R('.rec__lead', 'up', { delay: 0.1 });
  R('.rec__label', 'up');
  R('.rec-grid .rec-card', 'up', { stagger: 0.04, dur: '0.8s' });
  R('.rec-marquee', 'up', { delay: 0.1 });
  R('.rec__media', 'zoom', { delay: 0.15, dur: '1.1s' });

  /* ---------------------------------------------------------
     3. ENGINE
     --------------------------------------------------------- */
  var meta = new WeakMap();

  function cleanup(el, type) {
    function onEnd(ev) {
      if (ev.target !== el) return;
      if (ev.animationName !== 'ax-in' && ev.animationName !== 'ax-reveal') return;
      el.removeEventListener('animationend', onEnd);
      el.classList.remove('ax', 'ax-in', 'ax-' + type);
      el.style.removeProperty('--delay');
      el.style.removeProperty('--dur');
    }
    el.addEventListener('animationend', onEnd);
  }

  function onHit(entries) {
    var visible = entries.filter(function (e) {
      return e.isIntersecting;
    });
    if (!visible.length) return;

    /* top-to-bottom, left-to-right order => natural stagger */
    visible.sort(function (a, b) {
      var ra = a.boundingClientRect;
      var rb = b.boundingClientRect;
      var rowA = Math.round(ra.top / 40);
      var rowB = Math.round(rb.top / 40);
      return rowA - rowB || ra.left - rb.left;
    });

    var count = {};
    visible.forEach(function (entry) {
      var el = entry.target;
      var m = meta.get(el);
      if (!m) return;
      observerFor(m).unobserve(el);

      var i = count[m.key] || 0;
      count[m.key] = i + 1;
      var delay = m.delay + Math.min(i * m.stagger, 0.5);

      if (m.type === 'line') {
        el.classList.add('ax-line-in');
        return;
      }

      el.style.setProperty('--delay', delay.toFixed(2) + 's');
      if (m.dur) el.style.setProperty('--dur', m.dur);
      cleanup(el, m.type);
      el.classList.add('ax-in');
    });
  }

  var ioMain = new IntersectionObserver(onHit, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
  var ioNow = new IntersectionObserver(onHit, { threshold: 0 });
  function observerFor(m) {
    return m.now ? ioNow : ioMain;
  }

  function register() {
    rules.forEach(function (rule, idx) {
      var o = rule.o;
      var m = {
        key: idx,
        type: rule.type,
        delay: o.delay || 0,
        stagger: o.stagger === undefined ? 0.09 : o.stagger,
        dur: o.dur || '',
        now: !!o.now
      };
      document.querySelectorAll(rule.sel).forEach(function (el) {
        if (meta.has(el)) return;
        meta.set(el, m);
        if (m.type === 'line') {
          el.classList.add('ax-line');
        } else {
          el.classList.add('ax', 'ax-' + m.type);
        }
        observerFor(m).observe(el);
      });
    });
  }

  /* ---------------------------------------------------------
     4. COUNT-UP NUMBERS (17, 22, 34th, 11th, 95%, 18.7 LPA, 300+, 100%)
     --------------------------------------------------------- */
  function setupCounters() {
    var items = [];
    var sel = '.collab__num, .impact-card__stat, .award-card__rank:not(.award-card__rank--text)';

    document.querySelectorAll(sel).forEach(function (el) {
      if (/[-\u2013]/.test(el.textContent)) return; /* "5-7 LPA" skip */
      var node = null;
      for (var i = 0; i < el.childNodes.length; i++) {
        var n = el.childNodes[i];
        if (n.nodeType === 3 && /\d/.test(n.nodeValue)) {
          node = n;
          break;
        }
      }
      if (!node) return;
      var match = /(\d+(?:\.\d+)?)/.exec(node.nodeValue);
      if (!match) return;

      var info = {
        el: el,
        node: node,
        pre: node.nodeValue.slice(0, match.index),
        suf: node.nodeValue.slice(match.index + match[0].length),
        num: parseFloat(match[1]),
        dec: (match[1].split('.')[1] || '').length
      };
      node.nodeValue = info.pre + (0).toFixed(info.dec) + info.suf;
      items.push(info);
    });

    if (!items.length) return;

    var ioCount = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (e) {
          if (!e.isIntersecting) return;
          ioCount.unobserve(e.target);
          var info = items.filter(function (x) {
            return x.el === e.target;
          })[0];
          if (info) run(info);
        });
      },
      { threshold: 0.6 }
    );

    items.forEach(function (info) {
      ioCount.observe(info.el);
    });

    function run(info) {
      var dur = 1600;
      var start = null;
      function frame(ts) {
        if (start === null) start = ts;
        var p = Math.min((ts - start) / dur, 1);
        var eased = p === 1 ? 1 : 1 - Math.pow(2, -10 * p); /* easeOutExpo */
        info.node.nodeValue = info.pre + (info.num * eased).toFixed(info.dec) + info.suf;
        if (p < 1) requestAnimationFrame(frame);
      }
      setTimeout(function () {
        requestAnimationFrame(frame);
      }, 300);
    }
  }

  /* ---------------------------------------------------------
     5. INIT
     --------------------------------------------------------- */
  function init() {
    register();
    setupCounters();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();