@props([
    'path',
    'alt' => '',
    'class' => null,
    'lazy' => true,
])

@php
    $normalized = ltrim((string) $path, '/');
    $fullPath = public_path($normalized);
    $webpRelative = preg_replace('/\.(png|jpe?g)$/i', '.webp', $normalized);
    $hasWebp = $webpRelative !== $normalized && file_exists(public_path($webpRelative));

    $dimensions = is_file($fullPath) ? @getimagesize($fullPath) : false;
    $imgWidth = $dimensions[0] ?? null;
    $imgHeight = $dimensions[1] ?? null;
@endphp

<picture>
    @if ($hasWebp)
        <source srcset="{{ asset($webpRelative) }}" type="image/webp">
    @endif
    <img
        src="{{ asset($normalized) }}"
        alt="{{ $alt }}"
        @if ($class) class="{{ $class }}" @endif
        @if ($lazy) loading="lazy" @endif
        decoding="async"
        @if ($imgWidth && $imgHeight) width="{{ $imgWidth }}" height="{{ $imgHeight }}" @endif
    >
</picture>
