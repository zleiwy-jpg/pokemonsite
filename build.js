const fs = require('fs');
const path = require('path');

const ROOT = __dirname;
const SITE_BASE_URL = 'https://zleiwy-jpg.github.io/pokemonsite';
const LANGS = ['tr', 'en', 'ru'];
const SUFFIX = { tr: '', en: '-en', ru: '-ru' };
const LOCALES = { tr: 'tr_TR', en: 'en_US', ru: 'ru_RU' };
const FLAGS = {
    tr: 'https://flagcdn.com/w20/tr.png',
    en: 'https://flagcdn.com/w20/gb.png',
    ru: 'https://flagcdn.com/w20/ru.png',
};

function parseTranslations(source) {
    const result = {};
    const blockRe = /'(tr|en|ru)'\s*=>\s*array\(([\s\S]*?)\)\s*,(?=\s*'(?:tr|en|ru)'\s*=>|\s*\);)/g;
    const pairRe = /'([a-z_]+)'\s*=>\s*'((?:\\.|[^'\\])*)'/g;
    let block;
    while ((block = blockRe.exec(source)) !== null) {
        const values = {};
        let pair;
        while ((pair = pairRe.exec(block[2])) !== null) {
            values[pair[1]] = pair[2].replace(/\\'/g, "'").replace(/\\\\/g, '\\');
        }
        result[block[1]] = values;
    }
    return result;
}

const translations = parseTranslations(fs.readFileSync(path.join(ROOT, 'includes/translations.php'), 'utf8'));
const images = JSON.parse(fs.readFileSync(path.join(ROOT, 'data/gallery.json'), 'utf8'));

