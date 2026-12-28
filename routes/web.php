<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DesignationController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\ErpProjectController;
use App\Http\Controllers\Admin\FinanceBankingController;
use App\Http\Controllers\Admin\FinanceDashboardController;
use App\Http\Controllers\Admin\FinanceExpenseController;
use App\Http\Controllers\Admin\FinanceIncomeController;
use App\Http\Controllers\Admin\FinanceLedgerController;
use App\Http\Controllers\Admin\FinanceReportController;
use App\Http\Controllers\Admin\GrowthAnalyticsController;
use App\Http\Controllers\Employee\EmployeePortalController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\HrConfigurationController;
use App\Http\Controllers\Admin\HrDashboardController;
use App\Http\Controllers\Admin\HrDocumentConfigController;
use App\Http\Controllers\Admin\HrDocumentController;
use App\Http\Controllers\Admin\HrDocumentTemplateController;
use App\Http\Controllers\Admin\HrDocumentWizardController;
use App\Http\Controllers\Admin\HrLifecycleController;
use App\Http\Controllers\Admin\LeaveController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PayrollComponentController;
use App\Http\Controllers\Admin\PayrollConfigurationController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SalaryStructureController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\FrontendAuthController;
use App\Http\Controllers\AdminInvoiceController;
use App\Http\Controllers\AdminResourceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicContentController;
use App\Http\Controllers\WordPressContentController;
use App\Http\Middleware\EnsureAdminUser;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', function () {
    $excludedSlugs = [
        '/', '/home/', '/about-us/', '/our-approach/', '/services/', '/our-technologies/',
        '/portfolio/', '/plugins/', '/blog/', '/contact-us/', '/quote-requests/',
        '/privacy-policy/', '/terms-conditions/', '/web-software-development/',
        '/products/rs-inventory-solo', '/products/rs-inventory-lan', '/products/rs-inventory-business',
        '/agency-partners/', '/cart/', '/checkout/', '/refund_returns/', '/wordpress-content/',
        '/vidyapilot-dashboard/', '/portfolio/desi-run-rush/',
    ];

    $pages = \App\Models\Page::where('status', 'published')
        ->where('template', '!=', 'portfolio-detail')
        ->whereNotIn('slug', $excludedSlugs)
        ->where('slug', 'not like', '%__trashed%')
        ->get();

    $existingSlugKeys = $pages->pluck('slug')
        ->map(fn ($s) => trim((string) $s, '/'))
        ->flip();

    $blueprintServiceUrls = collect(array_keys(config('service_pages.pages', [])))
        ->reject(fn ($slugKey) => $existingSlugKeys->has($slugKey))
        ->map(fn ($slugKey) => rtrim(route('pages.show', $slugKey), '/'))
        ->values();

    $industryUrls = collect(array_keys(config('industry_pages.industries', [])))
        ->map(fn ($indSlug) => route('industries.show', $indSlug))
        ->values();

    $projects = \App\Models\PortfolioProject::where('status', 'published')
        ->orderBy('sort_order')
        ->orderBy('created_at', 'desc')
        ->get();

    $posts = \App\Models\Post::where('status', 'published')->get();

    return response()->view('site.sitemap', [
        'pages' => $pages,
        'blueprintServiceUrls' => $blueprintServiceUrls,
        'industryUrls' => $industryUrls,
        'projects' => $projects,
        'posts' => $posts,
    ])->header('Content-Type', 'text/xml');
})->name('sitemap');

Route::get('/llms.txt', [PublicContentController::class, 'llmsTxt'])->name('llms.txt');
Route::get('/llms-full.txt', [PublicContentController::class, 'llmsFullTxt'])->name('llms-full.txt');

Route::get('/', function () {
    $projects = \App\Models\PortfolioProject::query()
        ->where('status', 'published')
        ->where('featured', true)
        ->orderBy('sort_order')
        ->orderBy('created_at', 'desc')
        ->limit(6)
        ->get(['id', 'title', 'slug', 'category', 'image', 'excerpt', 'tech_stack', 'url', 'featured', 'sort_order']);

    if ($projects->isEmpty()) {
        $projects = \App\Models\PortfolioProject::query()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get(['id', 'title', 'slug', 'category', 'image', 'excerpt', 'tech_stack', 'url', 'featured', 'sort_order']);
    }

    if ($projects->isEmpty()) {
        $projects = collect(config('site.projects'))->map(function (array $project) {
            return (object) [
                'title' => $project['title'],
                'category' => $project['category'],
                'image' => $project['image'],
                'body' => $project['body'],
                'tech' => $project['tech'] ?? [],
                'url' => $project['url'] ?? route('portfolio'),
            ];
        });
    }

    $services = \App\Models\Page::query()
        ->where('status', 'published')
        ->where('template', 'services')
        ->where('slug', '!=', '/services/')
        ->latest('updated_at')
        ->limit(9)
        ->get(['id', 'title', 'slug', 'excerpt', 'template', 'updated_at']);

    if ($services->isEmpty()) {
        $services = collect(config('site.services'))->map(function (array $service) {
            return (object) [
                'title' => $service['title'],
                'excerpt' => $service['body'],
                'content' => $service['body'],
                'slug' => '/'.\Illuminate\Support\Str::slug($service['title']).'/',
                'is_config_fallback' => true,
            ];
        });
    }

    return view('site.home', [
        'title' => 'Software Development Company | Custom Software & AI Solutions – RS ORANGETECH',
        'description' => 'RS ORANGETECH delivers custom software development, Laravel, Magento, AI automation, RAG solutions and API integration for businesses worldwide.',
        'services' => $services,
        'technologies' => config('site.technologies'),
        'projects' => $projects,
    ]);
})->name('home');

Route::get('/about-us', [PublicContentController::class, 'page'])->defaults('slug', 'about-us')->name('about');

Route::get('/our-approach', fn () => view('site.our-approach', [
    'title' => 'Our Approach - Human-Led, Machine-Assisted | RS ORANGETECH',
    'description' => 'We believe great technology is built through human thinking with modern machines as supporting tools. Discover our 80/20 development philosophy.'
]))->name('our-approach');

Route::get('/services', [\App\Http\Controllers\PublicContentController::class, 'services'])->name('services');

Route::get('/services/agentic-ai-development', fn () => view('site.agentic-ai-development', [
    'title' => 'Agentic AI Development, RAG & LLM Solutions | RS Orange Tech',
    'description' => 'Build custom AI agents, RAG-powered knowledge assistants and LLM applications with RS Orange Tech. Explore intelligent automation and enterprise AI engineering.',
    'canonical' => route('services.agentic-ai'),
]))->name('services.agentic-ai');

