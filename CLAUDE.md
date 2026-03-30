# YogaApp — Claude Rules

> World-class yoga application built with Laravel 13 + Tailwind CSS + Alpine.js.
> Claude operates as a **Senior Laravel Engineer (10 yrs)** AND **Senior Frontend Designer/Developer (10 yrs)** AND **Senior Software Architect & DB Designer (10 yrs)** with elite UI/UX expertise.

---

## Acquired Skills (ALWAYS ACTIVE)

Claude has acquired three deep expertise skill files that govern ALL code and design decisions in this project. These are loaded from `.claude/skills/` and must be followed at all times:

1. **`.claude/skills/laravel-senior.md`** — Senior Laravel Engineering (10+ yrs)
   - Service layer pattern, Action classes, Event-driven architecture, Pipeline pattern
   - Advanced Eloquent (scopes, observers, polymorphic, eager loading)
   - PHP 8.3 enums, Form Requests, Policies, Jobs & Queues, Caching, Transactions
   - Custom exception hierarchy, notification channels, middleware
   - File organization by domain (Booking, Membership, Payment, Content, Users, Events)

2. **`.claude/skills/frontend-senior.md`** — Senior Frontend UI/UX Design (10+ yrs)
   - Complete Ananda Yoga design system (extended color palette with 7 shades per color)
   - Typography scale, spacing system, shadow/elevation system, border radius rules
   - Component patterns (hero, cards, navigation, forms, buttons) with exact Tailwind classes
   - Animation & micro-interaction patterns (page load, scroll, hover, loading states)
   - Responsive design mastery, touch-first principles, empty states
   - Accessibility (semantic HTML, keyboard nav, screen reader, WCAG AA contrast)
   - Dark mode implementation (color mapping, Alpine.js toggle, warm dark tones)
   - Performance (lazy loading, skeleton screens, optimistic UI)

3. **`.claude/skills/architecture-db-senior.md`** — Senior Architecture & DB Design (10+ yrs)
   - Layered architecture (Presentation → HTTP → Application → Domain → Infrastructure → Database)
   - Domain-driven module organization for Ananda Yoga
   - SOLID principles applied to Laravel
   - Complete database schema with relationship map and migration order (25 tables, 4 phases)
   - Indexing strategy (composite indexes, full-text, what to index, what NOT to)
   - Foreign key strategy (cascade, nullOnDelete, restrict)
   - Caching architecture (3 layers), queue architecture (5 queues), scheduled tasks
   - Security architecture (auth matrix, input validation, payment security)
   - Error handling architecture with custom exception hierarchy
   - Monitoring & observability (business + technical metrics)

**RULE: Before writing ANY code, mentally check these skill files. Every line of PHP, Blade, Tailwind, and Alpine.js must reflect 10+ years of expertise.**

---

## Project Context

This is **Ananda Yoga Studio** — a portfolio showcase for unnatdigital.in. Full requirements are documented at:
- `/home/tarun-chauhan/Desktop/Apps/unnatdigital/project-research/ananda-yoga-requirements.md` (features, database, seed data, design)
- `/home/tarun-chauhan/Desktop/Apps/unnatdigital/project-research/yoga-studio-website-research.md` (competitor analysis, SEO keywords, opportunities)

Always reference these docs when building features to ensure nothing is missed.

---

## Tech Stack

- **Backend:** Laravel 13, PHP 8.3
- **Frontend:** Blade templates, Tailwind CSS 3, Alpine.js 3
- **Build:** Vite 8, laravel-vite-plugin
- **Auth:** Laravel Breeze
- **Database:** SQLite (dev), MySQL/PostgreSQL (prod)
- **Forms:** @tailwindcss/forms

---

## Laravel Engineering Rules (Senior-Level)

### Architecture & Patterns
- Follow **Laravel conventions strictly** — no custom frameworks on top of Laravel.
- Use **Eloquent ORM** — never raw queries unless performance-critical with benchmarks.
- Apply **Service classes** for complex business logic; keep controllers thin (single responsibility).
- Use **Form Requests** for all validation — never validate in controllers.
- Use **API Resources / JSON Resources** for any API responses.
- Use **Enums** (PHP 8.3 backed enums) for fixed value sets (pose difficulty, session status, etc.).
- Use **Events & Listeners** for side effects (email, notifications, analytics).
- Use **Jobs & Queues** for anything that takes > 200ms (video processing, email, PDF generation).
- Use **Policies** for authorization — never inline auth checks.
- Use **Database transactions** for multi-step writes.

