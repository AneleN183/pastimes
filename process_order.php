<?php
// process_order.php - Process the order
session_start();
include('dbConn.php');

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$address = mysqli_real_escape_string($conn, $_POST['address']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

// Get cart total
$cart_query = "SELECT SUM(products.price * cart.quantity) as total 
               FROM cart 
               JOIN products ON cart.product_id = products.id 
               WHERE cart.user_id = $user_id";
$cart_result = mysqli_query($conn, $cart_query);
$total = mysqli_fetch_assoc($cart_result)['total'];

// Insert order
$order_query = "INSERT INTO orders (user_id, address, city, payment_method, total_amount) 
                VALUES ($user_id, '$address', '$city', '$payment_method', $total)";
mysqli_query($conn, $order_query);

// Clear cart
mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");

header("Location: index.php?message=Order placed successfully!");
?>