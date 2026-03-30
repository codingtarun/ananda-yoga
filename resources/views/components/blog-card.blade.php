@props(['post', 'featured' => false])

<article class="card-hover group h-full flex flex-col {{ $featured ? 'lg:flex-row' : '' }}">

    {{-- Image --}}
    <a href="{{ route('blog.show', $post->slug) }}"
       class="{{ $featured ? 'lg:w-5/12 shrink-0' : '' }}">
        <div class="relative overflow-hidden bg-warm-100 dark:bg-warm-700 {{ $featured ? 'h-52 lg:h-full' : 'aspect-[16/9]' }}">
            <img src="https://picsum.photos/seed/{{ $post->id }}/800/450"
                 alt="{{ $post->title }}"
                 loading="lazy"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 absolute inset-0">
            {{-- Category overlay --}}
            @if($post->category)
                <div class="absolute top-3 left-3">
                    <span class="badge-terracotta text-[10px]">{{ $post->category->name }}</span>
                </div>
            @endif
        </div>
    </a>

    {{-- Content --}}
    <div class="{{ $featured ? 'p-6 sm:p-8 flex flex-col justify-center' : 'p-5' }} flex flex-col flex-1">

        <a href="{{ route('blog.show', $post->slug) }}" class="block mb-2.5 group/link">
            <h3 class="font-serif text-{{ $featured ? 'xl lg:text-2xl' : 'base sm:text-lg' }} text-warm-800 dark:text-warm-100
                       font-semibold leading-snug group-hover/link:text-terracotta-600 dark:group-hover/link:text-terracotta-400
                       transition-colors duration-200 line-clamp-2">
                {{ $post->title }}
            </h3>
        </a>

        <p class="text-sm text-warm-500 dark:text-warm-400 line-clamp-2 mb-4 leading-relaxed flex-1">
            {{ $post->excerpt }}
        </p>

        <div class="flex items-center gap-3 text-xs text-warm-400 pt-3 border-t border-warm-100 dark:border-warm-700/60">
            @if($post->author)
                <img src="{{ $post->author->avatar_url }}"
                     alt="{{ $post->author->name }}"
                     class="w-6 h-6 rounded-full object-cover shrink-0">
                <span class="font-medium text-warm-600 dark:text-warm-300 truncate">
                    {{ explode(' ', $post->author->name)[0] }}
                </span>
                <span class="text-warm-300 dark:text-warm-600">·</span>
            @endif
            <span>{{ $post->published_at?->format('M j, Y') }}</span>
            @if($post->reading_time_minutes)
                <span class="text-warm-300 dark:text-warm-600">·</span>
                <span>{{ $post->reading_time_minutes }} min</span>
            @endif
        </div>
    </div>
</article>
