@extends('layouts.app')

@section('title', 'Manage Bookings — Admin | Ananda Yoga Studio')

@section('content')

<div class="bg-warm-50 dark:bg-warm-900 min-h-screen">

    {{-- Admin Header --}}
    <div class="bg-warm-900 border-b border-warm-800">
        <div class="container-yoga py-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="text-warm-400 hover:text-warm-200 text-sm flex items-center gap-1 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Dashboard
                    </a>
                    <span class="text-warm-700">/</span>
                    <h1 class="font-semibold text-white text-sm">Bookings</h1>
                </div>

                {{-- Quick Stats --}}
                <div class="hidden md:flex items-center gap-6 text-sm">
                    @foreach([
                        ['label' => 'Today', 'value' => $bookings->where('created_at', '>=', today())->count()],
                        ['label' => 'Confirmed', 'value' => $bookings->where('status', 'confirmed')->count()],
                        ['label' => 'Waitlisted', 'value' => $bookings->where('status', 'waitlisted')->count()],
                    ] as $quick)
                    <div class="text-center">
                        <p class="font-bold text-white">{{ $quick['value'] }}</p>
                        <p class="text-warm-400 text-xs">{{ $quick['label'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="container-yoga py-8">

        {{-- Filters --}}
        <div class="flex flex-wrap gap-3 mb-6">
            <a href="{{ route('admin.bookings') }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ !request('status') ? 'bg-terracotta-500 text-white' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700' }}">
                All
            </a>
            @foreach(['confirmed', 'waitlisted', 'cancelled', 'completed'] as $status)
            <a href="{{ route('admin.bookings', ['status' => $status]) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-all capitalize
                      {{ request('status') === $status ? 'bg-terracotta-500 text-white' : 'bg-white dark:bg-warm-800 text-warm-600 dark:text-warm-300 border border-warm-200 dark:border-warm-700 hover:border-terracotta-300' }}">
                {{ $status }}
            </a>
            @endforeach
        </div>

        {{-- Page Title --}}
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100">All Bookings</h2>
                <p class="text-warm-400 text-sm mt-1">{{ $bookings->total() }} {{ Str::plural('booking', $bookings->total()) }}</p>
            </div>
        </div>

        {{-- Table --}}
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-warm-50 dark:bg-warm-700">
                        <tr>
                            <th class="py-3.5 px-5 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400">Student</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden md:table-cell">Class</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden lg:table-cell">Instructor</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden lg:table-cell">Date & Time</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400">Status</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden xl:table-cell">Booked On</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-warm-100 dark:divide-warm-700">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors">

                            {{-- Student --}}
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-terracotta-100 dark:bg-terracotta-900/30 flex items-center justify-center text-xs font-bold text-terracotta-600 shrink-0">
                                        {{ strtoupper(substr($booking->user?->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-warm-800 dark:text-warm-100 text-sm">{{ $booking->user?->name ?? 'Unknown' }}</p>
                                        <p class="text-xs text-warm-400 hidden sm:block">{{ $booking->user?->email }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Class --}}
                            <td class="py-3.5 px-4 hidden md:table-cell">
                                <p class="font-medium text-warm-700 dark:text-warm-200 text-sm">
                                    {{ $booking->classInstance?->classType?->name ?? '—' }}
                                </p>
                                @if($booking->classInstance?->classType?->level)
                                    <span class="badge-warm text-xs">{{ $booking->classInstance->classType->level }}</span>
                                @endif
                            </td>

                            {{-- Instructor --}}
                            <td class="py-3.5 px-4 hidden lg:table-cell">
                                @if($booking->classInstance?->instructor)
                                <div class="flex items-center gap-2">
                                    <img src="{{ $booking->classInstance->instructor->avatar_url }}"
                                         alt="{{ $booking->classInstance->instructor->name }}"
                                         class="w-6 h-6 rounded-full object-cover">
                                    <span class="text-xs text-warm-500 dark:text-warm-400">{{ $booking->classInstance->instructor->name }}</span>
                                </div>
                                @else
                                <span class="text-warm-300 dark:text-warm-600 text-xs">—</span>
                                @endif
                            </td>

                            {{-- Date & Time --}}
                            <td class="py-3.5 px-4 hidden lg:table-cell">
                                @if($booking->classInstance?->start_time)
                                    <p class="text-warm-700 dark:text-warm-200 text-sm">{{ $booking->classInstance->start_time->format('M j, Y') }}</p>
                                    <p class="text-xs text-warm-400">{{ $booking->classInstance->start_time->format('g:i A') }}</p>
                                @else
                                    <span class="text-warm-300 dark:text-warm-600 text-xs">—</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="py-3.5 px-4">
                                @php
                                    $statusConfig = [
                                        'confirmed'  => ['class' => 'bg-sage-100 dark:bg-sage-900/30 text-sage-700 dark:text-sage-300', 'dot' => 'bg-sage-500'],
                                        'completed'  => ['class' => 'bg-warm-100 dark:bg-warm-700 text-warm-500 dark:text-warm-400', 'dot' => 'bg-warm-400'],
                                        'cancelled'  => ['class' => 'bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400', 'dot' => 'bg-red-500'],
                                        'waitlisted' => ['class' => 'bg-gold-100 dark:bg-gold-900/20 text-gold-700 dark:text-gold-400', 'dot' => 'bg-gold-500'],
                                    ];
                                    $sc = $statusConfig[$booking->status ?? 'confirmed'] ?? $statusConfig['confirmed'];
                                @endphp
                                <span class="inline-flex items-center gap-1.5 {{ $sc['class'] }} text-xs font-medium px-2.5 py-1 rounded-full capitalize">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
                                    {{ $booking->status ?? 'Confirmed' }}
                                </span>
                            </td>

                            {{-- Booked On --}}
                            <td class="py-3.5 px-4 text-warm-400 text-xs hidden xl:table-cell">
                                {{ $booking->created_at?->format('M j, Y') }}<br>
                                <span class="text-warm-300 dark:text-warm-600">{{ $booking->created_at?->format('g:i A') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center">
                                <p class="text-warm-400 text-lg mb-1">No bookings found</p>
                                @if(request('status'))
                                    <a href="{{ route('admin.bookings') }}" class="text-terracotta-500 text-sm hover:text-terracotta-600">Clear filter</a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($bookings->hasPages())
            <div class="mt-6">
                {{ $bookings->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

@endsection
