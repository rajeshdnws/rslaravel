<?php

namespace App\Services\HrDocuments;

use App\Models\HrDocuments\HrDocumentNumberSequence;
use App\Models\HrDocuments\HrDocumentType;
use App\Models\HrDocuments\HrGeneratedDocument;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class DocumentNumberGeneratorService
{
    public function periodKeyFor(HrDocumentType $type, ?CarbonInterface $date = null): string
    {
        $date ??= now();
        $year = (int) $date->format('Y');

        if ($type->year_mode === 'financial') {
            $month = (int) $date->format('n');
            $startYear = $month >= 4 ? $year : ($year - 1);
            $endShort = substr((string) ($startYear + 1), -2);

            return "{$startYear}-{$endShort}";
        }

        return (string) $year;
    }

    /**
     * Atomically reserve and return the next unique sequential document reference number.
     */
    public function nextNumber(HrDocumentType $type, ?CarbonInterface $date = null): string
    {
        $periodKey = $this->periodKeyFor($type, $date);
        $prefix = strtoupper(trim($type->number_prefix));
        $padding = max(1, (int) $type->sequence_padding);

        return DB::transaction(function () use ($type, $prefix, $periodKey, $padding): string {
            $seqRow = HrDocumentNumberSequence::query()
                ->where('document_type_id', $type->id)
                ->where('prefix', $prefix)
                ->where('period_key', $periodKey)
                ->lockForUpdate()
                ->first();

            if (! $seqRow) {
                $seqRow = HrDocumentNumberSequence::create([
                    'document_type_id' => $type->id,
                    'prefix' => $prefix,
                    'period_key' => $periodKey,
                    'last_sequence' => 0,
                ]);
                $seqRow = HrDocumentNumberSequence::query()
                    ->whereKey($seqRow->id)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $next = (int) $seqRow->last_sequence;
            do {
                $next++;
                $candidate = $this->formatNumber($type, $prefix, $periodKey, $next, $padding);
                $exists = HrGeneratedDocument::withTrashed()
                    ->where('document_number', $candidate)
                    ->exists();
            } while ($exists);

            $seqRow->update(['last_sequence' => $next]);

            return $candidate;
        });
    }

    public function previewFormat(HrDocumentType $type, ?CarbonInterface $date = null): string
    {
        $periodKey = $this->periodKeyFor($type, $date);
        $prefix = strtoupper(trim($type->number_prefix));
        $padding = max(1, (int) $type->sequence_padding);

        $current = (int) (HrDocumentNumberSequence::query()
            ->where('document_type_id', $type->id)
            ->where('prefix', $prefix)
            ->where('period_key', $periodKey)
            ->value('last_sequence') ?? 0);

        return $this->formatNumber($type, $prefix, $periodKey, $current + 1, $padding);
    }

    private function formatNumber(
        HrDocumentType $type,
        string $prefix,
        string $periodKey,
        int $sequence,
        int $padding
    ): string {
        $seqStr = str_pad((string) $sequence, $padding, '0', STR_PAD_LEFT);
        $format = trim((string) ($type->number_format ?: '{PREFIX}/{YEAR}/{SEQ}'));

        return str_replace(
            ['{PREFIX}', '{YEAR}', '{SEQ}'],
            [$prefix, $periodKey, $seqStr],
            $format
        );
    }
}
