<?php
// database.php - Creates the database if it doesn't exist

$server_name = "localhost";
$username = "root";
$password = "";

// Connect to MySQL server (without database)
$conn = new mysqli($server_name, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS pastimes_db";
if ($conn->query($sql) === TRUE) {
    // Database created or already exists
} else {
    echo "Error creating database: " . $conn->error;
}

$conn->close();
?>