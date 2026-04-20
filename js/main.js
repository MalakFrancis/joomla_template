/**
 * main.js
 * Road9 Media — All Modules (Vanilla JS)
 *
 * Complete vanilla-JS rewrite of the Road9 Joomla template application layer.
 * Every jQuery call has been replaced with native DOM APIs. jQuery Waypoints
 * have been replaced with IntersectionObserver. The easeScroll plugin has
 * been removed entirely.
 *
 * NO jQuery. NO Waypoints. NO easeScroll.
 *
 * ── Modules ──────────────────────────────────────────────────────────
 *   R9AnimateCss       — Standalone animateCss() helper (Animate.css)
 *   R9NavAnim          — Side nav overlay entrance/exit animations (anime.js)
 *   R9Animations       — All page entrance & scroll-triggered animations
 *   R9NavbarScrolling  — Navbar slide up/down on scroll
 *   R9SideNav          — Overlay navigation menu
 *   R9SmoothScroll     — Anchor smooth scrolling
 *   R9Swiper           — Universal data-attribute Swiper init
 *   R9Scrollify        — Section navigation with sticky buttons
 *   R9ParollerInit     — Paroller parallax initializer
 *   R9MainSecOpacity   — Hero section scroll fade
 *   R9DrawSvg          — SVG scroll placeholder
 *   R9VideoAspectRatio — Hero video sizing
 *   R9InlineFeatures   — Connectors, forms, social share, etc.
 *
 * ── Load order in Joomla ─────────────────────────────────────────────
 *   1. road9-plugins.min.js  (CDN loader + paroller)
 *   2. road9-main.min.js     (this file)
 * ─────────────────────────────────────────────────────────────────────
 */


// =====================================================================
// R9Config — SINGLE ANIMATION CONFIGURATION
// Change these values to globally control every animation speed, easing,
// delay, and AOS setting across the entire website.
// =====================================================================

var R9Config = {

    // ── Global speed multiplier ──────────────────────────────────────
    // 1.0 = default speeds.  0.5 = twice as fast.  2.0 = twice as slow.
    // Every duration and delay in the site is multiplied by this value.
    speed: 1.0,

    // ── Easing ───────────────────────────────────────────────────────
    // anime.js easing for all animations (SVG draw, fade, slide).
    // easeOutExpo = fast start, long elegant deceleration.
    // See https://animejs.com/documentation/#pennerFunctions
    easing: 'easeOutExpo',

    // ── Hero / entrance durations (ms, before speed multiplier) ─────
    hero: {
        blurIn:        750,     // Logo / image blur-in reveal
        titleFadeIn:   1000,    // Title text fade-in
        svgDraw:       2000,    // SVG stroke draw-on (banner, CTA text)
        svgDrawShort:  1000,    // Shorter SVG draw (down-arrow, frame)
    },

    // ── Inner page header durations ─────────────────────────────────
    innerHeader: {
        imageSlide:    750,     // Image slide-down + de-blur
        svgDraw:       700,     // Logo SVG draw-on
        titleFade:     800,     // Title fade-in
        underline:     500,     // Title underline expand
        descFade:      1000,    // Description heading / paragraph
        moreFade:      400,     // "More" link fade-in
        viewAllSvg:    800,     // "View all" SVG draw
        frameSvg:      500,     // Corner frame SVG
    },

    // ── Scroll-triggered animations ─────────────────────────────────
    scroll: {
        brochureSvg:   1500,    // Service brochure SVG draw-on
        ctaSvg:        800,     // "Let's Talk" / CTA SVG text
        testimonial:   800,     // Testimonial footer SVG
    },

    // ── Navigation overlay (anime.js timelines) ─────────────────────
    nav: {
        overlaySlide:  1000,    // Overlay items slide-in
        listItem:      500,     // Individual nav list items
        listStagger:   100,     // Stagger delay between list items (ms)
        svgDraw:       500,     // Active nav / logo SVG draw
        svgStagger:    50,      // Stagger between SVG paths
    },

    // ── Scroll behaviour ────────────────────────────────────────────
    // Controls ALL programmatic scrolling: scrollify, smooth-scroll anchors,
    // and the home__main--down arrow.
    scroll_duration: 1250,      // Global smooth-scroll duration (ms)

    // ── Slide toggle (accordion, other-services) ────────────────────
    slideToggle: {
        duration: 500,          // max-height transition (ms)
    },

    // ── Stagger delay multipliers (per-index, ms) ───────────────────
    stagger: {
        small:   30,            // Frame SVG paths
        medium:  50,            // SVG fills, logo paths
        large:   100,           // Nav list items
        xlarge:  150,           // "View all" SVG
        xxlarge: 250,           // Down-arrow, CTA delays
    },

    // ── Swiper slider ────────────────────────────────────────────────
    swiper: {
        speed: 1000,            // Default slide transition speed (ms)
    },

    // ── AOS (Animate On Scroll library) ─────────────────────────────
    // AOS easing is set automatically from R9Config.easing (converted).
    aos: {
        offset:    120,
        duration:  1200,
        once:      false,
    },

    // ── Paroller parallax ───────────────────────────────────────────
    paroller: {
        transition: 'transition 0.05s ease',
    },

    // ── Preloader ────────────────────────────────────────────────────
    preloader: {
        selector:    '#site-preloader',  // Preloader element selector
        hiddenClass: 'is-hidden',        // Class that triggers CSS slide-up
        fallbackMs:  1500,               // Timeout fallback if transitionend doesn't fire
        safetyMs:    4000,               // Max wait before force-hiding
    },
};

/**
 * Apply the global speed multiplier to a raw duration value.
 * @param  {number} ms - Base duration in milliseconds
 * @returns {number} Adjusted duration
 */
function r9Speed(ms) {
    return Math.round(ms * R9Config.speed);
}

/**
 * Smooth-scroll to a Y position with configurable duration.
 * Uses requestAnimationFrame instead of behavior:'smooth' so the
 * speed is controlled by R9Config.scroll_duration × speed multiplier.
 *
 * @param {number}   targetY   - Target scrollY position
 * @param {Function} [callback] - Called when scroll completes
 */
// Flag: true while r9ScrollTo is animating. Modules can check this
// to avoid interfering with the programmatic scroll.
var r9IsScrolling = false;

function r9ScrollTo(targetY, callback) {
    var duration  = r9Speed(R9Config.scroll_duration);
    var startY    = window.scrollY;
    var distance  = targetY - startY;
    var startTime = null;

    if (distance === 0) {
        if (callback) callback();
        return;
    }

    r9IsScrolling = true;

    // easeOutExpo — matches R9Config.easing feel for scroll
    function easeOutExpo(t) {
        return t === 1 ? 1 : 1 - Math.pow(2, -10 * t);
    }

    function step(timestamp) {
        if (!startTime) startTime = timestamp;
        var elapsed  = timestamp - startTime;
        var progress = Math.min(elapsed / duration, 1);
        var eased    = easeOutExpo(progress);

        window.scrollTo(0, startY + distance * eased);

        if (progress < 1) {
            requestAnimationFrame(step);
        } else {
            r9IsScrolling = false;
            if (callback) callback();
        }
    }

    requestAnimationFrame(step);
}

/**
 * Convert anime.js easing name to a CSS-compatible AOS easing.
 * Maps penner function names to CSS cubic-bezier equivalents.
 */
function r9AosEasing() {
    var map = {
        'easeOutExpo':    'ease-out',
        'easeOutQuad':    'ease-out',
        'easeOutCubic':   'cubic-bezier(0.33, 1, 0.68, 1)',
        'easeOutQuart':   'cubic-bezier(0.25, 1, 0.5, 1)',
        'easeInOutSine':  'ease-in-out',
        'easeInOutQuad':  'ease-in-out',
        'easeInOutCubic': 'cubic-bezier(0.65, 0, 0.35, 1)',
    };
    return map[R9Config.easing] || 'ease-out';
}

// Inject CSS custom properties so CSS transitions respect the same config.
(function injectCSSVars() {
    var root = document.documentElement.style;
    root.setProperty('--r9-speed',               R9Config.speed);
    root.setProperty('--r9-transition-duration',  (0.4 * R9Config.speed) + 's');
    root.setProperty('--r9-transition-fast',      (0.2 * R9Config.speed) + 's');
    root.setProperty('--r9-transition-slow',      (0.9 * R9Config.speed) + 's');
    root.setProperty('--r9-slide-toggle-duration', r9Speed(R9Config.slideToggle.duration) + 'ms');
    root.setProperty('--r9-aos-duration',          r9Speed(R9Config.aos.duration) + 'ms');
})();


// =====================================================================
// HELPER: animateCss()
// Standalone replacement for the jQuery $.fn.animateCss extension.
// Adds Animate.css classes, listens for animationend, cleans up.
// =====================================================================

/**
 * Apply an Animate.css animation to an element, then clean up.
 *
 * @param {HTMLElement} el            - The DOM element to animate
 * @param {string}      animationName - One or more Animate.css class names (space-separated)
 * @param {Function}    [callback]    - Called after the animation ends
 */
function animateCss(el, animationName, callback) {
    'use strict';
    if (!el) { return; }

    el.classList.add('animated');
    animationName.split(' ').forEach(function (cls) {
        if (cls) { el.classList.add(cls); }
    });

    function handleEnd() {
        el.removeEventListener('animationend', handleEnd);
        el.classList.remove('animated');
        animationName.split(' ').forEach(function (cls) {
            if (cls) { el.classList.remove(cls); }
        });
        if (typeof callback === 'function') { callback(); }
    }

    el.addEventListener('animationend', handleEnd, { once: true });
}


// =====================================================================
// HELPER: onEnterViewport()
// Replaces jQuery Waypoints with IntersectionObserver.
// =====================================================================

/**
 * Fire a callback when an element enters the viewport.
 *
 * @param  {HTMLElement} el       - Element to observe
 * @param  {Function}    callback - Called with the IntersectionObserverEntry
 * @param  {Object}      [options] - IntersectionObserver options
 * @returns {IntersectionObserver}  - The observer instance (for manual disconnect)
 */
function onEnterViewport(el, callback, options) {
    'use strict';
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                callback(entry);
                // For one-shot waypoints, disconnect after firing
            }
        });
    }, options || { threshold: 0.1 });
    observer.observe(el);
    return observer;
}


