@extends('layouts.app')

@section('title', ($post->title ?? 'Article') . ' — Ananda Yoga Blog')
@section('meta_description', $post->excerpt ?? Str::limit(strip_tags($post->body ?? ''), 160))

@section('content')

{{-- ── Article Hero ─────────────────────────────────────────────────────── --}}
<section class="relative overflow-hidden bg-warm-800">
    {{-- Cover Image --}}
    <div class="absolute inset-0">
        <img src="https://picsum.photos/seed/{{ $post->id }}/1920/600"
             alt="{{ $post->title }}"
             class="w-full h-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-b from-warm-900/60 via-warm-900/70 to-warm-900/90"></div>
    </div>

    <div class="container-yoga relative z-10 py-24 max-w-4xl">

        {{-- Category + Reading time --}}
        <div class="flex flex-wrap items-center gap-3 mb-6">
            @if($post->category)
                <span class="badge-terracotta">{{ $post->category->name }}</span>
            @endif
            @if($post->reading_time_minutes)
                <span class="flex items-center gap-1 text-warm-300 text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $post->reading_time_minutes }} min read
                </span>
            @endif
            @if($post->views_count)
                <span class="flex items-center gap-1 text-warm-300 text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    {{ number_format($post->views_count) }} views
                </span>
            @endif
        </div>

        {{-- Title --}}
        <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl text-white leading-tight mb-6">
            {{ $post->title }}
        </h1>

        @if($post->excerpt)
            <p class="text-warm-200 text-lg leading-relaxed mb-8 max-w-2xl">{{ $post->excerpt }}</p>
        @endif

        {{-- Author + Date --}}
        @if($post->author)
        <div class="flex items-center gap-3">
            <img src="{{ $post->author->avatar_url }}"
                 alt="{{ $post->author->name }}"
                 class="w-12 h-12 rounded-full object-cover ring-2 ring-white/20">
            <div>
                <p class="font-semibold text-white">{{ $post->author->name }}</p>
                <p class="text-warm-400 text-sm">
                    {{ $post->published_at?->format('F j, Y') }}
                </p>
            </div>
        </div>
        @endif
    </div>

    <div class="absolute bottom-0 left-0 right-0 h-12 bg-gradient-to-t from-warm-50 dark:from-warm-900 to-transparent"></div>
</section>

