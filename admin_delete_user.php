<?php
// admin_delete_user.php - Delete a user
session_start();
include('../dbConn.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Delete user (cascade will delete cart and orders)
if(mysqli_query($conn, "DELETE FROM users WHERE id = $user_id AND role = 'user'")) {
    header("Location: admin_users.php?message=User deleted");
} else {
    header("Location: admin_users.php?error=Failed to delete user");
}
exit();
?>