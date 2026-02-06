<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

$events = getEvents($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - PARDUS LOUNGE</title>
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
                <li class="nav-item"><a href="menu.php" class="nav-link">MENU</a></li>
                <li class="nav-item"><a href="events.php" class="nav-link active">EVENTS</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link">CONTACT</a></li>
                <!-- <li class="nav-item"><a href="admin/login.php" class="nav-link admin-link">ADMIN</a></li> -->
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <h1>Upcoming Events</h1>
        <p>Join Us for Unforgettable Experiences</p>
    </section>

    <!-- Events Section -->
    <section class="events-section">
        <div class="events-container">
            <div class="events-grid">
                <?php if (empty($events)): ?>
                <div class="no-events" style="grid-column: 1/-1;">
                    <i class="fas fa-calendar-alt"></i>
                    <h3>No Upcoming Events</h3>
                    <p>Check back soon for exciting events and special occasions!</p>
                </div>
                <?php else: ?>
                    <?php foreach ($events as $event): ?>
                    <div class="event-card">
                        <img src="<?php echo htmlspecialchars($event['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($event['title']); ?>" 
                             class="event-image"
                             onerror="this.src='https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800'">
                        <div class="event-content">
                            <div class="event-date">
                                <i class="fas fa-calendar"></i>
                                <?php echo formatDate($event['event_date']); ?> at <?php echo date('g:i A', strtotime($event['event_time'])); ?>
                            </div>
                            <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p class="event-description"><?php echo htmlspecialchars($event['description']); ?></p>
                            <p class="event-location">
                                <i class="fas fa-map-marker-alt"></i> 
                                <?php echo htmlspecialchars($event['location']); ?>
                            </p>
                        </div>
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