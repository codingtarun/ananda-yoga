@extends('layouts.app')

@section('title', 'Manage Users — Admin | Ananda Yoga Studio')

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
                    <h1 class="font-semibold text-white text-sm">Users</h1>
                </div>
                <div class="flex items-center gap-3">
                    <form action="{{ route('admin.users') }}" method="GET" class="relative">
                        <input type="search"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Search users..."
                               class="bg-warm-800 border border-warm-700 text-warm-200 placeholder-warm-500 rounded-xl pl-9 pr-4 py-2 text-sm focus:outline-none focus:border-terracotta-500 w-52">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-warm-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container-yoga py-8">

        {{-- Page Title + Count --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100">All Students</h2>
                <p class="text-warm-400 text-sm mt-1">{{ $users->total() }} {{ Str::plural('user', $users->total()) }} registered</p>
            </div>
        </div>

        {{-- Table --}}
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-warm-50 dark:bg-warm-700">
                        <tr>
                            <th class="py-3.5 px-5 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400">Student</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden lg:table-cell">Email</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden md:table-cell">Role</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden xl:table-cell">Membership</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden xl:table-cell">Location</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400 hidden md:table-cell">Joined</th>
                            <th class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-wider text-warm-500 dark:text-warm-400">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-warm-100 dark:divide-warm-700">
                        @forelse($users as $user)
                        <tr class="hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors group">
                            {{-- Student --}}
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl overflow-hidden shrink-0">
                                        <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=C67A54&color=fff&size=36' }}"
                                             alt="{{ $user->name }}"
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <p class="font-semibold text-warm-800 dark:text-warm-100">{{ $user->name }}</p>
                                        <p class="text-xs text-warm-400 lg:hidden">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Email --}}
                            <td class="py-3.5 px-4 text-warm-600 dark:text-warm-300 hidden lg:table-cell">
                                <a href="mailto:{{ $user->email }}" class="hover:text-terracotta-500 transition-colors">{{ $user->email }}</a>
                            </td>

                            {{-- Role --}}
                            <td class="py-3.5 px-4 hidden md:table-cell">
                                @php
                                    $roleBadge = match($user->role ?? 'student') {
                                        'admin'      => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                        'instructor' => 'badge-gold',
                                        'student'    => 'badge-sage',
                                        default      => 'badge-warm',
                                    };
                                @endphp
                                <span class="{{ $roleBadge }} text-xs font-medium px-2.5 py-0.5 rounded-full capitalize">
                                    {{ $user->role ?? 'Student' }}
                                </span>
                            </td>

                            {{-- Membership --}}
                            <td class="py-3.5 px-4 hidden xl:table-cell">
                                @if($user->activeMembership?->plan?->name)
                                    <span class="badge-terracotta text-xs">{{ $user->activeMembership->plan->name }}</span>
                                @else
                                    <span class="text-warm-300 dark:text-warm-600 text-xs">—</span>
                                @endif
                            </td>

                            {{-- Location --}}
                            <td class="py-3.5 px-4 text-warm-500 dark:text-warm-400 text-xs hidden xl:table-cell">
                                {{ $user->city ? $user->city . ($user->country ? ', ' . $user->country : '') : '—' }}
                            </td>

                            {{-- Joined --}}
                            <td class="py-3.5 px-4 text-warm-400 text-xs hidden md:table-cell">
                                {{ $user->created_at?->format('M j, Y') }}
                            </td>

                            {{-- Status --}}
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full {{ ($user->is_active ?? true) ? 'bg-sage-400' : 'bg-warm-300 dark:bg-warm-600' }}"></span>
                                    <span class="text-xs text-warm-500 dark:text-warm-400">{{ ($user->is_active ?? true) ? 'Active' : 'Inactive' }}</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-16 text-center">
                                <p class="text-warm-400 text-lg mb-1">No users found</p>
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
        @if($users->hasPages())
            <div class="mt-6">
                {{ $users->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

@endsection
