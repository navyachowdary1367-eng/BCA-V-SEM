
<?php
include "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>KisanConnect | Connecting Farmers to Better Opportunities</title>

    <link rel="stylesheet" href="/Kisanconnect/style.css?v=12">
</head>

<body>

<!-- NAVIGATION -->
<header class="navbar">
    <a href="index.php" class="logo">🌱 KisanConnect</a>

    <nav>
        <a href="index.php" class="active">Home</a>
        <a href="#about">About</a>
        <a href="#services">Services</a>
        <a href="marketplace.php">Marketplace</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="login.php" class="login-btn">Login →</a>
</header>


<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">

        <div class="badge">✓ Your Trusted Agricultural Marketplace</div>

        <h1>
            Connecting Farmers<br>
            to Better <span>Opportunities.</span>
        </h1>

        <p>
            Sell your crops directly to buyers, explore new market
            opportunities and build stronger connections through
            one simple agricultural platform.
        </p>

        <div class="hero-buttons">
            <a href="marketplace.php" class="primary-btn">
                Explore Marketplace →
            </a>

            <a href="register.php" class="secondary-btn">
                Join KisanConnect
            </a>
        </div>

        <div class="hero-note">
            🌾 Supporting farmers. Connecting buyers. Growing together.
        </div>
    </div>


    
    </div>
</section>


<!-- STATISTICS -->
<section class="stats">
    <div class="stat-card">
        <h2>12,450+</h2>
        <p>Farmers</p>
    </div>

    <div class="stat-card">
        <h2>8,200+</h2>
        <p>Crop Listings</p>
    </div>

    <div class="stat-card">
        <h2>3,150+</h2>
        <p>Buyers</p>
    </div>

    <div class="stat-card">
        <h2>₹14.8 Cr+</h2>
        <p>Direct Transactions</p>
    </div>
</section>


<!-- ABOUT -->
<section class="section about-section" id="about">
    <div class="section-title">
        <span>ABOUT KISANCONNECT</span>
        <h2>Technology for a Better Agricultural Future</h2>
        <p>
            We bring farmers and buyers together through a digital
            platform designed to make agricultural trading simpler,
            more accessible and more transparent.
        </p>
    </div>

    <div class="about-highlight">
        <div class="about-symbol">🌱</div>
        <div>
            <h3>From the Farm to the Marketplace</h3>
            <p>
                Help farmers showcase their produce and make it easier
                for buyers to discover available agricultural products.
            </p>
        </div>
        <a href="marketplace.php" class="text-link">Explore produce →</a>
    </div>
</section>


<!-- FEATURED CROPS -->
<section class="featured-section" id="featured">
    <div class="section-title">
        <span>EXPLORE THE MARKETPLACE</span>
        <h2>Discover Fresh Farm Produce</h2>
        <p>
            Explore agricultural products and connect with farmers
            through the KisanConnect marketplace.
        </p>
    </div>

    <div class="featured-grid">

        <a href="marketplace.php" class="crop-card">
            <div class="crop-visual tomato-visual">
                <span>🍅</span>
            </div>
            <div class="crop-info">
                <span class="crop-category">FRESH PRODUCE</span>
                <h3>Tomatoes</h3>
                <p>Explore available tomato listings.</p>
                <span class="crop-link">View marketplace →</span>
            </div>
        </a>

        <a href="marketplace.php" class="crop-card">
            <div class="crop-visual onion-visual">
                <span>🧅</span>
            </div>
            <div class="crop-info">
                <span class="crop-category">FARM PRODUCE</span>
                <h3>Onions</h3>
                <p>Discover onion listings from farmers.</p>
                <span class="crop-link">View marketplace →</span>
            </div>
        </a>

        <a href="marketplace.php" class="crop-card">
            <div class="crop-visual maize-visual">
                <span>🌽</span>
            </div>
            <div class="crop-info">
                <span class="crop-category">FIELD CROPS</span>
                <h3>Maize</h3>
                <p>Explore available maize products.</p>
                <span class="crop-link">View marketplace →</span>
            </div>
        </a>

        <a href="marketplace.php" class="crop-card">
            <div class="crop-visual gram-visual">
                <span>🌿</span>
            </div>
            <div class="crop-info">
                <span class="crop-category">PULSES</span>
                <h3>Green Gram</h3>
                <p>Discover pulse listings in the marketplace.</p>
                <span class="crop-link">View marketplace →</span>
            </div>
        </a>

    </div>

    <div class="featured-action">
        <a href="marketplace.php" class="primary-btn">
            View All Marketplace Listings →
        </a>
    </div>
