{{-- ── Elegant Navigation ─────────────────────────────────────────────────── --}}
<header x-data="{
            scrolled: false,
            mobileOpen: false,
            init() {
                window.addEventListener('scroll', () => { this.scrolled = window.scrollY > 16; }, { passive: true });
            }
         }"
        class="fixed top-0 inset-x-0 z-50">

    {{-- Announcement Bar --}}
    <div x-data="{ visible: !sessionStorage.getItem('bar_dismissed') }"
         x-show="visible"
         x-cloak
         class="bg-terracotta-500 text-white text-xs font-medium text-center py-2 px-4 flex items-center justify-center gap-2">
        {{-- SVG sparkle — never emojis as structural icons (platform rendering inconsistency) --}}
        <svg class="hidden sm:block w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.09 6.26L20 10l-5.91 1.74L12 18l-2.09-5.26L4 10l5.91-1.74L12 2z"/>
            <circle cx="19" cy="3" r="1.5"/><circle cx="5" cy="19" r="1"/>
        </svg>
        <span>New 200-hr YTT batch starting soon — <a href="{{ route('teacher-training.index') }}" class="underline underline-offset-2 hover:no-underline font-semibold">Apply now</a></span>
        <button @click="visible = false; sessionStorage.setItem('bar_dismissed', '1')"
                class="ml-auto sm:ml-3 p-0.5 rounded hover:bg-white/20 transition-colors"
                aria-label="Dismiss">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Main Nav --}}
    <nav :class="scrolled
            ? 'bg-white/96 dark:bg-warm-900/96 shadow-[0_1px_20px_rgba(44,36,32,0.08)] backdrop-blur-xl border-b border-warm-100/80 dark:border-warm-700/60'
            : 'bg-white/80 dark:bg-warm-900/80 backdrop-blur-md border-b border-transparent'"
         class="transition-all duration-300">

        <div class="container-yoga">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0" aria-label="Ananda Yoga Studio">
                    <div class="relative w-9 h-9">
                        <div class="w-full h-full rounded-xl bg-terracotta-500 flex items-center justify-center shadow-sm
                                    group-hover:shadow-glow-terracotta transition-all duration-300 group-hover:scale-105">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="hidden sm:block leading-none">
                        <span class="block font-serif text-[1.1rem] font-semibold text-warm-900 dark:text-white tracking-tight">Ananda Yoga</span>
                        <span class="block text-[10px] text-warm-400 tracking-[0.14em] uppercase mt-0.5">Rishikesh · Online</span>
                    </div>
                </a>

                {{-- Desktop Nav Links --}}
                <nav class="hidden lg:flex items-center gap-0.5" role="navigation" aria-label="Main navigation">

                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>

                    <a href="{{ route('about') }}"
                       class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                        About
                    </a>

                    {{-- Classes --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.away="open = false"
                                :aria-expanded="open"
                                class="nav-link flex items-center gap-1 {{ request()->routeIs('schedule', 'pricing', 'videos*') ? 'active' : '' }}">
                            Classes
                            <svg class="w-3.5 h-3.5 opacity-60 transition-transform duration-200" :class="open ? '-rotate-180' : ''"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150 origin-top"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                             x-cloak
                             class="absolute top-full left-0 mt-2.5 w-56 bg-white dark:bg-warm-800 rounded-2xl
                                    shadow-[0_8px_30px_rgba(44,36,32,0.12)] border border-warm-100 dark:border-warm-700 py-2 overflow-hidden">
                            <x-nav-dropdown-item href="{{ route('schedule') }}" icon="calendar">Class Schedule</x-nav-dropdown-item>
                            <x-nav-dropdown-item href="{{ route('videos.index') }}" icon="play">On-Demand Videos</x-nav-dropdown-item>
                            <x-nav-dropdown-item href="{{ route('pricing') }}" icon="tag">Membership & Pricing</x-nav-dropdown-item>
                        </div>
                    </div>

                    {{-- Experiences --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.away="open = false"
                                :aria-expanded="open"
                                class="nav-link flex items-center gap-1 {{ request()->routeIs('retreats*', 'workshops*', 'teacher-training*') ? 'active' : '' }}">
                            Experiences
                            <svg class="w-3.5 h-3.5 opacity-60 transition-transform duration-200" :class="open ? '-rotate-180' : ''"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150 origin-top"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                             x-cloak
                             class="absolute top-full left-0 mt-2.5 w-56 bg-white dark:bg-warm-800 rounded-2xl
                                    shadow-[0_8px_30px_rgba(44,36,32,0.12)] border border-warm-100 dark:border-warm-700 py-2 overflow-hidden">
                            <x-nav-dropdown-item href="{{ route('retreats.index') }}" icon="globe">Retreats</x-nav-dropdown-item>
                            <x-nav-dropdown-item href="{{ route('workshops.index') }}" icon="book">Workshops</x-nav-dropdown-item>
                            <x-nav-dropdown-item href="{{ route('teacher-training.index') }}" icon="cert">Teacher Training</x-nav-dropdown-item>
                        </div>
                    </div>

                    <a href="{{ route('instructors.index') }}"
                       class="nav-link {{ request()->routeIs('instructors*') ? 'active' : '' }}">
                        Instructors
                    </a>

                    <a href="{{ route('blog.index') }}"
                       class="nav-link {{ request()->routeIs('blog*') ? 'active' : '' }}">
                        Blog
                    </a>

                </nav>

                {{-- Right Actions --}}
                <div class="flex items-center gap-1.5">

                    {{-- Dark Mode --}}
                    <button @click="darkMode = !darkMode"
                            class="btn-icon btn-ghost rounded-xl"
                            :aria-label="darkMode ? 'Switch to light mode' : 'Switch to dark mode'">
                        <svg x-show="!darkMode" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>

                    @auth
                        {{-- User menu --}}
                        <div x-data="{ open: false }" class="relative hidden lg:block">
                            <button @click="open = !open" @click.away="open = false"
                                    class="flex items-center gap-2 pl-2 pr-3.5 py-1.5 rounded-xl
                                           hover:bg-warm-100 dark:hover:bg-warm-700/50 transition-all duration-150">
                                <img src="{{ auth()->user()->avatar_url }}"
                                     alt="{{ auth()->user()->name }}"
                                     class="w-7 h-7 rounded-full object-cover ring-2 ring-terracotta-200 dark:ring-terracotta-800">
                                <span class="text-sm font-medium text-warm-700 dark:text-warm-200 max-w-[100px] truncate">
                                    {{ auth()->user()->first_name ?? explode(' ', auth()->user()->name)[0] }}
                                </span>
                                <svg class="w-3.5 h-3.5 text-warm-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" x-transition x-cloak
                                 class="absolute top-full right-0 mt-2.5 w-52 bg-white dark:bg-warm-800 rounded-2xl
                                        shadow-[0_8px_30px_rgba(44,36,32,0.12)] border border-warm-100 dark:border-warm-700 py-2">
                                <div class="px-4 py-2.5 border-b border-warm-100 dark:border-warm-700 mb-1">
                                    <p class="text-sm font-semibold text-warm-800 dark:text-warm-100">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-warm-400 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('dashboard') }}" class="nav-menu-item">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    My Dashboard
                                </a>
                                <a href="{{ route('profile.edit') }}" class="nav-menu-item">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    Edit Profile
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <div class="my-1 border-t border-warm-100 dark:border-warm-700"></div>
                                    <a href="{{ route('admin.dashboard') }}" class="nav-menu-item text-sage-600 dark:text-sage-400">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                        Admin Panel
                                    </a>
                                @endif
                                <div class="my-1 border-t border-warm-100 dark:border-warm-700"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="nav-menu-item w-full text-left text-red-500 hover:bg-red-50 dark:hover:bg-red-900/10">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-ghost btn-sm hidden lg:inline-flex text-sm">Sign In</a>
                        <a href="{{ route('register') }}"
                           class="btn-primary btn-sm hidden lg:inline-flex text-sm">
                            Start Free
                        </a>
                    @endauth

                    {{-- Mobile hamburger --}}
                    <button @click="mobileOpen = !mobileOpen"
                            :aria-expanded="mobileOpen"
                            class="btn-icon btn-ghost rounded-xl lg:hidden"
                            aria-label="Toggle mobile menu">
                        <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>
                        </svg>
                        <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0 -translate-y-2"
             x-cloak
             class="lg:hidden bg-white dark:bg-warm-900 border-t border-warm-100 dark:border-warm-700/60
                    shadow-[0_8px_20px_rgba(44,36,32,0.08)]"
             role="dialog" aria-modal="true" aria-label="Mobile navigation">

            <div class="container-yoga py-4 space-y-0.5">
                {{-- Nav links --}}
                @foreach([
                    ['route' => 'home',                 'label' => 'Home'],
                    ['route' => 'about',                'label' => 'About Us'],
                    ['route' => 'schedule',             'label' => 'Class Schedule'],
                    ['route' => 'videos.index',         'label' => 'On-Demand Videos'],
                    ['route' => 'pricing',              'label' => 'Memberships & Pricing'],
                    ['route' => 'retreats.index',       'label' => 'Retreats'],
                    ['route' => 'workshops.index',      'label' => 'Workshops'],
                    ['route' => 'teacher-training.index','label' => 'Teacher Training'],
                    ['route' => 'instructors.index',    'label' => 'Instructors'],
                    ['route' => 'blog.index',           'label' => 'Blog'],
                    ['route' => 'contact',              'label' => 'Contact'],
                ] as $item)
                <a href="{{ route($item['route']) }}"
                   @click="mobileOpen = false"
                   class="flex items-center justify-between px-3 py-3 rounded-xl text-sm font-medium
                          text-warm-700 dark:text-warm-200 hover:bg-warm-50 dark:hover:bg-warm-800/60
                          hover:text-terracotta-600 dark:hover:text-terracotta-400 transition-all duration-150
                          {{ request()->routeIs($item['route']) ? 'bg-terracotta-50 dark:bg-terracotta-900/20 text-terracotta-600 dark:text-terracotta-400' : '' }}">
                    {{ $item['label'] }}
                    <svg class="w-4 h-4 text-warm-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                @endforeach

                {{-- Auth CTA --}}
                <div class="pt-4 pb-2 border-t border-warm-100 dark:border-warm-700 flex flex-col gap-2.5 mt-2">
                    @auth
                        <a href="{{ route('dashboard') }}" @click="mobileOpen = false"
                           class="btn-primary w-full justify-center">
                            My Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" @click="mobileOpen = false"
                           class="btn-primary w-full justify-center">
                            Start Free — No Card Needed
                        </a>
                        <a href="{{ route('login') }}" @click="mobileOpen = false"
                           class="btn-ghost w-full justify-center text-sm">
                            Already a member? Sign in
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

{{-- Spacer --}}
<div class="h-16"></div>

<style>
.nav-menu-item {
    @apply flex items-center gap-3 px-4 py-2.5 text-sm text-warm-600 dark:text-warm-300
           hover:bg-warm-50 dark:hover:bg-warm-700/50 hover:text-terracotta-600
           transition-colors duration-100;
}
</style>
