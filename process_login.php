<?php
// process_login.php - Handle login form submission
session_start();
include('dbConn.php');

// Get form data
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

// Validation
if(empty($username) || empty($password)) {
    header("Location: login.php?error=Please enter both username and password&username=" . urlencode($username));
    exit();
}

// Check if user exists
$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);
    
    // Verify password
    if(password_verify($password, $user['password'])) {
        
        // Check if account is verified (not pending)
        if($user['status'] == 'verified') {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect based on role
            if($user['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
        } else {
            // Account not verified yet
            header("Location: login.php?error=Your account is pending verification. Please wait for admin approval.&username=" . urlencode($username));
        }
    } else {
        // Invalid password - sticky username
        header("Location: login.php?error=Invalid password. Please try again.&username=" . urlencode($username));
    }
} else {
    // User not found - sticky username
    header("Location: login.php?error=Username not found. Please check your username or register.&username=" . urlencode($username));
}

mysqli_close($conn);
?>