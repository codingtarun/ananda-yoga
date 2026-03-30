@extends('layouts.app')

@section('title', 'Yoga Workshops — Ananda Yoga Studio | Deep Dives & Masterclasses')
@section('meta_description', 'Attend specialized yoga workshops at Ananda. Expert-led deep dives into specific styles, poses, pranayama, and philosophy. Online and in-person.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative min-h-[55vh] flex items-center overflow-hidden bg-warm-800">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1593811167562-9cef47bfc4d7?w=1920&q=80"
             alt="Yoga workshop"
             class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-br from-warm-900/80 to-warm-700/50"></div>
    </div>
    <div class="absolute bottom-1/3 right-1/4 w-64 h-64 rounded-full bg-sage-400/10 blur-3xl pointer-events-none"></div>

    <div class="container-yoga relative z-10 py-20">
        <div class="max-w-2xl">
            <p class="section-eyebrow text-sage-400 mb-4">Expert-Led Deep Dives</p>
            <h1 class="font-serif text-5xl sm:text-6xl text-white leading-tight mb-5">
                Yoga <span class="text-sage-400 italic">Workshops</span>
            </h1>
            <p class="text-warm-200 text-xl leading-relaxed mb-8 max-w-lg">
                Sharpen your practice. Deepen your understanding. Our workshops offer focused, intensive learning on specific aspects of yoga — from anatomy to advanced asana.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#workshops" class="btn-sage btn-lg">Browse Workshops</a>
                <a href="{{ route('schedule') }}" class="btn-ghost btn-lg border-white/30 text-white hover:bg-white/10">
                    Regular Classes
                </a>
            </div>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-12 bg-gradient-to-t from-warm-50 dark:from-warm-900 to-transparent"></div>
</section>

{{-- ── Format Tabs ──────────────────────────────────────────────────────── --}}
<section id="workshops" class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">

        {{-- Filter Bar --}}
        <div x-data="{ format: 'all' }" class="mb-10">
            <div class="flex gap-2 flex-wrap mb-8">
                @foreach([['key' => 'all', 'label' => 'All Workshops'], ['key' => 'in_person', 'label' => 'In-Person'], ['key' => 'online', 'label' => 'Online'], ['key' => 'hybrid', 'label' => 'Hybrid']] as $tab)
                <button @click="format = '{{ $tab['key'] }}'"
                        :class="format === '{{ $tab['key'] }}' ? 'bg-sage-600 text-white shadow-md' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700 hover:border-sage-300'"
                        class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200">
                    {{ $tab['label'] }}
                </button>
                @endforeach
            </div>

            {{-- Workshops Grid --}}
            @if($workshops->isEmpty())
                <div class="text-center py-20">
                    <div class="w-20 h-20 rounded-full bg-warm-100 dark:bg-warm-700 flex items-center justify-center mx-auto mb-5">
                        <svg class="w-10 h-10 text-warm-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <h3 class="font-serif text-2xl text-warm-700 dark:text-warm-200 mb-2">No Upcoming Workshops</h3>
                    <p class="text-warm-500 dark:text-warm-400 mb-6">New workshops are being planned — sign up to be notified.</p>
                    <a href="{{ route('contact') }}" class="btn-sage inline-flex">Get Notified</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7">
                    @foreach($workshops as $workshop)
                    @php
                        $formatLabel = match($workshop->format ?? 'in_person') {
                            'online'    => 'Online',
                            'in_person' => 'In-Person',
                            'hybrid'    => 'Hybrid',
                            default     => 'In-Person',
                        };
                        $formatBadge = match($workshop->format ?? 'in_person') {
                            'online'    => 'badge-sage',
                            'hybrid'    => 'badge-gold',
                            default     => 'badge-warm',
                        };
                    @endphp

                    <article class="card-hover group flex flex-col"
                             x-show="format === 'all' || format === '{{ $workshop->format ?? 'in_person' }}'"
                             x-transition>

                        {{-- Header Image --}}
                        <div class="relative overflow-hidden rounded-t-2xl" style="padding-bottom: 55%;">
                            <img src="https://picsum.photos/seed/ws{{ $workshop->id }}/800/440"
                                 alt="{{ $workshop->title }}"
                                 loading="lazy"
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-warm-900/50 to-transparent"></div>

                            {{-- Format badge --}}
                            <div class="absolute top-4 left-4">
                                <span class="{{ $formatBadge }}">{{ $formatLabel }}</span>
                            </div>

                            {{-- Spots --}}
                            @php $spotsLeft = $workshop->spots_remaining ?? 0; @endphp
                            @if($spotsLeft > 0 && $spotsLeft <= 5)
                            <div class="absolute top-4 right-4">
                                <span class="bg-amber-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full">
                                    {{ $spotsLeft }} spots left
                                </span>
                            </div>
                            @elseif($spotsLeft === 0)
                            <div class="absolute top-4 right-4">
                                <span class="bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded-full">Full</span>
                            </div>
                            @endif
                        </div>

                        {{-- Content --}}
                        <div class="p-6 flex flex-col flex-1">
                            <h2 class="font-serif text-lg text-warm-800 dark:text-warm-100 leading-tight mb-3 group-hover:text-terracotta-600 dark:group-hover:text-terracotta-400 transition-colors">
                                <a href="{{ route('workshops.show', $workshop->slug) }}">{{ $workshop->title }}</a>
                            </h2>

                            @if($workshop->description)
                                <p class="text-sm text-warm-500 dark:text-warm-400 line-clamp-2 mb-4 flex-1 leading-relaxed">
                                    {{ Str::limit($workshop->description, 110) }}
                                </p>
                            @endif

                            {{-- Meta --}}
                            <div class="space-y-2 mb-5">
                                {{-- Instructor --}}
                                @if($workshop->instructor)
                                <div class="flex items-center gap-2">
                                    <img src="{{ $workshop->instructor->avatar_url }}"
                                         alt="{{ $workshop->instructor->name }}"
                                         class="w-6 h-6 rounded-full object-cover">
                                    <span class="text-xs text-warm-500 dark:text-warm-400">{{ $workshop->instructor->name }}</span>
                                </div>
                                @endif

                                {{-- Date --}}
                                @if($workshop->start_datetime)
                                <div class="flex items-center gap-2 text-xs text-warm-500 dark:text-warm-400">
                                    <svg class="w-3.5 h-3.5 text-terracotta-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ \Carbon\Carbon::parse($workshop->start_datetime)->format('D, M j · g:i A') }}
                                    @if($workshop->duration_hours)
                                        · {{ $workshop->duration_hours }}h
                                    @endif
                                </div>
                                @endif
                            </div>

                            {{-- Price + CTA --}}
                            <div class="flex items-center justify-between pt-4 border-t border-warm-100 dark:border-warm-700">
                                <div>
                                    @if($workshop->price_regular)
                                        <p class="font-serif text-xl font-bold text-warm-800 dark:text-warm-100">
                                            ₹{{ number_format($workshop->price_regular) }}
                                        </p>
                                        @if($workshop->price_members)
                                            <p class="text-xs text-sage-600 dark:text-sage-400">Members: ₹{{ number_format($workshop->price_members) }}</p>
                                        @endif
                                    @else
                                        <p class="text-sm text-warm-400">Free Event</p>
                                    @endif
                                </div>
                                <a href="{{ route('workshops.show', $workshop->slug) }}"
                                   class="{{ $spotsLeft === 0 ? 'btn-ghost opacity-60' : 'btn-sage' }} text-sm">
                                    {{ $spotsLeft === 0 ? 'Waitlist' : 'Register' }}
                                </a>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ── Private Workshop CTA ─────────────────────────────────────────────── --}}
<section class="section-padding bg-sage-800 text-white relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-0 right-0 w-80 h-80 rounded-full bg-sage-600/30 blur-3xl translate-x-1/3 -translate-y-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-60 h-60 rounded-full bg-sage-400/20 blur-3xl -translate-x-1/3 translate-y-1/3 pointer-events-none"></div>
    </div>
    <div class="container-yoga relative z-10 text-center">
        <p class="section-eyebrow text-sage-300 mb-4">For Groups & Corporates</p>
        <h2 class="font-serif text-3xl md:text-4xl text-white mb-4">
            Host a Private Workshop
        </h2>
        <p class="text-sage-200 max-w-xl mx-auto mb-8 text-lg leading-relaxed">
            Customized workshops for your team, school, community, or event. We come to you — or host at our Rishikesh studio.
        </p>
        <a href="{{ route('contact') }}" class="btn-primary btn-lg inline-flex">
            Inquire Now
        </a>
    </div>
</section>

@endsection
