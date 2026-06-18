<?php
// setup_admin.php - Run this ONCE to create admin account
include('dbConn.php');

$admin_username = "admin";
$admin_password = password_hash("IamtheAdminp$", PASSWORD_DEFAULT);
$admin_email = "admin@pastimes.com";
$admin_fullname = "Administrator";

$query = "INSERT INTO users (fullname, email, username, password, role, status) 
          VALUES ('$admin_fullname', '$admin_email', '$admin_username', '$admin_password', 'admin', 'verified')
          ON DUPLICATE KEY UPDATE role = 'admin'";

if(mysqli_query($conn, $query)) {
    echo "Admin account created!<br>";
    echo "Username: admin<br>";
    echo "Password: IamtheAdminP$<br>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>