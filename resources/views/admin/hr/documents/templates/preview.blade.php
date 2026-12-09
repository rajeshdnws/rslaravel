@extends('admin.layout', ['heading' => 'Preview: '.$template->name, 'title' => 'Template Preview'])

@section('content')
<x-admin.page-header
    eyebrow="TEMPLATE PREVIEW (v{{ $version->version_number }})"
    :title="$template->name"
    :subtitle="$template->category?->name.' · '.$template->documentType?->name"
>
    <x-slot:actions>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.edit', $template) }}">Back to Editor</a>
        <button type="button" class="admin-button btn-sm" onclick="window.print()">Print Preview</button>
    </x-slot:actions>
</x-admin.page-header>

<section class="panel invoice-panel no-print" style="margin-bottom:18px;">
    <form method="GET" action="{{ route('admin.hr.documents.templates.preview', $template) }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        <label style="flex:1; min-width:240px;">
            Preview With Employee / Intern Data
            <select name="employee_id">
                <option value="">Sample Placeholder Data</option>
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}" @selected($selectedEmployee?->id === $emp->id)>
                        {{ $emp->employee_code }} — {{ $emp->fullName() }} ({{ $emp->employmentTypeLabel() }})
                    </option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="admin-button secondary">Render Preview</button>
    </form>
</section>

@if ($template->orientation === 'landscape')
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
            .'</g></svg>';
        $bottomLeftSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 220" width="340" height="220">'
            .'<polygon points="0,220 0,15 110,220" fill="#EA580C"/>'
            .'<polygon points="0,220 0,85 210,220" fill="#F97316"/>'
            .'<polygon points="0,220 0,145 255,220" fill="#C2410C"/>'
            .'<line x1="0" y1="15" x2="110" y2="220" stroke="#D4AF37" stroke-width="3"/>'
            .'<line x1="0" y1="85" x2="210" y2="220" stroke="#D4AF37" stroke-width="2.5"/>'
            .'<g fill="#431407" opacity="0.55">'
            .'<circle cx="14" cy="182" r="2.2"/><circle cx="29" cy="182" r="2.2"/><circle cx="44" cy="182" r="2.2"/><circle cx="59" cy="182" r="2.2"/>'
            .'<circle cx="14" cy="194" r="2.2"/><circle cx="29" cy="194" r="2.2"/><circle cx="44" cy="194" r="2.2"/><circle cx="59" cy="194" r="2.2"/><circle cx="74" cy="194" r="2.2"/><circle cx="89" cy="194" r="2.2"/>'
            .'<circle cx="14" cy="206" r="2.2"/><circle cx="29" cy="206" r="2.2"/><circle cx="44" cy="206" r="2.2"/><circle cx="59" cy="206" r="2.2"/><circle cx="74" cy="206" r="2.2"/><circle cx="89" cy="206" r="2.2"/><circle cx="104" cy="206" r="2.2"/><circle cx="119" cy="206" r="2.2"/>'
            .'</g></svg>';
    @endphp
    <div style="position:relative; background:#FFFFFF; max-width:1040px; min-height:700px; margin:0 auto; padding:54px 86px 46px; border:1px solid #CBD5E1; box-shadow:0 12px 32px rgba(15,23,42,0.08); overflow:hidden; color:#1E293B;">
        <div style="position:absolute; top:22px; right:26px; bottom:22px; left:26px; border:1.5px solid #C89D3C; pointer-events:none;"></div>
        <div style="position:absolute; top:28px; right:32px; bottom:28px; left:32px; border:3px solid #C89D3C; pointer-events:none;"></div>
        <img src="data:image/svg+xml;base64,{{ base64_encode($topRightSvg) }}" alt="" style="position:absolute; top:0; right:0; width:240px; height:auto; pointer-events:none;">
        <img src="data:image/svg+xml;base64,{{ base64_encode($bottomLeftSvg) }}" alt="" style="position:absolute; bottom:0; left:0; width:255px; height:auto; pointer-events:none;">
        @if (! empty($company['watermark_landscape_uri']))
            <img src="{{ $company['watermark_landscape_uri'] }}" alt="" style="position:absolute; top:28px; left:32px; width:calc(100% - 64px); height:calc(100% - 56px); object-fit:contain; pointer-events:none;">
        @endif

        <div style="position:relative; z-index:2; text-align:center;">
            @if ($template->show_logo && ! empty($company['logo_data_uri']))
                <img src="{{ $company['logo_data_uri'] }}" alt="{{ $company['short_name'] }}" style="height:74px; width:auto; margin-bottom:12px;">
            @endif
            <h1 style="font-family:Georgia, 'Times New Roman', serif; font-size:40px; font-weight:400; color:#1D3557; margin:0 0 14px;">{{ $renderedSubject }}</h1>
            <div style="font-size:16px; color:#1E293B; margin-bottom:10px;">This certificate is awarded to</div>
            <div style="font-size:42px; color:#C89D3C; line-height:1.15; font-weight:500;">{{ $context['employee_name'] }}</div>
            <div style="width:62%; height:1.5px; background:#64748B; margin:12px auto 22px;"></div>

            <div style="max-width:780px; margin:0 auto; font-size:16px; line-height:1.65; color:#1E293B;">
                {!! $renderedBody !!}
            </div>

            <div style="margin-top:46px; display:flex; justify-content:space-between; align-items:flex-end; text-align:left;">
                <div style="font-size:14px; line-height:1.6; color:#0F172A;">
                    <div><strong>Date of Issue:</strong> {{ $context['issue_date'] }}</div>
                    <div><strong>Certificate Number:</strong> {{ $context['document_number'] }}</div>
                </div>
                <div style="text-align:center; min-width:210px;">
                    @php
                        $prevStampUri = ! empty($signAssets['stamp_data_uri'])
                            ? $signAssets['stamp_data_uri']
                            : ($signAssets['default_seal_data_uri'] ?? '');
                    @endphp
                    <div style="height:78px; display:flex; align-items:center; justify-content:center;">
                        @if (! empty($signAssets['signature_data_uri']))
                            <img src="{{ $signAssets['signature_data_uri'] }}" alt="Authorized Signatory" style="max-height:{{ $prevStampUri === '' ? '76px' : '56px' }}; margin-right:{{ $prevStampUri !== '' ? '-18px' : '0' }};">
                        @endif
                        @if ($template->show_stamp && $prevStampUri !== '')
                            <img src="{{ $prevStampUri }}" alt="Seal" style="height:74px;">
                        @endif
                    </div>
                    <div style="font-size:15px; font-weight:800; color:#1D3557; text-transform:uppercase;">{{ $context['signatory_name'] }}</div>
                    <div style="font-size:13px; color:#1E293B; text-transform:uppercase; letter-spacing:0.06em;">{{ $context['signatory_designation'] }}</div>
                </div>
            </div>
        </div>
    </div>
