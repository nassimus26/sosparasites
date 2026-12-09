<?php
/**
 * SOS PARASITES - Article Detail Page (PHP 8)
 * Full 6+ paragraph SEO guide with Schema.org BlogPosting JSON-LD
 */

declare(strict_types=1);

require_once __DIR__ . '/protected/config.php';
require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/includes/blog_data.php';

$allArticles = export_blog_data();
$requestPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$slug = $requestPath === '/article.php' ? ($_GET['slug'] ?? '') : basename(rtrim($requestPath, '/'));
$article = null;
foreach ($allArticles as $candidate) {
    if (is_string($slug) && in_array($slug, array_merge([$candidate['slug']], array_values($candidate['slugs'])), true)) {
        $article = $candidate;
        break;
    }
}
if (!$article) seo_not_found();
if ($requestPath !== article_path($article, $currentLang)) {
    seo_redirect(article_path($article, $currentLang), $currentLang);
}
$alternatePaths = ['fr' => article_path($article, 'fr'), 'en' => article_path($article, 'en')];
$articleUrl = seo_origin($currentLang) . article_path($article, $currentLang);
$canonicalUrl = $articleUrl;

$titleText = $article['title'][$currentLang] ?? $article['title']['fr'];
$excerptText = $article['excerpt'][$currentLang] ?? $article['excerpt']['fr'];
$contentText = $article['content'][$currentLang] ?? $article['content']['fr'];

$pageTitle = htmlspecialchars($titleText) . " | SOS PARASITES";
$pageDesc = htmlspecialchars($excerptText);

require_once __DIR__ . '/includes/header.php';

?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'BlogPosting',
    'mainEntityOfPage' => $articleUrl, 'headline' => $titleText,
    'description' => $excerptText, 'inLanguage' => $currentLang,
    'image' => seo_origin($currentLang) . $article['image'],
    'author' => ['@type' => 'Organization', 'name' => 'SOS PARASITES'],
    'publisher' => ['@type' => 'Organization', 'name' => 'SOS PARASITES'],
    'datePublished' => $article['date'], 'dateModified' => $article['date']
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>

<div class="bg-slate-900 text-white py-12 px-4">
    <div class="max-w-4xl mx-auto space-y-4">
        <div class="flex items-center gap-2 text-xs text-slate-400">
            <a href="/" class="hover:text-white transition"> <?= __('nav_home') ?></a>
            <span>/</span>
            <a href="/blog.php" class="hover:text-white transition">Blog</a>
            <span>/</span>
            <span class="text-slate-200 uppercase font-bold"><?= htmlspecialchars($article['pest_id']) ?></span>
        </div>

        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold leading-tight text-white">
            <?= htmlspecialchars($titleText) ?>
        </h1>

        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-400 pt-2 border-t border-slate-800">
            <span class="flex items-center gap-1.5"><i data-lucide="user" class="w-4 h-4 text-red-500"></i> <?= $currentLang === 'en' ? 'SOS PARASITES Team' : 'Équipe SOS PARASITES' ?></span>
            <span>•</span>
            <span class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-4 h-4 text-red-500"></i> <?= date('d/m/Y', strtotime($article['date'])) ?></span>
            <span>•</span>
            <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-4 h-4 text-red-500"></i> <?= $currentLang === 'en' ? 'Reading time:' : 'Temps de lecture :' ?> <?= $article['read_time'] ?></span>
        </div>
    </div>
</div>

<div class="py-16 bg-white text-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Main Article Content Body -->
        <article class="prose prose-lg max-w-none text-gray-800 space-y-6 leading-relaxed">

            <div class="bg-slate-50 border-l-4 border-red-600 p-6 rounded-r-2xl mb-8">
                <p class="text-base font-medium text-gray-700 italic">
                    "<?= htmlspecialchars($excerptText) ?>"
                </p>
            </div>

            <!-- Full Article Content -->
            <?= $contentText ?>

        </article>

        <?php $relatedPest = $article['pest_id']; $excludeArticle = $article['slug']; require __DIR__ . '/includes/related.php'; ?>
        <!-- Emergency Phone CTA Banner inside Article -->
        <div class="my-12 bg-gradient-to-br from-red-600 via-red-700 to-red-800 text-white rounded-3xl p-8 shadow-xl text-center space-y-4">
            <h3 class="text-2xl font-black">
                <?= ($currentLang === 'en') ? 'Need immediate professional help?' : 'Besoin d\'une intervention professionnelle immédiate ?' ?>
            </h3>
            <p class="text-red-100 text-sm max-w-xl mx-auto">
                <?= ($currentLang === 'en')
                    ? 'Our certified technicians provide 24/7 rapid eradication across Paris, Île-de-France, Marseille, and Lyon.'
                    : 'Nos techniciens agréés Certibiocide interviennent sous 1h 7j/7 pour éliminer définitivement vos nuisibles.' ?>
            </p>
            <div class="pt-2">
                <a href="<?= PHONE_TEL ?>" class="inline-flex items-center gap-3 bg-white text-red-700 hover:bg-slate-100 font-extrabold px-8 py-4 rounded-2xl shadow-lg transition text-xl">
                    <i data-lucide="phone" class="w-6 h-6 fill-current"></i>
                    <?= PHONE_DISPLAY ?>
                </a>
            </div>
        </div>

        <!-- Back to Blog Link -->
        <div class="pt-6 border-t border-gray-200 flex justify-between items-center text-sm">
            <a href="/blog.php" class="inline-flex items-center gap-2 text-red-600 font-bold hover:underline">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <?= ($currentLang === 'en') ? 'Back to all articles' : 'Retour à la liste des articles' ?>
            </a>
            <a href="/#contact" class="bg-slate-900 text-white font-semibold px-4 py-2 rounded-xl text-xs hover:bg-slate-800 transition">
                <?= ($currentLang === 'en') ? 'Request quote' : 'Demander un devis' ?>
            </a>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
