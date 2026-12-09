<?php
/** Router for the local PHP development server; Apache uses .htaccess. */
declare(strict_types=1);
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
if (preg_match('~^/(?:protected|includes)(?:/|$)|(?:^|/)\.~', $path)) {
    http_response_code(404);
    exit;
}
if ($path === '/sitemap.xml') { require __DIR__ . '/sitemap.php'; return true; }
if ($path === '/robots.txt') { require __DIR__ . '/robots.php'; return true; }
if (preg_match('~^/blog/[a-z0-9-]+/?$~', $path)) { require __DIR__ . '/article.php'; return true; }
if (preg_match('~^/sos-[a-z0-9-]+/?$~', $path)) { require __DIR__ . '/service.php'; return true; }
return false;
