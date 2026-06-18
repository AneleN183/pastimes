<?php
// Inside category.php - Add to cart that doesn't leave the page
// Add this to the top of category.php

// Handle AJAX add to cart (optional)
if(isset($_GET['add_to_cart'])) {
    session_start();
    include('dbConn.php');
    $product_id = (int)$_GET['add_to_cart'];
    if(isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $check = "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id";
        $result = mysqli_query($conn, $check);
        if(mysqli_num_rows($result) > 0) {
            mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $user_id AND product_id = $product_id");
        } else {
            mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
        }
        header("Location: category.php?type=" . $_GET['type'] . "&message=Added to cart");
        exit();
    } else {
        header("Location: login.php?error=Please login first");
        exit();
    }
}

?>

<!-- Then in the product card display, add quick add button -->
<div class="product-card">
    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
    <p class="price">R <?php echo number_format($product['price'], 2); ?></p>
    <div style="display: flex; gap: 10px;">
        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-view" style="color:#000000;">View</a>
        <a href="category.php?add_to_cart=<?php echo $product['id']; ?>&type=<?php echo $type; ?>" class="btn-add">Quick Add</a>
        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
     alt="<?php echo htmlspecialchars($product['name']); ?>"
  
    </div>
</div>