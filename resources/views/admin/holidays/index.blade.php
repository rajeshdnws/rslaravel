@extends(request()->routeIs('employee.*') ? 'employee.layout' : 'admin.layout', ['heading' => 'Holiday Calendar', 'title' => 'Holiday Calendar'])

@section('content')
<p class="invoice-subtitle">Company holidays and configured weekly offs ({{ implode(', ', array_map('ucfirst', $config->weekly_off_days ?? ['saturday', 'sunday'])) }})</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if ($canManage)
    <section class="panel invoice-panel" style="margin-bottom:20px;">
        <div class="invoice-panel-head">
            <h2>Add Holiday</h2>
        </div>
        <form method="POST" action="{{ route('admin.holidays.store') }}" class="invoice-form-grid">
            @csrf
            <label>
                Holiday Name
                <input type="text" name="name" placeholder="e.g. Diwali" required>
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>
                Date
                <input type="date" name="holiday_date" required>
                @error('holiday_date') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>
                Type
                <select name="holiday_type" required>
                    @foreach (\App\Models\Hr\Holiday::TYPES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label style="display:flex; align-items:center; gap:10px; flex-direction:row; align-self:end; min-height:42px;">
                <input type="checkbox" name="is_recurring" value="1" style="width:18px; min-height:18px;">
                <span>Recurring every year</span>
            </label>
            <div class="full">
                <button type="submit" class="admin-button">Add Holiday</button>
            </div>
        </form>
    </section>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Holidays ({{ $selectedYear }})</h2>
        <form method="GET" action="{{ route(request()->routeIs('employee.*') ? 'employee.holidays' : 'admin.holidays') }}" style="display:flex; gap:8px;">
            <input type="number" name="year" value="{{ $selectedYear }}" min="2020" max="2099" style="width:100px; min-height:36px;">
            <button type="submit" class="admin-button secondary" style="min-height:36px;">View</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>DATE</th>
                    <th>DAY</th>
                    <th>HOLIDAY NAME</th>
                    <th>TYPE</th>
                    <th>RECURRING</th>
                    @if ($canManage) <th>ACTIONS</th> @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($holidays as $holiday)
                    <tr>
                        <td><strong>{{ $holiday->holiday_date?->format('M j, Y') }}</strong></td>
                        <td>{{ $holiday->holiday_date?->format('l') }}</td>
                        <td>{{ $holiday->name }}</td>
                        <td>{{ \App\Models\Hr\Holiday::TYPES[$holiday->holiday_type] ?? $holiday->holiday_type }}</td>
                        <td>{{ $holiday->is_recurring ? 'Yearly' : 'One-time' }}</td>
                        @if ($canManage)
                            <td class="actions-td">
                                <form method="POST" action="{{ route('admin.holidays.destroy', $holiday) }}" data-confirm="Delete holiday {{ $holiday->name }}?" data-confirm-title="Delete Holiday">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="quick-status-btn quick-status-btn--due">Delete</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $canManage ? 6 : 5 }}" style="text-align:center; padding:24px; color:#64748b;">No holidays listed for {{ $selectedYear }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
