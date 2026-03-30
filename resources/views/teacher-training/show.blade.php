@extends('layouts.app')

@section('title', ($program->title ?? 'Teacher Training') . ' — Ananda Yoga Studio')
@section('meta_description', Str::limit($program->description ?? 'Yoga Alliance accredited teacher training program at Ananda Yoga Studio in Rishikesh.', 160))

@section('content')

@php
    $schedule = $program->daily_schedule_sample ?? [];
    $accommodationOpts = $program->accommodation_options ?? [];
    $accreditations = $program->accreditations ?? [];
    $installments = $program->installment_options ?? [];
    $hoursLabel = ($program->hours ?? 200) >= 300 ? '300hr' : '200hr';
    $isAccepting = $program->is_accepting_applications ?? true;
@endphp

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative min-h-[70vh] flex items-end overflow-hidden bg-warm-900">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=1920&q=80"
             alt="{{ $program->title }}"
             class="w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-b from-warm-900/40 via-warm-900/60 to-warm-900/95"></div>
    </div>

    <div class="container-yoga relative z-10 pb-12 pt-32">
        <div class="max-w-4xl">
            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-warm-400 text-sm mb-6">
                <a href="{{ route('teacher-training.index') }}" class="hover:text-gold-400 transition-colors">Teacher Training</a>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-warm-200">{{ $program->title }}</span>
            </div>

            {{-- Badges --}}
            <div class="flex flex-wrap gap-3 mb-5">
                <span class="bg-terracotta-500/90 text-white text-sm font-bold px-4 py-1.5 rounded-full uppercase tracking-wide">
                    {{ $hoursLabel }} YTT
                </span>
                @if($program->format)
                    <span class="badge-warm">{{ ucfirst($program->format) }}</span>
                @endif
                @if($isAccepting)
                    <span class="badge-sage">Accepting Applications</span>
                @else
                    <span class="bg-warm-600 text-warm-200 text-xs font-medium px-2.5 py-1 rounded-full">Applications Closed</span>
                @endif
            </div>

            <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl text-white leading-tight mb-6">
                {{ $program->title }}
            </h1>

            {{-- Key stats --}}
            <div class="flex flex-wrap gap-8">
                @if($program->hours)
                <div>
                    <p class="text-xs text-warm-400">Total Hours</p>
                    <p class="text-xl font-bold text-gold-400">{{ $program->hours }}hrs</p>
                </div>
                @endif
                @if($program->duration_label ?? $program->duration_days)
                <div>
                    <p class="text-xs text-warm-400">Duration</p>
                    <p class="text-xl font-bold text-white">{{ $program->duration_label ?? $program->duration_days . ' days' }}</p>
                </div>
                @endif
                @if($program->format)
                <div>
                    <p class="text-xs text-warm-400">Format</p>
                    <p class="text-xl font-bold text-white">{{ ucfirst($program->format) }}</p>
                </div>
                @endif
                @if($program->capacity)
                <div>
                    <p class="text-xs text-warm-400">Batch Size</p>
                    <p class="text-xl font-bold text-white">Max {{ $program->capacity }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ── Main Content ─────────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Left: Details ──────────────────────────────────────────── --}}
            <div class="lg:col-span-2 space-y-10">

                {{-- About --}}
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-terracotta-400"></span>
                        About This Program
                    </h2>
                    <div class="text-warm-600 dark:text-warm-300 leading-relaxed space-y-4">
                        {!! nl2br(e($program->description ?? '')) !!}
                    </div>
                </div>

                {{-- Curriculum --}}
                @if($program->curriculum)
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-gold-400"></span>
                        Curriculum Overview
                    </h2>
                    <div class="space-y-4">
                        @foreach(array_filter(explode("\n", $program->curriculum)) as $index => $section)
                        @if(trim($section))
                        <div class="flex items-start gap-4 p-4 bg-warm-50 dark:bg-warm-700 rounded-xl">
                            <div class="w-7 h-7 rounded-full bg-terracotta-100 dark:bg-terracotta-900/30 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="text-xs font-bold text-terracotta-600">{{ $index + 1 }}</span>
                            </div>
                            <p class="text-sm text-warm-600 dark:text-warm-300 leading-relaxed">{{ trim($section) }}</p>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Daily Schedule --}}
                @if(count($schedule) > 0)
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-sage-400"></span>
                        Sample Daily Schedule
                    </h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <tbody class="divide-y divide-warm-100 dark:divide-warm-700">
                                @foreach($schedule as $time => $activity)
                                <tr>
                                    <td class="py-3 pr-6 shrink-0">
                                        <span class="font-mono text-xs font-semibold text-terracotta-500 bg-terracotta-50 dark:bg-terracotta-900/20 px-2.5 py-1 rounded whitespace-nowrap">
                                            {{ $time }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-warm-600 dark:text-warm-300">{{ $activity }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-xs text-warm-400 mt-4 italic">*Schedule may vary slightly by day and instructor availability.</p>
                </div>
                @endif

                {{-- Lead Instructor --}}
                @if($program->leadInstructor)
                <div class="card p-6 flex items-start gap-5">
                    <img src="{{ $program->leadInstructor->avatar_url }}"
                         alt="{{ $program->leadInstructor->name }}"
                         class="w-20 h-20 rounded-2xl object-cover shrink-0">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-warm-400 mb-1">Lead Instructor</p>
                        <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-2">{{ $program->leadInstructor->name }}</h3>
                        @if($program->leadInstructor->instructorProfile?->years_experience)
                            <p class="text-sm text-terracotta-500 font-medium mb-2">{{ $program->leadInstructor->instructorProfile->years_experience }}+ Years Experience</p>
                        @endif
                        <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">
                            {{ $program->leadInstructor->instructorProfile?->bio_short ?? Str::limit($program->leadInstructor->instructorProfile?->bio ?? '', 200) }}
                        </p>
                    </div>
                </div>
                @endif

                {{-- Accommodation Options --}}
                @if(count($accommodationOpts) > 0)
                <div class="card p-8">
                    <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-5 flex items-center gap-3">
                        <span class="w-8 h-px bg-gold-400"></span>
                        Accommodation Options
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($accommodationOpts as $opt)
                        <div class="p-4 bg-warm-50 dark:bg-warm-700 rounded-2xl border border-warm-100 dark:border-warm-600">
                            <h4 class="font-semibold text-warm-800 dark:text-warm-100 mb-1 text-sm">
                                {{ is_array($opt) ? ($opt['name'] ?? 'Option') : $opt }}
                            </h4>
                            @if(is_array($opt) && isset($opt['price']))
                                <p class="text-sm font-semibold text-terracotta-500 mb-1">₹{{ number_format($opt['price']) }}</p>
                            @endif
                            @if(is_array($opt) && isset($opt['description']))
                                <p class="text-xs text-warm-500 dark:text-warm-400">{{ $opt['description'] }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- ── Right Sidebar ─────────────────────────────────────────── --}}
            <div class="space-y-6">

                {{-- Pricing Card --}}
                <div class="card p-6">
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-4">Investment</h3>

                    @if($program->price_in_person || $program->price_online)
                    <div class="space-y-3 mb-5">
                        @if($program->price_in_person)
                        <div class="flex items-center justify-between p-3 bg-terracotta-50 dark:bg-terracotta-900/20 rounded-xl">
                            <div>
                                <p class="text-sm font-semibold text-warm-800 dark:text-warm-100">In-Person (Residential)</p>
                                <p class="text-xs text-warm-400">Includes accommodation & meals</p>
                            </div>
                            <p class="font-serif text-xl font-bold text-terracotta-600 dark:text-terracotta-400">
                                ₹{{ number_format($program->price_in_person) }}
                            </p>
                        </div>
                        @endif
                        @if($program->price_online)
                        <div class="flex items-center justify-between p-3 bg-sage-50 dark:bg-sage-900/20 rounded-xl">
                            <div>
                                <p class="text-sm font-semibold text-warm-800 dark:text-warm-100">Online / Live-Stream</p>
                                <p class="text-xs text-warm-400">Access from anywhere</p>
                            </div>
                            <p class="font-serif text-xl font-bold text-sage-600 dark:text-sage-400">
                                ₹{{ number_format($program->price_online) }}
                            </p>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Installments --}}
                    @if(count($installments) > 0)
                    <div class="mb-5">
                        <p class="text-xs font-semibold text-warm-500 dark:text-warm-400 mb-2 uppercase tracking-wide">Installment Plans Available</p>
                        <div class="space-y-2">
                            @foreach($installments as $installment)
                            <div class="flex items-center justify-between text-sm p-2 bg-warm-50 dark:bg-warm-700 rounded-lg">
                                <span class="text-warm-600 dark:text-warm-300">
                                    {{ is_array($installment) ? ($installment['label'] ?? 'Plan') : $installment }}
                                </span>
                                @if(is_array($installment) && isset($installment['amount']))
                                <span class="font-semibold text-warm-800 dark:text-warm-100">₹{{ number_format($installment['amount']) }}</span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Apply CTA --}}
                    @if($isAccepting)
                        <a href="#apply" class="btn-primary w-full text-center block mb-3">Apply Now</a>
                    @else
                        <button disabled class="btn-ghost w-full opacity-50 cursor-not-allowed mb-3">Applications Closed</button>
                    @endif
                    <a href="{{ route('contact') }}" class="btn-secondary w-full text-center block text-sm">
                        Ask a Question
                    </a>
                </div>

                {{-- Key Details --}}
                <div class="card p-6">
                    <h3 class="font-semibold text-warm-700 dark:text-warm-200 text-sm uppercase tracking-wider mb-4">Program Details</h3>
                    <div class="space-y-3 text-sm">
                        @if($program->start_date)
                        <div class="flex justify-between">
                            <span class="text-warm-400">Start Date</span>
                            <span class="font-semibold text-warm-700 dark:text-warm-200">{{ \Carbon\Carbon::parse($program->start_date)->format('M j, Y') }}</span>
                        </div>
                        @endif
                        @if($program->hours)
                        <div class="flex justify-between">
                            <span class="text-warm-400">Total Hours</span>
                            <span class="font-semibold text-warm-700 dark:text-warm-200">{{ $program->hours }} Hours</span>
                        </div>
                        @endif
                        @if($program->capacity)
                        <div class="flex justify-between">
                            <span class="text-warm-400">Batch Size</span>
                            <span class="font-semibold text-warm-700 dark:text-warm-200">Max {{ $program->capacity }} Students</span>
                        </div>
                        @endif
                        @if($program->language ?? false)
                        <div class="flex justify-between">
                            <span class="text-warm-400">Language</span>
                            <span class="font-semibold text-warm-700 dark:text-warm-200">{{ $program->language }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- Accreditations --}}
                    @if(count($accreditations) > 0)
                    <div class="mt-4 pt-4 border-t border-warm-100 dark:border-warm-700">
                        <p class="text-xs font-semibold text-warm-400 mb-2 uppercase tracking-wide">Accreditations</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($accreditations as $acc)
                                <span class="badge-gold text-xs">{{ $acc }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <a href="{{ route('teacher-training.index') }}" class="flex items-center gap-2 text-sm text-warm-500 dark:text-warm-400 hover:text-terracotta-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    All Programs
                </a>
            </div>
        </div>

        {{-- ── Apply Form ──────────────────────────────────────────────── --}}
        @if($isAccepting)
        <div id="apply" class="mt-16 max-w-2xl mx-auto">
            <div class="card p-8 md:p-10">
                <h2 class="font-serif text-3xl text-warm-800 dark:text-warm-100 mb-2 text-center">Apply for This Program</h2>
                <p class="text-warm-500 dark:text-warm-400 text-center mb-8">Complete the form below and our team will contact you within 48 hours to discuss your application.</p>

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="subject" value="YTT Application: {{ $program->title }}">
                    <input type="hidden" name="program_id" value="{{ $program->id }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" id="name" name="name" required class="form-input" placeholder="Your full name"
                                   value="{{ auth()->user()?->name }}">
                        </div>
                        <div>
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" id="email" name="email" required class="form-input" placeholder="your@email.com"
                                   value="{{ auth()->user()?->email }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-input" placeholder="+91 98765 43210">
                        </div>
                        <div>
                            <label for="country" class="form-label">Country</label>
                            <input type="text" id="country" name="country" class="form-input" placeholder="Your country">
                        </div>
                    </div>

                    <div>
                        <label for="experience" class="form-label">Years of Yoga Practice</label>
                        <select id="experience" name="yoga_experience" class="form-input">
                            <option value="">Select</option>
                            <option>Less than 1 year</option>
                            <option>1–2 years</option>
                            <option>2–5 years</option>
                            <option>5–10 years</option>
                            <option>10+ years</option>
                        </select>
                    </div>

                    @if($program->price_in_person && $program->price_online)
                    <div>
                        <label for="format_pref" class="form-label">Preferred Format</label>
                        <select id="format_pref" name="format_preference" class="form-input">
                            <option>In-Person Residential (₹{{ number_format($program->price_in_person) }})</option>
                            <option>Online / Live-Stream (₹{{ number_format($program->price_online) }})</option>
                        </select>
                    </div>
                    @endif

                    <div>
                        <label for="motivation" class="form-label">Why do you want to become a yoga teacher?</label>
                        <textarea id="motivation" name="message" rows="4" required
                                  class="form-input resize-none"
                                  placeholder="Share your yoga journey and motivations..."></textarea>
                    </div>

                    <button type="submit" class="btn-primary w-full btn-lg">
                        Submit Application
                    </button>
                    <p class="text-xs text-warm-400 text-center">No payment required at this stage. We'll be in touch within 48 hours.</p>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
