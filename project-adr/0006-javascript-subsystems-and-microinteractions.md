# ADR-0006: JavaScript Subsystems & Micro-interactions

## Status
Accepted & Active

## Architecture of `assets/js/main.js`

All client-side behavior is centralized in `/Applications/XAMPP/xamppfiles/htdocs/giltedge/assets/js/main.js` (567 lines). It is written in pure vanilla ES6+ without relying on jQuery or external carousel libraries.

---

## Complete Subsystems Breakdown

### 1. Sticky Frosted Header (`initStickyHeader`)
- Listens to window scroll events.
- When `window.scrollY > 50`, toggles the `.scrolled` class on `#mainNav`.
- Adds a frosted glass blur backdrop, darkens border lines, and scales down padding for compact reading comfort.

### 2. Multi-tier Services Dropdown (`initServicesDropdown`)
- Provides keyboard accessibility and touch handling for the desktop navigation dropdown.
- Traps keyboard focus, toggles `aria-expanded`, and closes gracefully on `Escape` key press or when clicking anywhere outside the menu bounds.

### 3. Scroll Reveal Entrance Animations (`initScrollReveal`)
- Uses modern `IntersectionObserver` API configured with a `0.12` (12%) visibility threshold.
- Observes all elements marked with `.reveal-on-scroll`.
- As soon as an element enters the viewport, attaches `.revealed` to trigger hardware-accelerated CSS opacity and transform transitions. Unobserves target once revealed to conserve memory.

### 4. Interactive Accordion Expanders (`initServiceAccordion`)
- Powers the editorial services section on the homepage and service sub-pages.
- Supports both click and hover intent to expand the active discipline while cleanly contracting sibling cards.

### 5. Vanilla Testimonial Slider (`initTestimonialSlider`)
- A zero-dependency testimonial carousel engine.
- Supports next/previous button controls, touch swiping, and automated interval rotation.
- Dynamically updates active numeric slide indicators (e.g. `01 / 05`) on every transition.

### 6. Floating Action Button (`initFloatingActionButton`)
- Back-to-top floating button (`#backToTopBtn`).
- Automatically reveals when the user scrolls past 400px of page depth and smoothly glides the window to the top (`window.scrollTo({ top: 0, behavior: 'smooth' })`).

### 7. Instant Multi-faceted Gallery Filters (`initGalleryFilters`)
- Powers the interactive project explorer on `/gallery`.
- Combines three simultaneous client-side filter dimensions:
  1. **Real-time Live Text Search** (matches project title, location, category).
  2. **Pill Buttons** (Filter by category: All, Residential, Commercial, Hospitality).
  3. **Select Dropdowns** (Filter by Architectural Service or Product Type).
- Updates project counts dynamically; if no projects match, displays an elegant empty state without reloading the page.

### 8. Project Detail Modal Population (`initProjectDetailModal`)
- Intercepts clicks on any project card (`.gallery-card`).
- Extracts HTML `data-*` attributes (`data-title`, `data-category`, `data-location`, `data-sqft`, `data-image`, `data-desc`).
- Injects these values directly into the Bootstrap modal (`#projectDetailModal`) DOM elements before firing `bootstrap.Modal.show()`.

### 9. Terms of Service ScrollSpy (`initTOCScrollSpy`)
- Powers the sticky Table of Contents on `/terms-of-service`.
- Calculates current window scroll offset against all `#section-*` containers.
- Adds `.active` class to the corresponding clause link in the sidebar, providing real-time document navigation feedback.

### 10. Real-time Jaipur IST Studio Clock (`initFooterClock`)
- Renders official Jaipur Studio time in both the utility header (`#headerStudioClock`) and dark footer (`#footerStudioClock`).
- Utilizes the `Intl.DateTimeFormat` API with `timeZone: 'Asia/Kolkata'` and 24-hour formatting.
- Updates every 1,000 milliseconds:
  ```javascript
  const formatted = `JAIPUR, IN — ${timeString} IST`;
  ```

### 11. Footer Ambient Spotlight Glow (`initFooterAmbientSpotlight`)
- Creates an interactive atmospheric radial glow (`#footerAmbientGlow`) behind footer elements.
- Tracks mouse coordinates relative to the footer bounding rectangle (`getBoundingClientRect()`) and updates CSS `left` and `top` properties in real time.

### 12. Magnetic Social Icons (`initMagneticSocialIcons`)
- Micro-interaction applied to footer social links (`.magnetic-item`).
- Implements a subtle physics spring pull towards the mouse pointer (`translate(x * 0.3, y * 0.3) scale(1.08)`).
- Snaps smoothly back to neutral position on `mouseleave`.

### 13. Click-to-Copy Quick Feedback (`initCopyTriggers`)
- Attached to studio phone and email badges (`.copy-trigger`).
- Copies raw contact strings (`data-copy`) directly into the user clipboard via `navigator.clipboard.writeText()`.
- Swaps the clipboard icon to a green checkmark icon (`fa-check text-success`) for 2 seconds to provide visual feedback.

---

## Critical Bug Fixes & Architectural Decisions

### 1. Bulletproof Hero Video Playback Enforcer (`initHeroVideo`)
- **Problem**: Modern mobile and desktop browsers (especially Safari, iOS, and Chrome) aggressively suspend or pause background HTML5 videos after page scroll, background tab switching, or low-power mode activation.
- **Solution**: A multi-layered playback watchdog:
  1. Enforces `muted`, `playsinline`, and `defaultMuted` programmatically.
  2. Subscribes to events: `'pause'`, `'ended'`, `'waiting'`, `'stalled'`, `'suspend'`, `'emptied'`, `'canplay'` to re-trigger `.play()`.
  3. Seamless loop guard restarts playback before video termination (`duration - 0.2s`).
  4. Global user-interaction unlocking: on first click, touch, pointer movement, or wheel event, video is unlocked.
  5. Window focus and visibility listeners restart video when tab becomes visible.
  6. **Continuous Heartbeat Monitor**: Runs every 1,500ms to detect frozen frames (`currentTime === lastTime`) and restarts video automatically if stalled.

### 2. Disabling Custom Follower Cursor & Parallax (`initCustomCursor`, `initHeroParallax`)
- **Problem**: The user noticed during early reviews (August 25, 2026) that moving the cursor caused text in the hero section to vibrate, shift, and jitter, creating an unprofessional feel.
- **Root Cause**: The custom JS follower cursor and hero text parallax calculations were updating DOM transforms on every `mousemove` event, causing sub-pixel layout shifts and visual font shaking.
- **Resolution**:
  - `initCustomCursor()` was intentionally disabled; any lingering cursor dot/follower elements are removed from DOM.
  - `initHeroParallax()` was completely disabled.
  - Fonts and hero typography are completely static and rock-solid, delivering a luxury, stable reading experience.
