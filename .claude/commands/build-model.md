# Build Model

Create a complete Eloquent model with all supporting files for the Ananda Yoga app.

## Instructions

Model to create: $ARGUMENTS

1. **Reference** the database schema in `/home/tarun-chauhan/Desktop/Apps/unnatdigital/project-research/ananda-yoga-requirements.md` (Database Models section).

2. **Create in order:**
   - **Migration** — reversible (`down()`), foreign keys, indexes on `where`/`orderBy`/`join` columns, snake_case naming
   - **Model** — strict types, typed properties, `$fillable` (never `$guarded = []`), `$casts` for dates/enums/booleans/JSON, all relationships defined, scopes for reusable queries, accessors/mutators with Attribute class syntax
   - **Factory** — realistic yoga domain data (Sanskrit names, real instructor names, authentic descriptions)
   - **Seeder** — meaningful seed data per the requirements doc
   - **PHP Enum** — for any fixed value sets (status, level, style, etc.)
   - **Policy** — authorization rules
   - **Form Request** — validation rules for create/update

3. **Model conventions:**
   - UUIDs or slugs for public-facing models (never expose internal IDs)
   - Use PHP 8.3 backed enums for fixed values
   - Define `$casts` array with proper types
   - Use `match()` instead of `switch`
   - Named arguments for clarity

4. **Run:** `php artisan test` and `./vendor/bin/pint`
