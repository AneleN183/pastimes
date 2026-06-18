<?php
// admin_delete_product.php - Delete a product
session_start();
include('../dbConn.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get product info for image deletion
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id"));

if($product) {
    // Delete associated cart items first (due to foreign key)
    mysqli_query($conn, "DELETE FROM cart WHERE product_id = $product_id");
    
    // Delete the product
    if(mysqli_query($conn, "DELETE FROM products WHERE id = $product_id")) {
        // Delete image file if not placeholder
        if($product['image'] != 'images/placeholder.jpg' && file_exists('../' . $product['image'])) {
            unlink('../' . $product['image']);
        }
        header("Location: admin_products.php?message=Product deleted");
    } else {
        header("Location: admin_products.php?error=Failed to delete product");
    }
} else {
    header("Location: admin_products.php?error=Product not found");
}
exit();
?>