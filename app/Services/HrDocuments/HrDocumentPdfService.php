<?php

namespace App\Services\HrDocuments;

use App\Models\HrDocuments\HrDocumentSignatory;
use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\HrDocuments\HrGeneratedDocument;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HrDocumentPdfService
{
    public function __construct(
        protected CompanyBrandingResolver $branding,
        protected TemplateVariableResolverService $resolver
    ) {}

    /**
     * Render a generated HR document to PDF bytes (A4 corporate letter or RS OrangeTech certificate).
     */
    public function renderPdfBytes(HrGeneratedDocument $document): string
    {
        $html = $this->renderHtmlDocument($document);
        $template = $document->template;
        $pageSize = strtolower((string) ($template?->page_size ?: 'a4'));
        $orientation = strtolower((string) ($template?->orientation ?: 'portrait'));

        return $this->renderDompdfWithBottomSignature($html, $pageSize, $orientation);
    }

    /**
     * Render DomPDF bytes and pin the corporate letter signature block to the bottom of its final page.
     */
    public function renderDompdfWithBottomSignature(string $html, string $pageSize = 'a4', string $orientation = 'portrait'): string
    {
        // PDF core Helvetica lacks the ₹ glyph; normalize stray rupee symbols cleanly to Rs.
        if (! str_contains($html, 'cert-page')) {
            $html = str_replace(['₹ ', '₹'], ['Rs. ', 'Rs. '], $html);
        }

        $tempDirs = [];
        $makeDompdf = function (string $sourceHtml) use ($pageSize, $orientation, &$tempDirs) {
            $tmpDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'rso-dompdf-'.Str::uuid();
            if (@mkdir($tmpDir, 0775, true) || is_dir($tmpDir)) {
                $tempDirs[] = $tmpDir;
            } else {
                $tmpDir = sys_get_temp_dir();
            }

            return Pdf::loadHTML($sourceHtml)
                ->setPaper($pageSize, $orientation)
                ->setOption('tempDir', $tmpDir)
                ->setOption('isRemoteEnabled', false)
                ->setOption('isHtml5ParserEnabled', true)
                ->getDomPDF();
        };

        $cleanup = function () use (&$tempDirs): void {
            $this->clearDompdfImageCache();
            if (function_exists('gc_collect_cycles')) {
                gc_collect_cycles();
            }
            foreach ($tempDirs as $dir) {
                @File::deleteDirectory($dir);
            }
            $tempDirs = [];
        };

        $this->clearDompdfImageCache();
        $dompdf = $makeDompdf($html);

        if (! str_contains($html, '/* HR_SIGN_BOTTOM_CSS */')) {
            try {
                $dompdf->render();

                return (string) $dompdf->output();
            } finally {
                unset($dompdf);
                $cleanup();
            }
        }

        try {
            $signInfo = null;
            $dompdf->setCallbacks([
                'end_frame' => [
                    'event' => 'end_frame',
                    'f' => function ($frame) use (&$signInfo): void {
                        $node = $frame->get_node();
                        if ($node && method_exists($node, 'getAttribute') && $node->getAttribute('id') === 'hr-sign-block') {
                            $signInfo = [
                                'pb' => $frame->get_padding_box(),
                                'cb' => $frame->get_containing_block(),
                            ];
                        }
                    },
                ],
            ]);
            $dompdf->render();

            if ($signInfo !== null) {
                $pb = $signInfo['pb'];
                $cb = $signInfo['cb'];
                $printableBottom = (float) ($cb['y'] ?? 0) + (float) ($cb['h'] ?? 0);
                $signBottom = (float) ($pb['y'] ?? 0) + (float) ($pb['h'] ?? 0);
                // Leave ~8pt (~2.8mm) breathing space above the branch footer line
                $extraGapPt = round($printableBottom - $signBottom - 8.0, 2);

                if ($extraGapPt > 8.0) {
                    unset($dompdf);
                    $this->clearDompdfImageCache();

                    $adjustedHtml = str_replace(
                        '/* HR_SIGN_BOTTOM_CSS */',
                        "#hr-sign-block { padding-top: {$extraGapPt}pt; }",
                        $html
                    );
                    $adjustedDompdf = $makeDompdf($adjustedHtml);
                    $adjustedDompdf->render();

                    return (string) $adjustedDompdf->output();
                }
            }

            return (string) $dompdf->output();
        } finally {
            unset($dompdf, $adjustedDompdf);
            $cleanup();
        }
    }

    private function clearDompdfImageCache(): void
    {
        if (class_exists(\Dompdf\Image\Cache::class)) {
            \Dompdf\Image\Cache::clear();
        }
    }

    /**
     * Generate and persist a private PDF on the 'local' disk, updating document metadata.
     */
    public function generateAndStore(HrGeneratedDocument $document): HrGeneratedDocument
    {
        $bytes = $this->renderPdfBytes($document);
        $year = ($document->issue_date ?? now())->format('Y');
        $safeBase = Str::slug($document->document_number ?: 'document-'.$document->id, '-');
        $filename = $safeBase.'-v'.$document->revision_number.'.pdf';
        $path = "hr-generated-documents/{$year}/{$document->id}/{$filename}";

        Storage::disk('local')->put($path, $bytes);

        $document->update([
            'pdf_path' => $path,
            'pdf_filename' => $filename,
            'pdf_size' => strlen($bytes),
            'pdf_checksum_sha256' => hash('sha256', $bytes),
        ]);

        return $document->fresh();
    }

    /**
     * Render the Blade HTML string for either PDF generation or iframe/inline preview.
     */
    public function renderHtmlDocument(HrGeneratedDocument $document): string
    {
        $document->loadMissing(['template', 'templateVersion', 'signatory', 'documentType']);
        $template = $document->template;
        $version = $document->templateVersion;
        $payload = $document->payload_json ?? [];

        return $this->renderViewHtml(
            template: $template,
            signatory: $document->signatory,
            context: $payload,
            renderedSubject: $document->rendered_subject,
            renderedBody: $document->rendered_body_html,
            renderedHeader: $version?->header_html ? $this->resolver->renderHtml($version->header_html, $payload) : '',
            renderedFooter: $version?->footer_html ? $this->resolver->renderHtml($version->footer_html, $payload) : '',
            customCss: (string) ($version?->custom_css ?? ''),
            documentNumber: $document->document_number ?: 'DRAFT-PREVIEW',
            issueDateDisplay: ($document->issue_date ?? now())->format('d-m-Y'),
            recipientName: $document->recipient_name,
            recipientCode: (string) ($document->recipient_code ?? ''),
            recipientEmail: (string) ($document->recipient_email ?? ''),
        );
    }

    /**
     * Shared renderer used by both Document Generation and Template Preview.
     *
     * @param  array<string, mixed>  $context
     */
    public function renderViewHtml(
        ?HrDocumentTemplate $template,
        ?HrDocumentSignatory $signatory,
        array $context,
        string $renderedSubject,
        string $renderedBody,
        string $renderedHeader = '',
        string $renderedFooter = '',
        string $customCss = '',
        string $documentNumber = 'DRAFT-PREVIEW',
        string $issueDateDisplay = '',
        string $recipientName = '',
        string $recipientCode = '',
        string $recipientEmail = ''
    ): string {
        $orientation = strtolower((string) ($template?->orientation ?? 'portrait'));
        $isCertificate = $orientation === 'landscape';
        $view = $isCertificate
            ? 'admin.hr.documents.pdf.a4-certificate'
            : 'admin.hr.documents.pdf.a4-letter';

        return view($view, [
            'company' => $this->branding->resolve(),
            'signAssets' => $this->branding->resolveSignatoryAssets($signatory),
            'pageSize' => $template?->page_size ?? 'A4',
            'orientation' => $orientation,
            'showLogo' => (bool) ($template?->show_logo ?? true),
            'showHeader' => (bool) ($template?->show_header ?? true),
            'showFooter' => (bool) ($template?->show_footer ?? true),
            'showStamp' => (bool) ($template?->show_stamp ?? true),
            'renderedSubject' => $renderedSubject,
            'renderedBody' => $renderedBody,
            'renderedHeader' => $renderedHeader,
            'renderedFooter' => $renderedFooter,
            'customCss' => $customCss,
            'documentNumber' => $documentNumber,
            'issueDateDisplay' => $issueDateDisplay ?: now()->format('d-m-Y'),
            'recipientName' => $recipientName ?: (string) ($context['employee_name'] ?? ''),
            'recipientCode' => $recipientCode ?: (string) ($context['employee_id'] ?? ''),
            'recipientEmail' => $recipientEmail ?: (string) ($context['employee_email'] ?? ''),
            'recipientDesignation' => (string) ($context['employee_designation'] ?? ''),
            'recipientDepartment' => (string) ($context['employee_department'] ?? ''),
            'recipientAddress' => (string) ($context['employee_address'] ?? ''),
            'signatoryName' => $signatory?->name ?? (string) ($context['signatory_name'] ?? 'Authorized Signatory'),
            'signatoryDesignation' => $signatory?->designation ?? (string) ($context['signatory_designation'] ?? 'Director'),
            'documentTypeName' => (string) ($template?->documentType?->name ?? $renderedSubject),
        ])->render();
    }
}
