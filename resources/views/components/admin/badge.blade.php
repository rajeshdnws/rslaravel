@props([
    'variant' => 'draft',
])
@php
    $normalized = strtolower(str_replace(' ', '_', (string) $variant));
@endphp
<span {{ $attributes->merge(['class' => 'status-pill status-pill--' . $normalized]) }}>{{ $slot }}</span>
