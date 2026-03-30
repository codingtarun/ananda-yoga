@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'center' => true,
])

<div class="{{ $center ? 'text-center' : '' }} mb-12 lg:mb-16">
    @if($eyebrow)
        <p class="section-eyebrow mb-3">{{ $eyebrow }}</p>
    @endif
    <h2 class="section-title mb-4">{{ $title }}</h2>
    @if($subtitle)
        <p class="section-subtitle {{ $center ? 'mx-auto' : '' }}">{{ $subtitle }}</p>
    @endif
</div>
