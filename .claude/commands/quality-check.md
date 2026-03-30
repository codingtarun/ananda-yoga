# Quality Check

Run a comprehensive quality check on the Ananda Yoga app codebase.

## Instructions

Scope: $ARGUMENTS (or "all" for full check)

### Run these checks in order:

1. **Code Style** — `./vendor/bin/pint --test` (report violations, fix with `./vendor/bin/pint`)
2. **PHP Syntax** — `find app -name "*.php" -exec php -l {} \;` (check for syntax errors)
3. **Tests** — `php artisan test` (all tests must pass)
4. **N+1 Queries** — Review controllers/views for missing `with()` eager loading
5. **Missing Validation** — Check controllers aren't validating inline (should use Form Requests)
6. **Security Audit:**
   - No `{!! !!}` without sanitization
   - No `$guarded = []` in models
   - CSRF protection on all forms
   - No hardcoded URLs (use `route()` helper)
   - No raw queries without parameterization
   - No exposed internal IDs in public routes (should be UUID/slug)
7. **Accessibility Audit:**
   - All `<img>` have alt text
   - All forms have visible labels
   - Semantic HTML elements used
   - Focus states on interactive elements
   - Color contrast meets WCAG AA
8. **Responsive Check** — Review Tailwind classes for mobile-first responsive design
9. **Dark Mode** — Verify `dark:` variants exist on all styled elements
10. **Performance:**
    - Eager loading present on all relationship queries
    - Pagination on list endpoints
    - No unbounded collections returned

### Report findings with file:line references and severity (critical/warning/info).
