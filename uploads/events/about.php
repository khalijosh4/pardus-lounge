<?php
// require_once 'config/database.php';
// require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - PARDUS LOUNGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
           <div class="logo">
                <div class="logo-img-wrapper">
              <img src="../../assets/images/logo.jpg" alt="pardus logo">
             </div>
                <span>PARDUS LOUNGE</span></div>
            <div class="menu-toggle" id="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul class="nav-menu" id="nav-menu">
                <li class="nav-item"><a href="../../index.php" class="nav-link">HOME</a></li>
                <li class="nav-item"><a href="about.php" class="nav-link active">ABOUT</a></li>
                <li class="nav-item"><a href="menu.php" class="nav-link">MENU</a></li>
                <li class="nav-item"><a href="events.php" class="nav-link">EVENTS</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link">CONTACT</a></li>
                <!-- <li class="nav-item"><a href="admin/login.php" class="nav-link admin-link">ADMIN</a></li> -->
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <h1>About PARDUS LOUNGE</h1>
        <p>Our Story, Our Passion, Our Commitment</p>
    </section>

    <!-- About Content -->
    <section class="about-section">
        <h2>Welcome to PARDUS LOUNGE</h2>
        <p>
            Since our establishment, PARDUS LOUNGE has been dedicated to creating a sophisticated yet 
            welcoming atmosphere where friends gather, families celebrate, and memories are made. We pride 
            ourselves on being more than just a restaurant we're a destination for exceptional experiences.
        </p>
        <p>
            Our journey began with a simple vision: to create a space where exceptional food, craft cocktails, 
            and warm hospitality come together seamlessly. Today, we're proud to be recognized as one of the 
            premier dining destinations in Thika, serving discerning guests who appreciate quality, 
            authenticity, and attention to detail.
        </p>
    </section>

    <!-- Our Philosophy -->
    <section class="about-section" style="background: #oe2238; padding: 4rem 2rem;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2>Our Philosophy</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                    <div style="font-size: 3rem; color: #d4af37; margin-bottom: 1rem;">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3 style="color: #333; margin-bottom: 1rem;">Fresh Ingredients</h3>
                    <p style="color: #666; line-height: 1.8;">
                        We source the finest locally-grown produce and premium ingredients to ensure every dish 
                        is bursting with flavor and nutrition.
                    </p>
                </div>

                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                    <div style="font-size: 3rem; color: #d4af37; margin-bottom: 1rem;">
                        <i class="fas fa-fire"></i>
                    </div>
                    <h3 style="color: #333; margin-bottom: 1rem;">Culinary Excellence</h3>
                    <p style="color: #666; line-height: 1.8;">
                        Our talented chefs bring years of experience and passion to every plate, creating 
                        signature dishes that delight the senses.
                    </p>
                </div>

                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                    <div style="font-size: 3rem; color: #d4af37; margin-bottom: 1rem;">
                        <i class="fas fa-cocktail"></i>
                    </div>
                    <h3 style="color: #333; margin-bottom: 1rem;">Lounge Specials</h3>
                    <p style="color: #666; line-height: 1.8;">
                        Our expert mixologists craft unique special meals using premium  and fresh ingredients, 
                        perfect for any occasion.
                    </p>
                </div>

                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                    <div style="font-size: 3rem; color: #d4af37; margin-bottom: 1rem;">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 style="color: #333; margin-bottom: 1rem;">Warm Hospitality</h3>
                    <p style="color: #666; line-height: 1.8;">
                        From the moment you walk in, our dedicated team ensures you feel welcomed, valued, 
                        and cared for throughout your visit.
                    </p>
                </div>

                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                    <div style="font-size: 3rem; color: #d4af37; margin-bottom: 1rem;">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 style="color: #333; margin-bottom: 1rem;">Memorable Experience</h3>
                    <p style="color: #666; line-height: 1.8;">
                        We create more than meals we craft experiences that bring people together and create 
                        lasting memories.
                    </p>
                </div>

                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                    <div style="font-size: 3rem; color: #d4af37; margin-bottom: 1rem;">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 style="color: #333; margin-bottom: 1rem;">Community Focus</h3>
                    <p style="color: #666; line-height: 1.8;">
                        We're proud to be part of the Nairobi community, supporting local suppliers and 
                        hosting events that bring people together.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="about-section">
        <h2>Meet Our Team</h2>
        <p style="margin-bottom: 3rem;">
            Behind every great dining experience is a passionate team dedicated to excellence. Our chefs, 
            mixologists, and service staff work together to create unforgettable moments for every guest.
        </p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto;">
            <div style="text-align: center;">
                <div style="width: 150px; height: 150px; margin: 0 auto 1rem; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user-tie" style="font-size: 4rem; color: white;"></i>
                </div>
                <h3 style="color: #333; margin-bottom: 0.5rem;">Executive Chef</h3>
                <p style="color: #d4af37; margin-bottom: 0.5rem;">Head of Culinary</p>
                <p style="color: #666;">20+ years of international experience</p>
            </div>

            <div style="text-align: center;">
                <div style="width: 150px; height: 150px; margin: 0 auto 1rem; border-radius: 50%; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-cocktail" style="font-size: 4rem; color: white;"></i>
                </div>
                <h3 style="color: #333; margin-bottom: 0.5rem;">Head Mixologist</h3>
                <p style="color: #d4af37; margin-bottom: 0.5rem;">Beverage Director</p>
                <p style="color: #666;">Award-winning cocktail creator</p>
            </div>

            <div style="text-align: center;">
                <div style="width: 150px; height: 150px; margin: 0 auto 1rem; border-radius: 50%; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-concierge-bell" style="font-size: 4rem; color: white;"></i>
                </div>
                <h3 style="color: #333; margin-bottom: 0.5rem;">Restaurant Manager</h3>
                <p style="color: #d4af37; margin-bottom: 0.5rem;">Operations Lead</p>
                <p style="color: #666;">Expert in hospitality excellence</p>
            </div>

            <div style="text-align: center;">
                <div style="width: 150px; height: 150px; margin: 0 auto 1rem; border-radius: 50%; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-utensils" style="font-size: 4rem; color: white;"></i>
                </div>
                <h3 style="color: #333; margin-bottom: 0.5rem;">Sous Chef</h3>
                <p style="color: #d4af37; margin-bottom: 0.5rem;">Kitchen Operations</p>
                <p style="color: #666;">Culinary arts specialist</p>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="about-section" style="background: linear-gradient(135deg, #0e2536 0%, #0e2536 0%); color: white; padding: 4rem 2rem;">
        <h2 style="color: white;">Visit Us Today</h2>
        <p style="color: rgba(255,255,255,0.9); max-width: 800px; margin: 0 auto 2rem;">
            Experience the perfect blend of exceptional cuisine, premium drinks, and warm hospitality. 
            Whether you're celebrating a special occasion or enjoying a casual evening out, Luxe Bar & Grill 
            is your destination for unforgettable dining experiences.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="menu.php" class="cta-button">View Our Menu</a>
            <a href="contact.php" class="cta-button" style="background: transparent; border: 2px solid white; color: white;">Contact Us</a>
        </div>
    </section>

    <!-- Footer -->
    <?php include '../../includes/footer.php'; ?>

    <script src="../../assets/script.js"></script>
</body>
</html>