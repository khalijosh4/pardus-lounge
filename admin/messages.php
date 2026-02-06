<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

// Handle mark as read
if (isset($_GET['mark_read'])) {
    $message_id = intval($_GET['mark_read']);
    $sql = "UPDATE contact_messages SET status = 'read' WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $message_id);
    
    if ($stmt->execute()) {
        setFlashMessage('success', 'Message marked as read!');
    } else {
        setFlashMessage('error', 'Failed to update message status');
    }
    
    header('Location: messages.php');
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $message_id = intval($_GET['delete']);
    $sql = "DELETE FROM contact_messages WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $message_id);
    
    if ($stmt->execute()) {
        setFlashMessage('success', 'Message deleted successfully!');
    } else {
        setFlashMessage('error', 'Failed to delete message');
    }
    
    header('Location: messages.php');
    exit();
}

// Get filter
$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'all';

// Get all messages
if ($filter === 'unread') {
    $sql = "SELECT * FROM contact_messages WHERE status = 'unread' ORDER BY created_at DESC";
} elseif ($filter === 'read') {
    $sql = "SELECT * FROM contact_messages WHERE status = 'read' ORDER BY created_at DESC";
} else {
    $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
}

$stmt = $conn->prepare($sql);
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body class="admin-body">
    <nav class="admin-nav">
        <div class="admin-nav-container">
            <div class="logo">PARDUS LOUNGE</div>
            <div class="admin-user">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <aside class="admin-sidebar">
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
                <li><a href="menu.php"><i class="fas fa-utensils"></i> Manage Menu</a></li>
                <li class="active"><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a></li>
            </ul>
        </aside>

        <main class="admin-main">
            <div class="dashboard-header">
                <h1>Contact Messages</h1>
                <p>View and manage customer inquiries</p>
            </div>

            <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?>">
                <?php echo $flash['message']; ?>
            </div>
            <?php endif; ?>

            <!-- Filter Buttons -->
            <div class="message-filters">
                <a href="messages.php?filter=all" class="filter-btn <?php echo $filter === 'all' ? 'active' : ''; ?>">
                    <i class="fas fa-inbox"></i> All (<?php echo count($messages); ?>)
                </a>
                <a href="messages.php?filter=unread" class="filter-btn <?php echo $filter === 'unread' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Unread (<?php echo getUnreadMessagesCount($conn); ?>)
                </a>
                <a href="messages.php?filter=read" class="filter-btn <?php echo $filter === 'read' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope-open"></i> Read
                </a>
            </div>

            <!-- Messages List -->
            <div class="messages-container">
                <?php if (empty($messages)): ?>
                <div class="no-data">
                    <i class="fas fa-inbox"></i>
                    <p>No messages found.</p>
                </div>
                <?php else: ?>
                <div class="messages-list">
                    <?php foreach ($messages as $message): ?>
                    <div class="message-card <?php echo $message['status'] === 'unread' ? 'unread' : ''; ?>">
                        <div class="message-header">
                            <div class="message-from">
                                <i class="fas fa-user-circle"></i>
                                <div>
                                    <strong><?php echo htmlspecialchars($message['name']); ?></strong>
                                    <span class="message-email"><?php echo htmlspecialchars($message['email']); ?></span>
                                </div>
                            </div>
                            <div class="message-meta">
                                <span class="message-date">
                                    <i class="fas fa-clock"></i>
                                    <?php echo date('M d, Y - g:i A', strtotime($message['created_at'])); ?>
                                </span>
                                <?php if ($message['status'] === 'unread'): ?>
                                <span class="status-badge unread">Unread</span>
                                <?php else: ?>
                                <span class="status-badge read">Read</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="message-body">
                            <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                        </div>
                        
                        <div class="message-actions">
                            <?php if ($message['status'] === 'unread'): ?>
                            <a href="?mark_read=<?php echo $message['id']; ?>" class="btn-icon btn-read" title="Mark as Read">
                                <i class="fas fa-check"></i>
                            </a>
                            <?php endif; ?>
                            
                            <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>" class="btn-icon btn-reply" title="Reply via Email">
                                <i class="fas fa-reply"></i>
                            </a>
                            
                            <a href="?delete=<?php echo $message['id']; ?>" class="btn-icon btn-delete" 
                               onclick="return confirm('Are you sure you want to delete this message?')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <style>
       
    </style>

    <script src="../../assets/admin.js"></script>
</body>
</html>