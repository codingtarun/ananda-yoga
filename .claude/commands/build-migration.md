# Build Migration

Create a database migration following Ananda Yoga conventions.

## Instructions

Migration for: $ARGUMENTS

1. **Reference** the Database Models section in `/home/tarun-chauhan/Desktop/Apps/unnatdigital/project-research/ananda-yoga-requirements.md`.

2. **Migration rules:**
   - Always define `down()` method (reversible)
   - Use `uuid` for public-facing primary keys
   - Foreign key constraints on ALL relationships (`constrained()->cascadeOnDelete()` or `nullOnDelete()`)
   - Indexes on columns used in `where`, `orderBy`, `join`
   - Snake_case for table and column names
   - Use appropriate column types (don't use string for everything)
   - Use `decimal` for money (never float)
   - Use `json` for flexible structured data (pricing tiers, itinerary)
   - Add `softDeletes()` where data should be recoverable
   - Add timestamps

3. **Run:** `php artisan migrate` to verify, `php artisan migrate:rollback` to test `down()`
