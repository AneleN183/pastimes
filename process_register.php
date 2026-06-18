<?php
// process_register.php - Handle registration form submission
session_start();
include('dbConn.php');

// Get form data
$fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

// Validation checks
$errors = [];

// Check if fields are empty
if(empty($fullname)) {
    $errors[] = "Full name is required";
}
if(empty($email)) {
    $errors[] = "Email is required";
}
if(empty($username)) {
    $errors[] = "Username is required";
}
if(empty($password)) {
    $errors[] = "Password is required";
}

// Check password length
if(strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters";
}

// Check if email is valid
if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address";
}

// If there are errors, redirect back with sticky values
if(!empty($errors)) {
    $error_message = implode(", ", $errors);
    header("Location: register.php?error=" . urlencode($error_message));
    exit();
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if username or email already exists
$check_query = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
$check_result = mysqli_query($conn, $check_query);

if(mysqli_num_rows($check_result) > 0) {
    $existing = mysqli_fetch_assoc($check_result);
    if($existing['username'] == $username) {
        header("Location: register.php?error=Username already taken. Please choose another.");
    } else {
        header("Location: register.php?error=Email already registered. Please login or use another email.");
    }
    exit();
}

// Insert new user (pending status - needs admin verification)
$insert_query = "INSERT INTO users (fullname, email, username, password, status, role) 
                 VALUES ('$fullname', '$email', '$username', '$hashed_password', 'pending', 'user')";

if(mysqli_query($conn, $insert_query)) {
    // Registration successful
    header("Location: login.php?message=Registration successful! Please wait for admin to verify your account before logging in.");
} else {
    // Registration failed
    header("Location: register.php?error=Registration failed. Please try again. Error: " . mysqli_error($conn));
}

mysqli_close($conn);
?>