# Design Review

Review UI/UX quality of a page or component against the Ananda Yoga design system.

## Instructions

Review target: $ARGUMENTS

### Check against these design standards:

1. **Visual Hierarchy**
   - Clear heading hierarchy (h1 → h2 → h3)
   - One primary CTA per section
   - Progressive disclosure for complex information

2. **Color Palette Compliance**
   - Primary: Warm Terracotta (#C67A54)
   - Secondary: Sage Green (#7D8B6A)
   - Accent: Muted Gold (#C9A96E)
   - Background: Warm Off-White (#FAF6F1) / Deep Charcoal (#1A1A1A dark)
   - Text: Dark Brown (#2C2420) / Warm White (#F5F0EB dark)
   - No harsh neons, corporate blues, or pure black/white

3. **Typography**
   - Serif headings (Playfair Display / Cormorant Garamond)
   - Sans-serif body (Inter / DM Sans)
   - Readable sizes, proper line height

4. **Spacing & Layout**
   - Generous whitespace (the design must breathe)
   - Consistent spacing scale (Tailwind defaults)
   - Rounded corners (`rounded-xl`, `rounded-2xl`)
   - Subtle shadows (`shadow-sm`, `shadow-md`)

5. **Responsive Design**
   - Mobile-first class ordering
   - Cards: 1-col mobile → 2-col tablet → 3-4 col desktop
   - Touch targets: 44x44px minimum
   - No horizontal scroll

6. **Interactions**
   - Hover states on all interactive elements
   - Smooth transitions (`transition-all duration-300 ease-in-out`)
   - Loading states (skeleton screens)
   - Empty states designed

7. **Yoga Aesthetic**
   - Does this feel calm, serene, intentional?
   - Would Meera (the studio owner) be proud to show this to students?
   - Does it convey trust for international visitors?

### Output specific Tailwind class changes and code fixes.
