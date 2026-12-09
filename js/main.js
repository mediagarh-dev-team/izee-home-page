/* =========================================================
   IZee – Home page scripts  (js/main.js)
   1. Story video (YouTube play / pause)
   2. Experience slider (grid on desktop, Swiper on tablet/mobile)
   3. Hero video loader (mobile square / desktop wide)
   4. Placement Hireathon marquee
   5. Milestone Journey
   6. Our Degree Programs (tabs + Swiper per tab)
   7. Placements / Top Recruiters (video + mobile 2-row marquee)
   8. Reveal-on-scroll [data-anim] elements
   9. Testimonials mobile slider dots
  10. Life at IZee 3-D marquee
  11. Visionaries hover / active card
  12. Global Immersion CSS marquee
  13. Leadership & Corporate Masterclass image slideshow
  14. Placement Success Stories (reveal + dots + video modal)
   ========================================================= */

/* ---------- 1. YouTube: custom play / pause ---------- */
(function () {
  var wrap = document.querySelector('[data-yt]');
  if (!wrap) return;

  var videoId = wrap.getAttribute('data-video-id');
  var mount = wrap.querySelector('.story-video__player');
  var btn = wrap.querySelector('.story-video__play');
  var poster = wrap.querySelector('.story-video__poster');
  var player = null;
  var apiRequested = false;

  // if your poster image is missing, fall back to the YouTube thumbnail
  if (poster) {
    poster.addEventListener(
      'error',
      function () {
        poster.src = 'https://img.youtube.com/vi/' + videoId + '/hqdefault.jpg';
      },
      { once: true }
    );
  }

  function loadApi(done) {
    if (window.YT && window.YT.Player) return done();

    var previous = window.onYouTubeIframeAPIReady;
    window.onYouTubeIframeAPIReady = function () {
      if (previous) previous();
      done();
    };

    if (!apiRequested) {
      apiRequested = true;
      var s = document.createElement('script');
      s.src = 'https://www.youtube.com/iframe_api';
      document.head.appendChild(s);
    }
  }

  function createPlayer() {
    var holder = document.createElement('div');
    mount.appendChild(holder);

    player = new YT.Player(holder, {
      videoId: videoId,
      playerVars: { autoplay: 1, rel: 0, modestbranding: 1, playsinline: 1 },
      events: {
        onReady: function (e) {
          wrap.classList.remove('is-loading');
          wrap.classList.add('has-started');
          e.target.playVideo();
        },
        onStateChange: function (e) {
          var S = YT.PlayerState;
          if (e.data === S.PLAYING) wrap.classList.add('is-playing');
          if (e.data === S.PAUSED || e.data === S.ENDED) wrap.classList.remove('is-playing');
        }
      }
    });
  }

  btn.addEventListener('click', function () {
    if (!player) {
      wrap.classList.add('is-loading');
      loadApi(createPlayer);
    } else if (player.getPlayerState && player.getPlayerState() === YT.PlayerState.PLAYING) {
      player.pauseVideo();
    } else if (player.playVideo) {
      player.playVideo();
    }
  });

  // pause automatically when the video scrolls out of view
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting && player && player.pauseVideo) player.pauseVideo();
        });
      },
      { threshold: 0.2 }
    ).observe(wrap);
  }
})();

/* ---------- 2. Experience cards: grid on desktop, Swiper slider on tablet/mobile ---------- */
(function () {
  var el = document.querySelector('.exp-slider');
  if (!el || typeof Swiper === 'undefined') return;

  var mq = window.matchMedia('(max-width: 991.98px)');
  var swiper = null;

  function init() {
    swiper = new Swiper(el, {
      slidesPerView: 1.12,
      spaceBetween: 12,
      grabCursor: true,
      loop: true,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
        pauseOnMouseEnter: true
      },
      pagination: { el: el.querySelector('.exp-pagination'), clickable: true },
      breakpoints: {
        576: { slidesPerView: 2.1, spaceBetween: 14 },
        768: { slidesPerView: 2.6, spaceBetween: 16 }
      }
    });
  }

  function update() {
    if (mq.matches) {
      if (!swiper) init();
    } else if (swiper) {
      swiper.destroy(true, true);
      swiper = null;
      // Clear any inline styles Swiper left on the wrapper so the CSS grid restores correctly
      var wrapper = el.querySelector('.swiper-wrapper');
      if (wrapper) {
        wrapper.style.removeProperty('transform');
        wrapper.style.removeProperty('transition-duration');
        wrapper.style.removeProperty('will-change');
        wrapper.style.removeProperty('cursor');
        wrapper.style.removeProperty('width');
        wrapper.style.removeProperty('height');
      }
      el.style.removeProperty('overflow');
      el.style.removeProperty('cursor');
    }
  }

  update();
  if (mq.addEventListener) mq.addEventListener('change', update);
  else mq.addListener(update);
})();

