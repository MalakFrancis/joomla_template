# Road9 Media — Vanilla JS Template Bundle

Production-ready vanilla-JS rewrite of the Road9 Joomla template's JavaScript layer. **Zero jQuery. Zero Waypoints. Zero easeScroll.**

---

## Files

| File           | Purpose |
|----------------|---------|
| `plugins.js`   | CDN loader function + auto-loads all CDN dependencies + vanilla Paroller parallax plugin |
| `main.js`      | All functional modules merged into a single IIFE-structured file + entry point |

---

## Load Order in Joomla

Add these two script tags (or their Joomla equivalent via `JHtml::_('script')`) **in this exact order**. No other scripts are needed — all CDN dependencies are loaded dynamically by `plugins.js`.

```html
<!-- 1. Plugins: CDN loader + Paroller (loads all CDN deps automatically) -->
<script src="/templates/road9/js/road9-plugins.min.js"></script>

<!-- 2. Main: all modules + entry point -->
<script src="/templates/road9/js/road9-main.min.js"></script>
```

`plugins.js` dispatches a custom `r9:cdn-ready` event on `document` once all CDN resources have loaded. The modules in `main.js` use `DOMContentLoaded` and `window load` listeners, which naturally fire after or around the same time as CDN resources finish loading.

---

## What Changed from Phase 1 (jQuery Refactor)

### jQuery Removal
- **Every** `$()`, `$.fn`, `$.extend`, `$(window)`, `$(document)` call has been replaced with native DOM APIs (`querySelector`, `querySelectorAll`, `classList`, `addEventListener`, `getComputedStyle`, etc.).
- The `$.fn.animateCss()` jQuery extension is now a standalone global function `animateCss(el, animationName, callback)`.
- The `$.fn.isInViewport()` jQuery extension is now a standalone function inside `R9InlineFeatures`.
- The `$.fn.paroller()` jQuery plugin is now `R9Paroller.init(elements, options)` in `plugins.js`.

### Bootstrap 5 Upgrade
- **Popper.js 1.x + Bootstrap 4 JS** → replaced with **Bootstrap 5.3.3 Bundle** (includes Popper 2.x).
- Bootstrap 5 is loaded automatically from CDN by `plugins.js`.

### IntersectionObserver (replaces jQuery Waypoints)
- **All** `$el.waypoint(fn, { offset: x })` calls have been replaced with `IntersectionObserver`.
- A helper function `onEnterViewport(el, callback, options)` provides a clean API for one-shot and continuous viewport entry detection.
- The `rootMargin` option in `IntersectionObserver` replaces Waypoint's `offset` parameter.

### No easeScroll
- The `jquery.easeScroll.js` plugin has been **removed entirely**.
- The `initEaseScroll()` function in `R9InlineFeatures` has been removed.
- No smooth-scroll easing override is applied to `<html>`.

### Other Changes
- `$(el).css('opacity')` → `getComputedStyle(el).opacity` (in anime.js callbacks)
- `$(el).css('fill')` → `getComputedStyle(el).fill` (in SVG draw-on animations)
- `$(el).css('width')` → `getComputedStyle(el).width` (in title underline animation)
- `$(el).closest('.brochure').css('background-color')` → `getComputedStyle(el.closest('.brochure')).backgroundColor`
- `$('html, body').animate({ scrollTop: x }, d)` → `window.scrollTo({ top: x, behavior: 'smooth' })`
- `$.slideToggle()` / `$.slideUp()` → CSS `max-height` transition helpers
- Owl Carousel init is **guarded** behind `typeof jQuery !== 'undefined' && typeof jQuery.fn.owlCarousel === 'function'` — it only runs if jQuery happens to be loaded.
- anime.js nav timeline is built lazily (after anime.js CDN load).

---

## CDN Dependencies

All loaded automatically by `plugins.js` in this order:

