<?php
// admin_products.php - Manage all products
session_start();
include('../dbConn.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Get search parameter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category_filter = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

// Build query
$query = "SELECT * FROM products WHERE 1=1";
if($search) {
    $query .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
}
if($category_filter && $category_filter != 'all') {
    $query .= " AND category = '$category_filter'";
}
$query .= " ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Products | Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container { max-width: 1200px; margin: 30px auto; padding: 20px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .admin-header h1 { color: #5a2d82; }
        .btn-add { background: #4caf50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; }
        .filters { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
        .filters input, .filters select { padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
        .filters button { background: #5a2d82; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f5f5f5; }
        .product-image { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .btn-edit { background: #2196f3; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; margin-right: 5px; }
        .btn-delete { background: #c62828; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
        .pagination { margin-top: 20px; text-align: center; }
        .pagination a { display: inline-block; padding: 8px 12px; margin: 0 4px; background: #f5f5f5; text-decoration: none; color: #333; border-radius: 4px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Manage Products</h1>
            <a href="admin_add_product.php" class="btn-add">+ Add New Product</a>
        </div>
        
        <!-- Filters -->
        <form method="GET" class="filters">
            <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
            <select name="category">
                <option value="all">All Categories</option>
                <option value="menswear" <?php echo $category_filter == 'menswear' ? 'selected' : ''; ?>>Menswear</option>
                <option value="womenswear" <?php echo $category_filter == 'womenswear' ? 'selected' : ''; ?>>Womenswear</option>
                <option value="books" <?php echo $category_filter == 'books' ? 'selected' : ''; ?>>Books</option>
                <option value="accessories" <?php echo $category_filter == 'accessories' ? 'selected' : ''; ?>>Accessories</option>
            </select>
            <button type="submit">Filter</button>
            <a href="admin_products.php" style="padding: 10px; background: #ddd; text-decoration: none; color: #333; border-radius: 6px;">Reset</a>
        </form>
        
        <!-- Products Table -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($product = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td><img src="../<?php echo $product['image']; ?>" class="product-image" onerror="this.src='../images/placeholder.jpg'"></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>R <?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo ucfirst($product['category']); ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td>
                                <a href="admin_edit_product.php?id=<?php echo $product['id']; ?>" class="btn-edit">Edit</a>
                                <a href="admin_delete_product.php?id=<?php echo $product['id']; ?>" class="btn-delete" onclick="return confirm('Delete <?php echo addslashes($product['name']); ?>?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align: center;">No products found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>