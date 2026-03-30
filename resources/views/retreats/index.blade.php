@extends('layouts.app')

@section('title', 'Yoga Retreats — Ananda Yoga Studio | Rishikesh & Beyond')
@section('meta_description', 'Transform your practice with our immersive yoga retreats. Small groups, expert guidance, sacred locations. Book your retreat at Ananda Yoga Studio.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative min-h-[65vh] flex items-center overflow-hidden bg-warm-800">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=1920&q=80"
             alt="Yoga retreat in mountains"
             class="w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-r from-warm-900/80 via-warm-900/60 to-warm-800/40"></div>
    </div>
    <div class="absolute top-1/4 right-1/3 w-72 h-72 rounded-full bg-terracotta-400/10 blur-3xl pointer-events-none"></div>

    <div class="container-yoga relative z-10 py-20">
        <div class="max-w-2xl">
            <p class="section-eyebrow text-terracotta-400 mb-4">Sacred Journeys</p>
            <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl text-white leading-tight mb-6">
                Yoga <span class="text-terracotta-400 italic">Retreats</span>
            </h1>
            <p class="text-warm-200 text-xl leading-relaxed mb-8 max-w-lg">
                Step away from the noise. Immerse in nature, deepen your practice, and return transformed. Our retreats blend ancient wisdom with unforgettable experiences.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#retreats" class="btn-primary btn-lg">
                    View All Retreats
                </a>
                <a href="{{ route('contact') }}" class="btn-ghost btn-lg border-white/30 text-white hover:bg-white/10">
                    Custom Retreat Inquiry
                </a>
            </div>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-warm-50 dark:from-warm-900 to-transparent"></div>
</section>

{{-- ── Why Retreat ──────────────────────────────────────────────────────── --}}
<section class="bg-white dark:bg-warm-800 py-12 border-b border-warm-100 dark:border-warm-700">
    <div class="container-yoga">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            @foreach([
                ['icon' => '🏔️', 'title' => 'Sacred Locations', 'desc' => 'Himalayan foothills, coastal havens, ancient forests'],
                ['icon' => '👥', 'title' => 'Small Groups', 'desc' => 'Maximum 12 participants for deep personal attention'],
                ['icon' => '🌿', 'title' => 'All Inclusive', 'desc' => 'Accommodation, organic meals, daily yoga included'],
                ['icon' => '✨', 'title' => 'Expert Teachers', 'desc' => 'Guided by our senior faculty with 10+ years experience'],
            ] as $feature)
            <div class="p-4">
                <div class="text-3xl mb-3">{{ $feature['icon'] }}</div>
                <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-1 text-sm">{{ $feature['title'] }}</h3>
                <p class="text-xs text-warm-500 dark:text-warm-400 leading-relaxed">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Retreats Grid ────────────────────────────────────────────────────── --}}