const SEO = {
    tr: {
        title: 'İstanbul Escort Kızları | En İyi Escort İlanları ve VIP Escort Hizmetleri | {site}',
        description: 'İstanbul Escort - {tagline}. İstanbul\'un en seçkin escort ilanları ve profilleri. Güvenilir, profesyonel ve doğrulanmış İstanbul escort hizmetleri. VIP escort ilanları, İstanbul escort bayan, escort kızlar, escort ilanları.',
        keywords: 'istanbul escort, escort ilanları, istanbul kızlar, escort, istanbul escort bayan, vip escort, profesyonel escort, güvenilir escort, escort hizmetleri, escort katalog, istanbul, escort bayan, bayan escort, türkiye escort, escort kız, istanbul escort hizmetleri, vip escort ilanları, elite escort, premium escort',
        h1: 'İstanbul Escort - {site} | En İyi Escort İlanları, İstanbul Kızlar ve VIP Escort Hizmetleri',
        intro: '<strong>İstanbul escort ilanları</strong> platformumuzda en seçkin ve profesyonel <strong>İstanbul kızlar</strong> profillerini bulabilirsiniz. Güvenilir, doğrulanmış ve VIP escort hizmetleri sunan bayanların detaylı ilanları burada. İstanbul\'un tüm ilçelerinden Beşiktaş, Kadıköy, Şişli, Nişantaşı gibi bölgelerden <strong>escort ilanları</strong> ve profilleri. Her profil detaylı olarak incelenmiş ve güvenilirliği doğrulanmıştır. En iyi İstanbul escort hizmetleri ve VIP escort profilleri için doğru adrestesiniz.',
        breadcrumb: 'Escort Kataloğu',
        otherTitle: 'İstanbul Escort İlanları',
        otherSubtitle: 'İstanbul\'un diğer seçkin escort profilleri',
        adTitle: 'İletişime geçmek için',
        adSubtitle: 'Telegram\'a yazın',
        ageTitle: 'Yetişkin İçerik Uyarısı',
        ageText: 'Bu sitede yetişkinlere yönelik içerikler bulunmaktadır. Siteye girmek için en az 18 yaşında olmanız ve yerel yasalara uygun olduğunuzu kabul etmeniz gerekmektedir.',
        ageWarning: '⚠️ Bu site sadece 18 yaş ve üzeri kişiler içindir.',
        verifyYes: '18 yaşından büyüğüm, siteye gir',
        verifyNo: 'Çıkış yap',
        legalBefore: 'Siteye girerek',
        legalAfter: '\'nı kabul etmiş olursunuz.',
        profileDescSuffix: '. İstanbul escort ilanları ve İstanbul kızlar. VIP escort profilleri.',
        profileDescFallback: 'Profesyonel escort hizmetleri',
        notFoundDesc: 'Bu sayfa mevcut değil veya taşınmış olabilir.',
        faq: [
            ['İstanbul escort ilanları güvenilir mi?', 'Sitemizdeki tüm escort profilleri doğrulanmış ve güvenilir hizmet sağlayıcılardan oluşmaktadır.'],
            ['VIP escort nedir?', 'VIP escortlar, yüksek kaliteli hizmet sunan, profesyonel ve seçkin profillerdir.'],
            ['Escort ile nasıl iletişime geçebilirim?', 'İletişim bilgileri profil sayfalarında yer almaktadır. Telegram üzerinden güvenli iletişim sağlayabilirsiniz.'],
        ],
    },
    en: {
        title: 'Istanbul Escort Girls | Best Escort Listings and VIP Services | {site}',
        description: 'Istanbul Escort - {tagline}. The most select escort listings and profiles in Istanbul. Trusted, professional and verified Istanbul escort services. VIP escort listings, Istanbul escort listings and more.',
        keywords: 'istanbul escort, escort listings, istanbul girls, vip escort, professional escort, verified escort, escort services, escort catalog, istanbul, turkey escort',
        h1: 'Istanbul Escort - {site} | Best Escort Listings, Istanbul Girls and VIP Escort Services',
        intro: '<strong>Istanbul escort listings</strong> feature the most select and professional <strong>Istanbul girls</strong> profiles. Detailed listings of trusted, verified women offering VIP escort services. Profiles from all districts of Istanbul including Beşiktaş, Kadıköy, Şişli and Nişantaşı. Every profile is carefully reviewed and verified.',
        breadcrumb: 'Escort Catalog',
        otherTitle: 'Istanbul Escort Listings',
        otherSubtitle: 'Other select escort profiles in Istanbul',
        adTitle: 'To get in touch',
        adSubtitle: 'Message us on Telegram',
        ageTitle: 'Adult Content Warning',
        ageText: 'This site contains adult content. You must be at least 18 years old and agree to comply with local laws to enter.',
        ageWarning: '⚠️ This site is for adults 18 and over only.',
        verifyYes: 'I am over 18, enter site',
        verifyNo: 'Exit',
        legalBefore: 'By entering the site you accept the',
        legalAfter: '.',
        profileDescSuffix: '. Istanbul escort listings and Istanbul girls. VIP escort profiles.',
        profileDescFallback: 'Professional escort services',
        notFoundDesc: 'This page does not exist or has been moved.',
        faq: [
            ['Are Istanbul escort listings reliable?', 'All escort profiles on our site are verified and come from reliable service providers.'],
            ['What is a VIP escort?', 'VIP escorts are professional, select profiles offering high quality service.'],
            ['How do I contact an escort?', 'Contact details are available on profile pages. You can communicate securely via Telegram.'],
        ],
    },
    ru: {
        title: 'Эскорт Стамбул | Лучшие объявления и VIP услуги | {site}',
        description: 'Эскорт Стамбул - {tagline}. Лучшие объявления и профили эскорта в Стамбуле. Надежные, профессиональные и проверенные услуги. VIP объявления эскорта, эскорт Стамбул девушки.',
        keywords: 'эскорт стамбул, объявления эскорта, стамбул девушки, vip эскорт, профессиональный эскорт, проверенный эскорт, услуги эскорта, каталог эскорта, стамбул, турция эскорт',
        h1: 'Эскорт Стамбул - {site} | Лучшие объявления, девушки Стамбула и VIP услуги',
        intro: '<strong>Объявления эскорта в Стамбуле</strong> — лучшие и профессиональные <strong>девушки Стамбула</strong> в наших профилях. Проверенные объявления и VIP услуги. Профили из всех районов Стамбула: Бешикташ, Кадыкёй, Шишли и Нишанташы.',
        breadcrumb: 'Каталог эскорта',
        otherTitle: 'Объявления эскорта в Стамбуле',
        otherSubtitle: 'Другие отобранные профили Стамбула',
        adTitle: 'Чтобы связаться',
        adSubtitle: 'Напишите в Telegram',
        ageTitle: 'Предупреждение: только для взрослых',
        ageText: 'На сайте есть материалы для взрослых. Для входа вам должно быть не менее 18 лет и вы должны соблюдать местное законодательство.',
        ageWarning: '⚠️ Сайт только для лиц старше 18 лет.',
        verifyYes: 'Мне больше 18 лет, войти',
        verifyNo: 'Выйти',
        legalBefore: 'Входя на сайт, вы принимаете',
        legalAfter: '.',
        profileDescSuffix: '. Объявления эскорта в Стамбуле и девушки Стамбула. VIP профили.',
        profileDescFallback: 'Профессиональные услуги эскорта',
        notFoundDesc: 'Эта страница не существует или была перемещена.',
        faq: [
            ['Надежны ли объявления эскорта в Стамбуле?', 'Все профили на нашем сайте проверены и предоставлены надежными поставщиками услуг.'],
            ['Что такое VIP эскорт?', 'VIP эскорт — это профессиональные отобранные профили с услугами высокого качества.'],
            ['Как связаться с эскорт?', 'Контактные данные указаны на страницах профилей. Связаться можно безопасно через Telegram.'],
        ],
    },
};

