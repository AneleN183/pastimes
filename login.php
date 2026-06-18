<?php
// login.php - Login page with sticky form and error handling
session_start();

// If user is already logged in, redirect to homepage
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get error or success messages from URL parameters
$error = isset($_GET['error']) ? $_GET['error'] : '';
$message = isset($_GET['message']) ? $_GET['message'] : '';

// Sticky form values - keep username if login fails
$sticky_username = isset($_POST['username']) ? $_POST['username'] : (isset($_GET['username']) ? $_GET['username'] : '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes | Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="form-container">
        <h2>Member Login</h2>
        
        <!-- Display error message if any -->
        <?php if($error): ?>
            <div style="background-color: #ffebee; color: #ad6a05; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Display success message if any -->
        <?php if($message): ?>
            <div style="background-color: #e8f5e9; color: #976404; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form action="process_login.php" method="POST">
            <label>Username:</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($sticky_username); ?>" required>
            
            <label>Password:</label>
            <input type="password" name="password" required>
            
            <button type="submit" class="btn-submit">Sign In</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            New to Pastimes? <a href="register.php">Create an account</a>
        </p>
    </div>
</body>
</html>