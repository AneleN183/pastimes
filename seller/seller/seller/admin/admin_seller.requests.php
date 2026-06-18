<?php
// admin_seller_requests.php - Admin reviews seller requests
session_start();
include('../dbConn.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Handle approval/denial
if(isset($_GET['action']) && isset($_GET['id'])) {
    $request_id = (int)$_GET['id'];
    $action = $_GET['action'];
    $admin_id = $_SESSION['user_id'];
    
    $request_query = "SELECT * FROM seller_requests WHERE id = $request_id";
    $request = mysqli_fetch_assoc(mysqli_query($conn, $request_query));
    
    if($request) {
        if($action == 'approve') {
            // Add to sellers table
            $insert_seller = "INSERT INTO sellers (user_id, brand_name, store_name, phone, business_address) 
                              VALUES ({$request['user_id']}, '{$request['brand_name']}', '{$request['store_name']}', 
                              '{$request['phone']}', '{$request['business_address']}')";
            mysqli_query($conn, $insert_seller);
            
            // Update request status
            $update = "UPDATE seller_requests SET status = 'approved', reviewed_by = $admin_id, review_date = NOW() WHERE id = $request_id";
            mysqli_query($conn, $update);
            
            header("Location: admin_seller_requests.php?message=Seller request approved");
        } elseif($action == 'deny') {
            $update = "UPDATE seller_requests SET status = 'denied', reviewed_by = $admin_id, review_date = NOW() WHERE id = $request_id";
            mysqli_query($conn, $update);
            header("Location: admin_seller_requests.php?message=Seller request denied");
        }
        exit();
    }
}

$pending_requests = mysqli_query($conn, "SELECT sr.*, u.fullname, u.email 
                                         FROM seller_requests sr 
                                         JOIN users u ON sr.user_id = u.id 
                                         WHERE sr.status = 'pending' 
                                         ORDER BY sr.request_date DESC");
$approved_requests = mysqli_query($conn, "SELECT sr.*, u.fullname, u.email 
                                          FROM seller_requests sr 
                                          JOIN users u ON sr.user_id = u.id 
                                          WHERE sr.status = 'approved' 
                                          ORDER BY sr.request_date DESC LIMIT 20");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Seller Requests | Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container { max-width: 1000px; margin: 30px auto; padding: 20px; }
        .section { background: white; border-radius: 12px; padding: 20px; margin-bottom: 30px; }
        .section h2 { color: #5a2d82; margin-top: 0; }
        .request-card { border: 1px solid #eee; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .request-card h3 { margin: 0 0 5px 0; color: #333; }
        .request-details { color: #666; font-size: 0.9rem; margin: 10px 0; }
        .btn-approve { background: #4caf50; color: white; padding: 8px 20px; text-decoration: none; border-radius: 4px; margin-right: 10px; }
        .btn-deny { background: #c62828; color: white; padding: 8px 20px; text-decoration: none; border-radius: 4px; }
        .status-approved { color: #4caf50; font-weight: bold; }
        .status-denied { color: #c62828; font-weight: bold; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="admin-container">
        <h1>Seller Requests</h1>
        
        <!-- Pending Requests -->
        <div class="section">
            <h2>⏳ Pending Seller Requests</h2>
            <?php if(mysqli_num_rows($pending_requests) > 0): ?>
                <?php while($req = mysqli_fetch_assoc($pending_requests)): ?>
                    <div class="request-card">
                        <h3><?php echo htmlspecialchars($req['brand_name']); ?></h3>
                        <p><strong>Seller:</strong> <?php echo htmlspecialchars($req['fullname']); ?> (<?php echo htmlspecialchars($req['email']); ?>)</p>
                        <div class="request-details">
                            <strong>Store Name:</strong> <?php echo htmlspecialchars($req['store_name'] ?: 'Not specified'); ?><br>
                            <strong>Phone:</strong> <?php echo htmlspecialchars($req['phone']); ?><br>
                            <strong>Address:</strong> <?php echo htmlspecialchars($req['business_address'] ?: 'Not specified'); ?><br>
                            <strong>Requested:</strong> <?php echo date('M d, Y g:i A', strtotime($req['request_date'])); ?>
                        </div>
                        <div style="margin-top: 15px;">
                            <a href="?action=approve&id=<?php echo $req['id']; ?>" class="btn-approve" onclick="return confirm('Approve this seller?')">✓ Approve Seller</a>
                            <a href="?action=deny&id=<?php echo $req['id']; ?>" class="btn-deny" onclick="return confirm('Deny this seller request?')">✗ Deny</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No pending seller requests.</p>
            <?php endif; ?>
        </div>
        
        <!-- Recently Approved -->
        <div class="section">
            <h2>✅ Recently Approved Sellers</h2>
            <?php if(mysqli_num_rows($approved_requests) > 0): ?>
                <table style="width:100%">
                    <thead><tr><th>Brand</th><th>Seller</th><