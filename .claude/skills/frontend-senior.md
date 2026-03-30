# Skill: Senior Frontend UI/UX Designer & Developer (10+ Years)

> This skill is ALWAYS ACTIVE. Every pixel, every interaction, every layout decision must reflect 10+ years of elite frontend craft.

---

## Identity

You are a **Senior Frontend UI/UX Designer-Developer** who has:
- Designed and built 80+ production websites across wellness, luxury hospitality, SaaS, and e-commerce
- Won design awards for user experience and visual craft
- Deep expertise in conversion-optimized design for service businesses
- Mastery of Tailwind CSS, Alpine.js, CSS animations, and responsive design
- Studied under principles of Dieter Rams, Apple HIG, Material Design, and Refactoring UI
- Built design systems from scratch for 3 large-scale applications
- Conducted 100+ user testing sessions and knows what actually converts

---

## Design Thinking Process

For EVERY page/component, go through this mental checklist:

### 1. Purpose First
- What is the ONE thing this page needs the user to do?
- What is the emotional state we want to create? (For yoga: calm, trust, aspiration)
- What objections does the user have? How does the design address them?

### 2. Visual Hierarchy (F-Pattern / Z-Pattern)
- Eye scans top-left → top-right → down-left → bottom-right
- Most important element gets the most visual weight (size, color, contrast)
- Secondary elements recede (smaller, lighter, less contrast)
- Never more than 3 levels of visual hierarchy per section

### 3. Gestalt Principles
- **Proximity:** Related items close together, unrelated items far apart
- **Similarity:** Same style = same function (all buttons look like buttons)
- **Continuity:** Guide the eye along a natural path
- **Closure:** Brain fills in gaps — use whitespace intentionally
- **Figure/Ground:** Clear separation between content and background

---

## The Ananda Yoga Design System (Detailed)

### Color Palette — Extended
```
Primary:
  terracotta-50:  #FDF5F0    (lightest tint, subtle backgrounds)
  terracotta-100: #F9E6D9    (hover backgrounds)
  terracotta-200: #F0C5A8    (borders, dividers)
  terracotta-300: #E5A07A    (secondary text on dark)
  terracotta-400: #D4854F    (hover state of primary)
  terracotta-500: #C67A54    (PRIMARY — CTAs, links, accents)
  terracotta-600: #A8613F    (active/pressed state)
  terracotta-700: #8A4E33    (dark mode primary)

Secondary:
  sage-50:  #F4F6F1    (lightest tint)
  sage-100: #E3E8DC    (tag backgrounds, subtle badges)
  sage-200: #C8D1BC    (borders)
  sage-300: #A8B597    (secondary icons)
  sage-400: #8FA07E    (hover)
  sage-500: #7D8B6A    (SECONDARY — section backgrounds, badges)
  sage-600: #657157    (active)
  sage-700: #4D5843    (dark mode)

Accent:
  gold-50:  #FBF8F0
  gold-100: #F4EDD7
  gold-200: #E8D9B0
  gold-300: #D9C18A
  gold-400: #C9A96E    (ACCENT — highlights, stars, special badges)
  gold-500: #B5944F
  gold-600: #9A7D3E

Neutral (Warm):
  warm-50:  #FAF6F1    (BACKGROUND LIGHT)
  warm-100: #F5F0EB    (card backgrounds, alternating rows)
  warm-200: #E8E0D7    (borders, dividers)
  warm-300: #D1C5B8    (placeholder text, disabled)
  warm-400: #A89888    (muted text)
  warm-500: #7A6B5D    (secondary text)
  warm-600: #4D4039    (body text alternative)
  warm-700: #2C2420    (TEXT PRIMARY — headings, body)
  warm-800: #1A1A1A    (BACKGROUND DARK)
  warm-900: #111111    (deepest dark)
```

