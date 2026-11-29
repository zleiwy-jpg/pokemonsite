<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/card.php';

redirectIfSeoDuplicateUrl();

// Track page visit
$visitorId = trackVisit('profile.php?id=' . (isset($_GET['id']) ? $_GET['id'] : ''));

$currentLang = getCurrentLanguage();
$id = trim(isset($_GET['id']) ? $_GET['id'] : '');
$image = $id !== '' ? getImageById($id) : null;

if (!$image) {
    http_response_code(404);
} else {
    // Increment click count
    incrementClickCount($id);
}

$title = $image ? ($image['title'] ?: 'İsimsiz') : t('profile_not_found');
$meta = $image ? escortCardMeta($image) : array();
$allImages = getImages();
$relatedImages = array_values(array_filter($allImages, function($img) { return (isset($img['id']) ? $img['id'] : '') !== $id; }));
$relatedImages = array_slice($relatedImages, 0, 4);
$profileImages = isset($image['images']) ? $image['images'] : ($image ? array($image['filename']) : array());
$isVip = isset($meta['vip']) ? $meta['vip'] : !empty($image['premium']);
$contactPhone = $image ? getProfilePhone($image) : '';
$telLink = $contactPhone !== '' ? 'tel:+' . $contactPhone : '';
$whatsappLink = $contactPhone !== '' ? 'https://wa.me/' . $contactPhone : '';
?>
<!DOCTYPE html>
<html lang="<?= $currentLang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="4mvGiSnYCuqSTqYBtH03XF7SN8h-DzGgprpRo0-O5cQ">
    <meta name="description" content="<?= htmlspecialchars($title) ?> - <?= t('site_tagline') ?>. <?= isset($image['description']) ? htmlspecialchars(substr($image['description'], 0, 160)) : 'Profesyonel escort hizmetleri' ?>. İstanbul escort ilanları ve İstanbul kızlar. VIP escort profilleri.">
    <meta name="keywords" content="<?= htmlspecialchars($title) ?> escort, istanbul escort, escort ilanları, istanbul kızlar, vip escort, <?= isset($image['district']) ? htmlspecialchars($image['district']) . ' escort' : '' ?>, escort hizmetleri">
    <meta name="author" content="<?= t('site_name') ?>">
    <meta name="robots" content="<?= $image ? 'index, follow' : 'noindex, follow' ?>">
    <meta name="googlebot" content="<?= $image ? 'index, follow' : 'noindex, follow' ?>">
    <meta name="language" content="<?= $currentLang ?>">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?= htmlspecialchars(getProfileCanonicalUrl($id)) ?>">
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?= htmlspecialchars($title) ?> - İstanbul Escort | <?= t('site_name') ?>">
    <meta property="og:description" content="<?= isset($image['description']) ? htmlspecialchars(substr($image['description'], 0, 160)) : 'Profesyonel escort hizmetleri' ?>. İstanbul escort ilanları ve İstanbul kızlar.">
    <meta property="og:url" content="<?= htmlspecialchars(getProfileCanonicalUrl($id)) ?>">
    <meta property="og:type" content="profile">
    <meta property="og:image" content="https://www.istanbulesscort.com/uploads/<?= htmlspecialchars($image['filename']) ?>">
    <meta property="og:locale" content="<?= $currentLang === 'tr' ? 'tr_TR' : ($currentLang === 'en' ? 'en_US' : 'ru_RU') ?>">
    
    <!-- Twitter Card Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($title) ?> — <?= t('site_name') ?>">
    <meta name="twitter:description" content="<?= isset($image['description']) ? htmlspecialchars(substr($image['description'], 0, 160)) : 'Profesyonel escort hizmetleri' ?>">
    <meta name="twitter:image" content="https://www.istanbulesscort.com/uploads/<?= htmlspecialchars($image['filename']) ?>">
    
    <title><?= htmlspecialchars($title) ?> — <?= t('site_name') ?></title>
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-icon.svg">
    <link rel="apple-touch-icon" href="assets/img/logo-icon.svg">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Structured Data (Schema.org) for Profile -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Person",
        "name": "<?= htmlspecialchars($title) ?>",
        "description": "<?= isset($image['description']) ? htmlspecialchars(substr($image['description'], 0, 500)) : '' ?>",
        "image": "https://www.istanbulesscort.com/uploads/<?= htmlspecialchars($image['filename']) ?>",
        "url": "<?= htmlspecialchars(getProfileCanonicalUrl($id)) ?>"
    }
    </script>
