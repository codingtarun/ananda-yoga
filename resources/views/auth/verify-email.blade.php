<x-guest-layout>

    <div class="mb-8 text-center">
        <div class="w-16 h-16 rounded-2xl bg-terracotta-50 dark:bg-terracotta-900/30 flex items-center justify-center mx-auto mb-5">
            <svg class="w-8 h-8 text-terracotta-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <h2 class="font-serif text-3xl text-warm-800 dark:text-warm-100 mb-2">Check Your Email</h2>
        <p class="text-warm-500 dark:text-warm-400 text-sm leading-relaxed">
            We've sent a verification link to your email address. Click it to activate your account and begin your yoga journey.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 p-4 bg-sage-50 dark:bg-sage-900/20 border border-sage-200 dark:border-sage-700 rounded-2xl flex items-start gap-3">
            <svg class="w-5 h-5 text-sage-600 dark:text-sage-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <p class="text-sm text-sage-700 dark:text-sage-300">A new verification link has been sent to your email address.</p>
        </div>
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary w-full justify-center">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full text-center text-sm text-warm-500 dark:text-warm-400 hover:text-terracotta-500 transition-colors py-2">
                Sign out of this account
            </button>
        </form>
    </div>

</x-guest-layout>
