<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InternationalServicePagesSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }

        $pages = config('service_pages.pages', []);
        $now = now();

        foreach ($pages as $slugKey => $blueprint) {
            $normalizedSlug = '/' . trim((string) $slugKey, '/') . '/';
            $existing = DB::table('pages')->where('slug', $normalizedSlug)->first();

            $summaryHtml = sprintf(
                '<section><h2>%s</h2><p>%s</p></section>',
                e($blueprint['headline'] ?? $blueprint['title']),
                e($blueprint['subtitle'] ?? ($blueprint['excerpt'] ?? ''))
            );

            $payload = [
                'title' => $blueprint['title'],
                'template' => 'services',
                'status' => 'published',
                'excerpt' => $blueprint['excerpt'] ?? '',
                'meta_title' => $blueprint['meta_title'] ?? $blueprint['title'],
                'meta_description' => $blueprint['meta_description'] ?? ($blueprint['excerpt'] ?? ''),
                'updated_at' => $now,
            ];

            if ($existing) {
                if (blank($existing->content ?? null)) {
                    $payload['content'] = $summaryHtml;
                }
                DB::table('pages')->where('id', $existing->id)->update($payload);
            } else {
                DB::table('pages')->insert(array_merge($payload, [
                    'slug' => $normalizedSlug,
                    'content' => $summaryHtml,
                    'created_at' => $now,
                ]));
            }
        }
    }
}
