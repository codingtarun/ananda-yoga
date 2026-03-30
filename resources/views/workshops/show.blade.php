@extends('layouts.app')

@section('title', ($workshop->title ?? 'Workshop') . ' — Ananda Yoga Studio')
@section('meta_description', Str::limit($workshop->description ?? 'Join this yoga workshop at Ananda Yoga Studio.', 160))

@section('content')

@php
    $formatLabel = match($workshop->format ?? 'in_person') {
        'online'    => 'Online',
        'in_person' => 'In-Person',
        'hybrid'    => 'Hybrid',
        default     => 'In-Person',
    };
    $formatBadge = match($workshop->format ?? 'in_person') {
        'online'  => 'badge-sage',
        'hybrid'  => 'badge-gold',
        default   => 'badge-warm',
    };
    $spotsLeft = $workshop->spots_remaining ?? 0;
    $outcomes = $workshop->learning_outcomes ?? [];
@endphp

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative overflow-hidden bg-warm-800">
    <div class="absolute inset-0">
        <img src="https://picsum.photos/seed/ws{{ $workshop->id }}/1920/700"
             alt="{{ $workshop->title }}"
             class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-b from-warm-900/50 via-warm-900/70 to-warm-900/95"></div>
    </div>

    <div class="container-yoga relative z-10 py-28">
        <div class="max-w-3xl">
            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-warm-400 text-sm mb-6">
                <a href="{{ route('workshops.index') }}" class="hover:text-terracotta-400 transition-colors">Workshops</a>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-warm-200">{{ Str::limit($workshop->title, 40) }}</span>
            </div>

            {{-- Badges --}}
            <div class="flex flex-wrap gap-3 mb-5">
                <span class="{{ $formatBadge }}">{{ $formatLabel }}</span>
                @if($spotsLeft > 0 && $spotsLeft <= 5)
                    <span class="bg-amber-500/90 text-white text-xs font-semibold px-3 py-1 rounded-full">{{ $spotsLeft }} spots left!</span>
                @elseif($spotsLeft === 0)
                    <span class="bg-red-500/90 text-white text-xs font-semibold px-3 py-1 rounded-full">Sold Out</span>
                @endif
            </div>

            <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl text-white leading-tight mb-5">
                {{ $workshop->title }}
            </h1>

            {{-- Key meta row --}}
            <div class="flex flex-wrap gap-6 text-warm-300">
                @if($workshop->instructor)
                <div class="flex items-center gap-2">
                    <img src="{{ $workshop->instructor->avatar_url }}"
                         alt="{{ $workshop->instructor->name }}"
                         class="w-9 h-9 rounded-full object-cover">
                    <div>
                        <p class="text-xs text-warm-400">Instructor</p>
                        <p class="text-sm font-semibold text-white">{{ $workshop->instructor->name }}</p>
                    </div>
                </div>
                @endif

                @if($workshop->start_datetime)
                <div>
                    <p class="text-xs text-warm-400">Date & Time</p>
                    <p class="text-sm font-semibold text-white">
                        {{ \Carbon\Carbon::parse($workshop->start_datetime)->format('D, M j, Y · g:i A') }}
                    </p>
                </div>
                @endif

                @if($workshop->duration_hours)
                <div>
                    <p class="text-xs text-warm-400">Duration</p>
                    <p class="text-sm font-semibold text-white">{{ $workshop->duration_hours }} Hours</p>
                </div>
                @endif

                @if($workshop->price_regular)
                <div>
                    <p class="text-xs text-warm-400">Investment</p>
                    <p class="text-sm font-semibold text-white">₹{{ number_format($workshop->price_regular) }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="h-12 bg-gradient-to-t from-warm-50 dark:from-warm-900 to-transparent"></div>
</section>

{{-- ── Content ──────────────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Left: Details --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Description --}}
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-terracotta-400"></span>
                        About This Workshop
                    </h2>
                    <div class="text-warm-600 dark:text-warm-300 leading-relaxed space-y-4">
                        {!! nl2br(e($workshop->description ?? '')) !!}
                    </div>
                </div>

                {{-- What You'll Learn --}}
                @if(count($outcomes) > 0)
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-sage-400"></span>
                        What You'll Learn
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($outcomes as $outcome)
                        <div class="flex items-start gap-3 p-3 bg-sage-50 dark:bg-sage-900/20 rounded-xl">
                            <div class="w-5 h-5 rounded-full bg-sage-100 dark:bg-sage-800/40 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-sage-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-sm text-warm-600 dark:text-warm-300">{{ $outcome }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Instructor Bio --}}
                @if($workshop->instructor)
                <div class="card p-6 flex items-start gap-5">
                    <img src="{{ $workshop->instructor->avatar_url }}"
                         alt="{{ $workshop->instructor->name }}"
                         class="w-16 h-16 rounded-2xl object-cover shrink-0">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-warm-400 mb-1">Your Instructor</p>
                        <h3 class="font-serif text-lg text-warm-800 dark:text-warm-100 mb-2">{{ $workshop->instructor->name }}</h3>
                        <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">
                            {{ $workshop->instructor->instructorProfile?->bio_short ?? Str::limit($workshop->instructor->instructorProfile?->bio ?? 'An expert yoga teacher and guide at Ananda Yoga Studio.', 200) }}
                        </p>
                        @if($workshop->instructor->slug)
                        <a href="{{ route('instructors.show', $workshop->instructor->slug) }}"
                           class="text-sm text-terracotta-500 hover:text-terracotta-600 font-medium mt-2 inline-block transition-colors">
                            View Full Profile →
                        </a>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            {{-- Right Sidebar: Registration --}}
            <div class="space-y-6">

                {{-- Price Card --}}
                <div class="card p-6 border-2 border-sage-200 dark:border-sage-700">
                    <div class="text-center mb-5">
                        @if($workshop->price_regular)
                            <p class="font-serif text-4xl font-bold text-warm-800 dark:text-warm-100">₹{{ number_format($workshop->price_regular) }}</p>
                            @if($workshop->price_members && $workshop->price_members < $workshop->price_regular)
                                <p class="text-sm text-sage-600 dark:text-sage-400 mt-1">
                                    Members save ₹{{ number_format($workshop->price_regular - $workshop->price_members) }}
                                    (₹{{ number_format($workshop->price_members) }})
                                </p>
                            @endif
                        @else
                            <p class="font-serif text-2xl font-bold text-sage-600">Free Event</p>
                        @endif
                    </div>

                    {{-- Quick facts --}}
                    <div class="space-y-2 mb-5 text-sm">
                        @if($workshop->start_datetime)
                        <div class="flex items-center gap-2 text-warm-600 dark:text-warm-300">
                            <svg class="w-4 h-4 text-terracotta-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ \Carbon\Carbon::parse($workshop->start_datetime)->format('D, M j · g:i A') }}
                        </div>
                        @endif
                        @if($workshop->duration_hours)
                        <div class="flex items-center gap-2 text-warm-600 dark:text-warm-300">
                            <svg class="w-4 h-4 text-gold-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $workshop->duration_hours }} hours
                        </div>
                        @endif
                        <div class="flex items-center gap-2 text-warm-600 dark:text-warm-300">
                            <svg class="w-4 h-4 text-sage-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $workshop->capacity ?? '20' }} max participants
                        </div>
                    </div>

                    @if($spotsLeft === 0)
                        <button disabled class="btn-ghost w-full opacity-50 cursor-not-allowed mb-3">Sold Out</button>
                        <a href="{{ route('contact') }}" class="btn-secondary w-full text-center block text-sm">Join Waitlist</a>
                    @else
                        @auth
                            <form action="{{ route('contact.submit') }}" method="POST">
                                @csrf
                                <input type="hidden" name="subject" value="Workshop Registration: {{ $workshop->title }}">
                                <input type="hidden" name="workshop_id" value="{{ $workshop->id }}">
                                <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                                <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                                <button type="submit" class="btn-sage w-full mb-3">Register Now</button>
                            </form>
                        @else
                            <a href="{{ route('register') }}" class="btn-sage w-full text-center block mb-3">
                                Register — ₹{{ number_format($workshop->price_regular ?? 0) }}
                            </a>
                            <a href="{{ route('login') }}" class="btn-secondary w-full text-center block text-sm">
                                Already a member? Log In
                            </a>
                        @endauth
                    @endif
                    <p class="text-xs text-warm-400 text-center mt-3">Cancellation allowed up to 48 hours before.</p>
                </div>

                {{-- Back link --}}
                <a href="{{ route('workshops.index') }}" class="flex items-center gap-2 text-sm text-warm-500 dark:text-warm-400 hover:text-terracotta-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    All Workshops
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
