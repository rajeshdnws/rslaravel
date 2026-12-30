<x-mail::message>
# {{ $lead->type === 'quote' ? 'New Quote Request' : ($lead->type === 'agency' ? 'New Agency Partnership Inquiry' : 'New Contact Message') }}

You have received a new {{ $lead->type }} submission from your website.

<x-mail::panel>
**Name:** {{ $lead->name }}<br>
**Email:** [{{ $lead->email }}](mailto:{{ $lead->email }})<br>
@if($lead->phone)**Phone:** {{ $lead->phone }}<br>@endif
@if($lead->company)**Company:** {{ $lead->company }}<br>@endif
@if($lead->website)**Website:** {{ $lead->website }}<br>@endif
@if($lead->country)**Country:** {{ $lead->country }}<br>@endif
@if($lead->project_type)**Project Type:** {{ $lead->project_type }}<br>@endif
@if($lead->subject_or_service)**{{ $lead->type === 'quote' ? 'Service Required' : ($lead->type === 'agency' ? 'Scope / Capabilities' : 'Subject') }}:** {{ $lead->subject_or_service }}<br>@endif
@if($lead->budget)**{{ $lead->type === 'agency' ? 'Estimated Project Budget' : 'Indicative Budget (USD)' }}:** {{ $lead->budget }}<br>@endif
@if($lead->timeline)**{{ $lead->type === 'agency' ? 'Expected Project Start Date' : 'Expected Start / Timeline' }}:** {{ $lead->timeline }}<br>@endif
@if($lead->engagement_model)**{{ $lead->type === 'agency' ? 'Partnership Model' : 'Engagement Model' }}:** {{ $lead->engagement_model }}<br>@endif
@if($lead->contact_method)**Preferred Contact:** {{ ucfirst($lead->contact_method) }}<br>@endif
@if($lead->lead_source)**Lead Source:** {{ $lead->lead_source }}<br>@endif
@if($lead->reference_page)**Reference Page:** [{{ $lead->reference_page }}]({{ $lead->reference_page }})<br>@endif
</x-mail::panel>

**Message:**
<div style="background-color: #f8fafc; padding: 15px; border-left: 4px solid #ea580c; border-radius: 4px; margin-top: 10px; color: #334155; font-style: italic;">
{{ $lead->message }}
</div>


@if($lead->document_path)
<x-mail::button :url="route('admin.leads.document', $lead)">
Download Attached File
</x-mail::button>
@endif

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
