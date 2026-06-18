<?php
// new_conversation.php - Start a new conversation
session_start();
include('../dbConn.php');

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?error=Please login");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? 'user';

// Get order info if provided
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
$seller_id = isset($_GET['seller_id']) ? (int)$_GET['seller_id'] : 0;

$order = null;
$product = null;
$seller = null;

if($order_id) {
    $order_query = "SELECT o.*, u.fullname as buyer_name 
                    FROM orders o 
                    JOIN users u ON o.user_id = u.id 
                    WHERE o.id = $order_id";
    $order = mysqli_fetch_assoc(mysqli_query($conn, $order_query));
}

if($product_id) {
    $product_query = "SELECT p.*, s.brand_name, s.user_id as seller_user_id 
                      FROM products p 
                      LEFT JOIN sellers s ON p.seller_id = s.id 
                      WHERE p.id = $product_id";
    $product = mysqli_fetch_assoc(mysqli_query($conn, $product_query));
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $conversation_type = mysqli_real_escape_string($conn, $_POST['conversation_type']);
    $recipient_type = $_POST['recipient_type']; // 'admin', 'seller', 'buyer'
    
    // Determine recipient IDs based on user role and selection
    $buyer_id = $user_id;
    $seller_id_val = null;
    $admin_id = null;
    
    if($recipient_type == 'admin') {
        $admin_id = 1; // Default admin ID - adjust as needed
    } elseif($recipient_type == 'seller' && isset($_POST['seller_id'])) {
        $seller_id_val = (int)$_POST['seller_id'];
    } elseif($recipient_type == 'buyer' && isset($_POST['buyer_id'])) {
        $buyer_id = (int)$_POST['buyer_id'];
    }
    
    // Create conversation
    $conv_query = "INSERT INTO conversations (order_id, product_id, buyer_id, seller_id, admin_id, subject, conversation_type) 
                   VALUES ($order_id, $product_id, $buyer_id, " . ($seller_id_val ?: 'NULL') . ", " . ($admin_id ?: 'NULL') . ", '$subject', '$conversation_type')";
    
    if(mysqli_query($conn, $conv_query)) {
        $conversation_id = mysqli_insert_id($conn);
        
        // Send first message
        $sender_type = ($user_role == 'admin') ? 'admin' : (($user_role == 'seller') ? 'seller' : 'buyer');
        $msg_query = "INSERT INTO messages (conversation_id, sender_id, sender_type, message) 
                      VALUES ($conversation_id, $user_id, '$sender_type', '$message')";
        mysqli_query($conn, $msg_query);
        
        $success = "Conversation started successfully!";
        header("Location: conversation.php?id=$conversation_id");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get list of sellers for dropdown (if user is buyer)
$sellers_list = [];
$seller_query = "SELECT s.id, s.brand_name, u.fullname 
                 FROM sellers s 
                 JOIN users u ON s.user_id = u.id";
$seller_result = mysqli_query($conn, $seller_query);
while($row = mysqli_fetch_assoc($seller_result)) {
    $sellers_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>New Message | Pastimes</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        h2 { color: #5a2d82; margin-bottom: 10px; }
        .info-box { background: #f5f5f5; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; margin-top: 15px; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        textarea { min-height: 120px; resize: vertical; }
        .btn-submit { background: #5a2d82; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; margin-top: 20px; width: 100%; }
        .error { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container">
        <h2>Start a New Conversation</h2>
        
        <?php if($order): ?>
            <div class="info-box">
                <strong>📦 Regarding Order #<?php echo $order['id']; ?></strong><br>
                Order Total: R <?php echo number_format($order['total_amount'], 2); ?>
            </div>
        <?php endif; ?>
        
        <?php if($product): ?>
            <div class="info-box">
                <strong>👕 Regarding Product: <?php echo htmlspecialchars($product['product_name'] ?? $product['name']); ?></strong><br>
                Brand: <?php echo htmlspecialchars($product['brand'] ?? $product['brand_name'] ?? 'N/A'); ?>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Subject *</label>
            <input type="text" name="subject" required placeholder="What is this about?">
            
            <label>Conversation Type</label>
            <select name="conversation_type">
                <option value="general">General Question</option>
                <option value="order">Order Related</option>
                <option value="product">Product Related</option>
                <option value="dispute">Dispute/Issue</option>
            </select>
            
            <label>Send to *</label>
            <select name="recipient_type" id="recipientType" required>
                <option value="admin">Administrator</option>
                <?php if($_SESSION['role'] != 'seller'): ?>
                    <option value="seller">Seller</option>
                <?php endif; ?>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <option value="buyer">Buyer/Customer</option>
                <?php endif; ?>
            </select>
            
            <div id="sellerSelect" style="display: none;">
                <label>Select Seller</label>
                <select name="seller_id">
                    <option value="">-- Select a seller --</option>
                    <?php foreach($sellers_list as $s): ?>
                        <option value="<?php echo $s['id']; ?>">
                            <?php echo htmlspecialchars($s['brand_name']); ?> (<?php echo htmlspecialchars($s['fullname']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <label>Message *</label>
            <textarea name="message" required placeholder="Type your message here..."></textarea>
            
            <button type="submit" class="btn-submit">Send Message</button>
        </form>
    </div>
    
    <script>
        document.getElementById('recipientType').addEventListener('change', function() {
            var sellerDiv = document.getElementById('sellerSelect');
            if(this.value === 'seller') {
                sellerDiv.style.display = 'block';
            } else {
                sellerDiv.style.display = 'none';
            }
        });
    </script>
</body>
</html>