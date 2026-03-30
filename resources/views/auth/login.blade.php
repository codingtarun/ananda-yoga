<x-guest-layout>

    <div class="mb-8">
        <h2 class="font-serif text-3xl text-warm-800 dark:text-warm-100 mb-2">Welcome back</h2>
        <p class="text-warm-500 dark:text-warm-400 text-sm">Sign in to continue your practice journey</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   class="form-input @error('email') border-red-400 focus:border-red-400 focus:ring-red-100 @enderror">
            @error('email')
                <p class="form-error">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="form-label mb-0">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-xs text-terracotta-500 hover:text-terracotta-600 font-medium transition-colors">
                        Forgot password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   class="form-input @error('password') border-red-400 @enderror">
            @error('password')
                <p class="form-error">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Remember Me -->
        <label class="flex items-center gap-2.5 cursor-pointer select-none">
            <input type="checkbox" name="remember"
                   class="w-4 h-4 rounded border-warm-300 dark:border-warm-600 text-terracotta-500
                          focus:ring-terracotta-200 dark:focus:ring-terracotta-900/30 transition-colors">
            <span class="text-sm text-warm-600 dark:text-warm-300">Remember me for 30 days</span>
        </label>

        <!-- Submit -->
        <button type="submit" class="btn-primary w-full justify-center mt-2">
            Sign In
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-warm-500 dark:text-warm-400">
        New to Ananda Yoga?
        <a href="{{ route('register') }}" class="text-terracotta-500 hover:text-terracotta-600 font-semibold transition-colors">
            Create a free account
        </a>
    </p>

</x-guest-layout>