<section id="retreats" class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <x-section-header
            eyebrow="Upcoming Retreats"
            title="Find Your Perfect Retreat"
            subtitle="From weekend escapes to week-long immersions — each retreat is a carefully crafted journey designed to nourish body, mind, and spirit." />

        @if($retreats->isEmpty())
            <div class="text-center py-20">
                <div class="w-20 h-20 rounded-full bg-warm-100 dark:bg-warm-700 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-warm-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-2xl text-warm-700 dark:text-warm-200 mb-2">No Retreats Scheduled Yet</h3>
                <p class="text-warm-500 dark:text-warm-400 mb-6">New retreats are being planned. Join our list to be first to know.</p>
                <a href="{{ route('contact') }}" class="btn-primary inline-flex">Notify Me</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                @foreach($retreats as $retreat)
                @php
                    $tiers = $retreat->pricing_tiers ?? [];
                    $minPrice = collect($tiers)->min('price');
                    $statusColors = [
                        'upcoming'  => 'badge-sage',
                        'completed' => 'bg-warm-100 dark:bg-warm-700 text-warm-500 dark:text-warm-400 text-xs font-medium px-2.5 py-0.5 rounded-full',
                        'cancelled' => 'bg-red-100 text-red-600 text-xs font-medium px-2.5 py-0.5 rounded-full',
                    ];
                    $statusClass = $statusColors[$retreat->status ?? 'upcoming'] ?? $statusColors['upcoming'];
                    $spotsLeft = $retreat->spots_remaining ?? 0;
                @endphp
                <article class="card-hover group overflow-hidden flex flex-col">
                    {{-- Retreat Image --}}
                    <a href="{{ route('retreats.show', $retreat->slug) }}" class="block">
                        <div class="relative overflow-hidden" style="padding-bottom: 60%;">
                            <img src="{{ $retreat->hero_image ?? 'https://picsum.photos/seed/retreat' . $retreat->id . '/800/480' }}"
                                 alt="{{ $retreat->title }}"
                                 loading="lazy"
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-warm-900/60 to-transparent"></div>

                            {{-- Status badge --}}
                            <div class="absolute top-4 left-4">
                                <span class="{{ $statusClass }}">
                                    {{ ucfirst($retreat->status ?? 'Upcoming') }}
                                </span>
                            </div>

                            {{-- Spots remaining --}}
                            @if($spotsLeft > 0 && $spotsLeft <= 5 && ($retreat->status ?? 'upcoming') === 'upcoming')
                            <div class="absolute top-4 right-4">
                                <span class="bg-amber-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full shadow">
                                    Only {{ $spotsLeft }} spots left!
                                </span>
                            </div>
                            @elseif($spotsLeft === 0)
                            <div class="absolute top-4 right-4">
                                <span class="bg-red-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full shadow">Sold Out</span>
                            </div>
                            @endif

                            {{-- Location overlay --}}
                            <div class="absolute bottom-4 left-4 flex items-center gap-1.5 text-white text-sm">
                                <svg class="w-4 h-4 text-terracotta-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                {{ $retreat->location_city }}{{ $retreat->location_country ? ', ' . $retreat->location_country : '' }}
                            </div>
                        </div>
                    </a>

                    {{-- Content --}}
                    <div class="p-6 flex flex-col flex-1">
                        <a href="{{ route('retreats.show', $retreat->slug) }}">
                            <h2 class="font-serif text-xl text-warm-800 dark:text-warm-100 leading-tight mb-3 group-hover:text-terracotta-600 dark:group-hover:text-terracotta-400 transition-colors">
                                {{ $retreat->title }}
                            </h2>
                        </a>

                        @if($retreat->excerpt ?? $retreat->description)
                            <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed mb-4 line-clamp-2 flex-1">
                                {{ $retreat->excerpt ?? Str::limit($retreat->description, 120) }}
                            </p>
                        @endif

                        {{-- Dates --}}
                        <div class="flex items-center gap-2 text-sm text-warm-500 dark:text-warm-400 mb-4">
                            <svg class="w-4 h-4 text-terracotta-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>
                                {{ \Carbon\Carbon::parse($retreat->start_date)->format('M j') }} –
                                {{ \Carbon\Carbon::parse($retreat->end_date)->format('M j, Y') }}
                            </span>
                            <span class="text-warm-300 dark:text-warm-600">·</span>
                            <span>{{ \Carbon\Carbon::parse($retreat->start_date)->diffInDays($retreat->end_date) + 1 }} days</span>
                        </div>

                        {{-- Price + CTA --}}
                        <div class="flex items-center justify-between pt-4 border-t border-warm-100 dark:border-warm-700">
                            <div>
                                @if($minPrice)
                                    <p class="text-xs text-warm-400 mb-0.5">Starting from</p>
                                    <p class="font-serif text-xl font-semibold text-warm-800 dark:text-warm-100">
                                        ₹{{ number_format($minPrice) }}
                                    </p>
                                @else
                                    <p class="text-sm text-warm-400">Contact for pricing</p>
                                @endif
                            </div>
                            <a href="{{ route('retreats.show', $retreat->slug) }}"
                               class="{{ $spotsLeft === 0 ? 'btn-ghost opacity-60 cursor-not-allowed' : 'btn-primary' }} text-sm">
                                {{ $spotsLeft === 0 ? 'Waitlist' : 'Learn More' }}
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ── Custom Retreat CTA ───────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-800 text-white overflow-hidden relative">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1920&q=80"
             alt="Mountains retreat"
             class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-br from-warm-900/80 to-warm-800/80"></div>
    </div>
    <div class="container-yoga relative z-10 text-center">
        <p class="section-eyebrow text-gold-400 mb-4">Private & Corporate</p>
        <h2 class="font-serif text-3xl md:text-5xl text-white mb-5">
            Dreaming of a <span class="text-gold-400 italic">Custom Retreat?</span>
        </h2>
        <p class="text-warm-300 text-lg max-w-2xl mx-auto mb-8 leading-relaxed">
            We design bespoke retreats for groups, corporates, and special occasions. From intimate gatherings to large wellness programs — we make it happen.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('contact') }}" class="btn-primary btn-lg">
                Plan a Custom Retreat
            </a>
            <a href="tel:+91-9876543210" class="btn-ghost btn-lg border-white/30 text-white hover:bg-white/10">
                Call Us Directly
            </a>
        </div>
    </div>
</section>

@endsection
