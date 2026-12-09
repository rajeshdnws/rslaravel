<?php

namespace App\Services\HrDocuments;

use App\Models\HrDocuments\HrDocumentSignatory;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class CompanyBrandingResolver
{
    /**
     * Resolve RS ORANGETECH company profile & embedded logo for documents and PDFs.
     *
     * @return array<string, string>
     */
    public function resolve(): array
    {
        $defaults = [
            'name' => 'RS ORANGE TECH PRIVATE LIMITED',
            'short_name' => 'RS ORANGETECH',
            'email' => 'info@rsorangetech.com',
            'hr_email' => 'hr@rsorangetech.com',
            'phone' => '+91 73035 36474',
            'address' => '120, Harsh Vihar, Sector 16B, Greater Noida, Uttar Pradesh, 201009',
            'short_address' => 'Greater Noida, UP, 201009',
            'cin' => 'U62012UP2025PTC222598',
            'gstin' => '',
            'pan' => '',
            'website' => 'https://rsorangetech.com/',
            'website_display' => 'www.rsorangetech.com',
        ];

        if (Schema::hasTable('site_settings')) {
            $settings = SiteSetting::query()
                ->whereIn('key', ['site_name', 'contact_email', 'hr_email', 'phone', 'office_address', 'company_cin', 'company_gstin', 'company_pan'])
                ->pluck('value', 'key');

            $defaults['name'] = trim((string) ($settings['site_name'] ?? $defaults['name'])) ?: $defaults['name'];
            $defaults['email'] = trim((string) ($settings['contact_email'] ?? $defaults['email'])) ?: $defaults['email'];
            $defaults['hr_email'] = trim((string) ($settings['hr_email'] ?? $defaults['hr_email'])) ?: $defaults['hr_email'];
            $defaults['phone'] = trim((string) ($settings['phone'] ?? $defaults['phone'])) ?: $defaults['phone'];
            $defaults['cin'] = trim((string) ($settings['company_cin'] ?? $defaults['cin'])) ?: $defaults['cin'];

            if (! empty($settings['office_address'])) {
                $cleanAddress = trim((string) preg_replace('/<br\s*\/?>/i', ', ', (string) $settings['office_address']));
                $cleanAddress = trim((string) preg_replace('/\s*,+\s*/', ', ', strip_tags($cleanAddress)), " ,\t\n\r\0\x0B");
                $defaults['address'] = $cleanAddress ?: $defaults['address'];
            }

            if (stripos($defaults['address'], 'Noida') !== false && preg_match('/\b\d{6}\b/', $defaults['address'], $pinMatch)) {
                $defaults['short_address'] = (stripos($defaults['address'], 'Greater Noida') !== false ? 'Greater Noida' : 'Noida').', UP, '.$pinMatch[0];
            }

            $defaults['gstin'] = trim((string) ($settings['company_gstin'] ?? ''));
            $defaults['pan'] = trim((string) ($settings['company_pan'] ?? ''));
        }

        $logoDataUri = $this->resolveLogoDataUri();

        return [
            ...$defaults,
            'logo_data_uri' => $logoDataUri,
            'logo_html' => $logoDataUri !== ''
                ? '<img src="'.$logoDataUri.'" alt="'.e($defaults['short_name']).' Logo" style="height:46px; width:auto; display:inline-block;">'
                : '<strong>'.e($defaults['short_name']).'</strong>',
            'watermark_portrait_uri' => $this->stylizedWatermarkDataUri(700, 840),
            'watermark_landscape_uri' => $this->stylizedWatermarkDataUri(1000, 700),
        ];
    }

    /**
     * Build a stylized interlocking/overlapping "R" and "S" brand watermark SVG data URI.
     */
    public function stylizedWatermarkDataUri(int $width, int $height): string
    {
        $isLandscape = $width > $height;
        $cx = $width / 2;
        $cy = $height / 2;
        $fontSize = $isLandscape ? 540 : 510;
        $rX = $cx - ($isLandscape ? 68 : 64);
        $rY = $cy + ($isLandscape ? 160 : 162);
        $sX = $cx + ($isLandscape ? 50 : 46);
        $sY = $cy + ($isLandscape ? 220 : 225);
        $ringR = $isLandscape ? 325 : 315;

        // Pixel square accents inspired by RS ORANGETECH logo
        $pxX = $rX - ($isLandscape ? 196 : 182);
        $pxY = $rY - ($isLandscape ? 395 : 372);

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$width.' '.$height.'" width="'.$width.'" height="'.$height.'">'
            .'<g opacity="0.05">'
            // Subtle architectural monogram ring & diagonal crest lines
            .'<circle cx="'.$cx.'" cy="'.$cy.'" r="'.$ringR.'" fill="none" stroke="#F97316" stroke-width="6" stroke-dasharray="22 12"/>'
            .'<circle cx="'.$cx.'" cy="'.$cy.'" r="'.($ringR - 26).'" fill="none" stroke="#0284C7" stroke-width="3"/>'
            // Digital pixel cubes accent on top-left of R
            .'<g fill="#F97316">'
            .'<rect x="'.$pxX.'" y="'.$pxY.'" width="34" height="34" rx="5"/>'
            .'<rect x="'.($pxX + 44).'" y="'.($pxY - 30).'" width="26" height="26" rx="4"/>'
            .'<rect x="'.($pxX - 30).'" y="'.($pxY + 44).'" width="24" height="24" rx="4" fill="#0284C7"/>'
            .'<rect x="'.($pxX + 12).'" y="'.($pxY + 48).'" width="18" height="18" rx="3"/>'
            .'</g>'
            // Stylish tilted "R" in RS Orange
            .'<text x="'.$rX.'" y="'.$rY.'" text-anchor="middle" font-family="DejaVu Serif, Georgia, Times New Roman, serif" '
            .'font-size="'.$fontSize.'" font-weight="700" font-style="italic" fill="#F97316" stroke="#F97316" stroke-width="3">R</text>'
            // White knockout halo layer (DomPDF php-svg-lib ignores paint-order, so stack white under crisp blue S)
            .'<text x="'.$sX.'" y="'.$sY.'" text-anchor="middle" font-family="DejaVu Serif, Georgia, Times New Roman, serif" '
            .'font-size="'.$fontSize.'" font-weight="700" font-style="italic" fill="#FFFFFF" stroke="#FFFFFF" stroke-width="18">S</text>'
            // Interlocking / overlapping "S" in RS Blue cleanly overriding R
            .'<text x="'.$sX.'" y="'.$sY.'" text-anchor="middle" font-family="DejaVu Serif, Georgia, Times New Roman, serif" '
            .'font-size="'.$fontSize.'" font-weight="700" font-style="italic" fill="#0284C7">S</text>'
            .'</g>'
            .'</svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    public function resolveLogoDataUri(): string
    {
        $candidates = [
            public_path('rslogo.png'),
            public_path('images/rslogo.png'),
        ];

        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                $bytes = file_get_contents($path);
                if ($bytes !== false && $bytes !== '') {
                    $mime = mime_content_type($path) ?: 'image/png';

                    return 'data:'.$mime.';base64,'.base64_encode($bytes);
                }
            }
        }

        return '';
    }

    /**
     * Resolve private signatory signature & stamp images as embedded data URIs for Dompdf.
     *
     * @return array{signature_data_uri: string, stamp_data_uri: string, default_seal_data_uri: string, has_combined_seal: bool}
     */
    public function resolveSignatoryAssets(?HrDocumentSignatory $signatory): array
    {
        $defaultSigRelPath = 'hr-signatories/default-authorized-signatory.jpg';
        $sigDataUri = $this->privateImageToDataUri($signatory?->signature_path);
        $stampDataUri = $this->privateImageToDataUri($signatory?->stamp_path);
        $usingDefaultCombined = false;

        if ($sigDataUri === '' || $signatory?->signature_path === $defaultSigRelPath) {
            $bundledPath = resource_path('assets/hr-signatory-seal.jpg');
            if ($sigDataUri === '' && is_file($bundledPath) && is_readable($bundledPath)) {
                $bytes = file_get_contents($bundledPath);
                if ($bytes !== false && $bytes !== '') {
                    $sigDataUri = 'data:image/jpeg;base64,'.base64_encode($bytes);
                }
            }
            if ($sigDataUri !== '' && $stampDataUri === '') {
                $usingDefaultCombined = true;
            }
        }

        return [
            'signature_data_uri' => $sigDataUri,
            'stamp_data_uri' => $stampDataUri,
            'default_seal_data_uri' => $usingDefaultCombined ? '' : $this->defaultCompanySealDataUri(),
            'has_combined_seal' => $usingDefaultCombined,
        ];
    }

    /**
     * Circular navy corporate director seal matching RS ORANGETECH certificate sample.
     */
    public function defaultCompanySealDataUri(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" width="120" height="120">'
            .'<circle cx="60" cy="60" r="54" fill="none" stroke="#1E3A5F" stroke-width="2.2"/>'
            .'<circle cx="60" cy="60" r="36" fill="none" stroke="#1E3A5F" stroke-width="1.3"/>'
            .'<defs><path id="sealTop" d="M 18,60 A 42,42 0 1,1 102,60" /></defs>'
            .'<text font-family="DejaVu Sans, Arial, sans-serif" font-size="8.2" font-weight="700" fill="#1E3A5F" letter-spacing="1.2">'
            .'<textPath href="#sealTop" startOffset="50%" text-anchor="middle">RS ORANGE TECH PRIVATE LIMITED</textPath>'
            .'</text>'
            .'<text x="60" y="63" text-anchor="middle" font-family="DejaVu Sans, Arial, sans-serif" font-size="11" font-weight="700" fill="#1E3A5F">DIR</text>'
            .'<polygon points="60,92 62.2,97 67.5,97 63.2,100 64.8,105 60,102 55.2,105 56.8,100 52.5,97 57.8,97" fill="#1E3A5F"/>'
            .'</svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    private function privateImageToDataUri(?string $path): string
    {
        if (! $path || ! Storage::disk('local')->exists($path)) {
            return '';
        }

        $bytes = Storage::disk('local')->get($path);
        if (! $bytes) {
            return '';
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            default => 'image/png',
        };

        return 'data:'.$mime.';base64,'.base64_encode($bytes);
    }
}
