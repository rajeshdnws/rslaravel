@extends('admin.layout', ['heading' => $section['title'], 'title' => $section['title']])

@section('content')
@php
    if (! function_exists('admin_value')) {
        function admin_value($record, string $key) {
            return data_get($record, $key) instanceof \Carbon\CarbonInterface
                ? data_get($record, $key)->format('Y-m-d H:i')
                : data_get($record, $key);
        }
    }
    $selectFields = collect($section['fields'] ?? [])->where('type', 'select');
    $clearKeys = array_merge(['q'], $selectFields->pluck('name')->toArray());
@endphp

<x-admin.page-header :title="$section['title']" :subtitle="$section['description']" :eyebrow="'Records (' . $records->total() . ')'">
    <x-slot:actions>
        <a class="admin-button btn-sm" href="{{ route('admin.'.$slug.'.create') }}">{{ $section['primary'] }}</a>
    </x-slot:actions>
</x-admin.page-header>

@if (session('status'))
    <x-admin.alert type="success">{{ session('status') }}</x-admin.alert>
@endif

<section class="panel">
    <form class="toolbar" method="get" action="{{ route('admin.'.$slug) }}">
        <input name="q" type="search" value="{{ request('q') }}" placeholder="Search {{ strtolower($section['title']) }}..." style="min-width: 220px; flex: 1; max-width: 340px;">

        @foreach ($section['fields'] as $field)
            @if (isset($field['type']) && $field['type'] === 'select')
                <select name="{{ $field['name'] }}" onchange="this.form.submit()">
                    <option value="">All {{ $field['label'] }}s</option>
                    @foreach ($field['options'] as $option)
                        <option value="{{ $option }}" @selected((string) request($field['name']) === (string) $option)>
                            {{ ucfirst(str_replace('-', ' ', $option)) }}
                        </option>
                    @endforeach
                </select>
            @endif
        @endforeach

        <button type="submit" class="admin-button secondary btn-sm">Filter</button>
        @if (request()->anyFilled($clearKeys))
            <a href="{{ route('admin.'.$slug) }}" class="admin-button secondary btn-sm">Clear</a>
        @endif
    </form>

    <x-admin.table>
        <thead>
            <tr>
                @foreach ($section['columns'] as $key => $column)
                    <th data-sort-col="{{ $loop->index }}">{{ $column }}</th>
                @endforeach
                <th style="width:140px; text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    @foreach ($section['columns'] as $key => $column)
                        @php
                            $val = admin_value($record, $key);
                        @endphp
                        <td>
                            @if ($key === 'status' && is_string($val) && $val !== '')
                                <x-admin.badge :variant="$val">{{ ucfirst(str_replace('_', ' ', $val)) }}</x-admin.badge>
                            @else
                                {{ $val ?: '-' }}
                            @endif
                        </td>
                    @endforeach
                    <td class="actions-cell" style="justify-content:flex-end;">
                        <a href="{{ route('admin.'.$slug.'.edit', $record->getKey()) }}" title="Edit record">Edit</a>
                        <form method="post" action="{{ route('admin.'.$slug.'.destroy', $record->getKey()) }}" data-confirm="Delete this record permanently?" data-confirm-title="Delete {{ $section['title'] }}">
                            @csrf
                            @method('delete')
                            <button type="submit" title="Delete record">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($section['columns']) + 1 }}" style="padding:0; border:0;">
                        <x-admin.empty-state icon="folder" title="No {{ strtolower($section['title']) }} yet" description="Create your first record to populate this module.">
                            <x-slot:action>
                                <a class="admin-button btn-sm" href="{{ route('admin.'.$slug.'.create') }}">{{ $section['primary'] }}</a>
                            </x-slot:action>
                        </x-admin.empty-state>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>

    <x-admin.pagination :paginator="$records" />
</section>
@endsection
