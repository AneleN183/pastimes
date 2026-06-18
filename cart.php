<?php
// cart.php - Add continue shopping button
session_start();
include('dbConn.php');

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login to view cart");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = isset($_GET['message']) ? $_GET['message'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Handle remove from cart
if(isset($_GET['remove'])) {
    $cart_id = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    header("Location: cart.php?message=Item removed from cart");
    exit();
}

// Handle update quantity
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    foreach($_POST['quantity'] as $cart_id => $qty) {
        $qty = (int)$qty;
        if($qty <= 0) {
            mysqli_query($conn, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
        } else {
            mysqli_query($conn, "UPDATE cart SET quantity = $qty WHERE id = $cart_id AND user_id = $user_id");
        }
    }
    header("Location: cart.php?message=Cart updated");
    exit();
}

// Get cart items
$query = "SELECT cart.id as cart_id, cart.quantity, products.* 
          FROM cart 
          JOIN products ON cart.product_id = products.id 
          WHERE cart.user_id = $user_id";
$result = mysqli_query($conn, $query);
$total = 0;
$cart_items = [];

if(mysqli_num_rows($result) > 0) {
    while($item = mysqli_fetch_assoc($result)) {
        $item_total = $item['price'] * $item['quantity'];
        $total += $item_total;
        $cart_items[] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pastimes | My Cart</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cart-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e49f38;
            gap: 15px;
            flex-wrap: wrap;
        }
        .btn-continue {
            background-color: #b96c06;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 6px;
            display: inline-block;
            transition: background 0.3s;
        }
        .btn-continue:hover {
            background-color: #f7c479;
        }
        .btn-update {
            background-color: #b96c06;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-checkout {
            background-color: #b96c06;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            display: inline-block;
        }
        .btn-checkout:hover {
            background-color: #b96c06;
        }
        .cart-buttons-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        @media (max-width: 600px) {
            .cart-actions {
                flex-direction: column;
            }
            .cart-buttons-group {
                flex-direction: column;
                width: 100%;
            }
            .cart-buttons-group a, .cart-buttons-group button {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>
<body> 
    <?php include 'header.php'; ?>
    
    <div class="cart-container" style="max-width: 1000px; margin: 50px auto; background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <h2 style="color: #030005;">Your Shopping Cart</h2>
        
        <?php if($message): ?>
            <div style="background-color: #f5c46b; color: #000701; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if(count($cart_items) > 0): ?>
            <form method="POST">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #fcfaf6;">
                            <th style="padding: 12px; text-align: left;">Product</th>
                            <th style="padding: 12px; text-align: left;">Price</th>
                            <th style="padding: 12px; text-align: left;">Quantity</th>
                            <th style="padding: 12px; text-align: left;">Total</th>
                            <th style="padding: 12px; text-align: left;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cart_items as $item): ?>
                        <tr>
                            <td style="padding: 12px; border-bottom: 1px solid #b96c06;">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                </div>
                            </td>
                            <td style="padding: 12px;">R <?php echo number_format($item['price'], 2); ?></td>
                            <td style="padding: 12px;">
                                <input type="number" name="quantity[<?php echo $item['cart_id']; ?>]" 
                                       value="<?php echo $item['quantity']; ?>" min="0" style="width: 60px; padding: 8px;">
                            </td>
                            <td style="padding: 12px;">R <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            <td style="padding: 12px;">
                                <a href="cart.php?remove=<?php echo $item['cart_id']; ?>" 
                                   onclick="return confirm('Remove item?')" 
                                   style="color: #c62828; text-decoration: none; font-weight: bold;">Remove</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div style="text-align: right; margin-top: 20px;">
                    <h3 style="color: #000e01;">Grand Total: R <?php echo number_format($total, 2); ?></h3>
                </div>
                
                <!-- NEW: Continue Shopping Button Section -->
                <div class="cart-actions">
                    <!-- Continue Shopping Button -->
                    <a href="category.php" class="btn-continue">
                        ← Continue Shopping
                    </a>
                    
                    <div class="cart-buttons-group">
                        <input type="submit" name="update" value="Update Cart" class="btn-update">
                        <a href="checkout.php" class="btn-checkout">Proceed to Checkout →</a>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div style="text-align: center; padding: 60px;">
                <p style="font-size: 1.2rem; color: #0a0000;">🛒 Your cart is empty</p>
                <p>Looks like you haven't added any items yet.</p>
                <!-- Continue Shopping from empty cart -->
                <a href="category.php" class="btn-continue" style="display: inline-block; margin-top: 20px;">
                    Start Shopping → 
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>