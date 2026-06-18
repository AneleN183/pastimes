<?php
// index.php - Homepage
include('dbConn.php');

// Show success message if any
$message = isset($_GET['message']) ? $_GET['message'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes | Home </title> 
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <?php if($message): ?>
        <div style="background: cream white; color: white; text-align: center; padding: 10px; margin: 10px;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <section class="hero" style="text-align:center; padding:60px; background:#fff; color:#000000;">
        <h2>Vintage Style, Modern Ease</h2>
        <p>Curated fashion and literature for the discerning collector.</p>
    </section>
    
    <section class="categories" style="display:flex; justify-content:space-around; padding:40px;">
        <div class="category-card">
            <h3>Menswear</h3>
            <a href="category.php?type=menswear" class="btn-view" style="color:#000000;">Browse Men's</a>
        </div>
        <div class="category-card">
            <h3>Womenswear</h3>
            <a href="category.php?type=womenswear" class="btn-view" style="color:#000000;">Browse Women's</a>
        </div>
        <div class="category-card">
            <h3>Books</h3>
            <a href="category.php?type=books" class="btn-view" style="color:#000000;">Browse Books</a>
        </div>
    </section>
    
    <section class="featured" style="padding:40px; background:#f9f9f9;">
        <h2 style="text-align:center; color:#000000">Featured Products</h2>
        <div class="product-grid">
            <?php
            $featured_query = "SELECT * FROM products LIMIT 3";
            $featured_result = mysqli_query($conn, $featured_query);
            
            // Check if query was successful
            if($featured_result && mysqli_num_rows($featured_result) > 0) {
                while($product = mysqli_fetch_assoc($featured_result)) {
                    ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="price">R <?php echo number_format($product['price'], 2); ?></p>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-view"style="color:#000000;">View Item</a>
                    </div>
                    <?php
                }
            } else {
                echo '<p style="text-align:center;">No featured products available.</p>';
            }
            ?>
        </div>
    </section>
</body>
</html>