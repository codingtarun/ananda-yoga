@extends('layouts.app')

@section('title', 'Yoga Teacher Training — 200hr & 300hr YTT | Ananda Yoga Studio')
@section('meta_description', 'Get certified as a yoga teacher with Ananda Yoga Studio. Yoga Alliance accredited 200hr and 300hr YTT programs in Rishikesh. Transform your practice and life.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative min-h-[70vh] flex items-center overflow-hidden bg-warm-900">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=1920&q=80"
             alt="Yoga teacher training in Rishikesh"
             class="w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-r from-warm-900/90 via-warm-900/60 to-warm-800/30"></div>
    </div>
    <div class="absolute top-1/4 right-1/4 w-80 h-80 rounded-full bg-gold-400/10 blur-3xl pointer-events-none"></div>

    <div class="container-yoga relative z-10 py-20">
        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-gold-500/20 backdrop-blur-sm border border-gold-400/30 rounded-full px-4 py-2 mb-7">
                <svg class="w-4 h-4 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
                <span class="text-gold-300 text-sm font-medium">Yoga Alliance Accredited Programs</span>
            </div>

            <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl text-white leading-tight mb-5">
                Become a<br>
                <span class="text-gold-400 italic">Yoga Teacher</span>
            </h1>
            <p class="text-warm-200 text-xl leading-relaxed mb-8 max-w-lg">
                Deepen your practice. Find your calling. Our internationally accredited teacher training programs in Rishikesh will change everything.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#programs" class="btn-primary btn-lg">
                    View Programs
                </a>
                <a href="{{ route('contact') }}" class="btn-ghost btn-lg border-white/30 text-white hover:bg-white/10">
                    Ask a Question
                </a>
            </div>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-warm-50 dark:from-warm-900 to-transparent"></div>
</section>

{{-- ── Why Get Certified ────────────────────────────────────────────────── --}}
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga">
        <x-section-header
            eyebrow="Why Train with Ananda"
            title="More Than a Certificate"
            subtitle="Our teacher training is a deep personal journey — not just a qualification. Students leave with unshakeable confidence, authentic knowledge, and a lifelong community." />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- Yoga Alliance Accredited --}}
            <div class="card p-6 flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-sage-50 dark:bg-sage-900/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-2">Yoga Alliance Accredited</h3>
                    <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">Our programs meet the global standard. Your certification is recognized worldwide.</p>
                </div>
            </div>

            {{-- Authentic Lineage --}}
            <div class="card p-6 flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-terracotta-50 dark:bg-terracotta-900/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 01-2.031.352 5.989 5.989 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 4.971z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-2">Authentic Lineage</h3>
                    <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">Rooted in classical Hatha and Ashtanga traditions. We teach yoga as it was intended.</p>
                </div>
            </div>

            {{-- Sacred Rishikesh --}}
            <div class="card p-6 flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-gold-50 dark:bg-gold-900/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-2">Sacred Rishikesh</h3>
                    <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">Train where yoga was born. The energy of the Ganges and Himalayas is unmatched.</p>
                </div>
            </div>

            {{-- Small Batches --}}
            <div class="card p-6 flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-sage-50 dark:bg-sage-900/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-2">Small Batches</h3>
                    <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">Maximum 15 students per batch. Personal mentorship, not mass production.</p>
                </div>
            </div>

            {{-- Global Community --}}
            <div class="card p-6 flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-terracotta-50 dark:bg-terracotta-900/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.893 13.393l-1.135-1.135a2.252 2.252 0 01-.421-.585l-1.08-2.16a.414.414 0 00-.663-.107.827.827 0 01-.812.21l-1.273-.363a.89.89 0 00-.738 1.595l.587.39c.59.395.674 1.23.172 1.732l-.2.2c-.212.212-.33.498-.33.796v.41c0 .409-.11.809-.32 1.158l-1.315 2.191a2.11 2.11 0 01-1.81 1.025 1.055 1.055 0 01-1.055-1.055v-1.172c0-.92-.56-1.747-1.414-2.089l-.655-.261a2.25 2.25 0 01-1.383-2.46l.007-.042a2.25 2.25 0 01.29-.787l.09-.15a2.25 2.25 0 012.37-1.048l1.178.236a1.125 1.125 0 001.302-.795l.208-.73a1.125 1.125 0 00-.578-1.315l-.665-.332-.091.091a2.25 2.25 0 01-1.591.659h-.18c-.249 0-.487.1-.662.274a.931.931 0 01-1.458-1.137l1.279-2.132"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 12a9.75 9.75 0 11-19.5 0 9.75 9.75 0 0119.5 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-2">Global Community</h3>
                    <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">Join 500+ Ananda graduates teaching across 40+ countries worldwide.</p>
                </div>
            </div>

            {{-- Career Support --}}
            <div class="card p-6 flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-gold-50 dark:bg-gold-900/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-2">Career Support</h3>
                    <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">Job placement assistance, resume guidance, and studio partnership programs.</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── Programs ─────────────────────────────────────────────────────────── --}}
