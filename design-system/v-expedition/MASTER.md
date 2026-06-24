# V-Expedition — Design System (Master)

## Product Type
Travel Agency — Adventure Tours in Petén, Guatemala

## Style
- **Name:** Nature Distilled + Motion-Driven
- **Keywords:** Earthy, warm, adventure, cultural, modern, scroll effects, parallax, microinteractions
- **Best For:** Travel agencies, eco-tourism, cultural experiences, adventure travel
- **Accessibility:** Respects prefers-reduced-motion

## Color Palette

| Role | Hex | Usage |
|------|-----|-------|
| Primary | `#0A2E34` | Deep teal-green (jungle, nature, Guatemala) |
| Primary Light | `#14535C` | Lighter teal for hover states |
| Primary Dark | `#051A1E` | Darkest variant |
| Accent | `#C86A3F` | Terracota (warmth, Latin American heritage) |
| Accent Light | `#E08860` | Hover state for accent |
| CTA / Gold | `#D4A853` | Maya gold for highlights, stars |
| Eco Green | `#4A7C59` | Eco-tourism accents |
| BG Dark | `#0A0E14` | Dark mode background |
| BG Light | `#F7F5F0` | Light mode background |
| Text Dark | `#E8E9EA` | Body text in dark mode |
| Text Light | `#1A1A2E` | Body text in light mode |
| Muted | `#7A8A9E` | Secondary/meta text |

## Typography

- **Heading:** `Outfit` — Geometric, modern, bold
- **Body:** `Work Sans` — Clean, readable, professional
- **Google Fonts:**
```css
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Work+Sans:wght@300;400;500;600;700&display=swap');
```
- **Weights:** Outfit 400-800, Work Sans 300-700
- **Fallback:** `sans-serif`

## Key CSS Custom Properties

```css
--ve-primary: #0A2E34;
--ve-accent: #C86A3F;
--ve-radius: 16px;
--ve-radius-sm: 10px;
--ve-transition: 0.35s cubic-bezier(0.22, 1, 0.36, 1);
--ve-ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
--ve-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
--ve-shadow-lg: 0 16px 56px rgba(0, 0, 0, 0.3);
```

## Effects & Animation

| Effect | Description |
|--------|-------------|
| Scroll Reveal | IntersectionObserver fade + translateY (30px → 0) |
| Parallax | Background scroll parallax, section entrance parallax |
| Card Hover | TranslateY(-6px) + shadow-lg + spring easing |
| Pillar Hover | Icon scale(1.1) + card lift |
| Gallery Hover | Image scale(1.08) + gradient overlay |
| Lightbox | Fade + navigation arrows + keyboard support |
| Testimonial | Slide track with autoplay (5s) + dot navigation |
| Particles | Canvas particle system with inter-particle connections |
| Theme Toggle | Dark/light with localStorage persistence |
| Button Hover | TranslateY(-2px) + shadow + color transition |

## Section Pattern (Landing Page)

1. **Hero** — Fullscreen with canvas particles, parallax bg, CTA buttons
2. **Featured Tours** — 3-card grid with difficulty badges, price, meta
3. **Why V-Expedition** — 3 pillar cards (Expertos, Seguro, Únicas)
4. **Gallery** — Masonry grid with lightbox
5. **Testimonials** — Carousel with autoplay
6. **Blog** — 3-card grid
7. **CTA Final** — Multiple CTA buttons
8. **Footer** — 4-column grid with links, social, branding

## Component Classes

### Buttons
- `.btn-primary.solid` — Filled accent button
- `.btn-primary.ghost` — Border/transparent button

### Cards
- `.card` — Base card with border, radius
- `.tour-card` — Tour card with img, badge, meta, price
- `.blog-card` — Blog card with img, category, title
- `.pillar-card` — Feature pillar with icon

### Filters
- `.tour-filters .filter-btn` — Pill-style filter buttons
- `.category-filters button` — Gallery category filters

## Anti-Patterns (Avoid)

| Issue | Solution |
|-------|----------|
| Emoji as icons | Use Font Awesome or SVG icons |
| Layout-shifting hover | Use opacity/color transforms, not scale |
| Low contrast light mode | Text: `#1A1A2E`, muted: `#6B7280` minimum |
| Invisible glass in light mode | Use `bg-white/80` or higher opacity |
| Horizontal scroll on mobile | `max-w-full overflow-x-hidden` |

## Accessibility

- Semantic HTML (nav, section, footer, aria-labels)
- Keyboard navigation for lightbox (arrows, escape)
- `prefers-reduced-motion` respected
- Focus states visible on form inputs
- All images have `alt` text
- `loading="lazy"` on all images

## Responsive Breakpoints

| Breakpoint | Changes |
|------------|---------|
| 1024px | Footer 2-col, gallery span reset |
| 768px | Mobile nav, pillars 1-col, gallery 2-col, contact/tour single col |
| 480px | Hero font 2rem, gallery 1-col, reduced padding |
