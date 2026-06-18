<?php
// report_condition.php - Buyer reports issue with received item
session_start();
include('../dbConn.php');

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?error=Please login");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Get order details
$order_query = "SELECT o.*, u.fullname as seller_name 
                FROM orders o 
                LEFT JOIN users u ON o.seller_id = u.id 
                WHERE o.id = $order_id AND o.user_id = $user_id";
$order = mysqli_fetch_assoc(mysqli_query($conn, $order_query));

if(!$order) {
    header("Location: ../account/orders.php?error=Order not found");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = (int)$_POST['product_id'];
    $reported_condition = mysqli_real_escape_string($conn, $_POST['reported_condition']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Handle image upload
    $image = null;
    if(isset($_FILES['evidence']) && $_FILES['evidence']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['evidence']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $new_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $filename);
            $upload_path = '../images/reports/' . $new_filename;
            
            // Create directory if it doesn't exist
            if(!file_exists('../images/reports')) {
                mkdir('../images/reports', 0777, true);
            }
            
            if(move_uploaded_file($_FILES['evidence']['tmp_name'], $upload_path)) {
                $image = 'images/reports/' . $new_filename;
            }
        }
    }
    
    $insert = "INSERT INTO condition_reports (order_id, product_id, reported_by, reported_condition, description, image_evidence) 
               VALUES ($order_id, $product_id, $user_id, '$reported_condition', '$description', " . ($image ? "'$image'" : "NULL") . ")";
    
    if(mysqli_query($conn, $insert)) {
        // Create conversation with admin about this issue
        $subject = "Condition Issue - Order #$order_id";
        $message = "Buyer reported a condition issue for Order #$order_id.\n\nReported Condition: $reported_condition\nDescription: $description";
        
        $conv_query = "INSERT INTO conversations (order_id, buyer_id, subject, conversation_type, status) 
                       VALUES ($order_id, $user_id, '$subject', 'dispute', 'open')";
        mysqli_query($conn, $conv_query);
        
        $conversation_id = mysqli_insert_id($conn);
        $msg_query = "INSERT INTO messages (conversation_id, sender_id, sender_type, message) 
                      VALUES ($conversation_id, $user_id, 'buyer', '$message')";
        mysqli_query($conn, $msg_query);
        
        $success = "Your report has been submitted. Admin will review it and contact you shortly.";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get products from this order
$products_query = "SELECT * FROM products WHERE id IN (SELECT product_id FROM order_items WHERE order_id = $order_id)";
$products = mysqli_query($conn, $products_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Report Item Condition | Pastimes</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        h2 { color: #5a2d82; }
        .order-info { background: #f5f5f5; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; margin-top: 15px; }
        select, textarea, input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        textarea { min-height: 100px; resize: vertical; }
        .btn-submit { background: #c62828; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; margin-top: 20px; width: 100%; }
        .success { background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
        .error { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container">
        <h2>⚠️ Report Item Condition Issue</h2>
        
        <div class="order-info">
            <strong>Order #<?php echo $order['id']; ?></strong><br>
            Order Date: <?php echo date('M d, Y', strtotime($order['order_date'])); ?><br>
            Total: R <?php echo number_format($order['total_amount'], 2); ?>
        </div>
        
        <?php if($success): ?>
            <div class="success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <label>Which item has an issue?</label>
            <select name="product_id" required>
                <option value="">Select item</option>
                <?php while($product = mysqli_fetch_assoc($products)): ?>
                    <option value="<?php echo $product['id']; ?>">
                        <?php echo htmlspecialchars($product['name']); ?> - R <?php echo number_format($product['price'], 2); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            
            <label>What is the issue?</label>
            <select name="reported_condition" required>
                <option value="">Select issue type</option>
                <option value="damaged">Item arrived damaged</option>
                <option value="not_as_described">Item not as described</option>
                <option value="wrong_item">Wrong item received</option>
                <option value="missing_parts">Missing parts/accessories</option>
                <option value="poor_quality">Poor quality</option>
            </select>
            
            <label>Detailed Description *</label>
            <textarea name="description" required placeholder="Please describe the issue in detail. Include what was expected vs what you received."></textarea>
            
            <label>Upload Photo Evidence</label>
            <input type="file" name="evidence" accept="image/*">
            <small>Please upload clear photos showing the issue</small>
            
            <button type="submit" class="btn-submit">Submit Report</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="../account/orders.php">← Back to My Orders</a>
        </p>
    </div>
</body>
</html>