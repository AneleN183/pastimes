<?php
// request_to_sell.php - User requests to become a seller
session_start();
include('../dbConn.php');

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?error=Please login to request seller status");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if user already has a pending request or is already a seller
$check_seller = mysqli_query($conn, "SELECT * FROM sellers WHERE user_id = $user_id");
$check_request = mysqli_query($conn, "SELECT * FROM seller_requests WHERE user_id = $user_id AND status = 'pending'");

if(mysqli_num_rows($check_seller) > 0) {
    header("Location: seller_dashboard.php?message=You are already a seller!");
    exit();
}

if(mysqli_num_rows($check_request) > 0) {
    header("Location: seller_dashboard.php?message=You already have a pending seller request!");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand_name = mysqli_real_escape_string($conn, $_POST['brand_name']);
    $store_name = mysqli_real_escape_string($conn, $_POST['store_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $business_address = mysqli_real_escape_string($conn, $_POST['business_address']);
    
    $query = "INSERT INTO seller_requests (user_id, brand_name, store_name, phone, business_address) 
              VALUES ($user_id, '$brand_name', '$store_name', '$phone', '$business_address')";
    
    if(mysqli_query($conn, $query)) {
        $success = "Your seller request has been submitted! Admin will review it shortly.";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get user info
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Request to Sell | Pastimes</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .request-container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .request-container h2 { color: #5a2d82; margin-bottom: 10px; }
        .request-container .subtitle { color: #666; margin-bottom: 30px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; margin-top: 15px; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        textarea { resize: vertical; min-height: 80px; }
        .btn-submit { background: #5a2d82; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; margin-top: 20px; width: 100%; font-size: 1rem; }
        .success { background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
        .error { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
        .info-box { background: #f5f5f5; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="request-container">
        <h2>Become a Seller</h2>
        <p class="subtitle">Join our marketplace and start selling vintage items</p>
        
        <div class="info-box">
            <strong>📝 What happens next?</strong>
            <ol style="margin: 10px 0 0 20px; color: #555;">
                <li>Fill out the form below</li>
                <li>Admin will review your application</li>
                <li>Once approved, you can start listing items</li>
                <li>Each item you list will be reviewed before going live</li>
            </ol>
        </div>
        
        <?php if($success): ?>
            <div class="success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Your Name</label>
            <input type="text" value="<?php echo htmlspecialchars($user['fullname']); ?>" disabled>
            
            <label>Your Email</label>
            <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
            
            <label>Brand Name *</label>
            <input type="text" name="brand_name" required placeholder="e.g., Vintage Threads Co.">
            
            <label>Store Name (Optional)</label>
            <input type="text" name="store_name" placeholder="Your shop name on Pastimes">
            
            <label>Phone Number *</label>
            <input type="tel" name="phone" required placeholder="e.g., 081 234 5678">
            
            <label>Business Address</label>
            <textarea name="business_address" placeholder="Your address for shipping returns"></textarea>
            
            <button type="submit" class="btn-submit">Submit Seller Request</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;"><a href="../index.php">← Back to Home</a></p>
    </div>
</body>
</html>