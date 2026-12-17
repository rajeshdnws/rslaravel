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

        // Align /laravel-development/ title with its slug and meta_title
        DB::table('pages')
            ->where('slug', '/laravel-development/')
            ->where('title', 'Web Development Services for Modern Businesses')
            ->update([
                'title' => 'Laravel & Custom Web Application Development',
                'updated_at' => now(),
            ]);

        // Refine mobile app title for international B2B clarity
        DB::table('pages')
            ->where('slug', '/mobile-app-development/')
            ->where('title', 'Premium Mobile App Development')
            ->update([
                'title' => 'Mobile App Development (iOS, Android & Flutter)',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }

        DB::table('pages')
            ->where('slug', '/laravel-development/')
            ->where('title', 'Laravel & Custom Web Application Development')
            ->update([
                'title' => 'Web Development Services for Modern Businesses',
                'updated_at' => now(),
            ]);

        DB::table('pages')
            ->where('slug', '/mobile-app-development/')
            ->where('title', 'Mobile App Development (iOS, Android & Flutter)')
            ->update([
                'title' => 'Premium Mobile App Development',
                'updated_at' => now(),
            ]);
    }
};
