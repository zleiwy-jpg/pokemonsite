<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/telegram_config.php';
require_once __DIR__ . '/../includes/telegram_functions.php';

requireLogin();

$currentLang = getCurrentLanguage();
$conversations = getActiveConversations();
$selectedConversation = isset($_GET['conversation_id']) ? $_GET['conversation_id'] : null;
$conversationHistory = $selectedConversation ? getConversationHistory($selectedConversation) : array();

// Handle sending reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_message']) && $selectedConversation) {
    $replyText = trim($_POST['reply_message']);
    if ($replyText) {
        saveMessage(array(
            'from_bot' => 'admin',
            'telegram_id' => $selectedConversation,
            'user_info' => array('id' => ADMIN_TELEGRAM_ID, 'first_name' => 'Admin'),
            'message' => $replyText,
            'timestamp' => date('Y-m-d H:i:s'),
            'direction' => 'outgoing'
        ));
        
        // Send to customer via customer bot
        $customerMessage = "📩 Admin cavabı:\n\n{$replyText}";
        sendTelegramMessage(CUSTOMER_BOT_TOKEN, $selectedConversation, $customerMessage);
        
        header('Location: telegram_conversations.php?conversation_id=' . $selectedConversation . '&sent=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $currentLang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telegram Söhbətləri - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .conversations-container {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 20px;
            height: calc(100vh - 100px);
        }
        .conversations-list {
            background: var(--bg-card);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-lg);
            overflow-y: auto;
        }
        .conversation-item {
            padding: 15px;
            border-bottom: 1px solid var(--border-strong);
            cursor: pointer;
            transition: background var(--transition);
        }
        .conversation-item:hover {
            background: var(--bg-elevated);
        }
        .conversation-item.active {
            background: var(--bg-elevated);
            border-left: 3px solid var(--gold);
        }
        .conversation-name {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 5px;
        }
        .conversation-preview {
            font-size: 12px;
            color: var(--text-muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .conversation-time {
            font-size: 11px;
            color: var(--text-soft);
        }
        .chat-area {
            display: flex;
            flex-direction: column;
            background: var(--bg-card);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .message {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: var(--radius-md);
            line-height: 1.4;
        }
        .message-incoming {
            background: var(--bg-elevated);
            align-self: flex-start;
        }
        .message-outgoing {
            background: var(--gold);
            color: #000;
            align-self: flex-end;
        }
        .message-time {
            font-size: 11px;
            opacity: 0.7;
            margin-top: 5px;
        }
        .chat-input-area {
            padding: 15px;
            border-top: 1px solid var(--border-strong);
            display: flex;
            gap: 10px;
        }
        .chat-input {
            flex: 1;
            padding: 12px 16px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-md);
            color: var(--text);
            font-size: 14px;
        }
        .chat-input:focus {
            outline: none;
            border-color: var(--gold);
        }
        .send-btn {
            padding: 12px 24px;
            background: var(--gold);
            border: none;
            border-radius: var(--radius-md);
            color: #000;
            font-weight: 600;
            cursor: pointer;
            transition: background var(--transition);
        }
        .send-btn:hover {
            background: var(--gold-dark);
        }
        .empty-state {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--text-muted);
        }
        .success-message {
            background: rgba(76, 175, 80, 0.2);
            color: #4caf50;
            padding: 10px 15px;
            border-radius: var(--radius-sm);
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="site-body">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <main class="page-main">
        <div class="container">
            <div class="section-bar">
                <div class="section-bar-text">
                    <h2>📱 Telegram Söhbətləri</h2>
                    <p>Müştərilərlə söhbət idarə etmə paneli</p>
                </div>
            </div>
            
            <?php if (isset($_GET['sent'])): ?>
                <div class="success-message">✅ Mesaj göndərildi!</div>
            <?php endif; ?>
            
            <div class="conversations-container">
                <div class="conversations-list">
                    <?php if (empty($conversations)): ?>
                        <div class="conversation-item">
                            <div class="conversation-name">Hələ heç söhbət yoxdur</div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($conversations as $conv): ?>
                            <div class="conversation-item <?= $selectedConversation == $conv['telegram_id'] ? 'active' : '' ?>" 
                                 onclick="location.href='telegram_conversations.php?conversation_id=<?= $conv['telegram_id'] ?>'">
                                <div class="conversation-name">
                                    <?= htmlspecialchars((isset($conv['user_info']['first_name']) ? $conv['user_info']['first_name'] : 'Unknown') . ' ' . (isset($conv['user_info']['last_name']) ? $conv['user_info']['last_name'] : '')) ?>
                                </div>
                                <div class="conversation-preview">
                                    <?= htmlspecialchars(substr($conv['message'], 0, 50)) ?>...
                                </div>
                                <div class="conversation-time"><?= $conv['timestamp'] ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div class="chat-area">
                    <?php if ($selectedConversation && !empty($conversationHistory)): ?>
                        <div class="chat-messages">
                            <?php foreach ($conversationHistory as $msg): ?>
                                <div class="message <?= $msg['direction'] === 'incoming' ? 'message-incoming' : 'message-outgoing' ?>">
                                    <div><?= htmlspecialchars($msg['message']) ?></div>
                                    <div class="message-time"><?= $msg['timestamp'] ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <form method="POST" class="chat-input-area">
                            <input type="text" name="reply_message" class="chat-input" placeholder="Cavab yazın..." required>
                            <button type="submit" class="send-btn">Göndər</button>
                        </form>
                    <?php else: ?>
                        <div class="empty-state">
                            <?php if ($selectedConversation): ?>
                                Söhbət yüklənir...
                            <?php else: ?>
                                Söhbət seçin
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