@else
    @php
        $topLeftCornerSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 58" width="340" height="58"><path d="M0,0 L330,0 Q300,52 205,52 L0,52 Z" fill="#F97316"/><path d="M0,36 L198,36 Q262,36 286,0" fill="none" stroke="#FFFFFF" stroke-width="2.5"/></svg>';
        $topRightBlockSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 150 38" width="150" height="38"><rect x="0" y="0" width="150" height="34" fill="#F97316"/></svg>';
        $bottomLeftBarSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 32" width="500" height="32"><rect x="0" y="0" width="490" height="32" fill="#F97316"/></svg>';
        $bottomRightCornerSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 280 56" width="280" height="56"><path d="M280,56 L10,56 Q44,6 135,6 L280,6 Z" fill="#F97316"/><path d="M280,22 L145,22 Q82,22 56,56" fill="none" stroke="#FFFFFF" stroke-width="2.5"/></svg>';
    @endphp
    <div style="position:relative; display:flex; flex-direction:column; background:#FFFFFF; max-width:794px; min-height:1050px; margin:0 auto; padding:56px 54px 86px; border:1px solid #CBD5E1; border-radius:4px; box-shadow:0 12px 32px rgba(15,23,42,0.08); font-family:'Segoe UI', Inter, system-ui, -apple-system, sans-serif; color:#1E293B; overflow:hidden;">
        @if ($template->show_header)
            <img src="data:image/svg+xml;base64,{{ base64_encode($topLeftCornerSvg) }}" alt="" style="position:absolute; top:0; left:0; width:280px; height:auto; pointer-events:none;">
            <img src="data:image/svg+xml;base64,{{ base64_encode($topRightBlockSvg) }}" alt="" style="position:absolute; top:0; right:0; width:130px; height:auto; pointer-events:none;">
        @endif
        @if (! empty($company['watermark_portrait_uri']))
            <img src="{{ $company['watermark_portrait_uri'] }}" alt="" style="position:absolute; inset:18px 10px; width:calc(100% - 20px); height:calc(100% - 36px); object-fit:contain; pointer-events:none;">
        @endif

        <div style="position:relative; z-index:2; flex:1; display:flex; flex-direction:column;">
            @if ($template->show_header)
                <header style="display:flex; justify-content:space-between; align-items:flex-end; gap:16px; border-bottom:2px solid #F97316; padding-bottom:12px; margin-bottom:14px;">
                    <div>
                        @if ($template->show_logo && $company['logo_data_uri'])
                            <img src="{{ $company['logo_data_uri'] }}" alt="{{ $company['short_name'] }}" style="height:64px; width:auto;">
                        @endif
                    </div>
                    <div style="text-align:right; font-size:12px; line-height:1.5; color:#334155;">
                        <div><strong style="color:#0F294A;">CIN:</strong> {{ $company['cin'] ?? 'U62012UP2025PTC222598' }}</div>
                        <div style="color:#0F294A; font-weight:700;">{{ $company['website_display'] ?? 'www.rsorangetech.com' }}</div>
                    </div>
                </header>
                @if ($renderedHeader)
                    <div style="margin-bottom:14px;">{!! $renderedHeader !!}</div>
                @endif
            @endif

            <div style="text-align:center; margin:0 0 18px;">
                <h2 style="display:inline-block; font-family:Georgia, 'Times New Roman', serif; font-size:20px; font-weight:700; margin:0; padding-bottom:4px; border-bottom:2.5px solid #F97316; text-transform:uppercase; letter-spacing:0.08em; color:#0F294A;">
                    {{ $template->documentType?->name ?? $renderedSubject }}
                </h2>
            </div>

            <div style="display:flex; justify-content:space-between; font-size:12px; color:#475569; margin-bottom:14px;">
                <span><strong>Ref:</strong> {{ $context['document_number'] }}</span>
                <span><strong>Date:</strong> {{ $context['issue_date'] }}</span>
            </div>

            <div style="font-size:14px; line-height:1.7; color:#1E293B;">
                <p style="font-weight:700; margin-bottom:12px;">{{ $renderedSubject }}</p>
                {!! $renderedBody !!}
            </div>

            <div style="margin-top:auto; padding-top:36px; display:flex; justify-content:space-between; align-items:flex-end; gap:24px;">
                @php
                    $letterPrevStampUri = ! empty($signAssets['stamp_data_uri'])
                        ? $signAssets['stamp_data_uri']
                        : ($signAssets['default_seal_data_uri'] ?? '');
                @endphp
                <div>
                    <div style="font-size:13px; color:#475569; margin-bottom:10px;">Warm regards,</div>
                    @if (! empty($signAssets['signature_data_uri']))
                        <img src="{{ $signAssets['signature_data_uri'] }}" alt="Authorized Signatory" style="max-height:{{ $letterPrevStampUri === '' ? '74px' : '48px' }}; display:block; margin-bottom:6px;">
                    @else
                        <div style="height:24px;"></div>
                    @endif
                    <div style="font-weight:700; font-size:14px;">{{ $context['signatory_name'] }}</div>
                    <div style="font-size:12.5px; color:#475569;">{{ $context['signatory_designation'] }}</div>
                    <div style="font-size:12px; color:#64748B;">{{ $company['name'] }}</div>
                </div>
                @if ($template->show_stamp && $letterPrevStampUri !== '')
                    <img src="{{ $letterPrevStampUri }}" alt="Official Stamp" style="height:74px; opacity:0.9;">
                @endif
            </div>
        </div>

        @if ($template->show_footer)
            <footer style="position:absolute; left:54px; right:54px; bottom:30px; padding-top:8px; border-top:1.5px solid #F97316; font-size:11.5px; line-height:1.35; color:#111827; text-align:center; z-index:2;">
                @if ($renderedFooter)
                    {!! $renderedFooter !!}
                @else
                    <div><strong>BRANCH:</strong> &nbsp; {{ $company['address'] }}</div>
                    <div><strong>Email:</strong> {{ $company['hr_email'] ?? 'hr@rsorangetech.com' }} &nbsp;|&nbsp; <strong>Mob:</strong> {{ $company['phone'] }}</div>
                @endif
            </footer>
            <img src="data:image/svg+xml;base64,{{ base64_encode($bottomLeftBarSvg) }}" alt="" style="position:absolute; bottom:0; left:0; width:460px; height:24px; pointer-events:none;">
            <img src="data:image/svg+xml;base64,{{ base64_encode($bottomRightCornerSvg) }}" alt="" style="position:absolute; bottom:0; right:0; width:240px; height:auto; pointer-events:none;">
        @endif
    </div>
@endif
@endsection
