@extends('layouts.app')

@section('title', 'Edit Profile — Ananda Yoga Studio')

@section('content')

<div class="bg-warm-50 dark:bg-warm-900 min-h-screen">

    {{-- Page Header --}}
    <div class="bg-warm-800 dark:bg-warm-900">
        <div class="container-yoga py-10">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl overflow-hidden ring-2 ring-terracotta-400/30 shrink-0">
                    <img src="{{ auth()->user()->avatar_url }}"
                         alt="{{ auth()->user()->name }}"
                         class="w-full h-full object-cover">
                </div>
                <div>
                    <h1 class="font-serif text-3xl text-white">My Profile</h1>
                    <p class="text-warm-400 text-sm mt-0.5">Manage your account information and preferences</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-yoga py-10">
        <div class="max-w-2xl mx-auto space-y-6">

            {{-- Profile Information --}}
            <div class="card p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="font-serif text-xl text-warm-800 dark:text-warm-100">Profile Information</h2>
                    <p class="text-sm text-warm-500 dark:text-warm-400 mt-1">Update your name and email address.</p>
                </div>

                <form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    @method('patch')

                    <div>
                        <label for="name" class="form-label">Full Name</label>
                        <input id="name" name="name" type="text"
                               value="{{ old('name', $user->name) }}"
                               required autofocus autocomplete="name"
                               class="form-input @error('name') border-red-400 @enderror">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="form-label">Email Address</label>
                        <input id="email" name="email" type="email"
                               value="{{ old('email', $user->email) }}"
                               required autocomplete="username"
                               class="form-input @error('email') border-red-400 @enderror">
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-3 p-3 bg-amber-50 dark:bg-amber-900/20 rounded-xl border border-amber-200 dark:border-amber-700">
                                <p class="text-sm text-amber-700 dark:text-amber-300">
                                    Your email address is unverified.
                                    <button form="send-verification"
                                            class="underline font-semibold hover:no-underline transition-all ml-1">
                                        Re-send verification
                                    </button>
                                </p>
                                @if (session('status') === 'verification-link-sent')
                                    <p class="mt-2 text-sm text-sage-600 dark:text-sage-400 font-medium">
                                        Verification link sent to your email!
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="submit" class="btn-primary">Save Changes</button>
                        @if (session('status') === 'profile-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition
                               x-init="setTimeout(() => show = false, 3000)"
                               class="text-sm text-sage-600 dark:text-sage-400 font-medium flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Saved successfully
                            </p>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Change Password --}}
            <div class="card p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="font-serif text-xl text-warm-800 dark:text-warm-100">Update Password</h2>
                    <p class="text-sm text-warm-500 dark:text-warm-400 mt-1">Use a long, random password to keep your account secure.</p>
                </div>

                <form method="post" action="{{ route('password.update') }}" class="space-y-5">
                    @csrf
                    @method('put')

                    <div>
                        <label for="current_password" class="form-label">Current Password</label>
                        <input id="current_password" name="current_password" type="password"
                               autocomplete="current-password"
                               class="form-input @error('current_password', 'updatePassword') border-red-400 @enderror">
                        @error('current_password', 'updatePassword')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="form-label">New Password</label>
                        <input id="password" name="password" type="password"
                               autocomplete="new-password"
                               class="form-input @error('password', 'updatePassword') border-red-400 @enderror">
                        @error('password', 'updatePassword')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                               autocomplete="new-password"
                               class="form-input @error('password_confirmation', 'updatePassword') border-red-400 @enderror">
                        @error('password_confirmation', 'updatePassword')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="submit" class="btn-primary">Update Password</button>
                        @if (session('status') === 'password-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition
                               x-init="setTimeout(() => show = false, 3000)"
                               class="text-sm text-sage-600 dark:text-sage-400 font-medium flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Password updated
                            </p>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Delete Account --}}
            <div class="card p-6 sm:p-8 border border-red-200 dark:border-red-900/50">
                <div class="mb-6">
                    <h2 class="font-serif text-xl text-red-600 dark:text-red-400">Delete Account</h2>
                    <p class="text-sm text-warm-500 dark:text-warm-400 mt-1">
                        Once your account is deleted, all data will be permanently removed. This action cannot be undone.
                    </p>
                </div>

                <div x-data="{ open: false }">
                    <button @click="open = true"
                            class="btn px-5 py-2.5 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-800 hover:bg-red-100 dark:hover:bg-red-900/40 rounded-xl text-sm font-semibold transition-all">
                        Delete My Account
                    </button>

                    {{-- Confirmation Modal --}}
                    <div x-show="open" x-cloak
                         class="fixed inset-0 bg-warm-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                        <div class="card p-6 sm:p-8 max-w-md w-full" @click.outside="open = false">
                            <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-2">
                                Are you sure?
                            </h3>
                            <p class="text-sm text-warm-500 dark:text-warm-400 mb-6">
                                Please enter your password to confirm you want to permanently delete your account.
                            </p>

                            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                                @csrf
                                @method('delete')

                                <div>
                                    <label for="delete_password" class="form-label">Your Password</label>
                                    <input id="delete_password" name="password" type="password"
                                           placeholder="Enter your password"
                                           class="form-input @error('password', 'userDeletion') border-red-400 @enderror">
                                    @error('password', 'userDeletion')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex gap-3 pt-2">
                                    <button type="submit"
                                            class="btn px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-semibold transition-all active:scale-[0.98] flex-1 justify-center">
                                        Delete Account
                                    </button>
                                    <button type="button" @click="open = false"
                                            class="btn-ghost px-5 py-2.5 rounded-xl text-sm flex-1 justify-center">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
