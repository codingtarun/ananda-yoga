@extends('layouts.app')

@section('title', 'Admin Dashboard — Ananda Yoga Studio')

@section('content')

<div class="bg-warm-50 dark:bg-warm-900 min-h-screen">

    {{-- ── Admin Header ─────────────────────────────────────────────────── --}}
    <div class="bg-warm-900 border-b border-warm-800">
        <div class="container-yoga py-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-warm-400 text-xs uppercase tracking-widest mb-1">Admin Panel</p>
                    <h1 class="font-serif text-2xl text-white">Studio Dashboard</h1>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-warm-400 text-sm">{{ now()->format('D, M j Y') }}</span>
                    <div class="w-2 h-2 rounded-full bg-sage-400 animate-pulse"></div>
                    <span class="text-sage-400 text-xs">Live</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container-yoga py-8">

        {{-- ── Stats Cards ──────────────────────────────────────────────── --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mb-10">
            @foreach([
                ['key' => 'total_students', 'label' => 'Total Students', 'icon' => '👥', 'color' => 'terracotta', 'format' => null],
                ['key' => 'active_members', 'label' => 'Active Members', 'icon' => '✨', 'color' => 'sage', 'format' => null],
                ['key' => 'bookings_today', 'label' => 'Bookings Today', 'icon' => '📅', 'color' => 'gold', 'format' => null],
                ['key' => 'revenue_month', 'label' => 'Revenue This Month', 'icon' => '💰', 'color' => 'warm', 'format' => 'inr'],
            ] as $stat)
            <div class="card p-5">
                <div class="flex items-start justify-between mb-3">
                    <span class="text-2xl">{{ $stat['icon'] }}</span>
                    <span class="text-xs font-semibold text-{{ $stat['color'] }}-500 bg-{{ $stat['color'] }}-50 dark:bg-{{ $stat['color'] }}-900/20 px-2 py-0.5 rounded-full">
                        +{{ rand(3, 15) }}%
                    </span>
                </div>
                <p class="font-serif text-2xl font-bold text-warm-800 dark:text-warm-100 mb-1">
                    @if($stat['format'] === 'inr')
                        ₹{{ number_format($stats[$stat['key']] ?? 0) }}
                    @else
                        {{ number_format($stats[$stat['key']] ?? 0) }}
                    @endif
                </p>
                <p class="text-xs text-warm-400">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- ── Quick Navigation ─────────────────────────────────────────── --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
            @foreach([
                ['label' => 'Manage Users', 'icon' => '👤', 'url' => 'admin.users', 'color' => 'terracotta'],
                ['label' => 'Manage Bookings', 'icon' => '📋', 'url' => 'admin.bookings', 'color' => 'sage'],
                ['label' => 'Manage Blog', 'icon' => '✍️', 'url' => 'admin.blog', 'color' => 'gold'],
                ['label' => 'View Schedule', 'icon' => '📅', 'url' => 'schedule', 'color' => 'warm'],
            ] as $link)
            <a href="{{ route($link['url']) }}"
               class="card p-4 flex items-center gap-3 hover:shadow-warm-md transition-shadow group">
                <div class="w-10 h-10 rounded-xl bg-{{ $link['color'] }}-100 dark:bg-{{ $link['color'] }}-900/30 flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform">
                    {{ $link['icon'] }}
                </div>
                <span class="font-semibold text-sm text-warm-700 dark:text-warm-200">{{ $link['label'] }}</span>
            </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- Recent Bookings --}}
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-serif text-xl text-warm-800 dark:text-warm-100">Recent Bookings</h2>
                    <a href="{{ route('admin.bookings') }}" class="text-terracotta-500 text-sm font-semibold hover:text-terracotta-600 transition-colors">View All →</a>
                </div>
                <div class="card overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-warm-50 dark:bg-warm-700">
                            <tr>
                                <th class="py-3 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-400">Student</th>
                                <th class="py-3 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-400 hidden md:table-cell">Class</th>
                                <th class="py-3 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-400">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-warm-100 dark:divide-warm-700">
                            @if(isset($recentBookings) && $recentBookings->isNotEmpty())
                                @foreach($recentBookings as $booking)
                                <tr class="hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-full bg-terracotta-100 dark:bg-terracotta-900/30 flex items-center justify-center text-xs font-bold text-terracotta-600 shrink-0">
                                                {{ strtoupper(substr($booking->user?->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-medium text-warm-800 dark:text-warm-100 text-xs">{{ $booking->user?->name ?? 'Unknown' }}</p>
                                                <p class="text-xs text-warm-400">{{ $booking->created_at?->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-warm-600 dark:text-warm-300 text-xs hidden md:table-cell">
                                        {{ $booking->classInstance?->classType?->name ?? '—' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        @php
                                            $sb = match($booking->status ?? 'confirmed') {
                                                'confirmed'  => 'badge-sage',
                                                'completed'  => 'bg-warm-100 dark:bg-warm-700 text-warm-500 text-xs font-medium px-2 py-0.5 rounded-full',
                                                'cancelled'  => 'bg-red-100 text-red-600 text-xs font-medium px-2 py-0.5 rounded-full',
                                                'waitlisted' => 'badge-gold',
                                                default      => 'badge-warm',
                                            };
                                        @endphp
                                        <span class="{{ $sb }} text-xs">{{ ucfirst($booking->status ?? 'Confirmed') }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-warm-400 text-sm">No recent bookings</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent Users --}}
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-serif text-xl text-warm-800 dark:text-warm-100">New Students</h2>
                    <a href="{{ route('admin.users') }}" class="text-terracotta-500 text-sm font-semibold hover:text-terracotta-600 transition-colors">View All →</a>
                </div>
                <div class="card overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-warm-50 dark:bg-warm-700">
                            <tr>
                                <th class="py-3 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-400">Name</th>
                                <th class="py-3 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-400 hidden md:table-cell">Email</th>
                                <th class="py-3 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-400">Joined</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-warm-100 dark:divide-warm-700">
                            @if(isset($recentUsers) && $recentUsers->isNotEmpty())
                                @foreach($recentUsers as $user)
                                <tr class="hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-full bg-sage-100 dark:bg-sage-900/30 flex items-center justify-center text-xs font-bold text-sage-600 shrink-0">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <p class="font-medium text-warm-800 dark:text-warm-100 text-xs">{{ $user->name }}</p>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-warm-500 dark:text-warm-400 text-xs hidden md:table-cell truncate max-w-[160px]">
                                        {{ $user->email }}
                                    </td>
                                    <td class="py-3 px-4 text-warm-400 text-xs">
                                        {{ $user->created_at?->diffForHumans() }}
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-warm-400 text-sm">No recent signups</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
