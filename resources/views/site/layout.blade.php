<!doctype html>
@php
    $settings = \App\Models\SiteSetting::frontendContact();
    $phone = ($settings['phone'] ?? '') !== '' ? $settings['phone'] : '+91 73035 36474';
    $email = ($settings['contact_email'] ?? '') !== '' ? $settings['contact_email'] : 'info@rsorangetech.com';
    $address = ($settings['office_address'] ?? '') !== '' ? $settings['office_address'] : 'B 120, Harsh Vihar, Chipiyana Noida Extension, Gautam Buddha Nagar, Uttar Pradesh 201009';
    $cin = ($settings['company_cin'] ?? '') !== '' ? $settings['company_cin'] : (string) config('site.international.cin', 'U62012UP2025PTC222598');
    $gstin = ($settings['company_gstin'] ?? '') !== '' ? $settings['company_gstin'] : null;
    
    $phoneLink = preg_replace('/[^0-9+]/', '', $phone);
    $inlineAddress = trim((string) preg_replace('/(?:\s*,\s*|<br\s*\/?>\s*)+/i', ', ', strip_tags((string) $address)), " \t\n\r\0\x0B,");
    $seoTitle = $title ?? 'RS Orange Tech | International Software Engineering Partner';
    $seoDescription = $description ?? 'We partner with ambitious businesses and digital agencies to design, engineer and scale custom software, AI-powered applications, e-commerce platforms and digital experiences.';
    $rawCanonical = $canonical ?? url()->current();
    $parsedCanonicalHost = parse_url($rawCanonical, PHP_URL_HOST) ?? '';
    if (strcasecmp($parsedCanonicalHost, 'www.rsorangetech.com') === 0) {
        $rawCanonical = str_ireplace('://www.rsorangetech.com', '://rsorangetech.com', $rawCanonical);
    }
    $rawCanonical = preg_replace('#/public(?:/index\.php)?(?=/|$)#i', '', $rawCanonical) ?? $rawCanonical;
    $canonicalWithoutQuery = strtok($rawCanonical, '?') ?: $rawCanonical;
    $canonicalUrl = rtrim($canonicalWithoutQuery, '/');
    if ($canonicalUrl === '') {
        $canonicalUrl = route('home');
    }
    $resolvedOgType = $ogType ?? 'website';
    $resolvedOgImage = $ogImage ?? (file_exists(public_path('site-assets/og-rsorangetech.webp')) ? asset('site-assets/og-rsorangetech.webp') : asset('site-assets/banner1.webp'));
    $resolvedOgImageAlt = $ogImageAlt ?? 'RS Orange Tech — International Software Engineering & Digital Product Development Partner';
    $resolvedRobots = $robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $inDomain = rtrim((string) config('site.international.in_domain', 'https://rsorangetech.in'), '/');
    $isSharedRegionalHomepage = request()->is('/');
