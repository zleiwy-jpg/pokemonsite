<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/telegram_functions.php';

// Send daily statistics to Telegram
$result = sendDailyStats();

if ($result) {
    echo "Günlük istatistikler başarıyla gönderildi!";
} else {
    echo "Hata: İstatistikler gönderilemedi.";
}
