@props([
    'type' => 'success',
])
@php
    $cls = $type === 'error' || $type === 'danger' ? 'admin-alert' : 'admin-notice';
@endphp
<div {{ $attributes->merge(['class' => $cls, 'role' => 'status']) }}>
    {{ $slot }}
</div>
