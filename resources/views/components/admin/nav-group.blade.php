@props([
    'id',
    'label',
    'icon' => 'folder',
    'active' => false,
    'badge' => null,
])
<div class="erp-nav-group {{ $active ? 'has-active is-open' : '' }}" data-nav-group="{{ $id }}" data-has-active="{{ $active ? '1' : '0' }}">
    <button type="button" class="erp-nav-parent-btn" data-nav-trigger data-tooltip="{{ $label }}" aria-expanded="{{ $active ? 'true' : 'false' }}">
        <span class="erp-nav-icon"><x-admin.icon :name="$icon" :size="18" /></span>
        <span class="erp-nav-label">{{ $label }}</span>
        @if ($badge)
            <span class="erp-nav-badge">{{ $badge }}</span>
        @endif
        <span class="erp-nav-chevron"><x-admin.icon name="chevron-right" :size="15" /></span>
    </button>
    <div class="erp-nav-children-wrap">
        <div class="erp-nav-children">
            {{ $slot }}
        </div>
    </div>
</div>
