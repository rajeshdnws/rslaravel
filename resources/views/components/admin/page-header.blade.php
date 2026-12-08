@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
])
<div class="erp-page-header">
    <div>
        @if ($eyebrow)
            <span class="erp-page-eyebrow">{{ $eyebrow }}</span>
        @endif
        <h2 style="font-size: 20px; font-weight: 800; color: var(--ink); letter-spacing: -0.02em;">{{ $title }}</h2>
        @if ($subtitle)
            <p class="invoice-subtitle" style="margin: 4px 0 0;">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="erp-page-actions">{{ $actions }}</div>
    @endisset
</div>
