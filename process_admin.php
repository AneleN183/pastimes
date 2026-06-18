<?php
// process_admin.php - Handle admin login
session_start();
include('dbConn.php');

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

// Check for admin credentials
$query = "SELECT * FROM users WHERE username = '$username' AND role = 'admin'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 1) {
    $admin = mysqli_fetch_assoc($result);
    
    if(password_verify($password, $admin['password'])) {
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['role'] = 'admin';
        header("Location: admin_dashboard.php");
    } else {
        header("Location: admin_login.php?error=Invalid password");
    }
} else {
    header("Location: admin_login.php?error=Admin account not found");
}
?>