/* ---------- 3. Hero video: loads only the one that matches the screen (mobile square / desktop wide) ---------- */
(function () {
  var mq = window.matchMedia('(max-width: 767.98px)');
  var desktop = document.querySelector('.hero__video--desktop');
  var mobile = document.querySelector('.hero__video--mobile');

  function activate(video) {
    if (!video) return;
    if (!video.getAttribute('src')) {
      video.setAttribute('src', video.dataset.src);
      video.load();
    }
    var p = video.play();
    if (p && p.catch) p.catch(function () { });
  }

  function deactivate(video) {
    if (video) video.pause();
  }

  function update() {
    if (mq.matches) {
      deactivate(desktop);
      activate(mobile);
    } else {
      deactivate(mobile);
      activate(desktop);
    }
  }

  update();
  if (mq.addEventListener) mq.addEventListener('change', update);
  else mq.addListener(update);
})();

/* =========================================================
   4. Placement Hireathon marquee
   - endless auto scroll (no CSS keyframes, so it never "jumps")
   - pauses while the mouse is over it
   - drag / swipe with mouse, touch or pen (with a little inertia)
   - pauses when off screen; respects prefers-reduced-motion
   Markup: [data-marquee] > .hire__viewport > .hire__track > .hire-set
   ========================================================= */
(function () {
  var root = document.querySelector('[data-marquee]');
  if (!root) return;

  var viewport = root.querySelector('.hire__viewport');
  var track = root.querySelector('.hire__track');
  var base = track.querySelector('.hire-set');
  if (!viewport || !track || !base) return;

  var speed = parseFloat(root.getAttribute('data-speed')) || 50; // px per second
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var x = 0; // current translateX
  var setW = 0; // width of one set of cards
  var inertia = 0; // px/s left over after a drag
  var hovering = false;
  var dragging = false;
  var inView = true;
  var lastFrame = 0;
  var startX = 0,
    startPos = 0,
    lastX = 0,
    lastT = 0;

  function wrap() {
    if (setW <= 0) return;
    x = x % setW;
    if (x > 0) x -= setW;
  }

  // clone the set enough times to always fill the screen
  function build() {
    var old = track.querySelectorAll('[data-clone]');
    for (var i = 0; i < old.length; i++) old[i].remove();

    setW = base.getBoundingClientRect().width;
    if (!setW) return;

    var copies = Math.ceil(viewport.clientWidth / setW) + 1;
    for (var c = 0; c < copies; c++) {
      var clone = base.cloneNode(true);
      clone.setAttribute('data-clone', '');
      clone.setAttribute('aria-hidden', 'true');
      track.appendChild(clone);
    }
    wrap();
  }

  function frame(now) {
    var dt = Math.min((now - lastFrame) / 1000, 0.05);
    lastFrame = now;

    if (!dragging) {
      var auto = !reduceMotion && !hovering && inView ? speed : 0;
      x -= auto * dt;

      if (Math.abs(inertia) > 1) {
        x += inertia * dt;
        inertia *= Math.pow(0.04, dt); // smooth slow-down
      } else {
        inertia = 0;
      }
      wrap();
    }

    track.style.transform = 'translate3d(' + x + 'px,0,0)';
    requestAnimationFrame(frame);
  }

  /* ---- hover pause (mouse only) ---- */
  viewport.addEventListener('pointerenter', function (e) {
    if (e.pointerType === 'mouse') hovering = true;
  });
  viewport.addEventListener('pointerleave', function (e) {
    if (e.pointerType === 'mouse') hovering = false;
  });

  /* ---- drag ---- */
  viewport.addEventListener('pointerdown', function (e) {
    if (e.pointerType === 'mouse' && e.button !== 0) return;
    dragging = true;
    inertia = 0;
    startX = lastX = e.clientX;
    startPos = x;
    lastT = performance.now();
    viewport.classList.add('is-dragging');
    if (viewport.setPointerCapture) viewport.setPointerCapture(e.pointerId);
  });

  viewport.addEventListener('pointermove', function (e) {
    if (!dragging) return;
    x = startPos + (e.clientX - startX);
    wrap();

    var now = performance.now();
    var dt = (now - lastT) / 1000;
    if (dt > 0) {
      var instant = (e.clientX - lastX) / dt;
      inertia = inertia * 0.6 + instant * 0.4;
    }
    lastX = e.clientX;
    lastT = now;
  });

  function endDrag() {
    if (!dragging) return;
    dragging = false;
    viewport.classList.remove('is-dragging');
    if (performance.now() - lastT > 100) inertia = 0; // held still before release
    inertia = Math.max(-2500, Math.min(2500, inertia));
  }
  viewport.addEventListener('pointerup', endDrag);
  viewport.addEventListener('pointercancel', endDrag);
  viewport.addEventListener('dragstart', function (e) {
    e.preventDefault();
  });

  /* ---- pause when off screen ---- */
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      inView = entries[0].isIntersecting;
    }).observe(root);
  }

  /* ---- rebuild on resize ---- */
  var resizeTimer = null;
  function onResize() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(build, 120);
  }
  if ('ResizeObserver' in window) new ResizeObserver(onResize).observe(viewport);
  else window.addEventListener('resize', onResize);

  build();
  requestAnimationFrame(function (t) {
    lastFrame = t;
    requestAnimationFrame(frame);
  });
})();

