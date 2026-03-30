@extends('layouts.app')

@section('title', 'About Ananda Yoga Studio — Our Story, Mission & Teachers')
@section('meta_description', 'Ananda Yoga Studio was founded in 2014 in Rishikesh. Our mission: make authentic yoga accessible to all. Meet our world-class instructors and discover our philosophy.')

@section('content')

{{-- ── Mission Hero ─────────────────────────────────────────────────────── --}}
<section class="relative min-h-[60vh] flex items-center overflow-hidden bg-warm-800">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=1920&q=80"
             alt="Ananda Yoga Studio — our story"
             class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-warm-900/80 to-warm-800/40"></div>
    </div>
    <div class="container-yoga relative z-10 py-20">
        <div class="max-w-2xl">
            <p class="section-eyebrow text-terracotta-400 mb-4">Our Story</p>
            <h1 class="font-serif text-5xl sm:text-6xl text-white leading-tight mb-6">
                Where Ancient<br>
                <span class="text-terracotta-400 italic">Wisdom Lives</span>
            </h1>
            <p class="text-warm-200 text-xl leading-relaxed max-w-lg">
                Founded in 2014 in the spiritual heart of Rishikesh, Ananda was born from a single belief: yoga, in its full depth, belongs to everyone.
            </p>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-warm-50 dark:from-warm-900 to-transparent"></div>
</section>

{{-- ── Story Section ────────────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div>
                <p class="section-eyebrow mb-4">Founded 2014 · Rishikesh</p>
                <h2 class="font-serif text-3xl md:text-4xl text-warm-800 dark:text-warm-100 leading-tight mb-6">
                    A Studio Born from the Ganges
                </h2>
                <div class="space-y-4 text-warm-600 dark:text-warm-300 leading-relaxed">
                    <p>
                        In 2014, our founder <strong class="text-warm-800 dark:text-warm-100">Meera Sharma</strong> returned to her home in Rishikesh after 12 years of practice and study under masters in India and abroad. She had one vision: to create a space where yoga was taught as it was always meant to be — as a complete science of transformation, not just exercise.
                    </p>
                    <p>
                        Ananda (meaning <em>bliss</em> in Sanskrit) began as a small shala on Laxman Jhula Road with 8 students and a wooden floor overlooking the river. A decade later, we have taught over 3,000 students from 50+ countries, trained 200+ teachers, and built an online community that spans the globe.
                    </p>
                    <p>
                        We are humbled and grateful. And we are just beginning.
                    </p>
                </div>

                <div class="flex flex-wrap gap-6 mt-8 pt-8 border-t border-warm-200 dark:border-warm-700">
                    @foreach([['value' => '2014', 'label' => 'Founded'], ['value' => '10+', 'label' => 'Years of Teaching'], ['value' => '3000+', 'label' => 'Students Taught'], ['value' => '50+', 'label' => 'Countries Reached']] as $stat)
                    <div>
                        <p class="font-serif text-3xl font-bold text-terracotta-500">{{ $stat['value'] }}</p>
                        <p class="text-sm text-warm-400">{{ $stat['label'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="relative">
                <div class="grid grid-cols-2 gap-4">
                    <img src="https://images.unsplash.com/photo-1588286840104-8957b019727f?w=600&q=80"
                         alt="Studio interior"
                         class="w-full h-48 object-cover rounded-2xl">
                    <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600&q=80"
                         alt="Yoga class"
                         class="w-full h-48 object-cover rounded-2xl mt-8">
                    <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=600&q=80"
                         alt="Teacher training"
                         class="w-full h-48 object-cover rounded-2xl -mt-4">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80"
                         alt="Rishikesh Ganges"
                         class="w-full h-48 object-cover rounded-2xl mt-4">
                </div>
                {{-- Decorative --}}
                <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-terracotta-100 dark:bg-terracotta-900/30 rounded-2xl -z-10"></div>
                <div class="absolute -top-4 -right-4 w-16 h-16 bg-gold-100 dark:bg-gold-900/30 rounded-xl -z-10"></div>
            </div>
        </div>
    </div>
</section>

{{-- ── Values ───────────────────────────────────────────────────────────── --}}
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga">
        <x-section-header
            eyebrow="What We Stand For"
            title="Our Philosophy & Values"
            subtitle="These four principles guide everything we do — from how we teach to how we greet each student at the door." />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Authenticity --}}
            <div class="card p-7 flex items-start gap-5">
                <div class="w-12 h-12 rounded-2xl bg-terracotta-50 dark:bg-terracotta-900/20 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-terracotta-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-2">Authenticity</h3>
                    <p class="text-warm-500 dark:text-warm-400 leading-relaxed">We teach yoga in its full dimension — philosophy, pranayama, meditation, and asana — rooted in authentic lineage, not trend.</p>
                </div>
            </div>

            {{-- Accessibility --}}
            <div class="card p-7 flex items-start gap-5">
                <div class="w-12 h-12 rounded-2xl bg-sage-50 dark:bg-sage-900/20 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-sage-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-2">Accessibility</h3>
                    <p class="text-warm-500 dark:text-warm-400 leading-relaxed">Every body is a yoga body. We design classes, pricing, and language to welcome students of all backgrounds, ages, and abilities.</p>
                </div>
            </div>

            {{-- Community --}}
            <div class="card p-7 flex items-start gap-5">
                <div class="w-12 h-12 rounded-2xl bg-gold-50 dark:bg-gold-900/20 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-2">Community</h3>
                    <p class="text-warm-500 dark:text-warm-400 leading-relaxed">Yoga has always been practiced in community. At Ananda, you are never alone — whether you practice in Rishikesh or from your living room.</p>
                </div>
            </div>

            {{-- Transformation --}}
            <div class="card p-7 flex items-start gap-5">
                <div class="w-12 h-12 rounded-2xl bg-warm-100 dark:bg-warm-700 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-warm-600 dark:text-warm-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-2">Transformation</h3>
                    <p class="text-warm-500 dark:text-warm-400 leading-relaxed">We believe yoga is medicine. Our highest aim is not the perfect pose — it is the lasting change that happens off the mat.</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── Instructors ──────────────────────────────────────────────────────── --}}
@if(isset($instructors) && $instructors->isNotEmpty())
<section class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <x-section-header
            eyebrow="Our Faculty"
            title="The Faces of Ananda"
            subtitle="Each of our instructors brings a unique journey, lineage, and love of yoga. Together, they offer a spectrum of approaches and traditions." />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
            @foreach($instructors->take(8) as $instructor)
                <x-instructor-card :instructor="$instructor" />
            @endforeach
        </div>

        @if($instructors->count() > 8)
        <div class="text-center">
            <a href="{{ route('instructors.index') }}" class="btn-secondary inline-flex items-center gap-2">
                Meet All {{ $instructors->count() }} Instructors
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        @endif
    </div>
</section>
@endif

{{-- ── Testimonials ─────────────────────────────────────────────────────── --}}
@if(isset($testimonials) && $testimonials->isNotEmpty())
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga">
        <x-section-header
            eyebrow="Student Stories"
            title="What Our Community Says" />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($testimonials->take(6) as $testimonial)
                <x-testimonial-card :testimonial="$testimonial" />
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('testimonials') }}" class="btn-secondary inline-flex">View All Stories</a>
        </div>
    </div>