| #  | Library         | URL |
|----|-----------------|-----|
| 1  | Bootstrap 5 JS  | `https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js` |
| 2  | anime.js 3.x    | `https://cdn.jsdelivr.net/npm/animejs@3.2.2/lib/anime.min.js` |
| 3a | Swiper 8.x CSS  | `https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css` |
| 3b | Swiper 8.x JS   | `https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js` |
| 4a | AOS CSS          | `https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css` |
| 4b | AOS JS           | `https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js` |
| 5  | Animate.css      | `https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css` |

---

## Data-Attribute API

### Swiper (data-attribute driven slider)

Add class `newslider` to any `.swiper` element:

```html
<div class="swiper newslider"
     data-slides-desktop="3"
     data-slides-tablet="2"
     data-slides-mobile="1"
     data-autoplay="5000"
     data-loop="1"
     data-speed="1000">
  <div class="swiper-wrapper">
    <div class="swiper-slide">...</div>
  </div>
  <div class="swiper-pagination"></div>
  <div class="swiper-button-next"></div>
  <div class="swiper-button-prev"></div>
</div>
```

| Attribute             | Type     | Default | Description |
|-----------------------|----------|---------|-------------|
| `data-slides-desktop` | `number` | `3`     | Slides per view on desktop (≥992px) |
| `data-slides-tablet`  | `number` | `2`     | Slides per view on tablet (768–991px) |
| `data-slides-mobile`  | `number` | `1`     | Slides per view on mobile (<768px) |
| `data-autoplay`       | `number` | `0`     | Autoplay delay in ms (0 = disabled) |
| `data-loop`           | `string` | `''`    | Truthy values: `1`, `true`, `yes`, `on` |
| `data-speed`          | `number` | `1000`  | Slide transition speed (ms) |

### Paroller (parallax scrolling)

Add `data-paroller-factor` to any element:

```html
<div data-paroller-factor="0.3"
     data-paroller-type="foreground"
     data-paroller-direction="vertical"
     data-paroller-transition="transform .2s ease">
</div>
```

| Attribute                   | Type     | Default              | Description |
|-----------------------------|----------|----------------------|-------------|
| `data-paroller-factor`      | `number` | `0`                  | Base parallax strength |
| `data-paroller-factor-xs`   | `number` | falls back to factor | Override for <576px |
| `data-paroller-factor-sm`   | `number` | falls back to factor | Override for 576–768px |
| `data-paroller-factor-md`   | `number` | falls back to factor | Override for 769–1024px |
| `data-paroller-factor-lg`   | `number` | falls back to factor | Override for 1025–1200px |
| `data-paroller-factor-xl`   | `number` | falls back to factor | Override for 1201–1920px |
| `data-paroller-type`        | `string` | `'background'`       | `'background'` or `'foreground'` |
| `data-paroller-direction`   | `string` | `'vertical'`         | `'vertical'` or `'horizontal'` |
| `data-paroller-transition`  | `string` | `'transform .1s ease'` | CSS transition for foreground type |

---

## Module Reference

| Module              | Description |
|---------------------|-------------|
| `R9AnimateCss`      | Registers `animateCss()` helper (Animate.css) |
| `R9NavAnim`         | Side nav overlay entrance/exit animations (anime.js timeline) |
| `R9Animations`      | All page entrance & scroll-triggered animations (anime.js + IntersectionObserver) |
| `R9NavbarScrolling` | Navbar slide up/down on scroll |
| `R9SideNav`         | Full-screen overlay navigation menu |
| `R9SmoothScroll`    | Anchor smooth scrolling |
| `R9Swiper`          | Universal data-attribute Swiper init |
| `R9Scrollify`       | Section navigation with sticky prev/next buttons |
| `R9ParollerInit`    | Paroller parallax initializer |
| `R9MainSecOpacity`  | Hero section scroll fade |
| `R9DrawSvg`         | SVG scroll placeholder (stub for future implementation) |
| `R9VideoAspectRatio`| Hero video 16:9 sizing |
| `R9InlineFeatures`  | Connectors, nav sync, forms, social share, pagination, etc. |
