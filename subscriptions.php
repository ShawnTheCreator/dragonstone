<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

// Get subscription-eligible products
$stmt = $pdo->query(
    "SELECT p.*, c.name as category_name 
     FROM products p 
     JOIN categories c ON p.category_id = c.id 
     WHERE p.is_active = 1 AND p.category_id IN (1, 3, 4) 
     ORDER BY p.name ASC"
);

$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscriptions - DragonStone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .subscriptions-hero {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 6rem 0 4rem;
            color: white;
            text-align: center;
        }
        .subscriptions-hero h1 { font-size: 3rem; margin-bottom: 1rem; color: white; }
        .subscriptions-hero p { font-size: 1.2rem; max-width: 700px; margin: 0 auto; opacity: 0.95; }
        .benefits-section { padding: 4rem 0; background: white; }
        .benefits-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem; }
        .benefit-card { text-align: center; padding: 2rem; }
        .benefit-icon { width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2rem; }
        .benefit-card h3 { font-size: 1.3rem; margin-bottom: 0.5rem; }
        .benefit-card p { color: var(--gray); }
        .how-it-works { padding: 4rem 0; background: var(--light); }
        .steps-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-top: 2rem; }
        .step-card { text-align: center; }
        .step-number { width: 60px; height: 60px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem; font-weight: 700; }
        .products-section { padding: 4rem 0; }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="subscriptions-hero">
        <div class="container">
            <h1><i class="fas fa-sync"></i> Subscribe & Save</h1>
            <p>Never run out of your eco-friendly essentials. Subscribe to your favorite products and enjoy automatic deliveries with exclusive discounts.</p>
        </div>
    </div>
    
    <section class="benefits-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Why Subscribe?</span>
                <h2 class="section-title">Subscription Benefits</h2>
            </div>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon"><i class="fas fa-percentage"></i></div>
                    <h3>Save 15%</h3>
                    <p>Get 15% off on all subscription orders</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon"><i class="fas fa-truck"></i></div>
                    <h3>Free Shipping</h3>
                    <p>Always free shipping on subscriptions</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon"><i class="fas fa-calendar-alt"></i></div>
                    <h3>Flexible Schedule</h3>
                    <p>Choose weekly, bi-weekly, or monthly deliveries</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon"><i class="fas fa-pause"></i></div>
                    <h3>Easy Management</h3>
                    <p>Pause, skip, or cancel anytime</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="how-it-works">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Simple Process</span>
                <h2 class="section-title">How It Works</h2>
            </div>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>Choose Products</h3>
                    <p>Select your favorite eco-friendly items</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>Set Frequency</h3>
                    <p>Pick your delivery schedule</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>Relax</h3>
                    <p>We'll deliver right to your door</p>
                </div>
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3>Manage Easily</h3>
                    <p>Update or cancel anytime online</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="products-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Available Products</span>
                <h2 class="section-title">Subscribe to Your Favorites</h2>
                <p class="section-subtitle">Choose from our most popular eco-friendly essentials</p>
            </div>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             onerror="this.src='https://via.placeholder.com/300x300/4f6f52/ffffff?text=<?php echo urlencode($product['name']); ?>'">
                        <span class="product-badge" style="background: var(--secondary);">Subscribe & Save 15%</span>
                    </div>
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-desc"><?php echo htmlspecialchars($product['short_description'] ?? 'Eco-friendly sustainable product'); ?></p>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="price-current"><?php echo format_price($product['price'] * 0.85); ?>/mo</span>
                                <span class="price-old"><?php echo format_price($product['price']); ?></span>
                            </div>
                            <a href="product-detail.php?slug=<?php echo htmlspecialchars($product['slug']); ?>" class="btn btn-primary btn-sm">Subscribe</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
