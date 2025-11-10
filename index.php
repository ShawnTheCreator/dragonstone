<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

$featured_products = get_featured_products($pdo, 8);
$categories = get_categories($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DragonStone - Sustainable Living Reimagined</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section with Background Image -->
    <section class="hero-section" id="home">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-leaf"></i>
                <span>Beautiful Sustainable Living</span>
            </div>
            <h1 class="hero-title">
                <span class="hero-title-line">Planet - Friendly</span>
                <span class="hero-title-line">Sustainable Living</span>
            </h1>
            <div class="hero-cta">
                <a href="products.php" class="btn btn-primary">
                    <span>Explore More</span>
                </a>
                <a href="about.php" class="btn btn-secondary">
                    <span>How It Works</span>
                </a>
            </div>
        </div>
        <!-- Wavy Bottom -->
        <div class="wave-divider">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0,0 C150,100 350,0 600,50 C850,100 1050,0 1200,50 L1200,120 L0,120 Z" fill="#faf8f1"></path>
            </svg>
        </div>
    </section>

    <!-- About Section with Circular Images -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-images">
                    <div class="image-grid">
                        <div class="image-item large">
                            <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?w=400" alt="Gardening" onerror="this.src='https://via.placeholder.com/400x500/4f6f52/ffffff?text=Eco+Living'">
                        </div>
                        <div class="image-item small top">
                            <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=300" alt="Greenhouse" onerror="this.src='https://via.placeholder.com/300x300/4f6f52/ffffff?text=Sustainable'">
                        </div>
                        <div class="image-item small bottom">
                            <img src="https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?w=300" alt="Plants" onerror="this.src='https://via.placeholder.com/300x300/4f6f52/ffffff?text=Green+Living'">
                        </div>
                    </div>
                    <div class="eco-badge">
                        <i class="fas fa-leaf"></i>
                        <span>100% Organic</span>
                    </div>
                </div>
                <div class="about-text">
                    <span class="section-badge">About DragonStone</span>
                    <h2 class="section-title">We'll Help You To Create Your Sustainable Home</h2>
                    <p class="section-description">Trusted by households nationwide, our experienced team delivers personalized sustainable solutions that combine beauty, functionality, and long-lasting value. Let us elevate your sustainability with expert care and attention to detail.</p>
                    <div class="features-list">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>House Sustainable Solutions</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Rooftop Eco-Living</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Lawn Planting & Cleaning</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Indoor Plantation</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Green House Nursery</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Vegetable Sustainable Living</span>
                        </div>
                    </div>
                    <a href="about.php" class="btn btn-primary">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="services-bg-overlay"></div>
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Best Services</span>
                <h2 class="section-title">The Best Choice For Your Sustainable Home</h2>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-broom"></i>
                    </div>
                    <h3>Lawn Maintenance</h3>
                    <p>Professional care to keep your lawn lush and healthy year-round.</p>
                    <a href="products.php?category=cleaning-supplies" class="service-link">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card active">
                    <div class="service-icon">
                        <i class="fas fa-tint"></i>
                    </div>
                    <h3>Watering & Irrigation</h3>
                    <p>Smart, water-efficient systems tailored to your garden’s needs.</p>
                    <a href="products.php?category=garden-outdoor" class="service-link">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3>Yard & Garden Decor</h3>
                    <p>Stylish, eco-conscious decor to enhance your outdoor space.</p>
                    <a href="products.php?category=home-living" class="service-link">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Plant Stands & Trays</h3>
                    <p>Handcrafted planters and stands for modern indoor gardening.</p>
                    <a href="products.php?category=garden-outdoor" class="service-link">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Growth Section -->
    <section class="growth-section">
        <div class="container">
            <div class="growth-content">
                <div class="growth-text">
                    <span class="section-badge">Core Features</span>
                    <h2 class="section-title">We Want To Help You To Grow Plant</h2>
                    <p class="section-description">We tailor every service to fit your unique needs and budget—no one-size-fits-all approach here. Every project is an opportunity to build lasting relationships with our clients.</p>
                    <div class="growth-features">
                        <div class="growth-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>We're Experienced Gardeners</span>
                        </div>
                        <div class="growth-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Gardening That Grows With You</span>
                        </div>
                        <div class="growth-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>We Always Prioritize Your Needs</span>
                        </div>
                        <div class="growth-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Shaping Spaces Around You</span>
                        </div>
                    </div>
                    <a href="about.php" class="btn btn-primary">Read More</a>
                </div>
                <div class="growth-image">
                    <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=600" alt="Greenhouse Gardening" onerror="this.src='https://via.placeholder.com/600x400/4f6f52/ffffff?text=Sustainable+Living'">
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="products-section" id="featured">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Best Sellers</span>
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle">Our most loved eco-friendly essentials</p>
            </div>
            <div class="products-grid">
                <?php foreach ($featured_products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             onerror="this.src='https://via.placeholder.com/300x300/4f6f52/ffffff?text=<?php echo urlencode($product['name']); ?>'">
                        <?php if ($product['compare_at_price']): ?>
                        <span class="product-badge">Sale</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-desc"><?php echo htmlspecialchars($product['short_description'] ?? 'Eco-friendly sustainable product'); ?></p>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="price-current"><?php echo format_price($product['price']); ?></span>
                                <?php if ($product['compare_at_price']): ?>
                                <span class="price-old"><?php echo format_price($product['compare_at_price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <a href="product-detail.php?slug=<?php echo htmlspecialchars($product['slug']); ?>" class="btn btn-primary btn-sm">View</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="section-cta">
                <a href="products.php" class="btn btn-primary">View All Products <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>