@props([
    'icon' => 'folder',
    'title' => 'No records found',
    'description' => 'There are no items matching your current view or filters.',
])
<div {{ $attributes->merge(['class' => 'erp-empty-state']) }}>
    <x-admin.icon :name="$icon" :size="28" />
    <strong>{{ $title }}</strong>
    <p style="font-size:13.5px; color:var(--muted); margin:0 0 12px;">{{ $description }}</p>
    @isset($action)
        <div>{{ $action }}</div>
    @endisset
</div>
