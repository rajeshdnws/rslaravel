<?php

namespace App\Support;

class HtmlSanitizer
{
    /**
     * Strip dangerous HTML tags, event handlers, and javascript: URIs from CMS markup.
     */
    public static function clean(?string $content): string
    {
        if ($content === null || $content === '') {
            return '';
        }

        // Remove WordPress Gutenberg block comments
        $cleaned = preg_replace('/<!--\s*\/?wp:[\s\S]*?-->/', '', $content) ?? $content;

        // Remove paired dangerous tags and their bodies
        $cleaned = preg_replace(
            '/<(script|style|iframe|object|embed|applet)\b[^>]*>[\s\S]*?<\/\1>/i',
            '',
            $cleaned
        ) ?? $cleaned;

        // Remove self-closing or unclosed dangerous tags
        $cleaned = preg_replace(
            '/<\/?(script|style|iframe|object|embed|applet|base|meta)\b[^>]*>/i',
            '',
            $cleaned
        ) ?? $cleaned;

        // Strip inline JS event handler attributes (onclick, onerror, onload, etc.)
        $cleaned = preg_replace(
            '/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i',
            '',
            $cleaned
        ) ?? $cleaned;

        // Neutralize javascript: and vbscript: URIs inside href/src/action attributes
        $cleaned = preg_replace(
            '/((?:href|src|action|formaction)\s*=\s*["\']?\s*)(?:javascript|vbscript|data\s*:\s*text\/html)\s*:/i',
            '$1#blocked:',
            $cleaned
        ) ?? $cleaned;

        return $cleaned;
    }

    /**
     * Normalize CMS meta titles that contain legacy prefixes, stray angle brackets, or encoded entities.
     */
    public static function normalizeMetaTitle(?string $title): string
    {
        $value = trim((string) $title);
        $value = preg_replace('/^Meta Title:\s*/i', '', $value) ?? $value;
        $value = rtrim($value, " \t\n\r\0\x0B<");

        return html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
