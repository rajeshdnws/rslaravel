@php
    $topRightSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 220" width="320" height="220">'
        .'<polygon points="320,0 110,0 320,115" fill="#F97316"/>'
        .'<polygon points="320,0 215,0 320,210" fill="#EA580C"/>'
        .'<polygon points="320,0 135,0 320,62" fill="#C2410C"/>'
        .'<line x1="110" y1="0" x2="320" y2="115" stroke="#D4AF37" stroke-width="3"/>'
        .'<line x1="215" y1="0" x2="320" y2="210" stroke="#D4AF37" stroke-width="2.5"/>'
        .'<g fill="#431407" opacity="0.55">'
        .'<circle cx="205" cy="10" r="2.2"/><circle cx="220" cy="10" r="2.2"/><circle cx="235" cy="10" r="2.2"/><circle cx="250" cy="10" r="2.2"/><circle cx="265" cy="10" r="2.2"/><circle cx="280" cy="10" r="2.2"/><circle cx="295" cy="10" r="2.2"/><circle cx="310" cy="10" r="2.2"/>'
        .'<circle cx="228" cy="20" r="2.2"/><circle cx="243" cy="20" r="2.2"/><circle cx="258" cy="20" r="2.2"/><circle cx="273" cy="20" r="2.2"/><circle cx="288" cy="20" r="2.2"/><circle cx="303" cy="20" r="2.2"/>'
        .'<circle cx="252" cy="30" r="2.2"/><circle cx="267" cy="30" r="2.2"/><circle cx="282" cy="30" r="2.2"/><circle cx="297" cy="30" r="2.2"/><circle cx="312" cy="30" r="2.2"/>'
        .'<circle cx="276" cy="40" r="2.2"/><circle cx="291" cy="40" r="2.2"/><circle cx="306" cy="40" r="2.2"/>'
        .'</g></svg>';

    $bottomLeftSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 220" width="340" height="220">'
        .'<polygon points="0,220 0,15 110,220" fill="#EA580C"/>'
        .'<polygon points="0,220 0,85 210,220" fill="#F97316"/>'
        .'<polygon points="0,220 0,145 255,220" fill="#C2410C"/>'
        .'<line x1="0" y1="15" x2="110" y2="220" stroke="#D4AF37" stroke-width="3"/>'
        .'<line x1="0" y1="85" x2="210" y2="220" stroke="#D4AF37" stroke-width="2.5"/>'
        .'<g fill="#431407" opacity="0.55">'
        .'<circle cx="14" cy="170" r="2.2"/><circle cx="29" cy="170" r="2.2"/>'
        .'<circle cx="14" cy="182" r="2.2"/><circle cx="29" cy="182" r="2.2"/><circle cx="44" cy="182" r="2.2"/><circle cx="59" cy="182" r="2.2"/>'
        .'<circle cx="14" cy="194" r="2.2"/><circle cx="29" cy="194" r="2.2"/><circle cx="44" cy="194" r="2.2"/><circle cx="59" cy="194" r="2.2"/><circle cx="74" cy="194" r="2.2"/><circle cx="89" cy="194" r="2.2"/>'
        .'<circle cx="14" cy="206" r="2.2"/><circle cx="29" cy="206" r="2.2"/><circle cx="44" cy="206" r="2.2"/><circle cx="59" cy="206" r="2.2"/><circle cx="74" cy="206" r="2.2"/><circle cx="89" cy="206" r="2.2"/><circle cx="104" cy="206" r="2.2"/><circle cx="119" cy="206" r="2.2"/><circle cx="134" cy="206" r="2.2"/>'
        .'</g></svg>';

    $topRightUri = 'data:image/svg+xml;base64,'.base64_encode($topRightSvg);
    $bottomLeftUri = 'data:image/svg+xml;base64,'.base64_encode($bottomLeftSvg);
    $watermarkUri = $company['watermark_landscape_uri'] ?? '';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>{{ $renderedSubject }} - {{ $recipientName }}</title>
