@extends('layouts.app')

@section('title', 'Contact Us — Ananda Yoga Studio | Rishikesh')
@section('meta_description', 'Get in touch with Ananda Yoga Studio. Inquire about classes, retreats, teacher training, or corporate programs. We\'re here to help you find your practice.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="bg-warm-800 py-20 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-72 h-72 rounded-full bg-terracotta-500/10 blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="container-yoga relative z-10 text-center">
        <p class="section-eyebrow text-terracotta-400 mb-3">We'd Love to Hear from You</p>
        <h1 class="font-serif text-5xl text-white mb-4">Get in <span class="text-terracotta-400 italic">Touch</span></h1>
        <p class="text-warm-300 text-lg max-w-md mx-auto">
            Questions about classes, retreats, teacher training, or just want to say hello — we reply within 24 hours.
        </p>
    </div>
</section>

{{-- ── Contact Layout ───────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">

            {{-- Contact Form --}}
            <div class="lg:col-span-3">
                <div class="card p-8 md:p-10">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-6">Send Us a Message</h2>

                    @if(session('success'))
                    <div class="bg-sage-50 dark:bg-sage-900/20 border border-sage-200 dark:border-sage-700 rounded-2xl p-4 mb-6 flex items-start gap-3">
                        <svg class="w-5 h-5 text-sage-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <p class="text-sm text-sage-700 dark:text-sage-300">{{ session('success') }}</p>
                    </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" id="name" name="name" required
                                       value="{{ old('name', auth()->user()?->name) }}"
                                       class="form-input @error('name') border-red-400 @enderror"
                                       placeholder="Your full name">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" id="email" name="email" required
                                       value="{{ old('email', auth()->user()?->email) }}"
                                       class="form-input @error('email') border-red-400 @enderror"
                                       placeholder="your@email.com">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" id="phone" name="phone"
                                   value="{{ old('phone') }}"
                                   class="form-input"
                                   placeholder="+91 98765 43210">
                        </div>

                        <div>
                            <label for="subject" class="form-label">Subject *</label>
                            <select id="subject" name="subject" required class="form-input @error('subject') border-red-400 @enderror">
                                <option value="">— Select a topic —</option>
                                <option value="general" {{ old('subject') === 'general' ? 'selected' : '' }}>General Inquiry</option>
                                <option value="booking" {{ old('subject') === 'booking' ? 'selected' : '' }}>Class Booking</option>
                                <option value="retreat" {{ old('subject') === 'retreat' ? 'selected' : '' }}>Retreat Inquiry</option>
                                <option value="teacher_training" {{ old('subject') === 'teacher_training' ? 'selected' : '' }}>Teacher Training</option>
                                <option value="workshop" {{ old('subject') === 'workshop' ? 'selected' : '' }}>Workshop</option>
                                <option value="corporate" {{ old('subject') === 'corporate' ? 'selected' : '' }}>Corporate Wellness</option>
                                <option value="media" {{ old('subject') === 'media' ? 'selected' : '' }}>Media & Press</option>
                                <option value="feedback" {{ old('subject') === 'feedback' ? 'selected' : '' }}>Feedback</option>
                            </select>
                            @error('subject')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="form-label">Message *</label>
                            <textarea id="message" name="message" rows="5" required
                                      class="form-input resize-none @error('message') border-red-400 @enderror"
                                      placeholder="Tell us how we can help you...">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary w-full btn-lg">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            Send Message
                        </button>
                        <p class="text-xs text-warm-400 text-center">We respond within 24 hours, typically much faster.</p>
                    </form>
                </div>
            </div>

            {{-- Sidebar: Info --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Studio Info --}}
                <div class="card p-6">
                    <h3 class="font-serif text-lg text-warm-800 dark:text-warm-100 mb-5">Studio Information</h3>
                    <div class="space-y-5">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-terracotta-50 dark:bg-terracotta-900/30 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-warm-700 dark:text-warm-200 text-sm mb-0.5">Address</p>
                                <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">
                                    Laxman Jhula Road, Near Ram Jhula<br>
                                    Rishikesh, Uttarakhand 249302
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-sage-50 dark:bg-sage-900/30 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-warm-700 dark:text-warm-200 text-sm mb-0.5">Phone</p>
                                <a href="tel:+919876543210" class="text-sm text-terracotta-600 dark:text-terracotta-400 hover:underline">+91 98765 43210</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gold-50 dark:bg-gold-900/30 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-warm-700 dark:text-warm-200 text-sm mb-0.5">Email</p>
                                <a href="mailto:hello@anandayoga.in" class="text-sm text-terracotta-600 dark:text-terracotta-400 hover:underline">hello@anandayoga.in</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Studio Hours --}}
                <div class="card p-6">
                    <h3 class="font-semibold text-warm-700 dark:text-warm-200 text-sm uppercase tracking-wider mb-4">Studio Hours</h3>
                    <div class="space-y-2 text-sm">
                        @foreach([
                            ['day' => 'Monday – Friday', 'hours' => '6:00 AM – 8:00 PM'],
                            ['day' => 'Saturday', 'hours' => '7:00 AM – 6:00 PM'],
                            ['day' => 'Sunday', 'hours' => '7:00 AM – 12:00 PM'],
                        ] as $slot)
                        <div class="flex justify-between items-center py-1.5 border-b border-warm-50 dark:border-warm-700 last:border-0">
                            <span class="text-warm-600 dark:text-warm-300">{{ $slot['day'] }}</span>
                            <span class="font-semibold text-warm-800 dark:text-warm-100 text-xs">{{ $slot['hours'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Social Links --}}
                <div class="card p-6">
                    <h3 class="font-semibold text-warm-700 dark:text-warm-200 text-sm uppercase tracking-wider mb-4">Follow Us</h3>
                    <div class="flex gap-3">
                        @foreach([
                            ['name' => 'Instagram', 'url' => '#', 'icon' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z'],
                            ['name' => 'YouTube', 'url' => '#', 'icon' => 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z'],
                            ['name' => 'WhatsApp', 'url' => 'https://wa.me/919876543210', 'icon' => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z'],
                        ] as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                           class="w-10 h-10 rounded-xl bg-warm-100 dark:bg-warm-700 flex items-center justify-center text-warm-500 dark:text-warm-400 hover:bg-terracotta-50 dark:hover:bg-terracotta-900/30 hover:text-terracotta-600 transition-all"
                           :title="'{{ $social['name'] }}'">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="{{ $social['icon'] }}"/>
                            </svg>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
