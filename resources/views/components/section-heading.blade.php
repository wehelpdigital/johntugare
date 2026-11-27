@props(['eyebrow' => null, 'lead' => null, 'align' => 'left', 'as' => 'h2', 'id' => null])
<div {{ $attributes->class(['max-w-3xl', 'mx-auto text-center' => $align === 'center']) }}>
    @if ($eyebrow)
        <p class="eyebrow {{ $align === 'center' ? 'justify-center' : '' }}" data-reveal>{{ $eyebrow }}</p>
    @endif
    <{{ $as }} @if ($id) id="{{ $id }}" @endif class="h-section mt-5" data-reveal style="--d: 80ms">{{ $slot }}</{{ $as }}>
    @if ($lead)
        <p class="text-lead mt-6" data-reveal style="--d: 160ms">{{ $lead }}</p>
    @endif
</div>
