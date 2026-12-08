@props([
    'tableClass' => '',
])
<div class="table-wrap">
    <table {{ $attributes->merge(['class' => $tableClass]) }}>
        {{ $slot }}
    </table>
</div>