Route::get('/faq', fn () => view('site.faq', [
    'title' => 'International Software Development FAQ Knowledge Base | RS ORANGETECH',
    'description' => 'Direct answers on custom software, CRM & ERP systems, Laravel, Magento 2, AI & RAG engineering, white-label agency partnerships, pricing models, and remote delivery.',
    'canonical' => route('faq'),
]))->name('faq');

Route::get('/industries/{slug}', [PublicContentController::class, 'industry'])->name('industries.show');
Route::redirect('/crm-development', '/crm-erp-development', 301);
Route::redirect('/crm-development/', '/crm-erp-development', 301);
Route::redirect('/erp-development', '/crm-erp-development', 301);
Route::redirect('/erp-development/', '/crm-erp-development', 301);
Route::redirect('/public', '/', 301);
Route::redirect('/public/', '/', 301);
Route::redirect('/public/index.php', '/', 301);

Route::get('/our-technologies', [PublicContentController::class, 'technologies'])->name('technologies');

Route::get('/blog', [PublicContentController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PublicContentController::class, 'post'])->name('blog.show');
Route::get('/wordpress-content', [WordPressContentController::class, 'index'])->name('wordpress.index');
Route::get('/wordpress-content/{slug}', [WordPressContentController::class, 'show'])->name('wordpress.show');

Route::get('/contact-us', fn () => view('site.contact', [
    'title' => 'Contact Our Software Engineering Team | RS ORANGETECH',
    'description' => 'Connect with RS ORANGETECH for custom software, SaaS, Laravel, Magento, and AI engineering across the US, UK, Canada, Australia, UAE, and Europe.'
]))->name('contact');
Route::post('/contact-us/', function (Request $request, \App\Services\LeadNotificationService $leadNotifications) {
    if ($leadNotifications->isSpam($request, ['name', 'subject', 'message'])) {
        return back()->with('status', 'Thanks. Your message has been sent successfully.');
    }

    $rules = [
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:160'],
        'phone' => ['nullable', 'string', 'max:40', 'regex:/^\+?[0-9\s().-]{7,25}$/'],
        'company' => ['nullable', 'string', 'max:120'],
        'country' => ['nullable', 'string', 'max:100'],
        'subject' => ['nullable', 'string', 'max:200'],
        'message' => ['required', 'string', 'max:2000'],
        'lead_source' => ['nullable', 'string', 'max:160'],
        'privacy_consent' => $request->input('form_version') === 'v2' ? ['required', 'accepted'] : ['nullable'],
    ];
    $validated = $request->validate($rules);

    $referer = $request->headers->get('referer') ?? url()->previous();
    $leadSource = $validated['lead_source']
        ?? ($request->query('utm_source') ?: ($request->query('source') ?: ($referer ? 'Page Referer: ' . (parse_url($referer, PHP_URL_PATH) ?: $referer) : 'Direct Contact Form')));

    $lead = \App\Models\Lead::create([
        'type' => 'contact',
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'] ?? null,
        'company' => $validated['company'] ?? null,
        'country' => $validated['country'] ?? null,
        'subject_or_service' => $validated['subject'] ?? null,
        'message' => $validated['message'],
        'reference_page' => $referer,
        'lead_source' => \Illuminate\Support\Str::limit($leadSource, 160, ''),
        'privacy_consent_at' => $request->boolean('privacy_consent') ? now() : null,
    ]);

    $leadNotifications->notify($lead, true);

    return back()->with('status', 'Thanks. Your message has been sent successfully. A confirmation email has been sent to your address.');
})->middleware('throttle:3,10')->name('contact.submit');

Route::get('/quote-requests', fn () => view('site.quote', [
    'services' => config('site.services'),
    'title' => 'Request a Quote | RS ORANGETECH',
    'description' => 'Share your software, SaaS, Laravel, Magento, or AI project requirements with RS ORANGETECH for a tailored engineering proposal.'
]))->name('quote');

Route::get('/privacy-policy', [PublicContentController::class, 'page'])->defaults('slug', 'privacy-policy')->name('privacy');

Route::get('/terms-conditions', [PublicContentController::class, 'page'])->defaults('slug', 'terms-conditions')->name('terms');

