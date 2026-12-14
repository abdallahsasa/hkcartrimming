<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer as SymfonyHtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class HtmlSanitizer
{
    private static ?SymfonyHtmlSanitizer $sanitizer = null;

    /**
     * Sanitize rich HTML content to prevent XSS while preserving safe formatting tags.
     */
    public static function sanitize(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        if (self::$sanitizer === null) {
            $config = (new HtmlSanitizerConfig())
                ->allowSafeElements()
                ->allowLinkSchemes(['https', 'http', 'mailto', 'tel'])
                ->allowMediaSchemes(['https', 'http'])
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->allowAttribute('class', '*')
                ->allowAttribute('dir', '*');

            self::$sanitizer = new SymfonyHtmlSanitizer($config);
        }

        return self::$sanitizer->sanitize($html);
    }

    /**
     * Extract a valid Google Analytics / Google Tag Measurement ID (e.g. G-XXXXXXXXXX, GT-XXXX, AW-XXXX, UA-XXXX-X).
     * Returns null if no valid measurement ID is present, preventing arbitrary script injection from settings.
     */
    public static function extractGoogleAnalyticsId(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        if (preg_match('/\b((?:G|GT|AW)-[A-Z0-9]{4,20}|UA-\d{4,10}-\d{1,4})\b/', $value, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