</head>
<body class="site-body profile-body">
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main class="page-main">
        <?php if (!$image): ?>
            <div class="container">
                <section class="profile-empty">
                    <div>
                        <h1><?= t('profile_not_found') ?></h1>
                        <p><?= t('profile_not_found_desc') ?></p>
                        <a href="/" class="btn btn-gold"><?= t('back_to_home') ?></a>
                    </div>
                </section>
            </div>
        <?php else: ?>
            <div class="container page-layout page-layout-profile">
                <div class="profile-detail">
                    <div class="profile-detail-side">
                        <div class="profile-detail-media">
                            <img id="mainImage" src="uploads/<?= htmlspecialchars($image['filename']) ?>" alt="<?= htmlspecialchars($title) ?>">
                            <?php if ($isVip): ?>
                                <span class="profile-badge profile-badge-vip profile-badge-float profile-crown"><?= t('vip') ?></span>
                            <?php endif; ?>
                            <?php if (isset($meta['available']) ? $meta['available'] : false): ?>
                                <span class="profile-badge profile-badge-available profile-badge-float"><?= t('available') ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if (count($profileImages) > 1): ?>
                            <div class="profile-gallery">
                                <div class="profile-gallery-grid">
                                    <?php foreach ($profileImages as $index => $imgFile): ?>
                                        <button
                                            type="button"
                                            class="profile-gallery-item<?= $index === 0 ? ' is-active' : '' ?>"
                                            onclick="changeMainImage('uploads/<?= htmlspecialchars($imgFile) ?>', this)"
                                            aria-label="<?= t('photo') ?> <?= $index + 1 ?>"
                                        >
                                            <div class="profile-gallery-thumb">
                                                <img src="uploads/<?= htmlspecialchars($imgFile) ?>" alt="<?= t('photo') ?> <?= $index + 1 ?>" loading="lazy">
                                            </div>
                                            <span class="profile-gallery-label"><?= t('photo') ?> <?= $index + 1 ?></span>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="profile-detail-info">
                        <div class="profile-head">
                            <h1 class="profile-detail-name"><?= htmlspecialchars($title) ?></h1>

                            <ul class="profile-meta">
                                <li><span><?= t('age') ?></span><?= formatProfileStat(isset($image['age']) ? $image['age'] : '', t('years_old')) ?></li>
                                <li><span><?= t('height') ?></span><?= formatProfileStat(isset($image['height']) ? $image['height'] : '', t('cm')) ?></li>
                                <li><span><?= t('weight') ?></span><?= formatProfileStat(isset($image['weight']) ? $image['weight'] : '', t('kg')) ?></li>
                                <li><span><?= t('location') ?></span><?= t('istanbul') ?></li>
                            </ul>

                            <div class="profile-contact">
                                <a href="https://t.me/slaidcdjfudnsnd" class="profile-contact-link profile-contact-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="Telegram">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.941z"/>
                                    </svg>
                                </a>
                            </div>

                            <?php if ($isVip || (isset($meta['verified']) ? $meta['verified'] : false) || (isset($meta['available']) ? $meta['available'] : false) || (isset($meta['discount']) ? $meta['discount'] : false)): ?>
                                <div class="profile-badges">
                                    <?php if ($isVip): ?>
                                        <span class="profile-badge profile-badge-vip"><?= t('vip') ?></span>
                                    <?php endif; ?>
                                    <?php if (isset($meta['verified']) ? $meta['verified'] : false): ?>
                                        <span class="profile-badge profile-badge-verified"><?= t('verified') ?></span>
                                    <?php endif; ?>
                                    <?php if (isset($meta['available']) ? $meta['available'] : false): ?>
                                        <span class="profile-badge profile-badge-available"><?= t('available') ?></span>
                                    <?php endif; ?>
                                    <?php if (isset($meta['discount']) ? $meta['discount'] : false): ?>
                                        <span class="profile-badge profile-badge-available"><?= t('discount') ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($image['description'])): ?>
                            <div class="profile-block">
                                <p class="profile-detail-desc"><?= nl2br(htmlspecialchars($image['description'])) ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($image['services'])): ?>
                            <div class="profile-block">
                                <h2 class="profile-block-title"><?= t('services') ?></h2>
                                <p class="profile-detail-desc"><?= nl2br(htmlspecialchars($image['services'])) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($relatedImages)): ?>
                    <section class="profile-related">
                        <div class="section-bar">
                            <div class="section-bar-text">
                                <h2><?= t('similar_profiles') ?></h2>
                                <p><?= t('similar_profiles_subtitle') ?></p>
                            </div>
                            <span class="section-count"><?= count($relatedImages) ?> <?= t('profiles_count') ?></span>
                        </div>
                        <div class="escort-grid escort-grid-compact">
                            <?php foreach ($relatedImages as $index => $related): ?>
                                <?php renderEscortCard($related, $index); ?>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script>
        function changeMainImage(imageSrc, button) {
            const mainImage = document.getElementById('mainImage');
            if (!mainImage) return;

            mainImage.style.opacity = '0.4';
            const img = new Image();
            img.onload = function () {
                mainImage.src = imageSrc;
                mainImage.style.opacity = '1';
            };
            img.src = imageSrc;

            document.querySelectorAll('.profile-gallery-item').forEach(item => {
                item.classList.remove('is-active');
            });
            button.classList.add('is-active');
        }
    </script>
</body>
</html>
