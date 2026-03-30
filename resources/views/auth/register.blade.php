<x-guest-layout>

    <div class="mb-8">
        <h2 class="font-serif text-3xl text-warm-800 dark:text-warm-100 mb-2">Start your journey</h2>
        <p class="text-warm-500 dark:text-warm-400 text-sm">Create your free account — no credit card required</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="form-label">Full Name</label>
            <input id="name" type="text" name="name"
                   value="{{ old('name') }}"
                   required autofocus autocomplete="name"
                   placeholder="Your full name"
                   class="form-input @error('name') border-red-400 @enderror">
            @error('name')
                <p class="form-error">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   required autocomplete="username"
                   placeholder="you@example.com"
                   class="form-input @error('email') border-red-400 @enderror">
            @error('email')
                <p class="form-error">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="new-password"
                   placeholder="Minimum 8 characters"
                   class="form-input @error('password') border-red-400 @enderror">
            @error('password')
                <p class="form-error">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" type="password"
                   name="password_confirmation"
                   required autocomplete="new-password"
                   placeholder="Repeat your password"
                   class="form-input @error('password_confirmation') border-red-400 @enderror">
            @error('password_confirmation')
                <p class="form-error">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Terms -->
        <p class="text-xs text-warm-400 dark:text-warm-500 leading-relaxed">
            By creating an account, you agree to our
            <a href="#" class="text-terracotta-500 hover:underline">Terms of Service</a>
            and
            <a href="#" class="text-terracotta-500 hover:underline">Privacy Policy</a>.
        </p>

        <!-- Submit -->
        <button type="submit" class="btn-primary w-full justify-center">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            Create Free Account
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-warm-500 dark:text-warm-400">
        Already have an account?
        <a href="{{ route('login') }}" class="text-terracotta-500 hover:text-terracotta-600 font-semibold transition-colors">
            Sign in
        </a>
    </p>

</x-guest-layout>
