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

@if ($slug === 'settings')
    <section class="panel" style="margin-bottom:20px;">
        <div class="panel-head" style="margin-bottom:14px;">
            <div>
                <h2>Global Company, CIN &amp; GSTIN Settings</h2>
                <p style="font-size:13px; color:var(--muted); margin-top:2px;">Changes here update the public website footer, About/Contact pages, JSON-LD Organization schema, and GST invoices automatically.</p>
            </div>
        </div>

        <form class="admin-form" method="POST" action="{{ route('admin.settings.company') }}">
            @csrf
            @method('PUT')

            <label>
                Company / Brand Name
                <input type="text" name="site_name" value="{{ old('site_name', $companySettings['site_name'] ?? 'RS ORANGE TECH PRIVATE LIMITED') }}" placeholder="RS ORANGE TECH PRIVATE LIMITED">
                @error('site_name') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label>
                CIN Number
                <input type="text" name="company_cin" value="{{ old('company_cin', $companySettings['company_cin'] ?? config('site.international.cin', 'U62012UP2025PTC222598')) }}" placeholder="U62012UP2025PTC222598" style="text-transform:uppercase;">
                <small style="display:block; color:var(--muted); margin-top:4px;">Shown in website footer, About, Contact &amp; schema.</small>
                @error('company_cin') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label>
                GSTIN Number
                <input type="text" name="company_gstin" value="{{ old('company_gstin', $companySettings['company_gstin'] ?? '') }}" placeholder="e.g. 09AABCR1234A1Z5" style="text-transform:uppercase;">
                <small style="display:block; color:var(--muted); margin-top:4px;">Shown dynamically on frontend &amp; invoices when set.</small>
                @error('company_gstin') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label>
                PAN Number (Optional)
                <input type="text" name="company_pan" value="{{ old('company_pan', $companySettings['company_pan'] ?? '') }}" placeholder="e.g. AABCR1234A" style="text-transform:uppercase;">
                @error('company_pan') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label>
                Official Email
                <input type="email" name="contact_email" value="{{ old('contact_email', $companySettings['contact_email'] ?? 'info@rsorangetech.com') }}" placeholder="info@rsorangetech.com">
                @error('contact_email') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label>
                Contact Phone
                <input type="text" name="phone" value="{{ old('phone', $companySettings['phone'] ?? '+91 73035 36474') }}" placeholder="+91 73035 36474">
                @error('phone') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label class="full">
                Registered Office Address
                <textarea name="office_address" rows="2" placeholder="B 120, Harsh Vihar, Chipiyana Noida Extension, Gautam Buddha Nagar, Uttar Pradesh 201009">{{ old('office_address', $companySettings['office_address'] ?? config('site.international.registered_location')) }}</textarea>
                @error('office_address') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <div class="full" style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="submit" class="admin-button">Save Global Settings</button>
            </div>
        </form>
    </section>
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