</section>


<!-- SERVICES -->
<section class="section services-section" id="services">
    <div class="section-title">
        <span>OUR SERVICES</span>
        <h2>Everything You Need to Grow</h2>
        <p>
            Useful digital services for farmers and agricultural buyers.
        </p>
    </div>

    <div class="service-grid">
        <div class="service-card">
            <div class="service-icon">🛒</div>
            <h3>Agricultural Marketplace</h3>
            <p>
                Browse crop listings and help buyers discover produce
                offered by farmers.
            </p>
            <a href="marketplace.php" class="text-link">Explore marketplace →</a>
        </div>

        <div class="service-card">
            <div class="service-icon">🤝</div>
            <h3>Direct Buyer Connections</h3>
            <p>
                Connect farmers and buyers through product requests
                and direct communication.
            </p>
        </div>

        <div class="service-card">
            <div class="service-icon">📊</div>
            <h3>Mandi Price Information</h3>
            <p>
                Make informed selling decisions using relevant
                agricultural market information.
            </p>
        </div>

        <div class="service-card">
            <div class="service-icon">🌦️</div>
            <h3>Agricultural Advisory</h3>
            <p>
                Find useful agricultural information, farming guidance
                and scheme-related resources.
            </p>
        </div>

        <div class="service-card">
            <div class="service-icon">📢</div>
            <h3>Complaints & Support</h3>
            <p>
                Access available support features and raise concerns
                through the platform.
            </p>
        </div>

        <div class="service-card">
            <div class="service-icon">📱</div>
            <h3>Simple Digital Access</h3>
            <p>
                Navigate crop listings and platform features through
                a clear, user-friendly website.
            </p>
        </div>
    </div>
</section>


<!-- WHY KISANCONNECT -->
<section class="why-section">
    <div class="section-title">
        <span>WHY KISANCONNECT?</span>
        <h2>Better Connections. Better Opportunities.</h2>
        <p>
            A digital platform designed around agricultural needs.
        </p>
    </div>

    <div class="why-grid">
        <div>
            <span class="why-number">01</span>
            <h3>Direct Connections</h3>
            <p>
                Bring farmers and buyers together through one platform.
            </p>
        </div>

        <div>
            <span class="why-number">02</span>
            <h3>Transparent Listings</h3>
            <p>
                Browse available products and their provided details.
            </p>
        </div>

        <div>
            <span class="why-number">03</span>
            <h3>Easy to Use</h3>
            <p>
                Find marketplace features through a simple interface.
            </p>
        </div>

        <div>
            <span class="why-number">04</span>
            <h3>Support & Communication</h3>
            <p>
                Use available platform features to communicate and
                access support.
            </p>
        </div>
    </div>
</section>



</section>


<!-- FOOTER -->
<footer id="contact">
    <div class="footer-content">

        <div class="footer-brand">
            <h2>🌱 KisanConnect</h2>
            
<p>Empowering Farmers. Enriching Agriculture.</p>
<p>Helping farmers reach new markets, build trusted partnerships, and grow their agricultural businesses.</p>

        </div>

        <div>
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="#about">About Us</a>
            <a href="#services">Our Services</a>
            <a href="marketplace.php">Marketplace</a>
        </div>

        <div>
            <h3>Get Started</h3>
            <a href="login.php">Login</a>
            <a href="register.php">Create an Account</a>
            <p>Farmer Helpline: 1800-KISAN-HELP</p>
        </div>
    </div>

    <div class="copyright">
        © 2026 KisanConnect. Academic BCA Project.
    </div>
</footer>

</body>
</html>
