<?php

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/card.php';
require_once __DIR__ . '/includes/breadcrumbs.php';

redirectIfSeoDuplicateUrl();

// Track page visit
$visitorId = trackVisit('index.php');

$currentLang = getCurrentLanguage();
$images = getImages();
$totalProfiles = count($images);

// VIP ve diğerlerini ayır
$vipProfiles = array_filter($images, function($img) { return isset($img['vip']) ? $img['vip'] : false; });
$otherProfiles = array_filter($images, function($img) { return !(isset($img['vip']) ? $img['vip'] : false); });

$vipImages = array_slice(array_reverse($vipProfiles), 0, 5);
$otherImages = array_slice(array_reverse($otherProfiles), 0, 10);
$sidebarImages = array_slice(array_reverse($images), 0, 4);
$agencyNames = array('Elite Partner', 'Royal Agency', 'Premium Club', 'Lux Line');
$districts = array('Beşiktaş', 'Kadıköy', 'Şişli', 'Ataşehir', 'Bakırköy', 'Nişantaşı');
?>
<!DOCTYPE html>
<html lang="<?= $currentLang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="4mvGiSnYCuqSTqYBtH03XF7SN8h-DzGgprpRo0-O5cQ">
    <meta name="description" content="İstanbul Escort - <?= t('site_tagline') ?>. İstanbul'un en seçkin escort ilanları ve profilleri. Güvenilir, profesyonel ve doğrulanmış İstanbul escort hizmetleri. VIP escort ilanları, İstanbul escort bayan, escort kızlar, escort ilanları. En iyi İstanbul kızlar ve escort hizmetleri burada.">
    <meta name="keywords" content="istanbul escort, escort ilanları, istanbul kızlar, escort, istanbul escort bayan, vip escort, profesyonel escort, güvenilir escort, escort hizmetleri, escort katalog, istanbul, escort bayan, bayan escort, türkiye escort, escort kız, istanbul escort hizmetleri, vip escort ilanları, elite escort, premium escort">
    <meta name="author" content="<?= t('site_name') ?>">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <meta name="language" content="<?= $currentLang ?>">
    <meta name="revisit-after" content="1 days">
    
    <!-- Canonical & hreflang -->
    <link rel="canonical" href="<?= htmlspecialchars(getHomeCanonicalUrl()) ?>">
    <?php renderHomeHreflangTags(); ?>
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="İstanbul Escort | Escort İlanları | İstanbul Kızlar | <?= t('site_name') ?>">
    <meta property="og:description" content="<?= t('site_tagline') ?> - İstanbul escort ilanları, İstanbul kızlar ve profesyonel escort hizmetleri. En iyi VIP escort profilleri.">
    <meta property="og:url" content="<?= htmlspecialchars(getHomeCanonicalUrl()) ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= rtrim(SITE_BASE_URL, '/') ?>/assets/img/logo.svg">
    <meta property="og:locale" content="<?= $currentLang === 'tr' ? 'tr_TR' : ($currentLang === 'en' ? 'en_US' : 'ru_RU') ?>">
    <meta property="og:site_name" content="<?= t('site_name') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="İstanbul Escort | Escort İlanları | İstanbul Kızlar | <?= t('site_name') ?>">
    <meta name="twitter:description" content="<?= t('site_tagline') ?> - İstanbul escort ilanları, İstanbul kızlar ve profesyonel escort hizmetleri.">
    <meta name="twitter:image" content="<?= rtrim(SITE_BASE_URL, '/') ?>/assets/img/logo.svg">
    
    <title>İstanbul Escort Kızları | En İyi Escort İlanları ve VIP Escort Hizmetleri | <?= t('site_name') ?></title>
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon.svg">
    <link rel="apple-touch-icon" href="assets/img/logo-icon.svg">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Structured Data (Schema.org) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "<?= t('site_name') ?>",
        "alternateName": "İstanbul Escort",
        "url": "<?= getHomeCanonicalUrl() ?>",
        "description": "<?= t('site_tagline') ?> - İstanbul escort ilanları, İstanbul kızlar ve profesyonel escort hizmetleri",
        "inLanguage": "<?= $currentLang ?>",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "<?= rtrim(SITE_BASE_URL, '/') ?>/?q={search_term_string}",
            "query-input": "required name=search_term_string"
        },
        "publisher": {
            "@type": "Organization",
            "name": "<?= t('site_name') ?>",
            "url": "<?= getHomeCanonicalUrl() ?>",
            "logo": {
                "@type": "ImageObject",
                "url": "<?= rtrim(SITE_BASE_URL, '/') ?>/assets/img/logo.svg"
            }
        },
        "keywords": "istanbul escort, escort ilanları, istanbul kızlar, vip escort, escort hizmetleri"
    }
    </script>
    
    <!-- Local Business Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "<?= t('site_name') ?>",
        "description": "İstanbul escort ilanları, İstanbul kızlar ve profesyonel escort hizmetleri. En iyi escort ilanları ve VIP escort profilleri.",
        "url": "<?= getHomeCanonicalUrl() ?>",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "İstanbul",
            "addressCountry": "TR"
        },
        "areaServed": {
            "@type": "City",
            "name": "İstanbul"
        },
        "keywords": "istanbul escort, escort ilanları, istanbul kızlar, vip escort, escort hizmetleri, escort bayan"
    }
    </script>
    
    <!-- FAQ Schema Markup for Rich Snippets -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "İstanbul escort ilanları güvenilir mi?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Sitemizdeki tüm escort profilleri doğrulanmış ve güvenilir hizmet sağlayıcılardan oluşmaktadır."
                }
            },
            {
                "@type": "Question",
                "name": "VIP escort nedir?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "VIP escortlar, yüksek kaliteli hizmet sunan, profesyonel ve seçkin profillerdir."
                }
            },
            {
                "@type": "Question",
                "name": "Escort ile nasıl iletişime geçebilirim?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "İletişim bilgileri profil sayfalarında yer almaktadır. Telegram üzerinden güvenli iletişim sağlayabilirsiniz."
                }
            }
        ]
    }
    </script>
