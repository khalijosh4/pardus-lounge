<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in
requireLogin();

// Get statistics
$sql_events = "SELECT COUNT(*) as count FROM events";
$stmt = $conn->prepare($sql_events);
$stmt->execute();
$events_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

$sql_menu = "SELECT COUNT(*) as count FROM menu_items";
$stmt = $conn->prepare($sql_menu);
$stmt->execute();
$menu_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

$unread_messages = getUnreadMessagesCount($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PARDUS LOUNGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body class="admin-body">
    <!-- Admin Navigation -->
    <nav class="admin-nav">
        <div class="admin-nav-container">
            <div class="logo">PARDUS ADMIN</div>
            <div class="admin-user">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <ul class="sidebar-menu">
                <li class="active"><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
                <li><a href="menu.php"><i class="fas fa-utensils"></i> Manage Menu</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages 
                    <?php if ($unread_messages > 0): ?>
                    <span class="badge"><?php echo $unread_messages; ?></span>
                    <?php endif; ?>
                </a></li>
                <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="dashboard-header">
                <h1>Dashboard</h1>
                <p>Welcome to your admin panel</p>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #4CAF50;">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $events_count; ?></h3>
                        <p>Total Events</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #2196F3;">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $menu_count; ?></h3>
                        <p>Menu Items</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #FF9800;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $unread_messages; ?></h3>
                        <p>Unread Messages</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #9C27B0;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3>1</h3>
                        <p>Active Admins</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    <a href="events.php" class="action-btn">
                        <i class="fas fa-plus-circle"></i>
                        Add New Event
                    </a>
                    <a href="menu.php" class="action-btn">
                        <i class="fas fa-plus-circle"></i>
                        Add Menu Item
                    </a>
                    <a href="messages.php" class="action-btn">
                        <i class="fas fa-envelope-open"></i>
                        View Messages
                    </a>
                    <a href="../index.php" target="_blank" class="action-btn">
                        <i class="fas fa-eye"></i>
                        Preview Website
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/admin.js"></script>
</body>
</html>