// =====================================================================
// HELPER: slideToggle / slideUp / slideDown
// CSS max-height transition replacements for jQuery slide methods.
// =====================================================================

/**
 * Toggle an element's visibility with a max-height CSS transition.
 * @param {HTMLElement} el - Element to toggle
 */
function slideToggle(el) {
    'use strict';
    el.style.transition = 'max-height ' + r9Speed(R9Config.slideToggle.duration) + 'ms ease';
    if (el.style.maxHeight && el.style.maxHeight !== '0px') {
        el.style.maxHeight = '0px';
        el.style.overflow  = 'hidden';
    } else {
        el.style.maxHeight = el.scrollHeight + 'px';
        el.style.overflow  = 'hidden';
    }
}

/**
 * Collapse an element by setting max-height to 0.
 * @param {HTMLElement} el - Element to collapse
 */
function slideUp(el) {
    'use strict';
    el.style.transition = 'max-height ' + r9Speed(R9Config.slideToggle.duration) + 'ms ease';
    el.style.maxHeight  = el.scrollHeight + 'px'; // Set current height first
    // Force a reflow so the browser registers the starting value
    el.offsetHeight; // eslint-disable-line no-unused-expressions
    el.style.maxHeight = '0px';
    el.style.overflow  = 'hidden';
}


// =====================================================================
// MODULE: R9AnimateCss
// Registers the standalone animateCss function. In the jQuery version
// this extended $.fn; now it's a global helper defined above.
// =====================================================================