</head>
<body class="site-body">
    <!-- 18+ Age Verification Modal -->
    <div id="ageVerificationModal" class="age-verification-modal">
        <div class="age-verification-overlay"></div>
        <div class="age-verification-content">
            <div class="age-verification-icon">
                <span class="age-badge">18+</span>
            </div>
            <h1 class="age-verification-title">Yetişkin İçerik Uyarısı</h1>
            <p class="age-verification-text">
                Bu sitede yetişkinlere yönelik içerikler bulunmaktadır. 
                Siteye girmek için en az 18 yaşında olmanız ve yerel yasalara uygun olduğunuzu kabul etmeniz gerekmektedir.
            </p>
            <div class="age-verification-warning">
                ⚠️ Bu site sadece 18 yaş ve üzeri kişiler içindir.
            </div>
            <div class="age-verification-buttons">
                <button class="btn btn-verify-yes" id="verifyYes">
                    <span class="btn-icon">✓</span>
                    18 yaşından büyüğüm, siteye gir
                </button>
                <button class="btn btn-verify-no" id="verifyNo">
                    <span class="btn-icon">✕</span>
                    Çıkış yap
                </button>
            </div>
            <p class="age-verification-legal">
                Siteye girerek <a href="https://t.me/slaidcdjfudnsnd" target="_blank">Kullanım Şartları</a> ve 
                <a href="https://t.me/slaidcdjfudnsnd" target="_blank">Gizlilik Politikası</a>'nı kabul etmiş olursunuz.
            </p>
        </div>
    </div>

    <div id="siteContent">
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main class="page-main">
        <!-- Reklam Banner Marquee (Full Width) -->
        <a href="https://t.me/slaidcdjfudnsnd" target="_blank" class="ad-banner-link-full">
            <div class="ad-banner-marquee">
                <div class="ad-banner-marquee-track">
                    <img src="assets/images/banner1.png" alt="Banner 1" class="ad-banner-marquee-item">
                    <img src="assets/images/banner2.png" alt="Banner 2" class="ad-banner-marquee-item">
                    <img src="assets/images/banner1.png" alt="Banner 3" class="ad-banner-marquee-item">
                    <img src="assets/images/banner2.png" alt="Banner 4" class="ad-banner-marquee-item">
                    <img src="assets/images/banner1.png" alt="Banner 5" class="ad-banner-marquee-item">
                    <img src="assets/images/banner2.png" alt="Banner 6" class="ad-banner-marquee-item">
                    <img src="assets/images/banner1.png" alt="Banner 7" class="ad-banner-marquee-item">
                    <img src="assets/images/banner2.png" alt="Banner 8" class="ad-banner-marquee-item">
                    <img src="assets/images/banner1.png" alt="Banner 9" class="ad-banner-marquee-item">
                    <img src="assets/images/banner2.png" alt="Banner 10" class="ad-banner-marquee-item">
                    <img src="assets/images/banner1.png" alt="Banner 11" class="ad-banner-marquee-item">
                    <img src="assets/images/banner2.png" alt="Banner 12" class="ad-banner-marquee-item">
                </div>
            </div>
        </a>

        <div class="container page-layout">
            <div class="page-content">
                
                <!-- SEO Breadcrumbs -->
                <?php renderBreadcrumbs('Escort Kataloğu'); ?>
                
                <!-- SEO H1 Heading -->
                <h1 class="seo-heading">İstanbul Escort - <?= t('site_name') ?> | En İyi Escort İlanları, İstanbul Kızlar ve VIP Escort Hizmetleri</h1>

                <!-- SEO Content Section -->
                <div class="seo-content-section">
                    <p>
                        <strong>İstanbul escort ilanları</strong> platformumuzda en seçkin ve profesyonel <strong>İstanbul kızlar</strong> profillerini bulabilirsiniz. Güvenilir, doğrulanmış ve VIP escort hizmetleri sunan bayanların detaylı ilanları burada. İstanbul'un tüm ilçelerinden Beşiktaş, Kadıköy, Şişli, Nişantaşı gibi bölgelerden <strong>escort ilanları</strong> ve profilleri. Her profil detaylı olarak incelenmiş ve güvenilirliği doğrulanmıştır. En iyi İstanbul escort hizmetleri ve VIP escort profilleri için doğru adrestesiniz.
                    </p>
                </div>

                <section class="content-section" id="kategoriya">
                    <div class="section-bar">
                        <div class="section-bar-text vip-section">
                            <h2><?= t('vip_escorts_title') ?></h2>
                            <p><?= t('vip_escorts_subtitle') ?></p>
                        </div>
                        <span class="section-count vip-count"><?= count($vipImages) ?> <?= t('listings_count') ?></span>
                    </div>

                    <div class="escort-grid">
                        <?php foreach ($vipImages as $index => $img): ?>
                            <?php renderEscortCard($img, $index, false); ?>
                        <?php endforeach; ?>
                        
                        <!-- Reklam Banner Cards (5 copies) -->
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <a href="https://t.me/slaidcdjfudnsnd" target="_blank" class="escort-card ad-banner-card">
                                <div class="escort-card-media">
                                    <div class="ad-banner-overlay">
                                        <div class="ad-banner-content">
                                            <img src="assets/img/logo-icon.svg" alt="<?= t('site_name') ?>" class="ad-banner-logo">
                                            <div class="ad-banner-text">
                                                <span class="ad-banner-title">İletişime geçmek için</span>
                                                <span class="ad-banner-subtitle">Telegram'a yazın</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php endfor; ?>
                    </div>
                </section>

                <?php if (!empty($otherImages)): ?>
                    <section class="content-section" id="diger-kizlar">
                        <div class="section-bar">
                            <div class="section-bar-text">
                                <h2>İstanbul Escort İlanları</h2>
                                <p>İstanbul'un diğer seçkin escort profilleri</p>
                            </div>
                            <span class="section-count"><?= count($otherImages) ?> <?= t('listings_count') ?></span>
                        </div>

                        <div class="escort-grid escort-grid-8">
                            <?php foreach ($otherImages as $index => $img): ?>
                                <?php renderEscortCard($img, $index, false); ?>
                            <?php endforeach; ?>
                            
                            <!-- Reklam Banner Cards (20 copies) -->
                            <?php for ($i = 0; $i < 20; $i++): ?>
                                <a href="https://t.me/slaidcdjfudnsnd" target="_blank" class="escort-card ad-banner-card">
                                    <div class="escort-card-media">
                                        <div class="ad-banner-overlay">
                                            <div class="ad-banner-content">
                                                <img src="assets/img/logo-icon.svg" alt="<?= t('site_name') ?>" class="ad-banner-logo">
                                                <div class="ad-banner-text">
                                                    <span class="ad-banner-title">İletişime geçmek için</span>
                                                    <span class="ad-banner-subtitle">Telegram'a yazın</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            <?php endfor; ?>
                        </div>
                    </section>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('ageVerificationModal');
        const verifyYes = document.getElementById('verifyYes');
        const verifyNo = document.getElementById('verifyNo');
        
        // Check if user already verified
        const isVerified = localStorage.getItem('ageVerified');
        
        if (isVerified === 'true') {
            modal.style.display = 'none';
        } else {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        
        // Yes button - enter site
        verifyYes.addEventListener('click', function() {
            localStorage.setItem('ageVerified', 'true');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
        
        // No button - exit
        verifyNo.addEventListener('click', function() {
            window.location.href = 'https://www.google.com';
        });
    });
    </script>
</body>
</html>