/* =========================================================
   5. Milestone Journey
   - Desktop (>= 992px): 2026 is active by default. Hovering a card makes it
     active (red bg, white text); moving the mouse away makes 2026 active again.
   - Tablet / Mobile (<= 991.98px): Swiper slider, autoplay + infinite loop,
     no dots, no arrows, no hover/active.
   ========================================================= */
(function () {
  var root = document.querySelector('[data-milestones]');
  if (!root) return;

  var items = root.querySelectorAll('.ms-item');
  var defaultItem = root.querySelector('.ms-item[data-default]');
  var mq = window.matchMedia('(max-width: 991.98px)');
  var swiper = null;

  /* ---------- desktop hover ---------- */
  function setActive(item) {
    for (var i = 0; i < items.length; i++) {
      items[i].classList.toggle('is-active', items[i] === item);
    }
  }

  root.addEventListener('pointerover', function (e) {
    if (mq.matches || e.pointerType === 'touch') return;
    var item = e.target.closest('.ms-item');
    setActive(item || defaultItem); // gaps / empty area => back to 2026
  });
  root.addEventListener('pointerleave', function (e) {
    if (mq.matches || e.pointerType === 'touch') return;
    setActive(defaultItem);
  });

  /* ---------- slider (tablet + mobile) ---------- */
  function initSlider() {
    swiper = new Swiper(root, {
      slidesPerView: 1.45,
      spaceBetween: 12,
      loop: true,
      speed: 700,
      grabCursor: true,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false
      },
      breakpoints: {
        576: { slidesPerView: 2.4, spaceBetween: 14 },
        768: { slidesPerView: 3.2, spaceBetween: 16 }
      }
    });
  }

  function resetWrapperStyles() {
    // Clear inline styles Swiper leaves on the container and wrapper
    var wrapper = root.querySelector('.swiper-wrapper');
    if (wrapper) {
      wrapper.style.removeProperty('transform');
      wrapper.style.removeProperty('transition-duration');
      wrapper.style.removeProperty('will-change');
      wrapper.style.removeProperty('cursor');
      wrapper.style.removeProperty('width');
      wrapper.style.removeProperty('height');
    }
    root.style.removeProperty('overflow');
    root.style.removeProperty('cursor');

    // Remove loop-cloned slides that Swiper injects (swiper-slide-duplicate)
    var clones = root.querySelectorAll('.swiper-slide-duplicate');
    clones.forEach(function (el) { el.remove(); });

    // Clear inline styles Swiper sets on each real slide
    var slides = root.querySelectorAll('.ms-item');
    slides.forEach(function (el) {
      el.style.removeProperty('width');
      el.style.removeProperty('margin-right');
      el.style.removeProperty('margin-left');
      el.style.removeProperty('transition-duration');
    });
  }

  function update() {
    if (mq.matches) {
      if (!swiper && typeof Swiper !== 'undefined') initSlider();
    } else {
      if (swiper) {
        swiper.destroy(true, true);
        swiper = null;
        resetWrapperStyles();
      }
      setActive(defaultItem);
    }
  }

  update();
  if (mq.addEventListener) mq.addEventListener('change', update);
  else mq.addListener(update);
})();

/* =========================================================
   6. Our Degree Programs: tabs + one Swiper per tab
   - slides per view: desktop 3 | tablet 2 | mobile 1.2 (peek)
   - autoplay on, and after the last card it rewinds to the first
   - indicators only appear when there are more cards than visible
     (more than 3 on desktop, 2 on tablet, 1 on mobile)
   - only the visible tab's slider autoplays
   ========================================================= */
