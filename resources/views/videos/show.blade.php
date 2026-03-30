@extends('layouts.app')

@section('title', ($video->title ?? 'Video') . ' — Ananda Yoga Studio')
@section('meta_description', Str::limit($video->description ?? 'Watch this yoga class on-demand at Ananda Yoga Studio.', 160))

@section('content')

@php
    $levelColors = [
        'beginner'     => 'badge-sage',
        'intermediate' => 'badge-gold',
        'advanced'     => 'badge-terracotta',
        'all_levels'   => 'badge-warm',
    ];
    $levelVal   = $video->level instanceof \BackedEnum ? $video->level->value : ($video->level ?? 'all_levels');
    $levelBadge = $levelColors[$levelVal] ?? 'badge-warm';
@endphp

{{-- ── Video Player Area ────────────────────────────────────────────────── --}}
<div class="bg-warm-900">
    <div class="container-yoga max-w-6xl py-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-warm-400 text-sm mb-4">
            <a href="{{ route('videos.index') }}" class="hover:text-terracotta-400 transition-colors">Videos</a>
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-warm-300 truncate max-w-xs">{{ $video->title }}</span>
        </div>

        {{-- Player --}}
        <div class="relative bg-black rounded-2xl overflow-hidden shadow-2xl" style="padding-bottom: 56.25%;">
            @auth
                @if($video->youtube_id)
                    <iframe class="absolute inset-0 w-full h-full"
                            src="https://www.youtube.com/embed/{{ $video->youtube_id }}?rel=0&modestbranding=1"
                            title="{{ $video->title }}"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                @elseif($video->vimeo_id)
                    <iframe class="absolute inset-0 w-full h-full"
                            src="https://player.vimeo.com/video/{{ $video->vimeo_id }}?byline=0&portrait=0"
                            title="{{ $video->title }}"
                            frameborder="0"
                            allow="autoplay; fullscreen; picture-in-picture"
                            allowfullscreen></iframe>
                @elseif($video->video_url)
                    <video class="absolute inset-0 w-full h-full" controls poster="{{ $video->thumbnail ?? 'https://picsum.photos/seed/' . $video->id . '/1280/720' }}">
                        <source src="{{ $video->video_url }}" type="video/mp4">
                    </video>
                @else
                    {{-- Placeholder Player --}}
                    <div class="absolute inset-0 flex flex-col items-center justify-center bg-warm-800">
                        <img src="{{ $video->thumbnail ?? 'https://picsum.photos/seed/' . $video->id . '/1280/720' }}"
                             alt="{{ $video->title }}"
                             class="absolute inset-0 w-full h-full object-cover opacity-40">
                        <div class="relative z-10 text-center">
                            <div class="w-20 h-20 rounded-full bg-terracotta-500/90 flex items-center justify-center mx-auto mb-4 shadow-xl cursor-pointer hover:scale-105 transition-transform">
                                <svg class="w-8 h-8 text-white ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                </svg>
                            </div>
                            <p class="text-white font-semibold">Video Player</p>
                            <p class="text-warm-400 text-sm">{{ $video->duration_minutes ?? 60 }} minutes</p>
                        </div>
                    </div>
                @endif
            @else
                {{-- Gate: not authenticated --}}
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <img src="{{ $video->thumbnail ?? 'https://picsum.photos/seed/' . $video->id . '/1280/720' }}"
                         alt="{{ $video->title }}"
                         class="absolute inset-0 w-full h-full object-cover opacity-30">
                    <div class="absolute inset-0 backdrop-blur-sm bg-warm-900/70"></div>
                    <div class="relative z-10 text-center p-8">
                        <div class="w-16 h-16 rounded-full bg-terracotta-100/20 border-2 border-terracotta-400/50 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-terracotta-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <h3 class="font-serif text-2xl text-white mb-2">Members Only</h3>
                        <p class="text-warm-300 mb-6 text-sm max-w-sm mx-auto">Access this and 200+ more classes with an Ananda membership.</p>
                        <div class="flex flex-wrap justify-center gap-3">
                            <a href="{{ route('register') }}" class="btn-primary">Join Now</a>
                            <a href="{{ route('login') }}" class="btn-ghost border-white/30 text-white hover:bg-white/10 text-sm">Log In</a>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</div>

