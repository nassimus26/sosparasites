<?php
declare(strict_types=1);

function seo_language(): string {
    $host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? 'sosparasites.fr')[0]);
    return in_array($host, ['sosparasites.com', 'www.sosparasites.com'], true) ? 'en' : 'fr';
}
function seo_origin(string $lang): string {
    return $lang === 'en' ? 'https://sosparasites.com' : 'https://sosparasites.fr';
}
function article_path(array $article, string $lang): string {
    return '/blog/' . $article['slugs'][$lang];
}
function service_path(array $service, string $lang): string {
    return '/' . $service['slugs'][$lang];
}
function legacy_article_slug(): mixed {
    $slug = $_GET['slug'] ?? '';
    // Before clean URLs, the bare endpoint displayed this article. Keep its
    // indexed URL working, independently of the current dataset order.
    if (is_string($slug) && trim($slug) === '') {
        return 'comment-se-debarrasser-des-punaises-de-lit';
    }
    return $slug;
}
function seo_equivalents(string $path): array {
    require_once __DIR__ . '/blog_data.php';
    require_once __DIR__ . '/services_data.php';
    foreach (export_blog_data() as $article) {
        $legacy = legacy_article_slug();
        if (in_array($path, [article_path($article, 'fr'), article_path($article, 'en')], true)
            || ($path === '/article.php' && is_string($legacy) && in_array($legacy, array_merge([$article['slug']], array_values($article['slugs'])), true))) {
            return ['fr' => article_path($article, 'fr'), 'en' => article_path($article, 'en')];
        }
    }
    foreach (get_services_data() as $service) {
        if (in_array($path, array_merge([service_path($service, 'fr'), service_path($service, 'en')], $service['aliases'] ?? []), true)) {
            return ['fr' => service_path($service, 'fr'), 'en' => service_path($service, 'en')];
        }
    }
    return ['fr' => $path, 'en' => $path];
}
function seo_not_found(): never {
    http_response_code(404);
    header('X-Robots-Tag: noindex');
    $english = seo_language() === 'en';
    echo '<!doctype html><html lang="' . ($english ? 'en' : 'fr') . '"><meta charset="utf-8"><title>404</title><h1>' . ($english ? 'Page not found' : 'Page introuvable') . '</h1><a href="/blog.php">Blog</a></html>';
    exit;
}
function seo_redirect(string $path, string $lang): never {
    header('Location: ' . seo_origin($lang) . $path, true, 301);
    exit;
}
