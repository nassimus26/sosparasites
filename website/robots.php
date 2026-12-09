<?php
/**
 * Dynamic robots.txt Generator (PHP 8)
 * Dynamically outputs Sitemap directive matching current domain
 */

declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');

require_once __DIR__ . '/includes/seo.php';
$baseUrl = seo_origin(seo_language());

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /protected/\n\n";
echo "Sitemap: " . $baseUrl . "/sitemap.xml\n";
