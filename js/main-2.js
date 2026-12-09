/* =========================================================
   Reveal-on-scroll animations for [data-anim] elements
   ========================================================= */
(function () {
    function initReveal() {
        var items = document.querySelectorAll('[data-anim]');
        if (!items.length) return;

        // Fallback for old browsers
        if (!('IntersectionObserver' in window)) {
            items.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target); // animate once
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
   Testimonials — mobile slider dots
   ========================================================= */
(function () {
    function initTestimonialDots() {
        var track = document.getElementById('testiTrack');
        var dotsWrap = document.getElementById('testiDots');
        if (!track || !dotsWrap) return;

        var cards = track.querySelectorAll('.testi-card');
        var dots = [];

        // Build one dot per card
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

        // Highlight the dot of the card closest to the left edge
        var ticking = false;
        function updateActive() {
            var scrollLeft = track.scrollLeft;
            var active = 0;
            var minDist = Infinity;

            // Reached the end → last dot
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
   Life at IZee
   ========================================================= */
(function () {
    function initLifeMarquee() {
        var stage = document.getElementById('lifeStage');
        if (!stage) return;

        var cards = Array.prototype.slice.call(stage.querySelectorAll('.life-card'));
        var N = cards.length;
        if (!N) return;

        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var SPEED = reduceMotion ? 0 : 45;      // px per second

        var cardW = 0, step = 0, total = 0, half = 0;
        var offset = 0, velocity = 0;
        var hovering = false, dragging = false, inView = false;
        var lastTime = 0, rafId = null;
        var visibleState = new Array(N);

        function measure() {
            var cs = getComputedStyle(stage);
            cardW = parseFloat(cs.getPropertyValue('--card-w')) || 230;
            var gap = parseFloat(cs.getPropertyValue('--card-gap')) || 30;
            step = cardW + gap;
            total = N * step;
            half = stage.clientWidth / 2;
            render();
        }

        function render() {
            var range = half + step * 0.5;
            for (var i = 0; i < N; i++) {
                // position in [-total/2, total/2]
                var x = ((i * step - offset) % total + total) % total;
                if (x > total / 2) x -= total;

                var show = Math.abs(x) < half + cardW;
                if (show !== visibleState[i]) {
                    cards[i].style.visibility = show ? 'visible' : 'hidden';
                    visibleState[i] = show;
                }
                if (!show) continue;

                var t = x / range;                     // -1 … 1 across the screen
                var at = Math.abs(t);
                var rotY = -t * 30;                    // cards face the centre (concave curve)
                var rotZ = t * 7;                      // slight tilt like the design
                var ty = t * t * cardW * 0.2;          // smile-shaped arc
                var tz = at * cardW * 0.12;

                cards[i].style.transform =
                    'translate3d(' + x.toFixed(1) + 'px,' + ty.toFixed(1) + 'px,' + tz.toFixed(1) + 'px)' +
                    ' rotateY(' + rotY.toFixed(2) + 'deg) rotateZ(' + rotZ.toFixed(2) + 'deg)';
                cards[i].style.zIndex = String(100 - Math.round(at * 50));
            }
        }

        function tick(now) {
            var dt = Math.min((now - lastTime) / 1000, 0.05);
            lastTime = now;

            if (!dragging) {
                if (Math.abs(velocity) > 0.5) {
                    offset += velocity * dt;
                    velocity *= 0.94;                  // inertia decay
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

        /* Hover pause (mouse only) */
        stage.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') hovering = true; });
        stage.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') hovering = false; });

        /* Drag / swipe */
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

        /* Run only while visible */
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

        /* Re-measure on resize */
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
   Visionaries 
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

        // Reset when switching between mobile and desktop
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
   Global Immersion  
   ========================================================= */
(function () {
    function initGlobalMarquee() {
        var rows = document.querySelectorAll('.gi-marquee');
        if (!rows.length) return;

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var SPEED = 45; // px per second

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

                var w = base.getBoundingClientRect().width; // one group incl. trailing gap
                if (!w) return;

                // enough groups so the track always covers viewport + one loop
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

            // Rebuild on width change only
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

            // Run only while visible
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
   Leadership & Corporate Masterclass
   ========================================================= */
(function () {
    function initMasterclass() {
        var section = document.getElementById('leadership-masterclass');
        if (!section) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var PERIOD = 4500;   // ms each image stays
        var STAGGER = 900;   // ms offset between cards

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
   PLACEMENT SUCCESS STORIES — reveal, slider dots, video modal
   (add to js/main-2.js or load as its own file)
   ========================================================= */
(function () {
    'use strict';

    var section = document.getElementById('placement-stories');
    if (!section) return;

    /* ---------- 1. Scroll reveal ---------- */
    var items = section.querySelectorAll('[data-ps]');
    var title = section.querySelector('.ps-title');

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
            idx = cards.length - 1;                      // reached the end
        } else {
            var step = cards[1].offsetLeft - cards[0].offsetLeft;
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

    modal.addEventListener('show.bs.modal', function (ev) {
        var src = ev.relatedTarget && ev.relatedTarget.getAttribute('data-video');
        if (src) frame.src = src + (src.indexOf('?') > -1 ? '&' : '?') + 'autoplay=1&rel=0';
    });
    modal.addEventListener('hidden.bs.modal', function () {
        frame.src = '';                                  // stops playback
    });
})();