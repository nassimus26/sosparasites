<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/blog_data.php';
require_once __DIR__ . '/includes/services_data.php';
header('Content-Type: application/xml; charset=utf-8');
$lang = seo_language();
$entries = [];
foreach (['/', '/blog.php', '/tarifs.php', '/zones.php', '/nous-rejoindre.php', '/devis.php', '/mentions-legales.php'] as $path) {
    $entries[] = ['fr' => $path, 'en' => $path];
}
foreach (export_blog_data() as $article) {
    $entries[] = ['fr' => article_path($article, 'fr'), 'en' => article_path($article, 'en'), 'date' => $article['date']];
}
foreach (get_services_data() as $service) {
    $entries[] = ['fr' => service_path($service, 'fr'), 'en' => service_path($service, 'en')];
}
$xml = fn(string $text): string => htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($entries as $entry): ?>
  <url>
    <loc><?= $xml(seo_origin($lang) . $entry[$lang]) ?></loc>
<?php if (isset($entry['date'])): ?>
    <lastmod><?= $xml($entry['date']) ?></lastmod>
<?php endif; ?>
<?php foreach (['fr', 'en', 'x-default'] as $alternate): $target = $alternate === 'x-default' ? 'fr' : $alternate; ?>
    <xhtml:link rel="alternate" hreflang="<?= $alternate ?>" href="<?= $xml(seo_origin($target) . $entry[$target]) ?>" />
<?php endforeach; ?>
  </url>
<?php endforeach; ?>
</urlset>
