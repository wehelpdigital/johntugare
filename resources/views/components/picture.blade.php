@props([
    'name',
    'widths' => [480, 760],
    'alt' => '',
    'sizes' => '100vw',
    'width' => null,
    'height' => null,
    'eager' => false,
    'imgClass' => '',
])
@php
    $largest = max($widths);
    $webp = collect($widths)->map(fn ($w) => asset("images/{$name}-{$w}.webp")." {$w}w")->implode(', ');
    $jpg = collect($widths)->map(fn ($w) => asset("images/{$name}-{$w}.jpg")." {$w}w")->implode(', ');
@endphp
<picture {{ $attributes }}>
    <source type="image/webp" srcset="{{ $webp }}" sizes="{{ $sizes }}">
    <img
        src="{{ asset("images/{$name}-{$largest}.jpg") }}"
        srcset="{{ $jpg }}"
        sizes="{{ $sizes }}"
        alt="{{ $alt }}"
        @if ($width) width="{{ $width }}" @endif
        @if ($height) height="{{ $height }}" @endif
        loading="{{ $eager ? 'eager' : 'lazy' }}"
        decoding="{{ $eager ? 'sync' : 'async' }}"
        @if ($eager) fetchpriority="high" @endif
        class="{{ $imgClass }}"
    >
</picture>
