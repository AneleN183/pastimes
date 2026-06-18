<?php
// admin_login.php - Admin login page
session_start();

if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Pastimes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="form-container">
        <h2>Administrator Login</h2>
        
<?php if(isset($_GET['error'])): ?>
            <p style="color:red;"><?php echo $_GET['error']; ?></p>
<?php endif; ?>
        
        <form action="process_admin.php" method="POST">
            <label>Admin Username:</label>
            <input type="text" name="username" required>
            
            <label>Admin Password:</label>
            <input type="password" name="password" required>
            
            <button type="submit" class="btn-submit">Login as Admin</button>
        </form>
    </div>
</body>
</html>