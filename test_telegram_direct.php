<?php
// Direct test of Telegram API without functions
$botToken = '8808250122:AAEV0ReRr45xKIAV0INzx6k72fkwAv4lGoA';
$chatId = '7420354029';
$message = "🧪 Test mesajı - Bot işləyir!";

$url = "https://api.telegram.org/bot{$botToken}/sendMessage";

$data = array(
    'chat_id' => $chatId,
    'text' => $message,
    'parse_mode' => 'HTML'
);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$result = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Result: $result\n";

if ($httpCode === 200) {
    echo "✅ Mesaj uğurla göndərildi!";
} else {
    echo "❌ Xəta baş verdi.";
}
