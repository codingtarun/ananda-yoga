@extends('layouts.app')

@section('title', 'New to Yoga? Start Here — Ananda Yoga Studio')
@section('meta_description', 'New to yoga? We\'ll walk you through everything. What to expect, what to bring, common myths debunked, and how to get started at Ananda Yoga Studio.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="relative min-h-[60vh] flex items-center overflow-hidden bg-warm-800">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1588286840104-8957b019727f?w=1920&q=80"
             alt="New yoga student"
             class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-warm-900/80 to-warm-800/40"></div>
    </div>
    <div class="container-yoga relative z-10 py-20">
        <div class="max-w-2xl">
            <p class="section-eyebrow text-sage-400 mb-4">You Belong Here</p>
            <h1 class="font-serif text-5xl sm:text-6xl text-white leading-tight mb-5">
                New to <span class="text-sage-400 italic">Yoga?</span><br>
                Perfect.
            </h1>
            <p class="text-warm-200 text-xl leading-relaxed mb-8 max-w-lg">
                Every yoga teacher was once a beginner. This page is your gentle guide to stepping onto the mat with confidence — no flexibility required.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('schedule') }}" class="btn-sage btn-lg">Find a Beginner Class</a>
                <a href="{{ route('register') }}" class="btn-ghost btn-lg border-white/30 text-white hover:bg-white/10">Create Free Account</a>
            </div>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-12 bg-gradient-to-t from-warm-50 dark:from-warm-900 to-transparent"></div>
</section>

