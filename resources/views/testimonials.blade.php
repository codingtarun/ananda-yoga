@extends('layouts.app')

@section('title', 'Student Stories & Testimonials — Ananda Yoga Studio')
@section('meta_description', 'Hear from students whose lives have been transformed through yoga at Ananda Yoga Studio. Real stories from real people across 50+ countries.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="bg-warm-800 py-20 text-center relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-1/4 left-1/3 w-64 h-64 rounded-full bg-gold-400/10 blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/3 w-48 h-48 rounded-full bg-terracotta-400/10 blur-3xl pointer-events-none"></div>
    </div>
    <div class="container-yoga relative z-10">
        <p class="section-eyebrow text-gold-400 mb-4">Real Stories, Real Transformation</p>
        <h1 class="font-serif text-5xl md:text-6xl text-white mb-5">
            Voices from the <span class="text-gold-400 italic">Community</span>
        </h1>
        <p class="text-warm-300 text-xl max-w-2xl mx-auto">
            Over 3,000 students from 50+ countries have practiced with us. These are their stories.
        </p>
    </div>
</section>

{{-- ── Stats Bar ────────────────────────────────────────────────────────── --}}
<section class="bg-white dark:bg-warm-800 border-b border-warm-100 dark:border-warm-700">
    <div class="container-yoga">
        <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-warm-100 dark:divide-warm-700">
            @foreach([
                ['value' => '3,000+', 'label' => 'Students Worldwide'],
                ['value' => '50+', 'label' => 'Countries Represented'],
                ['value' => '4.9/5', 'label' => 'Average Rating'],
                ['value' => '98%', 'label' => 'Recommend to Friends'],
            ] as $stat)
            <div class="py-8 px-6 text-center">
                <p class="font-serif text-3xl font-bold text-terracotta-500 mb-1">{{ $stat['value'] }}</p>
                <p class="text-sm text-warm-500 dark:text-warm-400">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Testimonials Grid ────────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">

        @if($testimonials->isEmpty())
            <div class="text-center py-20">
                <div class="w-20 h-20 rounded-full bg-warm-100 dark:bg-warm-700 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-warm-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-2xl text-warm-700 dark:text-warm-200 mb-2">Stories Coming Soon</h3>
                <p class="text-warm-500 dark:text-warm-400">Be the first to share your Ananda experience!</p>
            </div>
        @else
            {{-- Masonry-like grid using CSS columns --}}
            <div class="columns-1 sm:columns-2 lg:columns-3 gap-5 space-y-5">
                @foreach($testimonials as $testimonial)
                <div class="break-inside-avoid">
                    <x-testimonial-card :testimonial="$testimonial" />
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($testimonials->hasPages())
                <div class="mt-10">
                    {{ $testimonials->links() }}
                </div>
            @endif
        @endif
    </div>
</section>

{{-- ── Submit Story CTA ─────────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-800 relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-0 w-80 h-80 rounded-full bg-gold-400/10 blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    </div>
    <div class="container-yoga relative z-10 text-center">
        <p class="section-eyebrow text-gold-400 mb-3">Share Your Journey</p>
        <h2 class="font-serif text-3xl md:text-4xl text-white mb-4">
            Has Yoga Changed Your Life?
        </h2>
        <p class="text-warm-300 text-lg max-w-xl mx-auto mb-8 leading-relaxed">
            We'd love to hear your story. Whether it's a single class that shifted something, or years of transformation — your words inspire the next student stepping onto the mat.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            @auth
                <a href="{{ route('contact') }}" class="btn-primary btn-lg">Share Your Story</a>
            @else
                <a href="{{ route('register') }}" class="btn-primary btn-lg">Join the Community</a>
                <a href="{{ route('contact') }}" class="btn-ghost btn-lg border-white/30 text-white hover:bg-white/10">Submit a Testimonial</a>
            @endauth
        </div>
    </div>
</section>

@endsection
