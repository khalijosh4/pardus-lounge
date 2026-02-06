<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $category = sanitize($_POST['category']);
    $price = floatval($_POST['price']);
    $description = sanitize($_POST['description']);
    $menu_id = isset($_POST['menu_id']) ? intval($_POST['menu_id']) : 0;

    if (empty($name) || empty($category) || empty($price) || empty($description)) {
        setFlashMessage('error', 'All fields are required');
    } else {
        if ($menu_id > 0) {
            // Update
            $sql = "UPDATE menu_items SET name = :name, category = :category, price = :price, 
                    description = :description WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $menu_id);
            $message = 'Menu item updated successfully!';
        } else {
            // Insert
            $sql = "INSERT INTO menu_items (name, category, price, description) 
                    VALUES (:name, :category, :price, :description)";
            $stmt = $conn->prepare($sql);
            $message = 'Menu item added successfully!';
        }

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':description', $description);

        if ($stmt->execute()) {
            setFlashMessage('success', $message);
        } else {
            setFlashMessage('error', 'Failed to save menu item');
        }

        header('Location: menu.php');
        exit();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $menu_id = intval($_GET['delete']);
    $sql = "DELETE FROM menu_items WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $menu_id);
    
    if ($stmt->execute()) {
        setFlashMessage('success', 'Menu item deleted successfully!');
    } else {
        setFlashMessage('error', 'Failed to delete menu item');
    }
    
    header('Location: menu.php');
    exit();
}

// Get menu item for editing
$edit_item = null;
if (isset($_GET['edit'])) {
    $edit_item = getMenuItemById($conn, intval($_GET['edit']));
}

// Get all menu items
$menuItems = getMenuItems($conn);
$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body class="admin-body">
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
        <aside class="admin-sidebar">
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
                <li class="active"><a href="menu.php"><i class="fas fa-utensils"></i> Manage Menu</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a></li>
            </ul>
        </aside>

        <main class="admin-main">
            <div class="dashboard-header">
                <h1>Manage Menu</h1>
                <p>Add, edit, or delete menu items</p>
            </div>

            <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?>">
                <?php echo $flash['message']; ?>
            </div>
            <?php endif; ?>

            <div class="admin-content-grid">
                <!-- Add/Edit Menu Form -->
                <div class="admin-card">
                    <h2><?php echo $edit_item ? 'Edit Menu Item' : 'Add New Item'; ?></h2>
                    <form method="POST" action="">
                        <?php if ($edit_item): ?>
                        <input type="hidden" name="menu_id" value="<?php echo $edit_item['id']; ?>">
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="name">Item Name *</label>
                            <input type="text" id="name" name="name" required 
                                   value="<?php echo $edit_item ? htmlspecialchars($edit_item['name']) : ''; ?>">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="category">Category *</label>
                                <select id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="drinks" <?php echo ($edit_item && $edit_item['category'] == 'drinks') ? 'selected' : ''; ?>>Drinks</option>
                                    <option value="Accompaniments" <?php echo ($edit_item && $edit_item['category'] == 'Accompaniments') ? 'selected' : ''; ?>>Accompaniments</option>
                                    <option value="Soup" <?php echo ($edit_item && $edit_item['category'] == 'Soup') ? 'selected' : ''; ?>>Soup</option>
                                    <option value="pardus special" <?php echo ($edit_item && $edit_item['category'] == 'Pardus Special') ? 'selected' : ''; ?>>Pardus Special</option>  
                                     <option value="Sides" <?php echo ($edit_item && $edit_item['category'] == 'sides') ? 'selected' : ''; ?>>Sides</option>
                                     <option value="Platters" <?php echo ($edit_item && $edit_item['category'] == 'Platters') ? 'selected' : ''; ?>>Platters</option>
                                    <option value="Snacks" <?php echo ($edit_item && $edit_item['category'] == 'Snacks') ? 'selected' : ''; ?>>Snacks</option>
                                    
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="price">Price ($) *</label>
                                <input type="number" id="price" name="price" step="0.01" min="0" required 
                                       value="<?php echo $edit_item ? $edit_item['price'] : ''; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" rows="4" required><?php echo $edit_item ? htmlspecialchars($edit_item['description']) : ''; ?></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> <?php echo $edit_item ? 'Update Item' : 'Add Item'; ?>
                            </button>
                            <?php if ($edit_item): ?>
                            <a href="menu.php" class="btn btn-secondary">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Menu Items List -->
                <div class="admin-card">
                    <h2>All Menu Items (<?php echo count($menuItems); ?>)</h2>
                    
                    <?php if (empty($menuItems)): ?>
                    <p class="no-data">No menu items found. Add your first item!</p>
                    <?php else: ?>
                    <div class="items-list">
                        <?php foreach ($menuItems as $item): ?>
                        <div class="menu-item-card">
                            <div class="menu-item-header">
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <span class="price"><?php echo formatPrice($item['price']); ?></span>
                            </div>
                            <span class="category-badge category-<?php echo $item['category']; ?>">
                                <?php echo ucfirst($item['category']); ?>
                            </span>
                            <p class="description"><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="item-actions">
                                <a href="?edit=<?php echo $item['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $item['id']; ?>" class="btn-icon btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this item?')" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>