{{-- ── Common Myths ─────────────────────────────────────────────────────── --}}
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga">
        <x-section-header
            eyebrow="Let's Clear the Air"
            title="Debunking Yoga Myths"
            subtitle="The biggest things that stop people from starting yoga aren't real obstacles — they're myths. Let us bust them." />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach([
                ['myth' => '"I\'m not flexible enough for yoga"', 'truth' => 'Yoga is how you become flexible — not a prerequisite for it. Show up as you are. The mat meets you exactly there.'],
                ['myth' => '"Yoga is only for women / young people"', 'truth' => 'Yoga is practiced by people of all genders, ages, and abilities. Our oldest student is 74. Our youngest is 16.'],
                ['myth' => '"I\'m not spiritual / I\'m too spiritual"', 'truth' => 'Yoga is a spectrum. You can practice purely for physical health, or explore its philosophical depths. You choose.'],
                ['myth' => '"I can\'t sit still for meditation"', 'truth' => 'We start small. Even 3 minutes of stillness is a win. Most of our class time is movement — sitting comes gradually.'],
                ['myth' => '"Yoga won\'t give me a real workout"', 'truth' => 'Try a 90-minute Ashtanga class and revisit that thought. Yoga builds real strength, endurance, and cardio capacity.'],
                ['myth' => '"I have a bad back / injury"', 'truth' => 'Many people come to yoga because of an injury. With proper guidance, yoga is one of the best therapies for the spine.'],
            ] as $myth)
            <div class="card p-6">
                <div class="flex items-start gap-3 mb-3">
                    <div class="w-8 h-8 rounded-full bg-red-100 dark:bg-red-900/20 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-warm-600 dark:text-warm-300 italic">{{ $myth['myth'] }}</p>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-sage-100 dark:bg-sage-900/30 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">{{ $myth['truth'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── What to Expect ───────────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <x-section-header
            eyebrow="Your First Class"
            title="What to Expect"
            subtitle="Walking into your first yoga class can feel daunting. Here's exactly what will happen so you can arrive relaxed." />

        <div class="max-w-3xl mx-auto space-y-0">

            {{-- Step 01 --}}
            <div class="flex gap-5 md:gap-8 relative pb-8">
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl bg-terracotta-100 dark:bg-terracotta-900/30 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1 w-px bg-warm-200 dark:bg-warm-700 mt-2"></div>
                </div>
                <div class="flex-1 pb-2">
                    <span class="text-xs font-bold text-terracotta-400 uppercase tracking-widest">Step 01</span>
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mt-1 mb-2">Arrive 10–15 Minutes Early</h3>
                    <p class="text-warm-500 dark:text-warm-400 leading-relaxed text-sm md:text-base">This gives you time to find a spot, set up your mat, and let us know it's your first class. We'll introduce you to the teacher who will offer personal guidance.</p>
                </div>
            </div>

            {{-- Step 02 --}}
            <div class="flex gap-5 md:gap-8 relative pb-8">
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl bg-terracotta-100 dark:bg-terracotta-900/30 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1 w-px bg-warm-200 dark:bg-warm-700 mt-2"></div>
                </div>
                <div class="flex-1 pb-2">
                    <span class="text-xs font-bold text-terracotta-400 uppercase tracking-widest">Step 02</span>
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mt-1 mb-2">The Class Begins with Breathing</h3>
                    <p class="text-warm-500 dark:text-warm-400 leading-relaxed text-sm md:text-base">Most classes open with pranayama (breathing exercises) and gentle warm-up. This signals to your body and mind that it's time to slow down.</p>
                </div>
            </div>

            {{-- Step 03 --}}
            <div class="flex gap-5 md:gap-8 relative pb-8">
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl bg-terracotta-100 dark:bg-terracotta-900/30 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                        </svg>
                    </div>
                    <div class="flex-1 w-px bg-warm-200 dark:bg-warm-700 mt-2"></div>
                </div>
                <div class="flex-1 pb-2">
                    <span class="text-xs font-bold text-terracotta-400 uppercase tracking-widest">Step 03</span>
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mt-1 mb-2">Flowing Through Poses (Asana)</h3>
                    <p class="text-warm-500 dark:text-warm-400 leading-relaxed text-sm md:text-base">The teacher will guide you through a sequence of postures, offering modifications for every level. Never push through pain — always listen to your body.</p>
                </div>
            </div>

            {{-- Step 04 --}}
            <div class="flex gap-5 md:gap-8 relative pb-0">
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl bg-terracotta-100 dark:bg-terracotta-900/30 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex-1 pb-2">
                    <span class="text-xs font-bold text-terracotta-400 uppercase tracking-widest">Step 04</span>
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mt-1 mb-2">Savasana — the Best Part</h3>
                    <p class="text-warm-500 dark:text-warm-400 leading-relaxed text-sm md:text-base">Every class ends with a few minutes of lying down in complete stillness. This is when the body integrates everything it has experienced. Don't skip it!</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── Getting Started Guide ────────────────────────────────────────────── --}}
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga">
        <x-section-header
            eyebrow="Your 4-Step Path"
            title="How to Get Started at Ananda"
            subtitle="From your very first visit to becoming a confident practitioner — here is your roadmap." />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                ['num' => '1', 'title' => 'Create Your Account', 'desc' => 'Sign up for free. No payment needed to browse our schedule, explore the pose library, and watch sample classes.', 'action' => ['label' => 'Register Free', 'url' => 'register'], 'numBg' => 'bg-terracotta-100 dark:bg-terracotta-900/30', 'numText' => 'text-terracotta-600'],
                ['num' => '2', 'title' => 'Book a Beginners Class', 'desc' => 'Look for classes labeled "Beginner" or "All Levels". Hatha and Yin yoga are perfect starting points for new students.', 'action' => ['label' => 'View Schedule', 'url' => 'schedule'], 'numBg' => 'bg-sage-100 dark:bg-sage-900/30', 'numText' => 'text-sage-600'],
                ['num' => '3', 'title' => 'Arrive & Introduce Yourself', 'desc' => 'Let the teacher know it\'s your first class. They will guide you with special attention and ensure you feel safe and welcome.', 'action' => null, 'numBg' => 'bg-gold-100 dark:bg-gold-900/30', 'numText' => 'text-gold-600'],
                ['num' => '4', 'title' => 'Keep Coming Back', 'desc' => 'Yoga is a practice — the benefits compound over time. Even two classes a week creates a profound shift in body and mind.', 'action' => ['label' => 'View Memberships', 'url' => 'pricing'], 'numBg' => 'bg-warm-100 dark:bg-warm-700', 'numText' => 'text-warm-600'],
            ] as $step)
            <div class="card p-6 flex flex-col">
                <div class="w-10 h-10 rounded-xl {{ $step['numBg'] }} flex items-center justify-center mb-4">
                    <span class="font-serif text-xl font-bold {{ $step['numText'] }}">{{ $step['num'] }}</span>
                </div>
                <h3 class="font-semibold text-warm-800 dark:text-warm-100 mb-2">{{ $step['title'] }}</h3>
                <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed flex-1 mb-4">{{ $step['desc'] }}</p>
                @if($step['action'])
                    <a href="{{ route($step['action']['url']) }}" class="btn-secondary text-sm w-full text-center">
                        {{ $step['action']['label'] }}
                    </a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── What to Bring ────────────────────────────────────────────────────── --}}
