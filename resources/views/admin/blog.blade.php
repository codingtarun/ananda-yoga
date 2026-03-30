@extends('layouts.app')

@section('title', 'Manage Blog — Admin | Ananda Yoga Studio')

@section('content')

<div class="bg-warm-50 dark:bg-warm-900 min-h-screen">

    {{-- Admin Header --}}
    <div class="bg-warm-900 border-b border-warm-800">
        <div class="container-yoga py-5">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="text-warm-400 hover:text-warm-200 text-sm flex items-center gap-1 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Dashboard
                    </a>
                    <span class="text-warm-700">/</span>
                    <h1 class="font-semibold text-white text-sm">Blog</h1>
                </div>
                <div class="flex items-center gap-3">
                    <form action="{{ route('admin.blog') }}" method="GET" class="relative">
                        <input type="search"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Search posts..."
                               class="bg-warm-800 border border-warm-700 text-warm-200 placeholder-warm-500 rounded-xl pl-9 pr-4 py-2 text-sm focus:outline-none focus:border-terracotta-500 w-48">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-warm-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </form>
                    <a href="{{ route('blog.index') }}" target="_blank" class="btn-ghost border-white/20 text-warm-300 hover:bg-white/10 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        View Blog
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-yoga py-8">

        {{-- Filters --}}
        <div class="flex flex-wrap gap-3 mb-6">
            <a href="{{ route('admin.blog') }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ !request('status') ? 'bg-terracotta-500 text-white' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700' }}">
                All Posts
            </a>
            <a href="{{ route('admin.blog', ['status' => 'published']) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request('status') === 'published' ? 'bg-sage-600 text-white' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700 hover:border-sage-300' }}">
                Published
            </a>
            <a href="{{ route('admin.blog', ['status' => 'draft']) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request('status') === 'draft' ? 'bg-warm-600 text-white' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700 hover:border-warm-300' }}">
                Drafts
            </a>
        </div>

        {{-- Page Title --}}
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100">Blog Posts</h2>
                <p class="text-warm-400 text-sm mt-1">{{ $posts->total() }} {{ Str::plural('article', $posts->total()) }}</p>
            </div>
        </div>

        {{-- Table --}}
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-warm-50 dark:bg-warm-700">
                        <tr>
                            <th class="py-3.5 px-5 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400">Article</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden md:table-cell">Category</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden lg:table-cell">Author</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden lg:table-cell">Published</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden xl:table-cell">Views</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400">Status</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-warm-100 dark:divide-warm-700">
                        @forelse($posts as $post)
                        <tr class="hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors group">

                            {{-- Article --}}
                            <td class="py-3.5 px-5">
                                <div class="flex items-start gap-3">
                                    <div class="w-14 h-10 rounded-lg overflow-hidden shrink-0 bg-warm-100 dark:bg-warm-600">
                                        <img src="https://picsum.photos/seed/{{ $post->id }}/112/80"
                                             alt="{{ $post->title }}"
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-warm-800 dark:text-warm-100 text-sm line-clamp-2 leading-tight">{{ $post->title }}</p>
                                        @if($post->excerpt)
                                            <p class="text-xs text-warm-400 mt-0.5 line-clamp-1 hidden sm:block">{{ Str::limit($post->excerpt, 60) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Category --}}
                            <td class="py-3.5 px-4 hidden md:table-cell">
                                @if($post->category)
                                    <span class="badge-terracotta text-xs">{{ $post->category->name }}</span>
                                @else
                                    <span class="text-warm-300 dark:text-warm-600 text-xs">Uncategorized</span>
                                @endif
                            </td>

                            {{-- Author --}}
                            <td class="py-3.5 px-4 hidden lg:table-cell">
                                @if($post->author)
                                <div class="flex items-center gap-2">
                                    <img src="{{ $post->author->avatar_url }}"
                                         alt="{{ $post->author->name }}"
                                         class="w-6 h-6 rounded-full object-cover shrink-0">
                                    <span class="text-xs text-warm-600 dark:text-warm-300">{{ $post->author->name }}</span>
                                </div>
                                @else
                                <span class="text-warm-300 dark:text-warm-600 text-xs">—</span>
                                @endif
                            </td>

                            {{-- Published At --}}
                            <td class="py-3.5 px-4 hidden lg:table-cell">
                                @if($post->published_at)
                                    <p class="text-warm-700 dark:text-warm-200 text-xs">{{ $post->published_at->format('M j, Y') }}</p>
                                    <p class="text-warm-400 text-xs">{{ $post->published_at->diffForHumans() }}</p>
                                @else
                                    <span class="text-warm-300 dark:text-warm-600 text-xs italic">Not published</span>
                                @endif
                            </td>

                            {{-- Views --}}
                            <td class="py-3.5 px-4 hidden xl:table-cell">
                                <div class="flex items-center gap-1 text-warm-500 dark:text-warm-400 text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    {{ number_format($post->views_count ?? 0) }}
                                </div>
                            </td>

                            {{-- Status --}}
                            <td class="py-3.5 px-4">
                                @if($post->is_published ?? false)
                                    <span class="inline-flex items-center gap-1.5 bg-sage-100 dark:bg-sage-900/30 text-sage-700 dark:text-sage-300 text-xs font-medium px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sage-500"></span>
                                        Published
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 bg-warm-100 dark:bg-warm-700 text-warm-500 dark:text-warm-400 text-xs font-medium px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-warm-400"></span>
                                        Draft
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    @if($post->slug)
                                    <a href="{{ route('blog.show', $post->slug) }}"
                                       target="_blank"
                                       class="text-warm-400 hover:text-terracotta-500 transition-colors p-1 rounded"
                                       title="View Post">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-16 text-center">
                                <p class="text-warm-400 text-lg mb-1">No posts found</p>
                                @if(request('q'))
                                    <p class="text-warm-300 text-sm">Try a different search term.</p>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($posts->hasPages())
            <div class="mt-6">
                {{ $posts->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

@endsection
