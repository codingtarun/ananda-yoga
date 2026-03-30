<x-guest-layout>

    <div class="mb-8">
        <h2 class="font-serif text-3xl text-warm-800 dark:text-warm-100 mb-2">Reset your password</h2>
        <p class="text-warm-500 dark:text-warm-400 text-sm">
            Enter your email address and we'll send you a reset link.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus
                   placeholder="you@example.com"
                   class="form-input @error('email') border-red-400 @enderror">
            @error('email')
                <p class="form-error">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full justify-center">
            Send Reset Link
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-warm-500 dark:text-warm-400">
        Remembered it?
        <a href="{{ route('login') }}" class="text-terracotta-500 hover:text-terracotta-600 font-semibold transition-colors">
            Back to sign in
        </a>
    </p>

</x-guest-layout>
