# ADR-0005: Frontend Design System & UI Components

## Status
Accepted & Active

## Design System Principles

The visual language of **Gilt Edge Architects** is anchored in an editorial luxury aesthetic inspired by prestigious architectural journals and bespoke design practices (e.g., Foster + Partners, Studio McGee, Peter Zumthor).

The design strictly avoids the appearance of generic Bootstrap templates, employing:
1. **Generous Whitespace & Asymmetry**: Large editorial section paddings, alternating multi-column compositions, and overlapping textural layers.
2. **Subtle Tactility**: Warm ivory and raw cream backgrounds paired with deep charcoal typography, accented by natural terracotta and champagne gold tones.
3. **Typographic Contrast**: Classical, high-contrast serif display headings paired with clean, geometric sans-serif body typography.

---

## Design Tokens (`assets/css/style.css`)

```css
:root {
    /* Color Palette */
    --bg-ivory: #FBF9F5;
    --bg-cream: #F5F2EC;
    --bg-white: #FFFFFF;
    --bg-dark: #141413;
    --bg-card-dark: #1C1C1A;

    --text-charcoal: #1A1918;
    --text-heading: #0F0F0E;
    --text-muted: #6E6C68;
    --text-light: #A3A19C;
    --text-on-dark: #EFECE6;

    --accent-terracotta: #C26D47;
    --accent-terracotta-hover: #A85A36;
    --accent-gold: #D4955B;

    --border-subtle: rgba(26, 25, 24, 0.08);
    --border-medium: rgba(26, 25, 24, 0.15);
    --border-dark-subtle: rgba(255, 255, 255, 0.1);

    /* Typography */
    --font-serif: 'Cormorant Garamond', Georgia, serif;
    --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;

    /* Spacing Hierarchy */
    --section-padding-desktop: 110px 0;
    --section-padding-tablet: 80px 0;
    --section-padding-mobile: 60px 0;

    /* Border Radius */
    --radius-sm: 8px;
    --radius-md: 14px;
    --radius-lg: 20px;
    --radius-xl: 28px;
    --radius-pill: 50px;

    /* Elevation System */
    --shadow-sm: 0 4px 20px rgba(0, 0, 0, 0.03);
    --shadow-md: 0 10px 30px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.1);

    /* Motion & Easing Curves */
    --transition-smooth: all 0.5s cubic-bezier(0.19, 1, 0.22, 1);
    --transition-ultra: all 0.75s cubic-bezier(0.19, 1, 0.22, 1);
    --transition-fast: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    --transition-transform: transform 0.6s cubic-bezier(0.19, 1, 0.22, 1);
    --ease-expo: cubic-bezier(0.19, 1, 0.22, 1);
}
```

---

## Typography Hierarchy

1. **Serif Display Headings (`--font-serif`)**:
   - Family: `'Cormorant Garamond'`, 400/500/600/700 weight.
   - Used for main hero statements (`h1`), section titles (`h2`), editorial pull quotes, and founder statements.
   - Characterized by tight tracking, elegant kerning, and architectural italic variations.
2. **Sans-Serif Body & UI (`--font-sans`)**:
   - Family: `'Plus Jakarta Sans'`, 300/400/500/600/700 weight.
   - Used for navigation bars, captions, metadata badges, tabular technical data, and body paragraphs.
3. **Section Eyebrow Label (`.section-label`)**:
   - Styled in uppercase sans-serif with wide letter-spacing (`letter-spacing: 0.15em`), preceded by a delicate terracotta accent line or pill badge (`display: inline-flex; align-items: center; gap: 8px;`).

---

## Core UI Components

### 1. Navigation Shell (`includes/navbar.php`)
- **Utility Bar**: Positioned above the sticky navigation, displays the real-time studio operating status and dynamic Jaipur IST clock (`JAIPUR, IN — 14:05:22 IST`).
- **Sticky Glass Navigation**: Floats at top of viewport; when scrolled past `50px`, adds `.scrolled` class providing a frosted backdrop blur (`backdrop-filter: blur(12px)`) and subtle border reduction.
- **Services Multi-Tier Dropdown**: Provides keyboard-accessible, smooth-hover dropdown menus linking directly to Architecture and Interior Design chapters.
- **Mobile Offcanvas Drawer**: Full-screen slide-in navigation drawer for mobile devices below 992px breakpoint.

### 2. Autoplay Video Hero Section (`includes/hero.php`)
- High-definition HTML5 video background (`assets/video/banner.mp4`) with smooth gradient overlays.
- Poster fallback image (`assets/images/hero/hero_banner.jpg`) for low-bandwidth connections.
- Headline with architectural line-breaks and terracotta text emphasis.
- Practice milestone badge (`18+ YEARS PRACTICE`).
- Secondary CTA button with terracotta border and hover fill.

### 3. Project Gallery Cards (`includes/gallery_content.php`)
- Staggered column sizing (`col-lg-8`, `col-lg-4`, `col-lg-6`, `col-lg-12`) creating a modern masonry feel.
- High-resolution photography with hover zoom (`transform: scale(1.05); transition: transform 0.8s cubic-bezier(0.19, 1, 0.22, 1)`).
- Floating dark badge detailing square footage and project category.
- Clicking any card opens the detailed project modal via data-attributes.

### 4. Interactive Luxury Footer (`includes/footer.php`)
- Deep dark luxury theme (`background: #0B0C10; color: #EFECE6;`).
- Ambient radial cursor spotlight effect (`#footerAmbientGlow`) that moves seamlessly with mouse coordinates.
- Embedded Google Map card showing exact Jaipur studio location with customized dark card frame.
- Interactive click-to-copy badges for studio telephone and email with checkmark animations.
- Magnetic hover social link icons (`.magnetic-item`) that subtly attract towards the cursor.

---

## Responsive Breakpoints (`assets/css/responsive.css`)

| Breakpoint | Target Screen | Adjustments Applied |
| :--- | :--- | :--- |
| **`>= 1400px`** | Wide Desktops | Container max-width capped at `1320px`, full section padding (`110px 0`). |
| **`<= 1199px`** | Small Desktops / Laptops | Typography downscaled 10%, service card heights adjusted. |
| **`<= 991px`** | Tablets | Desktop navigation hides; mobile offcanvas drawer active; hero padding scaled to `80px 0`. |
| **`<= 767px`** | Mobile Devices | Section padding scaled to `60px 0`; buttons expand to full width (`w-100`); mini-stat metrics stack vertically. |
| **`<= 575px`** | Small Phones | Extra-small typography adjustments; margins reduced to prevent horizontal scrolling. |
