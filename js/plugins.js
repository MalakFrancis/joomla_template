/**
 * plugins.js
 * Road9 Media — Vanilla Paroller Plugin
 *
 * Contains the vanilla-JS rewrite of the jQuery Paroller parallax plugin.
 *
 * CDN dependencies (Bootstrap 5, anime.js, Swiper 8, AOS, Animate.css)
 * are loaded via Joomla's template index.php using $document->addScript()
 * and $document->addStyleSheet() with defer — no dynamic JS loading.
 *
 * NO jQuery. NO easeScroll.
 *
 * ── Load order in Joomla ──────────────────────────────────────────────
 *   CSS (via $document->addStyleSheet):
 *     - swiper@8/swiper-bundle.min.css
 *     - aos@2.3.4/dist/aos.css
 *     - animate.css@4.1.1/animate.min.css
 *
 *   JS (via $document->addScript with defer):
 *     - bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js
 *     - animejs@3.2.2/lib/anime.min.js
 *     - swiper@8/swiper-bundle.min.js
 *     - aos@2.3.4/dist/aos.js
 *
 *   Then:
 *     - road9-plugins.min.js   ← this file (paroller only)
 *     - road9-main.min.js      ← main.js (all modules + entry point)
 * ─────────────────────────────────────────────────────────────────────
 */