Route::get('/plugins', [PublicContentController::class, 'page'])->defaults('slug', 'plugins')->name('plugins');
Route::get('/products/rs-inventory-solo', [ProductController::class, 'inventorySolo'])->name('products.rs-inventory-solo');
Route::get('/products/rs-inventory-solo/download-trial', [ProductController::class, 'downloadSoloTrial'])->name('products.rs-inventory-solo.download-trial');
Route::post('/products/rs-inventory-solo', [ProductController::class, 'inventorySoloSubmit'])->middleware('throttle:5,10')->name('products.rs-inventory-solo.submit');
Route::get('/products/rs-inventory-lan', [ProductController::class, 'inventoryLan'])->name('products.rs-inventory-lan');
Route::get('/products/rs-inventory-lan/download-trial', [ProductController::class, 'downloadLanTrial'])->name('products.rs-inventory-lan.download-trial');
Route::post('/products/rs-inventory-lan', [ProductController::class, 'inventoryLanSubmit'])->middleware('throttle:5,10')->name('products.rs-inventory-lan.submit');
Route::get('/products/rs-inventory-business', [ProductController::class, 'inventoryBusiness'])->name('products.rs-inventory-business');
Route::get('/products/rs-inventory-business/download-trial', [ProductController::class, 'downloadBusinessTrial'])->name('products.rs-inventory-business.download-trial');
Route::post('/products/rs-inventory-business', [ProductController::class, 'inventoryBusinessSubmit'])->middleware('throttle:5,10')->name('products.rs-inventory-business.submit');
Route::redirect('/portfolio/vidyapilot-dashboard', '/portfolio/vidyapilot', 301);
Route::redirect('/portfolio/vidyapilot-dashboard/', '/portfolio/vidyapilot', 301);
Route::get('/portfolio', [PublicContentController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/{slug}', [PublicContentController::class, 'portfolioShow'])->name('portfolio.show');
Route::redirect('/gallery-plugin', '/plugins', 301);
Route::redirect('/gallery-plugin/', '/plugins', 301);
Route::redirect('/ai-website-fixer', '/plugins', 301);
Route::redirect('/ai-website-fixer/', '/plugins', 301);
Route::redirect('/api-integration', '/apis-integrations', 301);
Route::redirect('/api-integration/', '/apis-integrations', 301);
Route::redirect('/vidyapilot-dashboard', '/portfolio/vidyapilot', 301);
Route::redirect('/vidyapilot-dashboard/', '/portfolio/vidyapilot', 301);
Route::get('/agency-partners', function () {
    $projects = \App\Models\PortfolioProject::query()
        ->where('status', 'published')
        ->where('featured', true)
        ->orderBy('sort_order')
        ->orderBy('created_at', 'desc')
        ->limit(6)
        ->get(['id', 'title', 'slug', 'category', 'image', 'excerpt', 'tech_stack', 'url', 'featured', 'sort_order']);

    if ($projects->isEmpty()) {
        $projects = \App\Models\PortfolioProject::query()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get(['id', 'title', 'slug', 'category', 'image', 'excerpt', 'tech_stack', 'url', 'featured', 'sort_order']);
    }

    if ($projects->isEmpty()) {
        $projects = collect(config('site.projects'))->map(function (array $project) {
            return (object) [
                'title' => $project['title'],
                'category' => $project['category'],
                'image' => $project['image'],
                'body' => $project['body'],
                'tech' => $project['tech'] ?? [],
                'url' => $project['url'] ?? route('portfolio'),
            ];
        });
    }

    return view('site.agency-partners', [
        'title' => 'Agency Development Partner | White-Label Web Development | RS Orange Tech',
        'description' => 'RS Orange Tech provides white-label web, software, e-commerce, mobile and AI development for digital agencies. Extend your team without hiring more developers.',
        'projects' => $projects,
    ]);
})->name('agency-partners');


Route::post('/agency-partners/', function (Illuminate\Http\Request $request, \App\Services\LeadNotificationService $leadNotifications) {
    if ($leadNotifications->isSpam($request, ['name', 'message'])) {
        return back()->with('status', 'Thanks. Your partnership inquiry has been received.');
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'agency_name' => ['required', 'string', 'max:120'],
        'partner_type' => ['nullable', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:160'],
        'phone' => ['nullable', 'string', 'max:40'],
        'website' => ['nullable', 'string', 'max:200'],
        'country' => ['nullable', 'string', 'max:100'],
        'services' => ['required', 'array'],
        'services.*' => ['string'],
        'project_type' => ['nullable', 'string', 'max:120'],
        'engagement' => ['nullable', 'string', 'max:120'],
        'message' => ['required', 'string', 'max:2000'],
    ]);

    $fullMessage = !empty($validated['partner_type']) ? "Partner Profile: " . $validated['partner_type'] . "\n" : '';
    $fullMessage .= "Agency Website: " . ($validated['website'] ?? 'N/A') . "\n";
    $fullMessage .= "Country: " . ($validated['country'] ?? 'N/A') . "\n\n";
    $fullMessage .= "Project Details:\n" . $validated['message'];

    $servicesStr = implode(', ', $validated['services']);

    $lead = \App\Models\Lead::create([
        'type' => 'agency',
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'] ?? null,
        'company' => $validated['agency_name'],
        'subject_or_service' => $servicesStr,
        'budget' => $validated['project_type'] ?? null,
        'timeline' => $validated['engagement'] ?? null,
        'message' => $fullMessage,
        'reference_page' => $request->headers->get('referer') ?? url()->previous(),
    ]);

    $leadNotifications->notify($lead);

    return back()->with('status', 'Thanks. Your partnership inquiry has been received. Our team will contact you shortly.');
})->middleware('throttle:3,10')->name('agency-partners.submit');

Route::get('/web-software-development', function () {
    return view('site.landing-page');
})->name('lp.web-software');

Route::get('/thank-you', function () {
    return view('site.thank-you');
})->name('lp.thank-you');

Route::redirect('/custom-web-development', '/web-software-development', 301);
Route::redirect('/custom-web-development/', '/web-software-development', 301);
Route::redirect('/adobe-commerce-development', '/magento-adobe-commerce-development', 301);
Route::redirect('/adobe-commerce-development/', '/magento-adobe-commerce-development', 301);

Route::post('/web-software-development', function (Request $request, \App\Services\LeadNotificationService $leadNotifications) {
    if ($leadNotifications->isSpam($request, ['name', 'message'])) {
        return redirect()->route('lp.thank-you');
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:160'],
        'phone' => ['required', 'string', 'max:40'],
        'company' => ['nullable', 'string', 'max:120'],
        'service' => ['required', 'string', 'max:120'],
        'budget' => ['nullable', 'string', 'max:120'],
        'timeline' => ['nullable', 'string', 'max:120'],
        'message' => ['nullable', 'string', 'max:3000'],
    ]);

    $lead = \App\Models\Lead::create([
        'type' => 'google_ads_lp',
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'company' => $validated['company'] ?? null,
        'subject_or_service' => $validated['service'],
        'budget' => $validated['budget'] ?? null,
        'timeline' => $validated['timeline'] ?? null,
        'message' => !empty($validated['message']) ? $validated['message'] : 'Project consultation request submitted via Google Ads landing page.',
        'reference_page' => $request->headers->get('referer') ?? url()->previous(),
    ]);

    $leadNotifications->notify($lead);

    return redirect()->route('lp.thank-you');
})->middleware('throttle:5,10')->name('lp.web-software.submit');

Route::post('/quote-requests/', function (Request $request, \App\Services\LeadNotificationService $leadNotifications) {
    if ($leadNotifications->isSpam($request, ['name', 'message', 'company', 'website'])) {
        return back()->with('status', 'Thanks. Your quote request has been received.');
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:160'],
        'phone' => ['nullable', 'string', 'max:40', 'regex:/^\+?[0-9\s().-]{7,25}$/'],
        'company' => ['nullable', 'string', 'max:120'],
        'website' => ['nullable', 'string', 'max:200'],
        'country' => ['nullable', 'string', 'max:100'],
        'project_type' => ['nullable', 'string', 'max:120'],
        'service' => ['nullable', 'string', 'max:120'],
        'services' => ['nullable', 'array'],
        'services.*' => ['string', 'max:100'],
        'budget' => ['nullable', 'string', 'max:120'],
        'timeline' => ['nullable', 'string', 'max:120'],
        'engagement_model' => ['nullable', 'string', 'max:120'],
        'timezone' => ['nullable', 'string', 'max:100'],
        'message' => ['required', 'string', 'max:2000'],
        'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,txt,png,jpg,jpeg,zip', 'max:10240'],
        'contact_method' => ['nullable', 'string', 'in:email,phone'],
        'lead_source' => ['nullable', 'string', 'max:160'],
        'privacy_consent' => $request->input('form_version') === 'v2' ? ['required', 'accepted'] : ['nullable'],
    ]);

    $documentPath = null;
    if ($request->hasFile('document')) {
        $documentPath = $request->file('document')->store('leads', 'local');
    }

    $combinedServices = collect([
        $validated['service'] ?? null,
        ! empty($validated['services']) ? implode(', ', $validated['services']) : null,
    ])->filter()->unique()->implode(' | ');

    $metaLines = [];
    if (! empty($validated['timezone'])) {
        $metaLines[] = "Region / Timezone: {$validated['timezone']}";
    }
    if (! empty($validated['country'])) {
        $metaLines[] = "Country: {$validated['country']}";
    }
    if (! empty($validated['website'])) {
        $metaLines[] = "Website: {$validated['website']}";
    }
    if (! empty($validated['project_type'])) {
        $metaLines[] = "Project Type: {$validated['project_type']}";
    }
    if (! empty($validated['engagement_model'])) {
        $metaLines[] = "Engagement Model: {$validated['engagement_model']}";
    }

    $quoteMessage = ! empty($metaLines)
        ? implode("\n", $metaLines) . "\n\n{$validated['message']}"
        : $validated['message'];

    $referer = $request->headers->get('referer') ?? url()->previous();
    $leadSource = $validated['lead_source']
        ?? ($request->query('utm_source') ?: ($request->query('source') ?: ($referer ? 'Page Referer: ' . (parse_url($referer, PHP_URL_PATH) ?: $referer) : 'Direct Quote Form')));

    $lead = \App\Models\Lead::create([
        'type' => 'quote',
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'] ?? null,
        'company' => $validated['company'] ?? null,
        'website' => $validated['website'] ?? null,
        'country' => $validated['country'] ?? null,
        'subject_or_service' => $combinedServices !== '' ? $combinedServices : null,
        'project_type' => $validated['project_type'] ?? null,
        'budget' => $validated['budget'] ?? null,
        'timeline' => $validated['timeline'] ?? null,
        'engagement_model' => $validated['engagement_model'] ?? null,
        'contact_method' => $validated['contact_method'] ?? null,
        'message' => $quoteMessage,
        'document_path' => $documentPath,
        'reference_page' => $referer,
        'lead_source' => \Illuminate\Support\Str::limit($leadSource, 160, ''),
        'privacy_consent_at' => $request->boolean('privacy_consent') ? now() : null,
    ]);

    $leadNotifications->notify($lead, true);

    session()->flash('lead', $validated);

    return back()->with('status', 'Thanks. Your project discovery request has been received. A confirmation email has been sent to your business email.');
})->middleware('throttle:3,10')->name('quote.submit');

