<?php
require_once 'config/config.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - DragonStone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .about-hero { background: linear-gradient(135deg, var(--primary), var(--secondary)); padding: 6rem 0 4rem; color: white; text-align: center; }
        .about-hero h1 { font-size: 3rem; margin-bottom: 1rem; color: white; }
        .about-hero p { font-size: 1.2rem; max-width: 700px; margin: 0 auto; opacity: 0.95; }
        .mission-section { padding: 4rem 0; background: white; }
        .mission-content { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; }
        .mission-image { border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px var(--shadow); }
        .mission-image img { width: 100%; height: auto; display: block; }
        .values-section { padding: 4rem 0; background: var(--light); }
        .values-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem; }
        .value-card { background: white; padding: 2rem; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px var(--shadow); }
        .value-icon { width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2rem; }
        .value-card h3 { font-size: 1.3rem; margin-bottom: 0.5rem; }
        .value-card p { color: var(--gray); }
        .impact-section { padding: 4rem 0; background: white; }
        .impact-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-top: 2rem; }
        .impact-stat { text-align: center; padding: 2rem; background: var(--light); border-radius: 12px; }
        .impact-number { font-size: 3rem; font-weight: 700; color: var(--primary); display: block; margin-bottom: 0.5rem; }
        .impact-label { font-size: 1rem; color: var(--dark); }
        .team-section { padding: 4rem 0; background: var(--light); }
        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem; }
        .team-member { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px var(--shadow); text-align: center; }
        .team-photo { width: 100%; height: 250px; background: linear-gradient(135deg, var(--primary), var(--secondary)); display: flex; align-items: center; justify-content: center; color: white; font-size: 4rem; }
        .team-info { padding: 1.5rem; }
        .team-name { font-size: 1.2rem; font-weight: 600; margin-bottom: 0.25rem; }
        .team-role { color: var(--primary); font-size: 0.9rem; margin-bottom: 1rem; }
        .team-bio { color: var(--gray); font-size: 0.9rem; }
        @media (max-width: 768px) {
            .mission-content { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="about-hero">
        <div class="container">
            <h1><i class="fas fa-leaf"></i> About DragonStone</h1>
            <p>We're on a mission to make sustainable living accessible, affordable, and beautiful for everyone.</p>
        </div>
    </div>
    
    <section class="mission-section">
        <div class="container">
            <div class="mission-content">
                <div class="mission-text">
                    <span class="section-badge">Our Mission</span>
                    <h2 class="section-title">Creating a Greener Future Together</h2>
                    <p style="font-size: 1.1rem; line-height: 1.8; color: var(--gray); margin-bottom: 1.5rem;">
                        Founded in 2020, DragonStone was born from a simple belief: sustainable living shouldn't be a luxury. We curate the finest eco-friendly products that don't compromise on quality, style, or affordability.
                    </p>
                    <p style="font-size: 1.1rem; line-height: 1.8; color: var(--gray); margin-bottom: 1.5rem;">
                        Every product we offer is carefully selected to meet our strict sustainability standards. From bamboo utensils to organic cotton bedding, we ensure that each item makes a positive impact on our planet.
                    </p>
                    <p style="font-size: 1.1rem; line-height: 1.8; color: var(--gray);">
                        But we're more than just a store. We're a community of changemakers, united by the belief that small actions can create big change.
                    </p>
                </div>
                <div class="mission-image">
                    <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=600" alt="Sustainable Living" onerror="this.src='https://via.placeholder.com/600x400/4f6f52/ffffff?text=Our+Mission'">
                </div>
            </div>
        </div>
    </section>
    
    <section class="values-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Our Values</span>
                <h2 class="section-title">What We Stand For</h2>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-leaf"></i></div>
                    <h3>Sustainability First</h3>
                    <p>Every decision we make prioritizes the health of our planet and future generations.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-check-circle"></i></div>
                    <h3>Quality Guaranteed</h3>
                    <p>We never compromise on quality. Eco-friendly products that last and perform beautifully.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-heart"></i></div>
                    <h3>Community Driven</h3>
                    <p>We believe in the power of community to create meaningful, lasting change.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Transparency</h3>
                    <p>We're open about our sourcing, practices, and impact. No greenwashing, just truth.</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="impact-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Our Impact</span>
                <h2 class="section-title">Making a Real Difference</h2>
                <p class="section-subtitle">Together with our community, we've achieved remarkable milestones</p>
            </div>
            <div class="impact-stats">
                <div class="impact-stat">
                    <span class="impact-number">50,000+</span>
                    <span class="impact-label">Trees Planted</span>
                </div>
                <div class="impact-stat">
                    <span class="impact-number">2M+</span>
                    <span class="impact-label">Plastic Items Avoided</span>
                </div>
                <div class="impact-stat">
                    <span class="impact-number">500K+</span>
                    <span class="impact-label">kg CO₂ Offset</span>
                </div>
                <div class="impact-stat">
                    <span class="impact-number">10M+</span>
                    <span class="impact-label">Liters Water Saved</span>
                </div>
            </div>
        </div>
    </section>
    
    <section class="team-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Meet the Team</span>
                <h2 class="section-title">The People Behind DragonStone</h2>
            </div>
            <div class="team-grid">
                <div class="team-member">
                    <div class="team-photo"><i class="fas fa-user"></i></div>
                    <div class="team-info">
                        <h3 class="team-name">Sarah Johnson</h3>
                        <p class="team-role">Founder & CEO</p>
                        <p class="team-bio">Environmental scientist passionate about making sustainability mainstream.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="team-photo"><i class="fas fa-user"></i></div>
                    <div class="team-info">
                        <h3 class="team-name">Michael Chen</h3>
                        <p class="team-role">Head of Product</p>
                        <p class="team-bio">Expert in sustainable materials and eco-friendly product development.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="team-photo"><i class="fas fa-user"></i></div>
                    <div class="team-info">
                        <h3 class="team-name">Emily Rodriguez</h3>
                        <p class="team-role">Community Manager</p>
                        <p class="team-bio">Building connections and fostering our eco-conscious community.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="team-photo"><i class="fas fa-user"></i></div>
                    <div class="team-info">
                        <h3 class="team-name">David Park</h3>
                        <p class="team-role">Sustainability Director</p>
                        <p class="team-bio">Ensuring every aspect of our business minimizes environmental impact.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="growth-section">
        <div class="container">
            <div class="growth-content">
                <div class="growth-text">
                    <span class="section-badge">Join Us</span>
                    <h2 class="section-title">Be Part of the Movement</h2>
                    <p class="section-description">Whether you're just starting your sustainability journey or you're a seasoned eco-warrior, there's a place for you in the DragonStone community. Together, we can create a greener, more sustainable future.</p>
                    <div class="growth-features">
                        <div class="growth-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Shop Sustainable Products</span>
                        </div>
                        <div class="growth-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Join Community Challenges</span>
                        </div>
                        <div class="growth-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Earn EcoPoints Rewards</span>
                        </div>
                        <div class="growth-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Share Your Journey</span>
                        </div>
                    </div>
                    <a href="products.php" class="btn btn-primary" style="margin-top: 1.5rem;">Start Shopping</a>
                    <a href="community.php" class="btn btn-secondary" style="margin-top: 1.5rem; margin-left: 1rem;">Join Community</a>
                </div>
                <div class="growth-image">
                    <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=600" alt="Join Us" onerror="this.src='https://via.placeholder.com/600x400/4f6f52/ffffff?text=Join+Us'">
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