@endphp
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seoTitle }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="en" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}">
    @if ($isSharedRegionalHomepage)
        <link rel="alternate" hreflang="en-in" href="{{ $inDomain }}/">
    @endif
    <link rel="alternate" type="text/plain" title="RS Orange Tech LLM Context" href="{{ url('/llms.txt') }}">
    <meta property="og:site_name" content="RS Orange Tech">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="{{ $resolvedOgType }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $resolvedOgImage }}">
    <meta property="og:image:alt" content="{{ $resolvedOgImageAlt }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $resolvedOgImage }}">
    <meta name="twitter:image:alt" content="{{ $resolvedOgImageAlt }}">
    <meta name="robots" content="{{ $resolvedRobots }}">
    @if (config('services.google.site_verification'))
        <meta name="google-site-verification" content="{{ config('services.google.site_verification') }}">
    @endif
    @if (config('services.bing.site_verification'))
        <meta name="msvalidate.01" content="{{ config('services.bing.site_verification') }}">
    @endif
    <script type="application/ld+json">
    @php
        $orgSchema = [
            '@' . 'context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => route('home') . '#organization',
            'name' => 'RS ORANGETECH',
            'legalName' => config('site.international.legal_name', 'RS ORANGE TECH PRIVATE LIMITED'),
            'alternateName' => ['RS Orange Tech', 'RS Orange Tech Pvt. Ltd.', 'rsorangetech'],
            'description' => 'RS ORANGETECH is an on-demand technology and software development partner collaborating with digital agencies, IT consultants, software companies, and business development partners worldwide across custom software, web apps, eCommerce, CRM, ERP, AI, and ongoing technical support.',
            'foundingDate' => (string) config('site.international.established_year', 2025),
            'identifier' => [
                '@type' => 'PropertyValue',
                'propertyID' => 'CIN',
                'value' => $cin,
            ],
            'url' => route('home'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('rslogo.png'),
            ],
            'email' => $email,
            'telephone' => $phone,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $inlineAddress,
                'addressLocality' => 'Noida Extension, Gautam Buddha Nagar',
                'addressRegion' => 'Uttar Pradesh',
                'postalCode' => '201009',
                'addressCountry' => 'IN',
            ],
            'knowsAbout' => [
                'Custom Software Development',
                'Web Application Development',
                'Laravel Development',
                'Magento Development',
                'AI Development and Business Automation',
                'LLM and RAG Application Development',
                'CRM Software Development',
                'ERP Software Development',
                'API Integration Services',
                'Mobile Application Development',
                'White-Label Software Development',
                'Agency Business Partnerships',
                'IT Referral Partnerships',
                'Software Maintenance and Support',
            ],
            'sameAs' => [
                config('site.international.linkedin_url', 'https://www.linkedin.com/company/rsorangetech'),
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $phone,
                'email' => $email,
                'contactType' => 'sales',
                'areaServed' => ['US', 'GB', 'CA', 'AU', 'AE', 'DE', 'FR', 'NL', 'IE', 'IN'],
                'availableLanguage' => ['English'],
            ],
        ];
        if ($gstin) {
            $orgSchema['taxID'] = $gstin;
        }
    @endphp
    {!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet">
    @php
        $siteCssFile = (app()->isProduction() && file_exists(public_path('css/site.min.css')))
            ? 'css/site.min.css'
            : (file_exists(public_path('css/site.min.css')) && filemtime(public_path('css/site.min.css')) >= filemtime(public_path('css/site.css')) ? 'css/site.min.css' : 'css/site.css');
    @endphp
    <link rel="stylesheet" href="{{ asset($siteCssFile) }}?v={{ filemtime(public_path($siteCssFile)) }}">
    @stack('head')
    
    @if (config('services.google.analytics_id'))
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google.analytics_id') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', '{{ config('services.google.analytics_id') }}');
        </script>
    @endif
