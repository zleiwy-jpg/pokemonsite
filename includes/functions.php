<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/translations.php';

function getCurrentLanguage()
{
    if (isset($_GET['lang']) && in_array($_GET['lang'], array('tr', 'en', 'ru'))) {
        $_SESSION['lang'] = $_GET['lang'];
        return $_GET['lang'];
    }
    return isset($_SESSION['lang']) ? $_SESSION['lang'] : 'tr';
}

function setLanguage($lang)
{
    if (in_array($lang, array('tr', 'en', 'ru'))) {
        $_SESSION['lang'] = $lang;
    }
}

function t($key, $lang = null)
{
    $lang = isset($lang) ? $lang : getCurrentLanguage();
    $translations = include __DIR__ . '/translations.php';
    return isset($translations[$lang][$key]) ? $translations[$lang][$key] : (isset($translations['tr'][$key]) ? $translations['tr'][$key] : $key);
}

function getTranslations($lang = null)
{
    $lang = isset($lang) ? $lang : getCurrentLanguage();
    $translations = include __DIR__ . '/translations.php';
    return isset($translations[$lang]) ? $translations[$lang] : $translations['tr'];
}

function normalizePhone($phone)
{
    return preg_replace('/\D+/', '', $phone);
}

function getProfilePhone($image)
{
    if (!$image) {
        return '';
    }

    $phone = trim(isset($image['phone']) ? $image['phone'] : '');

    if ($phone === '' && defined('DEFAULT_CONTACT_PHONE')) {
        $phone = DEFAULT_CONTACT_PHONE;
    }

    return normalizePhone($phone);
}

function formatProfileStat($value, $suffix = '')
{
    $value = trim($value);

    if ($value === '') {
        return '—';
    }

    if ($suffix !== '' && !preg_match('/[a-zA-Zəğıöüşç]/u', $value)) {
        return htmlspecialchars($value) . ' ' . $suffix;
    }

    return htmlspecialchars($value);
}

function getImages()
{
    if (!file_exists(DATA_FILE)) {
        return array();
    }
    $data = json_decode(file_get_contents(DATA_FILE), true);
    return is_array($data) ? $data : array();
}

function getImageById($id)
{
    foreach (getImages() as $img) {
        if ($img['id'] === $id) {
            return $img;
        }
    }

    return null;
}

