@extends('layouts.app')

@section('title', ($instructor->name ?? 'Instructor') . ' — Ananda Yoga Studio')
@section('meta_description', Str::limit($instructor->instructorProfile->bio_short ?? $instructor->instructorProfile->bio ?? 'Meet our yoga instructor at Ananda Yoga Studio.', 160))

@section('content')

{{-- ── Instructor Hero ──────────────────────────────────────────────────── --}}
<section class="relative overflow-hidden bg-warm-800 pt-24 pb-0">
    {{-- Background blur gradient --}}
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-warm-900 via-warm-800 to-warm-900"></div>
        <div class="absolute top-0 right-0 w-1/2 h-full opacity-20 bg-gradient-to-l from-terracotta-600 to-transparent"></div>
    </div>

    <div class="container-yoga relative z-10">
        <div class="flex flex-col lg:flex-row items-center lg:items-end gap-10 lg:gap-16 pb-0">

            {{-- Avatar --}}
            <div class="shrink-0">
                <div class="relative">
                    <div class="w-48 h-48 lg:w-64 lg:h-64 rounded-3xl overflow-hidden ring-4 ring-terracotta-400/30">
                        <img src="{{ $instructor->avatar_url }}"
                             alt="{{ $instructor->name }}"
                             class="w-full h-full object-cover">
                    </div>
                    {{-- Online indicator if teaches online --}}
                    @if($instructor->instructorProfile?->offers_private_sessions)
                    <div class="absolute -bottom-3 -right-3 bg-sage-500 text-white text-xs font-semibold px-3 py-1.5 rounded-full shadow-lg">
                        Private Sessions Available
                    </div>
                    @endif
                </div>
            </div>

            {{-- Info --}}
            <div class="flex-1 text-center lg:text-left pb-10">
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 mb-4">
                    @if($instructor->instructorProfile?->years_experience)
                        <span class="badge-warm dark:bg-warm-700 dark:text-warm-200 text-xs">
                            {{ $instructor->instructorProfile->years_experience }}+ Years Experience
                        </span>
                    @endif
                    @if($instructor->city)
                        <span class="flex items-center gap-1 text-warm-400 text-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            {{ $instructor->city }}
                        </span>
                    @endif
                </div>

                <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl text-white leading-tight mb-4">
                    {{ $instructor->name }}
                </h1>

                {{-- Specializations --}}
                @if($instructor->instructorProfile?->specializations)
                    <div class="flex flex-wrap gap-2 justify-center lg:justify-start mb-6">
                        @foreach($instructor->instructorProfile->specializations as $spec)
                            <span class="bg-terracotta-500/20 text-terracotta-300 border border-terracotta-400/30 text-sm px-3 py-1 rounded-full">
                                {{ $spec }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <p class="text-warm-300 text-lg leading-relaxed max-w-2xl">
                    {{ $instructor->instructorProfile?->bio_short ?? Str::limit($instructor->instructorProfile?->bio ?? 'A dedicated yoga teacher at Ananda Yoga Studio.', 200) }}
                </p>
            </div>
        </div>
    </div>

    <div class="h-12 bg-gradient-to-t from-warm-50 dark:from-warm-900 to-transparent"></div>
</section>

{{-- ── Main Content ─────────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Left: Bio + Teaching Details --}}
            <div class="lg:col-span-2 space-y-10">

                {{-- Full Bio --}}
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-terracotta-400"></span>
                        About {{ $instructor->first_name ?? explode(' ', $instructor->name)[0] }}
                    </h2>
                    @if($instructor->instructorProfile?->bio)
                        <div class="prose prose-warm dark:prose-invert max-w-none">
                            <p class="text-warm-600 dark:text-warm-300 leading-relaxed text-base">
                                {!! nl2br(e($instructor->instructorProfile->bio)) !!}
                            </p>
                        </div>
                    @else
                        <p class="text-warm-500 dark:text-warm-400 italic">Bio coming soon.</p>
                    @endif
                </div>

                {{-- Certifications --}}
                @if($instructor->instructorProfile?->certifications && count($instructor->instructorProfile->certifications) > 0)
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-gold-400"></span>
                        Certifications & Training
                    </h2>
                    <ul class="space-y-3">
                        @foreach($instructor->instructorProfile->certifications as $cert)
                        <li class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-gold-600 dark:text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-warm-600 dark:text-warm-300">{{ $cert }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Upcoming Classes --}}
                @if(isset($upcomingClasses) && $upcomingClasses->isNotEmpty())
                <div>
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-6 flex items-center gap-3">
                        <span class="w-8 h-px bg-sage-400"></span>
                        Upcoming Classes with {{ $instructor->first_name ?? explode(' ', $instructor->name)[0] }}
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($upcomingClasses as $instance)
                            <x-class-card :instance="$instance" />
                        @endforeach
                    </div>
                    <div class="mt-6 text-center">
                        <a href="{{ route('schedule') }}" class="btn-secondary inline-flex items-center gap-2">
                            View Full Schedule
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                @endif
            </div>

            {{-- Right: Sidebar --}}
            <div class="space-y-6">

                {{-- Quick Info Card --}}
                <div class="card p-6">
                    <h3 class="font-semibold text-warm-700 dark:text-warm-200 mb-4 text-sm uppercase tracking-wider">Quick Info</h3>
                    <div class="space-y-4">
                        @if($instructor->instructorProfile?->years_experience)
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-terracotta-50 dark:bg-terracotta-900/30 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-terracotta-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-warm-400">Experience</p>
                                <p class="text-sm font-semibold text-warm-700 dark:text-warm-200">{{ $instructor->instructorProfile->years_experience }}+ Years</p>
                            </div>
                        </div>
                        @endif

                        @if($instructor->city)
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-sage-50 dark:bg-sage-900/30 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-warm-400">Based in</p>
                                <p class="text-sm font-semibold text-warm-700 dark:text-warm-200">{{ $instructor->city }}{{ $instructor->country ? ', ' . $instructor->country : '' }}</p>
                            </div>
                        </div>
                        @endif

                        @if($instructor->instructorProfile?->specializations && count($instructor->instructorProfile->specializations) > 0)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gold-50 dark:bg-gold-900/30 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4.5 h-4.5 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-warm-400 mb-1">Specializes in</p>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($instructor->instructorProfile->specializations as $spec)
                                        <span class="badge-gold text-xs">{{ $spec }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Private Sessions CTA --}}
                @if($instructor->instructorProfile?->offers_private_sessions)
                <div class="card p-6 bg-gradient-to-br from-terracotta-50 to-warm-100 dark:from-warm-700 dark:to-warm-700 border-terracotta-200 dark:border-warm-600">
                    <div class="w-10 h-10 rounded-xl bg-terracotta-100 dark:bg-terracotta-900/40 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-2">Private Sessions</h3>
                    <p class="text-sm text-warm-500 dark:text-warm-400 mb-4 leading-relaxed">
                        Book a one-on-one session with {{ $instructor->first_name ?? explode(' ', $instructor->name)[0] }} for a deeply personal practice.
                    </p>
                    @if($instructor->instructorProfile->private_session_price)
                        <p class="text-terracotta-600 dark:text-terracotta-400 font-semibold text-sm mb-4">
                            From ₹{{ number_format($instructor->instructorProfile->private_session_price) }} / session
                        </p>
                    @endif
                    <a href="{{ route('contact') }}" class="btn-primary w-full text-center block">
                        Book Private Session
                    </a>
                </div>
                @endif

                {{-- Back link --}}
                <a href="{{ route('instructors.index') }}" class="flex items-center gap-2 text-sm text-warm-500 dark:text-warm-400 hover:text-terracotta-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    All Instructors
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
