<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

$category = isset($_GET['category']) ? sanitize($_GET['category']) : 'all';
$menuItems = getMenuItems($conn, $category);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu - Pardus Lounge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
        <div class="logo">
                <div class="logo-img-wrapper">
                <img src="../../assets/images/logo.jpg" alt="">
                </div>
                <span>PARDUS LOUNGE</span></div>
            <div class="menu-toggle" id="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul class="nav-menu" id="nav-menu">
                <li class="nav-item"><a href="../../index.php" class="nav-link">HOME</a></li>
                <li class="nav-item"><a href="about.php" class="nav-link">ABOUT</a></li>
                <li class="nav-item"><a href="menu.php" class="nav-link active">MENU</a></li>
                <li class="nav-item"><a href="events.php" class="nav-link">EVENTS</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link">CONTACT</a></li>
                <!-- <li class="nav-item"><a href="admin/login.php" class="nav-link admin-link">ADMIN</a></li> -->
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <h1>Our Menu</h1>
        <p>Discover Our Exquisite Selection</p>
    </section>

    <!-- Menu Section -->
    <section class="menu-section">
        <div class="menu-container">
            <!-- Category Filters -->
            <div class="menu-categories">
                <a href="menu.php?category=all" class="category-btn <?php echo $category == 'all' ? 'active' : ''; ?>">All</a>
                <a href="menu.php?category=drinks" class="category-btn <?php echo $category == 'drinks' ? 'active' : ''; ?>">Drinks</a>
                <a href="menu.php?category=accompaniments" class="category-btn <?php echo $category == 'accompaniments' ? 'active' : ''; ?>">Accompaniments</a>
                <a href="menu.php?category=soup" class="category-btn <?php echo $category == 'soup' ? 'active' : ''; ?>">Soup</a>
                <a href="menu.php?category=pardus special" class="category-btn <?php echo $category == 'pardus special' ? 'active' : ''; ?>">Pardus Special</a>
                <a href="menu.php?category=sides" class="category-btn <?php echo $category == 'Sides' ? 'active' : ''; ?>">Sides</a>
                <a href="menu.php?category=Platters" class="category-btn <?php echo $category == 'Platters' ? 'active' : ''; ?>">Platters</a>
                <a href="menu.php?category=Snacks" class="category-btn <?php echo $category == 'Snacks' ? 'active' : ''; ?>">Snacks</a>
            </div>

            <!-- Menu Grid -->
            <div class="menu-grid">
                <?php if (empty($menuItems)): ?>
                <div class="no-menu-items">
                    <i class="fas fa-utensils"></i>
                    <p>No menu items available in this category.</p>
                </div>
                <?php else: ?>
                    <?php foreach ($menuItems as $item): ?>
                    <div class="menu-item">
                        <div class="menu-item-header">
                            <span class="menu-item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                            <span class="menu-item-price"><?php echo formatPrice($item['price']); ?></span>
                        </div>
                        <p class="menu-item-description"><?php echo htmlspecialchars($item['description']); ?></p>
                        <span class="menu-item-category"><?php echo strtoupper($item['category']); ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include '../../includes/footer.php'; ?>

   <script src="../../assets/script.js"></script>
</body>
</html>