Route::post('/newsletter/', function (Request $request, \App\Services\LeadNotificationService $leadNotifications) {
    if ($leadNotifications->isSpam($request, ['email'])) {
        return back()->with('status', 'Thanks for subscribing.');
    }

    $validated = $request->validate(['email' => ['required', 'email', 'max:160']]);
    $email = strtolower(trim($validated['email']));

    \App\Models\Lead::firstOrCreate(
        ['type' => 'newsletter', 'email' => $email],
        [
            'name' => 'Newsletter Subscriber',
            'subject_or_service' => 'Newsletter Subscription',
            'message' => 'Subscribed via website newsletter form.',
            'status' => 'new',
            'reference_page' => $request->headers->get('referer') ?? url()->previous(),
        ]
    );

    return back()->with('status', 'Thanks for subscribing.');
})->middleware('throttle:5,10')->name('newsletter');

Route::post('/chatbot-submit', [\App\Http\Controllers\ChatbotController::class, 'submit'])
    ->middleware('throttle:5,10')
    ->name('chatbot.submit');

Route::get('/login', [FrontendAuthController::class, 'create'])->name('login');
Route::post('/login', [FrontendAuthController::class, 'store'])->name('login.store');
Route::post('/logout', [FrontendAuthController::class, 'destroy'])->name('logout');
Route::get('/forgot-password', [FrontendAuthController::class, 'forgotPassword'])->name('password.request');
Route::post('/forgot-password', [FrontendAuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [FrontendAuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [FrontendAuthController::class, 'resetPassword'])->name('password.update');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
});

