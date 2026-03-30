<x-guest-layout>

    <div class="mb-8">
        <h2 class="font-serif text-3xl text-warm-800 dark:text-warm-100 mb-2">Confirm Password</h2>
        <p class="text-warm-500 dark:text-warm-400 text-sm">
            This is a secure area. Please confirm your password to continue.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   class="form-input @error('password') border-red-400 @enderror">
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full justify-center">
            Confirm & Continue
        </button>
    </form>

</x-guest-layout>