var R9AnimateCss = (function () {
    'use strict';

    /**
     * Init is a no-op now — animateCss() is defined as a global function above.
     * Kept for API compatibility with the entry point.
     */
    function init() {
        // animateCss() is already available globally.
        // This function exists so the entry point can call R9AnimateCss.init()
        // without errors.
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9NavAnim
// Side Navigation Overlay Entrance / Exit Animations (anime.js)
//
// Creates anime.js timelines for the overlay nav panel open and close.
// All $(el).css('opacity') and $(el).css('fill') calls have been
// replaced with getComputedStyle(el).opacity / .fill.
// =====================================================================

var R9NavAnim = (function () {
    'use strict';

    var navTimeline = null;

    /**
     * Build the timeline lazily (anime.js must be loaded first).
     */
    function ensureTimeline() {
        if (navTimeline) { return; }
        if (typeof anime === 'undefined') { return; }

        navTimeline = anime
            .timeline({ direction: 'normal', autoplay: false })

            // Step 1: Overlay section titles slide in from top
            .add(
                {
                    targets:  '.overlay .overlay__single .overlay__single--item',
                    keyframes: [
                        { translateY: -50, opacity: 0, duration: 0 },
                        {
                            translateY: 0,
                            opacity: function (el) {
                                return getComputedStyle(el).opacity;
                            },
                            duration: r9Speed(R9Config.nav.overlaySlide),
                        },
                    ],
                    easing: R9Config.easing,
                },
                '-=250'
            )

            // Step 2: Nav list items slide in from the left with staggered delay
            .add(
                {
                    targets: '.overlay .overlay__single .overlay__single--list-items .overlay__single--list-item',
                    keyframes: [
                        { translateX: -80, opacity: 0, duration: 0 },
                        {
                            translateX: 0,
                            opacity: function (el) {
                                return getComputedStyle(el).opacity;
                            },
                            duration: r9Speed(R9Config.nav.listItem),
                        },
                    ],
                    delay: function (el, index) {
                        return index * r9Speed(R9Config.nav.listStagger);
                    },
                    easing: 'linear',
                },
                '-=250'
            )

            // Step 3: Active nav item SVG path draw-on animation
            .add(
                {
                    targets: [
                        '.overlay .overlay__single .overlay__single--list-items .overlay__single--list-item a.active svg path',
                    ],
                    strokeDashoffset: [anime.setDashoffset, 0],
                    fill: [
                        'rgba(0,0,0,0)',
                        function (el) {
                            return getComputedStyle(el).fill;
                        },
                    ],
                    easing:    R9Config.easing,
                    duration:  r9Speed(R9Config.nav.svgDraw),
                    delay: function (el, index) {
                        return index * r9Speed(R9Config.nav.svgStagger);
                    },
                    direction: 'alternate',
                    loop:      false,
                },
                '-=750'
            )

            // Step 4: Road9 logo SVG draw-on animation
            .add({
                targets: '.overlay .overlay__single .overlay__single--r9-logo a svg path',
                strokeDashoffset: [anime.setDashoffset, 0],
                fill: [
                    'rgba(0,0,0,0)',
                    function (el) {
                        return getComputedStyle(el).fill;
                    },
                ],
                easing:    R9Config.easing,
                duration:  r9Speed(R9Config.nav.svgDraw),
                delay: function (el, index) {
                    return index * r9Speed(R9Config.nav.svgStagger);
                },
                direction: 'alternate',
                loop:      false,
            });
    }

    return {
        /**
         * Play the navigation entrance animation.
         * @param {Function} [callback] - Called when animation completes
         */
        main_nav_enterence: function (callback) {
            ensureTimeline();
            if (!navTimeline) { if (callback) { callback(); } return; }

            if (navTimeline.reversed) {
                navTimeline.reverse();
            }
            navTimeline.play();
            if (callback) {
                navTimeline.finished.then(callback);
            }
        },

        /**
         * Play the navigation exit animation (timeline in reverse).
         * @param {Function} [callback] - Called when animation completes
         */
        main_nav_exit: function (callback) {
            ensureTimeline();
            if (!navTimeline) { if (callback) { callback(); } return; }

            if (!navTimeline.reversed) {
                navTimeline.reverse();
            }
            navTimeline.play();
            if (callback) {
                navTimeline.finished.then(callback);
            }
        },
    };
})();


// =====================================================================
// MODULE: R9Animations
// All page entrance and scroll-triggered animations via anime.js
// and IntersectionObserver (replaces jQuery Waypoints).
//
// Sections:
//   1. Home page hero    — logo blur-in, title, SVG draw, down-arrow
//   2. Services brochure — SVG draw-on when scrolled into view
//   3. CTA sections      — "Let's Talk" / "Let's Have Coffee" SVG draw-on
//   4. Testimonials      — Footer SVG path draw-on
//   5. Inner header      — Image, logo SVG, title, description, frame
//   6. Mobile listing    — Project description fade-in/out on scroll
// =====================================================================

var R9Animations = (function () {
    'use strict';

    // ──────────────────────────────────────────────────────────────────
    // 1. HOME PAGE HERO ANIMATIONS
    // ──────────────────────────────────────────────────────────────────

    function initHomeHero() {
        if (!document.querySelector('.home__main')) { return; }
        if (typeof anime === 'undefined') { return; }

        anime
            .timeline({ direction: 'normal' })

            // Logo: blur-in from invisible
            .add({
                targets: '.home__main .home__main--logo img',
                keyframes: [
                    { opacity: 0, filter: ['blur(12px)'], duration: 0 },
                    {
                        opacity: function (el) { return getComputedStyle(el).opacity; },
                        filter:  ['blur(0px)'],
                        duration: r9Speed(R9Config.hero.blurIn),
                    },
                ],
                easing: R9Config.easing,
            })

            // Title: blur-in (desktop only — skipped on mobile to avoid LCP delay)
            .add({
                targets: '.home__main .home__main--title',
                keyframes: window.innerWidth >= 992
                    ? [
                        { filter: ['blur(12px)'], opacity: 0, duration: 0 },
                        {
                            filter:  ['blur(0px)'],
                            opacity: function (el) { return getComputedStyle(el).opacity; },
                            duration: r9Speed(R9Config.hero.titleFadeIn),
                        },
                    ]
                    : [
                        { opacity: 1, duration: 0 },
                    ],
                easing: R9Config.easing,
            })

            // Banner SVG: stroke draw-on then fill
            .add(
                {
                    targets: [
                        '.home__main .home__main--banner svg text',
                        '.home__main .home__main--banner svg path',
                    ],
                    strokeDashoffset: [anime.setDashoffset, 0],
                    fill: [
                        'rgba(0, 0, 0, 0)',
                        function (el) { return getComputedStyle(el).fill; },
                    ],
                    easing:    R9Config.easing,
                    duration:  r9Speed(R9Config.hero.svgDraw),
                    delay: function (el, index) { return index * r9Speed(R9Config.stagger.medium); },
                },
                '-=250'
            )

            // Down-arrow SVG: stroke draw-on then fill (staggered)
            .add(
                {
                    targets: [
                        '.home__main .home__main--down svg rect',
                        '.home__main .home__main--down svg path',
                    ],
                    strokeDashoffset: [anime.setDashoffset, 0],
                    fill: [
                        'rgba(0, 0, 0, 0)',
                        function (el) { return getComputedStyle(el).fill; },
                    ],
                    easing:    R9Config.easing,
                    duration:  r9Speed(R9Config.hero.svgDrawShort),
                    delay: function (el, index) { return index * r9Speed(R9Config.stagger.xxlarge); },
                },
                '-=250'
            );
    }


    // ──────────────────────────────────────────────────────────────────
    // 2. SERVICE SECTION BROCHURE SVG ANIMATIONS
    //    IntersectionObserver-triggered SVG draw-on for each .brochure__logo svg
    // ──────────────────────────────────────────────────────────────────

    function initServiceBrochureSvg() {
        var brochureSvgs = document.querySelectorAll('.section__service .brochure .brochure__logo svg');
        if (!brochureSvgs.length) { return; }

        // Check that at least one SVG has drawable elements
        var hasDrawable = false;
        brochureSvgs.forEach(function (svg) {
            if (svg.querySelector('path, line, circle')) { hasDrawable = true; }
        });
        if (!hasDrawable) { return; }
        if (typeof anime === 'undefined') { return; }

        brochureSvgs.forEach(function (svgEl) {
            // Use rootMargin to approximate the original waypoint offset of windowHeight + 200
            onEnterViewport(svgEl, function (entry) {
                var sectionService = svgEl.closest('.section__service');
                if (!sectionService || !sectionService.id) { return; }

                var sectionId = '#' + sectionService.id;

                anime({
                    targets: [
                        sectionId + ' .brochure .brochure__logo svg path',
                        sectionId + ' .brochure .brochure__logo svg line',
                        sectionId + ' .brochure .brochure__logo svg circle',
                    ],
                    strokeDashoffset: [anime.setDashoffset, 0],
                    fill: [
                        function (el) {
                            var brochure = el.closest('.brochure');
                            return brochure ? getComputedStyle(brochure).backgroundColor : 'rgba(0,0,0,0)';
                        },
                        function (el) { return getComputedStyle(el).fill; },
                    ],
                    duration:  r9Speed(R9Config.scroll.brochureSvg),
                    delay: function (el, i) { return (i + 1) * r9Speed(R9Config.stagger.small); },
                    easing:    R9Config.easing,
                    direction: 'alternate',
                    loop:      0,
                });

                // One-shot: disconnect after first trigger
                entry.target._r9Observer && entry.target._r9Observer.disconnect();
            }, { rootMargin: '200px 0px 200px 0px', threshold: 0.01 });

            // Store observer reference for disconnect
            // (onEnterViewport returns it, but we also need to tag the element)
        });
    }


    // ──────────────────────────────────────────────────────────────────
    // 3. CTA SECTIONS — "Let's Talk" / "Let's Have Coffee" SVG DRAW-ON
    // ──────────────────────────────────────────────────────────────────

    function initCtaSvg() {
        var ctaEls = document.querySelectorAll('.lets-talk, .lets-have-coffee');
        if (!ctaEls.length) { return; }
        if (typeof anime === 'undefined') { return; }

        // Observe only the first CTA element (mirrors original behaviour)
        var firstCta = ctaEls[0];
        var fired = false;

        onEnterViewport(firstCta, function () {
            if (fired) { return; }
            fired = true;

            anime({
                targets: [
                    '.lets-talk .lets-talk__link svg text',
                    '.lets-have-coffee .lets-have-coffee__link svg text',
                    '.testimonial__footer svg path',
                    '.lets-talk .lets-talk__link svg text tspan',
                    '.lets-have-coffee .lets-have-coffee__link svg text tspan',
                ],
                fill: [
                    'rgba(0, 0, 0, 0)',
                    function (el) { return getComputedStyle(el).fill; },
                ],
                strokeDashoffset: [anime.setDashoffset, 0],
                easing:    R9Config.easing,
                duration:  r9Speed(R9Config.scroll.ctaSvg),
                delay: function (el, index) { return (index + 1) * r9Speed(R9Config.stagger.xxlarge); },
                direction: 'normal',
                loop:      0,
            });
        }, { rootMargin: '100px 0px 100px 0px', threshold: 0.01 });
    }


    // ──────────────────────────────────────────────────────────────────
    // 4. TESTIMONIAL FOOTER SVG PATH DRAW-ON
    // ──────────────────────────────────────────────────────────────────

    function initTestimonialSvg() {
        var slider = document.querySelector('.testimonial__slider');
        if (!slider) { return; }
        if (typeof anime === 'undefined') { return; }

        var fired = false;
        onEnterViewport(slider, function () {
            if (fired) { return; }
            fired = true;

            anime({
                targets: ['.testimonial__footer svg path'],
                strokeDashoffset: [anime.setDashoffset, 0],
                easing:    R9Config.easing,
                duration:  r9Speed(R9Config.scroll.testimonial),
                delay: function (el, index) { return (index + 1) * r9Speed(R9Config.stagger.small); },
                direction: 'normal',
            });
        }, { rootMargin: '100px 0px 100px 0px', threshold: 0.01 });
    }


    // ──────────────────────────────────────────────────────────────────
    // 5. INNER HEADER ANIMATIONS
    // ──────────────────────────────────────────────────────────────────

    function initInnerHeader() {
        if (!document.querySelector('.inner__header')) { return; }
        if (typeof anime === 'undefined') { return; }

        anime
            .timeline({ direction: 'normal', loop: false })

            // Hero image: slide down and de-blur
            .add(
                {
                    targets: '.inner__header .inner__item img',
                    keyframes: [
                        { translateY: -100, opacity: 0, filter: ['blur(12px)'], duration: 0 },
                        {
                            translateY: 0,
                            opacity: function (el) { return getComputedStyle(el).opacity; },
                            filter:  ['blur(0)'],
                            duration: r9Speed(R9Config.innerHeader.imageSlide),
                        },
                    ],
                    easing: R9Config.easing,
                },
                '+=300'
            )

            // Inner logo SVG: stroke draw-on then fill
            .add({
                targets: [
                    '.inner__header .inner__logo svg text',
                    '.inner__header .inner__logo svg text tspan',
                    '.inner__header .inner__logo svg path',
                    '.inner__header .inner__logo svg line',
                    '.inner__header .inner__logo svg circle',
                ],
                strokeDashoffset: [anime.setDashoffset, 0],
                fill: [
                    'rgba(0, 0, 0, 0)',
                    function (el) { return getComputedStyle(el).fill; },
                ],
                duration: r9Speed(R9Config.innerHeader.svgDraw),
                delay: function (el, index) { return (index + 1) * r9Speed(R9Config.stagger.medium); },
                easing:   R9Config.easing,
            })

            // Page title: fade in
            .add(
                {
                    targets: ['.inner__header .inner__info .inner__title'],
                    keyframes: [
                        { opacity: 0, duration: 0 },
                        {
                            opacity: function (el) { return getComputedStyle(el).opacity; },
                            duration: r9Speed(R9Config.innerHeader.titleFade),
                        },
                    ],
                    easing: R9Config.easing,
                },
                '-=400'
            )

            // Title underline: expand width and fade in
            .add(
                {
                    targets: '.inner__header .inner__info .inner__title--underline',
                    easing: R9Config.easing,
                    keyframes: [
                        { width: 0, opacity: 0, duration: 0 },
                        {
                            width:   function (el) { return getComputedStyle(el).width; },
                            opacity: function (el) { return getComputedStyle(el).opacity; },
                            duration: r9Speed(R9Config.innerHeader.underline),
                        },
                    ],
                },
                '-=1200'
            )

            // Description heading: fade in
            .add(
                {
                    targets: ['.inner__header .inner__info .inner__description h1'],
                    keyframes: [
                        { opacity: 0, duration: 0 },
                        {
                            opacity: function (el) { return getComputedStyle(el).opacity; },
                            duration: r9Speed(R9Config.innerHeader.descFade),
                        },
                    ],
                    easing: R9Config.easing,
                },
                '-=1200'
            )

            // Description paragraph: fade in (slightly later)
            .add(
                {
                    targets: ['.inner__header .inner__info .inner__description p'],
                    keyframes: [
                        { opacity: 0, duration: 0 },
                        {
                            opacity: function (el) { return getComputedStyle(el).opacity; },
                            duration: r9Speed(R9Config.innerHeader.descFade),
                        },
                    ],
                    easing: R9Config.easing,
                },
                '-=400'
            )

            // "More" link: fade in
            .add(
                {
                    targets: ['.inner__header .inner__info .inner__more'],
                    keyframes: [
                        { opacity: 0, duration: 0 },
                        {
                            opacity: function (el) { return getComputedStyle(el).opacity; },
                            duration: r9Speed(R9Config.innerHeader.moreFade),
                        },
                    ],
                    easing: R9Config.easing,
                },
                '-=1000'
            )

            // "View all" SVG link: stroke draw-on then fill
            .add(
                {
                    targets: [
                        '.inner__header .inner__info .inner__view-all svg text tspan',
                        '.inner__header .inner__info .inner__view-all svg path',
                    ],
                    fill: [
                        'rgba(0, 0, 0, 0)',
                        function (el) { return getComputedStyle(el).fill; },
                    ],
                    strokeDashoffset: [anime.setDashoffset, 0],
                    duration: r9Speed(R9Config.innerHeader.viewAllSvg),
                    delay: function (el, index) { return (index + 1) * r9Speed(R9Config.stagger.xlarge); },
                    easing:    R9Config.easing,
                    direction: 'normal',
                },
                '-=500'
            )

            // Corner frame SVG: draw-on from absolute start (offset "0")
            .add(
                {
                    targets: [
                        '.inner__header .inner__frame svg path',
                        '.inner__header .inner__frame svg line',
                        '.inner__header .inner__frame svg circle',
                    ],
                    strokeDashoffset: [anime.setDashoffset, 0],
                    fill: [
                        'rgba(0, 0, 0, 0)',
                        function (el) { return getComputedStyle(el).fill; },
                    ],
                    duration: r9Speed(R9Config.innerHeader.frameSvg),
                    delay: function (el, index) { return (index + 1) * r9Speed(R9Config.stagger.small); },
                    easing:   R9Config.easing,
                },
                '0'
            );
    }


    // ──────────────────────────────────────────────────────────────────
    // 6. MOBILE LISTING — PROJECT DESCRIPTION SCROLL ANIMATIONS
    //    Each .project__description fades in its children when scrolled
    //    into view and fades them out when scrolling back.
    //    Uses IntersectionObserver (replaces jQuery Waypoints).
    // ──────────────────────────────────────────────────────────────────

    function initMobileListing() {
        var projects = document.querySelectorAll('#mobile-listing-main .scrollify__content .project');
        if (!projects.length) { return; }

        var descriptions = document.querySelectorAll('#mobile-listing-main .project__description');

        descriptions.forEach(function (descEl) {
            // Use a two-threshold observer to detect enter/exit direction
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    var children = descEl.querySelectorAll(
                        '.project__title, .project__subtitle, .project__text, .project__view-more'
                    );
                    var currentDesc = descEl.closest('.project__description');
                    var project     = descEl.closest('.project');
                    var prevProject = project ? project.previousElementSibling : null;
                    var prevDesc    = prevProject ? prevProject.querySelector('.project__description') : null;

                    if (entry.isIntersecting) {
                        // Scrolling DOWN — show current, hide previous
                        if (currentDesc && currentDesc.classList.contains('d-none')) {
                            currentDesc.classList.remove('d-none');
                        }
                        children.forEach(function (child) {
                            animateCss(child, 'fadeInLeft');
                        });
                        if (prevDesc) {
                            animateCss(prevDesc, 'fadeOutLeft slow', function () {
                                if (prevDesc && !prevDesc.classList.contains('d-none')) {
                                    prevDesc.classList.add('d-none');
                                }
                            });
                        }
                    } else {
                        // Scrolling UP — restore previous, hide current
                        if (prevDesc) {
                            if (prevDesc.classList.contains('d-none')) {
                                prevDesc.classList.remove('d-none');
                            }
                            var prevChildren = prevDesc.querySelectorAll(
                                '.project__title, .project__subtitle, .project__text, .project__view-more'
                            );
                            prevChildren.forEach(function (child) {
                                animateCss(child, 'fadeInLeft');
                            });
                        }
                        animateCss(descEl, 'fadeOutLeft slow', function () {
                            if (descEl && !descEl.classList.contains('d-none')) {
                                descEl.classList.add('d-none');
                            }
                        });
                    }
                });
            }, { rootMargin: '100px 0px 100px 0px', threshold: 0.1 });

            observer.observe(descEl);
        });
    }


    // ── PUBLIC API ─────────────────────────────────────────────────────

    function init() {
        initHomeHero();
        initServiceBrochureSvg();
        initCtaSvg();
        initTestimonialSvg();
        initInnerHeader();
        initMobileListing();
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9NavbarScrolling
// Slides the navbar up when scrolling down past the hero, back down
// when scrolling up.
// =====================================================================

var R9NavbarScrolling = (function () {
    'use strict';

    function init() {
        var navbar = document.querySelector('nav.navbar');
        if (!navbar) { return; }

        var navbarRect = navbar.getBoundingClientRect();
        var lastScroll = navbarRect.top + window.scrollY;

        // Threshold: after hero section height + navbar height (or just navbar on inner pages)
        var homeMain  = document.querySelector('.home__main');
        var threshold = homeMain
            ? homeMain.offsetHeight + navbar.offsetHeight
            : navbar.offsetHeight;

        window.addEventListener('scroll', function () {
            var currentScroll = window.scrollY;

            if (currentScroll > threshold) {
                if (currentScroll < lastScroll) {
                    // Scrolling UP — show navbar
                    navbar.classList.remove('slide-up');
                    navbar.classList.add('slide-down');
                } else {
                    // Scrolling DOWN — hide navbar
                    navbar.classList.remove('slide-down');
                    navbar.classList.add('slide-up');
                }
            } else {
                // Within the hero/threshold zone — reset classes
                if (navbar.classList.contains('slide-down')) { navbar.classList.remove('slide-down'); }
                if (navbar.classList.contains('slide-up'))   { navbar.classList.remove('slide-up');   }
            }

            lastScroll = currentScroll;
        });
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9SideNav
// Full-screen overlay navigation menu.
// Open/close via hamburger, close icon, background overlay, or Escape.
// Panel switching via [data-target] links.
// Entrance/exit animations powered by Animate.css.
// =====================================================================

var R9SideNav = (function () {
    'use strict';

    // ── Vanilla JS replacements for lodash utilities ────────────────

    function capitalize(str) {
        if (!str) { return ''; }
        return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
    }

    function toLower(str) {
        if (!str) { return ''; }
        return str.toLowerCase();
    }

    function isEqual(a, b) {
        return a === b;
    }

    // ── Menu Controller ─────────────────────────────────────────────

    function createMenu(options) {
        var opts = Object.assign(
            { enternce_direction: 'left', exit_direction: 'left', speed: '', animation: 'slide' },
            options
        );

        var htmlEl              = document.documentElement;
        var isLtr               = isEqual(htmlEl.getAttribute('dir'), 'ltr');
        var entranceDirection   = isLtr ? capitalize(opts.enternce_direction) : capitalize(opts.exit_direction);
        var exitDirection       = isLtr ? capitalize(opts.exit_direction)     : capitalize(opts.enternce_direction);

        var animation = {
            speed:    toLower(opts.speed),
            entrance: toLower(opts.animation) + 'In'  + entranceDirection + (opts.speed ? ' ' + opts.speed : ''),
            exit:     toLower(opts.animation) + 'Out' + exitDirection     + (opts.speed ? ' ' + opts.speed : ''),
        };

        // ── DOM references ──────────────────────────────────────────
        var body        = document.body;
        var menu        = document.querySelector('.overlay');
        var bgOverlay   = document.querySelector('.side-open');
        var openIcon    = document.querySelector('.menu-open');
        var closeIcon   = menu ? menu.querySelector('.menu-close') : null;
        var navPanels   = menu ? menu.querySelectorAll('[data-nav]') : [];
        var navTriggers = menu ? menu.querySelectorAll('[data-target]') : [];

        // Track the currently visible panel
        var currentPanel = null;
        navPanels.forEach(function (panel) {
            if (!panel.classList.contains('d-none')) {
                currentPanel = panel;
            }
        });

        if (!menu || !bgOverlay) { return; }

        // ── Event handlers ──────────────────────────────────────────
        body.addEventListener('keyup', function (e) {
            if (isEqual(e.key, 'Escape')) {
                closeMenu();
            }
        });

        if (openIcon)  { openIcon.addEventListener('click', openMenu); }
        if (closeIcon) { closeIcon.addEventListener('click', closeMenu); }
        bgOverlay.addEventListener('click', closeMenu);

        navTriggers.forEach(function (trigger) {
            trigger.addEventListener('click', changePanel);
        });

        // ── Actions ─────────────────────────────────────────────────

        function openMenu() {
            if (menu.classList.contains('open') || bgOverlay.classList.contains('d-block')) { return; }

            bgOverlay.classList.add('d-block');
            animateCss(bgOverlay, 'fadeIn ' + animation.speed);
            menu.classList.add('open');
            animateCss(menu, animation.entrance);
        }

        function closeMenu() {
            if (!menu.classList.contains('open') || !bgOverlay.classList.contains('d-block')) { return; }

            animateCss(bgOverlay, 'fadeOut ' + animation.speed, function () {
                bgOverlay.classList.remove('d-block');
            });

            animateCss(menu, animation.exit, function () {
                menu.classList.remove(animation.exit.split(' ')[0]); // Remove animation class
                if (animation.exit.split(' ')[1]) {
                    menu.classList.remove(animation.exit.split(' ')[1]);
                }
                menu.classList.remove('open');
                resetPanels();
            });
        }

        function changePanel(e) {
            e.preventDefault();

            var targetLink = e.target.closest('a[data-target]');
            if (!targetLink) { return; }

            var targetNav    = targetLink.getAttribute('data-target');
            var targetPanel  = menu.querySelector("[data-nav='" + targetNav + "']");

            if (!targetPanel || !targetPanel.classList.contains('d-none')) { return; }

            // Hide visible sibling panels, then show the target panel
            var siblings = targetPanel.parentElement.children;
            Array.prototype.slice.call(siblings).forEach(function (siblingEl) {
                if (siblingEl === targetPanel) { return; }
                if (siblingEl.classList.contains('menu-close')) { return; }
                if (!siblingEl.classList.contains('d-none')) {
                    animateCss(siblingEl, 'fadeOut fast', function () {
                        siblingEl.classList.add('d-none');
                        targetPanel.classList.remove('d-none');
                        animateCss(targetPanel, 'fadeIn fast');
                    });
                }
            });

            currentPanel = targetPanel;
        }

        /**
         * Reset all panels to their closed state:
         * hide all, then show the last active panel.
         */
        function resetPanels() {
            navPanels.forEach(function (panel) {
                panel.classList.add('d-none');
            });
            if (currentPanel) {
                currentPanel.classList.remove('d-none');
            }
        }
    }

    // ── Public API ──────────────────────────────────────────────────

    function init(options) {
        createMenu(options);
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9SmoothScroll
// Intercepts clicks on same-page anchor links and scrolls smoothly.
// =====================================================================

var R9SmoothScroll = (function () {
    'use strict';

    function init() {
        var anchorLinks = document.querySelectorAll('a[href*="#"]');

        anchorLinks.forEach(function (link) {
            // Skip empty anchors
            if (link.getAttribute('href') === '#') { return; }

            link.addEventListener('click', function (e) {
                // Only act on same-origin, same-pathname links
                var samePathname = location.pathname.replace(/^\//, '') === link.pathname.replace(/^\//, '');
                var sameHost     = location.hostname === link.hostname;

                if (!samePathname || !sameHost) { return; }

                var hash   = link.hash;
                var target = document.querySelector(hash);

                // Try [name=...] fallback if ID not found
                if (!target) {
                    target = document.querySelector('[name=' + hash.slice(1) + ']');
                }

                if (!target) { return; }

                e.preventDefault();

                var targetTop = target.getBoundingClientRect().top + window.scrollY;

                window.scrollTo({ top: targetTop, behavior: 'smooth' });

                // Ensure target is focused for accessibility
                setTimeout(function () {
                    target.focus();
                    if (document.activeElement !== target) {
                        target.setAttribute('tabindex', '-1');
                        target.focus();
                    }
                }, 1000);
            });
        });
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9Swiper
// Universal data-attribute driven Swiper slider init.
// Already vanilla JS — minimal changes needed.
// =====================================================================

var R9Swiper = (function () {
    'use strict';

    function init() {
        if (typeof Swiper === 'undefined') { return; }

        var sliders = document.querySelectorAll('.swiper.newslider');

        sliders.forEach(function (el) {
            // Skip if already initialized by a previous init() call
            if (el.swiper) { return; }

            // ── Read data attributes ────────────────────────────────
            var slidesDesktop = parseInt(el.dataset.slidesDesktop, 10) || 3;
            var slidesTablet  = parseInt(el.dataset.slidesTablet,  10) || 2;
            var slidesMobile  = parseInt(el.dataset.slidesMobile,  10) || 1;
            var autoplayDelay = parseInt(el.dataset.autoplay,      10) || 0;
            var speed         = parseInt(el.dataset.speed,         10) || r9Speed(R9Config.swiper.speed);

            // Support data-loop="1", "true", "yes", or "on"
            var loopVal = (el.dataset.loop || '').toString().trim().toLowerCase();
            var loop    = (loopVal === 'true' || loopVal === '1' || loopVal === 'yes' || loopVal === 'on');

            // Autoplay config (false disables it)
            var autoplayConfig = autoplayDelay
                ? {
                    delay:                autoplayDelay,
                    disableOnInteraction: false,
                    pauseOnMouseEnter:    true,
                }
                : false;

            // ── Initialize Swiper ───────────────────────────────────
            new Swiper(el, {
                slidesPerView: slidesDesktop,
                spaceBetween:  20,
                loop:          loop,
                speed:         speed,
                autoplay:      autoplayConfig,

                pagination: {
                    el:        el.querySelector('.swiper-pagination'),
                    clickable: true,
                },

                navigation: {
                    nextEl: el.querySelector('.swiper-button-next'),
                    prevEl: el.querySelector('.swiper-button-prev'),
                },

                breakpoints: {
                    0:   { slidesPerView: slidesMobile  },
                    768: { slidesPerView: slidesTablet  },
                    992: { slidesPerView: slidesDesktop },
                },
            });
        });
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9Scrollify
// Custom section navigation with sticky prev/next buttons.
// Replaced all jQuery with vanilla DOM APIs.
// =====================================================================

var R9Scrollify = (function () {
    'use strict';

    // ── State ───────────────────────────────────────────────────────

    var state = {
        scrollDuration:    R9Config.scroll_duration,
        pageDirection:     null,
        navbar:            null,

        scrollifyWrapper:       null,
        buttonsContainer:       null,
        nextButton:             null,
        prevButton:             null,
        contentContainer:       null,
        backgroundLayer:        null,
        sections:               null,    // NodeList → Array

        currentSection:         null,
        windowHeight:           0,

        navButtonsHeight:       0,
        halfViewportHeight:     0,
        wrapperTop:             0,
        wrapperHeight:          0,
        wrapperBottom:          0,
        buttonInitialTop:       0,
    };

    // ── DOM Caching ─────────────────────────────────────────────────

    function cacheDom() {
        state.pageDirection     = document.documentElement.getAttribute('dir');
        state.navbar            = document.querySelector('nav.navbar');
        state.scrollifyWrapper  = document.querySelector('.scrollify');

        if (!state.scrollifyWrapper) { return; }

        state.buttonsContainer  = state.scrollifyWrapper.querySelector('.scrollify__buttons');
        state.nextButton        = state.buttonsContainer ? state.buttonsContainer.querySelector('.scrollify__buttons--next') : null;
        state.prevButton        = state.buttonsContainer ? state.buttonsContainer.querySelector('.scrollify__buttons--prev') : null;
        state.contentContainer  = state.scrollifyWrapper.querySelector('.scrollify__content');
        state.backgroundLayer   = state.contentContainer ? state.contentContainer.querySelector('.scrollify__background') : null;
        state.sections          = state.contentContainer
            ? Array.prototype.slice.call(state.contentContainer.querySelectorAll('.scrollify__section'))
            : [];
        state.currentSection    = null;
        state.windowHeight      = 0;

        // outerHeight(true) equivalent: offsetHeight + vertical margins
        if (state.buttonsContainer) {
            var btnStyle = getComputedStyle(state.buttonsContainer);
            state.navButtonsHeight = state.buttonsContainer.offsetHeight
                + parseInt(btnStyle.marginTop, 10)
                + parseInt(btnStyle.marginBottom, 10);
        }
        state.halfViewportHeight = window.innerHeight / 2;
    }

    // ── Event Binding ───────────────────────────────────────────────

    function bindEvents() {
        window.addEventListener('resize', onResize);
        window.addEventListener('scroll', onScroll);

        if (state.nextButton) {
            state.nextButton.addEventListener('click', function () {
                scrollToNext(state.currentSection);
            });
        }

        if (state.prevButton) {
            state.prevButton.addEventListener('click', function () {
                scrollToPrev(state.currentSection);
            });
        }
    }

    function onResize() {
        assignWindowHeight();
    }

    function onScroll() {
        var newSection = getCurrentSection();

        if (newSection && state.currentSection !== newSection) {
            state.currentSection = newSection;
            changeBackground(state.currentSection);
        }

        setStickyButtonsPosition(window.scrollY);
    }

    // ── Viewport Height & Button Positioning ────────────────────────

    function assignWindowHeight() {
        state.windowHeight       = window.innerHeight;
        state.halfViewportHeight = state.windowHeight / 2;
        setNavButtonsGeometry();
        setStickyButtonsPosition(window.scrollY);
    }

    function setNavButtonsGeometry() {
        if (!state.buttonsContainer) { return; }
        var btnRect = state.buttonsContainer.getBoundingClientRect();
        state.buttonInitialTop = btnRect.top + window.scrollY;

        var wrapRect = state.scrollifyWrapper.getBoundingClientRect();
        state.wrapperTop    = wrapRect.top + window.scrollY;

        // outerHeight(true) for wrapper
        var wrapStyle = getComputedStyle(state.scrollifyWrapper);
        state.wrapperHeight = state.scrollifyWrapper.offsetHeight
            + parseInt(wrapStyle.marginTop, 10)
            + parseInt(wrapStyle.marginBottom, 10);
        state.wrapperBottom = state.wrapperHeight + state.wrapperTop;
    }

    /**
     * Make the nav buttons sticky when in viewport center,
     * absolute at top/bottom edges of the wrapper.
     */
    function setStickyButtonsPosition(scrollTop) {
        if (!state.buttonsContainer) { return; }

        var centerY    = state.halfViewportHeight;
        var halfBtns   = state.navButtonsHeight / 2;
        var btnTopVal  = centerY - halfBtns;

        var isAboveViewportCenter = state.buttonInitialTop >= scrollTop + (centerY + halfBtns);
        var isBelowWrapperBottom  = state.wrapperHeight + state.wrapperTop - (centerY + halfBtns) >= scrollTop + centerY;

        if (isAboveViewportCenter) {
            state.buttonsContainer.style.position = 'absolute';
            state.buttonsContainer.style.top      = btnTopVal + 'px';
            state.buttonsContainer.style.bottom   = 'initial';
        } else if (!isAboveViewportCenter && isBelowWrapperBottom) {
            state.buttonsContainer.style.position = 'fixed';
            state.buttonsContainer.style.top      = btnTopVal + 'px';
            state.buttonsContainer.style.bottom   = 'initial';
        } else {
            state.buttonsContainer.style.position = 'absolute';
            state.buttonsContainer.style.top      = (state.wrapperHeight - (centerY + halfBtns)) + 'px';
            state.buttonsContainer.style.bottom   = 'initial';
        }
    }

    // ── Scroll Helpers ──────────────────────────────────────────────

    /**
     * Scroll to a target section element.
     * Centers shorter-than-viewport sections in the window.
     */
    function scrollTo(section) {
        if (!section) {
            console.error('R9Scrollify: scrollTo() requires a DOM element');
            return;
        }

        // outerHeight(true)
        var style         = getComputedStyle(section);
        var sectionHeight = section.offsetHeight + parseInt(style.marginTop, 10) + parseInt(style.marginBottom, 10);
        var offsetTop     = section.getBoundingClientRect().top + window.scrollY;

        if (sectionHeight < state.windowHeight) {
            offsetTop -= (state.windowHeight - sectionHeight) / 2;
        }

        window.scrollTo({ top: offsetTop, behavior: 'smooth' });
    }

    /**
     * Scroll to the previous section, or the element before .scrollify.
     */
    function scrollToPrev(section) {
        if (!section) {
            console.error('R9Scrollify: scrollToPrev() requires a DOM element');
            return;
        }

        var prevSection = section.previousElementSibling;
        // Skip the background layer
        while (prevSection && (prevSection === state.backgroundLayer || !prevSection.classList.contains('scrollify__section'))) {
            prevSection = prevSection.previousElementSibling;
        }

        if (prevSection) {
            scrollTo(prevSection);
        } else {
            // Scroll to element before the scrollify wrapper
            var prev = state.scrollifyWrapper.previousElementSibling;
            if (prev) { scrollTo(prev); }
        }
    }

    /**
     * Scroll to the next section, or the element after .scrollify.
     */
    function scrollToNext(section) {
        if (!section) {
            console.error('R9Scrollify: scrollToNext() requires a DOM element');
            return;
        }

        var nextSection = section.nextElementSibling;
        // Skip the background layer
        while (nextSection && (nextSection === state.backgroundLayer || !nextSection.classList.contains('scrollify__section'))) {
            nextSection = nextSection.nextElementSibling;
        }

        if (nextSection) {
            scrollTo(nextSection);
        } else {
            // Scroll to element after the scrollify wrapper
            var next = state.scrollifyWrapper.nextElementSibling;
            if (next) { scrollTo(next); }
        }
    }

    // ── Active Section Detection ────────────────────────────────────

    function getCurrentSection() {
        var fillScreen    = null;
        var fullyVisible  = null;
        var closestCenter = null;
        var minCenterDelta = 1;

        state.sections.forEach(function (section) {
            var scrollData = getSectionScrollData(section);

            if (scrollData.fillsScreen) {
                fillScreen = section;
            } else if (scrollData.isFullyVisible) {
                fullyVisible = section;
            } else if (scrollData.isVisible) {
                var delta = Math.abs(0.5 - scrollData.percentVisible);
                if (delta < minCenterDelta) {
                    minCenterDelta = delta;
                    closestCenter = section;
                }
            }
        });

        if (fillScreen)   { return fillScreen;    }
        if (fullyVisible) { return fullyVisible;  }
        return closestCenter;
    }

    function getSectionScrollData(section) {
        if (!section) {
            console.error('R9Scrollify: getSectionScrollData() requires a DOM element');
            return {};
        }

        var data = {
            isVisible:      false,
            isFullyVisible: false,
            fillsScreen:    false,
            isFullyExited:  true,
            percentVisible: 0,
        };

        var style         = getComputedStyle(section);
        var sectionHeight = section.offsetHeight + parseInt(style.marginTop, 10) + parseInt(style.marginBottom, 10);
        var rect          = section.getBoundingClientRect();
        var rectTop       = rect.top;
        var rectBottom    = rect.bottom;

        if (-sectionHeight <= rectTop && rectBottom <= state.windowHeight + sectionHeight) {
            data.isVisible      = true;
            data.isFullyVisible = (rectTop >= 0 && rectBottom <= state.windowHeight);
            data.percentVisible = rangeToPercent(rectTop, -sectionHeight, state.windowHeight);
            data.isFullyExited  = (data.percentVisible === 0);
            data.fillsScreen    = (rectTop <= 0 && rectBottom >= state.windowHeight);
        }

        return data;
    }

    function rangeToPercent(value, min, max) {
        return (value - min) / (max - min);
    }

    // ── Background Changer ──────────────────────────────────────────

    function changeBackground(section) {
        if (!state.backgroundLayer) { return; }

        var bgValue = section.getAttribute('data-scrollify-bg') ||
                      getComputedStyle(document.body).getPropertyValue('--brown');
        var bgType  = section.getAttribute('data-scrollify-bg-type') || 'color';

        if (bgType === 'image') {
            state.backgroundLayer.style.backgroundImage      = "url('" + bgValue + "')";
            state.backgroundLayer.style.backgroundColor      = '';
            state.backgroundLayer.style.backgroundRepeat     = 'no-repeat';
            state.backgroundLayer.style.backgroundPosition   = 'center';
            state.backgroundLayer.style.backgroundSize       = 'cover';
            state.backgroundLayer.style.backgroundAttachment = 'fixed';
        } else {
            state.backgroundLayer.style.backgroundImage      = '';
            state.backgroundLayer.style.backgroundColor      = bgValue;
            state.backgroundLayer.style.backgroundRepeat     = '';
            state.backgroundLayer.style.backgroundPosition   = '';
            state.backgroundLayer.style.backgroundSize       = '';
            state.backgroundLayer.style.backgroundAttachment = '';
        }

        state.backgroundLayer.classList.add('scrollify__background--' + bgType);
    }

    // ── Entry Point ─────────────────────────────────────────────────

    function init() {
        if (!document.querySelector('.scrollify')) { return; }

        cacheDom();
        setNavButtonsGeometry();
        assignWindowHeight();
        bindEvents();

        // Trigger scroll immediately to set initial state
        onScroll();
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9ParollerInit
// Initializes the vanilla Paroller plugin on all [data-paroller-factor] elements.
// =====================================================================

var R9ParollerInit = (function () {
    'use strict';

    function init() {
        if (typeof R9Paroller === 'undefined') { return; }

        var elements = document.querySelectorAll('[data-paroller-factor]');
        if (!elements.length) { return; }

        R9Paroller.init(elements, { transition: R9Config.paroller.transition });
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9Counter
// Animates .counter elements that have a data-target attribute.
// Counts from 0 to the target number when the element enters the
// viewport (via IntersectionObserver). Each counter only fires once.
//
// Usage in HTML:
//   <span class="counter" data-target="150">0</span>
//   <span class="counter" data-target="98">0</span>%
//
// Duration is controlled by R9Config — respects the speed multiplier.
// =====================================================================

var R9Counter = (function () {
    'use strict';

    var defaultDuration = 1200; // ms (before speed multiplier)

    function animateCounter(el) {
        var target    = parseFloat(el.getAttribute('data-target')) || 0;
        var duration  = r9Speed(defaultDuration);
        var startTime = null;

        // Detect if target is a decimal
        var isDecimal  = target % 1 !== 0;
        var decimals   = isDecimal ? (target.toString().split('.')[1] || '').length : 0;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            var elapsed  = timestamp - startTime;
            var progress = Math.min(elapsed / duration, 1);
            // easeOutExpo for the count-up
            var eased    = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
            var current  = eased * target;

            if (isDecimal) {
                el.textContent = current.toFixed(decimals);
            } else {
                el.textContent = Math.floor(current);
            }

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = isDecimal ? target.toFixed(decimals) : target;
            }
        }

        requestAnimationFrame(step);
    }

    function init() {
        var counters = document.querySelectorAll('.counter[data-target]');
        if (!counters.length) { return; }

        // Reset all counters to 0 until they enter viewport
        counters.forEach(function (el) {
            el.textContent = '0';
        });

        // Use IntersectionObserver to trigger on scroll-in
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target); // fire once
                    }
                });
            }, { threshold: 0.3 });

            counters.forEach(function (el) {
                observer.observe(el);
            });
        } else {
            // Fallback: animate immediately
            counters.forEach(animateCounter);
        }
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9MainSecOpacity
// Fades out .home__main as the user scrolls down.
// opacity = (sectionHeight - scrollTop) / sectionHeight
// =====================================================================

var R9MainSecOpacity = (function () {
    'use strict';

    function init() {
        var homeMain = document.querySelector('.home__main');
        if (!homeMain) { return; }

        var ticking = false;

        window.addEventListener('scroll', function () {
            if (ticking) { return; }
            ticking = true;
            requestAnimationFrame(function () {
                ticking = false;
                var scrollTop     = window.scrollY;
                var sectionHeight = homeMain.offsetHeight;
                homeMain.style.opacity = Math.max(0, (sectionHeight - scrollTop) / sectionHeight);
            });
        });
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9DrawSvg
// Draw SVG Utility (Placeholder) for service-section line SVGs.
// =====================================================================

var R9DrawSvg = (function () {
    'use strict';

    var state = {
        svgContainers: null,
        svgs:          null,
    };

    function cacheDom() {
        state.svgContainers = document.querySelectorAll(
            '.section__service--line-1, .section__service--line-2, .section__service--line-3'
        );
        state.svgs = [];
        state.svgContainers.forEach(function (container) {
            var svg = container.querySelector('svg');
            if (svg) { state.svgs.push(svg); }
        });
    }

    function bindEvents() {
        window.addEventListener('scroll', onScroll);
    }

    function onScroll() {
        _drawSvg(window.scrollY);
    }

    /**
     * Custom SVG draw handler — implement as needed.
     * Called on every scroll event with the current scrollTop value.
     *
     * @param {number} scrollTop - Current window scroll position
     */
    function _drawSvg(scrollTop) {
        // TODO: implement custom scroll-driven SVG path drawing here
    }

    function init() {
        var lineEls = document.querySelectorAll(
            '.section__service--line-1, .section__service--line-2, .section__service--line-3'
        );
        if (!lineEls.length) { return; }

        cacheDom();
        bindEvents();
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9VideoAspectRatio
// Ensures the hero background video covers its container at 16:9.
// =====================================================================

var R9VideoAspectRatio = (function () {
    'use strict';

    var DESKTOP_MIN = 1200; // Must match CSS breakpoint where video is display:none

    var state = {
        video:  null,
        loaded: false,
    };

    /**
     * Lazy-load the video sources from data attributes.
     * Only called on desktop where the video is visible.
     * Saves ~1.9MB on mobile. CSS object-fit:cover handles sizing.
     */
    function loadVideo() {
        if (state.loaded || !state.video) { return; }

        var webm = state.video.getAttribute('data-src-webm');
        var mp4  = state.video.getAttribute('data-src-mp4');

        if (webm) {
            var srcWebm  = document.createElement('source');
            srcWebm.src  = webm;
            srcWebm.type = 'video/webm';
            state.video.appendChild(srcWebm);
        }
        if (mp4) {
            var srcMp4  = document.createElement('source');
            srcMp4.src  = mp4;
            srcMp4.type = 'video/mp4';
            state.video.appendChild(srcMp4);
        }

        state.video.load();
        state.video.play().catch(function () {}); // Autoplay may be blocked
        state.loaded = true;
    }

    function onResize() {
        if (window.innerWidth >= DESKTOP_MIN && !state.loaded) {
            loadVideo();
        }
    }

    function init() {
        state.video = document.querySelector('.home__main .home__main--video');
        if (!state.video) { return; }

        // Only load the video on desktop — CSS handles sizing via object-fit:cover
        if (window.innerWidth >= DESKTOP_MIN) {
            loadVideo();
        }

        window.addEventListener('resize', onResize);
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9InlineFeatures
// Consolidates all inline feature initializations:
//   1.  Connector scroll animation
//   2.  isInViewport helper
//   3.  Scrollify buttons visibility
//   4.  Nav link syncing
//   5.  Pagination styling
//   6.  Social share links
//   7.  Body class management
//   8.  Contact form manipulation
//   9.  Click handlers
//   10. sigFreeContainer cleanup
//   11. Owl Carousel init (guarded for jQuery)
//   12. hasTooltip cleanup
//
// NOTE: easeScroll (item 13 in original) has been REMOVED entirely.
// =====================================================================

var R9InlineFeatures = (function () {
    'use strict';

    // ──────────────────────────────────────────────────────────────────
    // 1. CONNECTOR SCROLL ANIMATION
    //    Adds .animate class to .connector elements when they enter the viewport.
    // ──────────────────────────────────────────────────────────────────

    function initConnectorAnimation() {
        window.addEventListener('load', function () {

            // Listen to scroll for connector visibility
            window.addEventListener('scroll', function () {
                var connectors = document.querySelectorAll('.connector');
                connectors.forEach(function (el) {
                    if (isInViewportRaw(el, 100)) {
                        el.classList.add('animate');
                    }
                });
            });

            // Micro-nudge to trigger initial scroll check
            var currentScroll = window.scrollY;
            window.scrollTo({ top: currentScroll + 1, behavior: 'auto' });
        });
    }

    /**
     * Check if a DOM element is within the visible viewport,
     * optionally offset by `margin` pixels.
     *
     * @param  {HTMLElement} el     - Element to check
     * @param  {number}      margin - Offset in pixels
     * @returns {boolean}
     */
    function isInViewportRaw(el, margin) {
        if (!el) { return false; }
        var windowTop    = window.scrollY;
        var windowHeight = window.innerHeight;
        var windowBottom = windowTop + windowHeight;
        var rect         = el.getBoundingClientRect();
        var elTop        = rect.top + window.scrollY + (margin || 0);
        var elBottom     = elTop + el.offsetHeight;

        return (elTop >= windowTop && elTop < windowBottom) ||
               (elBottom > windowTop && elBottom <= windowBottom) ||
               (el.offsetHeight > windowHeight && elTop <= windowTop && elBottom >= windowBottom);
    }


    // ──────────────────────────────────────────────────────────────────
    // 2. isInViewport HELPER
    //    Standalone function replacing $.fn.isInViewport.
    // ──────────────────────────────────────────────────────────────────

    /**
     * Check if an element is in the viewport (with 8% tolerance).
     * @param  {HTMLElement} el - Element to check
     * @returns {boolean}
     */
    function isInViewport(el) {
        if (!el) { return false; }
        var rect           = el.getBoundingClientRect();
        var elementTop     = rect.top + window.scrollY;
        var elementBottom  = elementTop + el.offsetHeight;
        var viewportTop    = window.scrollY;
        var viewportBottom = viewportTop + window.innerHeight;

        return (elementBottom - elementBottom * 0.08) > viewportTop &&
               elementTop < viewportBottom;
    }


    // ──────────────────────────────────────────────────────────────────
    // 3. SCROLLIFY BUTTONS SHOW / HIDE
    // ──────────────────────────────────────────────────────────────────

    function initScrollifyButtonsVisibility() {
        var scrollifyBtns = document.querySelector('.scrollify__buttons');
        var scrollifyEl   = document.querySelector('.scrollify');

        if (!scrollifyBtns || !scrollifyEl) { return; }

        // Start hidden
        scrollifyBtns.classList.add('hideright');

        function checkVisibility() {
            if (isInViewport(scrollifyEl)) {
                scrollifyBtns.classList.remove('hideright');
                scrollifyBtns.classList.add('inright');
            } else {
                scrollifyBtns.classList.remove('inright');
                scrollifyBtns.classList.add('hideright');
            }
        }

        window.addEventListener('resize', checkVisibility);
        window.addEventListener('scroll', checkVisibility);
    }


    // ──────────────────────────────────────────────────────────────────
    // 4. NAV LINK SYNCING
    //    Copies href, title, and active state from text-based overlay
    //    nav lists into the SVG icon nav panels.
    // ──────────────────────────────────────────────────────────────────

    function initNavLinkSync() {
        // Services nav: text links → SVG icon links
        var servicesParents = document.querySelectorAll('.overlay__single--list-items > li > a.services-parent');
        servicesParents.forEach(function (parentLink) {
            var nextSibling = parentLink.nextElementSibling;
            if (!nextSibling) { return; }

            var childLinks = nextSibling.querySelectorAll('li > a');
            childLinks.forEach(function (link) {
                var classes    = link.getAttribute('class');
                if (!classes) { return; }
                var className  = classes.split(' ').pop();
                var href       = link.getAttribute('href');
                var title      = (link.getAttribute('title') || '').trim();
                var isActive   = link.classList.contains('active');

                var svgContainer = document.querySelector('.our-services-nav .overlay__single--list-svgs');
                if (!svgContainer) { return; }

                var targetEl = svgContainer.querySelector('.' + className);
                if (!targetEl) { return; }

                var targetAnchor = targetEl.querySelector('a');
                if (!targetAnchor) { return; }

                targetAnchor.setAttribute('href', href);
                targetAnchor.setAttribute('title', title);
                if (isActive) { targetAnchor.classList.add('active'); }
            });
        });

        // Work nav: text links → SVG icon links
        var workParents = document.querySelectorAll('.overlay__single--list-items > li > a.work-parent');
        workParents.forEach(function (parentLink) {
            var nextSibling = parentLink.nextElementSibling;
            if (!nextSibling) { return; }

            var childLinks = nextSibling.querySelectorAll('li > a');
            childLinks.forEach(function (link) {
                var classes   = link.getAttribute('class');
                if (!classes) { return; }
                var className = classes.split(' ').pop();
                var href      = link.getAttribute('href');
                var title     = (link.textContent || '').trim();
                var isActive  = link.classList.contains('active');

                var svgContainer = document.querySelector('.our-works-nav .overlay__single--list-svgs');
                if (!svgContainer) { return; }

                var targetEl = svgContainer.querySelector('.' + className);
                if (!targetEl) { return; }

                var targetAnchor = targetEl.querySelector('a');
                if (!targetAnchor) { return; }

                targetAnchor.setAttribute('href', href);
                targetAnchor.setAttribute('title', title);
                if (isActive) { targetAnchor.classList.add('active'); }
            });
        });
    }


    // ──────────────────────────────────────────────────────────────────
    // 5. PAGINATION STYLING
    //    Applies custom classes to Joomla's default pagination output.
    // ──────────────────────────────────────────────────────────────────

    function initPagination() {
        var pagenavs = document.querySelectorAll('.pagination .pagenav');
        if (!pagenavs.length) { return; }

        // First pagenav
        var first = pagenavs[0];
        if (first) {
            first.classList.add('paginationLeft', 'paginationBtn');
            first.textContent = '';
        }

        // Last pagenav
        var last = pagenavs[pagenavs.length - 1];
        if (last) {
            last.classList.add('paginationRight', 'paginationBtn');
            last.textContent = '';
        }
    }


    // ──────────────────────────────────────────────────────────────────
    // 6. SOCIAL SHARE LINKS
    //    Dynamically builds share URLs for the current page.
    // ──────────────────────────────────────────────────────────────────

    function initSocialShare() {
        var pageUrl      = window.location.href;
        var facebookUrl  = 'http://www.facebook.com/sharer.php?u='                         + pageUrl;
        var twitterUrl   = 'https://twitter.com/home?status='                              + pageUrl;
        var linkedInUrl  = 'https://www.linkedin.com/shareArticle?mini=true&url='          + pageUrl;

        var fbLinks = document.querySelectorAll('.fblink');
        fbLinks.forEach(function (el) { el.setAttribute('href', facebookUrl); });

        var twLinks = document.querySelectorAll('.twlink');
        twLinks.forEach(function (el) { el.setAttribute('href', twitterUrl); });

        var lnLinks = document.querySelectorAll('.lnlink');
        lnLinks.forEach(function (el) { el.setAttribute('href', linkedInUrl); });

        var shareBtns = document.querySelectorAll('.sharebtns a');
        shareBtns.forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                var title  = el.textContent + ' Sharing';
                var url    = el.getAttribute('href');
                window.open(url, title, 'width=500, height=400');
            });
        });
    }


    // ──────────────────────────────────────────────────────────────────
    // 7. BODY CLASS MANAGEMENT
    // ──────────────────────────────────────────────────────────────────

    function initBodyClasses() {
        // Web app / design project pages
        var webAppSections = document.querySelectorAll('section.web-app');
        if (webAppSections.length) {
            document.body.classList.add('web-design-project');
        }

        // Branding single project
        var brandingSingle = document.querySelector('#branding-single-project');
        if (brandingSingle) {
            document.body.classList.remove('body-work-branding');
            document.body.classList.add('body-branding-single-project');
        }
    }


    // ──────────────────────────────────────────────────────────────────
    // 8. JOOMLA CONTACT FORM MANIPULATION
    //    Restructures and styles the Joomla contact form fields.
    // ──────────────────────────────────────────────────────────────────

    function initContactForm() {
        var form = document.querySelector('#request-form');
        if (!form) { return; }

        // Add Bootstrap form classes to Joomla control-groups
        var controlGroups = document.querySelectorAll('.control-group');
        controlGroups.forEach(function (cg) {
            var field = cg.querySelector('input, textarea, button, .controls > div');
            if (field && field.id) {
                cg.classList.add(field.id);
            }
        });

        // Remove spacer, optional, and asterisk helper elements
        var removables = document.querySelectorAll('.control-group.field-spacer, .control-group .optional, .control-group .star');
        removables.forEach(function (el) { el.remove(); });

        // Add Bootstrap input classes
        var inputs = document.querySelectorAll('.control-group .controls input, .control-group .controls textarea');
        inputs.forEach(function (el) { el.classList.add('form-control', 'form-control-sm'); });

        // Wrap control-groups as Bootstrap form-groups
        controlGroups = document.querySelectorAll('.control-group'); // Re-query after removals
        controlGroups.forEach(function (cg) { cg.classList.add('form-group'); });

        // Reorder fields for the request form
        var fieldOrder = [
            '.jform_com_fields_phone',
            '.jform_com_fields_company',
            '.jform_com_fields_expected_salary',
            '.jform_com_fields_online_portfolio_or_reference',
            '.jform_com_fields_linkedin_profile',
            '.jform_com_fields_years_of_experience',
            '.jform_com_fields_job',
        ];

        // Insert after .jform_contact_email, then stack in reverse order
        // (matching the original jQuery insertAfter chain)
        var emailGroup = form.querySelector('.jform_contact_email');
        if (emailGroup) {
            var phoneGroup = form.querySelector('.jform_com_fields_phone');
            if (phoneGroup) { emailGroup.after(phoneGroup); }

            // The remaining fields are each inserted after .jform_com_fields_phone
            // in the order given (last inserted ends up immediately after phone)
            var phoneRef = form.querySelector('.jform_com_fields_phone');
            if (phoneRef) {
                var afterPhoneFields = [
                    '.jform_com_fields_company',
                    '.jform_com_fields_expected_salary',
                    '.jform_com_fields_online_portfolio_or_reference',
                    '.jform_com_fields_linkedin_profile',
                    '.jform_com_fields_years_of_experience',
                    '.jform_com_fields_job',
                ];
                // Each is inserted after phone, so last in the array ends up right after phone
                afterPhoneFields.forEach(function (selector) {
                    var el = form.querySelector(selector);
                    if (el) { phoneRef.after(el); }
                });
            }
        }

        // Pre-fill position and email subject fields
        var positionContainer = form.querySelector('#position_container');
        var jobField          = form.querySelector('#jform_com_fields_job');
        if (positionContainer && jobField) {
            jobField.value = positionContainer.value;
        }

        var emailMsgField = form.querySelector('#jform_contact_emailmsg');
        if (emailMsgField) { emailMsgField.value = 'Lead'; }

        var emailMsgGroup = form.querySelector('.jform_contact_emailmsg');
        if (emailMsgGroup) { emailMsgGroup.style.display = 'none'; }

        // Keep email subject in sync with company field
        var companyField = form.querySelector('#jform_com_fields_company');
        if (companyField && emailMsgField) {
            companyField.addEventListener('change', function () {
                emailMsgField.value = companyField.value;
            });
        }

        // Convert labels to placeholders, unwrap controls
        var cgForLabels = document.querySelectorAll('.control-group:not(.jform_contact_cv)');
        cgForLabels.forEach(function (cg) {
            var label      = cg.querySelector('.control-label');
            var labelText  = label ? label.textContent.trim() : '';

            var formControl = cg.querySelector('.controls .form-control');
            if (formControl && labelText) {
                formControl.setAttribute('placeholder', labelText);
            }

            if (label) { label.remove(); }

            var textarea = cg.querySelector('.controls textarea');
            if (textarea) { textarea.setAttribute('rows', '7'); }

            // Unwrap .controls — move children out of .controls wrapper, remove .controls
            var controls = cg.querySelector('.controls');
            if (controls) {
                while (controls.firstChild) {
                    controls.parentNode.insertBefore(controls.firstChild, controls);
                }
                controls.remove();
            }
        });
    }


    // ──────────────────────────────────────────────────────────────────
    // 9. CLICK HANDLERS
    // ──────────────────────────────────────────────────────────────────

    function initClickHandlers() {
        // Mobile listing and digital marketing project cards → navigate on click
        var projectCards = document.querySelectorAll(
            '#mobile-listing-main .project__content, #digital-marketing-listing-main .section__service--content'
        );
        projectCards.forEach(function (el) {
            el.addEventListener('click', function () {
                var anchor = el.querySelector('a');
                if (anchor) { window.location.href = anchor.getAttribute('href'); }
            });
        });

        // Article and latest-article cards → navigate on click
        var articleCards = document.querySelectorAll('.article-item-wrap, .latest-article-wrap');
        articleCards.forEach(function (el) {
            el.addEventListener('click', function () {
                var anchor = el.querySelector('a');
                if (anchor) { window.location.href = anchor.getAttribute('href'); }
            });
        });

        // Alert dismissal on click
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function (el) {
            el.addEventListener('click', function () { el.remove(); });
        });

        // Other-services accordion toggle
        var otherServicesHeaders = document.querySelectorAll('.other-services h5');
        otherServicesHeaders.forEach(function (h5) {
            h5.addEventListener('click', function () {
                var ul = h5.closest('.other-services').querySelector('ul');
                if (ul) { slideToggle(ul); }
                h5.classList.toggle('open');
            });
        });

        // Start other-services list collapsed
        var otherServicesLists = document.querySelectorAll('.other-services > ul');
        otherServicesLists.forEach(function (ul) {
            ul.style.transition = 'max-height ' + r9Speed(R9Config.slideToggle.duration) + 'ms ease';
            ul.style.maxHeight  = '0px';
            ul.style.overflow   = 'hidden';
        });
    }


    // ──────────────────────────────────────────────────────────────────
    // 10. sigFreeContainer CLEANUP
    // ──────────────────────────────────────────────────────────────────

    function initSigFreeCleanup() {
        var containers = document.querySelectorAll('.sigFreeContainer');
        containers.forEach(function (el) {
            el.classList.remove('sigFreeClassic');
        });
    }


    // ──────────────────────────────────────────────────────────────────
    // 11. OWL CAROUSEL INIT
    //     Guarded: only runs if jQuery AND $.fn.owlCarousel are available.
    //     Owl Carousel requires jQuery, so this only works if jQuery
    //     happens to be loaded on the page.
    // ──────────────────────────────────────────────────────────────────

    function initOwlCarousel() {
        if (typeof jQuery !== 'undefined' && typeof jQuery.fn.owlCarousel === 'function') {
            jQuery('.owl-carousel').owlCarousel({
                loop:      true,
                margin:    10,
                nav:       true,
                autoplay:  true,
                autoplayTimeout: 5000,
                responsive: {
                    0:   { items: 1 },
                    600: { items: 2 },
                    992: { items: 3 },
                },
            });
        }
    }


    // ──────────────────────────────────────────────────────────────────
    // 12. hasTooltip CLEANUP
    //     Removes Bootstrap 3 leftover .hasTooltip class from elements.
    // ──────────────────────────────────────────────────────────────────

    function initTooltipCleanup() {
        var tooltips = document.querySelectorAll('.hasTooltip');
        tooltips.forEach(function (el) {
            el.classList.remove('hasTooltip');
        });
    }


    // ──────────────────────────────────────────────────────────────────
    // PUBLIC API
    // ──────────────────────────────────────────────────────────────────

    /**
     * Run all inline feature initializations.
     * Call on DOMContentLoaded.
     *
     * NOTE: initEaseScroll() has been REMOVED — no scroll easing.
     */
    function init() {
        initConnectorAnimation();
        initScrollifyButtonsVisibility();
        initNavLinkSync();
        initPagination();
        initSocialShare();
        initBodyClasses();
        initContactForm();
        initClickHandlers();
        initSigFreeCleanup();
        initOwlCarousel();
        initTooltipCleanup();
    }

    return { init: init };
})();


// =====================================================================
// MODULE: R9Preloader
// Full preloader controller — locks scroll, hides on load, handles
// edge cases (BFCache, interaction fallback, safety timeout).
// All timing controlled by R9Config.preloader.
// =====================================================================

var R9Preloader = (function () {
    'use strict';

    var done = false;

    function unlock() {
        document.documentElement.classList.remove('preloading');
        if (document.body) document.body.classList.remove('preloading');
    }

    function hide() {
        if (done) return;
        done = true;

        var cfg = R9Config.preloader;
        var preloader = document.querySelector(cfg.selector);

        if (!preloader) {
            unlock();
            return;
        }

        // Slide up via CSS class — uses requestAnimationFrame double-tap
        // to ensure the class is applied after at least one paint.
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                preloader.classList.add(cfg.hiddenClass);
            });
        });

        var cleaned = false;

        function cleanup() {
            if (cleaned) return;
            cleaned = true;
            if (preloader && preloader.parentNode) {
                preloader.parentNode.removeChild(preloader);
            }
            unlock();
        }

        // Fallback timeout if transitionend doesn't fire on some devices
        var fallbackTimeout = setTimeout(cleanup, r9Speed(cfg.fallbackMs));

        preloader.addEventListener('transitionend', function (e) {
            if (e.propertyName && e.propertyName !== 'transform') return;
            clearTimeout(fallbackTimeout);
            cleanup();
        }, { once: true });
    }

    function init() {
        // Lock scroll immediately
        document.documentElement.classList.add('preloading');
        if (document.body) document.body.classList.add('preloading');
        document.addEventListener('DOMContentLoaded', function () {
            if (document.body) document.body.classList.add('preloading');
        });

        // If the page is already complete (cached / fast load), hide now
        if (document.readyState === 'complete') {
            hide();
        } else {
            // readystatechange often fires earlier than load
            document.addEventListener('readystatechange', function () {
                if (document.readyState === 'complete') hide();
            });

            window.addEventListener('load', hide, { once: true });

            // Mobile/iOS: sometimes load is delayed until interaction
            function interactionFallback() {
                if (document.readyState === 'complete') hide();
            }
            ['touchstart', 'pointerdown', 'click'].forEach(function (evt) {
                window.addEventListener(evt, interactionFallback, { once: true, passive: true });
            });

            // Safety net: never keep the preloader forever
            setTimeout(hide, r9Speed(R9Config.preloader.safetyMs));
        }

        // BFCache (back/forward) safety
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) hide();
        });
    }

    return { init: init, hide: hide };
})();

// Initialize preloader immediately (before DOMContentLoaded)
R9Preloader.init();


// =====================================================================
// ENTRY POINT
// Orchestrates initialization of every module in the correct order.
// =====================================================================

(function () {
    'use strict';

    // ── Window Load ─────────────────────────────────────────────────
    // Run after all assets (images, fonts, etc.) are fully loaded.
    // This ensures anime.js animations start with correct element dimensions.

    function onWindowLoad() {
        // 1. Register the animateCss helper (no-op, already global)
        R9AnimateCss.init();

        // 2. Run all page animations (hero, inner header, scroll triggers)
        R9Animations.init();
    }

    if (document.readyState === 'complete') {
        onWindowLoad();
    } else {
        window.addEventListener('load', onWindowLoad);
    }


    // ── Document Ready ──────────────────────────────────────────────
    // Run after the DOM is parsed and ready (assets may still be loading).

    // JCH may load this bundle with async, so DOMContentLoaded may have
    // already fired. Run immediately if DOM is ready, otherwise listen.
    function onDomReady() {

        // Navbar scroll behaviour (slide up/down)
        R9NavbarScrolling.init();

        // Side navigation overlay menu
        R9SideNav.init({
            speed:              '',
            animation:          'slide',
            exit_direction:     'right',
            enternce_direction: 'right',
        });

        // Hero video aspect ratio / sizing
        R9VideoAspectRatio.init();

        // Anchor smooth scrolling
        R9SmoothScroll.init();

        // Universal Swiper slider (data-attribute driven)
        // Swiper may not be loaded yet if coming from CDN loader.
        // Try now, and also listen for cdn-ready and window load.
        R9Swiper.init();
        document.addEventListener('r9:cdn-ready', R9Swiper.init);
        window.addEventListener('load', R9Swiper.init);

        // Counter animation (data-target number count-up)
        R9Counter.init();

        // Scrollify section navigation
        R9Scrollify.init();

        // Paroller parallax
        R9ParollerInit.init();

        // Main section scroll opacity fade
        R9MainSecOpacity.init();

        // Draw SVG placeholder (service lines)
        R9DrawSvg.init();

        // Inline features: connectors, nav sync, social share,
        // form manipulation, click handlers, owl carousel, etc.
        R9InlineFeatures.init();

        // AOS — Animate On Scroll library
        // AOS may already be available (loaded via Joomla <script> tags)
        // or it may arrive later via the CDN loader in plugins.js.
        // We handle both cases to ensure [data-aos] elements are revealed.
        initAOS();
        document.addEventListener('r9:cdn-ready', initAOS);

    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', onDomReady);
    } else {
        // DOM already parsed — run now
        onDomReady();
    }

    /**
     * Safely initialize AOS if it is available and hasn't been
     * initialized yet. Called from DOMContentLoaded and again
     * from the r9:cdn-ready event (whichever fires second wins).
     */
    var aosInitialized = false;
    function initAOS() {
        if (aosInitialized || typeof AOS === 'undefined') { return; }
        aosInitialized = true;
        AOS.init({
            startEvent: 'load',
            offset:     R9Config.aos.offset,
            duration:   r9Speed(R9Config.aos.duration),
            easing:     r9AosEasing(),
            once:       R9Config.aos.once,
        });
    }

})();