{{-- ── Article Body ─────────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="flex flex-col lg:flex-row gap-12">

            {{-- Article --}}
            <article class="flex-1 min-w-0 max-w-3xl mx-auto lg:mx-0">

                {{-- Back Link --}}
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm text-warm-500 dark:text-warm-400 hover:text-terracotta-500 transition-colors mb-8">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Blog
                </a>

                {{-- Article Content --}}
                <div class="bg-white dark:bg-warm-800 rounded-3xl shadow-warm-sm p-8 md:p-12 mb-10">
                    <div class="prose prose-warm prose-lg dark:prose-invert max-w-none
                                prose-headings:font-serif prose-headings:text-warm-800 dark:prose-headings:text-warm-100
                                prose-p:text-warm-600 dark:prose-p:text-warm-300 prose-p:leading-relaxed
                                prose-a:text-terracotta-600 dark:prose-a:text-terracotta-400 prose-a:no-underline hover:prose-a:underline
                                prose-strong:text-warm-800 dark:prose-strong:text-warm-100
                                prose-blockquote:border-terracotta-400 prose-blockquote:text-warm-500
                                prose-img:rounded-2xl">
                        {!! $post->body !!}
                    </div>
                </div>

                {{-- Tags / Share --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-12 p-6 bg-white dark:bg-warm-800 rounded-2xl border border-warm-100 dark:border-warm-700">
                    {{-- Share --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-warm-400 mb-3">Share this article</p>
                        <div class="flex items-center gap-3">
                            {{-- Twitter/X --}}
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(request()->url()) }}"
                               target="_blank" rel="noopener noreferrer"
                               class="w-9 h-9 rounded-xl bg-warm-100 dark:bg-warm-700 flex items-center justify-center text-warm-600 dark:text-warm-300 hover:bg-terracotta-50 dark:hover:bg-terracotta-900/30 hover:text-terracotta-600 transition-all">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </a>

                            {{-- WhatsApp --}}
                            <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . request()->url()) }}"
                               target="_blank" rel="noopener noreferrer"
                               class="w-9 h-9 rounded-xl bg-warm-100 dark:bg-warm-700 flex items-center justify-center text-warm-600 dark:text-warm-300 hover:bg-green-50 hover:text-green-600 transition-all">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                            </a>

                            {{-- Copy Link --}}
                            <button x-data="{ copied: false }"
                                    @click="navigator.clipboard.writeText('{{ request()->url() }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="w-9 h-9 rounded-xl bg-warm-100 dark:bg-warm-700 flex items-center justify-center text-warm-600 dark:text-warm-300 hover:bg-sage-50 dark:hover:bg-sage-900/30 hover:text-sage-600 transition-all relative"
                                    :title="copied ? 'Copied!' : 'Copy link'">
                                <svg x-show="!copied" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <svg x-show="copied" x-cloak class="w-4 h-4 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Published Date --}}
                    @if($post->published_at)
                    <div class="text-right">
                        <p class="text-xs text-warm-400">Published</p>
                        <p class="text-sm font-medium text-warm-600 dark:text-warm-300">{{ $post->published_at->format('M j, Y') }}</p>
                    </div>
                    @endif
                </div>

                {{-- Author Bio Card --}}
                @if($post->author)
                <div class="card p-6 mb-12 flex items-start gap-5">
                    <img src="{{ $post->author->avatar_url }}"
                         alt="{{ $post->author->name }}"
                         class="w-16 h-16 rounded-2xl object-cover shrink-0">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-warm-400 mb-1">Written by</p>
                        <h3 class="font-serif text-lg text-warm-800 dark:text-warm-100 mb-2">{{ $post->author->name }}</h3>
                        <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">
                            {{ $post->author->instructorProfile?->bio_short ?? 'A dedicated member of the Ananda Yoga faculty, sharing insights from years of practice and teaching.' }}
                        </p>
                        @if($post->author->slug)
                        <a href="{{ route('instructors.show', $post->author->slug) }}" class="text-sm text-terracotta-500 hover:text-terracotta-600 font-medium mt-2 inline-block transition-colors">
                            View Profile →
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Related Posts --}}
                @if(isset($related) && $related->isNotEmpty())
                <div>
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-6 flex items-center gap-3">
                        <span class="w-8 h-px bg-terracotta-400"></span>
                        You Might Also Like
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($related as $relPost)
                            <x-blog-card :post="$relPost" />
                        @endforeach
                    </div>
                </div>
                @endif
            </article>

            {{-- Sticky Sidebar --}}
            <aside class="hidden xl:block w-64 shrink-0">
                <div class="sticky top-24 space-y-6">
                    <div class="card p-6 bg-gradient-to-br from-terracotta-50 to-warm-100 dark:from-warm-700 dark:to-warm-700">
                        <p class="text-xs font-semibold uppercase tracking-widest text-warm-400 mb-4">Explore More</p>
                        <a href="{{ route('blog.index') }}" class="btn-primary w-full text-center block mb-3 text-sm">
                            All Articles
                        </a>
                        <a href="{{ route('schedule') }}" class="btn-secondary w-full text-center block text-sm">
                            View Classes
                        </a>
                    </div>

                    @if($post->category)
                    <div class="card p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-warm-400 mb-3">Category</p>
                        <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}"
                           class="inline-flex items-center gap-2 text-terracotta-600 dark:text-terracotta-400 font-medium hover:text-terracotta-700 transition-colors">
                            <span class="badge-terracotta">{{ $post->category->name }}</span>
                        </a>
                    </div>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</div>

@endsection
