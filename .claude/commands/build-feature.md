# Build Feature

Build a complete feature for the Ananda Yoga Studio app following senior Laravel + frontend standards.

## Instructions

Given feature name: $ARGUMENTS

1. **Research first** — Read the requirements from `/home/tarun-chauhan/Desktop/Apps/unnatdigital/project-research/ananda-yoga-requirements.md` for this feature's section.

2. **Plan the implementation:**
   - Database: migrations, models, relationships, factories, seeders
   - Backend: controllers, form requests, policies, services, routes
   - Frontend: Blade views, components, Alpine.js interactions
   - Tests: feature tests for all endpoints

3. **Build in this order:**
   - Migration(s) with `down()` method
   - Model(s) with relationships, casts, fillable, scopes
   - Factory and seeder with realistic yoga data
   - Form Request(s) for validation
   - Policy for authorization
   - Service class for complex logic
   - Controller (thin, single responsibility)
   - Routes (resource routes, named, grouped with middleware)
   - Blade views with Tailwind + Alpine.js
   - Blade components for reusable UI elements
   - Feature tests

4. **Follow all CLAUDE.md rules** — PSR-12, strict types, typed everything, mobile-first, dark mode, accessibility.

5. **Run tests** after completion: `php artisan test`

6. **Run Pint** for code style: `./vendor/bin/pint`
