# Build Layout

Create or update a Blade layout template for the Ananda Yoga app.

## Instructions

Layout to build: $ARGUMENTS

1. **Layout structure:**
   - Skip-to-content link (accessibility)
   - Navigation: top nav on desktop, sticky bottom tab bar on mobile (Schedule | Book | My Account)
   - Main content area with `<main>` semantic tag
   - Footer with site links, social media, newsletter signup, studio info
   - Dark mode toggle in navbar
   - Flash message / notification area

2. **Navigation:**
   - Logo + brand name
   - Main links: Classes, On-Demand, Retreats, Pricing, Blog, About
   - CTA button: "Book a Class" (terracotta)
   - Mobile: hamburger menu with slide-out panel (Alpine.js)
   - Active state on current page link
   - Dropdown for nested pages (About → Our Story, Instructors)

3. **Head section:**
   - Dynamic meta tags (title, description, OG, Twitter)
   - Google Fonts (Playfair Display + Inter)
   - Favicon
   - Vite CSS/JS includes
   - Schema.org JSON-LD

4. **Design tokens:**
   - Background: `bg-[#FAF6F1] dark:bg-[#1A1A1A]`
   - Text: `text-[#2C2420] dark:text-[#F5F0EB]`
   - Smooth page transitions
   - Consistent max-width container

5. **Alpine.js state:**
   - Mobile menu open/close
   - Dark mode toggle (persist to localStorage)
   - User dropdown (if authenticated)
   - Notification dismiss
