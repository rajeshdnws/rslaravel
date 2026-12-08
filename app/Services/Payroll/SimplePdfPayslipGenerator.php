<?php

namespace App\Services\Payroll;

use App\Models\Payroll\PayrollItem;

/**
 * Dependency-free single-page PDF 1.4 payslip builder.
 */
class SimplePdfPayslipGenerator
{
    public function generate(PayrollItem $item): string
    {
        $item->loadMissing(['employee.department', 'employee.designation', 'payrollRun']);
        $emp = $item->employee;
        $run = $item->payrollRun;

        $ops = [];

        // Header banner
        $ops[] = '0.96 0.45 0.12 rg 36 742 523 64 re f';
        $ops[] = '1 1 1 rg';
        $ops[] = $this->text(48, 782, 16, 'F2', 'RS ORANGE TECH PVT LTD');
        $ops[] = $this->text(48, 764, 9, 'F1', 'C 120, Harsh Vihar, Chipyana Noida Extension, G.B. Nagar, UP - 201009');
        $ops[] = $this->text(385, 780, 14, 'F2', 'SALARY PAYSLIP');
        $ops[] = $this->text(385, 762, 10, 'F1', 'Period: '.$item->periodLabel());

        // Reset dark text
        $ops[] = '0.12 0.14 0.18 rg';

        // Meta box
        $ops[] = '0.85 0.87 0.91 RG 0.8 w 36 636 523 94 re S';
        $ops[] = $this->text(46, 712, 9, 'F2', 'Payslip #: '.$item->payslip_number);
        $ops[] = $this->text(310, 712, 9, 'F2', 'Payroll Batch: '.($run?->run_code ?? '-').' ('.strtoupper((string) $item->payment_status).')');

        $ops[] = $this->text(46, 694, 9, 'F1', 'Employee: '.($emp?->fullName() ?? 'N/A').' ('.($emp?->employee_code ?? '').')');
        $ops[] = $this->text(310, 694, 9, 'F1', 'Department: '.($emp?->department?->name ?? 'N/A'));

        $ops[] = $this->text(46, 678, 9, 'F1', 'Designation: '.($emp?->designation?->name ?? 'N/A'));
        $ops[] = $this->text(310, 678, 9, 'F1', 'PAN: '.($emp?->pan_number ?: 'N/A').'   UAN: '.($emp?->uan_number ?: 'N/A'));

        $maskedAccount = $emp?->bank_account_number
            ? str_repeat('*', max(0, strlen($emp->bank_account_number) - 4)).substr($emp->bank_account_number, -4)
            : 'N/A';
        $ops[] = $this->text(46, 662, 9, 'F1', 'Bank: '.($emp?->bank_name ?: 'N/A').' (A/C: '.$maskedAccount.')');
        $ops[] = $this->text(310, 662, 9, 'F1', 'Payment Ref: '.($item->payment_reference ?: 'Pending Disbursement'));

        // Attendance strip
        $ops[] = '0.96 0.97 0.99 rg 36 598 523 28 re f';
        $ops[] = '0.85 0.87 0.91 RG 36 598 523 28 re S';
        $ops[] = '0.12 0.14 0.18 rg';
        $ops[] = $this->text(
            46,
            609,
            8.5,
            'F2',
            sprintf(
                'Days: Calendar %.1f | Payable %.1f | Present %.1f | Paid Leave %.1f | LOP %.1f | Holidays %.1f | Weekly Off %.1f',
                (float) $item->calendar_days,
                (float) $item->payable_days,
                (float) $item->present_days,
                (float) $item->paid_leave_days,
                (float) $item->lop_days,
                (float) $item->holiday_days,
                (float) $item->weekly_off_days
            )
        );

        // Earnings vs Deductions table header
        $ops[] = '0.14 0.18 0.25 rg 36 566 523 22 re f';
        $ops[] = '1 1 1 rg';
        $ops[] = $this->text(46, 573, 9.5, 'F2', 'EARNINGS');
        $ops[] = $this->text(215, 573, 9.5, 'F2', 'AMOUNT (Rs.)');
        $ops[] = $this->text(312, 573, 9.5, 'F2', 'DEDUCTIONS');
        $ops[] = $this->text(475, 573, 9.5, 'F2', 'AMOUNT (Rs.)');

        $earnings = [
            ['Basic Salary (Earned)', (float) $item->basic_salary],
            ['House Rent Allowance (HRA)', (float) $item->hra],
            ['Allowances (Conv/Med/Special)', (float) $item->allowances_total],
            ['Bonus', (float) $item->bonus_amount],
            ['Incentives', (float) $item->incentive_amount],
            ['Other Earnings / Arrears', (float) $item->other_earnings],
        ];

        $deductions = [
            ['Provident Fund (EPF)', (float) $item->pf_employee],
            ['ESI Employee Share', (float) $item->esi_employee],
            ['Professional Tax (PT)', (float) $item->professional_tax],
            ['Income Tax (TDS)', (float) $item->tds_amount],
            ['Labour Welfare Fund (LWF)', (float) $item->lwf_employee],
            ['Advance Salary Recovery', (float) $item->advance_deduction],
            ['Other / Fixed Deductions', (float) $item->other_deductions],
        ];

        $rowCount = max(count($earnings), count($deductions));
        $y = 546;
        $ops[] = '0.12 0.14 0.18 rg';
        for ($i = 0; $i < $rowCount; $i++) {
            if ($i % 2 === 1) {
                $ops[] = '0.97 0.98 0.99 rg 36 '.($y - 5).' 523 18 re f 0.12 0.14 0.18 rg';
            }
            if (isset($earnings[$i])) {
                $ops[] = $this->text(46, $y, 9, 'F1', $earnings[$i][0]);
                $ops[] = $this->text(218, $y, 9, 'F1', $this->money($earnings[$i][1]));
            }
            if (isset($deductions[$i])) {
                $ops[] = $this->text(312, $y, 9, 'F1', $deductions[$i][0]);
                $ops[] = $this->text(478, $y, 9, 'F1', $this->money($deductions[$i][1]));
            }
            $y -= 20;
        }

        // Totals strip
        $ops[] = '0.93 0.95 0.98 rg 36 '.($y - 6).' 523 24 re f';
        $ops[] = '0.85 0.87 0.91 RG 36 '.($y - 6).' 523 24 re S';
        $ops[] = '0.12 0.14 0.18 rg';
        $ops[] = $this->text(46, $y + 2, 9.5, 'F2', 'Gross Earnings');
        $ops[] = $this->text(218, $y + 2, 9.5, 'F2', $this->money((float) $item->gross_earnings));
        $ops[] = $this->text(312, $y + 2, 9.5, 'F2', 'Total Deductions');
        $ops[] = $this->text(478, $y + 2, 9.5, 'F2', $this->money((float) $item->total_deductions));

        $y -= 42;
        // Net Salary Highlight Box
        $ops[] = '0.92 0.98 0.94 rg 36 '.($y - 8).' 523 36 re f';
        $ops[] = '0.16 0.65 0.36 RG 1.2 w 36 '.($y - 8).' 523 36 re S';
        $ops[] = '0.07 0.35 0.18 rg';
        $ops[] = $this->text(48, $y + 8, 12, 'F2', 'NET PAYABLE SALARY: Rs. '.$this->money((float) $item->net_salary));
        $ops[] = $this->text(48, $y - 3, 8.5, 'F1', 'Employer Statutory Contrib: PF Rs. '.$this->money((float) $item->pf_employer).' | ESI Rs. '.$this->money((float) $item->esi_employer).' | LOP Adjustment: Rs. '.$this->money((float) $item->lop_deduction));

        $y -= 34;
        $ops[] = '0.40 0.45 0.52 rg';
        $ops[] = $this->text(36, $y, 8, 'F1', 'This is a system-generated payslip from RS ORANGETECH ERP and does not require a physical signature.');

        $stream = implode("\n", $ops);

        return $this->assemblePdf($stream);
    }

    private function money(float $amount): string
    {
        return number_format($amount, 2, '.', ',');
    }

    private function text(float $x, float $y, float $size, string $font, string $value): string
    {
        $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);

        return sprintf('BT /%s %.1f Tf %.2f %.2f Td (%s) Tj ET', $font, $size, $x, $y, $escaped);
    }

    private function assemblePdf(string $contentStream): string
    {
        $objects = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
            3 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>",
            4 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>",
            5 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>",
            6 => "<< /Length ".strlen($contentStream)." >>\nstream\n".$contentStream."\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($offsets as $num => $offset) {
            if ($num === 0) {
                continue;
            }
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
