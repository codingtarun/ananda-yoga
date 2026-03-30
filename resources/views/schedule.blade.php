@extends('layouts.app')

@section('title', 'Class Schedule — Ananda Yoga Studio')
@section('meta_description', 'View our weekly yoga class schedule. Book classes with expert instructors in-studio or online. All levels welcome at Ananda Yoga Studio.')

@section('content')

{{-- ── Hero Bar ─────────────────────────────────────────────────────────── --}}
<section class="bg-warm-800 dark:bg-warm-900 py-12">
    <div class="container-yoga">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
            <div>
                <p class="section-eyebrow text-terracotta-400 mb-2">Weekly Schedule</p>
                <h1 class="font-serif text-4xl text-white">Find Your Class</h1>
            </div>

            {{-- Week nav --}}
            <div class="flex items-center gap-3">
                @if(isset($weekStart))
                <a href="{{ route('schedule', ['week' => $weekStart->copy()->subWeek()->format('Y-m-d')]) }}"
                   class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="text-center px-3">
                    <p class="text-white font-semibold text-sm">
                        {{ $weekStart->format('M j') }} – {{ $weekEnd->format('M j, Y') }}
                    </p>
                    @if($weekStart->isCurrentWeek())
                        <p class="text-terracotta-400 text-xs">This Week</p>
                    @endif
                </div>
                <a href="{{ route('schedule', ['week' => $weekStart->copy()->addWeek()->format('Y-m-d')]) }}"
                   class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
                @endif

                <a href="{{ route('schedule') }}" class="btn-ghost border-white/30 text-white hover:bg-white/10 text-sm">
                    Today
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ── Main Schedule ────────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">

        {{-- Filter by Class Type --}}
        @if(isset($classTypes) && $classTypes->isNotEmpty())
        <div class="flex gap-2 flex-wrap mb-8 pb-5 border-b border-warm-200 dark:border-warm-700">
            <a href="{{ route('schedule', ['week' => request('week')]) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-all
                      {{ !request('type') ? 'bg-terracotta-500 text-white' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700 hover:border-terracotta-300' }}">
                All Classes
            </a>
            @foreach($classTypes as $type)
            <a href="{{ route('schedule', ['week' => request('week'), 'type' => $type->slug]) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-all
                      {{ request('type') === $type->slug ? 'bg-terracotta-500 text-white' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700 hover:border-terracotta-300' }}">
                {{ $type->name }}
            </a>
            @endforeach
        </div>
        @endif

        {{-- ── Desktop: Weekly Calendar Grid ──────────────────────────── --}}
        <div class="hidden md:block">
            @if(isset($days) && $days->isNotEmpty())
            <div class="grid gap-4" style="grid-template-columns: repeat({{ min($days->count(), 7) }}, 1fr);">

                {{-- Day Headers --}}
                @foreach($days as $day)
                <div class="text-center">
                    <p class="text-xs font-semibold uppercase tracking-widest text-warm-400 mb-1">{{ $day->format('D') }}</p>
                    <div class="w-9 h-9 rounded-full flex items-center justify-center mx-auto font-serif text-lg
                        {{ $day->isToday() ? 'bg-terracotta-500 text-white' : 'text-warm-700 dark:text-warm-200' }}">
                        {{ $day->format('j') }}
                    </div>
                </div>
                @endforeach

                {{-- Classes per Day --}}
                @foreach($days as $day)
                @php $dayKey = $day->format('Y-m-d'); $dayInstances = $instances[$dayKey] ?? collect(); @endphp
                <div class="space-y-2 min-h-[200px]">
                    @if($dayInstances->isEmpty())
                        <div class="text-center py-8 text-warm-300 dark:text-warm-600 text-xs">No classes</div>
                    @else
                        @foreach($dayInstances as $instance)
                        @php $spotsLeft = $instance->spots_remaining ?? 0; @endphp
                        <div class="bg-white dark:bg-warm-800 rounded-xl p-3 border border-warm-100 dark:border-warm-700 shadow-warm-sm hover:shadow-warm-md transition-shadow cursor-pointer group">
                            <div class="flex items-start justify-between gap-1 mb-1.5">
                                <h3 class="text-xs font-semibold text-warm-800 dark:text-warm-100 leading-tight line-clamp-2">
                                    {{ $instance->schedule?->classType?->name ?? 'Yoga Class' }}
                                </h3>
                                @if($spotsLeft === 0)
                                    <span class="text-xs bg-red-100 text-red-600 px-1.5 py-0.5 rounded font-medium shrink-0">Full</span>
                                @elseif($spotsLeft <= 3)
                                    <span class="text-xs bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded font-medium shrink-0">{{ $spotsLeft }}</span>
                                @else
                                    <span class="w-2 h-2 rounded-full bg-sage-400 shrink-0 mt-1"></span>
                                @endif
                            </div>

                            <p class="text-xs text-warm-400 mb-2">
                                {{ \Carbon\Carbon::parse($instance->start_time)->format('g:i') }}–{{ \Carbon\Carbon::parse($instance->end_time)->format('g:i A') }}
                            </p>

                            @if($instance->instructor)
                            <div class="flex items-center gap-1.5 mb-2">
                                <img src="{{ $instance->instructor->avatar_url }}"
                                     alt="{{ $instance->instructor->name }}"
                                     class="w-4 h-4 rounded-full object-cover">
                                <span class="text-xs text-warm-500 dark:text-warm-400 truncate">{{ $instance->instructor->name }}</span>
                            </div>
                            @endif

                            @if($instance->schedule?->classType?->level)
                                <span class="badge-warm text-xs">
                                    {{ ucfirst(str_replace('_', ' ', $instance->schedule->classType->level instanceof \BackedEnum ? $instance->schedule->classType->level->value : $instance->schedule->classType->level)) }}
                                </span>
                            @endif

                            @auth
                                @if($spotsLeft > 0)
                                <a href="{{ route('schedule') }}"
                                   class="mt-2 text-xs font-semibold text-terracotta-500 hover:text-terracotta-600 transition-colors block">
                                    Book →
                                </a>
                                @endif
                            @else
                                <a href="{{ route('register') }}" class="mt-2 text-xs font-semibold text-terracotta-500 hover:text-terracotta-600 transition-colors block">
                                    Join →
                                </a>
                            @endauth
                        </div>
                        @endforeach
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- ── Mobile: Day Tabs + Vertical List ────────────────────────── --}}
        <div class="md:hidden" x-data="{ activeDay: '{{ now()->format('Y-m-d') }}' }">

            {{-- Day Selector Tabs --}}
            @if(isset($days))
            <div class="flex gap-2 overflow-x-auto pb-3 mb-6 -mx-4 px-4">
                @foreach($days as $day)
                @php $dKey = $day->format('Y-m-d'); @endphp
                <button @click="activeDay = '{{ $dKey }}'"
                        :class="activeDay === '{{ $dKey }}' ? 'bg-terracotta-500 text-white' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700'"
                        class="flex flex-col items-center px-4 py-2.5 rounded-2xl text-center whitespace-nowrap shrink-0 transition-all min-w-[64px]">
                    <span class="text-xs font-semibold uppercase">{{ $day->format('D') }}</span>
                    <span class="font-serif text-xl font-bold leading-tight">{{ $day->format('j') }}</span>
                    @if($day->isToday())
                        <span class="text-xs mt-0.5 opacity-70">Today</span>
                    @endif
                </button>
                @endforeach
            </div>

            {{-- Classes for active day --}}
            @foreach($days as $day)
            @php $dKey = $day->format('Y-m-d'); $dayInstances = $instances[$dKey] ?? collect(); @endphp
            <div x-show="activeDay === '{{ $dKey }}'" x-cloak class="space-y-3">
                @if($dayInstances->isEmpty())
                    <div class="text-center py-12">
                        <p class="text-warm-400 dark:text-warm-500">No classes on {{ $day->format('l') }}</p>
                        <p class="text-sm text-warm-300 dark:text-warm-600 mt-1">Check another day or view the full week on desktop.</p>
                    </div>
                @else
                    @foreach($dayInstances as $instance)
                        <x-class-card :instance="$instance" />
                    @endforeach
                @endif
            </div>
            @endforeach
            @endif
        </div>

        {{-- Empty State --}}
        @if(empty($instances))
        <div class="text-center py-20">
            <div class="w-20 h-20 rounded-full bg-warm-100 dark:bg-warm-700 flex items-center justify-center mx-auto mb-5">
                <svg class="w-10 h-10 text-warm-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="font-serif text-2xl text-warm-700 dark:text-warm-200 mb-2">No Classes This Week</h3>
            <p class="text-warm-500 dark:text-warm-400 mb-6">Try the previous week or contact us to schedule a class.</p>
            <a href="{{ route('schedule') }}" class="btn-primary inline-flex">Current Week</a>
        </div>
        @endif

        {{-- Legend --}}
        <div class="mt-10 pt-6 border-t border-warm-200 dark:border-warm-700 flex flex-wrap gap-5 text-xs text-warm-400">
            <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sage-400 inline-block"></span> Available</div>
            <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span> Low spots</div>
            <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-400 inline-block"></span> Full / Waitlist</div>
        </div>
    </div>
</div>

@endsection
