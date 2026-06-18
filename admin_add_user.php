<?php
// admin_add_user.php - Admin adds a new user
session_start();
include('../dbConn.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Check if user exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' OR email = '$email'");
    if(mysqli_num_rows($check) > 0) {
        $error = "Username or email already exists!";
    } elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (fullname, email, username, password, role, status) 
                  VALUES ('$fullname', '$email', '$username', '$hashed_password', 'user', '$status')";
        
        if(mysqli_query($conn, $query)) {
            $success = "User added successfully!";
            $_POST = array();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add User | Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .form-container { max-width: 500px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; }
        .form-container h2 { color: #5a2d82; }
        label { display: block; margin-bottom: 5px; font-weight: bold; margin-top: 15px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-submit { background: #5a2d82; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; margin-top: 20px; width: 100%; }
        .success { background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
        .error { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="form-container">
        <h2>Add New User</h2>
        
        <?php if($success): ?>
            <div class="success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Full Name *</label>
            <input type="text" name="fullname" required value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
            
            <label>Email *</label>
            <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            
            <label>Username *</label>
            <input type="text" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            
            <label>Password *</label>
            <input type="password" name="password" required>
            <small>Minimum 6 characters</small>
            
            <label>Status</label>
            <select name="status">
                <option value="verified">Verified (Can login immediately)</option>
                <option value="pending">Pending (Needs verification)</option>
            </select>
            
            <button type="submit" class="btn-submit">Add User</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;"><a href="admin_users.php">← Back to Users</a></p>
    </div>
</body>
</html>