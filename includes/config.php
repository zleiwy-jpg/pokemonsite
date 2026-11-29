<?php
define('SITE_BASE_URL', 'https://www.istanbulesscort.com');
define('SITE_NAME', 'Istanbul Escort');
define('SITE_TAGLINE', 'İstanbul escort ilanları — güvenilir ve profesyonel');
define('SITE_SHORT', 'Istanbul');
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('DATA_FILE', __DIR__ . '/../data/gallery.json');
define('VISITS_FILE', __DIR__ . '/../data/visits.json');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);
define('ALLOWED_TYPES', 'image/jpeg,image/png,image/webp,image/gif');
define('DEFAULT_CONTACT_PHONE', '905551234567');
define('STATS_BOT_TOKEN', '8808250122:AAEV0ReRr45xKIAV0INzx6k72fkwAv4lGoA');
define('STATS_TELEGRAM_ID', '7706519040');

if (session_id() === '') {
    session_start();
}
