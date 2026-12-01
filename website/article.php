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
$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';

// Find article by slug
$article = null;
foreach ($allArticles as $art) {
    if ($art['slug'] === $slug) {
        $article = $art;
        break;
    }
}

// Fallback to first article if not found
if (!$article && !empty($allArticles)) {
    $article = $allArticles[0];
}

$titleText = $article['title'][$currentLang] ?? $article['title']['fr'];
$excerptText = $article['excerpt'][$currentLang] ?? $article['excerpt']['fr'];
$contentText = $article['content'][$currentLang] ?? $article['content']['fr'];

$pageTitle = htmlspecialchars($titleText) . " | SOS PARASITES";
$pageDesc = htmlspecialchars($excerptText);

require_once __DIR__ . '/includes/header.php';

// Canonical and Schema.org BlogPosting
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "https://";
$host = $_SERVER['HTTP_HOST'] ?? 'sosparasites.com';
$articleUrl = $protocol . $host . "/article.php?slug=" . urlencode($article['slug']);
?>

<!-- Schema.org BlogPosting JSON-LD for Google Search Crawlers -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "<?= $articleUrl ?>"
  },
  "headline": "<?= addslashes($titleText) ?>",
  "description": "<?= addslashes($excerptText) ?>",
  "image": "https://<?= $host ?><?= $article['image'] ?>",
  "author": {
    "@type": "Organization",
    "name": "SOS PARASITES",
    "url": "https://<?= $host ?>"
  },
  "publisher": {
    "@type": "Organization",
    "name": "SOS PARASITES",
    "logo": {
      "@type": "ImageObject",
      "url": "https://<?= $host ?>/imgs/bugs.png"
    }
  },
  "datePublished": "<?= $article['date'] ?>",
  "dateModified": "<?= $article['date'] ?>"
}
</script>

<div class="bg-slate-900 text-white py-12 px-4">
    <div class="max-w-4xl mx-auto space-y-4">
        <div class="flex items-center gap-2 text-xs text-slate-400">
            <a href="/" class="hover:text-white transition">Accueil</a>
            <span>/</span>
            <a href="/blog.php" class="hover:text-white transition">Blog</a>
            <span>/</span>
            <span class="text-slate-200 uppercase font-bold"><?= htmlspecialchars($article['pest_id']) ?></span>
        </div>

        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold leading-tight text-white">
            <?= htmlspecialchars($titleText) ?>
        </h1>

        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-400 pt-2 border-t border-slate-800">
            <span class="flex items-center gap-1.5"><i data-lucide="user" class="w-4 h-4 text-red-500"></i> Équipe SOS PARASITES</span>
            <span>•</span>
            <span class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-4 h-4 text-red-500"></i> <?= date('d/m/Y', strtotime($article['date'])) ?></span>
            <span>•</span>
            <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-4 h-4 text-red-500"></i> Temps de lecture : <?= $article['read_time'] ?></span>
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
            <a href="#contact" class="bg-slate-900 text-white font-semibold px-4 py-2 rounded-xl text-xs hover:bg-slate-800 transition">
                <?= ($currentLang === 'en') ? 'Request quote' : 'Demander un devis' ?>
            </a>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
