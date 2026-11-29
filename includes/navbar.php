<?php
$currentLang = getCurrentLanguage();
$langFlags = array(
    'tr' => 'https://flagcdn.com/w20/tr.png',
    'en' => 'https://flagcdn.com/w20/gb.png',
    'ru' => 'https://flagcdn.com/w20/ru.png',
);
$currentUrl = $_SERVER['REQUEST_URI'];
$urlWithoutLang = preg_replace('/[?&]lang=[a-z]+/', '', $currentUrl);
$urlWithoutLang = rtrim($urlWithoutLang, '?&');
$separator = strpos($urlWithoutLang, '?') !== false ? '&' : '?';
?>
<header class="site-header">
    <div class="header-banner">
        <div class="container header-banner-inner">
            <a href="/" class="site-logo-text">
                <img src="assets/img/logo.svg" alt="<?= t('site_name') ?>" class="site-logo-image" width="280" height="72">
            </a>
            <div class="nav-primary-links">
                <a href="/"><?= t('nav_home') ?></a>
                <a href="/#kategoriya"><?= t('nav_catalog') ?></a>
                <a href="/#kategoriya"><?= t('nav_escorts') ?></a>
                <a href="/#kategoriya"><?= t('nav_vip') ?></a>
                <div class="navbar-search-inline">
                    <input type="text" id="searchInput" placeholder="<?= t('search_placeholder') ?>" class="search-input-inline">
                    <button class="search-btn-inline" id="searchBtn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="navbar-language">
                <button class="language-btn">
                    <img src="<?= $langFlags[$currentLang] ?>" alt="<?= strtoupper($currentLang) ?>" class="flag-icon">
                    <span><?= strtoupper($currentLang) ?></span>
                </button>
                <div class="language-dropdown">
                    <a href="<?= htmlspecialchars($urlWithoutLang . $separator . 'lang=tr') ?>" class="language-option <?= $currentLang === 'tr' ? 'active' : '' ?>" data-lang="tr">
                        <img src="<?= $langFlags['tr'] ?>" alt="TR" class="flag-icon">
                        <span>TR</span>
                    </a>
                    <a href="<?= htmlspecialchars($urlWithoutLang . $separator . 'lang=ru') ?>" class="language-option <?= $currentLang === 'ru' ? 'active' : '' ?>" data-lang="ru">
                        <img src="<?= $langFlags['ru'] ?>" alt="RU" class="flag-icon">
                        <span>RU</span>
                    </a>
                    <a href="<?= htmlspecialchars($urlWithoutLang . $separator . 'lang=en') ?>" class="language-option <?= $currentLang === 'en' ? 'active' : '' ?>" data-lang="en">
                        <img src="<?= $langFlags['en'] ?>" alt="EN" class="flag-icon">
                        <span>EN</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
