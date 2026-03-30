@props(['instructor'])

<div class="card-hover group h-full">
    <a href="{{ route('instructors.show', $instructor->slug) }}" class="block h-full">
        {{-- Photo --}}
        <div class="relative overflow-hidden bg-warm-100 dark:bg-warm-700" style="padding-bottom: 100%;">
            <img src="{{ $instructor->avatar_url }}"
                 alt="{{ $instructor->name }}"
                 loading="lazy"
                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            {{-- Gradient overlay on hover --}}
            <div class="absolute inset-0 bg-gradient-to-t from-warm-900/70 via-warm-900/10 to-transparent
                        opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            {{-- Private sessions badge --}}
            @if($instructor->instructorProfile?->offers_private_sessions)
                <div class="absolute top-3 right-3 bg-sage-500 text-white text-[10px] font-bold px-2 py-1 rounded-full leading-none">
                    1-on-1
                </div>
            @endif
        </div>

        {{-- Info --}}
        <div class="p-4 sm:p-5">
            <h3 class="font-serif text-base sm:text-lg text-warm-800 dark:text-warm-100 font-semibold mb-1 leading-tight">
                {{ $instructor->name }}
            </h3>

            @if($instructor->instructorProfile?->specializations)
                <p class="text-xs sm:text-sm text-terracotta-500 font-medium mb-2 line-clamp-1">
                    {{ collect($instructor->instructorProfile->specializations)->take(2)->join(' · ') }}
                </p>
            @endif

            <p class="text-xs text-warm-500 dark:text-warm-400 line-clamp-2 mb-3 leading-relaxed">
                {{ $instructor->instructorProfile?->bio_short ?? Str::limit($instructor->instructorProfile?->bio ?? '', 80) }}
            </p>

            <div class="flex items-center gap-3 text-xs text-warm-400">
                @if($instructor->instructorProfile?->years_experience)
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-warm-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $instructor->instructorProfile->years_experience }} yrs
                    </span>
                @endif
                @if($instructor->city)
                    <span class="flex items-center gap-1 truncate">
                        <svg class="w-3.5 h-3.5 text-warm-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        {{ $instructor->city }}
                    </span>
                @endif
            </div>
        </div>
    </a>
</div>
