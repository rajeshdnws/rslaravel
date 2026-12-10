<?php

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

        DB::table('pages')
            ->where('slug', '/home/')
            ->update([
                'title' => 'Best Affordable Web Solutions | RS Orange Tech',
                'template' => 'home-landing',
                'meta_title' => 'Best Affordable Web Solutions | Expert Website Design & Software | RS Orange Tech',
                'meta_description' => 'RS Orange Tech delivers high-performing, SEO-ready websites, e-commerce platforms, CMS portals, and custom software solutions at transparent, competitive pricing.',
                'excerpt' => 'High-performing websites, e-commerce stores, SEO-ready builds, and custom software tailored for startups, SMEs, and growing enterprises.',
                'content' => '<p>RS Orange Tech delivers modern responsive web design, e-commerce storefronts, CMS platforms, SEO-ready architecture, and custom software engineering at transparent, competitive pricing with dedicated ongoing maintenance.</p>',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }

        DB::table('pages')
            ->where('slug', '/home/')
            ->where('template', 'home-landing')
            ->update([
                'template' => 'content',
                'updated_at' => now(),
            ]);
    }
};