<style>
    @page {
        size: A4 landscape;
        margin: 0;
    }
    * {
        box-sizing: border-box;
    }
    html, body {
        margin: 0;
        padding: 0;
        width: 297mm;
        height: 209mm;
        font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
        color: #1E293B;
        background: #FFFFFF;
    }
    .cert-page {
        position: relative;
        width: 297mm;
        height: 209mm;
        background: #FFFFFF;
        overflow: hidden;
    }
    .frame-outer {
        position: absolute;
        top: 8mm;
        right: 10mm;
        bottom: 8mm;
        left: 10mm;
        border: 1.4pt solid #C89D3C;
    }
    .frame-inner {
        position: absolute;
        top: 10.5mm;
        right: 12.5mm;
        bottom: 10.5mm;
        left: 12.5mm;
        border: 2.6pt solid #C89D3C;
    }
    .corner-tr {
        position: absolute;
        top: 0;
        right: 0;
        width: 70mm;
        height: auto;
        z-index: 4;
    }
    .corner-bl {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 74mm;
        height: auto;
        z-index: 4;
    }
    .watermark {
        position: absolute;
        top: 11mm;
        left: 14mm;
        width: 269mm;
        height: 187mm;
        z-index: 1;
    }
    .cert-content {
        position: relative;
        z-index: 6;
        padding: 13.5mm 25mm 0 25mm;
        text-align: center;
    }
    .cert-logo {
        height: 20mm;
        width: auto;
        margin-bottom: 2.5mm;
    }
    .cert-title {
        font-family: DejaVu Serif, Georgia, "Times New Roman", serif;
        font-size: 29pt;
        font-weight: 400;
        color: #1D3557;
        margin: 0 0 3.5mm 0;
        letter-spacing: 0.4pt;
    }
    .cert-subtitle {
        font-size: 12.5pt;
        color: #1E293B;
        margin: 0 0 2.5mm 0;
    }
    .cert-recipient {
        font-size: 32pt;
        font-weight: 400;
        color: #C89D3C;
        margin: 0;
        line-height: 1.15;
    }
    .cert-rule {
        width: 62%;
        height: 1pt;
        background: #64748B;
        margin: 3mm auto 5mm auto;
    }
    .cert-body {
        width: 86%;
        margin: 0 auto;
        font-size: 11.8pt;
        line-height: 1.52;
        color: #1E293B;
        text-align: center;
    }
    .cert-body p {
        margin: 0 0 3.5mm 0;
    }
    .cert-footer-table {
        position: absolute;
        top: 153mm;
        left: 26mm;
        width: 245mm;
        border-collapse: collapse;
        z-index: 7;
    }
    .cert-meta-cell {
        vertical-align: bottom;
        text-align: left;
        font-size: 10.2pt;
        line-height: 1.55;
        color: #0F172A;
        padding-bottom: 2mm;
    }
    .cert-sign-cell {
        vertical-align: bottom;
        text-align: center;
        width: 72mm;
    }
    .sign-visual {
        height: 21mm;
        margin-bottom: 1.5mm;
    }
    .stamp-img {
        height: 20mm;
        width: auto;
        opacity: 0.92;
    }
    .sig-img {
        height: 20mm;
        width: auto;
        vertical-align: middle;
    }
    .sig-img--split {
        height: 15mm;
        margin-right: -8mm;
    }
    .signatory-name {
        font-size: 11.5pt;
        font-weight: 700;
        color: #1D3557;
        text-transform: uppercase;
        letter-spacing: 0.4pt;
    }
    .signatory-role {
        font-size: 9pt;
        color: #1E293B;
        text-transform: uppercase;
        letter-spacing: 0.6pt;
        margin-top: 1pt;
    }
    @if (! empty($customCss))
        {!! $customCss !!}
    @endif
</style>
</head>
<body>
<div class="cert-page">
    <div class="frame-outer"></div>
    <div class="frame-inner"></div>
    <img class="corner-tr" src="{{ $topRightUri }}" alt="">
    <img class="corner-bl" src="{{ $bottomLeftUri }}" alt="">
    <img class="watermark" src="{{ $watermarkUri }}" alt="">

    <div class="cert-content">
        @if ($showLogo && ! empty($company['logo_data_uri']))
            <img class="cert-logo" src="{{ $company['logo_data_uri'] }}" alt="{{ $company['short_name'] }}">
        @endif

        <h1 class="cert-title">{{ $renderedSubject }}</h1>
        <div class="cert-subtitle">This certificate is awarded to</div>
        <div class="cert-recipient">{{ $recipientName }}</div>
        <div class="cert-rule"></div>

        <div class="cert-body">
            {!! $renderedBody !!}
        </div>
    </div>

    <table class="cert-footer-table">
        <tr>
            <td class="cert-meta-cell">
                <div><strong>Date of Issue:</strong> {{ $issueDateDisplay }}</div>
                <div><strong>Certificate Number:</strong> {{ $documentNumber }}</div>
            </td>
            <td class="cert-sign-cell">
                @php
                    $certStampUri = ! empty($signAssets['stamp_data_uri'])
                        ? $signAssets['stamp_data_uri']
                        : ($signAssets['default_seal_data_uri'] ?? '');
                @endphp
                <div class="sign-visual">
                    @if (! empty($signAssets['signature_data_uri']))
                        <img class="sig-img {{ $certStampUri !== '' ? 'sig-img--split' : '' }}" src="{{ $signAssets['signature_data_uri'] }}" alt="Authorized Signatory">
                    @endif
                    @if ($showStamp && $certStampUri !== '')
                        <img class="stamp-img" src="{{ $certStampUri }}" alt="Company Seal">
                    @endif
                </div>
                <div class="signatory-name">{{ $signatoryName }}</div>
                <div class="signatory-role">{{ $signatoryDesignation }}</div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>
