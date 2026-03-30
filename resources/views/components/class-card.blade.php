@props(['instance'])

@php
    $spotsLeft = $instance->spots_remaining ?? 0;
    $isFull = $spotsLeft <= 0;
    $isLow = $spotsLeft > 0 && $spotsLeft <= 3;
    $classType = $instance->schedule?->classType;
    $levelColors = [
        'beginner'   => 'bg-sage-100 text-sage-700 dark:bg-sage-900/30 dark:text-sage-400',
        'all_levels' => 'bg-warm-100 text-warm-600 dark:bg-warm-700 dark:text-warm-300',
        'intermediate' => 'bg-gold-100 text-gold-700 dark:bg-gold-900/30 dark:text-gold-400',
        'advanced'   => 'bg-terracotta-100 text-terracotta-700 dark:bg-terracotta-900/30 dark:text-terracotta-400',
    ];
    $levelVal = $instance->schedule?->classType?->level instanceof \BackedEnum
        ? $instance->schedule->classType->level->value
        : ($instance->schedule?->classType?->level ?? 'all_levels');
    $levelClass = $levelColors[$levelVal] ?? $levelColors['all_levels'];
@endphp

<div class="card group hover:border-terracotta-200 dark:hover:border-terracotta-800 transition-colors duration-200 h-full flex flex-col">
    <div class="p-4 sm:p-5 flex flex-col h-full">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-3 mb-3">
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-warm-800 dark:text-warm-100 text-sm leading-snug line-clamp-2">
                    {{ $classType?->name ?? 'Yoga Class' }}
                </h3>
                <p class="text-xs text-warm-400 mt-0.5 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ \Carbon\Carbon::parse($instance->start_time)->format('g:i A') }}
                    – {{ \Carbon\Carbon::parse($instance->end_time)->format('g:i A') }}
                </p>
            </div>
            <div class="shrink-0">
                @if($isFull)
                    <span class="badge bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400 text-[10px]">Full</span>
                @elseif($isLow)
                    <span class="badge bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400 text-[10px]">{{ $spotsLeft }} left</span>
                @else
                    <span class="badge bg-sage-100 text-sage-700 dark:bg-sage-900/30 dark:text-sage-400 text-[10px]">Open</span>
                @endif
            </div>
        </div>

        {{-- Instructor --}}
        @if($instance->instructor)
            <div class="flex items-center gap-2 mb-3">
                <img src="{{ $instance->instructor->avatar_url }}"
                     alt="{{ $instance->instructor->name }}"
                     class="w-6 h-6 rounded-full object-cover ring-1 ring-warm-200 dark:ring-warm-600">
                <span class="text-xs text-warm-500 dark:text-warm-400 truncate">{{ $instance->instructor->name }}</span>
            </div>
        @endif

        {{-- Footer --}}
        <div class="flex items-center justify-between mt-auto pt-3 border-t border-warm-100 dark:border-warm-700/60">
            <div class="flex items-center gap-2 text-xs flex-wrap">
                <span class="badge {{ $levelClass }} text-[10px]">
                    {{ ucfirst(str_replace('_', ' ', $levelVal)) }}
                </span>
                @if($classType?->duration_minutes)
                    <span class="text-warm-400">{{ $classType->duration_minutes }} min</span>
                @endif
            </div>

            @if(!$isFull)
                @auth
                    <a href="{{ route('schedule') }}"
                       class="text-xs font-semibold text-terracotta-500 hover:text-terracotta-600 dark:hover:text-terracotta-400
                              transition-colors flex items-center gap-0.5 group/book shrink-0">
                        Book
                        <svg class="w-3.5 h-3.5 transition-transform group-hover/book:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="text-xs font-semibold text-terracotta-500 hover:text-terracotta-600 transition-colors flex items-center gap-0.5 shrink-0">
                        Join free →
                    </a>
                @endauth
            @endif
        </div>
    </div>
</div>
