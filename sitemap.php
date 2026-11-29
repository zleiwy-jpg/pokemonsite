<?php
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/xml; charset=utf-8');

$images = getImages();
$baseUrl = rtrim(SITE_BASE_URL, '/');
$lastMod = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

echo '<url>';
echo '<loc>' . $baseUrl . '/</loc>';
echo '<lastmod>' . $lastMod . '</lastmod>';
echo '<changefreq>daily</changefreq>';
echo '<priority>1.0</priority>';
echo '</url>';

foreach ($images as $img) {
    $profileId = isset($img['id']) ? $img['id'] : '';
    if ($profileId === '') {
        continue;
    }

    $name = isset($img['title']) ? htmlspecialchars($img['title']) : 'Escort';
    $district = isset($img['district']) ? htmlspecialchars($img['district']) : 'Istanbul';
    $profileUrl = $baseUrl . '/profile.php?id=' . urlencode($profileId);

    echo '<url>';
    echo '<loc>' . $profileUrl . '</loc>';
    echo '<lastmod>' . $lastMod . '</lastmod>';
    echo '<changefreq>weekly</changefreq>';
    echo '<priority>0.8</priority>';

    if (isset($img['filename']) && $img['filename'] !== '') {
        echo '<image:image>';
        echo '<image:loc>' . $baseUrl . '/uploads/' . htmlspecialchars($img['filename']) . '</image:loc>';
        echo '<image:title>' . $name . ' - ' . $district . ' Escort</image:title>';
        echo '<image:caption>' . $name . ' escort profile in ' . $district . '</image:caption>';
        echo '</image:image>';
    }

    echo '</url>';
}

echo '</urlset>';