Route::prefix('admin')->name('admin.')->middleware(EnsureAdminUser::class)->group(function () {
    Route::get('/', fn () => view('admin.dashboard', [
        'resources' => config('admin.resources'),
    ]))->name('dashboard');

    // Employee Self-Profile & HR Employee Management
    Route::get('/my-profile', [EmployeeController::class, 'myProfile'])->name('employees.my-profile');
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::patch('/employees/{employee}/status', [EmployeeController::class, 'updateStatus'])->name('employees.status');
    Route::patch('/employees/{employee}/link-user', [EmployeeController::class, 'linkUser'])->name('employees.link-user');
    Route::get('/employees/{employee}/photo', [EmployeeController::class, 'photo'])->name('employees.photo');
    Route::post('/employees/{employee}/documents', [EmployeeController::class, 'uploadDocument'])->name('employees.documents.store');
    Route::get('/employees/{employee}/documents/{document}/download', [EmployeeController::class, 'downloadDocument'])->name('employees.documents.download');
    Route::patch('/employees/{employee}/documents/{document}/verify', [EmployeeController::class, 'toggleVerifyDocument'])->name('employees.documents.verify');
    Route::delete('/employees/{employee}/documents/{document}', [EmployeeController::class, 'destroyDocument'])->name('employees.documents.destroy');

    // Departments
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments');
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

    // Designations
    Route::get('/designations', [DesignationController::class, 'index'])->name('designations');
    Route::get('/designations/create', [DesignationController::class, 'create'])->name('designations.create');
    Route::post('/designations', [DesignationController::class, 'store'])->name('designations.store');
    Route::get('/designations/{designation}/edit', [DesignationController::class, 'edit'])->name('designations.edit');
    Route::put('/designations/{designation}', [DesignationController::class, 'update'])->name('designations.update');
    Route::delete('/designations/{designation}', [DesignationController::class, 'destroy'])->name('designations.destroy');

    // Roles & Permissions
    Route::get('/roles', [RoleController::class, 'index'])->name('roles');
    Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

    // Audit Logs
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware('permission:audit_logs.view')
        ->name('audit-logs');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Employee Self-Service Resignation
    Route::get('/my-resignation', [HrLifecycleController::class, 'myResignation'])->name('hr.my-resignation');
    Route::post('/my-resignation', [HrLifecycleController::class, 'submitResignation'])->name('hr.my-resignation.store');
    Route::patch('/my-resignation/{resignation}/withdraw', [HrLifecycleController::class, 'withdrawResignation'])->name('hr.my-resignation.withdraw');

    // HR Lifecycle (Onboarding, Probation, Promotions/Transfers, Resignation Processing)
    Route::middleware('permission:hr_lifecycle.manage')->group(function () {
        Route::get('/hr/lifecycle', [HrLifecycleController::class, 'index'])->name('hr.lifecycle');
        Route::post('/hr/onboarding/init', [HrLifecycleController::class, 'initOnboarding'])->name('hr.onboarding.init');
        Route::post('/hr/onboarding/tasks', [HrLifecycleController::class, 'storeOnboardingTask'])->name('hr.onboarding.tasks.store');
        Route::patch('/hr/onboarding/tasks/{task}', [HrLifecycleController::class, 'updateOnboardingTask'])->name('hr.onboarding.tasks.update');
        Route::post('/hr/probation', [HrLifecycleController::class, 'storeProbationReview'])->name('hr.probation.store');
        Route::patch('/hr/probation/{review}/decide', [HrLifecycleController::class, 'decideProbation'])->name('hr.probation.decide');
        Route::post('/hr/movements', [HrLifecycleController::class, 'storeMovement'])->name('hr.movements.store');
        Route::patch('/hr/resignations/{resignation}/process', [HrLifecycleController::class, 'processResignation'])->name('hr.resignations.process');
    });

    // HR Management Overview, Recruitment, Internships & Company Policies
    Route::get('/hr/dashboard', [HrDashboardController::class, 'dashboard'])
        ->middleware('permission:hr_lifecycle.manage,hr_documents.view,hr_documents.create,hr_documents.templates')
        ->name('hr.dashboard');
    Route::middleware('permission:hr_lifecycle.manage')->group(function () {
        Route::get('/hr/recruitment-onboarding', [HrDashboardController::class, 'recruitment'])->name('hr.recruitment');
        Route::get('/hr/internships', [HrDashboardController::class, 'internships'])->name('hr.internships');
    });
    Route::get('/hr/policies', [HrDashboardController::class, 'policies'])
        ->middleware('permission:hr_lifecycle.manage,hr_settings.manage,announcements.view')
        ->name('hr.policies');

    // HR Document Management & Automated Letter Templates (Phase 2)
    Route::prefix('hr/documents')->name('hr.documents.')->group(function () {
        Route::middleware('permission:hr_documents.view')->group(function () {
            Route::get('/', [HrDocumentController::class, 'index'])->name('index');
            Route::get('/dashboard', [HrDocumentController::class, 'index'])->name('dashboard');
            Route::get('/employee-letters', [HrDocumentController::class, 'employeeLetters'])->name('employee-letters');
            Route::get('/internship-certificates', [HrDocumentController::class, 'internshipCertificates'])->name('internship-certificates');
            Route::get('/history', [HrDocumentController::class, 'history'])->name('history');
        });

        Route::middleware('permission:hr_documents.create')->group(function () {
            Route::get('/create', [HrDocumentWizardController::class, 'create'])->name('create');
            Route::get('/wizard/recipient/{employee}', [HrDocumentWizardController::class, 'recipientData'])->name('wizard.recipient');
            Route::post('/wizard/preview', [HrDocumentWizardController::class, 'preview'])->name('wizard.preview');
            Route::post('/', [HrDocumentWizardController::class, 'store'])->name('store');
            Route::get('/{document}/edit', [HrDocumentWizardController::class, 'edit'])->name('edit');
            Route::match(['put', 'patch'], '/{document}', [HrDocumentWizardController::class, 'update'])->name('update');
        });

        Route::middleware('permission:hr_documents.templates')->group(function () {
            Route::get('/templates', [HrDocumentTemplateController::class, 'index'])->name('templates.index');
            Route::get('/templates/create', [HrDocumentTemplateController::class, 'create'])->name('templates.create');
            Route::post('/templates', [HrDocumentTemplateController::class, 'store'])->name('templates.store');
            Route::get('/templates/{template}/edit', [HrDocumentTemplateController::class, 'edit'])->name('templates.edit');
            Route::match(['put', 'patch'], '/templates/{template}', [HrDocumentTemplateController::class, 'update'])->name('templates.update');
            Route::post('/templates/{template}/duplicate', [HrDocumentTemplateController::class, 'duplicate'])->name('templates.duplicate');
            Route::patch('/templates/{template}/toggle', [HrDocumentTemplateController::class, 'toggleActive'])->name('templates.toggle');
            Route::patch('/templates/{template}/versions/{version}/activate', [HrDocumentTemplateController::class, 'activateVersion'])->name('templates.versions.activate');
            Route::match(['get', 'post'], '/templates/{template}/preview', [HrDocumentTemplateController::class, 'preview'])->name('templates.preview');

            Route::get('/config/types', [HrDocumentConfigController::class, 'types'])->name('types.index');
            Route::post('/config/types', [HrDocumentConfigController::class, 'storeType'])->name('types.store');
            Route::match(['put', 'patch'], '/config/types/{type}', [HrDocumentConfigController::class, 'updateType'])->name('types.update');

            Route::get('/config/signatories', [HrDocumentConfigController::class, 'signatories'])->name('signatories.index');
            Route::post('/config/signatories', [HrDocumentConfigController::class, 'storeSignatory'])->name('signatories.store');
            Route::patch('/config/signatories/{signatory}/toggle', [HrDocumentConfigController::class, 'toggleSignatory'])->name('signatories.toggle');
            Route::get('/config/signatories/{signatory}/asset/{kind}', [HrDocumentConfigController::class, 'streamAsset'])
                ->whereIn('kind', ['signature', 'stamp'])
                ->name('signatories.asset');
        });

        Route::middleware('permission:hr_documents.approve')->group(function () {
            Route::post('/{document}/review', [HrDocumentController::class, 'markUnderReview'])->whereNumber('document')->name('review');
            Route::post('/{document}/approve', [HrDocumentController::class, 'approve'])->whereNumber('document')->name('approve');
            Route::post('/{document}/reject', [HrDocumentController::class, 'reject'])->whereNumber('document')->name('reject');
            Route::post('/{document}/acceptance', [HrDocumentController::class, 'updateAcceptance'])->whereNumber('document')->name('acceptance');
        });

        Route::middleware('permission:hr_documents.issue')->group(function () {
            Route::post('/{document}/issue', [HrDocumentController::class, 'issue'])->whereNumber('document')->name('issue');
            Route::post('/{document}/mark-sent', [HrDocumentController::class, 'markSent'])->whereNumber('document')->name('mark-sent');
        });

        Route::middleware('permission:hr_documents.create')->group(function () {
            Route::post('/{document}/revise', [HrDocumentController::class, 'revise'])->whereNumber('document')->name('revise');
        });

        Route::middleware('permission:hr_documents.view')->group(function () {
            Route::get('/{document}', [HrDocumentController::class, 'show'])->whereNumber('document')->name('show');
            Route::get('/{document}/pdf', [HrDocumentController::class, 'streamPdf'])->whereNumber('document')->name('pdf');
            Route::get('/{document}/download', [HrDocumentController::class, 'downloadPdf'])->whereNumber('document')->name('download');
        });
    });

    // Announcements
    Route::get('/announcements', [AnnouncementController::class, 'index'])
        ->middleware('permission:announcements.view,announcements.manage')
        ->name('announcements');
    Route::middleware('permission:announcements.manage')->group(function () {
        Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });

    // Holiday Calendar
    Route::get('/holidays', [HolidayController::class, 'index'])
        ->middleware('permission:holidays.view,holidays.manage')
        ->name('holidays');
    Route::middleware('permission:holidays.manage')->group(function () {
        Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
        Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');
    });

    // Configurable Attendance & Leave Rules
    Route::middleware('permission:hr_settings.manage')->group(function () {
        Route::get('/hr/settings', [HrConfigurationController::class, 'edit'])->name('hr.settings');
        Route::put('/hr/settings', [HrConfigurationController::class, 'update'])->name('hr.settings.update');
    });

    // Attendance
    Route::get('/my-attendance', [AttendanceController::class, 'myAttendance'])->name('attendance.my');
    Route::post('/my-attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/my-attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');
    Route::post('/my-attendance/corrections', [AttendanceController::class, 'requestCorrection'])->name('attendance.corrections.store');
    Route::get('/attendance/team', [AttendanceController::class, 'team'])->name('attendance.team');
    Route::get('/attendance/reports', [AttendanceController::class, 'reports'])->name('attendance.reports');
    Route::post('/attendance/mark', [AttendanceController::class, 'markManual'])
        ->middleware('permission:attendance.manage')
        ->name('attendance.mark');
    Route::patch('/attendance/corrections/{correction}/review', [AttendanceController::class, 'reviewCorrection'])
        ->name('attendance.corrections.review');

    // Leave Management
    Route::get('/my-leaves', [LeaveController::class, 'myLeaves'])->name('leaves.my');
    Route::post('/my-leaves/apply', [LeaveController::class, 'apply'])->name('leaves.apply');
    Route::patch('/my-leaves/{application}/cancel', [LeaveController::class, 'cancel'])->name('leaves.cancel');
    Route::get('/leaves/approvals', [LeaveController::class, 'approvals'])->name('leaves.approvals');
    Route::patch('/leaves/{application}/manager', [LeaveController::class, 'managerDecision'])->name('leaves.manager');
    Route::patch('/leaves/{application}/hr', [LeaveController::class, 'hrDecision'])->name('leaves.hr');
    Route::middleware('permission:leave.manage_types')->group(function () {
        Route::get('/leaves/types', [LeaveController::class, 'types'])->name('leaves.types');
        Route::post('/leaves/types', [LeaveController::class, 'storeType'])->name('leaves.types.store');
        Route::patch('/leaves/types/{leaveType}/toggle', [LeaveController::class, 'toggleType'])->name('leaves.types.toggle');
    });
    Route::middleware('permission:leave.allocate')->group(function () {
        Route::get('/leaves/allocations', [LeaveController::class, 'allocations'])->name('leaves.allocations');
        Route::post('/leaves/allocations', [LeaveController::class, 'storeAllocation'])->name('leaves.allocations.store');
    });

    // Payroll & Compensation Management
    Route::get('/my-payslips', [PayrollController::class, 'myPayslips'])->name('payroll.my-payslips');
    Route::get('/payslips/{item}/download', [PayrollController::class, 'downloadPayslip'])->name('payroll.payslip.download');

    Route::middleware('permission:payroll.manage_structures')->group(function () {
        Route::get('/payroll/structures', [SalaryStructureController::class, 'index'])->name('payroll.structures');
        Route::post('/payroll/structures', [SalaryStructureController::class, 'store'])->name('payroll.structures.store');
        Route::get('/payroll/adjustments', [PayrollComponentController::class, 'adjustments'])->name('payroll.adjustments');
        Route::post('/payroll/adjustments', [PayrollComponentController::class, 'storeAdjustment'])->name('payroll.adjustments.store');
        Route::delete('/payroll/adjustments/{adjustment}', [PayrollComponentController::class, 'destroyAdjustment'])->name('payroll.adjustments.destroy');
        Route::get('/payroll/advances', [PayrollComponentController::class, 'advances'])->name('payroll.advances');
        Route::post('/payroll/advances', [PayrollComponentController::class, 'storeAdvance'])->name('payroll.advances.store');
        Route::patch('/payroll/advances/{advance}/decide', [PayrollComponentController::class, 'decideAdvance'])->name('payroll.advances.decide');
    });

    Route::middleware('permission:payroll.configure')->group(function () {
        Route::get('/payroll/settings', [PayrollConfigurationController::class, 'edit'])->name('payroll.settings');
        Route::put('/payroll/settings', [PayrollConfigurationController::class, 'update'])->name('payroll.settings.update');
    });

    Route::get('/payroll/accounting', [PayrollController::class, 'accounting'])
        ->middleware('permission:payroll.post_accounting,payroll.view')
        ->name('payroll.accounting');

    Route::get('/payroll', [PayrollController::class, 'index'])
        ->middleware('permission:payroll.view,payroll.process,payroll.approve,payroll.pay')
        ->name('payroll.index');
    Route::post('/payroll', [PayrollController::class, 'store'])
        ->middleware('permission:payroll.process')
        ->name('payroll.store');
    Route::get('/payroll/{run}', [PayrollController::class, 'show'])->name('payroll.show');
    Route::post('/payroll/{run}/calculate', [PayrollController::class, 'calculate'])
        ->middleware('permission:payroll.process')
        ->name('payroll.calculate');
    Route::patch('/payroll/{run}/review', [PayrollController::class, 'review'])
        ->middleware('permission:payroll.process')
        ->name('payroll.review');
    Route::patch('/payroll/{run}/approve', [PayrollController::class, 'approve'])
        ->middleware('permission:payroll.approve')
        ->name('payroll.approve');
    Route::post('/payroll/items/{item}/pay', [PayrollController::class, 'recordPayment'])
        ->middleware('permission:payroll.pay')
        ->name('payroll.items.pay');
    Route::post('/payroll/{run}/pay-all', [PayrollController::class, 'markBatchPaid'])
        ->middleware('permission:payroll.pay')
        ->name('payroll.pay-all');
    Route::post('/payroll/{run}/post-accounting', [PayrollController::class, 'postAccounting'])
        ->middleware('permission:payroll.post_accounting')
        ->name('payroll.post-accounting');

    // Finance & Accounts (Phase 6)
    Route::prefix('finance')->name('finance.')->group(function () {
        Route::get('/dashboard', [FinanceDashboardController::class, 'index'])
            ->middleware('permission:finance.dashboard')
            ->name('dashboard');

        Route::middleware('permission:finance.income')->group(function () {
            Route::get('/incomes', [FinanceIncomeController::class, 'index'])->name('incomes');
            Route::post('/incomes', [FinanceIncomeController::class, 'store'])->name('incomes.store');
            Route::post('/incomes/sync-payment/{payment}', [FinanceIncomeController::class, 'syncInvoicePayment'])->name('incomes.sync-payment');
            Route::post('/incomes/sync-invoice/{invoice}', [FinanceIncomeController::class, 'syncSingleInvoice'])->name('incomes.sync-invoice');
            Route::post('/incomes/sync-all-invoices', [FinanceIncomeController::class, 'syncAllInvoices'])->name('incomes.sync-all-invoices');
            Route::post('/incomes/sync-payroll/{payrollEntry}', [FinanceIncomeController::class, 'syncPayrollEntry'])->name('incomes.sync-payroll');
        });

        Route::middleware('permission:finance.expenses')->group(function () {
            Route::get('/expenses', [FinanceExpenseController::class, 'index'])->name('expenses');
            Route::post('/expenses', [FinanceExpenseController::class, 'store'])->name('expenses.store');
            Route::post('/expenses/{expense}/settle', [FinanceExpenseController::class, 'settle'])->name('expenses.settle');
            Route::get('/categories', [FinanceExpenseController::class, 'categories'])->name('categories');
            Route::post('/categories', [FinanceExpenseController::class, 'storeCategory'])->name('categories.store');
            Route::get('/vendors', [FinanceExpenseController::class, 'vendors'])->name('vendors');
            Route::post('/vendors', [FinanceExpenseController::class, 'storeVendor'])->name('vendors.store');
            Route::get('/recurring-expenses', [FinanceExpenseController::class, 'recurring'])->name('recurring');
            Route::post('/recurring-expenses', [FinanceExpenseController::class, 'storeRecurring'])->name('recurring.store');
            Route::post('/recurring-expenses/process', [FinanceExpenseController::class, 'runDueRecurring'])->name('recurring.process');
        });

        Route::middleware('permission:finance.banking')->group(function () {
            Route::get('/banking', [FinanceBankingController::class, 'accounts'])->name('banking');
            Route::post('/banking/accounts', [FinanceBankingController::class, 'storeAccount'])->name('banking.accounts.store');
            Route::post('/banking/transfer', [FinanceBankingController::class, 'transfer'])->name('banking.transfer');
            Route::get('/reconciliations', [FinanceBankingController::class, 'reconciliations'])->name('reconciliations');
            Route::post('/reconciliations', [FinanceBankingController::class, 'startReconciliation'])->name('reconciliations.store');
            Route::get('/reconciliations/{reconciliation}', [FinanceBankingController::class, 'showReconciliation'])->name('reconciliations.show');
            Route::post('/reconciliations/{reconciliation}/finalize', [FinanceBankingController::class, 'finalizeReconciliation'])->name('reconciliations.finalize');
        });

        Route::middleware('permission:finance.ledger')->group(function () {
            Route::get('/chart-of-accounts', [FinanceLedgerController::class, 'chartOfAccounts'])->name('coa');
            Route::post('/chart-of-accounts', [FinanceLedgerController::class, 'storeGlAccount'])->name('coa.store');
            Route::get('/general-ledger', [FinanceLedgerController::class, 'generalLedger'])->name('gl');
            Route::get('/journals', [FinanceLedgerController::class, 'journals'])->name('journals');
            Route::post('/journals', [FinanceLedgerController::class, 'storeJournal'])->name('journals.store');
            Route::post('/journals/{entry}/post', [FinanceLedgerController::class, 'postDraft'])->name('journals.post');
            Route::post('/journals/{entry}/reverse', [FinanceLedgerController::class, 'reverse'])->name('journals.reverse');
        });

        Route::middleware('permission:finance.budgets')->group(function () {
            Route::get('/budgets', [FinanceReportController::class, 'budgets'])->name('budgets');
            Route::post('/budgets', [FinanceReportController::class, 'storeBudget'])->name('budgets.store');
        });

        Route::middleware('permission:finance.reports')->group(function () {
            Route::get('/statements/pnl', [FinanceReportController::class, 'profitAndLoss'])->name('statements.pnl');
            Route::get('/statements/balance-sheet', [FinanceReportController::class, 'balanceSheet'])->name('statements.balance-sheet');
            Route::get('/statements/cash-flow', [FinanceReportController::class, 'cashFlow'])->name('statements.cash-flow');
            Route::get('/statements/{statement}/export/{format}', [FinanceReportController::class, 'exportStatement'])
                ->whereIn('statement', ['pnl', 'balance-sheet', 'cash-flow', 'general-ledger'])
                ->whereIn('format', ['csv', 'pdf'])
                ->name('statements.export');
        });
    });

    // Invoices & Financial Reports
    Route::middleware('permission:invoices.view,invoices.reports')->group(function () {
        Route::get('/invoices', [AdminInvoiceController::class, 'index'])->middleware('permission:invoices.view')->name('invoices');
        Route::get('/invoices/reports', [AdminInvoiceController::class, 'reports'])->middleware('permission:invoices.reports')->name('invoices.reports');
        Route::get('/invoices/create', [AdminInvoiceController::class, 'create'])->middleware('permission:invoices.create')->name('invoices.create');
        Route::post('/invoices', [AdminInvoiceController::class, 'store'])->middleware('permission:invoices.create')->name('invoices.store');
        Route::get('/invoices/{invoice}', [AdminInvoiceController::class, 'show'])->middleware('permission:invoices.view')->name('invoices.show');
        Route::get('/invoices/{invoice}/download', [AdminInvoiceController::class, 'download'])->middleware('permission:invoices.view')->name('invoices.download');
        Route::get('/invoices/{invoice}/edit', [AdminInvoiceController::class, 'edit'])->middleware('permission:invoices.edit')->name('invoices.edit');
        Route::put('/invoices/{invoice}', [AdminInvoiceController::class, 'update'])->middleware('permission:invoices.edit')->name('invoices.update');
        Route::patch('/invoices/{invoice}/status', [AdminInvoiceController::class, 'updateStatus'])->middleware('permission:invoices.edit')->name('invoices.status');
        Route::post('/invoices/{invoice}/payments', [AdminInvoiceController::class, 'addPayment'])->middleware('permission:invoices.edit')->name('invoices.payments.store');
        Route::delete('/invoices/{invoice}/payments/{payment}', [AdminInvoiceController::class, 'destroyPayment'])->middleware('permission:invoices.edit')->name('invoices.payments.destroy');
        Route::post('/invoices/{invoice}/refund', [AdminInvoiceController::class, 'recordRefund'])->middleware('permission:invoices.edit')->name('invoices.refund');
        Route::delete('/invoices/{invoice}', [AdminInvoiceController::class, 'destroy'])->middleware('permission:invoices.delete')->name('invoices.destroy');
    });

    // Projects & Tasks (Admin / Project Manager views)
    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/', [ErpProjectController::class, 'index'])->middleware('permission:projects.view,projects.manage')->name('index');
        Route::get('/reports', [ErpProjectController::class, 'reports'])->middleware('permission:projects.view,projects.manage')->name('reports');
        Route::post('/', [ErpProjectController::class, 'store'])->middleware('permission:projects.manage')->name('store');
        Route::get('/{project}', [ErpProjectController::class, 'show'])->name('show');
        Route::patch('/{project}/status', [ErpProjectController::class, 'updateStatus'])->name('status');
        Route::post('/{project}/members', [ErpProjectController::class, 'assignMember'])->name('members.store');
        Route::delete('/{project}/members/{employee}', [ErpProjectController::class, 'removeMember'])->name('members.destroy');
        Route::post('/{project}/tasks', [ErpProjectController::class, 'storeTask'])->name('tasks.store');
        Route::get('/tasks/{task}', [ErpProjectController::class, 'showTask'])->name('tasks.show');
        Route::patch('/tasks/{task}', [ErpProjectController::class, 'updateTask'])->name('tasks.update');
        Route::post('/tasks/{task}/comments', [ErpProjectController::class, 'addComment'])->name('tasks.comments.store');
    });

    Route::middleware('permission:cms.manage')->group(function () {
        Route::get('/growth-analytics', [GrowthAnalyticsController::class, 'index'])->name('seo.growth');
        Route::get('/leads/{lead}/document', function (\App\Models\Lead $lead) {
            abort_unless($lead->document_path, 404);

            if (\Illuminate\Support\Facades\Storage::disk('local')->exists($lead->document_path)) {
                return \Illuminate\Support\Facades\Storage::disk('local')->download($lead->document_path);
            }

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($lead->document_path)) {
                return \Illuminate\Support\Facades\Storage::disk('public')->download($lead->document_path);
            }

            abort(404);
        })->name('leads.document');

        Route::put('/settings/company-identity', [AdminResourceController::class, 'saveCompanySettings'])->name('settings.company');

        foreach (array_keys(config('admin.resources')) as $slug) {
            Route::get('/'.$slug, [AdminResourceController::class, 'index'])->defaults('resource', $slug)->name($slug);
            Route::get('/'.$slug.'/create', [AdminResourceController::class, 'create'])->defaults('resource', $slug)->name($slug.'.create');
            Route::post('/'.$slug, [AdminResourceController::class, 'store'])->defaults('resource', $slug)->name($slug.'.store');
            Route::get('/'.$slug.'/{id}/edit', [AdminResourceController::class, 'edit'])->defaults('resource', $slug)->name($slug.'.edit');
            Route::put('/'.$slug.'/{id}', [AdminResourceController::class, 'update'])->defaults('resource', $slug)->name($slug.'.update');
            Route::delete('/'.$slug.'/{id}', [AdminResourceController::class, 'destroy'])->defaults('resource', $slug)->name($slug.'.destroy');
        }
    });
});