(function () {
  var tabs = document.querySelectorAll('.deg-tab');
  var panes = document.querySelectorAll('.deg-pane');
  if (!tabs.length || typeof Swiper === 'undefined') return;

  var sliders = {}; // pane id -> Swiper

  function createSlider(pane) {
    var el = pane.querySelector('.deg-slider');
    var pagination = pane.querySelector('.deg-pagination');
    var slider = new Swiper(el, {
      slidesPerView: 1.2,
      spaceBetween: 12,
      rewind: true, // last card -> back to first
      grabCursor: true,
      watchOverflow: true, // no overflow => locked, indicators hidden
      autoplay: {
        delay: 3500,
        disableOnInteraction: false,
        pauseOnMouseEnter: true
      },
      pagination: { el: pagination, clickable: true },
      breakpoints: {
        576: { slidesPerView: 1.7, spaceBetween: 14 },
        768: { slidesPerView: 2, spaceBetween: 16 },
        992: { slidesPerView: 3, spaceBetween: 20 }
      }
    });
    return slider;
  }

  function showPane(id) {
    panes.forEach(function (pane) {
      var active = pane.id === id;
      pane.hidden = !active;

      var slider = sliders[pane.id];
      if (!active) {
        if (slider && slider.autoplay) slider.autoplay.stop();
        return;
      }

      if (!slider) {
        sliders[pane.id] = createSlider(pane);
      } else {
        slider.update();
        slider.slideTo(0, 0);
        if (slider.autoplay) slider.autoplay.start();
      }
    });
  }

  function activate(tab) {
    tabs.forEach(function (t) {
      var on = t === tab;
      t.classList.toggle('is-active', on);
      t.setAttribute('aria-selected', on ? 'true' : 'false');
      t.setAttribute('tabindex', on ? '0' : '-1');
    });
    showPane(tab.getAttribute('data-target'));
  }

  tabs.forEach(function (tab, index) {
    tab.addEventListener('click', function () {
      activate(tab);
    });
    tab.addEventListener('keydown', function (e) {
      var next = null;
      if (e.key === 'ArrowRight') next = tabs[(index + 1) % tabs.length];
      if (e.key === 'ArrowLeft') next = tabs[(index - 1 + tabs.length) % tabs.length];
      if (next) {
        e.preventDefault();
        next.focus();
        activate(next);
      }
    });
  });

  // first tab
  var first = document.querySelector('.deg-tab.is-active') || tabs[0];
  activate(first);
})();

/* =========================================================
   7. Placements / Top Recruiters
   a) Phone video: muted autoplay loop, no controls; plays only while on screen
   b) Mobile (<= 767.98px): logos become 2 marquee rows
        - row 1 -> moves left, row 2 -> moves right (opposite directions)
        - endless loop, no gap/break (no CSS keyframes)
        - draggable with touch / mouse / pen (with a little inertia)
        - pauses off screen, respects prefers-reduced-motion
      Desktop / tablet: normal 4 column grid (marquee removed)
   Markup: [data-recruiters] > .rec-grid (source cards) + [data-rec-marquee] (mount)
   ========================================================= */
