<?php
// admin_reports.php - Admin views condition reports
session_start();
include('../dbConn.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Handle resolution update
if(isset($_GET['resolve'])) {
    $report_id = (int)$_GET['resolve'];
    $resolution_status = $_GET['resolution_status'];
    
    $update = "UPDATE condition_reports SET resolution_status = '$resolution_status', resolved_at = NOW() WHERE id = $report_id";
    mysqli_query($conn, $update);
    header("Location: admin_reports.php?message=Report resolved");
    exit();
}

$reports_query = "SELECT cr.*, o.id as order_id, u.fullname as buyer_name, u.email as buyer_email,
                  p.name as product_name
                  FROM condition_reports cr
                  JOIN orders o ON cr.order_id = o.id
                  JOIN users u ON cr.reported_by = u.id
                  JOIN products p ON cr.product_id = p.id
                  ORDER BY cr.reported_at DESC";
$reports = mysqli_query($conn, $reports_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Condition Reports | Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container { max-width: 1200px; margin: 30px auto; padding: 20px; }
        h1 { color: #5a2d82; }
        .report-card { background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .report-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        .order-id { font-weight: bold; color: #5a2d82; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; }
        .status-pending { background: #ff9800; color: white; }
        .status-investigating { background: #2196f3; color: white; }
        .status-resolved { background: #4caf50; color: white; }
        .status-refunded { background: #c62828; color: white; }
        .evidence-img { max-width: 200px; margin-top: 10px; border-radius: 8px; }
        .btn-resolve { background: #5a2d82; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; margin-right: 10px; }
        .btn-message { background: #2196f3; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="admin-container">
        <h1>📋 Condition Reports & Disputes</h1>
        
        <?php if(isset($_GET['message'])): ?>
            <div style="background:#e8f5e9; color:#2e7d32; padding:10px; border-radius:6px; margin-bottom:20px;">
                ✅ <?php echo $_GET['message']; ?>
            </div>
        <?php endif; ?>
        
        <?php if(mysqli_num_rows($reports) > 0): ?>
            <?php while($report = mysqli_fetch_assoc($reports)): ?>
                <div class="report-card">
                    <div class="report-header">
                        <div>
                            <span class="order-id">Order #<?php echo $report['order_id']; ?></span>
                            <span class="status status-<?php echo $report['resolution_status']; ?>" style="margin-left: 10px;">
                                <?php echo ucfirst($report['resolution_status']); ?>
                            </span>
                        </div>
                        <div><?php echo date('M d, Y g:i A', strtotime($report['reported_at'])); ?></div>
                    </div>
                    
                    <p><strong>Buyer:</strong> <?php echo htmlspecialchars($report['buyer_name']); ?> (<?php echo htmlspecialchars($report['buyer_email']); ?>)</p>
                    <p><strong>Product:</strong> <?php echo htmlspecialchars($report['product_name']); ?></p>
                    <p><strong>Issue Type:</strong> <?php echo ucfirst(str_replace('_', ' ', $report['reported_condition'])); ?></p>
                    <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                    
                    <?php if($report['image_evidence']): ?>
                        <div>
                            <strong>Evidence Image:</strong><br>
                            <a href="../<?php echo $report['image_evidence']; ?>" target="_blank">
                                <img src="../<?php echo $report['image_evidence']; ?>" class="evidence-img">
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($report['resolution_notes']): ?>
                        <p><strong>Resolution Notes:</strong> <?php echo htmlspecialchars($report['resolution_notes']); ?></p>
                    <?php endif; ?>
                    
                    <div style="margin-top: 15px;">
                        <?php if($report['resolution_status'] == 'pending'): ?>
                            <a href="?resolve=<?php echo $report['id']; ?>&resolution_status=investigating" class="btn-resolve">Start Investigation</a>
                            <a href="?resolve=<?php echo $report['id']; ?>&resolution_status=resolved" class="btn-resolve">Mark Resolved</a>
                        <?php elseif($report['resolution_status'] == 'investigating'): ?>
                            <a href="?resolve=<?php echo $report['id']; ?>&resolution_status=resolved" class="btn-resolve">Mark Resolved</a>
                            <a href="?resolve=<?php echo $report['id']; ?>&resolution_status=refunded" class="btn-resolve" style="background: #c62828;">Issue Refund</a>
                        <?php endif; ?>
                        <a href="../messages/new_conversation.php?order_id=<?php echo $report['order_id']; ?>" class="btn-message">Message Buyer</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="background: white; padding: 40px; text-align: center; border-radius: 12px;">
                <p>✅ No pending condition reports</p>
                <p style="color: #666;">All deliveries are in good standing</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>