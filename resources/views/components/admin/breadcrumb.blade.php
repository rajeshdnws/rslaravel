@props([
    'items' => [],
    'current' => null,
    'rootLabel' => 'Admin',
    'rootUrl' => null,
])
<nav class="erp-breadcrumb" aria-label="Breadcrumb">
    <a href="{{ $rootUrl ?? route('admin.dashboard') }}">{{ $rootLabel }}</a>
    @foreach ($items as $item)
        <span class="erp-breadcrumb-sep">/</span>
        @if (!empty($item['url']))
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @else
            <span class="erp-breadcrumb-current">{{ $item['label'] }}</span>
        @endif
    @endforeach
    @if ($current)
        <span class="erp-breadcrumb-sep">/</span>
        <span class="erp-breadcrumb-current">{{ $current }}</span>
    @endif
</nav>