</head>
<body>
    <a class="skip-to-content" href="#main-content">Skip to main content</a>
    @php
        $frontAuthUser = auth()->user();
        $canShowPortal = $frontAuthUser && $frontAuthUser->status === 'active' && ($frontAuthUser->canAccessAdmin() || $frontAuthUser->employee !== null);
        $portalHref = $canShowPortal ? route('employee.dashboard') : route('login');
        $portalLabel = $canShowPortal ? 'Employee Portal' : 'Employee Login';
        $linkedinUrl = config('site.international.linkedin_url', 'https://www.linkedin.com/company/rsorangetech');
    @endphp
    <header class="topbar">
        <div class="topline">
            <div class="topline-inner">
                <div class="top-contact">
                    <span class="top-global">US • UK • CA • AU • UAE • Europe</span>
                    <a href="tel:{{ $phoneLink }}">{{ $phone }}</a>
                    <a href="mailto:{{ $email }}">{{ $email }}</a>
                </div>
                <div class="top-social" aria-label="Secondary navigation: products, plugins, and staff portal">
                    <div class="top-dropdown">
                        <a class="top-products-link" href="{{ route('products.rs-inventory-solo') }}" aria-haspopup="true" aria-expanded="false">Products &amp; Plugins</a>
                        <div class="top-dropdown-menu" role="menu">
                            <a href="{{ route('products.rs-inventory-solo') }}" role="menuitem">RS Inventory – Solo</a>
                            <a href="{{ route('products.rs-inventory-lan') }}" role="menuitem">RS Inventory – LAN</a>
                            <a href="{{ route('products.rs-inventory-business') }}" role="menuitem">RS Inventory – Business</a>
                            <a href="{{ route('plugins') }}" role="menuitem">WordPress Plugins</a>
                            <a href="{{ route('pages.show', 'rs-gallery') }}" role="menuitem">Gallery Plugin</a>
                            <a href="{{ route('pages.show', 'ai-website-fixer-auto-repair-seo-optimizer') }}" role="menuitem">AI Website Fixer</a>
                        </div>
                    </div>
                    <a class="top-portal-link" href="{{ $portalHref }}">{{ $portalLabel }}</a>
                    <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" aria-label="RS Orange Tech on LinkedIn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </header>
    <nav class="nav" aria-label="Primary navigation">
        <a class="brand" href="{{ route('home') }}">
            <picture>
                @if (file_exists(public_path('rslogo-nav.webp')))
                    <source srcset="{{ asset('rslogo-nav.webp') }}" type="image/webp">
                @endif
                <img src="{{ asset('rslogo.png') }}" alt="RS ORANGETECH" width="300" height="85" fetchpriority="high" decoding="async">
            </picture>
        </a>
        <button class="nav-toggle" type="button" aria-controls="site-navlinks" aria-expanded="false" aria-label="Open navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="navlinks" id="site-navlinks">
            <div class="nav-mobile-header">
                <span class="nav-mobile-title">Navigation</span>
                <button type="button" class="nav-mobile-close" aria-label="Close navigation menu">
                    <span>Close</span>
                    <span class="nav-mobile-close-icon" aria-hidden="true">&times;</span>
                </button>
            </div>
            <a href="{{ route('home') }}">Home</a>
            <div class="nav-dropdown">
                <a class="dropdown-toggle" href="{{ route('services') }}" aria-haspopup="true" aria-expanded="false">Services</a>
                <div class="dropdown-menu">
                    <div class="dropdown-menu-inner">
                        <a href="{{ route('services') }}">All Engineering Services</a>
                        <a href="{{ route('services.agentic-ai') }}">Agentic AI, RAG &amp; LLM Systems</a>
                        <a href="{{ route('pages.show', 'custom-software-development') }}">Custom Software Development</a>
                        <a href="{{ route('pages.show', 'crm-erp-development') }}">Custom CRM &amp; ERP Systems</a>
                        <a href="{{ route('pages.show', 'ai-automation') }}">AI &amp; Business Automation</a>
                        <a href="{{ route('pages.show', 'laravel-development') }}">Laravel &amp; PHP Development</a>
                        <a href="{{ route('pages.show', 'ecommerce-development') }}">E-Commerce &amp; Magento</a>
                        <a href="{{ route('pages.show', 'apis-integrations') }}">API &amp; System Integration</a>
                        <a href="{{ route('pages.show', 'white-label-development') }}">White-Label Project Delivery</a>
                        <a href="{{ route('pages.show', 'website-maintenance') }}">Modernization &amp; Maintenance</a>
                    </div>
                </div>
            </div>
            <div class="nav-dropdown">
                <a class="dropdown-toggle" href="{{ route('industries.show', 'ecommerce-software-development') }}" aria-haspopup="true" aria-expanded="false">Industries</a>
                <div class="dropdown-menu">
                    <div class="dropdown-menu-inner">
                        <a href="{{ route('industries.show', 'ecommerce-software-development') }}">eCommerce &amp; Retail</a>
                        <a href="{{ route('industries.show', 'education-software-development') }}">Education &amp; EdTech</a>
                        <a href="{{ route('pages.show', 'crm-erp-development') }}">CRM &amp; ERP Operations</a>
                        <a href="{{ route('portfolio') }}">Selected Work &amp; Case Studies</a>
                        <a href="{{ route('technologies') }}">Technology Stack</a>
                        <a href="{{ route('blog') }}">Insights &amp; Articles</a>
                    </div>
                </div>
            </div>
            <a href="{{ route('agency-partners') }}">Agency Partnership</a>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('contact') }}">Contact</a>
            <div class="nav-mobile-divider" aria-hidden="true"></div>
            <a class="mobile-only-utility" href="{{ route('portfolio') }}">Selected Work</a>
            <a class="mobile-only-utility" href="{{ route('blog') }}">Insights</a>
            <a class="mobile-only-utility" href="{{ route('products.rs-inventory-solo') }}">Products &amp; Inventory</a>
            <a class="mobile-only-utility" href="{{ route('plugins') }}">WordPress Plugins</a>
            <a class="login-link mobile-only-utility" href="{{ $portalHref }}">{{ $portalLabel }}</a>
            <a class="nav-secondary-cta" href="{{ route('quote') }}">Submit a Project</a>
            <a class="quote-link" href="{{ route('agency-partners') }}#partnership-form">Become a Partner</a>
        </div>
    </nav>
    <div class="nav-backdrop" id="site-nav-backdrop" aria-hidden="true"></div>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-about">
            <a class="footer-brand" href="{{ route('home') }}">
                <picture>
                    @if (file_exists(public_path('rslogo-nav.webp')))
                        <source srcset="{{ asset('rslogo-nav.webp') }}" type="image/webp">
                    @endif
                    <img src="{{ asset('rslogo.png') }}" alt="RS ORANGETECH" width="360" height="102" loading="lazy" decoding="async">
                </picture>
            </a>
            @if ($cin || $gstin)
                <div class="footer-reg-ids" aria-label="Company registration identifiers">
                    @if ($cin)
                        <span><strong>CIN:</strong> {{ $cin }}</span>
                    @endif
                    @if ($gstin)
                        <span><strong>GSTIN:</strong> {{ $gstin }}</span>
                    @endif
                </div>
            @endif
            <p>International software engineering partner delivering custom SaaS, web platforms, eCommerce, mobile apps, and dedicated teams across the US, UK, Canada, Australia, UAE, and Europe.</p>
            <div class="footer-trust-pills">
                <span>NDA &amp; 100% IP Ownership</span>
                <span>EST • GMT • GST • AEST Overlap</span>
            </div>
            <div class="footer-social">
                <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" aria-label="RS Orange Tech on LinkedIn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                </a>
                <a href="mailto:{{ $email }}" aria-label="Email RS Orange Tech">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </a>
            </div>
        </div>
        <div class="footer-links">
            <h3>Explore</h3>
            <a href="{{ route('services') }}">Services &amp; Capabilities</a>
            <a href="{{ route('services.agentic-ai') }}">Agentic AI &amp; RAG Systems</a>
            <a href="{{ route('faq') }}">International FAQ Base</a>
            <a href="{{ route('agency-partners') }}">Agency Partnership Program</a>
            <a href="{{ route('portfolio') }}">Selected Work &amp; Case Studies</a>
            <a href="{{ route('technologies') }}">Technology Stack</a>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('our-approach') }}">Engineering Approach</a>
            <a href="{{ route('blog') }}">Insights &amp; Blog</a>
            <a href="{{ route('quote') }}">Submit a Project</a>
            <a href="{{ route('contact') }}">Contact Us</a>
        </div>
        <div class="footer-address">
            <h3>Global Desk &amp; Products</h3>
            <p><span>●</span>{{ $inlineAddress }}</p>
            <p><span>●</span><a href="tel:{{ $phoneLink }}">{{ $phone }}</a></p>
            <p><span>●</span><a href="mailto:{{ $email }}">{{ $email }}</a></p>
            <div class="footer-mini-links">
                <a href="{{ route('products.rs-inventory-solo') }}">RS Inventory – Solo</a>
                <a href="{{ route('products.rs-inventory-lan') }}">RS Inventory – LAN</a>
                <a href="{{ route('products.rs-inventory-business') }}">RS Inventory – Business</a>
                <a href="{{ route('plugins') }}">WordPress Plugins</a>
            </div>
        </div>
        <form class="newsletter" method="post" action="{{ route('newsletter') }}">
            @csrf
            <div style="display: none;" aria-hidden="true">
                <input type="text" name="my_custom_country_verify" autocomplete="off" tabindex="-1">
            </div>
            <h3>Engineering Updates</h3>
            <p>Receive technical architecture insights, product releases, and agency delivery updates.</p>
            <input name="email" type="email" placeholder="Work email address" required>
            <input name="name" type="text" placeholder="Your name (optional)">
            <button type="submit">Subscribe Now <span aria-hidden="true">→</span></button>
        </form>
    </footer>
    <div class="copyright">
        <div class="copyright-inner">
            <div>© {{ date('Y') }} <span>RS Orange Tech Pvt. Ltd.</span> | Global Software Engineering Partner.</div>
            <div class="copyright-links">
                <a href="{{ route('privacy') }}">Privacy Policy</a>
                <a href="{{ route('terms') }}">Terms &amp; Conditions</a>
                <a href="{{ $portalHref }}">{{ $portalLabel }}</a>
            </div>
        </div>
    </div>
    <script>
        const navToggle = document.querySelector('.nav-toggle');
        const navLinks = document.querySelector('#site-navlinks');
        const navShell = document.querySelector('.nav');
        const navBackdrop = document.querySelector('#site-nav-backdrop');
        const navMobileClose = document.querySelector('.nav-mobile-close');
        const mobileNavQuery = window.matchMedia('(max-width: 1100px)');

        const setDropdownState = (dropdown, open) => {
            if (!dropdown) return;
            const toggle = dropdown.querySelector('.dropdown-toggle');
            const menu = dropdown.querySelector('.dropdown-menu');
            dropdown.classList.toggle('is-open', open);
            if (toggle) toggle.setAttribute('aria-expanded', String(open));
            if (menu) {
                if (mobileNavQuery.matches) {
                    menu.style.maxHeight = open ? (menu.scrollHeight + 16) + 'px' : '0px';
                } else {
                    menu.style.removeProperty('max-height');
                }
            }
        };

        const closeMobileDropdowns = (except = null) => {
            if (!navLinks) return;
            navLinks.querySelectorAll('.nav-dropdown').forEach((dropdown) => {
                if (dropdown === except) return;
                setDropdownState(dropdown, false);
            });
        };

        const syncMobileMenuA11y = (isOpen) => {
            if (!navLinks) return;
            if (mobileNavQuery.matches) {
                navLinks.setAttribute('aria-hidden', String(!isOpen));
            } else {
                navLinks.removeAttribute('aria-hidden');
            }
        };

        const closeMenu = () => {
            if (!navToggle || !navLinks) return;
            navToggle.setAttribute('aria-expanded', 'false');
            navToggle.setAttribute('aria-label', 'Open navigation');
            navToggle.classList.remove('is-active');
            navLinks.classList.remove('is-open');
            navLinks.scrollTop = 0;
            if (navBackdrop) navBackdrop.classList.remove('is-open');
            document.body.classList.remove('nav-menu-open');
            closeMobileDropdowns();
            syncMobileMenuA11y(false);
        };

        const openMenu = () => {
            if (!navToggle || !navLinks) return;
            navToggle.setAttribute('aria-expanded', 'true');
            navToggle.setAttribute('aria-label', 'Close navigation');
            navToggle.classList.add('is-active');
            navLinks.classList.add('is-open');
            navLinks.scrollTop = 0;
            if (navBackdrop) navBackdrop.classList.add('is-open');
            document.body.classList.add('nav-menu-open');
            syncMobileMenuA11y(true);
        };

        if (navToggle && navLinks) {
            syncMobileMenuA11y(false);

            navToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
                if (isOpen) {
                    closeMenu();
                } else {
                    openMenu();
                }
            });

            if (navMobileClose) {
                navMobileClose.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    closeMenu();
                    navToggle.focus();
                });
            }

            if (navBackdrop) {
                navBackdrop.addEventListener('click', closeMenu);
            }

            navLinks.querySelectorAll('.nav-dropdown > .dropdown-toggle').forEach((toggle) => {
                toggle.addEventListener('click', (e) => {
                    if (!mobileNavQuery.matches) return;
                    e.preventDefault();
                    e.stopPropagation();
                    const dropdown = toggle.closest('.nav-dropdown');
                    if (!dropdown) return;
                    const willOpen = !dropdown.classList.contains('is-open');
                    closeMobileDropdowns(willOpen ? dropdown : null);
                    setDropdownState(dropdown, willOpen);
                    if (!willOpen) {
                        toggle.blur();
                    }
                });
            });

            navLinks.querySelectorAll('a:not(.dropdown-toggle)').forEach((link) => {
                link.addEventListener('click', closeMenu);
            });

            document.addEventListener('click', (e) => {
                if (navLinks.classList.contains('is-open') && navShell && !navShell.contains(e.target)) {
                    closeMenu();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const wasOpen = navLinks.classList.contains('is-open');
                    closeMenu();
                    if (wasOpen) {
                        navToggle.focus();
                    } else if (document.activeElement && document.activeElement.closest('.nav-dropdown, .top-dropdown')) {
                        document.activeElement.blur();
                    }
                }
            });

            window.addEventListener('resize', () => {
                if (!mobileNavQuery.matches) {
                    closeMenu();
                    navLinks.querySelectorAll('.dropdown-menu').forEach((menu) => menu.style.removeProperty('max-height'));
                } else {
                    syncMobileMenuA11y(navLinks.classList.contains('is-open'));
                }
            });
        }

        document.querySelectorAll('.nav-dropdown, .top-dropdown').forEach((drop) => {
            const trigger = drop.querySelector('a[aria-haspopup="true"]');
            if (!trigger) return;
            drop.addEventListener('mouseenter', () => {
                if (!mobileNavQuery.matches || drop.classList.contains('top-dropdown')) {
                    trigger.setAttribute('aria-expanded', 'true');
                }
            });
            drop.addEventListener('mouseleave', () => {
                if (!mobileNavQuery.matches || drop.classList.contains('top-dropdown')) {
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });
            drop.addEventListener('focusin', () => {
                if (!mobileNavQuery.matches || drop.classList.contains('top-dropdown')) {
                    trigger.setAttribute('aria-expanded', 'true');
                }
            });
            drop.addEventListener('focusout', (e) => {
                if (!drop.contains(e.relatedTarget) && (!mobileNavQuery.matches || drop.classList.contains('top-dropdown'))) {
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });
        });

        // Track genuine outbound contact interactions without miscounting button clicks as completed leads
        document.addEventListener('click', (event) => {
            const anchor = event.target.closest('a[href]');
            if (!anchor) return;
            const href = anchor.getAttribute('href') || '';
            let eventName = null;
            if (href.includes('wa.me/') || href.includes('whatsapp.com')) {
                eventName = 'whatsapp_click';
            } else if (href.startsWith('mailto:')) {
                eventName = 'email_click';
            } else if (href.startsWith('tel:')) {
                eventName = 'phone_click';
            }
            if (eventName && Array.isArray(window.dataLayer)) {
                window.dataLayer.push({
                    event: eventName,
                    page_path: window.location.pathname,
                });
            }
        });
    </script>
    @stack('scripts')
    @include('site.partials.chatbot')
</body>
</html>