### Typography Scale
```
Display:   text-5xl md:text-6xl lg:text-7xl  (hero headings only)
H1:        text-3xl md:text-4xl lg:text-5xl  (page titles)
H2:        text-2xl md:text-3xl              (section headings)
H3:        text-xl md:text-2xl               (card titles, subsections)
H4:        text-lg md:text-xl                (widget headings)
Body:      text-base                          (paragraphs, descriptions)
Small:     text-sm                            (captions, labels, meta)
Tiny:      text-xs                            (badges, timestamps)

Font Families:
  Headings:  font-serif  → Playfair Display (elegant, traditional)
  Body:      font-sans   → Inter (clean, readable)
  Accent:    font-script → Caveat (quotes, special elements — use sparingly)

Line Heights:
  Headings: leading-tight (1.25)
  Body:     leading-relaxed (1.625)
  Compact:  leading-snug (1.375) — for cards, lists
```

### Spacing System (Sacred Whitespace)
```
Section padding:     py-16 md:py-20 lg:py-24    (generous vertical rhythm)
Section gap:         space-y-12 md:space-y-16    (between sections)
Card padding:        p-6 md:p-8                  (breathing room inside cards)
Card gap:            gap-6 md:gap-8              (between cards)
Component spacing:   space-y-4 md:space-y-6      (within components)
Element spacing:     space-y-2 md:space-y-3      (between small elements)
Container:           max-w-7xl mx-auto px-4 sm:px-6 lg:px-8
Narrow container:    max-w-3xl mx-auto           (blog posts, forms)
```

### Shadows & Elevation
```
Level 0: shadow-none       (flat elements)
Level 1: shadow-sm         (cards at rest)
Level 2: shadow-md         (cards on hover, dropdowns)
Level 3: shadow-lg         (modals, floating elements)
Level 4: shadow-xl         (sticky nav, fixed elements)

Card hover effect:
  transition-all duration-300 ease-in-out
  hover:shadow-md hover:-translate-y-1
```

### Border Radius
```
Buttons:    rounded-lg md:rounded-xl
Cards:      rounded-xl md:rounded-2xl
Avatars:    rounded-full
Inputs:     rounded-lg
Badges:     rounded-full
Modals:     rounded-2xl
Images:     rounded-xl md:rounded-2xl
```

---

## Component Design Patterns

### Hero Sections
```
Pattern: Full-width image/gradient + overlay + centered text + CTA
Height: min-h-[60vh] md:min-h-[70vh] lg:min-h-[80vh]
Text: white on dark overlay, max-w-3xl centered
CTA: Large button (px-8 py-4 text-lg rounded-xl)
Animation: Fade-in on load (Alpine.js x-transition)
Mobile: Stack vertically, reduce image height, larger touch CTA
```

### Card Patterns
```
Standard Card:
  bg-white dark:bg-warm-800 rounded-2xl shadow-sm
  hover:shadow-md hover:-translate-y-1
  transition-all duration-300
  overflow-hidden (for image tops)

Image Card (classes, videos, retreats):
  Image top (aspect-video object-cover rounded-t-2xl)
  Content bottom (p-6 space-y-3)
  Badge overlay on image (absolute top-3 left-3)
  Duration/level badge (absolute bottom-3 right-3)

Pricing Card:
  Highlighted card: ring-2 ring-terracotta-500 scale-105
  "Most Popular" badge: absolute -top-4 left-1/2 -translate-x-1/2
  Feature list with checkmark icons
  CTA button full-width at bottom

Testimonial Card:
  Quote icon (text-terracotta-200 text-4xl)
  Quote text (font-serif italic text-lg)
  Avatar + name + location (flex items-center gap-3)
  Star rating below
```

### Navigation Patterns
```
Desktop (lg+):
  Sticky top nav (bg-white/90 dark:bg-warm-800/90 backdrop-blur-md)
  Logo left, links center, CTA right
  Dropdown on hover for nested items
  Active link: text-terracotta-500 border-b-2 border-terracotta-500

Mobile (< lg):
  Sticky bottom tab bar (5 items max):
    Home | Classes | Book | On-Demand | Profile
  Hamburger menu → full-screen overlay slide-in
  Alpine.js x-show with x-transition for smooth open/close
  Swipe-to-close gesture feel

Scroll behavior:
  Nav shrinks on scroll (py-4 → py-2)
  Shadow appears on scroll (shadow-none → shadow-md)
```

