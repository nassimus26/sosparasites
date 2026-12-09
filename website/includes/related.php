<?php
require_once __DIR__ . '/services_data.php';
require_once __DIR__ . '/blog_data.php';
?>
<nav class="my-8 p-6 bg-slate-50 rounded-xl space-y-3" aria-label="<?= $currentLang === 'en' ? 'Related pages' : 'Pages complémentaires' ?>">
    <h2 class="text-xl font-bold"><?= $currentLang === 'en' ? 'Services and practical guides' : 'Interventions et guides pratiques' ?></h2>
    <ul class="space-y-2">
        <?php foreach (get_services_data() as $relatedService): if ($relatedService['pest_id'] !== $relatedPest || (isset($service) && $service === $relatedService)) continue; ?>
        <li><a class="text-red-700 hover:underline" href="<?= service_path($relatedService, $currentLang) ?>">SOS <?= htmlspecialchars($relatedService['name'][$currentLang]) ?></a></li>
        <?php endforeach; ?>
        <?php foreach (export_blog_data() as $relatedArticle): if ($relatedArticle['pest_id'] !== $relatedPest || $relatedArticle['slug'] === ($excludeArticle ?? null)) continue; ?>
        <li><a class="text-red-700 hover:underline" href="<?= article_path($relatedArticle, $currentLang) ?>"><?= htmlspecialchars($relatedArticle['title'][$currentLang]) ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>
