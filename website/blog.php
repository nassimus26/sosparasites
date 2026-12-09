<?php
/**
 * SOS PARASITES - Blog Index Page (PHP 8)
 * Displays 20+ SEO articles filterable by pest category
 */

declare(strict_types=1);

require_once __DIR__ . '/protected/config.php';
require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/includes/blog_data.php';

$allArticles = export_blog_data();

// Filter by pest_id if requested
$selectedPest = isset($_GET['pest']) ? trim((string)$_GET['pest']) : '';
if (!empty($selectedPest)) {
    $articles = array_filter($allArticles, fn($a) => $a['pest_id'] === $selectedPest);
} else {
    $articles = $allArticles;
}

$pageTitle = ($currentLang === 'en')
    ? "Pest Control Blog & Guides | SOS PARASITES"
    : "Blog Anti-Nuisibles & Guides d'Éradication | SOS PARASITES";
$pageDesc = ($currentLang === 'en')
    ? "Discover expert advice, guides, and professional solutions to eradicate bed bugs, roaches, rodents, wasps, and other pests."
    : "Découvrez nos guides d'experts, conseils de prévention et solutions professionnelles pour éliminer punaises de lit, cafards, rongeurs et guêpes.";

require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-slate-900 text-white py-12 px-4 text-center">
    <div class="max-w-4xl mx-auto space-y-4">
        <span class="bg-red-600 text-white text-xs font-bold uppercase px-3.5 py-1.5 rounded-full inline-block">
            <?= ($currentLang === 'en') ? 'Blog & Expert Advice' : 'Blog & Conseils d\'Experts' ?>
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold">
            <?= ($currentLang === 'en') ? 'Pest Control Guides & Solutions' : 'Guides & Solutions Anti-Nuisibles' ?>
        </h1>
        <p class="text-slate-300 text-base sm:text-lg">
            <?= ($currentLang === 'en')
                ? 'Comprehensive guides to recognize, prevent, and eliminate household pests effectively.'
                : 'Des articles détaillés pour reconnaître, prévenir et traiter efficacement toutes les infestations.' ?>
        </p>
    </div>
</div>

<section class="py-16 bg-slate-50 border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Pest Filters -->
        <div class="flex flex-wrap justify-center gap-2 mb-12">
            <a href="/blog.php" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition <?= empty($selectedPest) ? 'bg-red-600 text-white shadow-md' : 'bg-white text-gray-700 border hover:bg-gray-100' ?>">
                <?= ($currentLang === 'en') ? 'All Articles (20)' : 'Tous les articles (20)' ?>
            </a>
            <?php
            $pestNames = [
                'punaises-de-lit' => 'Punaises de lit',
                'cafards-blattes' => 'Cafards & Blattes',
                'souris-rats' => 'Souris & Rats',
                'fourmis' => 'Fourmis',
                'guepes-frelons' => 'Guêpes & Frelons',
                'puces' => 'Puces',
                'mouches-moucherons' => 'Mouches',
                'mites' => 'Mites',
                'araignees' => 'Araignées',
                'moustiques' => 'Moustiques'
            ];
            foreach ($pestNames as $pId => $pName):
            ?>
            <a href="/blog.php?pest=<?= $pId ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition <?= $selectedPest === $pId ? 'bg-red-600 text-white shadow-md' : 'bg-white text-gray-700 border hover:bg-gray-100' ?>">
                <?= $pName ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Articles Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($articles as $art): ?>
                <article class="bg-white border border-gray-200 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="bg-slate-900 p-6 flex items-center justify-between border-b border-gray-100">
                            <span class="bg-red-600 text-white text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md">
                                <?= htmlspecialchars($art['pest_id']) ?>
                            </span>
                            <span class="text-xs text-slate-400 font-mono flex items-center gap-1">
                                <i data-lucide="clock" class="w-3.5 h-3.5"></i> <?= $art['read_time'] ?>
                            </span>
                        </div>

                        <div class="p-6">
                            <h2 class="text-xl font-bold text-gray-900 group-hover:text-red-600 transition mb-3 leading-snug">
                                <a href="<?= article_path($art, $currentLang) ?>">
                                    <?= htmlspecialchars($art['title'][$currentLang] ?? $art['title']['fr']) ?>
                                </a>
                            </h2>

                            <p class="text-sm text-gray-600 leading-relaxed mb-4">
                                <?= htmlspecialchars($art['excerpt'][$currentLang] ?? $art['excerpt']['fr']) ?>
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0 flex items-center justify-between border-t border-gray-100 mt-4 text-xs">
                        <span class="text-gray-400"><?= date('d/m/Y', strtotime($art['date'])) ?></span>
                        <a href="<?= article_path($art, $currentLang) ?>" class="font-bold text-red-600 hover:text-red-700 transition flex items-center gap-1">
                            <?= ($currentLang === 'en') ? 'Read guide' : 'Lire le guide' ?>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Bottom Emergency Callout -->
        <div class="mt-16 bg-slate-900 text-white rounded-3xl p-8 sm:p-10 text-center shadow-xl border border-slate-800">
            <h3 class="text-2xl font-bold text-white mb-2">
                <?= ($currentLang === 'en') ? 'Facing an urgent pest invasion?' : 'Une infestation urgente chez vous ?' ?>
            </h3>
            <p class="text-slate-300 text-sm mb-6 max-w-xl mx-auto">
                <?= ($currentLang === 'en')
                    ? 'Our certified technicians intervene within 1 hour 24/7 across Île-de-France, Marseille, and Lyon.'
                    : 'Nos techniciens certifiés interviennent sous 1h 24/7 sur Paris, Île-de-France, Marseille et Lyon.' ?>
            </p>
            <a href="<?= PHONE_TEL ?>" class="inline-flex items-center gap-3 bg-red-600 hover:bg-red-700 text-white font-extrabold px-8 py-4 rounded-2xl shadow-lg transition text-lg">
                <i data-lucide="phone" class="w-5 h-5"></i>
                <?= PHONE_DISPLAY ?>
            </a>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
