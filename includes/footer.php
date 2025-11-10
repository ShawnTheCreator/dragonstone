<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/config.php';
}
?>

<!-- Premium Footer -->
<footer class="footer">
    <!-- Main Footer Content -->
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <!-- About Section -->
                <div class="footer-section">
                    <div class="footer-logo">
                        <div class="footer-logo-icon">
                            <svg viewBox="0 0 50 50" class="dragon-logo-footer">
                                <path d="M25 5 L35 15 L45 10 L40 20 L45 25 L40 30 L45 40 L35 35 L25 45 L15 35 L5 40 L10 30 L5 25 L10 20 L5 10 L15 15 Z" fill="currentColor"/>
                                <circle cx="25" cy="25" r="8" fill="#d4af37"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="footer-brand">DragonStone</h3>
                            <p class="footer-tagline">Sustainable Living</p>
                        </div>
                    </div>
                    <p class="footer-description">
                        Making sustainable living accessible, affordable, and beautiful for everyone. Join our community of eco-conscious changemakers.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#" class="social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h4 class="footer-title">Shop</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo SITE_URL; ?>/products.php"><i class="fas fa-chevron-right"></i> All Products</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/products.php?featured=1"><i class="fas fa-chevron-right"></i> Best Sellers</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/products.php?new=1"><i class="fas fa-chevron-right"></i> New Arrivals</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/products.php?sale=1"><i class="fas fa-chevron-right"></i> Sale Items</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/subscriptions.php"><i class="fas fa-chevron-right"></i> Subscriptions</a></li>
                    </ul>
                </div>

                <!-- Company Links -->
                <div class="footer-section">
                    <h4 class="footer-title">Company</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo SITE_URL; ?>/about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/community.php"><i class="fas fa-chevron-right"></i> Community</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Our Impact</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Sustainability</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Careers</a></li>
                    </ul>
                </div>

                <!-- Newsletter Section -->
                <div class="footer-section">
                    <h4 class="footer-title">Stay Connected</h4>
                    <p class="footer-newsletter-text">Subscribe to get special offers, eco-tips, and updates.</p>
                    <form class="newsletter-form" action="<?php echo SITE_URL; ?>/newsletter-subscribe.php" method="POST">
                        <div class="newsletter-input-wrapper">
                            <i class="fas fa-envelope newsletter-icon"></i>
                            <input type="email" name="email" class="newsletter-input" placeholder="Your email address" required>
                        </div>
                        <button type="submit" class="newsletter-btn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                    <div class="footer-contact">
                        <p><i class="fas fa-phone"></i> +27 64 643 9940</p>
                        <p><i class="fas fa-envelope"></i> hello@dragonstone.eco</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <div class="footer-copyright">
                    <p>&copy; <?php echo date('Y'); ?> DragonStone. All rights reserved. Made with <i class="fas fa-heart" style="color: #d4af37;"></i> for the planet.</p>
                </div>
                <div class="footer-bottom-links">
                    <a href="#">Privacy Policy</a>
                    <span class="separator">•</span>
                    <a href="#">Terms of Service</a>
                    <span class="separator">•</span>
                    <a href="#">Shipping Policy</a>
                    <span class="separator">•</span>
                    <a href="#">Returns</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Trust Badges -->
    <div class="footer-badges">
        <div class="container">
            <div class="badges-wrapper">
                <div class="badge-item">
                    <i class="fas fa-leaf"></i>
                    <span>100% Eco-Friendly</span>
                </div>
                <div class="badge-item">
                    <i class="fas fa-shipping-fast"></i>
                    <span>Free Shipping $50+</span>
                </div>
                <div class="badge-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Secure Checkout</span>
                </div>
                <div class="badge-item">
                    <i class="fas fa-undo"></i>
                    <span>30-Day Returns</span>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Footer Styles */
.footer {
    background: linear-gradient(135deg, #1a4d2e 0%, #0d2818 100%);
    color: #faf8f1;
    margin-top: auto;
}

.footer-main {
    padding: 4rem 0 2rem;
}

.footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1.5fr;
    gap: 3rem;
}

.footer-section {
    display: flex;
    flex-direction: column;
}

.footer-logo {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.footer-logo-icon {
    width: 40px;
    height: 40px;
}

.dragon-logo-footer {
    width: 100%;
    height: 100%;
    color: #d4af37;
}

.footer-brand {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: #faf8f1;
    margin: 0;
    line-height: 1;
}

.footer-tagline {
    font-size: 0.75rem;
    color: #d4af37;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0;
}

.footer-description {
    color: rgba(250, 248, 241, 0.8);
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.footer-social {
    display: flex;
    gap: 0.75rem;
}

.social-link {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    color: #faf8f1;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: #d4af37;
    color: #1a4d2e;
    transform: translateY(-3px);
}

.footer-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #d4af37;
    margin-bottom: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 0.75rem;
}

.footer-links a {
    color: rgba(250, 248, 241, 0.8);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.footer-links a:hover {
    color: #d4af37;
    transform: translateX(5px);
}

.footer-links a i {
    font-size: 0.7rem;
}

.footer-newsletter-text {
    color: rgba(250, 248, 241, 0.8);
    margin-bottom: 1rem;
    line-height: 1.5;
}

.newsletter-form {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
}

.newsletter-input-wrapper {
    flex: 1;
    position: relative;
}

.newsletter-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(250, 248, 241, 0.5);
}

.newsletter-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 8px;
    color: #faf8f1;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.newsletter-input:focus {
    outline: none;
    border-color: #d4af37;
    background: rgba(255, 255, 255, 0.15);
}

.newsletter-input::placeholder {
    color: rgba(250, 248, 241, 0.5);
}

.newsletter-btn {
    padding: 0.75rem 1.25rem;
    background: #d4af37;
    border: none;
    border-radius: 8px;
    color: #1a4d2e;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.newsletter-btn:hover {
    background: #c49d2f;
    transform: translateY(-2px);
}

.footer-contact {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.footer-contact p {
    color: rgba(250, 248, 241, 0.8);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0;
    font-size: 0.9rem;
}

.footer-contact i {
    color: #d4af37;
    width: 16px;
}

.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding: 1.5rem 0;
}

.footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.footer-copyright p {
    color: rgba(250, 248, 241, 0.7);
    margin: 0;
    font-size: 0.9rem;
}

.footer-bottom-links {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.footer-bottom-links a {
    color: rgba(250, 248, 241, 0.7);
    text-decoration: none;
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.footer-bottom-links a:hover {
    color: #d4af37;
}

.separator {
    color: rgba(250, 248, 241, 0.3);
}

.footer-badges {
    background: rgba(0, 0, 0, 0.2);
    padding: 1.5rem 0;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.badges-wrapper {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
}

.badge-item {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    color: rgba(250, 248, 241, 0.8);
    font-size: 0.9rem;
}

.badge-item i {
    font-size: 1.5rem;
    color: #d4af37;
}

/* Responsive */
@media (max-width: 1024px) {
    .footer-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .footer-bottom-content {
        flex-direction: column;
        text-align: center;
    }
    
    .badges-wrapper {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    .badge-item {
        font-size: 0.85rem;
    }
}

@media (max-width: 480px) {
    .badges-wrapper {
        grid-template-columns: 1fr;
    }
    
    .footer-main {
        padding: 3rem 0 1.5rem;
    }
}
</style>
