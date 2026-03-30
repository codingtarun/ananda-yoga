# Build Component

Create a reusable Blade component following the Ananda Yoga design system.

## Instructions

Component to build: $ARGUMENTS

1. **Component standards:**
   - Place in `resources/views/components/` as kebab-case anonymous component
   - Accept props via `@props` with sensible defaults
   - Use slots for flexible content areas
   - Single responsibility — component doesn't know about yoga domain
   - Fully responsive (mobile-first)
   - Dark mode support (`dark:` prefixes)
   - Keyboard accessible with focus states (`focus:ring`)
   - Smooth transitions (`transition-all duration-300 ease-in-out`)

2. **Design system tokens:**
   - Colors: terracotta (#C67A54), sage (#7D8B6A), gold (#C9A96E), off-white (#FAF6F1)
   - Border radius: `rounded-xl` or `rounded-2xl`
   - Shadows: `shadow-sm` to `shadow-md` (subtle, never harsh)
   - Spacing: Tailwind default scale (4, 6, 8, 12, 16, 20, 24)
   - Touch targets: minimum 44x44px on mobile

3. **Create the component** with:
   - Documented props (type, default, description as comments)
   - Multiple variants if applicable (size, color, style)
   - Hover, focus, active, and disabled states
   - Example usage in a comment block at the top
