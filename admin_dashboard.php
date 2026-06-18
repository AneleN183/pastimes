<?php
// admin_dashboard.php - Main admin dashboard
session_start();
include('../dbConn.php');  // Adjust path as needed

// Check if admin is logged in
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Get counts for dashboard
$products_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'user'"))['count'];
$pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE status = 'pending'"))['count'];
$orders_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Pastimes</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #5a2d82;
        }
        .admin-header h1 { color: #5a2d82; margin: 0; }
        .admin-nav {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .admin-nav a {
            background: #5a2d82;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s;
        }
        .admin-nav a:hover { background: #48246a; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-card h3 { margin: 0 0 10px 0; color: #666; font-size: 0.9rem; }
        .stat-card .number { font-size: 2.5rem; font-weight: bold; color: #5a2d82; margin: 0; }
        .recent-section {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
        }
        .recent-section h3 { margin-top: 0; color: #5a2d82; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f5f5f5; }
        .btn-small {
            padding: 5px 10px;
            font-size: 0.8rem;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 5px;
        }
        .btn-edit { background: #2196f3; color: white; }
        .btn-delete { background: #c62828; color: white; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Admin Dashboard</h1>
            <div>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> | <a href="../logout.php">Logout</a></div>
        </div>
        
        <!-- Admin Navigation Menu -->
        <div class="admin-nav">
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_products.php">Manage Products</a>
            <a href="admin_users.php">Manage Users</a>
            <a href="admin_orders.php">View Orders</a>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Products</h3>
                <p class="number"><?php echo $products_count; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Users</h3>
                <p class="number"><?php echo $users_count; ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending Verifications</h3>
                <p class="number" style="color: #ff9800;"><?php echo $pending_count; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Orders</h3>
                <p class="number"><?php echo $orders_count; ?></p>
            </div>
        </div>
        
        <!-- Recent Products -->
        <div class="recent-section">
            <h3>Recent Products</h3>
            <?php
            $recent_products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 5");
            if(mysqli_num_rows($recent_products) > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th><th>Actions</th></tr>";
                while($product = mysqli_fetch_assoc($recent_products)) {
                    echo "<tr>";
                    echo "<td>{$product['id']}</td>";
                    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
                    echo "<td>R " . number_format($product['price'], 2) . "</td>";
                    echo "<td>{$product['category']}</td>";
                    echo "<td>
                            <a href='admin_edit_product.php?id={$product['id']}' class='btn-small btn-edit'>Edit</a>
                            <a href='admin_delete_product.php?id={$product['id']}' class='btn-small btn-delete' onclick='return confirm(\"Delete this product?\")'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No products found.</p>";
            }
            ?>
        </div>
        
        <!-- Recent Users -->
        <div class="recent-section">
            <h3>Recent Users</h3>
            <?php
            $recent_users = mysqli_query($conn, "SELECT * FROM users WHERE role = 'user' ORDER BY id DESC LIMIT 5");
            if(mysqli_num_rows($recent_users) > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>Actions</th></tr>";
                while($user = mysqli_fetch_assoc($recent_users)) {
                    echo "<tr>";
                    echo "<td>{$user['id']}</td>";
                    echo "<td>" . htmlspecialchars($user['fullname']) . "</td>";
                    echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                    echo "<td>" . ucfirst($user['status']) . "</td>";
                    echo "<td>
                            <a href='admin_edit_user.php?id={$user['id']}' class='btn-small btn-edit'>Edit</a>
                            <a href='admin_delete_user.php?id={$user['id']}' class='btn-small btn-delete' onclick='return confirm(\"Delete this user?\")'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No users found.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>