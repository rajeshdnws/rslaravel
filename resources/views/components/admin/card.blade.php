@props([
    'title' => null,
    'subtitle' => null,
    'wide' => false,
])
<section {{ $attributes->merge(['class' => 'panel' . ($wide ? ' wide' : '')]) }}>
    @if ($title || isset($actions))
        <div class="panel-head" style="margin-bottom: {{ $subtitle ? '6px' : '16px' }};">
            <div>
                @if ($title)
                    <h2>{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p style="font-size:13px; color:var(--muted); margin-top:2px;">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="erp-page-actions">{{ $actions }}</div>
            @endisset
        </div>
    @endif
    {{ $slot }}
</section>
