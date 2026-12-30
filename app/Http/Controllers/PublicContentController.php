<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\PortfolioProject;
use App\Models\Post;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicContentController extends Controller
{
    public function blog()
    {
        $page = Page::query()
            ->where('slug', '/blog/')
            ->where('status', 'published')
            ->first();

        $title = $page?->meta_title && strtolower(trim((string) $page->meta_title)) !== 'blog'
            ? HtmlSanitizer::normalizeMetaTitle($page->meta_title)
            : 'Engineering Blog & Technical Insights | RS Orange Tech';

        return view('site.blog', [
            'title' => $title,
            'description' => $page?->meta_description ?: 'Read technical insights on Laravel architecture, SaaS engineering, AI automation, eCommerce, and enterprise software delivery.',
            'posts' => Post::query()
                ->with('category')
                ->where('status', 'published')
                ->latest('published_at')
                ->paginate(9),
        ]);
    }

    public function post(string $slug)
    {
        $post = Post::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $rawPostTitle = HtmlSanitizer::normalizeMetaTitle($post->meta_title ?: $post->title);
        if (! preg_match('/RS\s*Orange\s*Tech/i', $rawPostTitle)) {
            $rawPostTitle .= ' | RS ORANGETECH';
        }

        return view('site.content-post', [
            'post' => $post,
            'content' => $this->cleanContent((string) $post->content),
            'title' => $rawPostTitle,
            'description' => Str::limit($post->meta_description ?: $this->excerpt($post->excerpt ?: $post->content), 160, ''),
        ]);
    }

    public function portfolio()
    {
        $page = Page::query()
            ->where('slug', '/portfolio/')
            ->where('status', 'published')
            ->first();

        $projects = PortfolioProject::query()
            ->where('status', 'published')
            ->orderBy('featured', 'desc')
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get(['id', 'title', 'slug', 'category', 'image', 'excerpt', 'tech_stack', 'url', 'featured', 'status', 'sort_order']);

        $projects = $projects->isNotEmpty() ? $projects : collect(config('site.projects'))->map(function (array $project) {
            return (object) [
                'title' => $project['title'],
                'category' => $project['category'],
                'image' => $project['image'],
                'description' => $project['body'],
                'excerpt' => $project['body'],
                'tech_stack' => implode(', ', $project['tech'] ?? []),
                'url' => $project['url'],
                'featured' => false,
            ];
        });

        $portfolioTitle = trim((string) ($page?->meta_title ?? ''));
        if ($portfolioTitle === '' || strcasecmp($portfolioTitle, 'Portfolio') === 0) {
            $portfolioTitle = 'Software Engineering Portfolio & Case Studies | RS ORANGETECH';
        }

        return view('site.portfolio', [
            'page' => $page,
            'projects' => $projects,
            'filters' => config('case_studies.filters', []),
            'caseStudies' => config('case_studies.projects', []),
            'title' => $portfolioTitle,
            'description' => Str::limit($page?->meta_description ?: 'Explore RS ORANGETECH software engineering case studies across custom software, AI automation, e-commerce, education, business apps, and mobile platforms.', 160, ''),
        ]);
    }

    public function portfolioShow(string $slug)
    {
        $slug = trim($slug, '/');

        $project = PortfolioProject::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $page = Page::query()
            ->where('slug', '/'.$slug.'/')
            ->where('status', 'published')
            ->first();

        $metaDescription = $page?->meta_description
            ?: ($page?->excerpt
                ?: ($page?->content
                    ?: ($project->excerpt ?: $project->description)));

        $relatedProjects = PortfolioProject::query()
            ->where('status', 'published')
            ->where('slug', '!=', $slug)
            ->orderByDesc('featured')
            ->orderBy('sort_order')
            ->limit(3)
            ->get(['title', 'slug', 'category', 'excerpt', 'image', 'tech_stack']);

        return view('site.portfolio-detail', [
            'project' => $project,
            'page' => $page,
            'caseStudy' => config("case_studies.projects.{$slug}"),
            'relatedProjects' => $relatedProjects,
            'title' => $project->title . ' | Case Study | RS Orange Tech',
            'description' => \Illuminate\Support\Str::limit(strip_tags((string) $metaDescription), 160),
        ]);
    }

    public function services()
    {
        $page = Page::query()
            ->where('slug', '/services/')
            ->where('status', 'published')
            ->first();

        $dbServices = Page::query()
            ->where('status', 'published')
            ->where('template', 'services')
            ->where('slug', '!=', '/services/')
            ->latest('updated_at')
            ->get();

        $blueprintPages = config('service_pages.pages', []);
        $bySlug = $dbServices->keyBy(fn ($item) => trim((string) $item->slug, '/'));

        $services = collect();

        // Preserve any custom CMS-created services not in the curated 13-page registry first
        foreach ($dbServices as $dbService) {
            $slugKey = trim((string) $dbService->slug, '/');
            if (! array_key_exists($slugKey, $blueprintPages)) {
                $services->push($dbService);
            }
        }

        // Append the 13 curated international service landing pages in priority order
        foreach ($blueprintPages as $slugKey => $blueprint) {
            if ($bySlug->has($slugKey)) {
                $existing = $bySlug->get($slugKey);
                $existing->service_category = $blueprint['category'] ?? 'Engineering Service';
                if (blank($existing->excerpt)) {
                    $existing->excerpt = $blueprint['excerpt'] ?? '';
                }
                $services->push($existing);
            } else {
                $virtual = new Page([
                    'title' => $blueprint['title'],
                    'slug' => '/' . $slugKey . '/',
                    'template' => 'services',
                    'status' => 'published',
                    'excerpt' => $blueprint['excerpt'] ?? '',
                ]);
                $virtual->service_category = $blueprint['category'] ?? 'Engineering Service';
                $services->push($virtual);
            }
        }

        $servicesMetaTitle = trim((string) ($page?->meta_title ?? ''));
        if ($servicesMetaTitle === '' || strcasecmp($servicesMetaTitle, 'Services') === 0) {
            $servicesMetaTitle = 'Software Development Services | Web, AI & E-Commerce | RS ORANGETECH';
        }

        return view('site.services', [
            'page' => $page,
            'services' => $services,
            'title' => $servicesMetaTitle,
            'description' => Str::limit($page?->meta_description ?: 'Explore RS ORANGETECH software engineering services: Custom Software, Agentic AI & RAG, Laravel, PHP, Node.js, React, Magento, E-commerce, APIs, and Dedicated Teams.', 160, ''),
        ]);
    }

    public function technologies()
    {
        $page = Page::query()
            ->where('slug', '/our-technologies/')
            ->where('status', 'published')
            ->first();

        $technologies = Page::query()
            ->where('status', 'published')
            ->whereIn('template', ['technology', 'technologies', 'technology-item'])
            ->where('slug', '!=', '/our-technologies/')
            ->orderBy('created_at', 'asc')
            ->get();

        $techMetaTitle = trim((string) ($page?->meta_title ?? ''));
        if ($techMetaTitle === '' || preg_match('/^Our Technologies\d*$/i', $techMetaTitle)) {
            $techMetaTitle = 'Technology Stack | Laravel, React, AI & Cloud | RS ORANGETECH';
        }

        return view('site.our-technologies', [
            'page' => $page,
            'technologies' => $technologies,
            'title' => $techMetaTitle,
            'description' => Str::limit($page?->meta_description ?: 'Explore our software technology stack across Laravel, Node.js, Python, React, Next.js, Magento, cloud infrastructure, and AI automation.', 160, ''),
        ]);
    }

    public function industry(string $slug)
    {
        $slugKey = trim($slug, '/');
        $industry = config("industry_pages.industries.{$slugKey}");
        abort_unless(is_array($industry), 404);

        $relatedPages = collect($industry['related_services'] ?? [])
            ->map(function ($svcSlug) {
                $bp = config("service_pages.pages.{$svcSlug}");
                if (! is_array($bp)) {
                    return null;
                }

                return new Page([
                    'title' => $bp['title'],
                    'slug' => '/' . $svcSlug . '/',
                    'template' => 'services',
                    'excerpt' => $bp['excerpt'] ?? '',
                ]);
            })
            ->filter()
            ->values();

        $featuredProjects = PortfolioProject::query()
            ->where('status', 'published')
            ->whereIn('slug', $industry['project_slugs'] ?? [])
            ->get(['title', 'slug', 'category', 'excerpt', 'tech_stack']);

        return view('site.industry-detail', [
            'industry' => $industry,
            'slugKey' => $slugKey,
            'relatedPages' => $relatedPages,
            'featuredProjects' => $featuredProjects,
            'title' => $industry['meta_title'],
            'description' => $industry['meta_description'],
            'canonical' => route('industries.show', $slugKey),
        ]);
    }

    public function page(Request $request, ?string $slug = null)
    {
        $path = $slug ?: $request->path();
        $normalizedSlug = $this->pageSlug($path);
        $slugKey = trim($normalizedSlug, '/');
        $isHomeLanding = $slugKey === 'home';
        $serviceBlueprint = config("service_pages.pages.{$slugKey}");

        $page = Page::query()
            ->where('slug', $normalizedSlug)
            ->where('status', 'published')
            ->first();

        if (! $page && $isHomeLanding) {
            $page = new Page([
                'title' => 'Custom Web Design, E-Commerce & Software Engineering | RS Orange Tech',
                'slug' => '/home/',
                'template' => 'home-landing',
                'status' => 'published',
                'meta_title' => 'Custom Web Design, E-Commerce & Software Engineering | RS Orange Tech',
                'meta_description' => 'We partner with ambitious businesses and digital agencies to design, engineer and scale custom software, AI-powered applications, e-commerce platforms and digital experiences.',
            ]);
        } elseif (! $page && is_array($serviceBlueprint)) {
            $page = new Page([
                'title' => $serviceBlueprint['title'],
                'slug' => $normalizedSlug,
                'template' => 'services',
                'status' => 'published',
                'excerpt' => $serviceBlueprint['excerpt'] ?? '',
                'meta_title' => $serviceBlueprint['meta_title'] ?? $serviceBlueprint['title'],
                'meta_description' => $serviceBlueprint['meta_description'] ?? ($serviceBlueprint['excerpt'] ?? ''),
            ]);
        }

        if (! $page) {
            abort(404);
        }

        if (! empty($page->template) && $page->template === 'portfolio-detail') {
            return redirect()->route('portfolio.show', ['slug' => trim($page->slug, '/')], 301);
        }

        $viewName = 'site.content-page';

        if ($isHomeLanding || $page->template === 'home-landing') {
            $viewName = 'site.home-landing';
        } elseif (is_array($serviceBlueprint) || ($page->template === 'services' && $slugKey !== 'services')) {
            $viewName = 'site.service-detail';
        } elseif (! empty($page->template)) {
            if (in_array($page->template, ['technology', 'technologies', 'technology-item']) && $slugKey !== 'our-technologies') {
                $viewName = 'site.technology-detail';
            } else {
                if (view()->exists('site.' . $page->template)) {
                    $viewName = 'site.' . $page->template;
                } elseif (view()->exists($page->template)) {
                    $viewName = $page->template;
                }
            }
        }

        $title = HtmlSanitizer::normalizeMetaTitle(
            $page->meta_title ?: ($serviceBlueprint['meta_title'] ?? $page->title)
        );
        $description = $page->meta_description
            ?: ($serviceBlueprint['meta_description'] ?? $this->excerpt($page->excerpt ?: $page->content));

        if ($slugKey === 'plugins' && (strcasecmp(trim($title), 'Plugins') === 0 || $title === '')) {
            $title = 'WordPress Plugins & Software Tools | RS ORANGETECH';
            if (strlen((string) $description) < 95) {
                $description = 'Explore WordPress plugins, gallery tools, and custom software utilities engineered by RS ORANGETECH for websites and digital teams.';
            }
        } elseif (in_array($slugKey, ['privacy-policy', 'terms-conditions'], true) && ! preg_match('/RS\s*Orange\s*Tech/i', $title)) {
            $title .= ' | RS ORANGETECH';
        }

        $description = Str::limit(trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $description))), 160, '');

        $pageViewData = [];
        if ($viewName === 'site.home-landing') {
            if (strtolower(trim((string) $title)) === 'home' || trim((string) $title) === '' || stripos((string) $title, 'Best Affordable') !== false) {
                $title = 'Custom Web Design, E-Commerce & Software Engineering | RS Orange Tech';
            }
            if (empty($page->meta_description)) {
                $description = 'We partner with ambitious businesses and digital agencies to design, engineer and scale custom software, AI-powered applications, e-commerce platforms and digital experiences.';
            }
            $pageViewData['robots'] = 'noindex, follow';
            $pageViewData['canonical'] = route('home');
        }

        $relatedPages = collect();
        $featuredProjects = collect();

        if ($viewName === 'site.service-detail') {
            $relatedSlugs = collect($serviceBlueprint['related_slugs'] ?? [])
                ->map(fn ($s) => '/' . trim((string) $s, '/') . '/')
                ->all();

            $dbRelated = Page::query()
                ->where('status', 'published')
                ->where(function ($query) use ($relatedSlugs) {
                    if (! empty($relatedSlugs)) {
                        $query->whereIn('slug', $relatedSlugs);
                    }
                    $query->orWhere('template', 'services')
                        ->orWhereIn('slug', ['/backend-frameworks/', '/cms-ecommerce/', '/ai-machine-learning/', '/apis-integrations/']);
                })
                ->when($page->id, fn ($q) => $q->where('id', '!=', $page->id))
                ->where('slug', '!=', $normalizedSlug)
                ->where('slug', '!=', '/services/')
                ->limit(6)
                ->get(['id', 'title', 'slug', 'excerpt', 'template']);

            $relatedBySlug = $dbRelated->keyBy(fn ($r) => trim((string) $r->slug, '/'));
            $orderedRelated = collect();

            // Prioritize curated blueprint related_slugs, then append DB technology/service crosslinks
            foreach ($serviceBlueprint['related_slugs'] ?? [] as $relKey) {
                $bp = config("service_pages.pages.{$relKey}");
                if ($relatedBySlug->has($relKey)) {
                    $orderedRelated->push($relatedBySlug->get($relKey));
                } elseif (is_array($bp)) {
                    $orderedRelated->push(new Page([
                        'title' => $bp['title'],
                        'slug' => '/' . $relKey . '/',
                        'template' => 'services',
                        'excerpt' => $bp['excerpt'] ?? '',
                    ]));
                }
            }

            foreach ($dbRelated as $item) {
                if ($orderedRelated->count() >= 6) {
                    break;
                }
                if (! $orderedRelated->contains(fn ($x) => trim((string) $x->slug, '/') === trim((string) $item->slug, '/'))) {
                    $orderedRelated->push($item);
                }
            }

            $relatedPages = $orderedRelated->take(6);
        } elseif ($viewName === 'site.technology-detail') {
            $relatedPages = Page::query()
                ->where('status', 'published')
                ->where(function ($query) {
                    $query->whereIn('template', ['technology', 'technologies', 'technology-item'])
                        ->orWhereIn('slug', ['/laravel-development/', '/ecommerce-development/', '/mobile-app-development/', '/ai-automation/']);
                })
                ->where('id', '!=', $page->id)
                ->where('slug', '!=', '/our-technologies/')
                ->limit(6)
                ->get(['id', 'title', 'slug', 'excerpt', 'template']);
        }

        if (in_array($viewName, ['site.service-detail', 'site.technology-detail'], true)) {
            $preferredProjectSlugs = $serviceBlueprint['project_slugs'] ?? [];
            $featuredProjects = collect();

            if (! empty($preferredProjectSlugs)) {
                $matched = PortfolioProject::query()
                    ->where('status', 'published')
                    ->whereIn('slug', $preferredProjectSlugs)
                    ->get(['title', 'slug', 'category', 'excerpt', 'tech_stack'])
                    ->keyBy('slug');

                foreach ($preferredProjectSlugs as $pSlug) {
                    if ($matched->has($pSlug)) {
                        $featuredProjects->push($matched->get($pSlug));
                    }
                }
            }

            if ($featuredProjects->count() < 3) {
                $moreProjects = PortfolioProject::query()
                    ->where('status', 'published')
                    ->where('featured', true)
                    ->when($featuredProjects->isNotEmpty(), fn ($q) => $q->whereNotIn('slug', $featuredProjects->pluck('slug')->all()))
                    ->orderBy('sort_order')
                    ->limit(3 - $featuredProjects->count())
                    ->get(['title', 'slug', 'category', 'excerpt', 'tech_stack']);

                $featuredProjects = $featuredProjects->merge($moreProjects);
            }
        }

        return view($viewName, array_merge([
            'page' => $page,
            'serviceBlueprint' => is_array($serviceBlueprint) ? $serviceBlueprint : null,
            'content' => $this->cleanContent((string) $page->content),
            'title' => $title,
            'description' => $description,
            'relatedPages' => $relatedPages,
            'featuredProjects' => $featuredProjects,
        ], $pageViewData));
    }

    public function llmsTxt()
    {
        $intl = config('site.international', []);
        $services = config('service_pages.pages', []);
        $projects = PortfolioProject::query()
            ->where('status', 'published')
            ->orderByDesc('featured')
            ->orderBy('sort_order')
            ->limit(8)
            ->get(['title', 'slug', 'category', 'excerpt']);

        $lines = [
            '# RS Orange Tech',
            '',
            '> RS Orange Tech Private Limited (CIN: ' . ($intl['cin'] ?? 'U62012UP2025PTC222598') . ') is an on-demand technology and software development partner based in Uttar Pradesh, India (est. ' . ($intl['established_year'] ?? 2025) . ', uniting engineers with backgrounds since 2017). We collaborate with digital agencies, IT consultants, software companies, business development partners, and clients across India, the US, UK, Canada, Australia, UAE, and Europe under Mutual NDA.',
            '',
            '## Verified Business Facts',
            '- Legal Entity: ' . ($intl['legal_name'] ?? 'RS ORANGE TECH PRIVATE LIMITED'),
            '- Registration Location: ' . ($intl['registered_location'] ?? 'B 120, Harsh Vihar, Chipiyana Noida Extension, Gautam Buddha Nagar, Uttar Pradesh 201009, India'),
            '- Delivery Model: Remote software engineering from India with IST, US EST, UK GMT/CET, UAE GST, and AU AEST collaboration overlap (no fabricated overseas branch offices).',
            '- Primary Contact: info@rsorangetech.com | +91 73035 36474',
            '- Websites: https://rsorangetech.com/ (International) | https://rsorangetech.in/ (India)',
            '- Quote & Project Submission: ' . route('quote') . ' (Indicative USD scoping ranges; final currency confirmed in consultation)',
            '- Agency & Business Partnership Program: ' . route('agency-partners') . ' (Referral Partnerships, White-Label Project Delivery, Strategic Business Partnerships)',
            '- International FAQ Knowledge Base: ' . route('faq'),
            '- Full Technical Context: ' . url('/llms-full.txt'),
            '',
            '## Core Engineering Services',
            '- [Agentic AI Development, RAG & LLM Solutions](' . route('services.agentic-ai') . '): Build custom AI agents, RAG-powered knowledge assistants, and LLM applications for enterprise workflows.',
            '- [Custom CRM & ERP Software Engineering](' . route('pages.show', 'custom-software-development') . '): Tailored CRM pipelines, ERP inventory/billing systems, HR portals, and operational platforms.',
        ];

        foreach ($services as $slugKey => $bp) {
            $lines[] = sprintf('- [%s](%s): %s', $bp['title'], route('pages.show', $slugKey), $bp['excerpt'] ?? '');
        }

        if ($projects->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Selected Case Studies';
            foreach ($projects as $proj) {
                $industry = config("case_studies.projects.{$proj->slug}.industry", $proj->category);
                $lines[] = sprintf('- [%s](%s) (%s): %s', $proj->title, route('portfolio.show', $proj->slug), $industry, \Illuminate\Support\Str::limit(strip_tags((string) $proj->excerpt), 140));
            }
        }

        $lines[] = '';
        $lines[] = '## Industry Solutions';
        foreach (config('industry_pages.industries', []) as $indSlug => $ind) {
            $lines[] = sprintf('- [%s](%s): %s', $ind['title'], route('industries.show', $indSlug), $ind['excerpt'] ?? '');
        }

        $lines[] = '';
        $lines[] = '## Key Pages';
        $lines[] = '- [About RS ORANGETECH & Governance](' . route('about') . ')';
        $lines[] = '- [International Software FAQ Knowledge Base](' . route('faq') . ')';
        $lines[] = '- [Technology Stack](' . route('technologies') . ')';
        $lines[] = '- [Contact Engineering Desk](' . route('contact') . ')';
        $lines[] = '- [Request a Project Quote](' . route('quote') . ')';

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    public function llmsFullTxt()
    {
        $intl = config('site.international', []);
        $services = config('service_pages.pages', []);

        $lines = [
            '# RS Orange Tech — Full Engineering Capabilities & FAQ Reference',
            '',
            'Legal Name: ' . ($intl['legal_name'] ?? 'RS ORANGE TECH PRIVATE LIMITED') . ' (CIN: ' . ($intl['cin'] ?? 'U62012UP2025PTC222598') . ')',
            'Founded: 2025 (Engineering team backgrounds spanning since 2017)',
            'Location: ' . ($intl['registered_location'] ?? ''),
            'Markets Served: United States, United Kingdom, Canada, Australia, United Arab Emirates, Europe',
            'Governance: Mutual NDA prior to repo/credential sharing; clients retain custom source-code & IP ownership.',
            '',
        ];

        foreach ($services as $slugKey => $bp) {
            $lines[] = '---';
            $lines[] = '## ' . $bp['title'] . ' (' . route('pages.show', $slugKey) . ')';
            $lines[] = $bp['subtitle'] ?? ($bp['excerpt'] ?? '');
            if (! empty($bp['technologies'])) {
                $lines[] = 'Technologies: ' . implode(', ', $bp['technologies']);
            }
            if (! empty($bp['deliverables'])) {
                $lines[] = 'Key Deliverables:';
                foreach ($bp['deliverables'] as $d) {
                    $lines[] = '- ' . $d;
                }
            }
            if (! empty($bp['faqs'])) {
                $lines[] = 'FAQs:';
                foreach ($bp['faqs'] as $faq) {
                    $lines[] = 'Q: ' . $faq['q'];
                    $lines[] = 'A: ' . $faq['a'];
                }
            }
            $lines[] = '';
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    private function pageSlug(string $slug): string
    {
        return '/'.trim($slug, '/').'/';
    }

    private function excerpt(?string $content): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $content))), 160);
    }

    private function cleanContent(string $content): string
    {
        return HtmlSanitizer::clean($content);
    }
}