(function () {
  'use strict';

  var section = document.querySelector('[data-recruiters]');
  if (!section) return;

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- a) video ---------- */
  var video = section.querySelector('.rec-video');
  if (video) {
    video.muted = true;
    video.defaultMuted = true;
    video.loop = true;
    video.controls = false;
    video.setAttribute('playsinline', '');

    var playVideo = function () {
      var p = video.play();
      if (p && p.catch) p.catch(function () { });
    };

    if ('IntersectionObserver' in window) {
      new IntersectionObserver(
        function (entries) {
          entries.forEach(function (e) {
            if (e.isIntersecting) playVideo();
            else video.pause();
          });
        },
        { threshold: 0.25 }
      ).observe(video);
    } else {
      playVideo();
    }
  }

  /* ---------- b) mobile marquee ---------- */
  var grid = section.querySelector('.rec-grid');
  var mount = section.querySelector('[data-rec-marquee]');
  if (!grid || !mount) return;

  var mq = window.matchMedia('(max-width: 767.98px)');
  var SPEED = 36; // px per second

  var rows = [];
  var raf = 0;
  var last = 0;
  var inView = true;
  var viewObserver = null;
  var sizeObserver = null;
  var resizeTimer = null;

  // animation.js ke hidden-state classes clones me na jaayein
  function clean(node) {
    node.className = node.className
      .split(/\s+/)
      .filter(function (c) {
        return c && c.indexOf('ax') !== 0;
      })
      .join(' ');
    node.removeAttribute('style');
  }

  function Row(dir, cards) {
    var vp = document.createElement('div');
    vp.className = 'rec-row';
    var track = document.createElement('div');
    track.className = 'rec-row__track';
    var base = document.createElement('ul');
    base.className = 'rec-set';

    cards.forEach(function (card) {
      var copy = card.cloneNode(true);
      clean(copy);
      base.appendChild(copy);
    });

    track.appendChild(base);
    vp.appendChild(track);

    this.vp = vp;
    this.track = track;
    this.base = base;
    this.dir = dir; // -1 = left, 1 = right
    this.x = 0;
    this.setW = 0;
    this.inertia = 0;
    this.dragging = false;
    this.startX = 0;
    this.startPos = 0;
    this.lastX = 0;
    this.lastT = 0;

    this.bind();
  }

  Row.prototype.wrap = function () {
    if (this.setW <= 0) return;
    this.x = this.x % this.setW;
    if (this.x > 0) this.x -= this.setW;
  };

  // clone the set enough times so the row never shows an empty gap
  Row.prototype.fill = function () {
    var old = this.track.querySelectorAll('[data-clone]');
    for (var i = 0; i < old.length; i++) old[i].remove();

    this.setW = this.base.getBoundingClientRect().width;
    if (!this.setW) return;

    var copies = Math.ceil(this.vp.clientWidth / this.setW) + 1;
    for (var c = 0; c < copies; c++) {
      var clone = this.base.cloneNode(true);
      clone.setAttribute('data-clone', '');
      clone.setAttribute('aria-hidden', 'true');
      this.track.appendChild(clone);
    }
    this.wrap();
  };

  Row.prototype.step = function (dt) {
    if (!this.dragging) {
      var auto = !reduceMotion && inView ? SPEED * this.dir : 0;
      this.x += auto * dt;

      if (Math.abs(this.inertia) > 1) {
        this.x += this.inertia * dt;
        this.inertia *= Math.pow(0.04, dt); // smooth slow-down
      } else {
        this.inertia = 0;
      }
      this.wrap();
    }
    this.track.style.transform = 'translate3d(' + this.x + 'px,0,0)';
  };

  Row.prototype.bind = function () {
    var self = this;
    var vp = this.vp;

    vp.addEventListener('pointerdown', function (e) {
      if (e.pointerType === 'mouse' && e.button !== 0) return;
      self.dragging = true;
      self.inertia = 0;
      self.startX = self.lastX = e.clientX;
      self.startPos = self.x;
      self.lastT = performance.now();
      vp.classList.add('is-dragging');
      if (vp.setPointerCapture) vp.setPointerCapture(e.pointerId);
    });

    vp.addEventListener('pointermove', function (e) {
      if (!self.dragging) return;
      self.x = self.startPos + (e.clientX - self.startX);
      self.wrap();

      var now = performance.now();
      var dt = (now - self.lastT) / 1000;
      if (dt > 0) {
        var instant = (e.clientX - self.lastX) / dt;
        self.inertia = self.inertia * 0.6 + instant * 0.4;
      }
      self.lastX = e.clientX;
      self.lastT = now;
    });

    function endDrag() {
      if (!self.dragging) return;
      self.dragging = false;
      vp.classList.remove('is-dragging');
      if (performance.now() - self.lastT > 100) self.inertia = 0; // held still before release
      self.inertia = Math.max(-2200, Math.min(2200, self.inertia));
    }
    vp.addEventListener('pointerup', endDrag);
    vp.addEventListener('pointercancel', endDrag);
    vp.addEventListener('dragstart', function (e) {
      e.preventDefault();
    });
  };

  function frame(now) {
    var dt = Math.min((now - last) / 1000, 0.05);
    last = now;
    for (var i = 0; i < rows.length; i++) rows[i].step(dt);
    raf = requestAnimationFrame(frame);
  }

  function refill() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      rows.forEach(function (r) {
        r.fill();
      });
    }, 120);
  }

  function start() {
    if (rows.length) return;

    var cards = Array.prototype.slice.call(grid.children);
    if (!cards.length) return;
    var half = Math.ceil(cards.length / 2);

    mount.textContent = '';
    rows = [new Row(-1, cards.slice(0, half)), new Row(1, cards.slice(half))];
    rows.forEach(function (r) {
      mount.appendChild(r.vp);
      r.fill();
    });

    if ('IntersectionObserver' in window) {
      viewObserver = new IntersectionObserver(function (entries) {
        inView = entries[0].isIntersecting;
      });
      viewObserver.observe(mount);
    }
    if ('ResizeObserver' in window) {
      sizeObserver = new ResizeObserver(refill);
      sizeObserver.observe(mount);
    } else {
      window.addEventListener('resize', refill);
    }

    last = performance.now();
    raf = requestAnimationFrame(frame);
  }

  function stop() {
    if (!rows.length) return;
    cancelAnimationFrame(raf);
    if (viewObserver) viewObserver.disconnect();
    if (sizeObserver) sizeObserver.disconnect();
    window.removeEventListener('resize', refill);
    viewObserver = sizeObserver = null;
    mount.textContent = '';
    rows = [];
  }

  function update() {
    if (mq.matches) start();
    else stop();
  }

  update();
  if (mq.addEventListener) mq.addEventListener('change', update);
  else mq.addListener(update);
})();

/* =========================================================
   8. Reveal-on-scroll animations for [data-anim] elements
   ========================================================= */
