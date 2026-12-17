<?php

use Database\Seeders\InternationalServicePagesSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only sync on databases that already hold CMS/site pages (avoids collisions during empty RefreshDatabase test runs)
        if (! Schema::hasTable('pages') || DB::table('pages')->count() === 0) {
            return;
        }

        (new InternationalServicePagesSeeder())->run();
    }

    public function down(): void
    {
        // Non-destructive metadata alignment migration
    }
};
