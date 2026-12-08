@props([
    'label',
    'value',
    'meta' => null,
    'icon' => 'trending-up',
    'tone' => 'orange',
    'href' => null,
])
@php
    $toneClass = match ($tone) {
        'blue' => 'erp-stat-icon--blue',
        'green' => 'erp-stat-icon--green',
        'amber' => 'erp-stat-icon--amber',
        'red' => 'erp-stat-icon--red',
        default => '',
    };
@endphp
<article {{ $attributes->merge(['class' => 'metric-card']) }}>
    <div class="erp-stat-head">
        <div>
            <p>{{ $label }}</p>
            <strong>{{ $value }}</strong>
        </div>
        <span class="erp-stat-icon {{ $toneClass }}">
            <x-admin.icon :name="$icon" :size="19" />
        </span>
    </div>
    @if ($meta || $href)
        <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-top:10px;">
            @if ($meta)
                <span style="margin-top:0;">{{ $meta }}</span>
            @else
                <span></span>
            @endif
            @if ($href)
                <a href="{{ $href }}" style="font-size:12px; font-weight:700; color:var(--orange);">View &rarr;</a>
            @endif
        </div>
    @endif
</article>