{{-- ── Video Details + Related ──────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Main Info --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Title + Meta --}}
                <div>
                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="{{ $levelBadge }}">{{ ucfirst(str_replace("_", " ", $levelVal)) }}</span>
                        @if($video->style)
                            <span class="badge-warm">{{ $video->style }}</span>
                        @endif
                        @if($video->category)
                            <span class="badge-terracotta">{{ $video->category->name }}</span>
                        @endif
                    </div>

                    <h1 class="font-serif text-3xl md:text-4xl text-warm-800 dark:text-warm-100 leading-tight mb-4">
                        {{ $video->title }}
                    </h1>

                    {{-- Meta row --}}
                    <div class="flex flex-wrap items-center gap-5 text-sm text-warm-500 dark:text-warm-400">
                        @if($video->instructor)
                        <div class="flex items-center gap-2">
                            <img src="{{ $video->instructor->avatar_url }}"
                                 alt="{{ $video->instructor->name }}"
                                 class="w-7 h-7 rounded-full object-cover">
                            <span class="font-medium text-warm-700 dark:text-warm-200">{{ $video->instructor->name }}</span>
                        </div>
                        @endif
                        @if($video->duration_minutes)
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-terracotta-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $video->duration_minutes }} minutes
                        </span>
                        @endif
                        @if($video->views_count)
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            {{ number_format($video->views_count) }} views
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Description --}}
                @if($video->description)
                <div class="card p-6">
                    <h2 class="font-semibold text-warm-700 dark:text-warm-200 mb-3 text-sm uppercase tracking-wider">About This Class</h2>
                    <p class="text-warm-600 dark:text-warm-300 leading-relaxed">
                        {{ $video->description }}
                    </p>
                </div>
                @endif

                {{-- Related Videos --}}
                @if(isset($related) && $related->isNotEmpty())
                <div>
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-terracotta-400"></span>
                        Related Classes
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($related as $rel)
                        <article class="card-hover group flex gap-3 p-3">
                            <a href="{{ route('videos.show', $rel->slug) }}" class="shrink-0 relative rounded-xl overflow-hidden w-28" style="padding-bottom: 0;">
                                <img src="{{ $rel->thumbnail ?? 'https://picsum.photos/seed/' . $rel->id . '/320/180' }}"
                                     alt="{{ $rel->title }}"
                                     class="w-28 h-16 object-cover rounded-xl transition-transform duration-300 group-hover:scale-105">
                                @if($rel->duration_minutes)
                                <span class="absolute bottom-1 right-1 bg-warm-900/80 text-white text-xs px-1.5 py-0.5 rounded font-mono">
                                    {{ $rel->duration_minutes }}m
                                </span>
                                @endif
                            </a>
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('videos.show', $rel->slug) }}" class="block">
                                    <h3 class="text-sm font-semibold text-warm-800 dark:text-warm-100 line-clamp-2 leading-tight group-hover:text-terracotta-500 transition-colors">
                                        {{ $rel->title }}
                                    </h3>
                                </a>
                                @if($rel->instructor)
                                <p class="text-xs text-warm-400 mt-1">{{ $rel->instructor->name }}</p>
                                @endif
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-5">
                {{-- Instructor card --}}
                @if($video->instructor)
                <div class="card p-5 flex items-start gap-4">
                    <img src="{{ $video->instructor->avatar_url }}"
                         alt="{{ $video->instructor->name }}"
                         class="w-14 h-14 rounded-xl object-cover shrink-0">
                    <div>
                        <p class="text-xs text-warm-400 mb-1">Instructor</p>
                        <h3 class="font-semibold text-warm-800 dark:text-warm-100">{{ $video->instructor->name }}</h3>
                        @if($video->instructor->slug)
                        <a href="{{ route('instructors.show', $video->instructor->slug) }}" class="text-xs text-terracotta-500 hover:text-terracotta-600 mt-1 inline-block">
                            View Profile →
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                <a href="{{ route('videos.index') }}" class="flex items-center gap-2 text-sm text-warm-500 dark:text-warm-400 hover:text-terracotta-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Video Library
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
