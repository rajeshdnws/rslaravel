@php
    $dark = $dark ?? false;
    $relatedPages = $relatedPages ?? collect();
    $featuredProjects = $featuredProjects ?? collect();
    $heading = $heading ?? 'Explore Related Capabilities';
@endphp

<div class="cap-crosslinks {{ $dark ? 'cap-dark' : 'cap-light' }}">
    <div class="cap-assurance-strip" aria-label="Global engineering standards">
        <div><strong>Mutual NDA &amp; 100% IP</strong><span>You own all source code &amp; assets</span></div>
        <div><strong>Timezone Overlap</strong><span>US EST &bull; UK GMT &bull; UAE GST &bull; AU AEST</span></div>
        <div><strong>Engineering QA</strong><span>Automated tests &amp; senior code reviews</span></div>
        <div><strong>Flexible Pods</strong><span>Fixed-scope sprints or dedicated engineers</span></div>
    </div>

    @if ($featuredProjects->isNotEmpty())
        <div class="cap-block">
            <div class="cap-block-head">
                <div>
                    <p class="cap-eyebrow">PROVEN DELIVERY</p>
                    <h2>Selected Engineering Case Studies</h2>
                </div>
                <a class="cap-view-all" href="{{ route('portfolio') }}">All Projects &rarr;</a>
            </div>
            <div class="cap-cards-grid">
                @foreach ($featuredProjects as $proj)
                    <a class="cap-card" href="{{ route('portfolio.show', $proj->slug) }}">
                        <span class="cap-tag">{{ $proj->category ?: 'Case Study' }}</span>
                        <h3>{{ $proj->title }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $proj->excerpt), 115) }}</p>
                        <span class="cap-link">Explore Case Study &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if ($relatedPages->isNotEmpty())
        <div class="cap-block">
            <div class="cap-block-head">
                <div>
                    <p class="cap-eyebrow">CONNECTED CAPABILITIES</p>
                    <h2>{{ $heading }}</h2>
                </div>
                <a class="cap-view-all" href="{{ route('services') }}">All Services &rarr;</a>
            </div>
            <div class="cap-cards-grid">
                @foreach ($relatedPages as $rel)
                    <a class="cap-card" href="{{ route('pages.show', trim($rel->slug, '/')) }}">
                        <span class="cap-tag">{{ $rel->template === 'services' ? 'Service' : 'Technology Stack' }}</span>
                        <h3>{{ $rel->title }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) ($rel->excerpt ?: 'Scalable engineering built for international reliability.')), 110) }}</p>
                        <span class="cap-link">Learn More &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

<style>
    .cap-crosslinks {
        max-width: 1000px;
        margin: 42px auto 0;
        display: grid;
        gap: 36px;
    }
    .cap-assurance-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }
    .cap-assurance-strip > div {
        padding: 18px 20px;
        border-radius: 14px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #ffffff;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.03);
        display: grid;
        gap: 4px;
    }
    .cap-dark .cap-assurance-strip > div {
        background: rgba(255, 255, 255, 0.03);
        border-color: rgba(255, 255, 255, 0.08);
    }
    .cap-assurance-strip strong {
        font-size: 14px;
        font-weight: 800;
        color: #ff5b00;
    }
    .cap-assurance-strip span {
        font-size: 13px;
        line-height: 1.45;
        color: #475569;
    }
    .cap-dark .cap-assurance-strip span {
        color: #cbd5e1;
    }
    .cap-block-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }
    .cap-eyebrow {
        margin: 0 0 6px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #ff5b00;
    }
    .cap-block-head h2 {
        margin: 0;
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
    }
    .cap-dark .cap-block-head h2 {
        color: #ffffff;
    }
    .cap-view-all {
        font-size: 14px;
        font-weight: 700;
        color: #ff5b00;
        text-decoration: none;
        white-space: nowrap;
    }
    .cap-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }
    .cap-card {
        display: flex;
        flex-direction: column;
        padding: 22px;
        border-radius: 16px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #ffffff;
        text-decoration: none;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .cap-dark .cap-card {
        background: rgba(255, 255, 255, 0.03);
        border-color: rgba(255, 255, 255, 0.08);
    }
    .cap-card:hover {
        transform: translateY(-3px);
        border-color: rgba(255, 91, 0, 0.45);
    }
    .cap-tag {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #ff8c42;
        margin-bottom: 8px;
    }
    .cap-card h3 {
        margin: 0 0 8px;
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
    }
    .cap-dark .cap-card h3 {
        color: #ffffff;
    }
    .cap-card p {
        margin: 0 0 14px;
        font-size: 14px;
        line-height: 1.55;
        color: #64748b;
        flex-grow: 1;
    }
    .cap-dark .cap-card p {
        color: #94a3b8;
    }
    .cap-link {
        font-size: 13.5px;
        font-weight: 700;
        color: #ff5b00;
    }
    @media (max-width: 900px) {
        .cap-assurance-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .cap-cards-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 560px) {
        .cap-assurance-strip {
            grid-template-columns: 1fr;
        }
    }
</style>
