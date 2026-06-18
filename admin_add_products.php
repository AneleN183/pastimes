<?php
// admin_add_product.php - Add new product
session_start();
include('../dbConn.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = (int)$_POST['stock'];
    
    // Handle image upload
    $image = 'images/placeholder.jpg';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $new_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $filename);
            $upload_path = '../images/' . $new_filename;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = 'images/' . $new_filename;
            } else {
                $error = "Failed to upload image";
            }
        } else {
            $error = "Invalid file type. Allowed: jpg, jpeg, png, gif";
        }
    }
    
    if(empty($error)) {
        $query = "INSERT INTO products (name, description, price, category, image, stock) 
                  VALUES ('$name', '$description', $price, '$category', '$image', $stock)";
        
        if(mysqli_query($conn, $query)) {
            $success = "Product added successfully!";
            // Clear form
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
    <title>Add Product | Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .form-container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; }
        .form-container h2 { color: #5a2d82; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; margin-top: 15px; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        textarea { resize: vertical; min-height: 100px; }
        .btn-submit { background: #5a2d82; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; margin-top: 20px; width: 100%; }
        .success { background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
        .error { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="form-container">
        <h2>Add New Product</h2>
        
        <?php if($success): ?>
            <div class="success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <label>Product Name *</label>
            <input type="text" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            
            <label>Description</label>
            <textarea name="description"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            
            <label>Price *</label>
            <input type="number" name="price" step="0.01" required value="<?php echo isset($_POST['price']) ? $_POST['price'] : ''; ?>">
            
            <label>Category</label>
            <select name="category">
                <option value="menswear">Menswear</option>
                <option value="womenswear">Womenswear</option>
                <option value="books">Books</option>
            </select>
            
            <label>Stock Quantity</label>
            <input type="number" name="stock" value="<?php echo isset($_POST['stock']) ? $_POST['stock'] : 10; ?>">
            
            <label>Product Image</label>
            <input type="file" name="image" accept="image/*">
            <small style="color: #666;">Leave empty to use placeholder image</small>
            
            <button type="submit" class="btn-submit">Add Product</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;"><a href="admin_products.php">← Back to Products</a></p>
    </div>
</body>
</html>