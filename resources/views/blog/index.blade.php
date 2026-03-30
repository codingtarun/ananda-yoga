@extends('layouts.app')

@section('title', 'Yoga Blog — Insights, Guides & Inspiration | Ananda Yoga Studio')
@section('meta_description', 'Explore our yoga blog for practice guides, philosophy, wellness tips, and stories from the mat. Authentic teachings for every level.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative overflow-hidden bg-warm-800 py-24">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1593811167562-9cef47bfc4d7?w=1920&q=80"
             alt="Yoga blog"
             class="w-full h-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-br from-warm-900/80 to-warm-800/60"></div>
    </div>
    <div class="container-yoga relative z-10 text-center">
        <p class="section-eyebrow text-terracotta-400 mb-4">The Ananda Blog</p>
        <h1 class="font-serif text-5xl md:text-6xl text-white leading-tight mb-5">
            Words from the <span class="text-terracotta-400 italic">Mat</span>
        </h1>
        <p class="text-warm-200 text-xl max-w-2xl mx-auto leading-relaxed mb-8">
            Practice guides, philosophy, wellness wisdom, and stories of transformation — curated for every stage of your yoga journey.
        </p>

        {{-- Search --}}
        <form action="{{ route('blog.index') }}" method="GET" class="max-w-lg mx-auto">
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-warm-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="search"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Search articles, poses, guides..."
                       class="w-full bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-warm-400 rounded-2xl pl-12 pr-4 py-4 focus:outline-none focus:ring-2 focus:ring-terracotta-400 focus:border-transparent transition-all">
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 btn-primary text-sm px-4 py-2">
                    Search
                </button>
            </div>
        </form>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-12 bg-gradient-to-t from-warm-50 dark:from-warm-900 to-transparent"></div>
</section>

{{-- ── Main Content ─────────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="flex flex-col lg:flex-row gap-10">

            {{-- ── Articles Column ──────────────────────────────────────── --}}
            <main class="flex-1 min-w-0">

                {{-- Category Tabs --}}
                @if(isset($categories) && $categories->isNotEmpty())
                <div class="flex gap-2 flex-wrap mb-8 -mx-1">
                    <a href="{{ route('blog.index') }}"
                       class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 mx-1
                              {{ !request('category') ? 'bg-terracotta-500 text-white shadow-md' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700 hover:border-terracotta-300 dark:hover:border-terracotta-600' }}">
                        All Articles
                    </a>
                    @foreach($categories as $category)
                    <a href="{{ route('blog.index', ['category' => $category->slug]) }}"
                       class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 mx-1
                              {{ request('category') === $category->slug ? 'bg-terracotta-500 text-white shadow-md' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700 hover:border-terracotta-300 dark:hover:border-terracotta-600' }}">
                        {{ $category->name }}
                        @if($category->posts_count)
                            <span class="ml-1 opacity-60 text-xs">({{ $category->posts_count }})</span>
                        @endif
                    </a>
                    @endforeach
                </div>
                @endif

                {{-- Featured Post --}}
                @if(isset($featuredPost) && $featuredPost && !request('q') && !request('category'))
                <div class="mb-8">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-6 h-px bg-terracotta-400"></span>
                        <span class="text-xs font-semibold uppercase tracking-widest text-terracotta-500">Featured</span>
                    </div>
                    <x-blog-card :post="$featuredPost" :featured="true" />
                </div>
                @endif

                {{-- Search Results Header --}}
                @if(request('q'))
                <div class="mb-6 p-4 bg-white dark:bg-warm-800 rounded-2xl border border-warm-100 dark:border-warm-700">
                    <p class="text-warm-600 dark:text-warm-300">
                        Search results for <span class="font-semibold text-terracotta-600 dark:text-terracotta-400">"{{ request('q') }}"</span>
                        — {{ $posts->total() }} {{ Str::plural('article', $posts->total()) }} found
                    </p>
                </div>
                @endif

                {{-- Articles Grid --}}
                @if($posts->isEmpty())
                    <div class="text-center py-20">
                        <div class="w-20 h-20 rounded-full bg-warm-100 dark:bg-warm-700 flex items-center justify-center mx-auto mb-5">
                            <svg class="w-10 h-10 text-warm-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="font-serif text-2xl text-warm-700 dark:text-warm-200 mb-2">No Articles Found</h3>
                        <p class="text-warm-500 dark:text-warm-400 mb-6">{{ request('q') ? 'Try a different search term.' : 'Check back soon for new content.' }}</p>
                        @if(request('q') || request('category'))
                            <a href="{{ route('blog.index') }}" class="btn-secondary">View All Articles</a>
                        @endif
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($posts as $post)
                            <x-blog-card :post="$post" />
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    @if($posts->hasPages())
                        <div class="mt-10">
                            {{ $posts->appends(request()->query())->links() }}
                        </div>
                    @endif
                @endif
            </main>

            {{-- ── Sidebar ───────────────────────────────────────────────── --}}
            <aside class="lg:w-72 xl:w-80 shrink-0 space-y-6">

                {{-- Categories --}}
                @if(isset($categories) && $categories->isNotEmpty())
                <div class="card p-6">
                    <h3 class="font-serif text-lg text-warm-800 dark:text-warm-100 mb-4">Topics</h3>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('blog.index') }}"
                               class="flex items-center justify-between py-2 px-3 rounded-xl text-sm transition-colors
                                      {{ !request('category') ? 'bg-terracotta-50 dark:bg-terracotta-900/20 text-terracotta-600 dark:text-terracotta-400 font-medium' : 'text-warm-600 dark:text-warm-300 hover:bg-warm-50 dark:hover:bg-warm-700' }}">
                                <span>All Articles</span>
                                <span class="text-xs text-warm-400">{{ $posts->total() }}</span>
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('blog.index', ['category' => $category->slug]) }}"
                               class="flex items-center justify-between py-2 px-3 rounded-xl text-sm transition-colors
                                      {{ request('category') === $category->slug ? 'bg-terracotta-50 dark:bg-terracotta-900/20 text-terracotta-600 dark:text-terracotta-400 font-medium' : 'text-warm-600 dark:text-warm-300 hover:bg-warm-50 dark:hover:bg-warm-700' }}">
                                <span>{{ $category->name }}</span>
                                @if($category->posts_count)
                                    <span class="text-xs text-warm-400 bg-warm-100 dark:bg-warm-700 px-2 py-0.5 rounded-full">{{ $category->posts_count }}</span>
                                @endif
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Newsletter CTA --}}
                <div class="card p-6 bg-gradient-to-br from-terracotta-50 to-warm-100 dark:from-warm-700 dark:to-warm-700">
                    <div class="text-2xl mb-3">🌿</div>
                    <h3 class="font-serif text-lg text-warm-800 dark:text-warm-100 mb-2">Weekly Wisdom</h3>
                    <p class="text-sm text-warm-500 dark:text-warm-400 mb-4 leading-relaxed">
                        Receive curated yoga insights, pose guides, and inspiration every Sunday.
                    </p>
                    <form action="#" method="POST" class="space-y-3">
                        @csrf
                        <input type="email"
                               name="email"
                               placeholder="your@email.com"
                               class="form-input text-sm"
                               required>
                        <button type="submit" class="btn-primary w-full text-sm">
                            Subscribe — It's Free
                        </button>
                    </form>
                    <p class="text-xs text-warm-400 mt-3 text-center">No spam, unsubscribe anytime.</p>
                </div>
            </aside>
        </div>
    </div>
</div>

@endsection
