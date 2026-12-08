<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\Holiday;
use App\Models\Hr\HrConfiguration;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HolidayController extends Controller
{
    public function index(Request $request): View
    {
        $year = $request->integer('year') ?: (int) now()->year;
        $holidays = Holiday::query()
            ->whereYear('holiday_date', $year)
            ->orderBy('holiday_date')
            ->get();

        return view('admin.holidays.index', [
            'holidays' => $holidays,
            'selectedYear' => $year,
            'config' => HrConfiguration::current(),
            'canManage' => $request->user()->hasPermission('holidays.manage'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'holiday_date' => ['required', 'date'],
            'holiday_type' => ['required', Rule::in(array_keys(Holiday::TYPES))],
            'is_recurring' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $holiday = Holiday::create([
            ...$validated,
            'is_recurring' => $request->boolean('is_recurring'),
            'is_active' => true,
        ]);

        AuditLogger::log('holiday_created', $holiday, "Added holiday {$holiday->name} ({$holiday->holiday_date->toDateString()})");

        return redirect()
            ->route('admin.holidays', ['year' => $holiday->holiday_date->year])
            ->with('status', "Holiday '{$holiday->name}' added.");
    }

    public function destroy(Holiday $holiday): RedirectResponse
    {
        $year = $holiday->holiday_date?->year ?? now()->year;
        AuditLogger::log('holiday_deleted', $holiday, "Removed holiday {$holiday->name}");
        $holiday->delete();

        return redirect()
            ->route('admin.holidays', ['year' => $year])
            ->with('status', 'Holiday deleted.');
    }
}
