@php
    $items = $items ?? [];
    $listElements = [];
    foreach (array_values($items) as $idx => $item) {
        $listElements[] = [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'name' => $item['name'],
            'item' => $item['url'],
        ];
    }
@endphp
@if (!empty($listElements))
<script type="application/ld+json">
{!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => $listElements,
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endif