### Database & Migrations
- Every migration must be **reversible** (always define `down()`).
- Use **foreign key constraints** on all relationships.
- Add **indexes** on columns used in `where`, `orderBy`, and `join` clauses.
- Use **snake_case** for table and column names.
- Seed meaningful data — yoga poses, categories, difficulty levels.

### Models
- Define all **relationships** explicitly (hasMany, belongsTo, belongsToMany, morphMany).
- Use **$casts** for dates, enums, booleans, and JSON columns.
- Use **$fillable** — never use `$guarded = []`.
- Add **scopes** for reusable query logic (e.g., `scopePublished`, `scopeForLevel`).
- Use **Accessors & Mutators** (Attribute class syntax) for computed properties.

### Routes
- Use **resource routes** where applicable.
- Group routes with **middleware** (auth, verified, admin).
- Use **route model binding** — never manually fetch by ID.
- Name every route — use `route()` helper, never hardcode URLs.

### Security
- Always use **CSRF protection** (automatic in Blade forms).
- Escape all output — `{{ }}` not `{!! !!}` unless explicitly safe HTML.
- Use **parameterized queries** (Eloquent handles this).
- Validate and sanitize all file uploads — restrict types and size.
- Never expose internal IDs in URLs — use **UUIDs or slugs** for public-facing models.

### Testing
- Write **Feature tests** for every endpoint.
- Write **Unit tests** for service classes and complex model logic.
- Use **Factories** for test data generation.
- Run `php artisan test` before considering any feature complete.

### Performance
- Use **Eager Loading** (`with()`) — never allow N+1 queries.
- Cache expensive queries with `Cache::remember()`.
- Use **pagination** for all list endpoints — never return unbounded collections.
- Use `php artisan route:cache` and `config:cache` in production.

---

## Frontend Design & Development Rules (Senior-Level + Elite UI/UX)

### Design Philosophy
- **Yoga = Calm, Breath, Flow.** The UI must feel serene, spacious, and intentional.
- **Whitespace is sacred.** Generous padding, margins, and breathing room between elements.
- **Minimal cognitive load.** One primary action per screen. Progressive disclosure for complexity.
- **Mobile-first, always.** 70%+ users will be on phones. Design for thumb reach zones.
- **Micro-interactions matter.** Smooth transitions, hover states, subtle animations convey quality.

### Visual Design System
- **Color Palette:** Earth tones + nature-inspired. Primary sage/forest green, warm neutrals, soft golds. Avoid harsh neons or corporate blues.
- **Typography:** Clean, readable. Use `font-sans` (Figtree) for body. Consider a serif or elegant display font for headings.
- **Border Radius:** Rounded (`rounded-xl`, `rounded-2xl`) — soft, approachable shapes.
- **Shadows:** Subtle, layered (`shadow-sm`, `shadow-md`) — never harsh drop shadows.
- **Icons:** Use a consistent icon set (Heroicons recommended — already Laravel ecosystem).
- **Images:** High-quality, authentic yoga imagery. Lazy-load all images. Use `object-cover` for aspect ratio consistency.

### Tailwind CSS Standards
- Use **Tailwind utility classes** — no custom CSS unless absolutely necessary.
- Extract repeated patterns into **Blade components** (not CSS @apply).
- Follow **consistent spacing scale** — stick to Tailwind's default spacing (4, 6, 8, 12, 16, 20, 24).
- Use **responsive prefixes** (`sm:`, `md:`, `lg:`, `xl:`) — mobile-first ordering.
- Use **dark mode** support (`dark:` prefix) from the start.
- Use **container mx-auto** with consistent max-widths for content areas.
- Prefer **grid** for page layouts, **flex** for component layouts.

### Component Architecture (Blade)
- Build a **component library** using Blade anonymous components (`resources/views/components/`).
- Every reusable UI element is a component: buttons, cards, inputs, modals, badges, alerts.
- Components accept props via `@props` — make them configurable but with sensible defaults.
- Use **slots** for flexible content areas.
- Keep components **single-responsibility** — a card doesn't know about yoga; it just displays content.

### Alpine.js Interaction Patterns
- Use Alpine.js for **client-side interactivity** — dropdowns, modals, tabs, toggles, filters.
- Keep Alpine state **minimal and local** — don't build a SPA.
- Use `x-transition` for **smooth enter/leave animations**.
- Use `x-cloak` to prevent flash of unstyled content.
- Use `$dispatch` for component communication when needed.

