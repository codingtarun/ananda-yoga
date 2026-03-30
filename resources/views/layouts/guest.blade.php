<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Ananda Yoga Studio') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Caveat:wght@400;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-warm-50 dark:bg-warm-900 min-h-screen">
    <div class="min-h-screen flex">
        {{-- Left: Decorative panel (hidden on mobile) --}}
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?w=1200&q=80"
                 alt="Yoga practice"
                 class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-br from-terracotta-800/70 via-warm-900/50 to-sage-900/60"></div>
            <div class="relative z-10 flex flex-col justify-between p-12 w-full">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                        </svg>
                    </div>
                    <span class="font-serif text-xl font-semibold text-white">Ananda Yoga</span>
                </a>
                <div>
                    <blockquote class="font-script text-2xl text-white/90 leading-relaxed mb-4">
                        "Yoga is the journey of the self, through the self, to the self."
                    </blockquote>
                    <p class="text-white/60 text-sm">— The Bhagavad Gita</p>
                </div>
                <div class="flex items-center gap-6 text-white/70 text-sm">
                    <span>🧘 1,400+ Students</span>
                    <span>✨ 10 Years</span>
                    <span>🌏 50+ Countries</span>
                </div>
            </div>
        </div>

        {{-- Right: Auth form --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-10 dark:bg-warm-800">
            <div class="w-full max-w-md">
                {{-- Mobile logo --}}
                <div class="lg:hidden text-center mb-8">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-terracotta-500 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                            </svg>
                        </div>
                        <span class="font-serif text-xl font-semibold text-warm-800 dark:text-warm-100">Ananda Yoga</span>
                    </a>
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
