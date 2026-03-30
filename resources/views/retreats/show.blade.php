@extends('layouts.app')

@section('title', ($retreat->title ?? 'Retreat') . ' — Ananda Yoga Studio')
@section('meta_description', Str::limit($retreat->description ?? 'Join us for a transformative yoga retreat at Ananda Yoga Studio.', 160))

@section('content')

@php
    $tiers = $retreat->pricing_tiers ?? [];
    $included = $retreat->whats_included ?? [];
    $notIncluded = $retreat->whats_not_included ?? [];
    $accommodation = $retreat->accommodation_options ?? [];
    $schedule = $retreat->daily_schedule_sample ?? [];
@endphp

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative min-h-[70vh] flex items-end overflow-hidden bg-warm-800">
    <div class="absolute inset-0">
        <img src="{{ $retreat->hero_image ?? 'https://images.unsplash.com/photo-1522163182402-834f871fd851?w=1920&q=80' }}"
             alt="{{ $retreat->title }}"
             class="w-full h-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-t from-warm-900/90 via-warm-900/40 to-warm-900/30"></div>
    </div>

    <div class="container-yoga relative z-10 pb-12 pt-32">
        <div class="max-w-3xl">
            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-warm-400 text-sm mb-6">
                <a href="{{ route('retreats.index') }}" class="hover:text-terracotta-400 transition-colors">Retreats</a>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-warm-200">{{ Str::limit($retreat->title, 40) }}</span>
            </div>

            {{-- Status + Location --}}
            <div class="flex flex-wrap items-center gap-3 mb-4">
                @if($retreat->status)
                    <span class="badge-{{ $retreat->status === 'upcoming' ? 'sage' : 'warm' }}">
                        {{ ucfirst($retreat->status) }}
                    </span>
                @endif
                <span class="flex items-center gap-1.5 text-warm-300 text-sm">
                    <svg class="w-4 h-4 text-terracotta-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    {{ $retreat->location_city }}{{ $retreat->location_country ? ', ' . $retreat->location_country : '' }}
                </span>
            </div>

            <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl text-white leading-tight mb-5">
                {{ $retreat->title }}
            </h1>

            {{-- Key Stats --}}
            <div class="flex flex-wrap gap-6 mt-6 pt-6 border-t border-white/10">
                <div class="flex items-center gap-2 text-warm-200">
                    <svg class="w-5 h-5 text-terracotta-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <div>
                        <p class="text-xs text-warm-400">Dates</p>
                        <p class="text-sm font-semibold">
                            {{ \Carbon\Carbon::parse($retreat->start_date)->format('M j') }} –
                            {{ \Carbon\Carbon::parse($retreat->end_date)->format('M j, Y') }}
                        </p>
                    </div>
                </div>
                @if($retreat->capacity)
                <div class="flex items-center gap-2 text-warm-200">
                    <svg class="w-5 h-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div>
                        <p class="text-xs text-warm-400">Spots</p>
                        <p class="text-sm font-semibold">{{ $retreat->spots_remaining ?? $retreat->capacity }} remaining</p>
                    </div>
                </div>
                @endif
                @if(count($tiers) > 0)
                <div class="flex items-center gap-2 text-warm-200">
                    <svg class="w-5 h-5 text-sage-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-xs text-warm-400">From</p>
                        <p class="text-sm font-semibold">₹{{ number_format(collect($tiers)->min('price') ?? 0) }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ── Main Content ─────────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- ── Left: Details ────────────────────────────────────────── --}}
            <div class="lg:col-span-2 space-y-10">

                {{-- Description --}}
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-terracotta-400"></span>
                        About This Retreat
                    </h2>
                    <div class="text-warm-600 dark:text-warm-300 leading-relaxed space-y-4">
                        {!! nl2br(e($retreat->description ?? '')) !!}
                    </div>
                </div>

                {{-- Highlights --}}
                @if($retreat->highlights ?? false)
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-gold-400"></span>
                        Retreat Highlights
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach(is_array($retreat->highlights) ? $retreat->highlights : explode("\n", $retreat->highlights) as $highlight)
                        @if(trim($highlight))
                        <div class="flex items-start gap-3 p-3 bg-warm-50 dark:bg-warm-700 rounded-xl">
                            <div class="w-5 h-5 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-gold-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-sm text-warm-600 dark:text-warm-300">{{ trim($highlight) }}</span>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- What's Included / Not Included --}}
                @if(count($included) > 0 || count($notIncluded) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if(count($included) > 0)
                    <div class="card p-6">
                        <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-4 flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-sage-100 dark:bg-sage-900/30 flex items-center justify-center">
                                <svg class="w-3 h-3 text-sage-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                            What's Included
                        </h3>
                        <ul class="space-y-2">
                            @foreach($included as $item)
                            <li class="flex items-start gap-2 text-sm text-warm-600 dark:text-warm-300">
                                <svg class="w-4 h-4 text-sage-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if(count($notIncluded) > 0)
                    <div class="card p-6">
                        <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-4 flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-red-100 dark:bg-red-900/20 flex items-center justify-center">
                                <svg class="w-3 h-3 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                            Not Included
                        </h3>
                        <ul class="space-y-2">
                            @foreach($notIncluded as $item)
                            <li class="flex items-start gap-2 text-sm text-warm-500 dark:text-warm-400">
                                <svg class="w-4 h-4 text-red-400 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Daily Schedule --}}
                @if(count($schedule) > 0)
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-sage-400"></span>
                        Sample Daily Schedule
                    </h2>
                    <div class="space-y-0">
                        @foreach($schedule as $time => $activity)
                        <div class="flex items-start gap-4 py-3 border-b border-warm-100 dark:border-warm-700 last:border-0">
                            <div class="w-20 shrink-0">
                                <span class="text-xs font-mono font-semibold text-terracotta-500 bg-terracotta-50 dark:bg-terracotta-900/20 px-2 py-1 rounded">{{ $time }}</span>
                            </div>
                            <p class="text-sm text-warm-600 dark:text-warm-300 leading-relaxed pt-0.5">{{ $activity }}</p>
                        </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-warm-400 mt-4 italic">*Schedule may vary by day. Final schedule sent upon confirmation.</p>
                </div>
                @endif

                {{-- Accommodation --}}
                @if(count($accommodation) > 0)
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-gold-400"></span>
                        Accommodation Options
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($accommodation as $option)
                        <div class="p-4 bg-warm-50 dark:bg-warm-700 rounded-2xl border border-warm-100 dark:border-warm-600">
                            <h4 class="font-semibold text-warm-800 dark:text-warm-100 mb-1 text-sm">
                                {{ is_array($option) ? ($option['name'] ?? 'Option') : $option }}
                            </h4>
                            @if(is_array($option) && isset($option['description']))
                                <p class="text-xs text-warm-500 dark:text-warm-400">{{ $option['description'] }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- ── Right: Booking Sidebar ────────────────────────────────── --}}
            <div class="space-y-6">

                {{-- Pricing Card --}}
                @if(count($tiers) > 0)
                <div class="card p-6">
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-4">Pricing</h3>

                    {{-- Early Bird --}}
                    @if($retreat->early_bird_discount_percentage && $retreat->early_bird_deadline)
                    <div class="bg-gold-50 dark:bg-gold-900/20 border border-gold-200 dark:border-gold-700 rounded-xl p-3 mb-4">
                        <p class="text-xs font-semibold text-gold-700 dark:text-gold-400 flex items-center gap-1">
                            ⚡ Early Bird: {{ $retreat->early_bird_discount_percentage }}% OFF
                        </p>
                        <p class="text-xs text-warm-500 dark:text-warm-400 mt-1">
                            Ends {{ \Carbon\Carbon::parse($retreat->early_bird_deadline)->format('M j, Y') }}
                        </p>
                    </div>
                    @endif

                    <div class="space-y-3 mb-5">
                        @foreach($tiers as $tier)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-warm-50 dark:bg-warm-700 border border-warm-100 dark:border-warm-600">
                            <div>
                                <p class="font-semibold text-sm text-warm-800 dark:text-warm-100">
                                    {{ is_array($tier) ? ($tier['name'] ?? 'Standard') : $tier }}
                                </p>
                                @if(is_array($tier) && isset($tier['description']))
                                    <p class="text-xs text-warm-400">{{ $tier['description'] }}</p>
                                @endif
                            </div>
                            @if(is_array($tier) && isset($tier['price']))
                            <p class="font-serif text-lg font-bold text-terracotta-600 dark:text-terracotta-400">
                                ₹{{ number_format($tier['price']) }}
                            </p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Booking Inquiry Form --}}
                <div class="card p-6">
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-2">Reserve Your Spot</h3>
                    <p class="text-sm text-warm-500 dark:text-warm-400 mb-5">
                        Send us your inquiry and we'll confirm availability within 24 hours.
                    </p>

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="subject" value="Retreat Booking: {{ $retreat->title }}">
                        <input type="hidden" name="retreat_id" value="{{ $retreat->id }}">

                        <div>
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" id="name" name="name" required
                                   class="form-input" placeholder="Your name">
                        </div>

                        <div>
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" id="email" name="email" required
                                   class="form-input" placeholder="your@email.com">
                        </div>

                        <div>
                            <label for="phone" class="form-label">Phone</label>
                            <input type="tel" id="phone" name="phone"
                                   class="form-input" placeholder="+91 98765 43210">
                        </div>

                        @if(count($tiers) > 0)
                        <div>
                            <label for="accommodation" class="form-label">Accommodation Preference</label>
                            <select id="accommodation" name="accommodation_preference" class="form-input">
                                <option value="">— Select —</option>
                                @foreach($tiers as $tier)
                                    <option value="{{ is_array($tier) ? ($tier['name'] ?? 'Standard') : $tier }}">
                                        {{ is_array($tier) ? ($tier['name'] ?? 'Standard') : $tier }}
                                        @if(is_array($tier) && isset($tier['price'])) — ₹{{ number_format($tier['price']) }} @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div>
                            <label for="message" class="form-label">Message or Questions</label>
                            <textarea id="message" name="message" rows="3"
                                      class="form-input resize-none"
                                      placeholder="Any questions, dietary requirements, medical conditions..."></textarea>
                        </div>

                        <button type="submit" class="btn-primary w-full">
                            Send Inquiry
                        </button>

                        <p class="text-xs text-warm-400 text-center">
                            No payment required now. We'll confirm availability first.
                        </p>
                    </form>
                </div>

                {{-- Back link --}}
                <a href="{{ route('retreats.index') }}" class="flex items-center gap-2 text-sm text-warm-500 dark:text-warm-400 hover:text-terracotta-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    All Retreats
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
