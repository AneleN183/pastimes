<?php
// product.php - Add continue shopping link
session_start();
include('dbConn.php');

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT * FROM products WHERE id = $product_id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if(!$product) {
    header("Location: category.php?error=Product not found");
    exit();
}

// Handle add to cart
$success_message = '';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if(isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $quantity = (int)$_POST['quantity'];
        
        if($quantity < 1) $quantity = 1;
        
        $check_cart = "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id";
        $cart_result = mysqli_query($conn, $check_cart);
        
        if(mysqli_num_rows($cart_result) > 0) {
            $update = "UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND product_id = $product_id";
            mysqli_query($conn, $update);
        } else {
            $insert = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
            mysqli_query($conn, $insert);
        }
        $success_message = "Item added to cart!";
    } else {
        header("Location: login.php?error=Please login to add items to cart&redirect=product.php?id=$product_id");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pastimes | <?php echo htmlspecialchars($product['name']); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .product-container {
            display: flex;
            gap: 50px;
            max-width: 1200px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .product-image { flex: 1; text-align: center; }
        .product-image img { max-width: 100%; border-radius: 8px; }
        .product-info { flex: 1; }
        .product-info h2 { color: #0c0101; font-size: 2rem; }
        .price { font-size: 1.8rem; color: #0f0000; font-weight: bold; }
        .success-message {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .btn-add { background: #b87106; color: white; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; }
        .btn-continue { background: #666; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px; display: inline-block; }
        .btn-cart { background: #b87106; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px; display: inline-block; }
        @media (max-width: 768px) {
            .product-container { flex-direction: column; margin: 20px; }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="product-container">
        <div class="product-image">
            <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                 onerror="this.src='pastimes/images.jpg'">
        </div>
        <div class="product-info">
            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            <p class="price">R <?php echo number_format($product['price'], 2); ?></p>
            
            <?php if($success_message): ?>
                <div class="success-message">
                    ✅ <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <label>Quantity:</label>
                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 80px; padding: 10px; margin-left: 10px;">
                <button type="submit" name="add_to_cart" class="btn-add">Add to Cart</button>
            </form>
            
            <!-- Action Buttons - Continue Shopping & View Cart -->
            <div class="action-buttons">
                <a href="category.php" class="btn-continue">← Continue Shopping</a>
                <a href="cart.php" class="btn-cart">View Cart →</a>
            </div>
        </div>
    </div>
</body>
</html>  <!-- ← Make sure this closing tag exists! -->