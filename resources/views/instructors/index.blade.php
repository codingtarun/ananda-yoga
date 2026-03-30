@extends('layouts.app')

@section('title', 'Our Instructors — Ananda Yoga Studio')
@section('meta_description', 'Meet our world-class yoga instructors at Ananda Yoga Studio. Certified teachers with decades of experience in Hatha, Vinyasa, Yin, and more.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative min-h-[60vh] flex items-center overflow-hidden bg-warm-800">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1545205597-3d9d02c29597?w=1920&q=80"
             alt="Yoga instructors in practice"
             class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-b from-warm-900/70 via-warm-900/50 to-warm-900/80"></div>
    </div>

    {{-- Decorative blobs --}}
    <div class="absolute top-1/3 left-1/4 w-72 h-72 rounded-full bg-terracotta-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/3 right-1/4 w-56 h-56 rounded-full bg-gold-400/10 blur-3xl pointer-events-none"></div>

    <div class="container-yoga relative z-10 py-20 text-center">
        <p class="section-eyebrow text-terracotta-400 mb-4">The Heart of Ananda</p>
        <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl text-white leading-tight mb-6">
            Meet Our <span class="text-terracotta-400 italic">Teachers</span>
        </h1>
        <p class="text-xl text-warm-200 leading-relaxed max-w-2xl mx-auto">
            Our instructors bring decades of dedicated practice and a deep love for the ancient science of yoga. Each one a guide on the path.
        </p>
    </div>

    <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-warm-50 dark:from-warm-900 to-transparent"></div>
</section>

{{-- ── Stats Bar ────────────────────────────────────────────────────────── --}}
<section class="bg-white dark:bg-warm-800 border-b border-warm-100 dark:border-warm-700">
    <div class="container-yoga">
        <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-warm-100 dark:divide-warm-700">
            @foreach([
                ['value' => $instructors->count(), 'label' => 'Expert Teachers'],
                ['value' => '15+', 'label' => 'Yoga Styles'],
                ['value' => '10+', 'label' => 'Avg. Years Experience'],
                ['value' => '20+', 'label' => 'Certifications Held'],
            ] as $stat)
            <div class="py-8 px-6 text-center">
                <p class="font-serif text-3xl font-bold text-terracotta-500 mb-1">{{ $stat['value'] }}</p>
                <p class="text-sm text-warm-500 dark:text-warm-400">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Instructors Grid ─────────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">

        {{-- Section Header --}}
        <x-section-header
            eyebrow="Our Faculty"
            title="Guides on Your Yoga Journey"
            subtitle="Every instructor at Ananda is more than a teacher — they are lifelong students of yoga who bring authentic lineage, personal transformation, and genuine care to every class." />

        {{-- Instructor Cards Grid --}}
        @if($instructors->isEmpty())
            <div class="text-center py-20">
                <div class="w-20 h-20 rounded-full bg-warm-100 dark:bg-warm-700 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-warm-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-2xl text-warm-700 dark:text-warm-200 mb-2">Instructors Coming Soon</h3>
                <p class="text-warm-500 dark:text-warm-400">Our talented teaching faculty will be listed here shortly.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($instructors as $instructor)
                    <x-instructor-card :instructor="$instructor" />
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ── Philosophy Strip ─────────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-800 dark:bg-warm-900 text-white overflow-hidden relative">
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 left-0 w-96 h-96 rounded-full bg-terracotta-400 -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-72 h-72 rounded-full bg-gold-400 translate-x-1/3 translate-y-1/3"></div>
    </div>

    <div class="container-yoga relative z-10 text-center">
        <p class="section-eyebrow text-terracotta-400 mb-4">Our Teaching Philosophy</p>
        <blockquote class="font-serif text-2xl md:text-3xl lg:text-4xl text-warm-100 leading-relaxed max-w-4xl mx-auto italic mb-8">
            "A teacher is not someone who stands above you — they are someone who walks alongside you, holding the lamp until you can carry it yourself."
        </blockquote>
        <p class="text-warm-400 text-sm">— Ananda Yoga Studio</p>
    </div>
</section>

{{-- ── Teach With Us ────────────────────────────────────────────────────── --}}
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga">
        <div class="bg-gradient-to-br from-terracotta-50 to-warm-100 dark:from-warm-700 dark:to-warm-700 rounded-3xl p-10 md:p-16 text-center">
            <p class="section-eyebrow mb-3">Join Our Faculty</p>
            <h2 class="font-serif text-3xl md:text-4xl text-warm-800 dark:text-warm-100 mb-4">Are You a Certified Yoga Teacher?</h2>
            <p class="text-warm-500 dark:text-warm-400 max-w-xl mx-auto mb-8 text-lg leading-relaxed">
                We are always looking for passionate, experienced instructors to join the Ananda family. Teach in-studio or online, and be part of something meaningful.
            </p>
            <a href="{{ route('contact') }}" class="btn-primary btn-lg inline-flex">
                Get in Touch
            </a>
        </div>
    </div>
</section>

@endsection