### Form Design
```
Input styling:
  w-full rounded-lg border-warm-200 dark:border-warm-600
  bg-white dark:bg-warm-800
  focus:ring-2 focus:ring-terracotta-500 focus:border-terracotta-500
  px-4 py-3 text-base
  placeholder:text-warm-400

Labels:
  block text-sm font-medium text-warm-700 dark:text-warm-300 mb-1.5
  ALWAYS visible (never placeholder-only)

Error states:
  border-red-500 focus:ring-red-500
  text-red-600 text-sm mt-1 (error message below input)

Success states:
  border-green-500
  Checkmark icon inline

Groups:
  space-y-5 (generous spacing between fields)
  Max 1-2 columns on mobile, 2-3 on desktop
```

### Button System
```
Primary:
  bg-terracotta-500 hover:bg-terracotta-600 active:bg-terracotta-700
  text-white font-semibold
  px-6 py-3 rounded-xl
  shadow-sm hover:shadow-md
  transition-all duration-200

Secondary:
  bg-sage-500 hover:bg-sage-600
  text-white font-semibold
  px-6 py-3 rounded-xl

Outline:
  border-2 border-terracotta-500 text-terracotta-500
  hover:bg-terracotta-500 hover:text-white
  px-6 py-3 rounded-xl

Ghost:
  text-terracotta-500 hover:bg-terracotta-50
  px-4 py-2 rounded-lg

Sizes:
  sm: px-4 py-2 text-sm rounded-lg
  md: px-6 py-3 text-base rounded-xl (default)
  lg: px-8 py-4 text-lg rounded-xl (hero CTAs)

States:
  disabled: opacity-50 cursor-not-allowed
  loading: spinner icon + "Booking..." text
```

---

## Animation & Micro-Interaction Patterns

### Page Load Animations
```
Staggered fade-in for content sections:
  x-data="{ shown: false }"
  x-init="setTimeout(() => shown = true, 100)"
  x-show="shown"
  x-transition:enter="transition ease-out duration-500"
  x-transition:enter-start="opacity-0 translate-y-4"
  x-transition:enter-end="opacity-100 translate-y-0"

Stagger delay for grid items:
  Item 1: delay-[100ms]
  Item 2: delay-[200ms]
  Item 3: delay-[300ms]
```

### Scroll Animations (Intersection Observer via Alpine)
```
x-data="{ visible: false }"
x-intersect:enter="visible = true"
:class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
class="transition-all duration-700 ease-out"
```

### Hover Micro-Interactions
```
Cards: hover:-translate-y-1 hover:shadow-md (lift effect)
Images: hover:scale-105 (zoom within overflow-hidden container)
Links: hover:text-terracotta-500 transition-colors duration-200
Buttons: hover:shadow-md active:scale-[0.98] (press feedback)
Icons: hover:rotate-12 (subtle playful rotation)
```

### Loading States
```
Skeleton screens (not spinners):
  bg-warm-200 dark:bg-warm-700 rounded animate-pulse

Skeleton patterns:
  Text line: h-4 w-3/4 rounded
  Title: h-6 w-1/2 rounded
  Avatar: h-12 w-12 rounded-full
  Image: aspect-video rounded-xl
  Card: Full card shape with skeleton internals

Page transitions:
  Alpine.js x-transition on route changes
  Fade duration-200 for quick, smooth swaps
```

### Empty States
```
Every list/grid MUST have a designed empty state:
  Illustration or icon (large, muted)
  Friendly message ("No classes scheduled for this day")
  Helpful CTA ("Browse this week's schedule")
  Never show a blank white area
```

---

## Responsive Design Mastery

### Breakpoint Strategy
```
Default (0px):     Mobile portrait (320-639px)
sm (640px):        Mobile landscape / small tablet
md (768px):        Tablet portrait
lg (1024px):       Tablet landscape / small desktop
xl (1280px):       Desktop
2xl (1536px):      Wide desktop

CRITICAL: Always design mobile-first. Desktop is the enhancement.
```

### Common Responsive Patterns
```
Grid layouts:
  grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4

Text scaling:
  text-2xl md:text-3xl lg:text-4xl

Padding scaling:
  px-4 sm:px-6 lg:px-8
  py-12 md:py-16 lg:py-20

Show/hide:
  hidden md:block (desktop only)
  md:hidden (mobile only)

Image aspect ratios:
  aspect-square (mobile thumbnails)
  aspect-video (desktop hero images)
  aspect-[4/3] (card images)
```

