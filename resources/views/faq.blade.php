@extends('layouts.app')

@section('title', 'Frequently Asked Questions — Ananda Yoga Studio')
@section('meta_description', 'Find answers to common questions about classes, memberships, retreats, teacher training, and more at Ananda Yoga Studio, Rishikesh.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="bg-warm-800 py-20 text-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 right-1/4 w-64 h-64 rounded-full bg-terracotta-400 -translate-y-1/2"></div>
        <div class="absolute bottom-0 left-1/4 w-48 h-48 rounded-full bg-gold-400 translate-y-1/2"></div>
    </div>
    <div class="container-yoga relative z-10">
        <p class="section-eyebrow text-terracotta-400 mb-4">We've Got Answers</p>
        <h1 class="font-serif text-5xl text-white mb-4">
            Frequently Asked <span class="text-terracotta-400 italic">Questions</span>
        </h1>
        <p class="text-warm-300 text-lg max-w-lg mx-auto">
            Everything you want to know about practicing with us — from your first class to your 500th.
        </p>
    </div>
</section>

{{-- ── FAQ Sections ─────────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga">
        <div class="flex flex-col lg:flex-row gap-10">

            {{-- Sticky Category Nav --}}
            <aside class="lg:w-56 shrink-0">
                <div class="lg:sticky lg:top-24 space-y-1">
                    <p class="text-xs font-semibold uppercase tracking-widest text-warm-400 mb-3 px-3">Categories</p>
                    @foreach(['General', 'Classes', 'Memberships', 'Retreats', 'Teacher Training'] as $cat)
                    <a href="#{{ Str::slug($cat) }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-warm-600 dark:text-warm-300 hover:bg-white dark:hover:bg-warm-800 hover:text-terracotta-600 transition-all group">
                        <span class="w-1.5 h-1.5 rounded-full bg-warm-300 dark:bg-warm-600 group-hover:bg-terracotta-400 transition-colors"></span>
                        {{ $cat }}
                    </a>
                    @endforeach
                    <div class="pt-4 px-3">
                        <p class="text-xs text-warm-400 mb-2">Still have questions?</p>
                        <a href="{{ route('contact') }}" class="btn-primary text-xs w-full text-center block">Ask Us</a>
                    </div>
                </div>
            </aside>

            {{-- FAQ Content --}}
            <div class="flex-1 space-y-12" x-data="{ open: null }">

                {{-- General --}}
                <section id="general">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-9 h-9 rounded-xl bg-terracotta-50 dark:bg-terracotta-900/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                            </svg>
                        </div>
                        <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100">General</h2>
                    </div>
                    <div class="space-y-3">
                        @foreach([
                            ['q' => 'What is Ananda Yoga Studio?', 'a' => 'Ananda Yoga Studio is a Rishikesh-based yoga school founded in 2014. We offer classes, retreats, teacher training, and an on-demand video library — in-person at our Laxman Jhula Road studio and online for students worldwide.'],
                            ['q' => 'Do I need prior experience to join?', 'a' => 'Not at all. We welcome complete beginners and offer classes specifically designed for new students. Our teachers are experienced at working with all levels simultaneously.'],
                            ['q' => 'What yoga styles do you offer?', 'a' => 'We offer Hatha, Vinyasa, Yin, Restorative, Ashtanga, Kundalini, Nidra, Prenatal, and Chair Yoga. Check our schedule for current class offerings.'],
                            ['q' => 'What languages do classes run in?', 'a' => 'All group classes are conducted in English. We sometimes offer classes in Hindi — these are clearly labeled in the schedule.'],
                            ['q' => 'Is there parking available?', 'a' => 'Yes, limited two-wheeler parking is available outside the studio. The area is best accessed by foot or auto-rickshaw, as it is in a pedestrian zone near the suspension bridge.'],
                        ] as $i => $faq)
                        <div class="card overflow-hidden">
                            <button @click="open === 'g{{ $i }}' ? open = null : open = 'g{{ $i }}'"
                                    class="w-full text-left flex items-center justify-between gap-4 p-5 hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors">
                                <span class="font-semibold text-warm-800 dark:text-warm-100 text-sm leading-relaxed">{{ $faq['q'] }}</span>
                                <svg class="w-5 h-5 text-terracotta-500 shrink-0 transition-transform duration-300"
                                     :class="open === 'g{{ $i }}' ? 'rotate-45' : ''"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                            <div x-show="open === 'g{{ $i }}'" x-collapse x-cloak
                                 class="px-5 pb-5 text-sm text-warm-500 dark:text-warm-400 leading-relaxed border-t border-warm-100 dark:border-warm-700 pt-4">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- Classes --}}
                <section id="classes">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-9 h-9 rounded-xl bg-sage-50 dark:bg-sage-900/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                            </svg>
                        </div>
                        <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100">Classes</h2>
                    </div>
                    <div class="space-y-3">
                        @foreach([
                            ['q' => 'How long are your classes?', 'a' => 'Most classes are 60 or 90 minutes. Specific durations are listed on the schedule page.'],
                            ['q' => 'Can I drop in without booking?', 'a' => 'Drop-in is allowed for most classes, but online booking is strongly recommended as popular classes fill up quickly — especially weekends and morning slots.'],
                            ['q' => 'What if I arrive late?', 'a' => 'Arriving late to a yoga class disrupts the group energy. If you\'re more than 5 minutes late, we ask that you wait for the next class or contact us to confirm if late entry is possible that day.'],
                            ['q' => 'Do you offer online classes?', 'a' => 'Yes! Our live-stream classes run on the same schedule as our in-studio sessions. Access is available via member login on the website. We also have an on-demand video library.'],
                            ['q' => 'What is the class size?', 'a' => 'Studio classes have a maximum of 20 students. Online classes are limited to 15 live participants. This ensures every student receives attention.'],
                        ] as $i => $faq)
                        <div class="card overflow-hidden">
                            <button @click="open === 'c{{ $i }}' ? open = null : open = 'c{{ $i }}'"
                                    class="w-full text-left flex items-center justify-between gap-4 p-5 hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors">
                                <span class="font-semibold text-warm-800 dark:text-warm-100 text-sm leading-relaxed">{{ $faq['q'] }}</span>
                                <svg class="w-5 h-5 text-terracotta-500 shrink-0 transition-transform duration-300"
                                     :class="open === 'c{{ $i }}' ? 'rotate-45' : ''"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                            <div x-show="open === 'c{{ $i }}'" x-collapse x-cloak
                                 class="px-5 pb-5 text-sm text-warm-500 dark:text-warm-400 leading-relaxed border-t border-warm-100 dark:border-warm-700 pt-4">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- Memberships --}}
                <section id="memberships">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-9 h-9 rounded-xl bg-gold-50 dark:bg-gold-900/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                            </svg>
                        </div>
                        <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100">Memberships</h2>
                    </div>
                    <div class="space-y-3">
                        @foreach([
                            ['q' => 'What membership plans are available?', 'a' => 'We offer monthly, annual, and drop-in plans. Each plan specifies the number of class credits, online access, and video library access. Full details are on our Pricing page.'],
                            ['q' => 'Can I pause my membership?', 'a' => 'Yes. Monthly members can pause for up to 2 months per year. Annual members can pause for up to 3 months. Contact us to initiate a pause.'],
                            ['q' => 'Do credits roll over?', 'a' => 'Monthly plan credits expire at month end and do not roll over. Annual plan credits accumulate and are valid for the full year.'],
                            ['q' => 'How do I cancel?', 'a' => 'Monthly memberships can be cancelled at any time. Annual memberships are non-refundable but can be transferred to another person. Contact support@anandayoga.in to cancel.'],
                            ['q' => 'Is there a student or senior discount?', 'a' => 'Yes! 15% off for students with valid ID, 20% for seniors (60+). Contact us to apply the discount code to your account.'],
                        ] as $i => $faq)
                        <div class="card overflow-hidden">
                            <button @click="open === 'm{{ $i }}' ? open = null : open = 'm{{ $i }}'"
                                    class="w-full text-left flex items-center justify-between gap-4 p-5 hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors">
                                <span class="font-semibold text-warm-800 dark:text-warm-100 text-sm leading-relaxed">{{ $faq['q'] }}</span>
                                <svg class="w-5 h-5 text-terracotta-500 shrink-0 transition-transform duration-300"
                                     :class="open === 'm{{ $i }}' ? 'rotate-45' : ''"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                            <div x-show="open === 'm{{ $i }}'" x-collapse x-cloak
                                 class="px-5 pb-5 text-sm text-warm-500 dark:text-warm-400 leading-relaxed border-t border-warm-100 dark:border-warm-700 pt-4">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- Retreats --}}
                <section id="retreats">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-9 h-9 rounded-xl bg-terracotta-50 dark:bg-terracotta-900/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/>
                            </svg>
                        </div>
                        <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100">Retreats</h2>
                    </div>
                    <div class="space-y-3">
                        @foreach([
                            ['q' => 'What is included in a retreat?', 'a' => 'Unless otherwise stated, all our retreats include: double or single accommodation, three vegetarian meals per day, all yoga and meditation sessions, excursions listed in the program, and airport pickup on arrival day.'],
                            ['q' => 'What is the cancellation policy for retreats?', 'a' => 'Cancellations 60+ days before: full refund. 30–60 days: 50% refund. Less than 30 days: no refund, but you can transfer your spot to another person.'],
                            ['q' => 'Are retreats suitable for solo travelers?', 'a' => 'Absolutely. The majority of our retreat attendees travel solo. It\'s one of the best ways to meet like-minded people from around the world.'],
                            ['q' => 'Do I need a visa to visit India / Rishikesh?', 'a' => 'Most nationalities require an e-visa for India, which can be obtained online. We recommend applying 4–6 weeks in advance. Contact us for up-to-date guidance specific to your country.'],
                            ['q' => 'Can I attend a retreat as a complete beginner?', 'a' => 'Yes! We clearly mark retreats as "beginner-friendly" or "experienced practitioners." Our beginner retreats are specifically designed as an introduction to deeper practice.'],
                        ] as $i => $faq)
                        <div class="card overflow-hidden">
                            <button @click="open === 'r{{ $i }}' ? open = null : open = 'r{{ $i }}'"
                                    class="w-full text-left flex items-center justify-between gap-4 p-5 hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors">
                                <span class="font-semibold text-warm-800 dark:text-warm-100 text-sm leading-relaxed">{{ $faq['q'] }}</span>
                                <svg class="w-5 h-5 text-terracotta-500 shrink-0 transition-transform duration-300"
                                     :class="open === 'r{{ $i }}' ? 'rotate-45' : ''"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                            <div x-show="open === 'r{{ $i }}'" x-collapse x-cloak
                                 class="px-5 pb-5 text-sm text-warm-500 dark:text-warm-400 leading-relaxed border-t border-warm-100 dark:border-warm-700 pt-4">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- Teacher Training --}}
                <section id="teacher-training">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-9 h-9 rounded-xl bg-sage-50 dark:bg-sage-900/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/>
                            </svg>
                        </div>
                        <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100">Teacher Training</h2>
                    </div>
                    <div class="space-y-3">
                        @foreach([
                            ['q' => 'Is your teacher training Yoga Alliance certified?', 'a' => 'Yes. All our YTT programs are registered with Yoga Alliance (USA). Graduates receive an RYT-200 or RYT-300 credential, recognized globally.'],
                            ['q' => 'What is the minimum experience required to enroll in the 200hr TTC?', 'a' => 'We recommend at least 1–2 years of consistent yoga practice. You don\'t need to be advanced — but a foundation in basic asana helps you focus on the depth of the training rather than learning poses from scratch.'],
                            ['q' => 'Can I do the training online?', 'a' => 'We offer hybrid and fully online options for select programs. In-person residential training is strongly recommended for the full experience, but we understand life doesn\'t always allow for it.'],
                            ['q' => 'What do graduates do after training?', 'a' => 'Many graduates teach at studios, gyms, and retreat centers worldwide. Others go on to private teaching, corporate wellness, healthcare settings, or simply deepen their personal practice. We offer career guidance and alumni support.'],
                            ['q' => 'Can I pay in installments?', 'a' => 'Yes! We offer 2–3 installment plans for most programs. Details are listed on each program page. A non-refundable deposit of 25% secures your spot.'],
                        ] as $i => $faq)
                        <div class="card overflow-hidden">
                            <button @click="open === 't{{ $i }}' ? open = null : open = 't{{ $i }}'"
                                    class="w-full text-left flex items-center justify-between gap-4 p-5 hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors">
                                <span class="font-semibold text-warm-800 dark:text-warm-100 text-sm leading-relaxed">{{ $faq['q'] }}</span>
                                <svg class="w-5 h-5 text-terracotta-500 shrink-0 transition-transform duration-300"
                                     :class="open === 't{{ $i }}' ? 'rotate-45' : ''"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                            <div x-show="open === 't{{ $i }}'" x-collapse x-cloak
                                 class="px-5 pb-5 text-sm text-warm-500 dark:text-warm-400 leading-relaxed border-t border-warm-100 dark:border-warm-700 pt-4">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- Still have questions --}}
                <div class="card p-8 text-center bg-gradient-to-br from-terracotta-50 to-warm-100 dark:from-warm-700 dark:to-warm-700">
                    <div class="w-12 h-12 rounded-2xl bg-terracotta-100 dark:bg-terracotta-900/30 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-terracotta-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
                        </svg>
                    </div>
                    <h3 class="font-serif text-xl text-warm-800 dark:text-warm-100 mb-2">Still Have Questions?</h3>
                    <p class="text-warm-500 dark:text-warm-400 text-sm mb-5">Our friendly team responds to all inquiries within 24 hours.</p>
                    <a href="{{ route('contact') }}" class="btn-primary inline-flex">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