<section id="programs" class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <x-section-header
            eyebrow="Our Programs"
            title="Choose Your Path"
            subtitle="Whether you're stepping onto the teaching path for the first time or deepening an existing practice, we have the right program for you." />

        @if($programs->isEmpty())
            <div class="text-center py-20">
                <div class="w-20 h-20 rounded-full bg-warm-100 dark:bg-warm-700 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-warm-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="font-serif text-2xl text-warm-700 dark:text-warm-200 mb-2">Programs Coming Soon</h3>
                <p class="text-warm-500 dark:text-warm-400 mb-6">New teacher training dates will be announced shortly.</p>
                <a href="{{ route('contact') }}" class="btn-primary inline-flex">Get Notified</a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                @foreach($programs as $program)
                @php
                    $isAccepting = $program->is_accepting_applications ?? true;
                    $hoursLabel = $program->hours >= 300 ? '300hr' : '200hr';
                @endphp
                <article class="card-hover group overflow-hidden flex flex-col relative">
                    {{-- Top color accent --}}
                    <div class="h-1.5 bg-gradient-to-r from-terracotta-500 to-gold-500"></div>

                    <div class="p-8 flex flex-col flex-1">
                        {{-- Header --}}
                        <div class="flex items-start justify-between gap-4 mb-5">
                            <div>
                                <div class="flex flex-wrap gap-2 mb-3">
                                    <span class="bg-terracotta-100 dark:bg-terracotta-900/30 text-terracotta-700 dark:text-terracotta-300 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                                        {{ $hoursLabel }} TTC
                                    </span>
                                    @if($program->format)
                                        <span class="badge-warm">{{ ucfirst($program->format) }}</span>
                                    @endif
                                    @if($isAccepting)
                                        <span class="badge-sage">Applications Open</span>
                                    @else
                                        <span class="bg-warm-100 dark:bg-warm-700 text-warm-500 dark:text-warm-400 text-xs font-medium px-2.5 py-0.5 rounded-full">Applications Closed</span>
                                    @endif
                                </div>
                                <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 leading-tight">
                                    {{ $program->title }}
                                </h2>
                            </div>
                        </div>

                        @if($program->description)
                            <p class="text-warm-500 dark:text-warm-400 text-sm leading-relaxed mb-5 line-clamp-3">
                                {{ Str::limit($program->description, 200) }}
                            </p>
                        @endif

                        {{-- Stats grid --}}
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                            @if($program->hours)
                            <div class="text-center p-3 bg-warm-50 dark:bg-warm-700 rounded-xl">
                                <p class="font-serif text-xl font-bold text-terracotta-500">{{ $program->hours }}</p>
                                <p class="text-xs text-warm-400 mt-0.5">Hours</p>
                            </div>
                            @endif
                            @if($program->duration_label ?? $program->duration_days)
                            <div class="text-center p-3 bg-warm-50 dark:bg-warm-700 rounded-xl">
                                <p class="font-serif text-xl font-bold text-gold-600">{{ $program->duration_label ?? ($program->duration_days . 'd') }}</p>
                                <p class="text-xs text-warm-400 mt-0.5">Duration</p>
                            </div>
                            @endif
                            @if($program->capacity)
                            <div class="text-center p-3 bg-warm-50 dark:bg-warm-700 rounded-xl">
                                <p class="font-serif text-xl font-bold text-sage-600">{{ $program->capacity }}</p>
                                <p class="text-xs text-warm-400 mt-0.5">Max Students</p>
                            </div>
                            @endif
                            @if($program->price_in_person)
                            <div class="text-center p-3 bg-warm-50 dark:bg-warm-700 rounded-xl">
                                <p class="font-serif text-lg font-bold text-warm-800 dark:text-warm-100">₹{{ number_format($program->price_in_person / 1000) }}k</p>
                                <p class="text-xs text-warm-400 mt-0.5">From</p>
                            </div>
                            @endif
                        </div>

                        {{-- Lead Instructor --}}
                        @if($program->leadInstructor)
                        <div class="flex items-center gap-3 mb-5 p-3 bg-warm-50 dark:bg-warm-700 rounded-xl">
                            <img src="{{ $program->leadInstructor->avatar_url }}"
                                 alt="{{ $program->leadInstructor->name }}"
                                 class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <p class="text-xs text-warm-400">Lead Instructor</p>
                                <p class="text-sm font-semibold text-warm-700 dark:text-warm-200">{{ $program->leadInstructor->name }}</p>
                            </div>
                        </div>
                        @endif

                        {{-- Accreditations --}}
                        @if($program->accreditations && count($program->accreditations) > 0)
                        <div class="flex flex-wrap gap-2 mb-5">
                            @foreach($program->accreditations as $acc)
                                <span class="badge-gold text-xs">{{ $acc }}</span>
                            @endforeach
                        </div>
                        @endif

                        {{-- Start Date + CTA --}}
                        <div class="flex items-center justify-between pt-5 border-t border-warm-100 dark:border-warm-700 mt-auto">
                            @if($program->start_date)
                            <div>
                                <p class="text-xs text-warm-400">Next batch</p>
                                <p class="text-sm font-semibold text-warm-700 dark:text-warm-200">
                                    {{ \Carbon\Carbon::parse($program->start_date)->format('M j, Y') }}
                                </p>
                            </div>
                            @else
                            <div></div>
                            @endif
                            <a href="{{ route('teacher-training.show', $program->slug) }}"
                               class="{{ $isAccepting ? 'btn-primary' : 'btn-secondary' }} text-sm">
                                {{ $isAccepting ? 'Apply Now' : 'Learn More' }}
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ── FAQ Accordion ────────────────────────────────────────────────────── --}}
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga max-w-3xl">
        <x-section-header
            eyebrow="Common Questions"
            title="Frequently Asked Questions" />

        <div x-data="{ open: null }" class="space-y-3">
            @foreach([
                ['q' => 'Do I need to be an advanced practitioner to join?', 'a' => 'Not at all. We welcome students with at least 1–2 years of consistent practice. The 200hr is designed to build from a solid foundation, and our instructors will support you throughout.'],
                ['q' => 'Is your certification recognized internationally?', 'a' => 'Yes. All our programs are registered with Yoga Alliance (USA), the globally recognized standard body. Your RYT-200 or RYT-300 credential is accepted worldwide.'],
                ['q' => 'Can I do the training online?', 'a' => 'We offer hybrid options where foundational modules can be completed online, with in-person intensives in Rishikesh. Fully online programs are also available for select curricula.'],
                ['q' => 'What language is the training conducted in?', 'a' => 'All training is conducted in English. Sanskrit terminology is introduced throughout as part of your yogic education.'],
                ['q' => 'Is accommodation included in the fee?', 'a' => 'Accommodation and three vegetarian meals per day are included in all in-person residential programs. Check the specific program page for details.'],
                ['q' => 'What happens if I cannot complete the training?', 'a' => 'Life happens. If you need to withdraw, we offer a credit policy allowing you to complete the remaining hours in a future batch within 12 months. Please refer to our refund policy for details.'],
            ] as $idx => $faq)
            <div class="card overflow-hidden">
                <button @click="open === {{ $idx }} ? open = null : open = {{ $idx }}"
                        class="w-full text-left flex items-center justify-between gap-4 p-5 hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors"
                        :aria-expanded="open === {{ $idx }}">
                    <span class="font-semibold text-warm-800 dark:text-warm-100 text-sm leading-relaxed pr-4">{{ $faq['q'] }}</span>
                    <svg class="w-5 h-5 text-terracotta-500 shrink-0 transition-transform duration-300"
                         :class="open === {{ $idx }} ? 'rotate-45' : ''"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </button>
                <div x-show="open === {{ $idx }}"
                     x-collapse
                     x-cloak
                     class="px-5 pb-5 text-sm text-warm-500 dark:text-warm-400 leading-relaxed border-t border-warm-100 dark:border-warm-700 pt-4">
                    {{ $faq['a'] }}
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <p class="text-warm-500 dark:text-warm-400 mb-4">Still have questions?</p>
            <a href="{{ route('contact') }}" class="btn-primary inline-flex">Talk to Our Team</a>
        </div>
    </div>
</section>

@endsection
