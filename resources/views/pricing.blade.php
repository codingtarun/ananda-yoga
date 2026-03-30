@extends('layouts.app')

@section('title', 'Membership & Pricing — Ananda Yoga Studio')
@section('meta_description', 'Flexible yoga membership plans at Ananda Yoga Studio. Monthly, annual, and drop-in options. Includes studio classes, online videos, and more.')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────────── --}}
<section class="bg-warm-800 py-20 text-center relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-72 h-72 rounded-full bg-terracotta-500/10 blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-56 h-56 rounded-full bg-gold-400/10 blur-3xl"></div>
    </div>
    <div class="container-yoga relative z-10">
        <p class="section-eyebrow text-terracotta-400 mb-3">Invest in Your Practice</p>
        <h1 class="font-serif text-5xl md:text-6xl text-white mb-5">
            Simple, <span class="text-terracotta-400 italic">Honest Pricing</span>
        </h1>
        <p class="text-warm-300 text-xl max-w-xl mx-auto">
            No hidden fees. No surprise charges. Just the access you need to transform your practice.
        </p>
    </div>
</section>

{{-- ── Pricing Plans ────────────────────────────────────────────────────── --}}
<div class="section-padding bg-warm-50 dark:bg-warm-900">
    <div class="container-yoga" x-data="{ billing: 'monthly' }">

        {{-- Billing Toggle --}}
        <div class="flex justify-center mb-12">
            <div class="inline-flex items-center bg-white dark:bg-warm-800 rounded-2xl p-1.5 shadow-warm border border-warm-100 dark:border-warm-700">
                <button @click="billing = 'monthly'"
                        :class="billing === 'monthly' ? 'bg-terracotta-500 text-white shadow-md' : 'text-warm-600 dark:text-warm-300 hover:text-warm-800 dark:hover:text-warm-100'"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                    Monthly
                </button>
                <button @click="billing = 'annual'"
                        :class="billing === 'annual' ? 'bg-terracotta-500 text-white shadow-md' : 'text-warm-600 dark:text-warm-300 hover:text-warm-800 dark:hover:text-warm-100'"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                    Annual
                    <span class="ml-1.5 text-xs font-bold text-sage-600 dark:text-sage-400 bg-sage-50 dark:bg-sage-900/30 px-1.5 py-0.5 rounded-full">
                        Save 20%
                    </span>
                </button>
            </div>
        </div>

        {{-- Plans Grid --}}
        @if($plans->isEmpty())
            <div class="text-center py-20">
                <p class="text-warm-500 dark:text-warm-400 text-lg">Pricing plans coming soon. Contact us for current rates.</p>
                <a href="{{ route('contact') }}" class="btn-primary mt-4 inline-flex">Contact Us</a>
            </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @foreach($plans as $plan)
            @php
                $isFeatured = $plan->is_featured ?? false;
                $isBestValue = $plan->is_best_value ?? false;
                $isIntro = $plan->is_intro_offer ?? false;
                $features = $plan->features ?? [];
            @endphp
            <div class="relative flex flex-col {{ $isFeatured ? 'ring-2 ring-terracotta-500 shadow-warm-xl scale-[1.02]' : 'ring-1 ring-warm-200 dark:ring-warm-700' }} bg-white dark:bg-warm-800 rounded-3xl overflow-hidden transition-all duration-300 hover:shadow-warm-lg">

                {{-- Popular badge --}}
                @if($isFeatured || $isBestValue)
                <div class="absolute top-0 left-0 right-0 bg-terracotta-500 text-white text-xs font-bold text-center py-1.5 uppercase tracking-widest">
                    {{ $isBestValue ? 'Best Value' : 'Most Popular' }}
                </div>
                @endif
                @if($isIntro)
                <div class="absolute top-0 left-0 right-0 bg-sage-600 text-white text-xs font-bold text-center py-1.5 uppercase tracking-widest">
                    Intro Offer
                </div>
                @endif

                <div class="p-7 md:p-8 {{ ($isFeatured || $isBestValue || $isIntro) ? 'pt-10' : '' }} flex flex-col flex-1">

                    {{-- Plan Header --}}
                    <div class="mb-6">
                        <h2 class="font-serif text-2xl text-warm-800 dark:text-warm-100 mb-1">{{ $plan->name }}</h2>
                        @if($plan->description)
                            <p class="text-sm text-warm-500 dark:text-warm-400 leading-relaxed">{{ $plan->description }}</p>
                        @endif
                    </div>

                    {{-- Price --}}
                    <div class="mb-6 min-h-[80px]">
                        @if($plan->billing_cycle === 'one_time')
                            <div>
                                <p class="font-serif text-4xl font-bold text-warm-800 dark:text-warm-100">
                                    ₹{{ number_format($plan->price_monthly ?? $plan->price_annual) }}
                                </p>
                                <p class="text-sm text-warm-400 mt-1">One-time payment
                                    @if($plan->validity_days)
                                        · {{ $plan->validity_days }} days access
                                    @endif
                                </p>
                            </div>
                        @else
                            <div x-show="billing === 'monthly'">
                                @if($plan->price_monthly)
                                <p class="font-serif text-4xl font-bold text-warm-800 dark:text-warm-100">
                                    ₹{{ number_format($plan->price_monthly) }}<span class="text-lg font-sans font-normal text-warm-400">/mo</span>
                                </p>
                                <p class="text-sm text-warm-400 mt-1">Billed monthly</p>
                                @else
                                <p class="font-serif text-2xl font-bold text-warm-500 dark:text-warm-400">Contact for price</p>
                                @endif
                            </div>
                            <div x-show="billing === 'annual'" x-cloak>
                                @if($plan->price_annual)
                                <p class="font-serif text-4xl font-bold text-warm-800 dark:text-warm-100">
                                    ₹{{ number_format(round($plan->price_annual / 12)) }}<span class="text-lg font-sans font-normal text-warm-400">/mo</span>
                                </p>
                                <p class="text-sm text-warm-400 mt-1">
                                    ₹{{ number_format($plan->price_annual) }} billed annually
                                    @if($plan->price_monthly)
                                        <span class="text-sage-500 font-semibold ml-1">
                                            (Save ₹{{ number_format(($plan->price_monthly * 12) - $plan->price_annual) }})
                                        </span>
                                    @endif
                                </p>
                                @else
                                <p class="font-serif text-2xl font-bold text-warm-500 dark:text-warm-400">Contact for price</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Access chips --}}
                    <div class="flex flex-wrap gap-2 mb-6">
                        @if($plan->class_credits === null)
                            <span class="badge-terracotta text-xs">Unlimited Classes</span>
                        @elseif($plan->class_credits)
                            <span class="badge-warm text-xs">{{ $plan->class_credits }} Credits</span>
                        @endif
                        @if($plan->includes_studio_classes) <span class="badge-sage text-xs">Studio</span> @endif
                        @if($plan->includes_online_classes) <span class="badge-gold text-xs">Online</span> @endif
                        @if($plan->includes_videos) <span class="badge-warm text-xs">Video Library</span> @endif
                    </div>

                    {{-- Features --}}
                    @if(count($features) > 0)
                    <ul class="space-y-2.5 mb-8 flex-1">
                        @foreach($features as $feature)
                        <li class="flex items-start gap-2.5 text-sm">
                            <svg class="w-4 h-4 text-sage-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-warm-600 dark:text-warm-300">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <div class="flex-1"></div>
                    @endif

                    {{-- CTA --}}
                    @auth
                        <a href="{{ route('pricing') }}"
                           class="{{ $isFeatured ? 'btn-primary' : 'btn-secondary' }} w-full text-center block">
                            Get Started
                        </a>
                    @else
                        <a href="{{ route('register', ['plan' => $plan->slug]) }}"
                           class="{{ $isFeatured ? 'btn-primary' : 'btn-secondary' }} w-full text-center block">
                            Choose {{ $plan->name }}
                        </a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Feature Comparison Table --}}
        @if($plans->isNotEmpty())
        <div class="mt-20">
            <h2 class="font-serif text-3xl text-warm-800 dark:text-warm-100 text-center mb-10">
                Compare All Plans
            </h2>
            <div class="overflow-x-auto rounded-2xl border border-warm-200 dark:border-warm-700 shadow-warm-sm">
                <table class="w-full bg-white dark:bg-warm-800 text-sm">
                    <thead>
                        <tr class="border-b border-warm-100 dark:border-warm-700">
                            <th class="py-4 px-6 text-left text-warm-500 dark:text-warm-400 font-medium w-48">Feature</th>
                            @foreach($plans as $plan)
                            <th class="py-4 px-4 text-center font-semibold text-warm-800 dark:text-warm-100 {{ ($plan->is_featured ?? false) ? 'bg-terracotta-50 dark:bg-terracotta-900/20' : '' }}">
                                {{ $plan->name }}
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-warm-100 dark:divide-warm-700">
                        @foreach([
                            ['label' => 'Studio Classes', 'key' => 'includes_studio_classes'],
                            ['label' => 'Online Classes', 'key' => 'includes_online_classes'],
                            ['label' => 'Video Library', 'key' => 'includes_videos'],
                        ] as $row)
                        <tr>
                            <td class="py-3.5 px-6 text-warm-600 dark:text-warm-300 font-medium">{{ $row['label'] }}</td>
                            @foreach($plans as $plan)
                            <td class="py-3.5 px-4 text-center {{ ($plan->is_featured ?? false) ? 'bg-terracotta-50/50 dark:bg-terracotta-900/10' : '' }}">
                                @if($plan->{$row['key']} ?? false)
                                    <svg class="w-5 h-5 text-sage-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-warm-200 dark:text-warm-600 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                    </svg>
                                @endif
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                        <tr>
                            <td class="py-3.5 px-6 text-warm-600 dark:text-warm-300 font-medium">Class Credits</td>
                            @foreach($plans as $plan)
                            <td class="py-3.5 px-4 text-center text-warm-700 dark:text-warm-200 font-semibold {{ ($plan->is_featured ?? false) ? 'bg-terracotta-50/50 dark:bg-terracotta-900/10' : '' }}">
                                {{ $plan->class_credits === null ? 'Unlimited' : ($plan->class_credits ?? '—') }}
                            </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- FAQ --}}
        <div class="mt-16 max-w-2xl mx-auto" x-data="{ open: null }">
            <h2 class="font-serif text-3xl text-warm-800 dark:text-warm-100 text-center mb-8">Pricing FAQ</h2>
            <div class="space-y-3">
                @foreach([
                    ['q' => 'Can I cancel my membership anytime?', 'a' => 'Yes. Monthly memberships can be cancelled at any time before the next billing date. Annual memberships are non-refundable but can be paused for up to 3 months.'],
                    ['q' => 'Do unused class credits roll over?', 'a' => 'Monthly credits expire at the end of each month and do not roll over. Annual plan credits accumulate and are valid for the entire year.'],
                    ['q' => 'Is there a free trial?', 'a' => 'Yes! New students get their first studio class free. No credit card required for the trial.'],
                    ['q' => 'Can I use my membership for online and in-studio classes?', 'a' => 'It depends on your plan. All-Access plans cover both. Please check the feature comparison table above for specific plan inclusions.'],
                    ['q' => 'Are there student or senior discounts?', 'a' => 'Yes! We offer 15% discount for students with valid ID, and 20% for senior citizens (60+). Contact us to apply the discount.'],
                ] as $i => $faq)
                <div class="card overflow-hidden">
                    <button @click="open === {{ $i }} ? open = null : open = {{ $i }}"
                            class="w-full text-left flex items-center justify-between gap-4 p-5 hover:bg-warm-50 dark:hover:bg-warm-700 transition-colors"
                            :aria-expanded="open === {{ $i }}">
                        <span class="font-semibold text-warm-800 dark:text-warm-100 text-sm">{{ $faq['q'] }}</span>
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
    </div>
</div>

@endsection
