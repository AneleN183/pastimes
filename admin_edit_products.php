<?php
// admin_edit_product.php - Edit existing product
session_start();
include('../dbConn.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id"));

if(!$product) {
    header("Location: admin_products.php?error=Product not found");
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
    $image = $product['image'];
    
    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $new_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $filename);
            $upload_path = '../images/' . $new_filename;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = 'images/' . $new_filename;
                // Delete old image if not placeholder
                if($product['image'] != 'images/placeholder.jpg' && file_exists('../' . $product['image'])) {
                    unlink('../' . $product['image']);
                }
            }
        }
    }
    
    $query = "UPDATE products SET 
              name = '$name',
              description = '$description',
              price = $price,
              category = '$category',
              image = '$image',
              stock = $stock
              WHERE id = $product_id";
    
    if(mysqli_query($conn, $query)) {
        $success = "Product updated successfully!";
        // Refresh product data
        $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id"));
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Product | Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .form-container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; }
        .form-container h2 { color: #5a2d82; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; margin-top: 15px; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .current-image { text-align: center; margin-bottom: 15px; }
        .current-image img { max-width: 150px; border-radius: 8px; }
        .btn-submit { background: #5a2d82; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; margin-top: 20px; width: 100%; }
        .success { background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
        .error { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="form-container">
        <h2>Edit Product: <?php echo htmlspecialchars($product['name']); ?></h2>
        
        <?php if($success): ?>
            <div class="success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="current-image">
            <img src="../<?php echo $product['image']; ?>" onerror="this.src='../images/placeholder.jpg'">
            <p>Current Image</p>
        </div>
        
        <form method="POST" enctype="multipart/form-data">
            <label>Product Name *</label>
            <input type="text" name="name" required value="<?php echo htmlspecialchars($product['name']); ?>">
            
            <label>Description</label>
            <textarea name="description"><?php echo htmlspecialchars($product['description']); ?></textarea>
            
            <label>Price *</label>
            <input type="number" name="price" step="0.01" required value="<?php echo $product['price']; ?>">
            
            <label>Category</label>
            <select name="category">
                <option value="menswear" <?php echo $product['category'] == 'menswear' ? 'selected' : ''; ?>>Menswear</option>
                <option value="womenswear" <?php echo $product['category'] == 'womenswear' ? 'selected' : ''; ?>>Womenswear</option>
                <option value="books" <?php echo $product['category'] == 'books' ? 'selected' : ''; ?>>Books</option>
                <option value="accessories" <?php echo $product['category'] == 'accessories' ? 'selected' : ''; ?>>Accessories</option>
            </select>
            
            <label>Stock Quantity</label>
            <input type="number" name="stock" value="<?php echo $product['stock']; ?>">
            
            <label>New Image (optional)</label>
            <input type="file" name="image" accept="image/*">
            <small>Leave empty to keep current image</small>
            
            <button type="submit" class="btn-submit">Update Product</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="admin_products.php">← Back to Products</a>
        </p>
    </div>
</body>
</html>