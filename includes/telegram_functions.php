<?php

// Send message via Telegram API
function sendTelegramMessage($botToken, $chatId, $text, $replyMarkup = null)
{
    $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
    
    $data = array(
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML'
    );
    
    if ($replyMarkup) {
        $data['reply_markup'] = json_encode($replyMarkup);
    }
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return $httpCode === 200;
}

// Answer callback query
function answerCallbackQuery($botToken, $callbackId, $text = null)
{
    $url = "https://api.telegram.org/bot{$botToken}/answerCallbackQuery";
    
    $data = array(
        'callback_query_id' => $callbackId
    );
    
    if ($text) {
        $data['text'] = $text;
    }
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return $httpCode === 200;
}

// Save message to database
function saveMessage($messageData)
{
    $messages = getMessages();
    $messages[] = $messageData;
    
    $dir = dirname(MESSAGES_DB);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    return file_put_contents(MESSAGES_DB, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

// Get all messages
function getMessages()
{
    if (!file_exists(MESSAGES_DB)) {
        return array();
    }
    $data = json_decode(file_get_contents(MESSAGES_DB), true);
    return is_array($data) ? $data : array();
}

// Get active conversations (unique customer IDs)
function getActiveConversations()
{
    $messages = getMessages();
    $conversations = array();
    $seenIds = array();
    
    // Sort by timestamp descending
    usort($messages, function($a, $b) {
        return strtotime($b['timestamp']) - strtotime($a['timestamp']);
    });
    
    foreach ($messages as $msg) {
        $customerId = $msg['telegram_id'];
        if (!in_array($customerId, $seenIds) && $msg['from_bot'] === 'customer') {
            $seenIds[] = $customerId;
            $conversations[] = $msg;
        }
    }
    
    return $conversations;
}

// Get conversation history for a specific customer
function getConversationHistory($telegramId)
{
    $messages = getMessages();
    $conversation = array_filter($messages, function($msg) { return $msg['telegram_id'] == $telegramId; });
    
    // Sort by timestamp ascending
    usort($conversation, function($a, $b) {
        return strtotime($a['timestamp']) - strtotime($b['timestamp']);
    });
    
    return array_values($conversation);
}

// Set webhook for bot
function setWebhook($botToken, $webhookUrl)
{
    $url = "https://api.telegram.org/bot{$botToken}/setWebhook";
    
    $data = array('url' => $webhookUrl);
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return $httpCode === 200;
}

// Get webhook info
function getWebhookInfo($botToken)
{
    $url = "https://api.telegram.org/bot{$botToken}/getWebhookInfo";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $result = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($result, true);
}
