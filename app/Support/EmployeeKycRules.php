<?php

namespace App\Support;

use Illuminate\Http\Request;

class EmployeeKycRules
{
    /**
     * Standard Indian KYC & Banking validation rules.
     *
     * @return array<string, array<int, string>>
     */
    public static function rules(): array
    {
        return [
            'aadhaar_number' => ['nullable', 'regex:/^[2-9][0-9]{11}$/'],
            'pan_number' => ['nullable', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
            'bank_account_number' => ['nullable', 'regex:/^[0-9]{9,18}$/'],
            'bank_ifsc' => ['nullable', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function messages(): array
    {
        return [
            'aadhaar_number.regex' => 'Aadhaar Number must be a valid 12-digit number (starting with 2-9).',
            'pan_number.regex' => 'PAN Number must be in standard 10-character format (e.g. ABCDE1234F).',
            'bank_account_number.regex' => 'Bank Account Number must be 9 to 18 numeric digits.',
            'bank_ifsc.regex' => 'IFSC Code must be 11 characters in standard format (e.g. KKBK0005295).',
        ];
    }

    public static function normalizeRequest(Request $request): void
    {
        $updates = [];

        if ($request->filled('aadhaar_number')) {
            $updates['aadhaar_number'] = preg_replace('/[\s-]+/', '', (string) $request->input('aadhaar_number'));
        }
        if ($request->filled('pan_number')) {
            $updates['pan_number'] = strtoupper(trim((string) $request->input('pan_number')));
        }
        if ($request->filled('bank_account_number')) {
            $updates['bank_account_number'] = preg_replace('/[\s-]+/', '', (string) $request->input('bank_account_number'));
        }
        if ($request->filled('bank_ifsc')) {
            $updates['bank_ifsc'] = strtoupper(trim((string) $request->input('bank_ifsc')));
        }

        if ($updates !== []) {
            $request->merge($updates);
        }
    }
}
