@php
    $topLeftCornerSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 58" width="340" height="58">'
        .'<path d="M0,0 L330,0 Q300,52 205,52 L0,52 Z" fill="#F97316"/>'
        .'<path d="M0,36 L198,36 Q262,36 286,0" fill="none" stroke="#FFFFFF" stroke-width="2.5"/>'
        .'</svg>';

    $topRightBlockSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 150 38" width="150" height="38">'
        .'<rect x="0" y="0" width="150" height="34" fill="#F97316"/>'
        .'</svg>';

    $bottomLeftBarSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 32" width="500" height="32">'
        .'<rect x="0" y="0" width="490" height="32" fill="#F97316"/>'
        .'</svg>';

    $bottomRightCornerSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 280 56" width="280" height="56">'
        .'<path d="M280,56 L10,56 Q44,6 135,6 L280,6 Z" fill="#F97316"/>'
        .'<path d="M280,22 L145,22 Q82,22 56,56" fill="none" stroke="#FFFFFF" stroke-width="2.5"/>'
        .'</svg>';

    $topLeftCornerUri = 'data:image/svg+xml;base64,'.base64_encode($topLeftCornerSvg);
    $topRightBlockUri = 'data:image/svg+xml;base64,'.base64_encode($topRightBlockSvg);
    $bottomLeftBarUri = 'data:image/svg+xml;base64,'.base64_encode($bottomLeftBarSvg);
    $bottomRightCornerUri = 'data:image/svg+xml;base64,'.base64_encode($bottomRightCornerSvg);
    $letterWatermarkUri = $company['watermark_portrait_uri'] ?? '';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>{{ $renderedSubject }} - {{ $documentNumber }}</title>
<style>
    @page {
        size: {{ $pageSize ?? 'A4' }} {{ $orientation ?? 'portrait' }};
        margin: {{ $showHeader ? '47mm' : '18mm' }} 16mm {{ $showFooter ? '26.5mm' : '16mm' }} 16mm;
    }
    * {
        box-sizing: border-box;
    }
    body {
        margin: 0;
        padding: 0;
        font-family: Helvetica, Arial, sans-serif;
        font-size: 9.1pt;
        line-height: 1.42;
        color: #1E293B;
    }
    .corner-tl {
        position: fixed;
        top: {{ $showHeader ? '-47mm' : '-18mm' }};
        left: -16mm;
        width: 82mm;
        height: auto;
        z-index: 2;
    }
    .corner-tr {
        position: fixed;
        top: {{ $showHeader ? '-47mm' : '-18mm' }};
        right: -16mm;
        width: 38mm;
        height: auto;
        z-index: 2;
    }
    .corner-bl {
        position: fixed;
        bottom: {{ $showFooter ? '-26.5mm' : '-16mm' }};
        left: -16mm;
        width: 132mm;
        height: 8.5mm;
        z-index: 2;
    }
    .corner-br {
        position: fixed;
        bottom: {{ $showFooter ? '-26.5mm' : '-16mm' }};
        right: -16mm;
        width: 68mm;
        height: auto;
        z-index: 2;
    }
    .letter-watermark {
        position: fixed;
        top: -10mm;
        left: -12mm;
        width: 202mm;
        height: 242mm;
        z-index: -1;
    }
    .doc-header {
        position: fixed;
        top: -36mm;
        left: 0;
        right: 0;
        height: 29mm;
    }
    .doc-header-inner {
        border-bottom: 1.4pt solid #F97316;
        padding-bottom: 2mm;
    }
    .doc-heading-banner {
        text-align: center;
        margin-top: 2mm;
    }
    .doc-heading-title {
        display: inline-block;
        font-family: "DejaVu Serif", Georgia, serif;
        font-size: 14pt;
        font-weight: 700;
        color: #0F294A;
        text-transform: uppercase;
        letter-spacing: 1.2pt;
        padding-bottom: 1mm;
        border-bottom: 1.6pt solid #F97316;
    }
    .doc-footer {
        position: fixed;
        bottom: -17.5mm;
        left: 0;
        right: 0;
        height: 12.5mm;
        border-top: 1.2pt solid #F97316;
        padding-top: 1.3mm;
        font-size: 7.5pt;
        line-height: 1.3;
        color: #111827;
    }
    .header-table, .footer-table, .sign-table {
        width: 100%;
        border-collapse: collapse;
    }
    .page-number:after {
        content: "Page " counter(page);
    }
    .ref-row {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 2.8mm;
        padding-bottom: 1.5mm;
        border-bottom: 0.6pt solid #E2E8F0;
        font-size: 8.8pt;
        color: #334155;
    }
    .ref-row td {
        padding-bottom: 1.4mm;
    }
    .doc-subject-line {
        font-size: 10.2pt;
        font-weight: 700;
        color: #0F294A;
        margin: 0 0 2.5mm 0;
    }
    .doc-body p {
        margin: 0 0 1.8mm 0;
        text-align: justify;
    }
    .doc-body h3 {
        font-size: 9.7pt;
        font-weight: 700;
        color: #0F294A;
        border-left: 2.4pt solid #F97316;
        padding: 0.2mm 0 0.2mm 2.3mm;
        margin: 2.8mm 0 1.1mm 0;
        letter-spacing: 0.15pt;
        page-break-after: avoid;
    }
    .doc-body ul, .doc-body ol {
        margin: 0.3mm 0 2mm 0;
        padding-left: 5.5mm;
    }
    .doc-body li {
        margin-bottom: 0.6mm;
        color: #1E293B;
    }
    .doc-body table {
        width: 100%;
        border-collapse: collapse;
        margin: 2mm 0 3mm 0;
        font-size: 8.5pt;
        page-break-inside: avoid;
    }
    .doc-body th, .doc-body td {
        border: 0.6pt solid #CBD5E1;
        padding: 1.3mm 2.4mm;
        text-align: left;
    }
    .doc-body th {
        color: #0F294A;
        font-weight: 700;
        border-bottom: 1.2pt solid #F97316;
    }
    .sign-block {
        margin-top: 5mm;
        page-break-inside: avoid;
    }
    /* HR_SIGN_BOTTOM_CSS */
    @if (! empty($customCss))
        {!! $customCss !!}
    @endif
