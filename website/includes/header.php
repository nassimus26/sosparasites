<?php
/**
 * Header Template - SOS PARASITES (PHP 8)
 */
declare(strict_types=1);
require_once __DIR__ . '/../protected/config.php';
require_once __DIR__ . '/lang.php';
?>
<!DOCTYPE html>
<html lang="<?= $currentLang ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'SOS PARASITES : SOS Nuisibles & Urgence SOS Punaise de Lit 24/7' ?></title>
    <meta name="description" content="<?= $pageDesc ?? __('hero_desc') ?>">
    <meta name="keywords" content="sos nuisibles, sos nuisible, sos punaise, sos punaises, sos punaises de lit, sos dératisation, sos désinsectisation, punaises de lit, punese de lit, punaises de lit spécialiste, traitement punaises de lit, extermination cafards, sos rats souris, destruction nids de guêpes, puces, moustiques, entreprise anti nuisible, société désinsectisation, dératisation, désinfection, devis gratuit, intervention urgente 24/7, sos parasites">
    <meta name="author" content="SOS PARASITES">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <?php
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "https://";
    $host = $currentLang === 'en' ? 'sosparasites.com' : 'sosparasites.fr';
    $uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $alternatePaths = $alternatePaths ?? seo_equivalents($uri);
    $canonicalUrl = $canonicalUrl ?? seo_origin($currentLang) . $alternatePaths[$currentLang];
    ?>
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Cross-Domain Hreflang Tags -->
    <link rel="alternate" hreflang="fr" href="<?= htmlspecialchars(seo_origin('fr') . $alternatePaths['fr'], ENT_QUOTES, 'UTF-8') ?>">
    <link rel="alternate" hreflang="en" href="<?= htmlspecialchars(seo_origin('en') . $alternatePaths['en'], ENT_QUOTES, 'UTF-8') ?>">
    <link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars(seo_origin('fr') . $alternatePaths['fr'], ENT_QUOTES, 'UTF-8') ?>">

    <!-- Open Graph & Social Cards SEO -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title" content="<?= $pageTitle ?? 'SOS PARASITES : SOS Nuisibles & Urgence SOS Punaise de Lit 24/7' ?>">
    <meta property="og:description" content="<?= $pageDesc ?? __('hero_desc') ?>">
    <meta property="og:image" content="<?= $protocol . $host ?>/imgs/bugs.png">
    <meta property="og:locale" content="<?= $currentLang === 'en' ? 'en_US' : 'fr_FR' ?>">
    <meta property="og:site_name" content="SOS PARASITES">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $pageTitle ?? 'SOS PARASITES : SOS Nuisibles & Urgence SOS Punaise de Lit 24/7' ?>">
    <meta name="twitter:description" content="<?= $pageDesc ?? __('hero_desc') ?>">
    <meta name="twitter:image" content="<?= $protocol . $host ?>/imgs/bugs.png">

    <!-- Favicon and App Icons -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="shortcut icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon.png">
    <link rel="icon" type="image/png" href="/imgs/bugs.png">
    <link rel="apple-touch-icon" href="/imgs/bugs.png">

    <!-- Preconnect hints for performance -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://unpkg.com">
    <link rel="preconnect" href="https://www.googletagmanager.com">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-VRWHY74XPB"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-VRWHY74XPB');
    </script>

    <!-- Google reCAPTCHA v2 API -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        red: {
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d',
                            950: '#450a0a',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 12px rgba(220, 38, 38, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
        }
        .animate-pulse-call { animation: pulse-ring 2s infinite; }
    </style>

    <!-- Structured Data (JSON-LD) for Google Sitelinks & SEO -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": ["LocalBusiness", "EmergencyService"],
      "name": "SOS PARASITES",
      "alternateName": ["SOS Nuisibles", "SOS Punaise de Lit", "SOS Dératisation", "SOS Désinsectisation"],
      "description": "Service d'urgence SOS Nuisibles & SOS Punaise de Lit. Traitement et extermination de punaises de lit, cafards, rats, souris et guêpes.",
      "telephone": "+33771502678",
      "email": "contact@sosparasites.fr",
      "url": "https://<?= $host ?>",
      "areaServed": ["Paris", "Île-de-France", "Marseille", "Lyon"],
      "serviceType": ["Dératisation", "Désinsectisation", "Traitement Punaises de Lit", "Destruction Nids de Guêpes"],
      "priceRange": "Sur Devis",
      "openingHours": "Mo-Su 00:00-24:00"
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ItemList",
      "itemListElement": [
        {
          "@type": "SiteNavigationElement",
          "position": 1,
          "name": "Contact & Devis",
          "url": "https://<?= $host ?>/#contact"
        },
        {
          "@type": "SiteNavigationElement",
          "position": 2,
          "name": "Tarifs",
          "url": "https://<?= $host ?>/tarifs.php"
        },
        {
          "@type": "SiteNavigationElement",
          "position": 3,
          "name": "Zones d'Intervention",
          "url": "https://<?= $host ?>/zones.php"
        },
        {
          "@type": "SiteNavigationElement",
          "position": 4,
          "name": "Blog",
          "url": "https://<?= $host ?>/blog.php"
        },
        {
          "@type": "SiteNavigationElement",
          "position": 5,
          "name": "Partenaires",
          "url": "https://<?= $host ?>/nous-rejoindre.php"
        }
      ]
    }
    </script>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased">

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="/" class="flex items-center gap-2.5 group">
                    <div class="bg-gradient-to-br from-red-600 to-red-800 text-white p-2.5 rounded-xl shadow-md">
                        <i data-lucide="shield" class="w-7 h-7"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl sm:text-2xl font-black tracking-tight text-gray-900 leading-none flex items-baseline">
                            SOS<span class="text-red-600">PARASITES</span><span class="text-sm sm:text-base font-extrabold text-red-600 ml-1">.com</span>
                        </span>
                        <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider mt-0.5">
                            Anti-Nuisibles IDF, Marseille & Lyon
                        </span>
                    </div>
                </a>

                <?php
                $currentUri = $_SERVER['REQUEST_URI'] ?? '/';
                $isPartenairesActive = str_contains($currentUri, 'nous-rejoindre');
                $isTarifsActive = str_contains($currentUri, 'tarifs');
                $isZonesActive = str_contains($currentUri, 'zones');
                $isBlogActive = str_contains($currentUri, 'blog') || str_contains($currentUri, 'article');
                ?>
                <nav class="hidden xl:flex items-center gap-5 text-xs font-semibold text-gray-700">
                    <a href="/" class="hover:text-red-600 transition"><?= __('nav_home') ?></a>
                    <a href="/#nuisibles" class="hover:text-red-600 transition"><?= __('nav_pests') ?></a>
                    <a href="/tarifs.php" class="hover:text-red-600 transition <?= $isTarifsActive ? 'text-red-600 font-bold' : '' ?>"><?= __('nav_tarifs') ?></a>
                    <a href="/zones.php" class="hover:text-red-600 transition <?= $isZonesActive ? 'text-red-600 font-bold' : '' ?>"><?= __('nav_zones') ?></a>
                    <a href="/blog.php" class="hover:text-red-600 transition <?= $isBlogActive ? 'text-red-600 font-bold' : '' ?>"><?= __('nav_blog') ?></a>
                    <a href="/nous-rejoindre.php" class="transition <?= $isPartenairesActive ? 'bg-sky-600 text-white px-2.5 py-1 rounded-lg font-bold shadow-sm' : 'text-sky-700 hover:text-sky-600 font-bold' ?>"><?= __('nav_partners') ?></a>
                    <a href="/#processus" class="hover:text-red-600 transition"><?= __('nav_process') ?></a>
                    <a href="/#contact" class="hover:text-red-600 transition"><?= __('nav_contact') ?></a>
                </nav>

                <div class="hidden sm:flex items-center gap-3">
                    <!-- Language Switcher -->
                    <div class="flex items-center gap-1.5 bg-gray-100 px-3 py-1.5 rounded-xl text-xs font-bold text-gray-700 border border-gray-200 shadow-sm">
                        <a href="<?= htmlspecialchars(seo_origin('fr') . $alternatePaths['fr'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $currentLang === 'fr' ? 'text-red-600 underline font-black' : 'text-gray-500 hover:text-gray-900' ?>">FR</a>
                        <span>|</span>
                        <a href="<?= htmlspecialchars(seo_origin('en') . $alternatePaths['en'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $currentLang === 'en' ? 'text-red-600 underline font-black' : 'text-gray-500 hover:text-gray-900' ?>">EN</a>
                    </div>
                </div>

                <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="xl:hidden p-2 rounded-lg text-gray-700 hover:bg-gray-100 focus:outline-none">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden xl:hidden bg-white border-b border-gray-200 px-4 pt-2 pb-6 space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                <span class="text-xs font-bold text-gray-500 uppercase">Langue / Language :</span>
                <div class="flex items-center gap-2 font-bold text-sm">
                    <a href="<?= htmlspecialchars(seo_origin('fr') . $alternatePaths['fr'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $currentLang === 'fr' ? 'text-red-600 underline' : 'text-gray-600' ?>">Français</a>
                    <span>|</span>
                    <a href="<?= htmlspecialchars(seo_origin('en') . $alternatePaths['en'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $currentLang === 'en' ? 'text-red-600 underline' : 'text-gray-600' ?>">English</a>
                </div>
            </div>
            <a href="/" class="block py-2 text-base font-semibold text-gray-800 hover:text-red-600"><?= __('nav_home') ?></a>
            <a href="/#nuisibles" class="block py-2 text-base font-semibold text-gray-800 hover:text-red-600"><?= __('nav_pests') ?></a>
            <a href="/tarifs.php" class="block py-2 text-base font-semibold text-gray-800 hover:text-red-600"><?= __('nav_tarifs') ?></a>
            <a href="/zones.php" class="block py-2 text-base font-semibold text-gray-800 hover:text-red-600"><?= __('nav_zones') ?></a>
            <a href="/blog.php" class="block py-2 text-base font-semibold text-gray-800 hover:text-red-600"><?= __('nav_blog') ?></a>
            <a href="/nous-rejoindre.php" class="block py-2 text-base font-semibold text-sky-700 hover:text-sky-800 font-bold"><?= __('nav_partners') ?></a>
            <a href="/#contact" class="block py-2 text-base font-semibold text-gray-800 hover:text-red-600"><?= __('nav_contact') ?></a>
        </div>
    </header>
    <main class="flex-grow">
