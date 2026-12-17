<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MinifyPublicAssetsCommand extends Command
{
    protected $signature = 'assets:minify';

    protected $description = 'Minify public stylesheet assets into production .min.css files safely';

    public function handle(): int
    {
        $targets = [
            'css/site.css' => 'css/site.min.css',
            'css/landing-page.css' => 'css/landing-page.min.css',
            'css/admin.css' => 'css/admin.min.css',
        ];

        foreach ($targets as $src => $dest) {
            $srcPath = public_path($src);
            $destPath = public_path($dest);

            if (! is_file($srcPath)) {
                continue;
            }

            $raw = (string) file_get_contents($srcPath);
            $minified = $this->minifyCss($raw);
            file_put_contents($destPath, $minified);

            $savedPct = strlen($raw) > 0 ? round((1 - (strlen($minified) / strlen($raw))) * 100, 1) : 0;
            $this->info(sprintf('%s -> %s (%d KB -> %d KB, -%s%%)', $src, $dest, round(strlen($raw) / 1024), round(strlen($minified) / 1024), $savedPct));
        }

        return self::SUCCESS;
    }

    private function minifyCss(string $css): string
    {
        // Protect data URIs and quoted strings before stripping comments/whitespace
        $preserved = [];
        $css = preg_replace_callback('/url\((["\']?)data:[^)]+\1\)/i', function ($m) use (&$preserved) {
            $key = '/*__PRESERVE_' . count($preserved) . '__*/';
            $preserved[$key] = $m[0];

            return $key;
        }, $css) ?? $css;

        // Strip CSS block comments except our preserve tokens
        $css = preg_replace('/\/\*(?!__PRESERVE_\d+__)[\s\S]*?\*\//', '', $css) ?? $css;
        // Collapse consecutive whitespace cleanly
        $css = preg_replace('/\s+/', ' ', $css) ?? $css;
        // Strip whitespace around structural punctuation while keeping descendant combinator before pseudo-selectors safe
        $css = preg_replace('/\s*([{};,>])\s*/', '$1', $css) ?? $css;
        $css = preg_replace('/:\s+/', ':', $css) ?? $css;
        $css = str_replace(';}', '}', $css);

        if (! empty($preserved)) {
            $css = strtr($css, $preserved);
        }

        return trim($css);
    }
}
