<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/telegram_functions.php';

// Test Telegram connection
$testMessage = "🧪 Test mesajı - Bot işləyir!";
$result = sendTelegramMessage(STATS_BOT_TOKEN, STATS_TELEGRAM_ID, $testMessage);

if ($result) {
    echo "✅ Test mesajı uğurla göndərildi!";
} else {
    echo "❌ Xəta: Mesaj göndərilə bilmədi.";
    echo "\nBot Token: " . STATS_BOT_TOKEN;
    echo "\nChat ID: " . STATS_TELEGRAM_ID;
}