;(function () {
    'use strict';

    // Dispatch r9:cdn-ready immediately — CDN deps are loaded via HTML tags,
    // so they are available by the time deferred scripts execute.
    document.dispatchEvent(new CustomEvent('r9:cdn-ready'));

    // =====================================================================
    // 3. VANILLA PAROLLER PLUGIN
    //    Rewrite of jquery.paroller.js — zero jQuery dependencies.
    //
    //    Applies CSS parallax effects to elements as the page scrolls.
    //    Supports both background-position parallax and foreground transform
    //    parallax, in both vertical and horizontal directions.
    //    Responsive: different parallax factors per breakpoint via data attrs.
    //
    //    Data attributes (set directly on the element):
    //      data-paroller-factor        {number}  Parallax strength (e.g. 0.3)
    //      data-paroller-factor-xs     {number}  Factor override for <576px
    //      data-paroller-factor-sm     {number}  Factor override for 576-768px
    //      data-paroller-factor-md     {number}  Factor override for 769-1024px
    //      data-paroller-factor-lg     {number}  Factor override for 1025-1200px
    //      data-paroller-factor-xl     {number}  Factor override for 1201-1920px
    //      data-paroller-type          {string}  'background' (default) or 'foreground'
    //      data-paroller-direction     {string}  'vertical' (default) or 'horizontal'
    //      data-paroller-transition    {string}  CSS transition override
    //
    //    Usage:
    //      R9Paroller.init(document.querySelectorAll('[data-paroller-factor]'));
    //      R9Paroller.init(document.querySelectorAll('[data-paroller-factor]'), { factor: 0.3 });
    // =====================================================================

    // ── CSS helpers ──────────────────────────────────────────────────────

    /**
     * Apply vertical background-position parallax.
     * @param {HTMLElement} el     - Target element
     * @param {number}      offset - Pixel offset
     */
    function setBackgroundVertical(el, offset) {
        el.style.backgroundPosition = 'center ' + (-offset) + 'px';
    }

    /**
     * Apply horizontal background-position parallax.
     * @param {HTMLElement} el     - Target element
     * @param {number}      offset - Pixel offset
     */
    function setBackgroundHorizontal(el, offset) {
        el.style.backgroundPosition = (-offset) + 'px center';
    }

    /**
     * Apply vertical translateY parallax to a foreground element.
     * @param {HTMLElement} el                - Target element
     * @param {number}      offset            - Pixel offset
     * @param {string}      transition        - CSS transition value
     * @param {string}      existingTransform - Any pre-existing CSS transform
     */
    function setForegroundVertical(el, offset, transition, existingTransform) {
        var extra = (existingTransform !== 'none') ? existingTransform : '';
        el.style.webkitTransform = 'translateY(' + offset + 'px)' + extra;
        el.style.MozTransform    = 'translateY(' + offset + 'px)' + extra;
        el.style.transform       = 'translate(0,' + offset + 'px)' + extra;
        el.style.transition      = transition;
        el.style.willChange      = 'transform';
    }

    /**
     * Apply horizontal translateX parallax to a foreground element.
     * @param {HTMLElement} el                - Target element
     * @param {number}      offset            - Pixel offset
     * @param {string}      transition        - CSS transition value
     * @param {string}      existingTransform - Any pre-existing CSS transform
     */
    function setForegroundHorizontal(el, offset, transition, existingTransform) {
        var extra = (existingTransform !== 'none') ? existingTransform : '';
        el.style.webkitTransform = 'translateX(' + offset + 'px)' + extra;
        el.style.MozTransform    = 'translateX(' + offset + 'px)' + extra;
        el.style.transform       = 'translate(' + offset + 'px, 0)' + extra;
        el.style.transition      = transition;
        el.style.willChange      = 'transform';
    }

    /**
     * Resolve the active parallax factor for the current viewport width,
     * falling back through responsive breakpoints to the base factor.
     *
     * @param  {HTMLElement} el            - Target element (reads data attributes)
     * @param  {number}      viewportWidth - Current window width
     * @param  {Object}      opts          - Plugin-level option defaults
     * @returns {number}                   - The resolved factor
     */
    function getResponsiveFactor(el, viewportWidth, opts) {
        var base = parseFloat(el.getAttribute('data-paroller-factor')) || opts.factor;

        if (viewportWidth < 576) {
            return parseFloat(el.getAttribute('data-paroller-factor-xs')) || opts.factorXs || base;
        } else if (viewportWidth <= 768) {
            return parseFloat(el.getAttribute('data-paroller-factor-sm')) || opts.factorSm || base;
        } else if (viewportWidth <= 1024) {
            return parseFloat(el.getAttribute('data-paroller-factor-md')) || opts.factorMd || base;
        } else if (viewportWidth <= 1200) {
            return parseFloat(el.getAttribute('data-paroller-factor-lg')) || opts.factorLg || base;
        } else if (viewportWidth <= 1920) {
            return parseFloat(el.getAttribute('data-paroller-factor-xl')) || opts.factorXl || base;
        }
        return base;
    }

    // ── Paroller initializer ─────────────────────────────────────────────

    /**
     * Initialize the paroller effect on a set of elements.
     *
     * @param {NodeList|Array} elements      - Elements to apply parallax to
     * @param {Object}         [userOptions] - Default options (overridden by data attrs)
     */
    function parollerInit(elements, userOptions) {
        var windowHeight   = window.innerHeight;
        var documentHeight = document.documentElement.scrollHeight;

        // Merge defaults with user-supplied options
        var opts = Object.assign(
            {
                factor:     0,
                factorXs:   0,
                factorSm:   0,
                factorMd:   0,
                factorLg:   0,
                factorXl:   0,
                transition: 'transform .1s ease',
                type:       'background',
                direction:  'vertical',
            },
            userOptions || {}
        );

        // Convert NodeList to Array for safe iteration
        var els = Array.prototype.slice.call(elements);

        els.forEach(function (el) {
            var viewportWidth     = window.innerWidth;
            var rect              = el.getBoundingClientRect();
            var elementTop        = rect.top + window.scrollY;
            var elementHeight     = el.offsetHeight;

            // Read per-element data attributes (fall back to plugin options)
            var type              = el.getAttribute('data-paroller-type')       || opts.type;
            var direction         = el.getAttribute('data-paroller-direction')  || opts.direction;
            var transition        = el.getAttribute('data-paroller-transition') || opts.transition;
            var existingTransform = getComputedStyle(el).transform;

            // RAF throttle flag
            var rafPending = false;
            var onRafDone  = function () { rafPending = false; };

            // Active factor (starts at 0, resolved from scroll position)
            var activeFactor = 0;

            // Calculated parallax offsets
            var bgOffset  = Math.round(elementTop * activeFactor);
            var fgOffset  = Math.round((elementTop - windowHeight / 2 + elementHeight) * activeFactor);

            // Apply initial position
            applyParallax(bgOffset, fgOffset);

            // ── Event handlers ──────────────────────────────────────────

            window.addEventListener('resize', function () {
                var scrollTop    = window.scrollY;
                var docScrollTop = document.documentElement.scrollTop;
                activeFactor = (docScrollTop === 0) ? 0 : getResponsiveFactor(el, viewportWidth, opts);
                bgOffset     = Math.round((elementTop - scrollTop) * activeFactor);
                fgOffset     = Math.round((elementTop - windowHeight / 2 + elementHeight - scrollTop) * activeFactor);
                throttleRaf();
                applyParallax(bgOffset, fgOffset, scrollTop);
            });

            window.addEventListener('scroll', function () {
                var scrollTop    = window.scrollY;
                var docScrollTop = document.documentElement.scrollTop;
                activeFactor = (docScrollTop === 0) ? 0 : getResponsiveFactor(el, viewportWidth, opts);
                bgOffset     = Math.round((elementTop - scrollTop) * activeFactor);
                fgOffset     = Math.round((elementTop - windowHeight / 2 + elementHeight - scrollTop) * activeFactor);
                throttleRaf();
                applyParallax(bgOffset, fgOffset, scrollTop);
            });

            window.addEventListener('load', function () {
                var scrollTop    = window.scrollY;
                var docScrollTop = document.documentElement.scrollTop;
                activeFactor = (docScrollTop === 0) ? 0 : getResponsiveFactor(el, viewportWidth, opts);
                bgOffset     = Math.round((elementTop - scrollTop) * activeFactor);
                fgOffset     = Math.round((elementTop - windowHeight / 2 + elementHeight - scrollTop) * activeFactor);
                throttleRaf();
                applyParallax(bgOffset, fgOffset, scrollTop);
            });

            // Also calculate on DOMContentLoaded
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function () {
                    var scrollTop    = window.scrollY;
                    var docScrollTop = document.documentElement.scrollTop;
                    activeFactor = (docScrollTop === 0) ? 0 : getResponsiveFactor(el, viewportWidth, opts);
                    bgOffset     = Math.round((elementTop - scrollTop) * activeFactor);
                    fgOffset     = Math.round((elementTop - windowHeight / 2 + elementHeight - scrollTop) * activeFactor);
                    throttleRaf();
                    applyParallax(bgOffset, fgOffset, scrollTop);
                });
            } else {
                // DOM already ready — run the calculation immediately
                var scrollTop    = window.scrollY;
                var docScrollTop = document.documentElement.scrollTop;
                activeFactor = (docScrollTop === 0) ? 0 : getResponsiveFactor(el, viewportWidth, opts);
                bgOffset     = Math.round((elementTop - scrollTop) * activeFactor);
                fgOffset     = Math.round((elementTop - windowHeight / 2 + elementHeight - scrollTop) * activeFactor);
                throttleRaf();
                applyParallax(bgOffset, fgOffset, scrollTop);
            }

            // ── Helpers ─────────────────────────────────────────────────

            function throttleRaf() {
                if (!rafPending) {
                    window.requestAnimationFrame(onRafDone);
                    rafPending = true;
                }
            }

            function applyParallax(bg, fg, scrollTop) {
                if (type === 'background') {
                    if (direction === 'vertical') {
                        setBackgroundVertical(el, bg);
                    } else if (direction === 'horizontal') {
                        setBackgroundHorizontal(el, bg);
                    }
                } else if (type === 'foreground') {
                    // Only apply foreground parallax while element is in scroll range
                    var inRange = (scrollTop === undefined) || (scrollTop <= documentHeight);
                    if (inRange) {
                        if (direction === 'vertical') {
                            setForegroundVertical(el, fg, transition, existingTransform);
                        } else if (direction === 'horizontal') {
                            setForegroundHorizontal(el, fg, transition, existingTransform);
                        }
                    }
                }
            }
        });
    }

    // Expose globally
    window.R9Paroller = {
        init: parollerInit,
    };

})();