function saveImages($images)
{
    $dir = dirname(DATA_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    return file_put_contents(DATA_FILE, json_encode(array_values($images), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

function addImage($filename, $title, $description = '', $age = '', $height = '', $weight = '', $services = '', $phone = '', $imagesArray = array(), $premium = false, $vip = false, $verified = false)
{
    $images = getImages();
    $imageData = array(
        'id' => uniqid('img_'),
        'filename' => $filename,
        'images' => !empty($imagesArray) ? $imagesArray : array($filename),
        'title' => htmlspecialchars(trim($title), ENT_QUOTES, 'UTF-8'),
        'description' => htmlspecialchars(trim($description), ENT_QUOTES, 'UTF-8'),
        'age' => htmlspecialchars(trim($age), ENT_QUOTES, 'UTF-8'),
        'height' => htmlspecialchars(trim($height), ENT_QUOTES, 'UTF-8'),
        'weight' => htmlspecialchars(trim($weight), ENT_QUOTES, 'UTF-8'),
        'services' => htmlspecialchars(trim($services), ENT_QUOTES, 'UTF-8'),
        'phone' => htmlspecialchars(trim($phone), ENT_QUOTES, 'UTF-8'),
        'premium' => $premium,
        'vip' => $vip,
        'verified' => $verified,
        'created_at' => date('Y-m-d H:i:s'),
        'clicks' => 0,
    );
    $images[] = $imageData;
    return saveImages($images);
}

function deleteImage($id)
{
    $images = getImages();
    $found = null;

    foreach ($images as $key => $img) {
        if ($img['id'] === $id) {
            $found = $img;
            unset($images[$key]);
            break;
        }
    }

    if (!$found) {
        return false;
    }

    // Delete all associated images
    $imageFiles = isset($found['images']) ? $found['images'] : array($found['filename']);
    foreach ($imageFiles as $filename) {
        $filepath = UPLOAD_DIR . $filename;
        if (file_exists($filepath)) {
            unlink($filepath);
        }
    }

    return saveImages($images);
}

function incrementClickCount($id)
{
    $images = getImages();
    $found = false;

    foreach ($images as $key => $img) {
        if ($img['id'] === $id) {
            $images[$key]['clicks'] = (isset($images[$key]['clicks']) ? $images[$key]['clicks'] : 0) + 1;
            $found = true;
            break;
        }
    }

    return $found ? saveImages($images) : false;
}

function updateImage($id, $title, $description = '', $age = '', $height = '', $weight = '', $services = '', $premium = false, $phone = '', $newImages = array(), $vip = false, $verified = false)
{
    $images = getImages();
    $found = false;

    foreach ($images as $key => $img) {
        if ($img['id'] === $id) {
            $images[$key]['title'] = htmlspecialchars(trim($title), ENT_QUOTES, 'UTF-8');
            $images[$key]['description'] = htmlspecialchars(trim($description), ENT_QUOTES, 'UTF-8');
            $images[$key]['age'] = htmlspecialchars(trim($age), ENT_QUOTES, 'UTF-8');
            $images[$key]['height'] = htmlspecialchars(trim($height), ENT_QUOTES, 'UTF-8');
            $images[$key]['weight'] = htmlspecialchars(trim($weight), ENT_QUOTES, 'UTF-8');
            $images[$key]['services'] = htmlspecialchars(trim($services), ENT_QUOTES, 'UTF-8');
            $images[$key]['phone'] = htmlspecialchars(trim($phone), ENT_QUOTES, 'UTF-8');
            $images[$key]['premium'] = $premium;
            $images[$key]['vip'] = $vip;
            $images[$key]['verified'] = $verified;

            // Add new images if provided
            if (!empty($newImages)) {
                $currentImages = isset($images[$key]['images']) ? $images[$key]['images'] : array($images[$key]['filename']);
                $images[$key]['images'] = array_merge($currentImages, $newImages);
                // Update main filename if it's the first image
                if (empty($images[$key]['filename']) || count($newImages) > 0) {
                    $images[$key]['filename'] = $images[$key]['images'][0];
                }
            }

            $found = true;
            break;
        }
    }

    return $found ? saveImages($images) : false;
}

function isLoggedIn()
{
    return !empty($_SESSION['admin_logged_in']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

function uploadImage($file)
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return array('success' => false, 'message' => 'Yükləmə xətası baş verdi.');
    }

    if ($file['size'] > MAX_FILE_SIZE) {
        return array('success' => false, 'message' => 'Fayl çox böyükdür (maks. 5 MB).');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed_types = explode(',', ALLOWED_TYPES);
    if (!in_array($mime, $allowed_types, true)) {
        return array('success' => false, 'message' => 'Yalnız JPG, PNG, WEBP və GIF icazəlidir.');
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    switch ($mime) {
        case 'image/jpeg':
            $ext = 'jpg';
            break;
        case 'image/png':
            $ext = 'png';
            break;
        case 'image/webp':
            $ext = 'webp';
            break;
        case 'image/gif':
            $ext = 'gif';
            break;
        default:
            $ext = 'jpg';
            break;
    }

    $filename = uniqid('photo_') . '.' . $ext;
    $destination = UPLOAD_DIR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return array('success' => false, 'message' => 'Fayl saxlanıla bilmədi.');
    }

    return array('success' => true, 'filename' => $filename);
}

// Visitor tracking functions
function trackVisit($page) {
    $visits = getVisits();
    
    // Get visitor identifier (IP + User Agent for basic identification)
    $visitorId = md5($_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
    
    // Check if this visitor has been tracked today
    $today = date('Y-m-d');
    $alreadyTracked = false;
    
    foreach ($visits as $visit) {
        if ($visit['visitor_id'] === $visitorId && 
            $visit['date'] === $today && 
            $visit['page'] === $page) {
            $alreadyTracked = true;
            break;
        }
    }
    
    // If not tracked today for this page, add new visit
    if (!$alreadyTracked) {
        $visits[] = array(
            'visitor_id' => $visitorId,
            'ip' => $_SERVER['REMOTE_ADDR'],
            'page' => $page,
            'date' => $today,
            'time' => date('H:i:s'),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'],
            'referer' => isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
        );
        
        saveVisits($visits);
    }
    
    return $visitorId;
}

function getVisits() {
    if (!file_exists(VISITS_FILE)) {
        return array();
    }
    $data = json_decode(file_get_contents(VISITS_FILE), true);
    return is_array($data) ? $data : array();
}

function saveVisits($visits) {
    $dir = dirname(VISITS_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    return file_put_contents(VISITS_FILE, json_encode($visits, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

function getVisitorPages($visitorId) {
    $visits = getVisits();
    $pages = array();
    $seenPages = array();
    
    foreach ($visits as $visit) {
        if ($visit['visitor_id'] === $visitorId && !in_array($visit['page'], $seenPages)) {
            $seenPages[] = $visit['page'];
            $pages[] = $visit;
        }
    }
    
    return $pages;
}

function getDailyStats($date = null) {
    if ($date === null) {
        $date = date('Y-m-d');
    }
    
    $visits = getVisits();
    $stats = array(
        'total_visitors' => 0,
        'total_page_views' => 0,
        'pages' => array()
    );
    
    $uniqueVisitors = array();
    
    foreach ($visits as $visit) {
        if ($visit['date'] === $date) {
            $stats['total_page_views']++;
            
            if (!in_array($visit['visitor_id'], $uniqueVisitors)) {
                $uniqueVisitors[] = $visit['visitor_id'];
                $stats['total_visitors']++;
            }
            
            // Track page visits
            $page = $visit['page'];
            if (!isset($stats['pages'][$page])) {
                $stats['pages'][$page] = 0;
            }
            $stats['pages'][$page]++;
        }
    }
    
    return $stats;
}

function getHomeCanonicalUrl()
{
    return rtrim(SITE_BASE_URL, '/') . '/';
}

function getProfileCanonicalUrl($id)
{
    $id = trim($id);
    if ($id === '') {
        return getHomeCanonicalUrl();
    }

    return rtrim(SITE_BASE_URL, '/') . '/profile.php?id=' . rawurlencode($id);
}

function renderHomeHreflangTags()
{
    $base = rtrim(SITE_BASE_URL, '/');
    $langs = array(
        'tr' => $base . '/?lang=tr',
        'en' => $base . '/?lang=en',
        'ru' => $base . '/?lang=ru',
    );

    foreach ($langs as $lang => $url) {
        echo '<link rel="alternate" hreflang="' . $lang . '" href="' . htmlspecialchars($url) . '">' . "\n    ";
    }

    echo '<link rel="alternate" hreflang="x-default" href="' . htmlspecialchars(getHomeCanonicalUrl()) . '">';
}

function redirectIfSeoDuplicateUrl()
{
    $requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    $scriptName = basename(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '');

    if ($scriptName === 'index.php' && strpos($requestUri, '/index.php') !== false) {
        $target = getHomeCanonicalUrl();
        if (isset($_GET['lang']) && in_array($_GET['lang'], array('tr', 'en', 'ru'), true)) {
            $target .= '?lang=' . $_GET['lang'];
        }

        header('Location: ' . $target, true, 301);
        exit;
    }

    if ($scriptName === 'profile.php' && isset($_GET['lang'])) {
        if (in_array($_GET['lang'], array('tr', 'en', 'ru'), true)) {
            $_SESSION['lang'] = $_GET['lang'];
        }

        $id = trim(isset($_GET['id']) ? $_GET['id'] : '');
        header('Location: ' . getProfileCanonicalUrl($id), true, 301);
        exit;
    }
}

function sendDailyStats() {
    require_once __DIR__ . '/telegram_functions.php';
    $stats = getDailyStats();
    $message = "📊 Günlük Site İstatistikleri\n";
    $message .= "📅 Tarih: " . date('d.m.Y') . "\n\n";
    $message .= "👥 Bugünkü Ziyaretçi: " . $stats['total_visitors'] . "\n";
    $message .= "📄 Sayfa Görüntülemeleri: " . $stats['total_page_views'] . "\n\n";
    $message .= "📋 Sayfalar:\n";
    
    foreach ($stats['pages'] as $page => $count) {
        $message .= "• $page: $count görüntüleme\n";
    }
    
    return sendTelegramMessage(STATS_BOT_TOKEN, STATS_TELEGRAM_ID, $message);
}