<section class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga max-w-3xl">
        <x-section-header
            eyebrow="Be Prepared"
            title="What to Bring to Class" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach([
                ['item' => 'Comfortable clothes', 'detail' => 'Stretchy, breathable fabric. No need for special yoga pants — any athletic wear works.', 'bring' => true],
                ['item' => 'An open mind', 'detail' => 'Curiosity and willingness are all you really need. We\'ll handle the rest.', 'bring' => true],
                ['item' => 'Water bottle', 'detail' => 'Stay hydrated! We recommend not eating a heavy meal 2 hours before class.', 'bring' => true],
                ['item' => 'A yoga mat', 'detail' => 'We provide mats at the studio — no need to bring your own when you\'re starting out.', 'bring' => false],
                ['item' => 'Socks / shoes', 'detail' => 'Yoga is practiced barefoot. Leave your shoes at the door!', 'bring' => false],
                ['item' => 'Expectations', 'detail' => 'Come with zero expectations. Every class is different, and every day on the mat is a new beginning.', 'bring' => false],
            ] as $item)
            <div class="card p-4 flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg {{ $item['bring'] ? 'bg-sage-100 dark:bg-sage-900/30' : 'bg-warm-100 dark:bg-warm-700' }} flex items-center justify-center shrink-0">
                    @if($item['bring'])
                        <svg class="w-4 h-4 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    @else
                        <svg class="w-4 h-4 text-warm-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    @endif
                </div>
                <div>
                    <p class="font-semibold text-sm text-warm-800 dark:text-warm-100">
                        {{ $item['item'] }}
                    </p>
                    <p class="text-xs text-warm-500 dark:text-warm-400 mt-0.5 leading-relaxed">{{ $item['detail'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── FAQ ───────────────────────────────────────────────────────────────── --}}
<section class="section-padding bg-white dark:bg-warm-800">
    <div class="container-yoga max-w-2xl">
        <x-section-header eyebrow="FAQ" title="Your Questions, Answered" />

        <div x-data="{ open: null }" class="space-y-3">
            @foreach([
                ['q' => 'How early should I arrive for my first class?', 'a' => 'We recommend arriving 10–15 minutes early. This allows you to find a good spot, fill out a brief health form, and have a quick chat with the teacher.'],
                ['q' => 'What if I can\'t do a pose?', 'a' => 'Simply skip it, rest in Child\'s Pose, or ask the teacher for a modification. Our instructors always offer alternatives — no one is expected to force themselves into a posture.'],
                ['q' => 'How often should I practice as a beginner?', 'a' => 'Even once or twice a week will create noticeable changes within a month. As you build comfort and enjoy it more, many students naturally increase to 3–5 times per week.'],
                ['q' => 'Is yoga suitable if I have health conditions?', 'a' => 'Generally yes, but please inform your teacher of any injuries, conditions, or surgeries. We will adapt your practice accordingly. For serious conditions, consult your doctor first.'],
                ['q' => 'What is the difference between Hatha, Vinyasa, and Yin?', 'a' => 'Hatha is a gentle, slower class — great for beginners. Vinyasa is dynamic and flows with the breath — more athletic. Yin holds poses for several minutes for deep connective tissue work.'],
            ] as $i => $faq)
            <div class="card overflow-hidden">
                <button @click="open === {{ $i }} ? open = null : open = {{ $i }}"
                        class="w-full text-left flex items-center justify-between gap-4 p-5 hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors">
                    <span class="font-semibold text-warm-800 dark:text-warm-100 text-sm leading-relaxed">{{ $faq['q'] }}</span>
                    <svg class="w-5 h-5 text-terracotta-500 shrink-0 transition-transform duration-300"
                         :class="open === {{ $i }} ? 'rotate-45' : ''"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </button>
                <div x-show="open === {{ $i }}" x-collapse x-cloak
                     class="px-5 pb-5 text-sm text-warm-500 dark:text-warm-400 leading-relaxed border-t border-warm-100 dark:border-warm-700 pt-4">
                    {{ $faq['a'] }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── CTA ────────────────────────────────────────────────────────────────── --}}
<section class="section-padding bg-gradient-to-br from-sage-800 to-sage-900 text-white text-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-80 h-80 rounded-full bg-sage-400 -translate-x-1/2 -translate-y-1/2"></div>
    </div>
    <div class="container-yoga relative z-10">
        <h2 class="font-serif text-3xl md:text-4xl text-white mb-4">
            Ready to Begin Your Journey?
        </h2>
        <p class="text-sage-200 text-lg max-w-lg mx-auto mb-8 leading-relaxed">
            Your mat is waiting. Your future self is grateful. Take the first step today.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('register') }}" class="btn-primary btn-lg">Create Free Account</a>
            <a href="{{ route('schedule') }}" class="btn-ghost btn-lg border-white/30 text-white hover:bg-white/10">View Class Schedule</a>
        </div>
    </div>
</section>

@endsection
