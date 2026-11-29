<?php
// Get updates from bot to find correct chat ID
$botToken = '8808250122:AAEV0ReRr45xKIAV0INzx6k72fkwAv4lGoA';

$url = "https://api.telegram.org/bot{$botToken}/getUpdates";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$result = curl_exec($ch);
curl_close($ch);

echo "Bot Updates:\n";
echo $result . "\n";

$data = json_decode($result, true);
if ($data['ok']) {
    echo "\n✅ Bot updates alındı!\n";
    if (!empty($data['result'])) {
        echo "Son mesajın Chat ID-si: " . $data['result'][0]['message']['chat']['id'] . "\n";
    } else {
        echo "❌ Hələ heç mesaj yoxdur. Bot-a mesaj göndərin.\n";
    }
} else {
    echo "❌ Xəta baş verdi.\n";
}
