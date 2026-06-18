<?php
// admin_users.php - Manage all users
session_start();
include('../dbConn.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Handle verify action
if(isset($_GET['verify'])) {
    $user_id = (int)$_GET['verify'];
    mysqli_query($conn, "UPDATE users SET status = 'verified' WHERE id = $user_id");
    header("Location: admin_users.php?message=User verified");
    exit();
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

$query = "SELECT * FROM users WHERE role = 'user'";
if($search) {
    $query .= " AND (fullname LIKE '%$search%' OR email LIKE '%$search%' OR username LIKE '%$search%')";
}
if($status_filter && $status_filter != 'all') {
    $query .= " AND status = '$status_filter'";
}
$query .= " ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Users | Admin</title>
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
        .status-pending { background: #ff9800; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; display: inline-block; }
        .status-verified { background: #4caf50; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; display: inline-block; }
        .btn-verify { background: #ff9800; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; margin-right: 5px; }
        .btn-edit { background: #2196f3; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; margin-right: 5px; }
        .btn-delete { background: #c62828; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Manage Users</h1>
            <a href="admin_add_user.php" class="btn-add">+ Add New User</a>
        </div>
        
        <?php if(isset($_GET['message'])): ?>
            <div style="background:#e8f5e9; color:#2e7d32; padding:10px; border-radius:6px; margin-bottom:20px;">
                ✅ <?php echo $_GET['message']; ?>
            </div>
        <?php endif; ?>
        
        <!-- Filters -->
        <form method="GET" class="filters">
            <input type="text" name="search" placeholder="Search by name, email, username..." value="<?php echo htmlspecialchars($search); ?>">
            <select name="status">
                <option value="all">All Status</option>
                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="verified" <?php echo $status_filter == 'verified' ? 'selected' : ''; ?>>Verified</option>
            </select>
            <button type="submit">Filter</button>
            <a href="admin_users.php" style="padding: 10px; background: #ddd; text-decoration: none; color: #333; border-radius: 6px;">Reset</a>
        </form>
        
        <!-- Users Table -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($user = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td>
                                <?php if($user['status'] == 'pending'): ?>
                                    <span class="status-pending">Pending</span>
                                <?php else: ?>
                                    <span class="status-verified">Verified</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <?php if($user['status'] == 'pending'): ?>
                                    <a href="admin_users.php?verify=<?php echo $user['id']; ?>" class="btn-verify">Verify</a>
                                <?php endif; ?>
                                <a href="admin_edit_user.php?id=<?php echo $user['id']; ?>" class="btn-edit">Edit</a>
                                <a href="admin_delete_user.php?id=<?php echo $user['id']; ?>" class="btn-delete" onclick="return confirm('Delete <?php echo addslashes($user['fullname']); ?>?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align: center;">No users found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>