@extends('layouts.app')

@section('title', 'Yoga Video Library — Classes On Demand | Ananda Yoga Studio')
@section('meta_description', 'Access 200+ yoga classes on-demand. Filter by style, level, duration, and instructor. Practice anywhere, anytime with Ananda Yoga Studio.')

@section('content')

{{-- ── Hero Bar ─────────────────────────────────────────────────────────── --}}
<section class="bg-warm-800 dark:bg-warm-900 py-16">
    <div class="container-yoga text-center">
        <p class="section-eyebrow text-terracotta-400 mb-3">On-Demand Library</p>
        <h1 class="font-serif text-4xl md:text-5xl text-white mb-4">Practice <span class="text-terracotta-400 italic">Anytime, Anywhere</span></h1>
        <p class="text-warm-300 text-lg max-w-xl mx-auto">
            Over 200 yoga classes across all styles and levels — available 24/7 to members.
        </p>
        @guest
        <div class="mt-6 flex justify-center gap-4">
            <a href="{{ route('register') }}" class="btn-primary">Get Full Access</a>
            <a href="{{ route('pricing') }}" class="btn-ghost border-white/30 text-white hover:bg-white/10">View Plans</a>
        </div>
        @endguest
    </div>
</section>

{{-- ── Filters + Grid ───────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">

        {{-- Filter Bar --}}
        <div x-data="{
            levelFilter: '{{ request('level', 'all') }}',
            styleFilter: '{{ request('style', 'all') }}',
        }" class="mb-8">

            <div class="bg-white dark:bg-warm-800 rounded-2xl p-4 md:p-5 flex flex-col md:flex-row gap-4 shadow-warm-sm border border-warm-100 dark:border-warm-700">

                {{-- Category Tabs --}}
                @if(isset($categories) && $categories->isNotEmpty())
                <div class="flex-1">
                    <p class="text-xs font-semibold uppercase tracking-widest text-warm-400 mb-2">Category</p>
                    <div class="flex gap-2 flex-wrap">
                        <a href="{{ route('videos.index', array_merge(request()->query(), ['category' => ''])) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all {{ !request('category') ? 'bg-terracotta-500 text-white' : 'bg-warm-100 dark:bg-warm-700 text-warm-600 dark:text-warm-300 hover:bg-warm-200' }}">
                            All
                        </a>
                        @foreach($categories as $cat)
                        <a href="{{ route('videos.index', array_merge(request()->query(), ['category' => $cat->slug])) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all {{ request('category') === $cat->slug ? 'bg-terracotta-500 text-white' : 'bg-warm-100 dark:bg-warm-700 text-warm-600 dark:text-warm-300 hover:bg-warm-200' }}">
                            {{ $cat->name }}
                            @if($cat->videos_count ?? false)
                                <span class="opacity-60">({{ $cat->videos_count }})</span>
                            @endif
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Level Filter --}}
                <div class="md:w-40">
                    <p class="text-xs font-semibold uppercase tracking-widest text-warm-400 mb-2">Level</p>
                    <select x-model="levelFilter"
                            @change="window.location = '{{ route('videos.index') }}?' + new URLSearchParams({...Object.fromEntries(new URLSearchParams(window.location.search)), level: levelFilter}).toString()"
                            class="form-input text-sm py-1.5">
                        <option value="all">All Levels</option>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Results Count --}}
        @if($videos->total() > 0)
        <p class="text-sm text-warm-500 dark:text-warm-400 mb-6">
            Showing {{ $videos->firstItem() }}–{{ $videos->lastItem() }} of {{ $videos->total() }} videos
        </p>
        @endif

        {{-- Videos Grid --}}
        @if($videos->isEmpty())
            <div class="text-center py-20">
                <div class="w-20 h-20 rounded-full bg-warm-100 dark:bg-warm-700 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-warm-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-2xl text-warm-700 dark:text-warm-200 mb-2">No Videos Found</h3>
                <p class="text-warm-500 dark:text-warm-400 mb-4">Try adjusting your filters.</p>
                <a href="{{ route('videos.index') }}" class="btn-secondary">Clear Filters</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($videos as $video)
                @php
                    $levelColors = [
                        'beginner'     => 'badge-sage',
                        'intermediate' => 'badge-gold',
                        'advanced'     => 'badge-terracotta',
                        'all_levels'   => 'badge-warm',
                    ];
                    $levelVal = $video->level instanceof \BackedEnum ? $video->level->value : ($video->level ?? 'all_levels');
                    $levelBadge = $levelColors[$levelVal] ?? 'badge-warm';
                @endphp
                <article class="card-hover group flex flex-col">
                    {{-- Thumbnail --}}
                    <a href="{{ route('videos.show', $video->slug) }}" class="block relative overflow-hidden rounded-t-2xl" style="padding-bottom: 56.25%;">
                        <img src="{{ $video->thumbnail ?? 'https://picsum.photos/seed/' . $video->id . '/640/360' }}"
                             alt="{{ $video->title }}"
                             loading="lazy"
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">

                        {{-- Play overlay --}}
                        <div class="absolute inset-0 bg-warm-900/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-white/90 flex items-center justify-center shadow-lg">
                                <svg class="w-5 h-5 text-terracotta-600 ml-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Duration --}}
                        @if($video->duration_minutes)
                        <div class="absolute bottom-2 right-2 bg-warm-900/80 text-white text-xs font-mono px-2 py-0.5 rounded">
                            {{ floor($video->duration_minutes / 60) > 0 ? floor($video->duration_minutes / 60) . 'h ' : '' }}{{ $video->duration_minutes % 60 }}m
                        </div>
                        @endif

                        {{-- Level --}}
                        <div class="absolute top-2 left-2">
                            <span class="{{ $levelBadge }} text-xs">{{ ucfirst(str_replace('_', ' ', $levelVal)) }}</span>
                        </div>
                    </a>

                    {{-- Info --}}
                    <div class="p-4 flex flex-col flex-1">
                        <a href="{{ route('videos.show', $video->slug) }}" class="block mb-2">
                            <h3 class="font-semibold text-warm-800 dark:text-warm-100 text-sm leading-tight line-clamp-2 group-hover:text-terracotta-600 dark:group-hover:text-terracotta-400 transition-colors">
                                {{ $video->title }}
                            </h3>
                        </a>

                        @if($video->instructor)
                        <div class="flex items-center gap-2 mb-2">
                            <img src="{{ $video->instructor->avatar_url }}"
                                 alt="{{ $video->instructor->name }}"
                                 class="w-5 h-5 rounded-full object-cover">
                            <span class="text-xs text-warm-500 dark:text-warm-400">{{ $video->instructor->name }}</span>
                        </div>
                        @endif

                        <div class="flex items-center gap-3 text-xs text-warm-400 mt-auto pt-2">
                            @if($video->style)
                                <span class="badge-warm text-xs">{{ $video->style }}</span>
                            @endif
                            @if($video->views_count)
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    {{ number_format($video->views_count) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($videos->hasPages())
                <div class="mt-10">
                    {{ $videos->appends(request()->query())->links() }}
                </div>
            @endif
        @endif

        {{-- Membership CTA for guests --}}
        @guest
        <div class="mt-12 card p-8 md:p-12 text-center bg-gradient-to-br from-warm-800 to-warm-700 text-white">
            <p class="text-warm-300 text-sm font-medium uppercase tracking-wider mb-3">Unlimited Access</p>
            <h2 class="font-serif text-3xl text-white mb-4">Unlock the Full Library</h2>
            <p class="text-warm-300 max-w-md mx-auto mb-6 leading-relaxed">
                Members get unlimited access to all {{ $videos->total() }}+ videos, live classes, and new content every week.
            </p>
            <a href="{{ route('pricing') }}" class="btn-primary btn-lg inline-flex">
                View Membership Plans
            </a>
        </div>
        @endguest
    </div>
</div>

@endsection
