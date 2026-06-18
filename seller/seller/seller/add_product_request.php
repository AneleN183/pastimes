<?php
// add_product_request.php - Seller submits a product for approval
session_start();
include('../dbConn.php');

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?error=Please login");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if user is a seller
$seller_query = "SELECT * FROM sellers WHERE user_id = $user_id";
$seller_result = mysqli_query($conn, $seller_query);
$seller = mysqli_fetch_assoc($seller_result);

if(!$seller) {
    header("Location: seller_dashboard.php?error=You must be a seller to add products");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $price = (float)$_POST['price'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $size = mysqli_real_escape_string($conn, $_POST['size']);
    $condition = mysqli_real_escape_string($conn, $_POST['condition']);
    
    // Handle image upload
    $image = 'images/placeholder.jpg';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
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
            $error = "Invalid file type. Allowed: jpg, jpeg, png, gif, webp";
        }
    } else {
        $error = "Please upload a product image";
    }
    
    if(empty($error)) {
        $query = "INSERT INTO product_requests (seller_id, user_id, name, description, brand, price, category, image, size, `condition`) 
                  VALUES ({$seller['id']}, $user_id, '$name', '$description', '$brand', $price, '$category', '$image', '$size', '$condition')";
        
        if(mysqli_query($conn, $query)) {
            $success = "Your product has been submitted for review! Admin will approve it shortly.";
            // Clear form via redirect to avoid resubmission
            header("Location: seller_dashboard.php?message=Product submitted for review");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Product | Seller Dashboard</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .form-container { max-width: 700px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .form-container h2 { color: #5a2d82; margin-bottom: 10px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; margin-top: 15px; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        textarea { resize: vertical; min-height: 120px; }
        .row { display: flex; gap: 20px; }
        .row > div { flex: 1; }
        .btn-submit { background: #5a2d82; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; margin-top: 25px; width: 100%; font-size: 1rem; }
        .error { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 20px; }
        .info { background: #e3f2fd; color: #1565c0; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem; }
        .image-preview { margin-top: 10px; text-align: center; display: none; }
        .image-preview img { max-width: 200px; border-radius: 8px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="form-container">
        <h2>List a New Item for Sale</h2>
        <p style="color: #666;">Fill out the details below. Our team will review and approve your item.</p>
        
        <div class="info">
            💡 <strong>Tips for getting approved:</strong> Include clear photos, accurate descriptions, and fair pricing.
            Items will be reviewed within 24-48 hours.
        </div>
        
        <?php if($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" id="productForm">
            <label>Product Name *</label>
            <input type="text" name="name" required placeholder="e.g., Vintage Levi's Denim Jacket">
            
            <label>Brand *</label>
            <input type="text" name="brand" required placeholder="e.g., Levi's, Nike, Zara">
            
            <label>Description *</label>
            <textarea name="description" required placeholder="Describe the item: condition, era, material, sizing, any defects, etc."></textarea>
            
            <div class="row">
                <div>
                    <label>Price (R) *</label>
                    <input type="number" name="price" step="0.01" required placeholder="0.00">
                </div>
                <div>
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select category</option>
                        <option value="menswear">Menswear</option>
                        <option value="womenswear">Womenswear</option>
                        <option value="books">Books</option>
                        <option value="accessories">Accessories</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div>
                    <label>Size</label>
                    <input type="text" name="size" placeholder="e.g., M, L, XL, 32">
                </div>
                <div>
                    <label>Condition *</label>
                    <select name="condition" required>
                        <option value="new">New with tags</option>
                        <option value="like-new">Like New</option>
                        <option value="good">Good</option>
                        <option value="fair">Fair</option>
                        <option value="poor">Poor</option>
                    </select>
                </div>
            </div>
            
            <label>Product Image *</label>
            <input type="file" name="image" accept="image/*" required id="imageInput">
            <div class="image-preview" id="imagePreview">
                <img id="previewImg" src="">
            </div>
            
            <button type="submit" class="btn-submit">Submit for Review</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;"><a href="seller_dashboard.php">← Back to Dashboard</a></p>
    </div>
    
    <script>
        // Image preview
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            const img = document.getElementById('previewImg');
            
            if(e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(loadEvent) {
                    img.src = loadEvent.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
</body>
</html>