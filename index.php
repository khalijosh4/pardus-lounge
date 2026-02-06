<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get upcoming events
$events = getEvents($conn);
$events = array_slice($events, 0, 3); // Show only 3 events on homepage
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pardus Lounge - Where Flavor Meets Ambiance</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <div class="logo-img-wrapper">
                <img src="assets/images/logo.jpg" alt="pardus logo">
                </div>
                <span>PARDUS LOUNGE</span></div>
            <div class="menu-toggle" id="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul class="nav-menu" id="nav-menu">
                <li class="nav-item"><a href="index.php" class="nav-link active">HOME</a></li>
                <li class="nav-item"><a href="uploads/events/about.php" class="nav-link">ABOUT</a></li>
                <li class="nav-item"><a href="uploads/events/menu.php" class="nav-link">MENU</a></li>
                <li class="nav-item"><a href="uploads/events/events.php" class="nav-link">EVENTS</a></li>
                <li class="nav-item"><a href="uploads/events/contact.php" class="nav-link">CONTACT</a></li>
                <!-- <li class="nav-item"><a href="admin/login.php" class="nav-link admin-link">ADMIN</a></li> -->
            </ul>
        </div>
    </nav>

    <!-- Hero Video Section -->
    <section class="hero-section">
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="pardus.mp4" type="video/mp4">
        </video>
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>PARDUS LOUNGE</h1>
                <p>Where Flavor Meets Ambiance</p>
                <a href="uploads/events/menu.php" class="cta-button">VIEW MENU</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <h2>Welcome to Pardus Lounge</h2>
        <p>
            Experience exceptional food, craft cocktails, and unforgettable moments at Luxe Bar & Grill. 
            Our talented chefs craft each dish with passion using the finest locally-sourced ingredients, 
            while our expert mixologists complement every meal.
        </p>
       <a href="uploads/events/about.php" class="cta-button">Learn More</a>
    </section>

    <section class="explore-section">
        <div class="explore-container">
            <h2 class="section-title">Explore Our Space</h2>
            <div class="explore-grid">
                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&q=80" alt="Interior">
                        </div>
                        <div class="flip-card-back">
                            <h3>ELEGANT INTERIOR</h3>
                        </div>
                    </div>
                </div>

                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=800&q=80" alt="Bar">
                        </div>
                        <div class="flip-card-back">
                            <h3>PREMIUM BAR</h3>
                        </div>
                    </div>
                </div>

                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="https://images.unsplash.com/photo-1514933651103-005eec06c04b?w=800&q=80" alt="Dining">
                        </div>
                        <div class="flip-card-back">
                            <h3>FINE DINING</h3>
                        </div>
                    </div>
                </div>

                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=800&q=80" alt="Grill">
                        </div>
                        <div class="flip-card-back">
                            <h3>SIGNATURE GRILL</h3>
                        </div>
                    </div>
                </div>

                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="https://images.unsplash.com/photo-1470337458703-46ad1756a187?w=800&q=80" alt="Cocktails">
                        </div>
                        <div class="flip-card-back">
                            <h3>KANYWAJI TAMU</h3>
                        </div>
                    </div>
                </div>

                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=800&q=80" alt="Cuisine">
                        </div>
                        <div class="flip-card-back">
                            <h3>EXQUISITE CUISINE</h3>
                        </div>
                    </div>
                </div>

                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?w=800&q=80" alt="Lounge">
                        </div>
                        <div class="flip-card-back">
                            <h3>COZY LOUNGE</h3>
                        </div>
                    </div>
                </div>

                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="https://images.unsplash.com/photo-1551024601-bec78aea704b?w=800&q=80" alt="Outdoor">
                        </div>
                        <div class="flip-card-back">
                            <h3>OUTDOOR TERRACE</h3>
                        </div>
                    </div>
                </div>

                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800&q=80" alt="Gourmet">
                        </div>
                        <div class="flip-card-back">
                            <h3>GOURMET DISHES</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Featured Events -->
    <?php if (!empty($events)): ?>
    <section class="events-section">
        <div class="events-container">
            <h2 class="section-title">Upcoming Events</h2>
            <div class="events-grid">
                <?php foreach ($events as $event): ?>
                <div class="event-card">
                    <img src="<?php echo htmlspecialchars($event['image_path']); ?>" 
                         alt="<?php echo htmlspecialchars($event['title']); ?>" 
                         class="event-image">
                    <div class="event-content">
                        <div class="event-date">
                            <?php echo formatDate($event['event_date']); ?> at <?php echo date('g:i A', strtotime($event['event_time'])); ?>
                        </div>
                        <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                        <p class="event-description"><?php echo htmlspecialchars($event['description']); ?></p>
                        <p class="event-location">📍 <?php echo htmlspecialchars($event['location']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="uploads/events/events.php" class="cta-button">View All Events</a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="assets/script.js"></script>
</body>
</html>