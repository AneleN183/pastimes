<?php
// dbConn.php - Database connection file

$server_name = "localhost";
$username = "root";
$password = "";
$database = "pastimes_db";
$port = 3306;

// Create connection
$conn = mysqli_connect($server_name, $username, $password, $database, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");

?>