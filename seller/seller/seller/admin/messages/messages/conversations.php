<?php
// conversations.php - View all user's conversations
session_start();
include('../dbConn.php');

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?error=Please login");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? 'user';

// Get conversations where user is participant
$query = "SELECT c.*, 
          (SELECT COUNT(*) FROM messages WHERE conversation_id = c.id AND is_read = 0 AND sender_id != $user_id) as unread_count,
          (SELECT message FROM messages WHERE conversation_id = c.id ORDER BY sent_at DESC LIMIT 1) as last_message,
          (SELECT sent_at FROM messages WHERE conversation_id = c.id ORDER BY sent_at DESC LIMIT 1) as last_message_time,
          buyer.fullname as buyer_name,
          seller.brand_name as seller_name
          FROM conversations c
          LEFT JOIN users buyer ON c.buyer_id = buyer.id
          LEFT JOIN sellers seller ON c.seller_id = seller.id
          WHERE c.buyer_id = $user_id OR c.seller_id IN (SELECT id FROM sellers WHERE user_id = $user_id) OR c.admin_id = $user_id
          ORDER BY updated_at DESC";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Conversations | Pastimes</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .container { max-width: 900px; margin: 30px auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        h1 { color: #5a2d82; margin: 0; }
        .btn-new { background: #5a2d82; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; }
        .conversation-list { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .conversation-item { display: flex; padding: 20px; border-bottom: 1px solid #eee; text-decoration: none; color: #333; transition: background 0.3s; }
        .conversation-item:hover { background: #f9f9f9; }
        .conversation-avatar { width: 50px; height: 50px; background: #5a2d82; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-right: 15px; }
        .conversation-details { flex: 1; }
        .conversation-subject { font-weight: bold; margin-bottom: 5px; }
        .conversation-preview { color: #666; font-size: 0.9rem; }
        .conversation-meta { text-align: right; min-width: 120px; }
        .conversation-date { font-size: 0.8rem; color: #999; }
        .unread-badge { background: #c62828; color: white; border-radius: 12px; padding: 2px 8px; font-size: 0.7rem; margin-top: 5px; display: inline-block; }
        .status-badge { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 0.7rem; margin-left: 10px; }
        .status-open { background: #4caf50; color: white; }
        .status-closed { background: #999; color: white; }
        .empty { text-align: center; padding: 60px; background: white; border-radius: 12px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container">
        <div class="header">
            <h1>My Conversations</h1>
            <a href="new_conversation.php" class="btn-new">+ New Message</a>
        </div>
        
        <?php if(mysqli_num_rows($result) > 0): ?>
            <div class="conversation-list">
                <?php while($conv = mysqli_fetch_assoc($result)): ?>
                    <a href="conversation.php?id=<?php echo $conv['id']; ?>" class="conversation-item">
                        <div class="conversation-avatar">
                            <?php 
                            if($conv['conversation_type'] == 'order') echo "📦";
                            elseif($conv['conversation_type'] == 'product') echo "👕";
                            elseif($conv['conversation_type'] == 'dispute') echo "⚠️";
                            else echo "💬";
                            ?>
                        </div>
                        <div class="conversation-details">
                            <div class="conversation-subject">
                                <?php echo htmlspecialchars($conv['subject']); ?>
                                <span class="status-badge status-<?php echo $conv['status']; ?>">
                                    <?php echo ucfirst($conv['status']); ?>
                                </span>
                            </div>
                            <div class="conversation-preview">
                                <?php echo htmlspecialchars(substr($conv['last_message'], 0, 80)); ?>
                                <?php echo strlen($conv['last_message']) > 80 ? '...' : ''; ?>
                            </div>
                            <div class="conversation-preview" style="font-size: 0.8rem; color: #999; margin-top: 5px;">
                                With: 
                                <?php 
                                if($conv['buyer_name'] && $conv['buyer_name'] != $_SESSION['username']) echo "Buyer: " . htmlspecialchars($conv['buyer_name']);
                                if($conv['seller_name'] && $conv['seller_name'] != ($_SESSION['brand_name'] ?? '')) echo "Seller: " . htmlspecialchars($conv['seller_name']);
                                if(!$conv['buyer_name'] && !$conv['seller_name']) echo "Admin";
                                ?>
                            </div>
                        </div>
                        <div class="conversation-meta">
                            <div class="conversation-date">
                                <?php echo date('M d, g:i A', strtotime($conv['last_message_time'])); ?>
                            </div>
                            <?php if($conv['unread_count'] > 0): ?>
                                <div class="unread-badge"><?php echo $conv['unread_count']; ?> new</div>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty">
                <p>📭 No conversations yet</p>
                <p style="color: #666;">Start a new conversation with admin or sellers</p>
                <a href="new_conversation.php" class="btn-new" style="display: inline-block; margin-top: 15px;">Start a Conversation</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>