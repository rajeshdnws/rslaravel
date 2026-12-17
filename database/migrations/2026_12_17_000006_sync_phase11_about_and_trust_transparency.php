<?php

use Database\Seeders\AboutUsSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pages') || DB::table('pages')->count() === 0) {
            return;
        }

        (new AboutUsSeeder())->run();
    }

    public function down(): void
    {
        // Non-destructive corporate transparency update
    }
};
