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

  /* file do baar load ho jaaye to dobara mat chalao */
  if (window.__izeeAnimLoaded) return;
  window.__izeeAnimLoaded = true;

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

    /* milestone: desktop horizontal line */
    '@media (min-width:992px){',
    '.ms-track.ax-line::before{transform-origin:left center}',
    '.ms-track.ax-line:not(.ax-line-in)::before{transform:scaleX(0)}',
    '.ms-track.ax-line.ax-line-in::before{animation:ax-bar 1.5s var(--ax-ease) .1s backwards}',
    '}',

    /* milestone: tablet + mobile vertical timeline */
    '@media (max-width:991.98px){',
    /* hidden state */
    '.ms-item.ax-line:not(.ax-line-in) :is(.ms-card__year,.ms-card__pre,.ms-card__title,.ms-card__desc,.ms-node__dot){opacity:0}',
    '.ms-item.ax-line:not(.ax-line-in)::before{scale:1 0}',
    '.ms-item.is-active.ax-line:not(.ax-line-in) .ms-card{background-color:transparent;border-color:transparent}',
    /* year left se */
    '.ms-item.ax-line-in .ms-card__year{animation:ax-ms-left .7s var(--ax-ease) var(--delay,0s) backwards}',
    /* dot pop */
    '.ms-item.ax-line-in .ms-node__dot{animation:ax-ms-pop .5s var(--ax-ease) calc(var(--delay,0s) + .15s) backwards}',
    /* text right se, ek ke baad ek */
    '.ms-item.ax-line-in .ms-card__pre{animation:ax-ms-right .7s var(--ax-ease) calc(var(--delay,0s) + .15s) backwards}',
    '.ms-item.ax-line-in .ms-card__title{animation:ax-ms-right .7s var(--ax-ease) calc(var(--delay,0s) + .23s) backwards}',
    '.ms-item.ax-line-in .ms-card__desc{animation:ax-ms-right .7s var(--ax-ease) calc(var(--delay,0s) + .31s) backwards}',
    /* line upar se neeche */
    '.ms-item.ax-line::before{transform-origin:center top}',
    '.ms-item.ax-line-in::before{animation:ax-ms-line .6s ease-out calc(var(--delay,0s) + .3s) backwards}',
    /* 2026 ka red background */
    '.ms-item.is-active.ax-line-in .ms-card{animation:ax-ms-bg .7s ease var(--delay,0s) backwards}',
    '}',
    '@keyframes ax-ms-left{from{opacity:0;translate:-24px 0}to{opacity:1;translate:0 0}}',
    '@keyframes ax-ms-right{from{opacity:0;translate:28px 0}to{opacity:1;translate:0 0}}',
    '@keyframes ax-ms-pop{from{opacity:0;scale:.2}to{opacity:1;scale:1}}',
    '@keyframes ax-ms-line{from{scale:1 0}to{scale:1 1}}',
    '@keyframes ax-ms-bg{from{background-color:transparent;border-color:transparent}}'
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
    R('.ms-item', 'line', { stagger: 0.18 });
  } else {
    R('.ms-track', 'line');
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
        el.style.setProperty('--delay', delay.toFixed(2) + 's');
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
     - HTML ka asli number tab tak waisa hi rehta hai jab tak animation
       sach me start na ho (kabhi 0 par nahi atkega)
     - safety timer: rAF ruk bhi jaaye to final value set ho jaati hai
     --------------------------------------------------------- */
  function setupCounters() {
    var sel = '.collab__num, .impact-card__stat, .award-card__rank:not(.award-card__rank--text)';
    var map = new Map();

    document.querySelectorAll(sel).forEach(function (el) {
      if (/[-\u2013]/.test(el.textContent)) return; /* "5-7 LPA" skip */

      var node = Array.prototype.find.call(el.childNodes, function (n) {
        return n.nodeType === 3 && /\d/.test(n.nodeValue);
      });
      if (!node) return;

      var original = node.nodeValue;
      var match = /(\d+(?:\.\d+)?)/.exec(original);

      map.set(el, {
        node: node,
        original: original,
        pre: original.slice(0, match.index),
        suf: original.slice(match.index + match[0].length),
        num: parseFloat(match[1]),
        dec: (match[1].split('.')[1] || '').length
      });
    });

    if (!map.size) return;

    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (e) {
          if (!e.isIntersecting) return;
          io.unobserve(e.target);
          run(map.get(e.target));
        });
      },
      { threshold: 0.1 }
    );

    map.forEach(function (info, el) {
      io.observe(el);
    });

    function run(info) {
      var dur = 1600;
      var wait = 300;
      var start = null;
      var done = false;

      function show(value) {
        info.node.nodeValue = info.pre + value.toFixed(info.dec) + info.suf;
      }

      function finish() {
        done = true;
        info.node.nodeValue = info.original;
      }

      function frame(ts) {
        if (done) return;
        if (start === null) start = ts;
        var p = Math.min((ts - start) / dur, 1);
        if (p === 1) return finish();
        show(info.num * (1 - Math.pow(2, -10 * p))); /* easeOutExpo */
        requestAnimationFrame(frame);
      }

      show(0);
      setTimeout(function () {
        requestAnimationFrame(frame);
      }, wait);
      setTimeout(finish, wait + dur + 500); /* safety */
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