(function () {
  function initReveal() {
    var items = document.querySelectorAll('[data-anim]');
    if (!items.length) return;

    if (!('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }

    var observer = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    items.forEach(function (el) { observer.observe(el); });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initReveal);
  } else {
    initReveal();
  }
})();

/* =========================================================
   9. Testimonials — mobile slider dots
   ========================================================= */
(function () {
  function initTestimonialDots() {
    var track = document.getElementById('testiTrack');
    var dotsWrap = document.getElementById('testiDots');
    if (!track || !dotsWrap) return;

    var cards = track.querySelectorAll('.testi-card');
    var dots = [];

    cards.forEach(function (card, i) {
      var dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'testimonials__dot' + (i === 0 ? ' is-active' : '');
      dot.setAttribute('aria-label', 'Show testimonial ' + (i + 1));
      dot.addEventListener('click', function () {
        track.scrollTo({ left: card.offsetLeft - track.offsetLeft, behavior: 'smooth' });
      });
      dotsWrap.appendChild(dot);
      dots.push(dot);
    });

    var ticking = false;
    function updateActive() {
      var scrollLeft = track.scrollLeft;
      var active = 0;
      var minDist = Infinity;

      if (scrollLeft + track.clientWidth >= track.scrollWidth - 4) {
        active = cards.length - 1;
      } else {
        cards.forEach(function (card, i) {
          var dist = Math.abs(card.offsetLeft - track.offsetLeft - scrollLeft);
          if (dist < minDist) { minDist = dist; active = i; }
        });
      }

      dots.forEach(function (d, i) { d.classList.toggle('is-active', i === active); });
      ticking = false;
    }

    track.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(updateActive);
        ticking = true;
      }
    }, { passive: true });

    window.addEventListener('resize', updateActive);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTestimonialDots);
  } else {
    initTestimonialDots();
  }
})();

/* =========================================================
   10. Life at IZee — 3-D marquee carousel
   ========================================================= */
(function () {
  function initLifeMarquee() {
    var stage = document.getElementById('lifeStage');
    if (!stage) return;

    var cards = Array.prototype.slice.call(stage.querySelectorAll('.life-card'));
    var N = cards.length;
    if (!N) return;

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var SPEED = reduceMotion ? 0 : 45;

    // Keep PERSPECTIVE equal to `perspective` in .life-stage (CSS).
    var PERSPECTIVE = 1400;
    var TILT_Y = 30;   // rotateY at the edges (deg)
    var TILT_Z = 7;    // rotateZ at the edges (deg)
    var DROP = 0.2;    // vertical drop at the edges (x cardW)
    var LIFT = 0.12;   // translateZ at the edges (x cardW)

    var cardW = 0, gap = 0, step = 0, total = 0, half = 0, range = 1;
    var offset = 0, velocity = 0;
    var hovering = false, dragging = false, inView = false;
    var lastTime = 0, rafId = null;
    var visibleState = new Array(N);

    // Lookup table: linear slot distance u  ->  world x that keeps the visible gap constant
    var MAP_STEP = 2;
    var map = [0];
    var mapMax = 0;

    function pose(x) {
      var t = x / range;
      var at = Math.abs(t);
      return {
        rotY: -t * TILT_Y,
        rotZ: t * TILT_Z,
        ty: t * t * cardW * DROP,
        tz: at * cardW * LIFT
      };
    }

    // Where the left / right edge of a card lands on screen (after rotateY + perspective)
    function edges(x) {
      var p = pose(x);
      var th = p.rotY * Math.PI / 180;
      var hw = cardW / 2;
      var c = Math.cos(th), s = Math.sin(th);
      var right = (x + hw * c) * PERSPECTIVE / (PERSPECTIVE - p.tz + hw * s);
      var left = (x - hw * c) * PERSPECTIVE / (PERSPECTIVE - p.tz - hw * s);
      return { left: left, right: right, center: (left + right) / 2 };
    }

    // Walk outwards from the centre. Each slot moves on screen by
    // (visible card width + gap), so rotation and perspective can't change the gap.
    function buildMap() {
      var maxScreen = half + cardW;
      var x = 0;
      map = [0];
      for (var n = 0; n < 4000; n++) {
        var e = edges(x);
        if (e.center >= maxScreen) break;
        var wanted = (e.right - e.left + gap) / step;          // screen px per px of slot distance
        var d = (edges(x + 0.5).center - e.center) / 0.5;      // screen px per world px
        x += (wanted * MAP_STEP) / d;
        map.push(x);
      }
      mapMax = (map.length - 1) * MAP_STEP;
    }

    function mapX(au) {
      var k = au / MAP_STEP;
      var i0 = Math.floor(k);
      var f = k - i0;
      return map[i0] + (map[i0 + 1] - map[i0]) * f;
    }

    function measure() {
      var cs = getComputedStyle(stage);
      cardW = parseFloat(cs.getPropertyValue('--card-w')) || 230;
      gap = parseFloat(cs.getPropertyValue('--card-gap')) || 30;
      step = cardW + gap;
      total = N * step;
      half = stage.clientWidth / 2;
      range = half + step * 0.5;
      buildMap();
      render();
    }

    function render() {
      for (var i = 0; i < N; i++) {
        var u = ((i * step - offset) % total + total) % total;
        if (u > total / 2) u -= total;
        var au = Math.abs(u);

        var show = au < mapMax;
        if (show !== visibleState[i]) {
          cards[i].style.visibility = show ? 'visible' : 'hidden';
          visibleState[i] = show;
        }
        if (!show) continue;

        var x = mapX(au) * (u < 0 ? -1 : 1);
        var p = pose(x);

        cards[i].style.transform =
          'translate3d(' + x.toFixed(1) + 'px,' + p.ty.toFixed(1) + 'px,' + p.tz.toFixed(1) + 'px)' +
          ' rotateY(' + p.rotY.toFixed(2) + 'deg) rotateZ(' + p.rotZ.toFixed(2) + 'deg)';
        cards[i].style.zIndex = String(100 - Math.round(Math.abs(x / range) * 50));
      }
    }

    function tick(now) {
      var dt = Math.min((now - lastTime) / 1000, 0.05);
      lastTime = now;

      if (!dragging) {
        if (Math.abs(velocity) > 0.5) {
          offset += velocity * dt;
          velocity *= 0.94;
        } else if (!hovering) {
          offset += SPEED * dt;
        }
      }
      render();
      rafId = requestAnimationFrame(tick);
    }

    function start() {
      if (rafId || !inView || document.hidden) return;
      lastTime = performance.now();
      rafId = requestAnimationFrame(tick);
    }

    function stop() {
      if (rafId) cancelAnimationFrame(rafId);
      rafId = null;
    }

    stage.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') hovering = true; });
    stage.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') hovering = false; });

    var startX = 0, startOffset = 0, lastX = 0, lastMoveTime = 0;

    stage.addEventListener('pointerdown', function (e) {
      dragging = true;
      velocity = 0;
      startX = lastX = e.clientX;
      startOffset = offset;
      lastMoveTime = performance.now();
      stage.classList.add('is-dragging');
      stage.setPointerCapture(e.pointerId);
    });

    stage.addEventListener('pointermove', function (e) {
      if (!dragging) return;
      var now = performance.now();
      var dx = e.clientX - lastX;
      var dtm = Math.max(now - lastMoveTime, 1) / 1000;
      velocity = -dx / dtm;
      lastX = e.clientX;
      lastMoveTime = now;
      offset = startOffset - (e.clientX - startX);
      if (!rafId) render();
    });

    function endDrag() {
      if (!dragging) return;
      dragging = false;
      stage.classList.remove('is-dragging');
      if (performance.now() - lastMoveTime > 80) velocity = 0;
      velocity = Math.max(Math.min(velocity, 2500), -2500);
    }
    stage.addEventListener('pointerup', endDrag);
    stage.addEventListener('pointercancel', endDrag);

    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        inView = entries[0].isIntersecting;
        inView ? start() : stop();
      }, { rootMargin: '100px 0px' }).observe(stage);
    } else {
      inView = true;
      start();
    }

    document.addEventListener('visibilitychange', function () {
      document.hidden ? stop() : start();
    });

    if ('ResizeObserver' in window) {
      new ResizeObserver(measure).observe(stage);
    } else {
      window.addEventListener('resize', measure);
    }

    measure();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLifeMarquee);
  } else {
    initLifeMarquee();
  }
})();

