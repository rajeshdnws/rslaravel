<form class="premium-quote-form" id="project-discovery-form" method="post" action="{{ route('quote.submit') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="form_version" value="v2">
    <input type="hidden" id="quote-lead-source" name="lead_source" value="{{ old('lead_source', request('utm_source', request('source', ''))) }}">
    <div style="display: none;" aria-hidden="true">
        <input type="text" name="my_custom_country_verify" autocomplete="off" tabindex="-1">
    </div>
    
    @if (session('status'))
        <div class="form-success" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); color: #059669; padding: 16px 20px; border-radius: 12px; margin-bottom: 24px; font-weight: 500;">
            {{ session('status') }}
        </div>
    @endif

    <div class="form-row">
        <div class="form-group">
            <label for="name">Full Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="John Doe">
        </div>
        <div class="form-group">
            <label for="email">Business Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="name@company.com">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="company">Company / Organization</label>
            <input type="text" id="company" name="company" value="{{ old('company') }}" placeholder="Your Company Ltd.">
        </div>
        <div class="form-group">
            <label for="website">Website URL</label>
            <input type="url" id="website" name="website" value="{{ old('website') }}" placeholder="https://yourcompany.com">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="country">Country</label>
            <select id="country" name="country">
                <option value="" {{ old('country') ? '' : 'selected' }}>Select your country</option>
                @foreach (['United States', 'United Kingdom', 'Canada', 'Australia', 'United Arab Emirates', 'Germany', 'Netherlands', 'France', 'Ireland', 'Switzerland', 'Singapore', 'India', 'Other International'] as $countryOpt)
                    <option value="{{ $countryOpt }}" {{ old('country') == $countryOpt ? 'selected' : '' }}>{{ $countryOpt }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="phone">International Phone / WhatsApp</label>
            <input type="tel" id="quote-phone" name="phone" value="{{ old('phone') }}" placeholder="+1 555 000 0000">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="project_type">Project Type</label>
            <select id="project_type" name="project_type">
                <option value="" {{ old('project_type') ? '' : 'selected' }}>Select project type</option>
                @foreach (['New Software / Product MVP', 'Web Application / Portal', 'Enterprise System / API Integration', 'E-Commerce / Magento / Shopify', 'AI & Business Automation', 'Legacy Modernization / Upgrade', 'White-Label Agency Delivery', 'Dedicated Engineering Capacity'] as $pt)
                    <option value="{{ $pt }}" {{ old('project_type') == $pt ? 'selected' : '' }}>{{ $pt }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="service">Primary Focus</label>
            <select id="service" name="service">
                <option value="" disabled {{ old('service', request('service')) ? '' : 'selected' }}>Select primary focus</option>
                <option value="Laravel / SaaS Platform Development" {{ old('service', request('service')) == 'Laravel / SaaS Platform Development' ? 'selected' : '' }}>Laravel / SaaS Platform Development</option>
                <option value="Custom Software Development" {{ old('service', request('service')) == 'Custom Software Development' ? 'selected' : '' }}>Custom Software Development</option>
                <option value="AI & Workflow Automation" {{ old('service', request('service')) == 'AI & Workflow Automation' ? 'selected' : '' }}>AI Development &amp; Automation</option>
                <option value="E-Commerce (Shopify / Magento)" {{ old('service', request('service')) == 'E-Commerce (Shopify / Magento)' ? 'selected' : '' }}>E-Commerce (Shopify / Magento / Adobe Commerce)</option>
                <option value="Node.js / React & Next.js Development" {{ old('service', request('service')) == 'Node.js / React & Next.js Development' ? 'selected' : '' }}>Node.js / React &amp; Next.js Development</option>
                <option value="Mobile App (iOS / Android / Flutter)" {{ old('service', request('service')) == 'Mobile App (iOS / Android / Flutter)' ? 'selected' : '' }}>Mobile App (iOS / Android / Flutter)</option>
                <option value="API & System Integration" {{ old('service', request('service')) == 'API & System Integration' ? 'selected' : '' }}>API &amp; System Integration</option>
                <option value="Website & Application Maintenance" {{ old('service', request('service')) == 'Website & Application Maintenance' ? 'selected' : '' }}>Website &amp; Application Maintenance</option>
                <option value="Dedicated Engineering Team" {{ old('service', request('service')) == 'Dedicated Engineering Team' ? 'selected' : '' }}>Dedicated Engineering Team / Retainer</option>
                <option value="Other" {{ old('service', request('service')) == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>Required Services <span style="font-weight: 500; color: #64748b;">(Select all that apply)</span></label>
        <div class="quote-services-grid">
            @php
                $requiredServicesList = [
                    'Custom Software',
                    'Laravel / PHP',
                    'Node.js / APIs',
                    'React / Next.js',
                    'AI & Automation',
                    'Magento / E-commerce',
                    'Mobile Applications',
                    'Maintenance & QA',
                    'White-Label Delivery',
                    'Dedicated Developers',
                ];
                $selectedServices = (array) old('services', []);
            @endphp
            @foreach ($requiredServicesList as $reqService)
                <label class="quote-service-pill">
                    <input type="checkbox" name="services[]" value="{{ $reqService }}" @checked(in_array($reqService, $selectedServices, true))>
                    <span>{{ $reqService }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="budget">Estimated Budget Range (Indicative USD)</label>
            <select id="budget" name="budget">
                <option value="" disabled {{ old('budget') ? '' : 'selected' }}>Select indicative range (USD)</option>
                <option value="Under $5,000 USD" {{ old('budget') == 'Under $5,000 USD' ? 'selected' : '' }}>Under $5,000 USD (Small Build / Audit)</option>
                <option value="$5,000 - $15,000 USD" {{ old('budget') == '$5,000 - $15,000 USD' ? 'selected' : '' }}>$5,000 - $15,000 USD</option>
                <option value="$15,000 - $35,000 USD" {{ old('budget') == '$15,000 - $35,000 USD' ? 'selected' : '' }}>$15,000 - $35,000 USD</option>
                <option value="$35,000 - $75,000 USD" {{ old('budget') == '$35,000 - $75,000 USD' ? 'selected' : '' }}>$35,000 - $75,000 USD</option>
                <option value="$75,000+ USD (Enterprise / Multi-Phase)" {{ old('budget') == '$75,000+ USD (Enterprise / Multi-Phase)' ? 'selected' : '' }}>$75,000+ USD (Enterprise / Multi-Phase)</option>
                <option value="To Be Scoped Together" {{ old('budget') == 'To Be Scoped Together' ? 'selected' : '' }}>To Be Scoped During Discovery</option>
            </select>
            <p class="budget-currency-hint">Indicative ranges in USD for initial scoping only — not fixed service prices. Proposal currency (USD, GBP, EUR, CAD, AUD, AED) is confirmed in consultation.</p>
        </div>
        <div class="form-group">
            <label for="timeline">Expected Start Time</label>
            <select id="timeline" name="timeline">
                <option value="" disabled {{ old('timeline') ? '' : 'selected' }}>When do you plan to start?</option>
                <option value="Immediate (1-2 weeks)" {{ old('timeline') == 'Immediate (1-2 weeks)' ? 'selected' : '' }}>Immediate (1&ndash;2 weeks)</option>
                <option value="Within 1 month" {{ old('timeline') == 'Within 1 month' ? 'selected' : '' }}>Within 1 month</option>
                <option value="1-3 months" {{ old('timeline') == '1-3 months' ? 'selected' : '' }}>1&ndash;3 months</option>
                <option value="3+ months" {{ old('timeline') == '3+ months' ? 'selected' : '' }}>3+ months</option>
                <option value="Exploratory / Planning Stage" {{ old('timeline') == 'Exploratory / Planning Stage' ? 'selected' : '' }}>Exploratory / Planning Stage</option>
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="engagement_model">Preferred Engagement Model</label>
            <select id="engagement_model" name="engagement_model">
                <option value="" {{ old('engagement_model') ? '' : 'selected' }}>Select engagement model</option>
                @foreach (['Fixed-Scope Milestone Build', 'Dedicated Developer', 'Dedicated Engineering Team', 'Monthly Development Retainer', 'White-Label Agency Partnership', 'Not Sure Yet — Recommend Best Fit'] as $em)
                    <option value="{{ $em }}" {{ old('engagement_model') == $em ? 'selected' : '' }}>{{ $em }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="timezone">Time-Zone Overlap Preference</label>
            <select id="timezone" name="timezone">
                <option value="" {{ old('timezone') ? '' : 'selected' }}>Select time zone (optional)</option>
                <option value="United States / Canada (EST/PST)" {{ old('timezone') == 'United States / Canada (EST/PST)' ? 'selected' : '' }}>United States / Canada (EST / PST)</option>
                <option value="United Kingdom / Europe (GMT/CET)" {{ old('timezone') == 'United Kingdom / Europe (GMT/CET)' ? 'selected' : '' }}>United Kingdom / Europe (GMT / CET)</option>
                <option value="UAE / Middle East (GST)" {{ old('timezone') == 'UAE / Middle East (GST)' ? 'selected' : '' }}>UAE / Middle East (GST)</option>
                <option value="Australia / APAC (AEST)" {{ old('timezone') == 'Australia / APAC (AEST)' ? 'selected' : '' }}>Australia / APAC (AEST)</option>
                <option value="India / Flexible" {{ old('timezone') == 'India / Flexible' ? 'selected' : '' }}>India / Flexible</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>Preferred Contact Method</label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="contact_method" value="email" {{ old('contact_method', 'email') == 'email' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span>Business Email</span>
            </label>
            <label class="radio-label">
                <input type="radio" name="contact_method" value="phone" {{ old('contact_method') == 'phone' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span>Phone / Video Call</span>
            </label>
        </div>
    </div>

    <div class="form-group">
        <label for="message">Project Description <span class="required">*</span></label>
        <textarea id="message" name="message" rows="5" required placeholder="Share your project objectives, core workflows, existing stack or integrations, and any timeline milestones.">{{ old('message') }}</textarea>
    </div>

    <div class="form-group file-upload-group">
        <label for="document" class="file-upload-label">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.2 15c.7-1.2 1-2.5.7-3.9-.6-2-2.4-3.5-4.4-3.5h-1.2c-.7-3-3.2-5.2-6.2-5.6-3-.3-5.9 1.3-7.3 4-1.2 2.5-1 6.5.5 8.8m8.7-1.6V21"/><path d="M16 16l-4-4-4 4"/></svg>
            <div class="upload-text">
                <span class="primary-text" id="quote-file-name">Optional File Attachment (Brief, RFP, Architecture Notes)</span>
                <span class="secondary-text">Private encrypted storage &bull; PDF, DOC, DOCX, TXT, JPG, PNG, ZIP (Max 10MB)</span>
            </div>
            <input type="file" id="document" name="document" class="file-input" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.zip">
        </label>
    </div>

    <div class="form-group">
        <label class="consent-check">
            <input type="checkbox" name="privacy_consent" value="1" @checked(old('privacy_consent')) required>
            <span>I agree to RS Orange Tech processing this enquiry in accordance with the <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Policy</a> and understand confidential files are protected under private access controls.</span>
        </label>
    </div>

    @if ($errors->any())
        <div class="form-errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $lfSettings = cache()->remember('site_settings_contact', 86400, function () {
            return \App\Models\SiteSetting::whereIn('key', ['phone', 'contact_email'])->pluck('value', 'key')->toArray();
        });
        $lfPhone = $lfSettings['phone'] ?? '+91 73035 36474';
        $lfEmail = $lfSettings['contact_email'] ?? 'info@rsorangetech.com';
        $lfWa = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $lfPhone) . '?text=' . urlencode('Hello RS ORANGETECH! I would like to discuss a software development project.');
    @endphp
    <div class="form-actions" style="display: grid; gap: 12px;">
        <button type="submit" class="button primary submit-btn">
            Start Your Project &mdash; Request a Software Development Quote
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </button>
        <p style="margin: 0; font-size: 13px; color: #64748b; text-align: center;">Mutual NDA available prior to code/spec sharing &bull; Direct technical response within 1 business day</p>
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;font-size:13px;color:#334155;line-height:1.55;">
            <strong style="display:block;color:#172b4d;margin-bottom:4px;">What happens after you submit:</strong>
            <span>1. Technical review within 1 business day &bull; 2. Optional Mutual NDA &amp; scoping call in EST/GMT/GST/AEST overlap &bull; 3. Clear architecture &amp; milestone proposal.</span>
            <div style="margin-top:8px;display:flex;flex-wrap:wrap;gap:14px;font-weight:700;">
                <a href="mailto:{{ $lfEmail }}" style="color:#f47721;text-decoration:none;">Email: {{ $lfEmail }}</a>
                <a href="{{ $lfWa }}" target="_blank" rel="noopener noreferrer" style="color:#059669;text-decoration:none;">WhatsApp Engineering Desk</a>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('document');
    const fileLabel = document.getElementById('quote-file-name');
    if (fileInput && fileLabel) {
        fileInput.addEventListener('change', function () {
            fileLabel.textContent = this.files && this.files[0]
                ? 'Attached: ' + this.files[0].name
                : 'Optional File Attachment (Brief, RFP, Architecture Notes)';
        });
    }

    const leadSourceInput = document.getElementById('quote-lead-source');
    if (leadSourceInput && !leadSourceInput.value) {
        const params = new URLSearchParams(window.location.search);
        const utm = params.get('utm_source') || params.get('source') || '';
        const ref = document.referrer ? new URL(document.referrer).hostname : '';
        leadSourceInput.value = utm ? ('Campaign: ' + utm) : (ref ? ('Referrer: ' + ref) : 'Direct Quote Form');
    }
});
</script>
