<?php
// seller_dashboard.php - Seller's main dashboard
session_start();
include('../dbConn.php');

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?error=Please login");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if user is a seller
$seller_query = "SELECT * FROM sellers WHERE user_id = $user_id";
$seller_result = mysqli_query($conn, $seller_query);
$is_seller = mysqli_num_rows($seller_result) > 0;
$seller = mysqli_fetch_assoc($seller_result);

// Check for pending seller request
$pending_query = "SELECT * FROM seller_requests WHERE user_id = $user_id AND status = 'pending'";
$has_pending = mysqli_num_rows(mysqli_query($conn, $pending_query)) > 0;

// Get product requests by this seller
$product_requests_query = "SELECT * FROM product_requests WHERE user_id = $user_id ORDER BY submission_date DESC";
$product_requests = mysqli_query($conn, $product_requests_query);

// Get approved products
if($is_seller) {
    $approved_products = mysqli_query($conn, "SELECT * FROM products WHERE seller_id = {$seller['id']} ORDER BY id DESC");
}

// Get statistics
$pending_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM product_requests WHERE user_id = $user_id AND status = 'pending'"));
$approved_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM product_requests WHERE user_id = $user_id AND status = 'approved'"));
$denied_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM product_requests WHERE user_id = $user_id AND status = 'denied'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Seller Dashboard | Pastimes</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .dashboard-container { max-width: 1200px; margin: 30px auto; padding: 20px; }
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .dashboard-header h1 { color: #5a2d82; margin: 0; }
        .btn-add { background: #4caf50; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stat-card .number { font-size: 2rem; font-weight: bold; color: #5a2d82; margin: 10px 0; }
        .stat-card .label { color: #666; }
        .section { background: white; border-radius: 12px; padding: 20px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .section h2 { color: #5a2d82; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f5f5f5; }
        .status-pending { background: #ff9800; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; }
        .status-approved { background: #4caf50; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; }
        .status-denied { background: #c62828; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; }
        .pending-notice { background: #fff3e0; border-left: 4px solid #ff9800; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        .not-seller { text-align: center; padding: 60px; background: white; border-radius: 12px; }
        .btn-request { background: #5a2d82; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; display: inline-block; margin-top: 20px; }
        .product-image { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Seller Dashboard</h1>
            <?php if($is_seller): ?>
                <a href="add_product_request.php" class="btn-add">+ Add New Product</a>
            <?php endif; ?>
        </div>
        
        <?php if(!$is_seller && !$has_pending): ?>
            <!-- Not a seller - show request option -->
            <div class="not-seller">
                <h2>Become a Seller on Pastimes</h2>
                <p>Share your vintage treasures with our community!</p>
                <a href="request_to_sell.php" class="btn-request">Request to Become a Seller →</a>
            </div>
            
        <?php elseif(!$is_seller && $has_pending): ?>
            <!-- Pending seller request -->
            <div class="pending-notice">
                <strong>⏳ Your seller request is pending review!</strong><br>
                Our admin team will review your application and notify you once approved.
                This usually takes 1-2 business days.
            </div>
            
        <?php elseif($is_seller): ?>
            <!-- Seller stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="number"><?php echo $pending_count; ?></div>
                    <div class="label">Pending Products</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $approved_count; ?></div>
                    <div class="label">Approved Products</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $denied_count; ?></div>
                    <div class="label">Denied Products</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $seller['total_sold']; ?></div>
                    <div class="label">Items Sold</div>
                </div>
            </div>
            
            <!-- Pending Product Requests -->
            <div class="section">
                <h2>📤 Pending Product Requests</h2>
                <?php
                $pending_products = mysqli_query($conn, "SELECT * FROM product_requests WHERE user_id = $user_id AND status = 'pending' ORDER BY submission_date DESC");
                if(mysqli_num_rows($pending_products) > 0):
                ?>
                <table>
                    <thead>
                        <tr><th>Image</th><th>Name</th><th>Brand</th><th>Price</th><th>Submitted</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php while($product = mysqli_fetch_assoc($pending_products)): ?>
                        <tr>
                            <td><img src="../<?php echo $product['image']; ?>" class="product-image" onerror="this.src='../images/placeholder.jpg'"></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['brand']); ?></td>
                            <td>R <?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo date('M d, Y', strtotime($product['submission_date'])); ?></td>
                            <td><span class="status-pending">Pending Review</span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p>No pending product requests.</p>
                <?php endif; ?>
            </div>
            
            <!-- Approved Products (Live on Store) -->
            <div class="section">
                <h2>✅ Your Products on Sale</h2>
                <?php if(isset($approved_products) && mysqli_num_rows($approved_products) > 0): ?>
                <table>
                    <thead>
                        <tr><th>Image</th><th>Name</th><th>Brand</th><th>Price</th><th>Sold</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php while($product = mysqli_fetch_assoc($approved_products)): ?>
                        <tr>
                            <td><img src="../<?php echo $product['image']; ?>" class="product-image" onerror="this.src='../images/placeholder.jpg'"></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['brand'] ?? 'N/A'); ?></td>
                            <td>R <?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td><a href="edit_product.php?id=<?php echo $product['id']; ?>" style="color: #2196f3;">Edit</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p>No products on sale yet. <a href="add_product_request.php">Add your first product →</a></p>
                <?php endif; ?>
            </div>
            
            <!-- Denied Products -->
            <?php
            $denied_products = mysqli_query($conn, "SELECT * FROM product_requests WHERE user_id = $user_id AND status = 'denied' ORDER BY submission_date DESC LIMIT 5");
            if(mysqli_num_rows($denied_products) > 0):
            ?>
            <div class="section">
                <h2>❌ Denied Products</h2>
                <table>
                    <thead>
                        <tr><th>Name</th><th>Reason</th><th>Submitted</th></tr>
                    </thead>
                    <tbody>
                        <?php while($product = mysqli_fetch_assoc($denied_products)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['admin_notes']) ?: 'No reason provided'; ?></td>
                            <td><?php echo date('M d, Y', strtotime($product['submission_date'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
            
        <?php endif; ?>
    </div>
</body>
</html>