@props(['testimonial'])

<div class="card p-5 sm:p-6 flex flex-col gap-4 h-full relative overflow-hidden group hover:border-terracotta-100 dark:hover:border-terracotta-900/40 transition-colors duration-300">

    {{-- Decorative quote --}}
    <div class="absolute top-3 right-4 text-6xl font-serif text-warm-100 dark:text-warm-700 leading-none select-none pointer-events-none">
        "
    </div>

    {{-- Stars --}}
    <div class="flex items-center gap-0.5">
        @for($i = 0; $i < 5; $i++)
            <svg class="w-3.5 h-3.5 {{ $i < ($testimonial->rating ?? 5) ? 'text-gold-500' : 'text-warm-200 dark:text-warm-700' }}"
                 fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
        @endfor
    </div>

    {{-- Quote --}}
    <blockquote class="flex-1 relative z-10">
        <p class="text-warm-600 dark:text-warm-400 text-sm leading-relaxed">
            "{{ $testimonial->content }}"
        </p>
    </blockquote>

    {{-- Author --}}
    <div class="flex items-center gap-3 pt-3 border-t border-warm-100 dark:border-warm-700/60">
        <div class="w-10 h-10 rounded-full bg-terracotta-100 dark:bg-terracotta-900/30 flex items-center justify-center shrink-0 overflow-hidden">
            @if(!empty($testimonial->photo))
                <img src="{{ $testimonial->photo }}" alt="{{ $testimonial->name }}" class="w-full h-full object-cover">
            @else
                <span class="text-sm font-bold text-terracotta-600 dark:text-terracotta-400">
                    {{ strtoupper(substr($testimonial->name ?? 'A', 0, 1)) }}
                </span>
            @endif
        </div>
        <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold text-warm-700 dark:text-warm-200 truncate">{{ $testimonial->name }}</p>
            <p class="text-xs text-warm-400 truncate leading-snug mt-0.5">
                {{ collect([$testimonial->location, $testimonial->occupation])->filter()->join(' · ') }}
            </p>
        </div>
        @if($testimonial->program_type)
            <span class="badge-terracotta text-[10px] shrink-0">
                {{ ucfirst(str_replace('_', ' ', $testimonial->program_type)) }}
            </span>
        @endif
    </div>
</div>
