<?php
// checkout.php - Add continue shopping link
session_start();
include('dbConn.php');

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login to checkout");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart total
$cart_query = "SELECT SUM(products.price * cart.quantity) as total 
               FROM cart 
               JOIN products ON cart.product_id = products.id 
               WHERE cart.user_id = $user_id";
$cart_result = mysqli_query($conn, $cart_query);
$cart_total = mysqli_fetch_assoc($cart_result)['total'];

if($cart_total <= 0) {
    header("Location: cart.php?error=Your cart is empty");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pastimes | Checkout</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .checkout-container h2 { color: #d39840; margin-bottom: 20px; }
        .order-summary {
            background: #fcc071;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .checkout-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            gap: 15px;
        }
        .btn-back { background: #b96c06; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px; }
        .btn-order { background: #b96c06; color: white; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="checkout-container">
        <h2>Checkout</h2>
        
        <div class="order-summary">
            <h3>Order Summary</h3>
            <p><strong>Total Amount:</strong> R <?php echo number_format($cart_total, 2); ?></p>
        </div>
        
        <form action="process_order.php" method="POST">
            <label>Street Address:</label>
            <input type="text" name="address" placeholder="Enter your street address" required>
            
            <label>City:</label>
            <input type="text" name="city" placeholder="Enter your city" required>
            
            <label>Payment Method:</label>
            <select name="payment_method" required>
                <option value="">Select payment method</option>
                <option value="Credit Card">Credit Card</option>
                <option value="EFT">EFT / Bank Transfer</option>
                <option value="Cash on Delivery">Cash on Delivery</option>
            </select>
            
            <!-- NEW: Action Buttons -->
            <div class="checkout-actions">
                <a href="cart.php" class="btn-back">← Back to Cart</a>
                <a href="category.php" class="btn-back">Continue Shopping →</a>
                <button type="submit" class="btn-order">Complete Purchase</button>
            </div>
        </form>
    </div>
</body>
</html>