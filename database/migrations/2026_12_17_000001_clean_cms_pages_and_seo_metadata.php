<?php

use App\Support\HtmlSanitizer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }

        // Archive leftover WooCommerce utility pages and duplicate portfolio detail page
        DB::table('pages')
            ->whereIn('slug', ['/cart/', '/checkout/', '/refund_returns/', '/portfolio/desi-run-rush/'])
            ->update([
                'status' => 'archived',
                'updated_at' => now(),
            ]);

        // Clean broken meta_title strings across existing CMS pages
        $pages = DB::table('pages')->select(['id', 'meta_title'])->get();
        foreach ($pages as $page) {
            if ($page->meta_title === null || $page->meta_title === '') {
                continue;
            }

            $normalized = HtmlSanitizer::normalizeMetaTitle($page->meta_title);
            if ($normalized !== $page->meta_title) {
                DB::table('pages')
                    ->where('id', $page->id)
                    ->update([
                        'meta_title' => $normalized,
                        'updated_at' => now(),
                    ]);
            }
        }

        // Backfill missing meta_description on core published CMS pages
        $descriptions = [
            '/privacy-policy/' => 'Read the RS Orange Tech Privacy Policy explaining how we handle client, partner, and website inquiry data securely.',
            '/terms-conditions/' => 'Review the RS Orange Tech Terms and Conditions governing website access, software development services, and client engagements.',
            '/blog/' => 'Read engineering insights, architecture guides, and digital product articles from the RS Orange Tech team.',
            '/quote-requests/' => 'Request a tailored project quote from RS Orange Tech for custom web applications, SaaS platforms, AI integration, or dedicated engineering teams.',
            '/our-technologies/' => 'Explore RS Orange Tech core engineering technologies including Laravel, PHP, Python, React, Vue, Next.js, Node.js, cloud infrastructure, and AI.',
            '/plugins/' => 'Discover custom WordPress plugins and software tools engineered by RS Orange Tech.',
            '/portfolio/' => 'Explore web applications, SaaS platforms, eCommerce storefronts, mobile apps, and custom software built by RS Orange Tech.',
            '/contact-us/' => 'Contact RS Orange Tech to discuss custom software development, dedicated teams, or white-label agency partnerships across US, UK, Canada, Australia, UAE, and Europe.',
            '/rs-gallery/' => 'Explore RS Gallery Plugin by RS Orange Tech for fast, responsive media galleries on WordPress websites.',
            '/ai-website-fixer-auto-repair-seo-optimizer/' => 'AI Website Fixer by RS Orange Tech helps automate SEO diagnostics and technical website optimization.',
        ];

        foreach ($descriptions as $slug => $description) {
            DB::table('pages')
                ->where('slug', $slug)
                ->where(function ($query) {
                    $query->whereNull('meta_description')
                        ->orWhere('meta_description', '');
                })
                ->update([
                    'meta_description' => $description,
                    'updated_at' => now(),
                ]);
        }

        // Normalize /blog/ page title if simply lowercase "blog"
        DB::table('pages')
            ->where('slug', '/blog/')
            ->where('meta_title', 'blog')
            ->update([
                'meta_title' => 'Engineering Blog & Technical Insights | RS Orange Tech',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }

        DB::table('pages')
            ->whereIn('slug', ['/cart/', '/checkout/', '/portfolio/desi-run-rush/'])
            ->update([
                'status' => 'published',
                'updated_at' => now(),
            ]);
    }
};