/* =========================================================
   11. Visionaries — hover / active card
   ========================================================= */
(function () {
  function initVisionaries() {
    var track = document.getElementById('visTrack');
    if (!track) return;

    var cards = track.querySelectorAll('.vis-card');
    if (!cards.length) return;
    var defaultCard = cards[0];
    var desktop = window.matchMedia('(min-width: 992px)');

    function setActive(card) {
      if (!card || card.classList.contains('is-active')) return;
      cards.forEach(function (c) { c.classList.remove('is-active'); });
      card.classList.add('is-active');
    }

    cards.forEach(function (card) {
      card.addEventListener('mouseenter', function () { if (desktop.matches) setActive(card); });
      card.addEventListener('focus', function () { if (desktop.matches) setActive(card); });
      card.addEventListener('click', function () { if (desktop.matches) setActive(card); });
    });

    track.addEventListener('mouseleave', function () {
      if (desktop.matches) setActive(defaultCard);
    });

    if (desktop.addEventListener) {
      desktop.addEventListener('change', function () { setActive(defaultCard); });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initVisionaries);
  } else {
    initVisionaries();
  }
})();

/* =========================================================
   12. Global Immersion — CSS marquee rows
   ========================================================= */
(function () {
  function initGlobalMarquee() {
    var rows = document.querySelectorAll('.gi-marquee');
    if (!rows.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var SPEED = 45;

    rows.forEach(function (row) {
      var track = row.querySelector('.gi-track');
      var base = track && track.querySelector('.gi-group');
      if (!base) return;

      var clones = [];
      var lastWidth = 0;

      function build() {
        var vw = row.clientWidth;
        if (!vw || vw === lastWidth) return;
        lastWidth = vw;

        clones.forEach(function (c) { c.remove(); });
        clones = [];

        var w = base.getBoundingClientRect().width;
        if (!w) return;

        var total = Math.ceil(vw / w) + 1;
        for (var i = 1; i < total; i++) {
          var c = base.cloneNode(true);
          c.setAttribute('aria-hidden', 'true');
          c.querySelectorAll('img').forEach(function (img) { img.alt = ''; });
          track.appendChild(c);
          clones.push(c);
        }

        track.style.setProperty('--gi-loop', w + 'px');
        track.style.setProperty('--gi-dur', (w / SPEED).toFixed(2) + 's');
        row.classList.add('is-ready');
      }

      var raf = null;
      function schedule() {
        if (raf) return;
        raf = requestAnimationFrame(function () { raf = null; build(); });
      }

      if ('ResizeObserver' in window) {
        new ResizeObserver(schedule).observe(row);
      } else {
        window.addEventListener('resize', schedule);
      }
      build();

      if ('IntersectionObserver' in window) {
        row.classList.add('is-paused');
        new IntersectionObserver(function (entries) {
          row.classList.toggle('is-paused', !entries[0].isIntersecting);
        }, { rootMargin: '80px 0px' }).observe(row);
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGlobalMarquee);
  } else {
    initGlobalMarquee();
  }
})();

/* =========================================================
   13. Leadership & Corporate Masterclass — image slideshow
   ========================================================= */
(function () {
  function initMasterclass() {
    var section = document.getElementById('leadership-masterclass');
    if (!section) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var PERIOD = 4500;
    var STAGGER = 900;

    var states = [];
    section.querySelectorAll('.lm-card').forEach(function (card, idx) {
      var slides = card.querySelectorAll('.lm-slides img');
      if (slides.length < 2) return;
      var cur = 0;
      states.push({
        offset: idx * STAGGER,
        timeout: null,
        interval: null,
        next: function () {
          slides[cur].classList.remove('is-active');
          cur = (cur + 1) % slides.length;
          slides[cur].classList.add('is-active');
        }
      });
    });
    if (!states.length) return;

    var inView = false;

    function start() {
      if (!inView || document.hidden) return;
      states.forEach(function (s) {
        if (s.timeout || s.interval) return;
        s.timeout = setTimeout(function () {
          s.next();
          s.interval = setInterval(s.next, PERIOD);
        }, s.offset + PERIOD - STAGGER);
      });
    }

    function stop() {
      states.forEach(function (s) {
        clearTimeout(s.timeout);
        clearInterval(s.interval);
        s.timeout = s.interval = null;
      });
    }

    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        inView = entries[0].isIntersecting;
        inView ? start() : stop();
      }, { threshold: 0.1 }).observe(section);
    } else {
      inView = true;
      start();
    }

    document.addEventListener('visibilitychange', function () {
      document.hidden ? stop() : start();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMasterclass);
  } else {
    initMasterclass();
  }
})();

/* =========================================================
   14. Placement Success Stories — reveal, slider dots, video modal
   ========================================================= */
(function () {
  'use strict';

  var section = document.getElementById('placement-stories');
  if (!section) return;

  /* ---------- 1. Scroll reveal ---------- */
  var items = section.querySelectorAll('[data-ps]');

  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add('is-visible');
          obs.unobserve(e.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('is-visible'); });
  }

  /* ---------- 2. Slider dots (tablet / mobile) ---------- */
  var track = document.getElementById('psTrack');
  var dotsBox = document.getElementById('psDots');
  if (!track || !dotsBox) return;

  var cards = track.querySelectorAll('.ps-card');

  cards.forEach(function (_, i) {
    var d = document.createElement('span');
    d.className = 'ps-dot' + (i === 0 ? ' is-active' : '');
    dotsBox.appendChild(d);
  });
  var dots = dotsBox.children;

  var ticking = false;
  function updateDots() {
    ticking = false;
    var max = track.scrollWidth - track.clientWidth;
    var idx;
    if (max <= 0) {
      idx = 0;
    } else if (track.scrollLeft >= max - 4) {
      idx = cards.length - 1;
    } else {
      var step = cards[1] ? cards[1].offsetLeft - cards[0].offsetLeft : 1;
      idx = Math.round(track.scrollLeft / step);
    }
    for (var i = 0; i < dots.length; i++) {
      dots[i].classList.toggle('is-active', i === idx);
    }
  }

  track.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(updateDots); }
  }, { passive: true });

  /* ---------- 3. Video modal (loads iframe only when opened) ---------- */
  var modal = document.getElementById('psVideoModal');
  var frame = document.getElementById('psVideoFrame');
  if (!modal || !frame) return;

  modal.addEventListener('show.bs.modal', function (ev) {
    var src = ev.relatedTarget && ev.relatedTarget.getAttribute('data-video');
    if (src) frame.src = src + (src.indexOf('?') > -1 ? '&' : '?') + 'autoplay=1&rel=0';
  });
  modal.addEventListener('hidden.bs.modal', function () {
    frame.src = '';
  });
})();