<x-guest-layout>

    <div class="mb-8">
        <h2 class="font-serif text-3xl text-warm-800 dark:text-warm-100 mb-2">Create new password</h2>
        <p class="text-warm-500 dark:text-warm-400 text-sm">
            Choose a strong password to protect your account.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <!-- Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <div>
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email', $request->email) }}"
                   required autofocus autocomplete="username"
                   class="form-input @error('email') border-red-400 @enderror">
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- New Password -->
        <div>
            <label for="password" class="form-label">New Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="new-password"
                   placeholder="Minimum 8 characters"
                   class="form-input @error('password') border-red-400 @enderror">
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" type="password"
                   name="password_confirmation"
                   required autocomplete="new-password"
                   placeholder="Repeat new password"
                   class="form-input @error('password_confirmation') border-red-400 @enderror">
            @error('password_confirmation')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full justify-center">
            Reset Password
        </button>
    </form>

</x-guest-layout>
