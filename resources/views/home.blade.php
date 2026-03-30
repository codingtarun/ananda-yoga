@extends('layouts.app')

@section('title', 'Ananda Yoga Studio — Find Your Balance')
@section('meta_description', 'Experience transformative yoga in Rishikesh and online. Classes, retreats, teacher training, and meditation — where ancient wisdom meets modern practice.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative min-h-[92vh] flex items-center overflow-hidden bg-warm-900 grain">

    {{-- Background Image --}}
    <div class="absolute inset-0">
        {{-- LCP element: fetchpriority=high tells browser to load this before other images --}}
        <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=1920&q=80"
             alt="Yoga at sunrise in Rishikesh"
             fetchpriority="high"
             decoding="async"
             class="w-full h-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-r from-warm-900/90 via-warm-900/60 to-warm-900/20"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-warm-900/60 via-transparent to-transparent"></div>
    </div>

    {{-- Decorative blobs --}}
    <div class="absolute top-1/3 right-1/4 w-[500px] h-[500px] rounded-full bg-terracotta-500/8 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/3 w-[300px] h-[300px] rounded-full bg-gold-400/8 blur-3xl pointer-events-none"></div>

    <div class="container-yoga relative z-10 py-24 sm:py-32">
        <div class="max-w-3xl">
            {{-- Badge --}}
            <div class="inline-flex items-center gap-2.5 bg-white/10 backdrop-blur-md border border-white/20
                        rounded-full px-4 py-2 mb-8 sm:mb-10">
                <span class="w-1.5 h-1.5 rounded-full bg-terracotta-400 animate-pulse"></span>
                <span class="text-white/80 text-sm font-medium">Classes from ₹600 · Online & In-Studio</span>
            </div>

            {{-- Headline --}}
            <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl text-white leading-[1.05] mb-6 sm:mb-8" style="letter-spacing: -0.03em;">
                Find Your<br>
                <em class="not-italic text-terracotta-400">Balance</em>
            </h1>

            <p class="text-lg sm:text-xl text-warm-200 leading-relaxed mb-10 max-w-lg">
                Ancient wisdom. Modern practice. Transformative experiences — in the heart of Rishikesh and everywhere online.
            </p>

            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                <a href="{{ route('schedule') }}" class="btn-primary btn-lg">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    View Schedule
                </a>
                <a href="{{ route('new-students') }}"
                   class="btn btn-lg border-2 border-white/30 text-white hover:bg-white/10 hover:border-white/50 active:scale-[0.98] transition-all duration-200">
                    New to Yoga? Start Here
                </a>
            </div>

            {{-- Stats --}}
            <div class="flex flex-wrap items-center gap-x-8 gap-y-5 mt-14 pt-10 border-t border-white/10">
                @foreach([
                    ['value' => $stats['years'] . '+', 'label' => 'Years of Practice'],
                    ['value' => $stats['instructors'],  'label' => 'Expert Instructors'],
                    ['value' => $stats['students'] . '+', 'label' => 'Students Worldwide'],
                    ['value' => $stats['classes'] . '+', 'label' => 'Classes / Month'],
                ] as $stat)
                <div>
                    <p class="font-serif text-3xl sm:text-4xl font-bold text-terracotta-400 leading-none tabular-nums">{{ $stat['value'] }}</p>
                    <p class="text-warm-400 text-xs sm:text-sm mt-1 font-medium">{{ $stat['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Scroll indicator — animate-scroll-cue conveys direction (not decoration),
         respects prefers-reduced-motion via the global media query in app.css --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-white/30 hidden sm:flex" aria-hidden="true">
        <span class="text-[10px] uppercase tracking-[0.2em] font-medium">Scroll</span>
        <svg class="w-4 h-4 animate-scroll-cue" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
    </div>
</section>

{{-- ── Today's Classes ──────────────────────────────────────────────────── --}}
@if($todayInstances->isNotEmpty())
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 sm:mb-10">
            <x-section-header eyebrow="Live Today" title="Today's Classes" :center="false" class="mb-0" />
            <a href="{{ route('schedule') }}"
               class="self-start sm:self-auto text-terracotta-500 font-semibold text-sm hover:text-terracotta-600 transition-colors flex items-center gap-1 shrink-0">
                Full schedule
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($todayInstances as $instance)
                <div class="reveal reveal-delay-{{ min($loop->index + 1, 4) }}">
                    <x-class-card :instance="$instance" />
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Why Ananda ────────────────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="reveal">
            <x-section-header
                eyebrow="Why Choose Us"
                title="Yoga the Way It Was Meant to Be"
                subtitle="We honour the full depth of this ancient science — not just the physical postures, but the philosophy, the breath, and the transformation." />
        </div>

        {{-- NOTE: Full static class names are used here (not interpolated) so Tailwind
             includes them in the production build. Dynamic `bg-{color}-50` patterns
             are purged by JIT — always use complete class strings in Blade templates. --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
            @foreach([
                [
                    'icon'      => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                    'title'     => 'Expert Instructors',
                    'desc'      => 'Trained under world-renowned masters, our faculty brings decades of authentic practice and teaching experience.',
                    'iconBg'    => 'bg-terracotta-50 dark:bg-terracotta-900/20',
                    'iconColor' => 'text-terracotta-500',
                ],
                [
                    'icon'      => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064',
                    'title'     => 'Sacred Rishikesh',
                    'desc'      => 'Practice in the yoga capital of the world — where the Ganges flows and the Himalayas rise above the forest.',
                    'iconBg'    => 'bg-sage-50 dark:bg-sage-900/20',
                    'iconColor' => 'text-sage-500',
                ],
                [
                    'icon'      => 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    'title'     => 'On-Demand Library',
                    'desc'      => 'Access 200+ classes anytime, anywhere. From 15-minute morning flows to 90-minute deep dives.',
                    'iconBg'    => 'bg-gold-50 dark:bg-gold-900/20',
                    'iconColor' => 'text-gold-500',
                ],
                [
                    'icon'      => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                    'title'     => 'Vibrant Community',
                    'desc'      => 'Join a global family of 1,400+ students supporting each other on the path to well-being.',
                    'iconBg'    => 'bg-terracotta-50 dark:bg-terracotta-900/20',
                    'iconColor' => 'text-terracotta-500',
                ],
            ] as $i => $feature)
            <div class="reveal reveal-delay-{{ $i + 1 }} card p-6 sm:p-7 group hover:border-terracotta-200 dark:hover:border-terracotta-800 transition-colors duration-300">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl {{ $feature['iconBg'] }}
                            flex items-center justify-center mb-5 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 {{ $feature['iconColor'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg text-warm-800 dark:text-warm-100 font-semibold mb-2">{{ $feature['title'] }}</h3>
                <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Experiences ──────────────────────────────────────────────────────── --}}
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga">
        <div class="reveal">
            <x-section-header
                eyebrow="What We Offer"
                title="Experiences for Every Journey"
                subtitle="Whether you're stepping onto the mat for the first time or deepening a lifelong practice, we have a path for you." />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            {{-- Retreats --}}
            <a href="{{ route('retreats.index') }}"
               class="reveal reveal-delay-1 relative rounded-3xl overflow-hidden group flex flex-col justify-end min-h-[280px] sm:min-h-[320px]">
                <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800&q=80"
                     alt="Yoga Retreats"
                     loading="lazy"
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-warm-900/90 via-warm-900/30 to-transparent"></div>
                <div class="relative p-6 sm:p-7">
                    <span class="badge-terracotta mb-3 inline-block">Retreats</span>
                    <h3 class="font-serif text-xl sm:text-2xl text-white font-semibold mb-2">Immersive Retreats</h3>
                    <p class="text-warm-300 text-sm leading-relaxed">Rishikesh, Dharamshala, Goa — life-changing escapes in sacred places.</p>
                </div>
            </a>

            {{-- Teacher Training (tall) --}}
            <a href="{{ route('teacher-training.index') }}"
               class="reveal reveal-delay-2 relative rounded-3xl overflow-hidden group flex flex-col justify-end min-h-[280px] sm:min-h-[320px] md:row-span-2">
                <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=800&q=80"
                     alt="Teacher Training"
                     loading="lazy"
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-warm-900/90 via-warm-900/30 to-transparent"></div>
                <div class="relative p-6 sm:p-7">
                    <span class="badge-sage mb-3 inline-block">Teacher Training</span>
                    <h3 class="font-serif text-xl sm:text-2xl text-white font-semibold mb-2">200-Hour YTT</h3>
                    <p class="text-warm-300 text-sm leading-relaxed">Yoga Alliance certified 200 & 300-hour programs that transform your practice and your life.</p>
                    <p class="mt-4 text-terracotta-300 font-semibold text-sm flex items-center gap-1">
                        Apply Now
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </p>
                </div>
            </a>

            {{-- Workshops --}}
            <a href="{{ route('workshops.index') }}"
               class="reveal reveal-delay-3 relative rounded-3xl overflow-hidden group flex flex-col justify-end min-h-[280px] sm:min-h-[320px]">
                <img src="https://images.unsplash.com/photo-1593811167562-9cef47bfc4d7?w=800&q=80"
                     alt="Workshops"
                     loading="lazy"
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-warm-900/90 via-warm-900/30 to-transparent"></div>
                <div class="relative p-6 sm:p-7">
                    <span class="badge-gold mb-3 inline-block">Workshops</span>
                    <h3 class="font-serif text-xl sm:text-2xl text-white font-semibold mb-2">Deep-Dive Workshops</h3>
                    <p class="text-warm-300 text-sm leading-relaxed">From handstands to Ayurveda — weekend intensives on focused topics.</p>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- ── Meet the Instructors ─────────────────────────────────────────────── --}}
@if($featuredInstructors->isNotEmpty())
<section class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10 sm:mb-12">
            <div class="reveal">
                <x-section-header eyebrow="Our Faculty" title="Meet the Instructors" :center="false" class="mb-0" />
            </div>
            <a href="{{ route('instructors.index') }}"
               class="self-start sm:self-auto text-terracotta-500 font-semibold text-sm hover:text-terracotta-600 transition-colors flex items-center gap-1 shrink-0">
                All instructors
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-5">
            @foreach($featuredInstructors as $instructor)
                <div class="reveal reveal-delay-{{ min($loop->index + 1, 4) }}">
                    <x-instructor-card :instructor="$instructor" />
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Video Library Preview ────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-900 dark:bg-black relative overflow-hidden">
    <div class="absolute inset-0 opacity-30"
         style="background: radial-gradient(ellipse at 20% 50%, rgba(198,122,84,0.3) 0%, transparent 60%),
                            radial-gradient(ellipse at 80% 50%, rgba(125,139,106,0.2) 0%, transparent 60%);">
    </div>
    <div class="container-yoga relative z-10">
        <div class="grid lg:grid-cols-2 gap-10 sm:gap-16 items-center">
            <div class="reveal">
                <p class="section-eyebrow text-terracotta-400 mb-3">
                    On-Demand Library
                </p>
                <h2 class="font-serif text-4xl sm:text-5xl text-white mb-6 leading-[1.1]" style="letter-spacing: -0.025em;">
                    Practice Anytime,<br>From Anywhere
                </h2>
                <p class="text-warm-300 text-lg leading-relaxed mb-8">
                    Access our growing library of 200+ classes — morning flows, evening restoratives, pranayama, meditation, and more. New content every week.
                </p>
                <ul class="space-y-3.5 mb-10">
                    @foreach([
                        '200+ classes across all styles and levels',
                        'New content added weekly by our instructors',
                        'Stream on any device — no app download needed',
                        'Included with Studio & Unlimited memberships',
                    ] as $benefit)
                    <li class="flex items-center gap-3 text-warm-300 text-sm sm:text-base">
                        <div class="w-5 h-5 rounded-full bg-terracotta-500/20 border border-terracotta-500/40 flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 text-terracotta-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        {{ $benefit }}
                    </li>
                    @endforeach
                </ul>
                <a href="{{ route('videos.index') }}" class="btn-primary">
                    Explore the Library
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="reveal reveal-delay-2">
                <div class="relative">
                    <div class="rounded-3xl overflow-hidden aspect-video bg-warm-800 shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80"
                             alt="On-demand yoga videos"
                             loading="lazy"
                             class="w-full h-full object-cover opacity-60">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/95 flex items-center justify-center
                                        shadow-2xl cursor-pointer hover:scale-110 transition-transform duration-300">
                                <svg class="w-7 h-7 sm:w-8 sm:h-8 text-terracotta-500 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    {{-- Float card --}}
                    <div class="absolute -bottom-4 -left-4 sm:-bottom-6 sm:-left-6 card p-4 shadow-2xl"
                         style="animation: floatY 5s ease-in-out infinite;">
                        <p class="text-xs text-warm-400 mb-1 font-medium">Most Popular This Week</p>
                        <p class="text-sm font-semibold text-warm-800 dark:text-warm-100">Morning Vinyasa Flow</p>
                        <p class="text-xs text-warm-500 mt-0.5">45 min · All Levels · 2.4k views</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── Testimonials ─────────────────────────────────────────────────────── --}}
@if($testimonials->isNotEmpty())
<section class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="reveal">
            <x-section-header
                eyebrow="Student Stories"
                title="Transformations Happen Here"
                subtitle="Don't just take our word for it — hear from the thousands of students whose lives have been changed by their yoga journey." />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
            @foreach($testimonials->take(6) as $testimonial)
                <div class="reveal reveal-delay-{{ min($loop->index % 3 + 1, 3) }}">
                    <x-testimonial-card :testimonial="$testimonial" />
                </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('testimonials') }}" class="btn-secondary">Read More Stories</a>
        </div>
    </div>
</section>
@endif

{{-- ── Blog Preview ─────────────────────────────────────────────────────── --}}
@if($latestPosts->isNotEmpty())
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10 sm:mb-12">
            <div class="reveal">
                <x-section-header eyebrow="Yoga Knowledge" title="From the Blog" :center="false" class="mb-0" />
            </div>
            <a href="{{ route('blog.index') }}"
               class="self-start sm:self-auto text-terracotta-500 font-semibold text-sm hover:text-terracotta-600 transition-colors flex items-center gap-1 shrink-0">
                All articles
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
            @foreach($latestPosts as $post)
                <div class="reveal reveal-delay-{{ min($loop->index + 1, 3) }}">
                    <x-blog-card :post="$post" />
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── CTA Banner ───────────────────────────────────────────────────────── --}}
<section class="relative py-20 sm:py-28 overflow-hidden">
    <div class="absolute inset-0 bg-terracotta-500"></div>
    {{-- Decorative pattern --}}
    <div class="absolute inset-0 opacity-10">
        <svg class="absolute top-0 left-0 w-64 h-64 -translate-x-1/2 -translate-y-1/2 text-white" viewBox="0 0 200 200" fill="currentColor">
            <circle cx="100" cy="100" r="80"/>
        </svg>
        <svg class="absolute bottom-0 right-0 w-96 h-96 translate-x-1/3 translate-y-1/3 text-white" viewBox="0 0 200 200" fill="currentColor">
            <circle cx="100" cy="100" r="80"/>
        </svg>
    </div>
    <div class="container-yoga relative z-10 text-center">
        <p class="text-terracotta-200 text-sm font-semibold uppercase tracking-[0.14em] mb-4">Begin your journey</p>
        <h2 class="font-serif text-4xl sm:text-5xl lg:text-6xl text-white font-semibold mb-5 leading-tight" style="letter-spacing: -0.025em;">
            Your mat is waiting.
        </h2>
        <p class="text-terracotta-100 text-lg sm:text-xl mb-10 max-w-md mx-auto">
            First class free. No experience necessary. Just bring yourself.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
            <a href="{{ route('register') }}"
               class="btn btn-lg bg-white text-terracotta-600 font-bold rounded-xl hover:bg-warm-50 active:scale-[0.98] transition-all duration-200 shadow-xl shadow-terracotta-700/30">
                Join Free Today
            </a>
            <a href="{{ route('contact') }}"
               class="btn btn-lg border-2 border-white/40 text-white font-semibold rounded-xl hover:bg-white/10 active:scale-[0.98] transition-all duration-200">
                Talk to Us
            </a>
        </div>
    </div>
</section>

@endsection
