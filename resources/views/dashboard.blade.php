@extends('layouts.app')

@section('title', 'My Dashboard — Ananda Yoga Studio')

@section('content')

<div class="bg-warm-50 dark:bg-warm-900 min-h-screen">

    {{-- ── Welcome Header ───────────────────────────────────────────────── --}}
    <div class="bg-warm-800 dark:bg-warm-900 relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute top-0 right-0 w-64 h-64 rounded-full bg-terracotta-500/10 blur-3xl translate-x-1/3 -translate-y-1/2"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 rounded-full bg-gold-400/10 blur-3xl -translate-x-1/2 translate-y-1/2"></div>
        </div>
        <div class="container-yoga relative z-10 py-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl overflow-hidden border-2 border-terracotta-400/30 shrink-0">
                        <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=C67A54&color=fff&size=56' }}"
                             alt="{{ $user->name }}"
                             class="w-full h-full object-cover">
                    </div>
                    <div>
                        <p class="text-warm-400 text-sm">Welcome back</p>
                        <h1 class="font-serif text-2xl text-white">{{ explode(' ', $user->name)[0] }} ✨</h1>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('schedule') }}" class="btn-primary text-sm">Book a Class</a>
                    <a href="{{ route('profile.edit') }}" class="btn-ghost border-white/30 text-white hover:bg-white/10 text-sm">Edit Profile</a>
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                @foreach([
                    ['label' => 'Total Classes', 'value' => $stats['total_classes'] ?? 0, 'icon' => '🧘'],
                    ['label' => 'This Month', 'value' => $stats['classes_this_month'] ?? 0, 'icon' => '📅'],
                    ['label' => 'Day Streak', 'value' => ($stats['streak'] ?? 0) . ' 🔥', 'icon' => '⚡'],
                    ['label' => 'Hours Practiced', 'value' => $stats['total_hours'] ?? 0, 'icon' => '⏱️'],
                ] as $stat)
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl p-4">
                    <p class="text-warm-300 text-xs mb-1">{{ $stat['label'] }}</p>
                    <p class="font-serif text-2xl font-bold text-white">{{ $stat['value'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Dashboard Content ─────────────────────────────────────────────── --}}
    <div class="container-yoga py-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Main Column --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Active Membership --}}
                @if(isset($activeMembership) && $activeMembership)
                <div class="card p-6 bg-gradient-to-br from-terracotta-500 to-terracotta-600 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 rounded-full bg-white/10 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
                    <div class="relative z-10">
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <div>
                                <p class="text-terracotta-100 text-xs font-semibold uppercase tracking-wider mb-1">Active Membership</p>
                                <h2 class="font-serif text-2xl text-white">{{ $activeMembership->plan->name ?? 'Member' }}</h2>
                            </div>
                            <span class="bg-white/20 text-white text-xs font-bold px-3 py-1.5 rounded-full">Active</span>
                        </div>

                        <div class="flex flex-wrap gap-6">
                            @if($activeMembership->expires_at)
                            <div>
                                <p class="text-terracotta-100 text-xs">Expires</p>
                                <p class="text-white font-semibold text-sm">{{ \Carbon\Carbon::parse($activeMembership->expires_at)->format('M j, Y') }}</p>
                                <p class="text-terracotta-200 text-xs">{{ \Carbon\Carbon::parse($activeMembership->expires_at)->diffInDays(now()) }} days remaining</p>
                            </div>
                            @endif
                            @if($activeMembership->credits_remaining !== null)
                            <div>
                                <p class="text-terracotta-100 text-xs">Class Credits</p>
                                <p class="text-white font-semibold text-sm">{{ $activeMembership->credits_remaining }} remaining</p>
                            </div>
                            @else
                            <div>
                                <p class="text-terracotta-100 text-xs">Class Credits</p>
                                <p class="text-white font-semibold text-sm">Unlimited</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @else
                <div class="card p-6 border-2 border-dashed border-warm-200 dark:border-warm-700 text-center">
                    <p class="text-warm-400 dark:text-warm-500 text-sm mb-3">No active membership</p>
                    <h3 class="font-serif text-lg text-warm-700 dark:text-warm-200 mb-1">Start Your Journey</h3>
                    <p class="text-warm-500 dark:text-warm-400 text-sm mb-4">Get unlimited access to classes, videos, and more.</p>
                    <a href="{{ route('pricing') }}" class="btn-primary text-sm inline-flex">View Plans</a>
                </div>
                @endif

                {{-- Upcoming Bookings --}}
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="font-serif text-xl text-warm-800 dark:text-warm-100">Upcoming Classes</h2>
                        <a href="{{ route('schedule') }}" class="text-terracotta-500 text-sm font-semibold hover:text-terracotta-600 transition-colors">+ Book More</a>
                    </div>

                    @if(isset($upcomingBookings) && $upcomingBookings->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($upcomingBookings as $booking)
                            <div class="card p-5 flex items-center gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-terracotta-50 dark:bg-terracotta-900/30 flex flex-col items-center justify-center shrink-0 text-center">
                                    @php $bDate = $booking->classInstance?->date; @endphp
                                    <p class="text-xs font-bold text-terracotta-500 uppercase">{{ $bDate ? \Carbon\Carbon::parse($bDate)->format('M') : '—' }}</p>
                                    <p class="font-serif text-xl font-bold text-terracotta-700 dark:text-terracotta-300 leading-none">{{ $bDate ? \Carbon\Carbon::parse($bDate)->format('j') : '—' }}</p>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-warm-800 dark:text-warm-100 text-sm truncate">
                                        {{ $booking->classInstance?->schedule?->classType?->name ?? 'Yoga Class' }}
                                    </h3>
                                    <p class="text-xs text-warm-400 mt-0.5">
                                        {{ $booking->classInstance?->start_time ? \Carbon\Carbon::parse($booking->classInstance->start_time)->format('g:i A') : '' }}
                                        @if($booking->classInstance?->instructor)
                                            · {{ $booking->classInstance->instructor->name }}
                                        @endif
                                    </p>
                                </div>
                                @php
                                    $statusBadge = match($booking->status ?? 'confirmed') {
                                        'confirmed'  => 'badge-sage',
                                        'waitlisted' => 'badge-gold',
                                        'cancelled'  => 'bg-red-100 text-red-600 text-xs font-medium px-2.5 py-0.5 rounded-full',
                                        default      => 'badge-warm',
                                    };
                                @endphp
                                <span class="{{ $statusBadge }} text-xs shrink-0">
                                    {{ ucfirst($booking->status ?? 'Confirmed') }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="card p-8 text-center">
                            <p class="text-warm-400 dark:text-warm-500 text-3xl mb-3">🌿</p>
                            <p class="text-warm-600 dark:text-warm-300 font-medium mb-1">No upcoming classes booked</p>
                            <p class="text-sm text-warm-400 mb-4">Your next practice is one click away.</p>
                            <a href="{{ route('schedule') }}" class="btn-primary text-sm inline-flex">Find a Class</a>
                        </div>
                    @endif
                </div>

                {{-- Recent Bookings Table --}}
                @if(isset($recentBookings) && $recentBookings->isNotEmpty())
                <div>
                    <h2 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-5">Practice History</h2>
                    <div class="card overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-warm-50 dark:bg-warm-700">
                                <tr>
                                    <th class="py-3 px-5 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400">Class</th>
                                    <th class="py-3 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden sm:table-cell">Date</th>
                                    <th class="py-3 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-warm-100 dark:divide-warm-700">
                                @foreach($recentBookings as $booking)
                                <tr class="hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors">
                                    <td class="py-3 px-5">
                                        <p class="font-medium text-warm-800 dark:text-warm-100 text-sm">
                                            {{ $booking->classInstance?->schedule?->classType?->name ?? 'Yoga Class' }}
                                        </p>
                                        <p class="text-xs text-warm-400">{{ $booking->classInstance?->instructor?->name }}</p>
                                    </td>
                                    <td class="py-3 px-4 text-warm-500 dark:text-warm-400 hidden sm:table-cell">
                                        {{ $booking->classInstance?->date ? \Carbon\Carbon::parse($booking->classInstance->date)->format('M j, Y') : '—' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        @php
                                            $sb = match($booking->status ?? 'completed') {
                                                'confirmed'  => 'badge-sage',
                                                'completed'  => 'bg-warm-100 dark:bg-warm-700 text-warm-500 dark:text-warm-400 text-xs font-medium px-2.5 py-0.5 rounded-full',
                                                'cancelled'  => 'bg-red-100 text-red-600 text-xs font-medium px-2.5 py-0.5 rounded-full',
                                                'waitlisted' => 'badge-gold',
                                                default      => 'badge-warm',
                                            };
                                        @endphp
                                        <span class="{{ $sb }} text-xs">{{ ucfirst($booking->status ?? 'Completed') }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">

                {{-- Quick Links --}}
                <div class="card p-5">
                    <h3 class="font-semibold text-warm-700 dark:text-warm-200 text-sm uppercase tracking-wider mb-4">Quick Links</h3>
                    <div class="space-y-1">
                        @foreach([
                            ['label' => 'Book a Class', 'icon' => '📅', 'route' => 'schedule'],
                            ['label' => 'Video Library', 'icon' => '🎬', 'route' => 'videos.index'],
                            ['label' => 'Upcoming Retreats', 'icon' => '🏔️', 'route' => 'retreats.index'],
                            ['label' => 'Memberships & Pricing', 'icon' => '💳', 'route' => 'pricing'],
                            ['label' => 'Edit Profile', 'icon' => '👤', 'route' => 'profile.edit'],
                        ] as $link)
                        <a href="{{ route($link['route']) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-warm-600 dark:text-warm-300 hover:bg-warm-50 dark:hover:bg-warm-700 hover:text-terracotta-600 dark:hover:text-terracotta-400 transition-all">
                            <span>{{ $link['icon'] }}</span>
                            {{ $link['label'] }}
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- Streak Motivation --}}
                <div class="card p-5 text-center bg-gradient-to-br from-gold-50 to-warm-100 dark:from-warm-700 dark:to-warm-700">
                    <div class="text-4xl mb-2">🔥</div>
                    <p class="font-serif text-3xl font-bold text-gold-600 dark:text-gold-400 mb-1">{{ $stats['streak'] ?? 0 }} Day Streak</p>
                    <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">
                        @php $streak = $stats['streak'] ?? 0; @endphp
                        @if($streak === 0) Start practicing today to build your streak!
                        @elseif($streak < 7) You're on a roll! Keep going.
                        @elseif($streak < 30) Incredible consistency! You're building a habit.
                        @else You are a yoga warrior!
                        @endif
                    </p>
                </div>

                {{-- Recommendation --}}
                <div class="card p-5 bg-gradient-to-br from-sage-50 to-warm-100 dark:from-warm-700 dark:to-warm-700">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sage-600 dark:text-sage-400 mb-2">Today's Pick</p>
                    <h3 class="font-serif text-lg text-warm-800 dark:text-warm-100 mb-2">Morning Flow</h3>
                    <p class="text-xs text-warm-500 dark:text-warm-400 mb-4">A 45-minute energizing sequence to start your day.</p>
                    <a href="{{ route('videos.index') }}" class="btn-sage w-full text-center block text-sm">Watch Now</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
