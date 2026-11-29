<?php
// Telegram Bot Configuration
define('CUSTOMER_BOT_TOKEN', '8576514418:AAH2btBIARkTq1C7KRdt2nGGvOMSbnatVxE');
define('ADMIN_BOT_TOKEN', '8857458231:AAET79peY5TNRJtKCsujZBxjLFO5H4cD33c');
define('ADMIN_TELEGRAM_ID', '7420354029'); // Your personal Telegram ID

// Database configuration for messages
define('MESSAGES_DB', __DIR__ . '/../data/messages.json');

// Webhook URLs (update these with your actual domain or ngrok URL)
define('CUSTOMER_BOT_WEBHOOK', 'https://your-ngrok-url.ngrok-free.app/telegram/customer_webhook.php');
define('ADMIN_BOT_WEBHOOK', 'https://your-ngrok-url.ngrok-free.app/telegram/admin_webhook.php');
