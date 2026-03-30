# Seed Data

Generate rich, realistic seed data for the Ananda Yoga Studio app.

## Instructions

What to seed: $ARGUMENTS

Reference the **Seed Data Requirements** section in `/home/tarun-chauhan/Desktop/Apps/unnatdigital/project-research/ananda-yoga-requirements.md`.

### Data Quality Standards:
- **Instructors:** Real Indian names, authentic certifications (RYT-200, RYT-500, RPYT, RCYT), genuine specializations, compelling bios
- **Students:** Mix of Indian (40%) + European (30%) + American (15%) + Australian/Other (15%), realistic names per nationality
- **Classes:** Authentic yoga class names, proper Sanskrit terminology, real durations (60/90 min), actual time slots
- **Videos:** Real yoga content descriptions, varied durations (15/30/45/60/90 min), authentic thumbnails descriptions
- **Blog posts:** SEO-optimized titles from keyword research, 800-2500 word realistic content, proper categories
- **Testimonials:** Authentic student stories with photos, locations, and specific practice details
- **Retreats:** Real Indian locations (Rishikesh, Dharamshala, Goa), detailed itineraries, realistic pricing in INR
- **Workshops:** Authentic workshop topics, realistic pricing

### Create:
1. Factory with realistic states/sequences
2. Seeder class using factory
3. Register in DatabaseSeeder
4. Run: `php artisan db:seed --class=<SeederName>`
