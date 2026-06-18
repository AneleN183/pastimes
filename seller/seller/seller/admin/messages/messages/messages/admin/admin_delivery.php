<?php
// admin_delivery.php - Admin manages deliveries
session_start();
include('../dbConn.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Handle delivery update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_delivery'])) {
    $order_id = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['delivery_status']);
    $tracking_number = mysqli_real_escape_string($conn, $_POST['tracking_number']);
    $courier = mysqli_real_escape_string($conn, $_POST['courier']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    // Update order
    $update = "UPDATE orders SET delivery_status = '$status', tracking_number = '$tracking_number', courier = '$courier'";
    if($status == 'delivered') {
        $update .= ", delivered_at = NOW()";
    }
    $update .= " WHERE id = $order_id";
    mysqli_query($conn, $update);
    
    // Add delivery update record
    $insert = "INSERT INTO delivery_updates (order_id, updated_by, status, notes) 
               VALUES ($order_id, {$_SESSION['user_id']}, '$status', '$notes')";
    mysqli_query($conn, $insert);
    
    // Send notification message to buyer
    $subject = "Delivery Update for Order #$order_id";
    $message = "Your order #$order_id has been updated: Status - $status. Courier: $courier, Tracking: $tracking_number";
    
    // Get buyer info
    $order_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user_id FROM orders WHERE id = $order_id"));
    if($order_info) {
        $conv_check = mysqli_query($conn, "SELECT id FROM conversations WHERE order_id = $order_id AND admin_id IS NOT NULL");
        if(mysqli_num_rows($conv_check) > 0) {
            $conv = mysqli_fetch_assoc($conv_check);
            $msg_insert = "INSERT INTO messages (conversation_id, sender_id, sender_type, message) 
                           VALUES ({$conv['id']}, {$_SESSION['user_id']}, 'admin', '$message')";
            mysqli_query($conn, $msg_insert);
        }
    }
    
    $success = "Delivery updated for order #$order_id";
}

// Get orders with delivery status
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$query = "SELECT o.*, u.fullname as buyer_name, u.email as buyer_email 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          ORDER BY o.order_date DESC";
if($status_filter) {
    $query = "SELECT o.*, u.fullname as buyer_name, u.email as buyer_email 
              FROM orders o 
              JOIN users u ON o.user_id = u.id 
              WHERE o.delivery_status = '$status_filter'
              ORDER BY o.order_date DESC";
}
$orders = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delivery Management | Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container { max-width: 1200px; margin: 30px auto; padding: 20px; }
        h1 { color: #5a2d82; }
        .filters { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .filter-btn { padding: 8px 15px; background: #f5f5f5; text-decoration: none; color: #333; border-radius: 20px; }
        .filter-btn.active { background: #5a2d82; color: white; }
        table { width: 100%; background: white; border-collapse: collapse; border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f5f5f5; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; display: inline-block; }
        .status-processing { background: #ff9800; color: white; }
        .status-shipped { background: #2196f3; color: white; }
        .status-delivered { background: #4caf50; color: white; }
        .status-delayed { background: #c62828; color: white; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; max-width: 500px; margin: 100px auto; padding: 20px; border-radius: 12px; }
        .btn-update { background: #5a2d82; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="admin-container">
        <h1>📦 Delivery Management</h1>
        
        <div class="filters">
            <a href="admin_delivery.php" class="filter-btn <?php echo !$status_filter ? 'active' : ''; ?>">All Orders</a>
            <a href="?status=processing" class="filter-btn <?php echo $status_filter == 'processing' ? 'active' : ''; ?>">Processing</a>
            <a href="?status=shipped" class="filter-btn <?php echo $status_filter == 'shipped' ? 'active' : ''; ?>">Shipped</a>
            <a href="?status=in_transit" class="filter-btn <?php echo $status_filter == 'in_transit' ? 'active' : ''; ?>">In Transit</a>
            <a href="?status=delivered" class="filter-btn <?php echo $status_filter == 'delivered' ? 'active' : ''; ?>">Delivered</a>
            <a href="?status=delayed" class="filter-btn <?php echo $status_filter == 'delayed' ? 'active' : ''; ?>">Delayed</a>
        </div>
        
        <?php if(isset($success)): ?>
            <div style="background:#e8f5e9; color:#2e7d32; padding:10px; border-radius:6px; margin-bottom:20px;">
                ✅ <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Buyer</th>
                    <th>Total</th>
                    <th>Order Date</th>
                    <th>Delivery Status</th>
                    <th>Tracking</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo htmlspecialchars($order['buyer_name']); ?><br>
                        <small><?php echo htmlspecialchars($order['buyer_email']); ?></small>
                    </td>
                    <td>R <?php echo number_format($order['total_amount'], 2); ?></td>
                    <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                    <td>
                        <span class="status status-<?php echo $order['delivery_status'] ?: 'processing'; ?>">
                            <?php echo ucfirst($order['delivery_status'] ?: 'Processing'); ?>
                        </span>
                    </td>
                    <td>
                        <?php if($order['tracking_number']): ?>
                            <?php echo htmlspecialchars($order['tracking_number']); ?><br>
                            <small><?php echo htmlspecialchars($order['courier']); ?></small>
                        <?php else: ?>
                            Not set
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn-update" onclick="openModal(<?php echo $order['id']; ?>, '<?php echo $order['delivery_status']; ?>', '<?php echo addslashes($order['tracking_number']); ?>', '<?php echo addslashes($order['courier']); ?>')">Update</button>
                        <a href="../messages/new_conversation.php?order_id=<?php echo $order['id']; ?>" style="display: inline-block; margin-left: 10px; color: #2196f3;">Message Buyer</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Modal for updating delivery -->
    <div id="deliveryModal" class="modal">
        <div class="modal-content">
            <h3>Update Delivery Status</h3>
            <form method="POST">
                <input type="hidden" name="order_id" id="modal_order_id">
                <div class="form-group">
                    <label>Delivery Status</label>
                    <select name="delivery_status" id="modal_status" required>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="in_transit">In Transit</option>
                        <option value="delivered">Delivered</option>
                        <option value="delayed">Delayed / Problem</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Courier</label>
                    <input type="text" name="courier" id="modal_courier" placeholder="e.g., DHL, FedEx, Courier Guy">
                </div>
                <div class="form-group">
                    <label>Tracking Number</label>
                    <input type="text" name="tracking_number" id="modal_tracking" placeholder="Enter tracking number">
                </div>
                <div class="form-group">
                    <label>Notes / Update Message</label>
                    <textarea name="notes" rows="3" placeholder="Message to buyer about this update..."></textarea>
                </div>
                <button type="submit" name="update_delivery" style="background:#5a2d82; color:white; padding:10px 20px; border:none; border-radius:6px; cursor:pointer;">Update Delivery</button>
                <button type="button" onclick="closeModal()" style="margin-left:10px; padding:10px 20px; cursor:pointer;">Cancel</button>
            </form>
        </div>
    </div>
    
    <script>
        function openModal(orderId, status, tracking, courier) {
            document.getElementById('modal_order_id').value = orderId;
            document.getElementById('modal_status').value = status || 'processing';
            document.getElementById('modal_tracking').value = tracking || '';
            document.getElementById('modal_courier').value = courier || '';
            document.getElementById('deliveryModal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('deliveryModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('deliveryModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>