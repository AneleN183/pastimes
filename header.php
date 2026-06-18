<?php
// header.php - Dynamic header with session
session_start(); 
?>
<header>
    <div class="logo">
        <a href="index.php" style="text-decoration:none; color:inherit;">
            <h1>PASTIMES</h1>
        </a>
    </div>
    <nav>
        <ul>
            <li><a href="index.php">Home 🏠</a></li>
            <li><a href="category.php?type=menswear" style="color:#000000;">Menswear🚹</a></li>
            <li><a href="category.php?type=womenswear" style="color:#000000;">Womenswear🚺</a></li>
            <li><a href="category.php?type=books"style="color:#000000;">Books📚</a></li>
            <li><a href="cart.php"style="color:#000000;">Cart 🛒</a></li>
            <li><a href="messages/conversations.php"style="color:#000000;">Messages💬</a></li>
            <li><a href="reports/report_condition.php?order_id=0"style="color:#000000;">Report Issue⚠️</a></li>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><span style="color:#551A8B; font-weight: bold;">👋Hello! <?php echo htmlspecialchars($_SESSION['username']); ?></span></li>
                <li><a href="messages/conversations.php">Messages💬</a></li>
                
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <li><a href="admin/admin_dashboard.php">Dashboard</a></li>
                    <li><a href="admin/admin_delivery.php">Delivery</a></li>
                    <li><a href="admin/admin_reports.php">Reports</a></li>
                <?php elseif(isset($_SESSION['role']) && $_SESSION['role'] == 'seller'): ?>
                    <li><a href="seller/seller_dashboard.php">My Store</a></li>
                <?php else: ?>
                    <li><a href="reports/report_condition.php?order_id=0">Report Issue⚠️</a></li>
                <?php endif; ?>
                
                <li><a href="logout.php" style="color:#800020;">Logout❌</a></li>
            <?php else: ?>
                <li><a href="login.php">Login🪵</a></li>
                <li><a href="register.php">Register✏️</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>