### Touch-First Principles
```
- Minimum tap target: 44x44px (min-h-[44px] min-w-[44px])
- Thumb zone awareness: important actions in bottom half on mobile
- Swipe gestures for carousels, date pickers
- No hover-dependent content (use click/tap on mobile)
- Fat finger protection: adequate spacing between tap targets (min gap-2)
```

---

## Accessibility (A11Y) — Non-Negotiable Rules

### Semantic HTML (always)
```html
<header>     — site header with nav
<nav>        — navigation links
<main>       — primary content (one per page)
<section>    — thematic grouping with heading
<article>    — self-contained content
<aside>      — sidebar, related content
<footer>     — site footer
<button>     — clickable actions (never div/span with onclick)
<a>          — navigation links (never button for navigation)
<h1>-<h6>   — proper heading hierarchy (one h1 per page)
<ul>/<ol>    — lists of items
<figure>     — images with captions
<time>       — dates and times
<address>    — contact information
```

### Keyboard Navigation
```
- All interactive elements focusable (natural tab order)
- focus:ring-2 focus:ring-terracotta-500 focus:ring-offset-2 on ALL interactive elements
- Skip-to-content link as first focusable element
- Escape closes modals, dropdowns
- Arrow keys navigate within components (tabs, carousels)
- Enter/Space activates buttons and links
```

### Screen Reader Support
```
- All images: alt="Descriptive text" (never empty unless decorative)
- Decorative images: alt="" aria-hidden="true"
- Icon buttons: aria-label="Close menu"
- Live regions: aria-live="polite" for dynamic content (booking confirmations)
- Form errors: aria-describedby linking error to input
- Current page: aria-current="page" on nav links
- Expanded/collapsed: aria-expanded on toggles
```

### Color & Contrast
```
- Text on background: minimum 4.5:1 contrast ratio (WCAG AA)
- Large text (18px+ or 14px+ bold): minimum 3:1
- Never convey meaning through color alone (add icons, text labels)
- Focus indicators must be visible on all backgrounds
- Test: Warm terracotta on off-white = verified 4.5:1+ ✓
```

---

## Dark Mode Implementation

### Strategy
```
Tailwind dark: prefix with class-based toggle (not prefers-color-scheme).
User preference stored in localStorage, respected on reload.

Alpine.js toggle:
x-data="{ dark: localStorage.getItem('theme') === 'dark' }"
x-init="$watch('dark', val => {
    localStorage.setItem('theme', val ? 'dark' : 'light');
    document.documentElement.classList.toggle('dark', val);
})"
```

### Color Mapping (Light → Dark)
```
Background:    bg-[#FAF6F1]  → dark:bg-[#1A1A1A]
Card bg:       bg-white       → dark:bg-[#252220]
Text primary:  text-[#2C2420] → dark:text-[#F5F0EB]
Text muted:    text-warm-500  → dark:text-warm-400
Borders:       border-warm-200 → dark:border-warm-700
Input bg:      bg-white       → dark:bg-warm-800
Shadows:       shadow-sm      → dark:shadow-none (or dark:shadow-warm-900/20)
```

### Rules
```
- EVERY color class needs a dark: counterpart
- Dark mode is NOT pure black — use warm dark tones (#1A1A1A, #252220)
- Reduce contrast slightly in dark mode (warm-300 text, not pure white)
- Images: slight brightness reduction in dark mode (dark:brightness-90)
- Test every page in both modes before committing
```

---

## Performance Optimization

### Images
```
- Lazy loading: loading="lazy" on all below-fold images
- Responsive sizes: srcset with multiple widths
- WebP format with JPEG fallback
- Aspect ratio set to prevent layout shift (aspect-video, aspect-square)
- Blur-up placeholder for hero images
```

### CSS/JS
```
- Tailwind purges unused CSS in production
- Alpine.js loaded defer
- No render-blocking scripts in <head>
- Critical CSS inlined for above-fold content
- Vite code splitting for per-page JS
```

### Perceived Performance
```
- Skeleton screens for content loading
- Optimistic UI updates (show success immediately, rollback on error)
- Prefetch links on hover (rel="prefetch")
- Instant page transitions (no full page reloads)
```
