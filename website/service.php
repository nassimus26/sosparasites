<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/includes/services_data.php';
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$service = null;
foreach (get_services_data() as $candidate) {
    if (in_array(rtrim($path, '/'), array_merge([service_path($candidate, 'fr'), service_path($candidate, 'en')], $candidate['aliases'] ?? []), true)) {
        $service = $candidate;
        break;
    }
}
if (!$service) seo_not_found();
if ($path !== service_path($service, $currentLang)) seo_redirect(service_path($service, $currentLang), $currentLang);
$en = $currentLang === 'en';
$name = $service['name'][$currentLang];
$title = 'SOS ' . $name . ($en ? ': professional pest control' : ' : intervention et traitement professionnel');
$pageTitle = htmlspecialchars($title . ' | SOS PARASITES', ENT_QUOTES, 'UTF-8');
$pageDesc = htmlspecialchars(($en ? 'Request an assessment for ' : 'Demandez un diagnostic : SOS ') . $name . ($en ? '. Pest control in Paris, Île-de-France, Marseille and Lyon. Treatment and tailored quote.' : '. Intervention à Paris, en Île-de-France, à Marseille et à Lyon. Traitement et devis personnalisé.'), ENT_QUOTES, 'UTF-8');
$alternatePaths = ['fr' => service_path($service, 'fr'), 'en' => service_path($service, 'en')];
$canonicalUrl = seo_origin($currentLang) . service_path($service, $currentLang);
require __DIR__ . '/includes/header.php';
?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'Service', 'name' => $title,
    'url' => $canonicalUrl, 'description' => $service['intro'][$currentLang],
    'serviceType' => $en ? 'Pest control' : 'Lutte contre les nuisibles',
    'provider' => ['@type' => 'Organization', 'name' => 'SOS PARASITES', 'url' => seo_origin($currentLang)],
    'areaServed' => ['Paris', 'Île-de-France', 'Marseille', 'Lyon']
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<main>
    <section class="bg-slate-900 text-white py-16 px-4">
        <div class="max-w-4xl mx-auto space-y-6">
            <a href="/" class="text-slate-300 hover:underline"><?= __('nav_home') ?></a>
            <h1 class="text-3xl sm:text-5xl font-extrabold"><?= htmlspecialchars($title) ?></h1>
            <p class="text-lg text-slate-200"><?= htmlspecialchars($service['intro'][$currentLang]) ?></p>
            <div class="flex flex-wrap gap-4">
                <a class="bg-red-600 px-6 py-3 rounded-xl font-bold" href="<?= PHONE_TEL ?>"><?= __('call_btn_text') ?> <?= PHONE_DISPLAY ?></a>
                <a class="bg-white text-slate-900 px-6 py-3 rounded-xl font-bold" href="/#contact"><?= __('request_quote') ?></a>
            </div>
        </div>
    </section>
    <div class="max-w-4xl mx-auto px-4 py-12 space-y-10">
        <section class="space-y-4">
            <h2 class="text-2xl font-bold"><?= $en ? 'Assessment and treatment' : 'Diagnostic et traitement' ?></h2>
            <p><?= htmlspecialchars($service['method'][$currentLang]) ?></p>
        </section>
        <section class="space-y-4">
            <h2 class="text-2xl font-bold"><?= $en ? 'How much does treatment cost?' : 'Quel est le prix de l’intervention ?' ?></h2>
            <p><?= $en ? 'The quote depends on the affected area, access, extent of activity and number of visits. Describe your situation so we can clarify the proposed work and its cost before booking.' : 'Le devis dépend de la surface concernée, de l’accès, de l’étendue de l’infestation et du nombre de passages. Décrivez votre situation pour connaître le périmètre et le coût proposés avant de convenir d’une intervention.' ?></p>
            <a href="/tarifs.php" class="text-red-700 underline"><?= __('nav_tarifs') ?></a>
        </section>
        <section class="space-y-4">
            <h2 class="text-2xl font-bold"><?= $en ? 'Coverage and availability' : 'Zones et disponibilités' ?></h2>
            <p><?= $en ? 'Contact SOS PARASITES for Paris, Île-de-France, Marseille and Lyon. Give your postcode and the nature of the problem: availability and arrival time are confirmed when you contact us.' : 'Contactez SOS PARASITES pour Paris, l’Île-de-France, Marseille et Lyon. Communiquez votre code postal et la nature du problème : les disponibilités et le délai sont confirmés lors de votre prise de contact.' ?></p>
            <a href="/zones.php" class="text-red-700 underline"><?= __('nav_zones') ?></a>
        </section>
        <?php $relatedPest = $service['pest_id']; require __DIR__ . '/includes/related.php'; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