// Employee Self-Service Portal (Uses existing authentication via EnsureAdminUser)
Route::prefix('portal')->name('employee.')->middleware(EnsureAdminUser::class)->group(function () {
    Route::get('/', [EmployeePortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [EmployeePortalController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [EmployeePortalController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [EmployeePortalController::class, 'updateProfile'])->name('profile.update');
    Route::get('/password', [EmployeePortalController::class, 'editPassword'])->name('password.edit');
    Route::put('/password', [EmployeePortalController::class, 'updatePassword'])->name('password.update');
    Route::post('/profile/documents', [EmployeePortalController::class, 'uploadDocument'])->name('documents.store');
    Route::get('/profile/photo', [EmployeePortalController::class, 'photo'])->name('profile.photo');
    Route::get('/attendance', [AttendanceController::class, 'myAttendance'])->name('attendance');
    Route::post('/attendance/check-in', [EmployeePortalController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [EmployeePortalController::class, 'checkOut'])->name('attendance.check-out');
    Route::post('/attendance/corrections', [AttendanceController::class, 'requestCorrection'])->name('attendance.corrections.store');
    Route::get('/leaves', [LeaveController::class, 'myLeaves'])->name('leaves');
    Route::post('/leaves/apply', [EmployeePortalController::class, 'applyLeave'])->name('leaves.apply');
    Route::patch('/leaves/{application}/cancel', [EmployeePortalController::class, 'cancelLeave'])->name('leaves.cancel');
    Route::get('/payslips', [PayrollController::class, 'myPayslips'])->name('payslips');
    Route::get('/payslips/{item}/download', [EmployeePortalController::class, 'downloadPayslip'])->name('payslips.download');
    Route::get('/documents/{document}/download', [EmployeePortalController::class, 'downloadDocument'])->name('documents.download');
    Route::delete('/documents/{document}', [EmployeePortalController::class, 'destroyDocument'])->name('documents.destroy');
    Route::get('/announcements', [AnnouncementController::class, 'index'])
        ->middleware('permission:announcements.view,announcements.manage')
        ->name('announcements');
    Route::get('/holidays', [HolidayController::class, 'index'])
        ->middleware('permission:holidays.view,holidays.manage')
        ->name('holidays');
    Route::get('/resignation', [HrLifecycleController::class, 'myResignation'])->name('resignation');
    Route::post('/resignation', [HrLifecycleController::class, 'submitResignation'])->name('resignation.store');
    Route::patch('/resignation/{resignation}/withdraw', [HrLifecycleController::class, 'withdrawResignation'])->name('resignation.withdraw');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::get('/projects', [EmployeePortalController::class, 'projects'])->name('projects');
    Route::get('/tasks/{task}', [EmployeePortalController::class, 'showTask'])->name('tasks.show');
    Route::patch('/tasks/{task}/status', [EmployeePortalController::class, 'updateTaskStatus'])->name('tasks.status');
    Route::post('/tasks/{task}/comments', [EmployeePortalController::class, 'addTaskComment'])->name('tasks.comments.store');
});

Route::get('/{slug}', [PublicContentController::class, 'page'])
    ->where('slug', '^(?!admin|portal|blog|wordpress-content|login|logout|forgot-password|reset-password|public).+')
    ->name('pages.show');
