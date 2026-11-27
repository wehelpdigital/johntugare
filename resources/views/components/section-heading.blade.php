@props(['eyebrow' => null, 'lead' => null, 'align' => 'left', 'as' => 'h2', 'id' => null, 'leaf' => false])
<div {{ $attributes->class(['max-w-2xl', 'mx-auto text-center' => $align === 'center']) }}>
    @if ($eyebrow)
        <p @class(['eyebrow', 'eyebrow-leaf' => $leaf, 'justify-center' => $align === 'center']) data-reveal>{{ $eyebrow }}</p>
    @endif
    <{{ $as }} @if ($id) id="{{ $id }}" @endif class="h-section mt-3" data-reveal style="--d: 60ms">{{ $slot }}</{{ $as }}>
    @if ($lead)
        <p class="text-lead mt-3" data-reveal style="--d: 120ms">{{ $lead }}</p>
    @endif
</div>