</section>
@endif

{{-- ── Visit Us ─────────────────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
            <div>
                <p class="section-eyebrow mb-3">Find Us in Rishikesh</p>
                <h2 class="font-serif text-3xl md:text-4xl text-warm-800 dark:text-warm-100 mb-5">
                    Visit the Studio
                </h2>

                <div class="space-y-5 mb-8">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-terracotta-100 dark:bg-terracotta-900/30 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-warm-700 dark:text-warm-200">Address</p>
                            <p class="text-warm-500 dark:text-warm-400 text-sm leading-relaxed">
                                Ananda Yoga Studio<br>
                                Laxman Jhula Road, Near Ram Jhula<br>
                                Rishikesh, Uttarakhand 249302, India
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-sage-100 dark:bg-sage-900/30 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-warm-700 dark:text-warm-200">Studio Hours</p>
                            <div class="text-warm-500 dark:text-warm-400 text-sm space-y-1 mt-1">
                                <p>Mon–Fri: 6:00 AM – 8:00 PM</p>
                                <p>Saturday: 7:00 AM – 6:00 PM</p>
                                <p>Sunday: 7:00 AM – 12:00 PM</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-warm-700 dark:text-warm-200">Contact</p>
                            <p class="text-warm-500 dark:text-warm-400 text-sm mt-1">
                                <a href="tel:+919876543210" class="hover:text-terracotta-500 transition-colors">+91 98765 43210</a><br>
                                <a href="mailto:hello@anandayoga.in" class="hover:text-terracotta-500 transition-colors">hello@anandayoga.in</a>
                            </p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('contact') }}" class="btn-primary inline-flex">Get in Touch</a>
            </div>

            {{-- Map placeholder --}}
            <div class="relative rounded-3xl overflow-hidden bg-warm-200 dark:bg-warm-700 h-80 lg:h-full min-h-[300px] flex items-center justify-center">
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80"
                     alt="Rishikesh landscape"
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-warm-900/30 flex items-center justify-center">
                    <div class="text-center text-white">
                        <div class="w-12 h-12 rounded-full bg-terracotta-500 flex items-center justify-center mx-auto mb-3 shadow-lg">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                        </div>
                        <p class="font-semibold">Ananda Yoga Studio</p>
                        <p class="text-sm text-white/70">Rishikesh, Uttarakhand</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
