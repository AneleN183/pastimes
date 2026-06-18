<?php
// register.php - Registration page with sticky form and error handling
session_start();

// If user is already logged in, redirect to homepage
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get error or success messages from URL parameters
$error = isset($_GET['error']) ? $_GET['error'] : '';
$message = isset($_GET['message']) ? $_GET['message'] : '';

// Sticky form values - keep what user already entered
$sticky_fullname = isset($_POST['fullname']) ? $_POST['fullname'] : '';
$sticky_email = isset($_POST['email']) ? $_POST['email'] : '';
$sticky_username = isset($_POST['username']) ? $_POST['username'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes | Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="form-container">
        <h2>Create Account</h2>
        
        <!-- Display error message if any -->
        <?php if($error): ?>
            <div style="background-color: #d48309; color: #c51331; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Display success message if any -->
        <?php if($message): ?>
            <div style="background-color: #c77f13; color: #2e7d32; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form action="process_register.php" method="POST">
            <label>Full Name:</label>
            <input type="text" name="fullname" value="<?php echo htmlspecialchars($sticky_fullname); ?>" required placeholder="Enter your full name">

            <label>Email Address:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($sticky_email); ?>" required placeholder="example@mail.com">

            <label>Username:</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($sticky_username); ?>" required>

            <label>Password:</label>
            <input type="password" name="password" required>
            <small style="display: block; margin-top: -15px; margin-bottom: 15px; color: #666;">Password must be at least 6 characters</small>

            <button type="submit" class="btn-submit">Register Now</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </div>
</body>
</html>