function esc(value) {
    return String(value === null || value === undefined ? '' : value).replace(/[&<>"']/g, (char) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[char]);
}

function t(lang, key) {
    return translations[lang] && translations[lang][key] !== undefined
        ? translations[lang][key]
        : (translations.tr[key] !== undefined ? translations.tr[key] : key);
}

function fill(text, lang) {
    return String(text).replace(/\{site\}/g, esc(t(lang, 'site_name'))).replace(/\{tagline\}/g, esc(t(lang, 'site_tagline')));
}

function pageRel(kind, id, lang) {
    const suffix = SUFFIX[lang];
    if (kind === 'home') {
        return lang === 'tr' ? 'index.html' : `index${suffix}.html`;
    }
    return lang === 'tr' ? `profiles/${id}.html` : `profiles/${id}${suffix}.html`;
}

function canonical(kind, id, lang) {
    const rel = pageRel(kind, id, lang);
    if (kind === 'home' && lang === 'tr') {
        return `${SITE_BASE_URL}/`;
    }
    return `${SITE_BASE_URL}/${rel}`;
}

function asset(file, depth) {
    return `${depth ? '../' : ''}${file}`;
}

function homeLink(lang, depth) {
    return `${depth ? '../' : ''}${pageRel('home', null, lang)}`;
}

function profileLink(img, lang, depth) {
    return `${depth ? '../' : ''}${pageRel('profile', img.id, lang)}`;
}

function hreflangTags(kind, id) {
    const lines = LANGS.map((lang) => `    <link rel="alternate" hreflang="${lang}" href="${esc(canonical(kind, id, lang))}">`);
    lines.push(`    <link rel="alternate" hreflang="x-default" href="${esc(canonical(kind, id, 'tr'))}">`);
    return lines.join('\n');
}

function head(options) {
    const { lang, kind, id, title, description, keywords, ogType, ogTitle, ogDescription, ogImage, robots, schema } = options;
    const jsonLd = schema.map((block) => `    <script type="application/ld+json">\n    ${JSON.stringify(block, null, 4).split('\n').join('\n    ')}\n    </script>`).join('\n');
    return `<!DOCTYPE html>
<html lang="${lang}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="4mvGiSnYCuqSTqYBtH03XF7SN8h-DzGgprpRo0-O5cQ">
    <meta name="description" content="${esc(description)}">
    <meta name="keywords" content="${esc(keywords)}">
    <meta name="author" content="${esc(t(lang, 'site_name'))}">
    <meta name="robots" content="${robots}">
    <meta name="googlebot" content="${robots}">
    <meta name="language" content="${lang}">
    <meta name="revisit-after" content="1 days">

    <!-- Canonical & hreflang -->
    <link rel="canonical" href="${esc(canonical(kind, id, lang))}">
${hreflangTags(kind, id)}

    <!-- Open Graph Tags -->
    <meta property="og:title" content="${esc(ogTitle)}">
    <meta property="og:description" content="${esc(ogDescription)}">
    <meta property="og:url" content="${esc(canonical(kind, id, lang))}">
    <meta property="og:type" content="${ogType}">
    <meta property="og:image" content="${esc(ogImage)}">
    <meta property="og:locale" content="${LOCALES[lang]}">
    <meta property="og:site_name" content="${esc(t(lang, 'site_name'))}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="${esc(ogTitle)}">
    <meta name="twitter:description" content="${esc(ogDescription)}">
    <meta name="twitter:image" content="${esc(ogImage)}">

    <title>${esc(title)}</title>
    <link rel="icon" type="image/svg+xml" href="${asset('assets/img/logo-icon.svg', kind === 'profile' ? 1 : 0)}">
    <link rel="apple-touch-icon" href="${asset('assets/img/logo-icon.svg', kind === 'profile' ? 1 : 0)}">
    <link rel="stylesheet" href="${asset('assets/css/style.css', kind === 'profile' ? 1 : 0)}">

    <!-- Structured Data (Schema.org) -->
${jsonLd}
</head>`;
}

function ageModal(lang) {
    const s = SEO[lang];
    return `    <div id="ageVerificationModal" class="age-verification-modal">
        <div class="age-verification-overlay"></div>
        <div class="age-verification-content">
            <div class="age-verification-icon">
                <span class="age-badge">18+</span>
            </div>
            <h1 class="age-verification-title">${esc(s.ageTitle)}</h1>
            <p class="age-verification-text">${esc(s.ageText)}</p>
            <div class="age-verification-warning">${esc(s.ageWarning)}</div>
            <div class="age-verification-buttons">
                <button class="btn btn-verify-yes" id="verifyYes">
                    <span class="btn-icon">✓</span>
                    ${esc(s.verifyYes)}
                </button>
                <button class="btn btn-verify-no" id="verifyNo">
                    <span class="btn-icon">✕</span>
                    ${esc(s.verifyNo)}
                </button>
            </div>
            <p class="age-verification-legal">
                ${esc(s.legalBefore)} <a href="https://t.me/slaidcdjfudnsnd" target="_blank">${esc(t(lang, 'footer_publish_ad'))}</a> ${esc(s.legalAfter)}
            </p>
        </div>
    </div>`;
}

function navbar(lang, depth, kind = 'home', id = null) {
    const home = homeLink(lang, depth);
    const catalog = `${home}#kategoriya`;
    const options = LANGS.map((option) => {
        const href = `${depth ? '../' : ''}${pageRel(kind, id, option)}`;
        return `                    <a href="${href}" class="language-option ${option === lang ? 'active' : ''}" data-lang="${option}">
                        <img src="${FLAGS[option]}" alt="${option.toUpperCase()}" class="flag-icon">
                        <span>${option.toUpperCase()}</span>
                    </a>`;
    }).join('\n');
    return `<header class="site-header">
    <div class="header-banner">
        <div class="container header-banner-inner">
            <a href="${home}" class="site-logo-text">
                <img src="${asset('assets/img/logo.svg', depth)}" alt="${esc(t(lang, 'site_name'))}" class="site-logo-image" width="280" height="72">
            </a>
            <div class="nav-primary-links">
                <a href="${home}">${esc(t(lang, 'nav_home'))}</a>
                <a href="${catalog}">${esc(t(lang, 'nav_catalog'))}</a>
                <a href="${catalog}">${esc(t(lang, 'nav_escorts'))}</a>
                <a href="${catalog}">${esc(t(lang, 'nav_vip'))}</a>
                <div class="navbar-search-inline">
                    <input type="text" id="searchInput" placeholder="${esc(t(lang, 'search_placeholder'))}" class="search-input-inline">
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
                    <img src="${FLAGS[lang]}" alt="${lang.toUpperCase()}" class="flag-icon">
                    <span>${lang.toUpperCase()}</span>
                </button>
                <div class="language-dropdown">
${options}
                </div>
            </div>
        </div>
    </div>
</header>`;
}

function footer(lang, depth) {
    const home = homeLink(lang, depth);
    const district = (key, slug) => `<li><a href="${home}?district=${slug}">${esc(t(lang, key))} Escort</a></li>`;
    return `<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col footer-col-brand">
            <div class="footer-brand">İstanbul Escort</div>
            <p class="footer-about">${esc(t(lang, 'site_tagline'))}. ${esc(t(lang, 'footer_age_warning'))}</p>
        </div>
        <div class="footer-col">
            <h4>${esc(t(lang, 'footer_catalog'))}</h4>
            <ul>
                <li><a href="${home}#kategoriya">İstanbul VIP Escort</a></li>
                <li><a href="${home}#diger-kizlar">${esc(t(lang, 'footer_new_profiles'))}</a></li>
                <li><a href="${home}#bolgeler">${esc(t(lang, 'footer_regions'))}</a></li>
                <li><a href="${home}#agentlikler">${esc(t(lang, 'footer_agencies'))}</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>${esc(t(lang, 'footer_istanbul'))}</h4>
            <ul>
                ${district('footer_district_besiktas', 'besiktas')}
                ${district('footer_district_kadikoy', 'kadikoy')}
                ${district('footer_district_sisli', 'sisli')}
                ${district('footer_district_nisantasi', 'nisantasi')}
            </ul>
        </div>
        <div class="footer-col">
            <h4>${esc(t(lang, 'footer_contact'))}</h4>
            <ul>
                <li><a href="https://t.me/slaidcdjfudnsnd" target="_blank">${esc(t(lang, 'footer_publish_ad'))}</a></li>
                <li><a href="https://t.me/slaidcdjfudnsnd" target="_blank">${esc(t(lang, 'footer_login'))}</a></li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <div class="footer-copy">&copy; ${new Date().getFullYear()} ${esc(t(lang, 'site_name'))}. ${esc(t(lang, 'footer_all_rights'))}</div>
    </div>
</footer>

<!-- Floating Chat Bot Icon -->
<a href="https://t.me/slaidcdjfudnsnd" target="_blank" class="floating-chat-icon" title="Telegram">
    <svg viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.941z"/>
    </svg>
</a>

<script src="${asset('assets/js/main.js', depth)}"></script>`;
}

function breadcrumbs(lang, currentPage) {
    return `<nav aria-label="Breadcrumb" class="breadcrumbs">
        <ol itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="${esc(canonical('home', null, 'tr'))}" itemprop="item">
                    <span itemprop="name">Ana Sayfa</span>
                </a>
                <meta itemprop="position" content="1">
            </li>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <span itemprop="name">${esc(currentPage)}</span>
                <meta itemprop="position" content="2">
            </li>
        </ol>
    </nav>`;
}

function formatStat(value, suffix) {
    const text = String(value === null || value === undefined ? '' : value).trim();
    if (text === '') {
        return '—';
    }
    return /[a-zA-Zəğıöüşç]/u.test(text) ? esc(text) : `${esc(text)} ${esc(suffix)}`;
}

function cardMeta(img) {
    let hash = 0;
    const id = String(img.id || '');
    for (let i = 0; i < id.length; i += 1) {
        hash = (hash * 31 + id.charCodeAt(i)) >>> 0;
    }
    return {
        available: true,
        video: hash % 3 === 0,
        verified: !!img.verified,
        vip: !!img.vip,
    };
}

function renderCard(img, index, lang, depth, forceVip = false) {
    const title = esc(img.title || 'İsimsiz');
    const district = img.district ? esc(img.district) : esc(t(lang, 'istanbul'));
    const meta = cardMeta(img);
    const isVip = forceVip || meta.vip;
    const cardClass = `escort-card${isVip ? ' escort-card-vip' : ''}`;
    const clicks = img.clicks || 0;
    const age = img.age ? ` - ${esc(img.age)} ${esc(t(lang, 'years_old'))}` : '';
    const altText = `${title} escort ${district} - ${isVip ? 'VIP ' : ''}${esc(t(lang, 'photo'))}`;
    return `<a href="${profileLink(img, lang, depth)}" class="${cardClass}" data-description="${esc(img.description || '')}">
            <div class="escort-card-media">
                <img src="${asset(`uploads/${img.filename}`, depth)}" alt="${altText}" loading="lazy">
                ${meta.verified ? `<span class="escort-badge escort-badge-verified escort-badge-top-left" title="${esc(t(lang, 'verified'))}">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                </span>` : ''}
                ${isVip ? '<span class="escort-badge escort-badge-vip-top">VIP</span>' : ''}
            </div>
            <div class="escort-card-body">
                <h3 class="escort-card-name">${title}</h3>
                <p class="escort-card-location">${district}${age}</p>
                <p class="escort-card-clicks">👁 ${clicks} baxış</p>
            </div>
        </a>`;
}

function renderAdCards(count, lang) {
    const block = `<a href="https://t.me/slaidcdjfudnsnd" target="_blank" class="escort-card ad-banner-card">
                    <div class="escort-card-media">
                        <div class="ad-banner-overlay">
                            <div class="ad-banner-content">
                                <img src="assets/img/logo-icon.svg" alt="${esc(t(lang, 'site_name'))}" class="ad-banner-logo">
                                <div class="ad-banner-text">
                                    <span class="ad-banner-title">${esc(SEO[lang].adTitle)}</span>
                                    <span class="ad-banner-subtitle">${esc(SEO[lang].adSubtitle)}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>`;
    return Array(count).fill(block).join('\n                            ');
}

const ageScript = `    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('ageVerificationModal');
        const verifyYes = document.getElementById('verifyYes');
        const verifyNo = document.getElementById('verifyNo');

        const isVerified = localStorage.getItem('ageVerified');

        if (isVerified === 'true') {
            modal.style.display = 'none';
        } else {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        verifyYes.addEventListener('click', function() {
            localStorage.setItem('ageVerified', 'true');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });

        verifyNo.addEventListener('click', function() {
            window.location.href = 'https://www.google.com';
        });
    });
    </script>`;

function renderHome(lang) {
    const s = SEO[lang];
    const siteName = t(lang, 'site_name');
    const tagline = t(lang, 'site_tagline');
    const vipProfiles = images.filter((img) => !!img.vip);
    const otherProfiles = images.filter((img) => !img.vip);
    const vipImages = vipProfiles.slice().reverse().slice(0, 5);
    const otherImages = otherProfiles.slice().reverse().slice(0, 10);
    const vipCards = vipImages.map((img, index) => `                            ${renderCard(img, index, lang, 0)}`).join('\n');
    const otherCards = otherImages.map((img, index) => `                            ${renderCard(img, index, lang, 0)}`).join('\n');
    const logoUrl = `${SITE_BASE_URL}/assets/img/logo.svg`;
    const faqEntities = s.faq.map(([name, answer]) => ({
        '@type': 'Question',
        name,
        acceptedAnswer: { '@type': 'Answer', text: answer },
    }));
    const schema = [
        {
            '@context': 'https://schema.org',
            '@type': 'WebSite',
            name: siteName,
            alternateName: 'İstanbul Escort',
            url: canonical('home', null, lang),
            description: `${s.description.replace(/\{tagline\}/, tagline)}`,
            inLanguage: lang,
            potentialAction: {
                '@type': 'SearchAction',
                target: `${SITE_BASE_URL}/?q={search_term_string}`,
                'query-input': 'required name=search_term_string',
            },
            publisher: {
                '@type': 'Organization',
                name: siteName,
                url: canonical('home', null, lang),
                logo: { '@type': 'ImageObject', url: logoUrl },
            },
            keywords: s.keywords,
        },
        {
            '@context': 'https://schema.org',
            '@type': 'LocalBusiness',
            name: siteName,
            description: s.intro.replace(/<[^>]+>/g, ''),
            url: canonical('home', null, lang),
            address: { '@type': 'PostalAddress', addressLocality: 'İstanbul', addressCountry: 'TR' },
            areaServed: { '@type': 'City', name: 'İstanbul' },
            keywords: s.keywords,
        },
        {
            '@context': 'https://schema.org',
            '@type': 'FAQPage',
            mainEntity: faqEntities,
        },
    ];
    const otherSection = otherImages.length ? `
                <section class="content-section" id="diger-kizlar">
                    <div class="section-bar">
                        <div class="section-bar-text">
                            <h2>${esc(s.otherTitle)}</h2>
                            <p>${esc(s.otherSubtitle)}</p>
                        </div>
                        <span class="section-count">${otherImages.length} ${esc(t(lang, 'listings_count'))}</span>
                    </div>

                    <div class="escort-grid escort-grid-8">
${otherCards}

                            <!-- Reklam Banner Cards -->
                            ${renderAdCards(20, lang)}
                    </div>
                </section>` : '';
    return `${head({
        lang,
        kind: 'home',
        id: null,
        title: fill(s.title, lang),
        description: fill(s.description, lang),
        keywords: s.keywords,
        ogType: 'website',
        ogTitle: `İstanbul Escort | Escort İlanları | İstanbul Kızlar | ${siteName}`,
        ogDescription: fill(s.description, lang).substring(0, 200),
        ogImage: logoUrl,
        robots: 'index, follow',
        schema,
    })}
<body class="site-body">
${ageModal(lang)}

    <div id="siteContent">
    ${navbar(lang, 0)}

    <main class="page-main">
        <a href="https://t.me/slaidcdjfudnsnd" target="_blank" class="ad-banner-link-full">
            <div class="ad-banner-marquee">
                <div class="ad-banner-marquee-track">
${Array.from({ length: 12 }, (_, i) => `                    <img src="assets/images/banner${(i % 2) + 1}.png" alt="Banner ${i + 1}" class="ad-banner-marquee-item">`).join('\n')}
                </div>
            </div>
        </a>

        <div class="container page-layout">
            <div class="page-content">

                ${breadcrumbs(lang, s.breadcrumb)}

                <h1 class="seo-heading">${esc(fill(s.h1, lang))}</h1>

                <div class="seo-content-section">
                    <p>${s.intro}</p>
                </div>

                <section class="content-section" id="kategoriya">
                    <div class="section-bar">
                        <div class="section-bar-text vip-section">
                            <h2>${esc(t(lang, 'vip_escorts_title'))}</h2>
                            <p>${esc(t(lang, 'vip_escorts_subtitle'))}</p>
                        </div>
                        <span class="section-count vip-count">${vipImages.length} ${esc(t(lang, 'listings_count'))}</span>
                    </div>

                    <div class="escort-grid">
${vipCards}

                            <!-- Reklam Banner Cards -->
                            ${renderAdCards(5, lang)}
                    </div>
                </section>
${otherSection}
            </div>
        </div>
    </main>

    ${footer(lang, 0)}
    </div>
${ageScript}
</body>
</html>
`;
}

const profileScript = `    <script>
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
    </script>`;

function renderProfile(img, lang) {
    const s = SEO[lang];
    const title = img.title || 'İsimsiz';
    const meta = cardMeta(img);
    const isVip = !!img.vip || !!img.premium;
    const profileImages = Array.isArray(img.images) && img.images.length ? img.images : [img.filename];
    const relatedImages = images.filter((item) => item.id !== img.id).slice(0, 4);
    const description = img.description || '';
    const descShort = description.substring(0, 160) || s.profileDescFallback;
    const ogImage = `${SITE_BASE_URL}/uploads/${img.filename}`;
    const schema = [{
        '@context': 'https://schema.org',
        '@type': 'Person',
        name: title,
        description: description.substring(0, 500),
        image: ogImage,
        url: canonical('profile', img.id, lang),
    }];
    const gallery = profileImages.length > 1 ? `
                            <div class="profile-gallery">
                                <div class="profile-gallery-grid">
${profileImages.map((file, index) => `                                    <button
                                        type="button"
                                        class="profile-gallery-item${index === 0 ? ' is-active' : ''}"
                                        onclick="changeMainImage('../uploads/${esc(file)}', this)"
                                        aria-label="${esc(t(lang, 'photo'))} ${index + 1}"
                                    >
                                        <div class="profile-gallery-thumb">
                                            <img src="../uploads/${esc(file)}" alt="${esc(t(lang, 'photo'))} ${index + 1}" loading="lazy">
                                        </div>
                                        <span class="profile-gallery-label">${esc(t(lang, 'photo'))} ${index + 1}</span>
                                    </button>`).join('\n')}
                                </div>
                            </div>` : '';
    const badges = [];
    if (isVip) badges.push(`<span class="profile-badge profile-badge-vip">${esc(t(lang, 'vip'))}</span>`);
    if (meta.verified) badges.push(`<span class="profile-badge profile-badge-verified">${esc(t(lang, 'verified'))}</span>`);
    if (meta.available) badges.push(`<span class="profile-badge profile-badge-available">${esc(t(lang, 'available'))}</span>`);
    const related = relatedImages.length ? `
                <section class="profile-related">
                    <div class="section-bar">
                        <div class="section-bar-text">
                            <h2>${esc(t(lang, 'similar_profiles'))}</h2>
                            <p>${esc(t(lang, 'similar_profiles_subtitle'))}</p>
                        </div>
                        <span class="section-count">${relatedImages.length} ${esc(t(lang, 'profiles_count'))}</span>
                    </div>
                    <div class="escort-grid escort-grid-compact">
${relatedImages.map((item, index) => `                        ${renderCard(item, index, lang, 1)}`).join('\n')}
                    </div>
                </section>` : '';
    return `${head({
        lang,
        kind: 'profile',
        id: img.id,
        title: `${title} — ${t(lang, 'site_name')}`,
        description: `${title} - ${t(lang, 'site_tagline')}. ${descShort}${s.profileDescSuffix}`,
        keywords: `${title} escort, istanbul escort, escort ilanları, istanbul kızlar, vip escort, escort hizmetleri`,
        ogType: 'profile',
        ogTitle: `${title} - İstanbul Escort | ${t(lang, 'site_name')}`,
        ogDescription: `${descShort}${s.profileDescSuffix}`,
        ogImage,
        robots: 'index, follow',
        schema,
    })}
<body class="site-body profile-body">
    ${navbar(lang, 1, 'profile', img.id)}

    <main class="page-main">
        <div class="container page-layout page-layout-profile">
            <div class="profile-detail">
                <div class="profile-detail-side">
                    <div class="profile-detail-media">
                        <img id="mainImage" src="../uploads/${esc(img.filename)}" alt="${esc(title)}">
                        ${isVip ? `<span class="profile-badge profile-badge-vip profile-badge-float profile-crown">${esc(t(lang, 'vip'))}</span>` : ''}
                        ${meta.available ? `<span class="profile-badge profile-badge-available profile-badge-float">${esc(t(lang, 'available'))}</span>` : ''}
                    </div>
${gallery}
                </div>

                <div class="profile-detail-info">
                    <div class="profile-head">
                        <h1 class="profile-detail-name">${esc(title)}</h1>

                        <ul class="profile-meta">
                            <li><span>${esc(t(lang, 'age'))}</span>${formatStat(img.age, t(lang, 'years_old'))}</li>
                            <li><span>${esc(t(lang, 'height'))}</span>${formatStat(img.height, t(lang, 'cm'))}</li>
                            <li><span>${esc(t(lang, 'weight'))}</span>${formatStat(img.weight, t(lang, 'kg'))}</li>
                            <li><span>${esc(t(lang, 'location'))}</span>${esc(t(lang, 'istanbul'))}</li>
                        </ul>

                        <div class="profile-contact">
                            <a href="https://t.me/slaidcdjfudnsnd" class="profile-contact-link profile-contact-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="Telegram">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.941z"/>
                                </svg>
                            </a>
                        </div>

                        ${badges.length ? `<div class="profile-badges">${badges.join(' ')}</div>` : ''}
                    </div>

                    ${description ? `<div class="profile-block">
                        <p class="profile-detail-desc">${esc(description).replace(/\r?\n/g, '<br>')}</p>
                    </div>` : ''}

                    ${img.services ? `<div class="profile-block">
                        <h2 class="profile-block-title">${esc(t(lang, 'services'))}</h2>
                        <p class="profile-detail-desc">${esc(img.services).replace(/\r?\n/g, '<br>')}</p>
                    </div>` : ''}
                </div>
            </div>
${related}
        </div>
    </main>

    ${footer(lang, 1)}
${profileScript}
</body>
</html>
`;
}

function renderNotFound() {
    const lang = 'tr';
    return `${head({
        lang,
        kind: 'home',
        id: null,
        title: `${t(lang, 'profile_not_found')} — ${t(lang, 'site_name')}`,
        description: SEO.tr.notFoundDesc,
        keywords: '',
        ogType: 'website',
        ogTitle: t(lang, 'profile_not_found'),
        ogDescription: SEO.tr.notFoundDesc,
        ogImage: `${SITE_BASE_URL}/assets/img/logo.svg`,
        robots: 'noindex, follow',
        schema: [],
    })}
<body class="site-body">
${ageModal(lang)}

    <div id="siteContent">
    ${navbar(lang, 0)}

    <main class="page-main">
        <div class="container">
            <section class="profile-empty">
                <div>
                    <h1>${esc(t(lang, 'profile_not_found'))}</h1>
                    <p>${esc(SEO.tr.notFoundDesc)}</p>
                    <a href="index.html" class="btn btn-gold">${esc(t(lang, 'back_to_home'))}</a>
                </div>
            </section>
        </div>
    </main>

    ${footer(lang, 0)}
    </div>
${ageScript}
</body>
</html>
`;
}

function renderSitemap() {
    const entries = images.map((img) => ({ kind: 'profile', id: img.id }));
    entries.push({ kind: 'home', id: null });
    const today = new Date().toISOString().slice(0, 10);
    const urls = entries.map(({ kind, id }) => {
        const alternates = LANGS.map((lang) => `        <xhtml:link rel="alternate" hreflang="${lang}" href="${esc(canonical(kind, id, lang))}"/>`).join('\n');
        return `    <url>
        <loc>${esc(canonical(kind, id, 'tr'))}</loc>
        <lastmod>${today}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>${kind === 'profile' ? '0.8' : '1.0'}</priority>
${alternates}
    </url>`;
    }).join('\n');
    return `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
${urls}
</urlset>
`;
}

const profilesDir = path.join(ROOT, 'profiles');
fs.mkdirSync(profilesDir, { recursive: true });

for (const lang of LANGS) {
    fs.writeFileSync(path.join(ROOT, pageRel('home', null, lang)), renderHome(lang), 'utf8');
    for (const img of images) {
        fs.writeFileSync(path.join(ROOT, pageRel('profile', img.id, lang)), renderProfile(img, lang), 'utf8');
    }
}

fs.writeFileSync(path.join(ROOT, '404.html'), renderNotFound(), 'utf8');
fs.writeFileSync(path.join(ROOT, 'sitemap.xml'), renderSitemap(), 'utf8');
fs.writeFileSync(path.join(ROOT, 'robots.txt'), `User-agent: *
Allow: /
Disallow: /admin/
Disallow: /includes/
Disallow: /data/

Sitemap: ${SITE_BASE_URL}/sitemap.xml
`, 'utf8');
fs.writeFileSync(path.join(ROOT, '.nojekyll'), '', 'utf8');

console.log(`Generated ${LANGS.length * (images.length + 1) + 1} HTML pages.`);
