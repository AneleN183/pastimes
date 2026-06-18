<?php
// conversation.php - View a specific conversation
session_start();
include('../dbConn.php');

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?error=Please login");
    exit();
}

$user_id = $_SESSION['user_id'];
$conversation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get conversation details
$conv_query = "SELECT c.*, 
               buyer.fullname as buyer_name, buyer.email as buyer_email,
               seller.brand_name as seller_name, seller.id as seller_id,
               admin.username as admin_name
               FROM conversations c
               LEFT JOIN users buyer ON c.buyer_id = buyer.id
               LEFT JOIN sellers seller ON c.seller_id = seller.id
               LEFT JOIN users admin ON c.admin_id = admin.id
               WHERE c.id = $conversation_id";
$conv_result = mysqli_query($conn, $conv_query);
$conversation = mysqli_fetch_assoc($conv_result);

if(!$conversation) {
    header("Location: conversations.php?error=Conversation not found");
    exit();
}

// Check if user is part of this conversation
$is_participant = ($user_id == $conversation['buyer_id'] || 
                   ($conversation['seller_id'] && $user_id == $conversation['seller_id']) ||
                   $user_id == $conversation['admin_id']);

if(!$is_participant && $_SESSION['role'] != 'admin') {
    header("Location: conversations.php?error=Access denied");
    exit();
}

// Mark messages as read
$update_read = "UPDATE messages SET is_read = 1, read_at = NOW() 
                WHERE conversation_id = $conversation_id AND sender_id != $user_id";
mysqli_query($conn, $update_read);

// Handle sending new message
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $sender_type = ($_SESSION['role'] == 'admin') ? 'admin' : (($_SESSION['role'] == 'seller') ? 'seller' : 'buyer');
    
    $insert = "INSERT INTO messages (conversation_id, sender_id, sender_type, message) 
               VALUES ($conversation_id, $user_id, '$sender_type', '$message')";
    
    if(mysqli_query($conn, $insert)) {
        // Update conversation timestamp
        mysqli_query($conn, "UPDATE conversations SET updated_at = NOW() WHERE id = $conversation_id");
        header("Location: conversation.php?id=$conversation_id");
        exit();
    }
}

// Get all messages
$messages_query = "SELECT m.*, u.fullname as sender_name 
                   FROM messages m 
                   LEFT JOIN users u ON m.sender_id = u.id 
                   WHERE m.conversation_id = $conversation_id 
                   ORDER BY m.sent_at ASC";
$messages = mysqli_query($conn, $messages_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Conversation | Pastimes</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .container { max-width: 800px; margin: 30px auto; }
        .conversation-header { background: white; padding: 20px; border-radius: 12px 12px 0 0; border-bottom: 2px solid #5a2d82; }
        .conversation-header h2 { margin: 0 0 5px 0; color: #5a2d82; }
        .conversation-meta { color: #666; font-size: 0.9rem; }
        .messages-container { background: #f5f5f5; padding: 20px; min-height: 400px; max-height: 500px; overflow-y: auto; }
        .message { margin-bottom: 20px; display: flex; }
        .message-right { justify-content: flex-end; }
        .message-bubble { max-width: 70%; padding: 12px 15px; border-radius: 18px; position: relative; }
        .message-left .message-bubble { background: white; border-radius: 18px 18px 18px 4px; }
        .message-right .message-bubble { background: #5a2d82; color: white; border-radius: 18px 18px 4px 18px; }
        .message-sender { font-size: 0.75rem; margin-bottom: 4px; font-weight: bold; }
        .message-text { word-wrap: break-word; }
        .message-time { font-size: 0.7rem; margin-top: 5px; opacity: 0.7; text-align: right; }
        .message-input-area { background: white; padding: 20px; border-radius: 0 0 12px 12px; }
        .message-input-area textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; resize: vertical; font-family: inherit; }
        .btn-send { background: #5a2d82; color: white; padding: 10px 25px; border: none; border-radius: 6px; cursor: pointer; margin-top: 10px; }
        .back-link { display: inline-block; margin-bottom: 15px; color: #5a2d82; text-decoration: none; }
        .participant-info { background: #e8f5e9; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container">
        <a href="conversations.php" class="back-link">← Back to Conversations</a>
        
        <div class="conversation-header">
            <h2><?php echo htmlspecialchars($conversation['subject']); ?></h2>
            <div class="conversation-meta">
                <?php if($conversation['order_id']): ?>
                    📦 Order #<?php echo $conversation['order_id']; ?> •
                <?php endif; ?>
                Status: <?php echo ucfirst($conversation['status']); ?>
                <?php if($conversation['status'] == 'closed'): ?>
                    (Conversation is closed)
                <?php endif; ?>
            </div>
        </div>
        
        <div class="participant-info">
            💬 Conversation between: 
            <?php 
            $participants = [];
            if($conversation['buyer_name']) $participants[] = "Buyer: " . htmlspecialchars($conversation['buyer_name']);
            if($conversation['seller_name']) $participants[] = "Seller: " . htmlspecialchars($conversation['seller_name']);
            if($conversation['admin_name']) $participants[] = "Admin: " . htmlspecialchars($conversation['admin_name']);
            echo implode(' • ', $participants);
            ?>
        </div>
        
        <div class="messages-container" id="messagesContainer">
            <?php if(mysqli_num_rows($messages) > 0): ?>
                <?php while($msg = mysqli_fetch_assoc($messages)): ?>
                    <?php $is_me = ($msg['sender_id'] == $user_id); ?>
                    <div class="message <?php echo $is_me ? 'message-right' : 'message-left'; ?>">
                        <div class="message-bubble">
                            <?php if(!$is_me): ?>
                                <div class="message-sender">
                                    <?php 
                                    if($msg['sender_type'] == 'admin') echo "👑 Admin";
                                    elseif($msg['sender_type'] == 'seller') echo "🏪 Seller";
                                    else echo "👤 Buyer";
                                    ?>
                                </div>
                            <?php endif; ?>
                            <div class="message-text"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></div>
                            <div class="message-time"><?php echo date('M d, g:i A', strtotime($msg['sent_at'])); ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; color: #999; padding: 40px;">No messages yet. Start the conversation!</div>
            <?php endif; ?>
        </div>
        
        <?php if($conversation['status'] == 'open'): ?>
            <div class="message-input-area">
                <form method="POST">
                    <textarea name="message" placeholder="Type your message here..." required></textarea>
                    <button type="submit" class="btn-send">Send Message</button>
                </form>
            </div>
        <?php else: ?>
            <div style="background: #f5f5f5; padding: 15px; text-align: center; border-radius: 0 0 12px 12px; color: #666;">
                This conversation is closed. Start a new conversation if you need further assistance.
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Auto-scroll to bottom of messages
        var container = document.getElementById('messagesContainer');
        container.scrollTop = container.scrollHeight;
    </script>
</body>
</html>