<?php
// createTable.php - Creates all tables for the store

include('dbConn.php');

// Drop tables if they exist (to refresh)
$drop_users = "DROP TABLE IF EXISTS users";
$drop_products = "DROP TABLE IF EXISTS products";
$drop_cart = "DROP TABLE IF EXISTS cart";
$drop_orders = "DROP TABLE IF EXISTS orders";

mysqli_query($conn, $drop_users);
mysqli_query($conn, $drop_products);
mysqli_query($conn, $drop_cart);
mysqli_query($conn, $drop_orders);

// Create users table
$sql_users = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    status ENUM('pending', 'verified') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create products table
$sql_products = "CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50) DEFAULT 'general',
    image VARCHAR(200) DEFAULT 'images/pastimes',
    stock INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create cart table
$sql_cart = "CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";

// Create orders table
$sql_orders = "CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

// Execute all queries
mysqli_query($conn, $sql_users);
mysqli_query($conn, $sql_products);
mysqli_query($conn, $sql_cart);
mysqli_query($conn, $sql_orders);

// Insert sample products
$sample_products = "
    INSERT INTO products (name, description, price, category, image) VALUES
    ('Vintage Denim Jacket', 'Classic 90s style denim jacket, perfect condition', 950.00, 'menswear', 'images/vintage denim jacket.jpg'),
    ('Retro Floral Dress', 'Beautiful vintage floral print dress', 880.00, 'womenswear', 'images/retro floral dress.jpg'),
    ('Hardcover Classic Book', 'First edition vintage classic novel', 400.00, 'books', 'images/hardcover classic book.jpg'),
    ('Leather Messenger Bag', 'Genuine leather vintage messenger bag', 1500.00, 'menswear', 'images/leather messenger.jpg'),
    ('Vintage Silk Scarf', 'Elegant silk scarf with vintage pattern', 450.00, 'womenswear', 'images/vintage silk scarf.jpg'),
    ('Poetry Collection', 'Rare vintage poetry anthology', 195.00, 'books', 'images/poetry collection.jpg')
";

mysqli_query($conn, $sample_products);

echo "All tables created successfully!";
// createTable.php - Creates tblUser and loads data from userData.txt
include('dbConn.php');

// Drop table if exists
$drop_table = "DROP TABLE IF EXISTS tbluser";
mysqli_query($conn, $drop_table);

// Create tblUser table
$create_table = "CREATE TABLE tbluser (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

if(mysqli_query($conn, $create_table)) {
    echo "Table 'tblUser' created successfully.<br>";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "<br>";
}

// Load data from userData.txt
$filename = "userData.txt";
if(file_exists($filename)) {
    $lines = file($filename);
    $count = 0;
    
    foreach($lines as $line) {
        $line = trim($line);
        if(empty($line)) continue;
        
        // Split the line into parts (space-separated)
        $parts = preg_split('/\s+/', $line);
        
        if(count($parts) >= 3) {
            $fullname = mysqli_real_escape_string($conn, $parts[0] . " " . $parts[1]);
            $email = mysqli_real_escape_string($conn, $parts[2]);
            $password = mysqli_real_escape_string($conn, $parts[3]);
            
            $insert = "INSERT INTO user (fullname, email, password) VALUES ('$fullname', '$email', '$password')";
            
            if(mysqli_query($conn, $insert)) {
                $count++;
            } else {
                echo "Error inserting: " . mysqli_error($conn) . "<br>";
            }
        }
    }
    
    echo "Loaded $count records into user from userData.txt<br>";
} else {
    echo "Error: userData.txt not found!<br>";
}

// Display all records
echo "<hr><h3>Records in user:</h3>";
$result = mysqli_query($conn, "SELECT * FROM user");
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Full Name</th><th>Email</th><th>Password (Hashed)</th></tr>";
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['fullname'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['password'] . "</td>";
    echo "</tr>";
}
echo "</table>";

mysqli_close($conn)
?>