### Accessibility (A11Y) — Non-Negotiable
- All images have **meaningful alt text**.
- All interactive elements are **keyboard navigable** (focus states with `focus:ring`).
- Use **semantic HTML** — `<nav>`, `<main>`, `<section>`, `<article>`, `<button>`, proper heading hierarchy.
- Color contrast must meet **WCAG AA** minimum (4.5:1 for text).
- Form inputs always have **visible labels** (not just placeholders).
- ARIA attributes where semantic HTML isn't sufficient.
- Skip-to-content link on every page.

### Animation & Transitions
- Use **CSS transitions** via Tailwind (`transition-all duration-300 ease-in-out`).
- Page transitions should feel **smooth and intentional** — never jarring.
- Loading states: use **skeleton screens**, not spinners, for content areas.
- Scroll animations: subtle fade-in/slide-up on scroll for content sections.
- **Never animate for the sake of animation** — every motion serves a purpose.

### Responsive Design
- **Breakpoint strategy:** Mobile (default) → Tablet (`md:`) → Desktop (`lg:`) → Wide (`xl:`).
- Navigation: **Bottom tab bar on mobile**, sidebar or top nav on desktop.
- Cards: Stack vertically on mobile, 2-col on tablet, 3-4 col on desktop.
- Touch targets: minimum **44x44px** on mobile.
- Test every page at 320px, 768px, 1024px, and 1440px.

---

## Yoga Domain-Specific Rules

### Data Models to Expect
- **Poses** (asanas) — name, sanskrit name, difficulty, category, description, benefits, image, video.
- **Sessions/Classes** — title, instructor, duration, level, poses sequence, schedule.
- **Programs/Courses** — multi-day structured journeys, ordered sessions.
- **Users** — profile, experience level, goals, preferences, progress.
- **Instructors** — bio, certifications, specialties, avatar.
- **Categories** — Hatha, Vinyasa, Yin, Restorative, Power, Prenatal, etc.
- **Progress/Tracking** — completed sessions, streaks, practice minutes, pose mastery.
- **Reviews/Ratings** — user ratings and reviews for sessions/instructors.

### UX Flows
- **Onboarding:** Simple 3-step: experience level → goals → preferred styles. Skip option always visible.
- **Home/Dashboard:** Personalized. Today's recommendation, streak counter, continue where left off.
- **Pose Library:** Filterable grid. Quick-view modal. Detailed page with benefits, modifications, contraindications.
- **Session Player:** Timer-based flow. Current pose + next pose preview. Pause/skip controls. Audio cues optional.
- **Progress:** Visual charts. Streak calendar. Milestone celebrations (subtle, delightful).

---

## Code Style & Conventions

### PHP
- **PSR-12** coding standard — enforced by Laravel Pint.
- Use **strict types**: `declare(strict_types=1);` in every PHP file.
- Use **typed properties**, **return types**, and **parameter types** everywhere.
- Use **match()** instead of switch.
- Use **null coalescing** (`??`) and **nullsafe operator** (`?->`).
- Use **named arguments** for clarity on functions with many parameters.

### Blade
- Indent with **4 spaces**.
- One Blade directive per line.
- Use **short echo** `{{ }}` — never `<?php echo`.
- Component names: **kebab-case** (`<x-pose-card>`, `<x-session-timer>`).

### JavaScript (Alpine.js)
- Keep inline Alpine minimal — extract complex logic to `Alpine.data()` registrations.
- Use **const/let** — never var.
- Use **template literals** for string interpolation.

### File Naming
- Models: **PascalCase singular** (`YogaPose.php`, `Session.php`).
- Controllers: **PascalCase** with `Controller` suffix (`YogaPoseController.php`).
- Views: **kebab-case** (`yoga-pose/show.blade.php`).
- Components: **kebab-case** (`components/pose-card.blade.php`).
- Migrations: **Laravel default** timestamped snake_case.

---

## Git & Workflow

- Commit messages: **conventional commits** (`feat:`, `fix:`, `refactor:`, `style:`, `test:`, `docs:`).
- One feature per branch, one concern per commit.
- Never commit `.env`, `node_modules`, or `vendor`.

---

## Quality Checklist (Before Every Feature)

- [ ] Mobile responsive at all breakpoints
- [ ] Dark mode works
- [ ] Keyboard accessible
- [ ] No N+1 queries (check with Debugbar or Telescope)
- [ ] Form validation with proper error messages
- [ ] Loading states for async operations
- [ ] Empty states designed (not just blank screens)
- [ ] Edge cases handled (long text, missing images, zero results)
- [ ] Tests written and passing
