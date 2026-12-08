<?php

namespace App\Services\Security;

use App\Models\Hr\Employee;
use App\Models\Security\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    /**
     * Record an audit log entry for an auditable model.
     *
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $newValues
     */
    public static function log(
        string $action,
        Model $auditable,
        ?string $summary = null,
        array $oldValues = [],
        array $newValues = []
    ): AuditLog {
        $request = request();

        return AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'auditable_type' => $auditable->getMorphClass(),
            'auditable_id' => $auditable->getKey(),
            'summary' => $summary,
            'old_values' => self::sanitizeValues($oldValues),
            'new_values' => self::sanitizeValues($newValues),
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent() ? substr((string) $request->userAgent(), 0, 255) : null,
            'created_at' => now(),
        ]);
    }

    /**
     * Mask sensitive financial values in audit logs while preserving change tracking.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>|null
     */
    private static function sanitizeValues(array $values): ?array
    {
        if (empty($values)) {
            return null;
        }

        $maskedFields = array_merge(Employee::FINANCIAL_FIELDS, ['password']);
        foreach ($maskedFields as $field) {
            if (array_key_exists($field, $values) && $values[$field] !== null && $values[$field] !== '') {
                $values[$field] = '***';
            }
        }

        return $values;
    }
}