</style>
</head>
<body>

<img class="letter-watermark" src="{{ $letterWatermarkUri }}" alt="">

@if ($showHeader)
<img class="corner-tl" src="{{ $topLeftCornerUri }}" alt="">
<img class="corner-tr" src="{{ $topRightBlockUri }}" alt="">

<header class="doc-header">
    <div class="doc-header-inner">
        <table class="header-table">
            <tr>
                <td style="vertical-align:middle; width:56%;">
                    @if ($showLogo && ! empty($company['logo_data_uri']))
                        <img src="{{ $company['logo_data_uri'] }}" alt="{{ $company['short_name'] }}" style="height:17mm; width:auto;">
                    @else
                        <strong style="font-size:14pt; color:#F97316;">{{ $company['short_name'] }}</strong>
                    @endif
                </td>
                <td style="vertical-align:middle; text-align:right; font-size:8.8pt; line-height:1.5; color:#334155;">
                    <div><strong style="color:#0F294A;">CIN:</strong> {{ $company['cin'] ?? 'U62012UP2025PTC222598' }}</div>
                    <div style="color:#0F294A; font-weight:700;">{{ $company['website_display'] ?? 'www.rsorangetech.com' }}</div>
                </td>
            </tr>
        </table>
    </div>
    <div class="doc-heading-banner"><span class="doc-heading-title">{{ $documentTypeName ?: $renderedSubject }}</span></div>
</header>
@endif

@if ($showFooter)
<img class="corner-bl" src="{{ $bottomLeftBarUri }}" alt="">
<img class="corner-br" src="{{ $bottomRightCornerUri }}" alt="">

<footer class="doc-footer">
    <table class="footer-table">
        <tr>
            <td style="text-align:center; padding-left:10mm;">
                @if (! empty($renderedFooter))
                    {!! $renderedFooter !!}
                @else
                    <div><strong>BRANCH:</strong> &nbsp; {{ $company['address'] }}</div>
                    <div style="margin-top:0.5mm;"><strong>Email:</strong> {{ $company['hr_email'] ?? 'hr@rsorangetech.com' }} &nbsp;|&nbsp; <strong>Mob:</strong> {{ $company['phone'] }}</div>
                @endif
            </td>
            <td style="text-align:right; width:18mm; font-size:8pt; color:#64748B;">
                <span class="page-number"></span>
            </td>
        </tr>
    </table>
</footer>
@endif

<main>
    @if (! empty($renderedHeader))
        <div style="margin-bottom:4mm;">{!! $renderedHeader !!}</div>
    @endif

    <table class="ref-row">
        <tr>
            <td><strong>Ref:</strong> {{ $documentNumber }}</td>
            <td style="text-align:right;"><strong>Date:</strong> {{ $issueDateDisplay }}</td>
        </tr>
    </table>

    <div class="doc-body">
        {!! $renderedBody !!}
    </div>

    <div class="sign-block" id="hr-sign-block">
        @php
            $letterStampUri = ! empty($signAssets['stamp_data_uri'])
                ? $signAssets['stamp_data_uri']
                : ($signAssets['default_seal_data_uri'] ?? '');
        @endphp
        <table class="sign-table">
            <tr>
                <td style="vertical-align:bottom; width:62%;">
                    <div style="font-size:9pt; color:#334155; margin-bottom:1.2mm;">Warm regards,</div>
                    @if (! empty($signAssets['signature_data_uri']))
                        <div style="margin-bottom:1mm;">
                            <img src="{{ $signAssets['signature_data_uri'] }}" alt="Authorized Signatory" style="height:{{ $letterStampUri === '' ? '17mm' : '12mm' }}; width:auto;">
                        </div>
                    @else
                        <div style="height:8mm;"></div>
                    @endif
                    <div style="font-weight:700; font-size:9.8pt; color:#0F172A;">{{ $signatoryName }}</div>
                    <div style="font-size:8.8pt; color:#475569;">{{ $signatoryDesignation }}</div>
                    <div style="font-size:8.5pt; color:#475569; margin-top:0.5mm;">{{ $company['name'] }}</div>
                </td>
                <td style="vertical-align:bottom; text-align:right;">
                    @if ($showStamp && $letterStampUri !== '')
                        <img src="{{ $letterStampUri }}" alt="Company Stamp" style="height:17mm; width:auto; opacity:0.9;">
                    @endif
                </td>
            </tr>
        </table>
    </div>
</main>
</body>
</html>
