<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/config.php';
    require_once __DIR__ . '/functions.php';
}

$cart_count = get_cart_count($pdo);
$categories = get_categories($pdo);
$is_logged_in = is_logged_in();
$user_ecopoints = $is_logged_in ? get_user_ecopoints($pdo, get_user_id()) : 0;
?>

<!-- Unique Premium Navbar -->
<nav class="navbar" id="mainNav">
    <div class="navbar-container">
        <!-- Logo Section -->
        <div class="navbar-brand">
            <a href="<?php echo SITE_URL; ?>" class="logo-link">
                <div class="logo-icon">
                    <svg viewBox="0 0 50 50" class="dragon-logo">
                        <path d="M25 5 L35 15 L45 10 L40 20 L45 25 L40 30 L45 40 L35 35 L25 45 L15 35 L5 40 L10 30 L5 25 L10 20 L5 10 L15 15 Z" fill="currentColor"/>
                        <circle cx="25" cy="25" r="8" fill="#d4af37"/>
                    </svg>
                </div>
                <div class="logo-text">
                    <span class="logo-main">DragonStone</span>
                    <span class="logo-tagline">Sustainable Living</span>
                </div>
            </a>
        </div>

        <!-- Desktop Navigation -->
        <div class="navbar-menu">
            <ul class="nav-links">
                <li class="nav-item">
                    <a href="<?php echo SITE_URL; ?>" class="nav-link">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                </li>
                <li class="nav-item has-dropdown">
                    <a href="<?php echo SITE_URL; ?>/products.php" class="nav-link">
                        <i class="fas fa-shopping-bag"></i>
                        <span>Shop</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <!-- Mega Menu -->
                    <div class="mega-menu">
                        <div class="mega-menu-content">
                            <div class="mega-menu-section">
                                <h4 class="mega-menu-title">Categories</h4>
                                <ul class="mega-menu-list">
                                    <?php foreach ($categories as $category): ?>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo urlencode($category['slug']); ?>" class="mega-menu-link">
                                            <i class="fas <?php echo htmlspecialchars($category['icon'] ?? 'fa-leaf'); ?>"></i>
                                            <span><?php echo htmlspecialchars($category['name']); ?></span>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="mega-menu-section">
                                <h4 class="mega-menu-title">Featured</h4>
                                <ul class="mega-menu-list">
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/products.php?featured=1" class="mega-menu-link">
                                            <i class="fas fa-star"></i>
                                            <span>Best Sellers</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/products.php?new=1" class="mega-menu-link">
                                            <i class="fas fa-sparkles"></i>
                                            <span>New Arrivals</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/products.php?sale=1" class="mega-menu-link">
                                            <i class="fas fa-tag"></i>
                                            <span>On Sale</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="mega-menu-promo">
                                <div class="promo-card">
                                    <i class="fas fa-leaf promo-icon"></i>
                                    <h5>Eco-Friendly Promise</h5>
                                    <p>Every purchase plants a tree</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="<?php echo SITE_URL; ?>/subscriptions.php" class="nav-link">
                        <i class="fas fa-sync"></i>
                        <span>Subscribe</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo SITE_URL; ?>/community.php" class="nav-link">
                        <i class="fas fa-users"></i>
                        <span>Community</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo SITE_URL; ?>/about.php" class="nav-link">
                        <i class="fas fa-info-circle"></i>
                        <span>About</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Right Section -->
        <div class="navbar-actions">
            <!-- Search Icon -->
            <button class="nav-action-btn" id="searchToggle" aria-label="Search">
                <i class="fas fa-search"></i>
            </button>

            <!-- EcoPoints (if logged in) -->
            <?php if ($is_logged_in): ?>
            <a href="<?php echo SITE_URL; ?>/ecopoints.php" class="ecopoints-badge" title="Your EcoPoints">
                <i class="fas fa-leaf"></i>
                <span class="ecopoints-count"><?php echo number_format($user_ecopoints); ?></span>
            </a>
            <?php endif; ?>

            <!-- Cart -->
            <a href="<?php echo SITE_URL; ?>/cart.php" class="nav-action-btn cart-btn" aria-label="Shopping Cart">
                <i class="fas fa-shopping-cart"></i>
                <?php if ($cart_count > 0): ?>
                <span class="cart-badge"><?php echo $cart_count; ?></span>
                <?php endif; ?>
            </a>

            <!-- User Menu or Login Button -->
            <?php if ($is_logged_in): ?>
            <div class="user-menu">
                <button class="user-menu-btn" id="userMenuToggle">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="user-dropdown" id="userDropdown">
                    <div class="user-dropdown-header">
                        <div class="user-avatar-large">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="user-info">
                            <span class="user-name"><?php echo htmlspecialchars($_SESSION['first_name'] ?? 'User'); ?></span>
                            <span class="user-email"><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></span>
                        </div>
                    </div>
                    <ul class="user-dropdown-menu">
                        <li><a href="<?php echo SITE_URL; ?>/profile.php"><i class="fas fa-user-circle"></i> My Profile</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/profile.php?tab=orders"><i class="fas fa-box"></i> My Orders</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/profile.php?tab=subscriptions"><i class="fas fa-sync"></i> Subscriptions</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/ecopoints.php"><i class="fas fa-leaf"></i> EcoPoints</a></li>
                        <?php if (is_admin()): ?>
                        <li class="divider"></li>
                        <li><a href="<?php echo SITE_URL; ?>/admin/"><i class="fas fa-cog"></i> Admin Panel</a></li>
                        <?php endif; ?>
                        <li class="divider"></li>
                        <li><a href="<?php echo SITE_URL; ?>/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
            <?php else: ?>
            <!-- ✅ WHITE LOGIN BUTTON -->
            <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-outline-small" style="color: white;">Login</a>
            <?php endif; ?>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>

    <!-- Search Overlay -->
    <div class="search-overlay" id="searchOverlay">
        <div class="search-container">
            <button class="search-close" id="searchClose">
                <i class="fas fa-times"></i>
            </button>
            <form action="<?php echo SITE_URL; ?>/products.php" method="GET" class="search-form">
                <div class="search-input-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" class="search-input" placeholder="Search for eco-friendly products..." autocomplete="off" id="searchInput">
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
            <div class="search-suggestions">
                <p class="search-label">Popular Searches</p>
                <div class="search-tags">
                    <a href="<?php echo SITE_URL; ?>/products.php?search=bamboo" class="search-tag">Bamboo</a>
                    <a href="<?php echo SITE_URL; ?>/products.php?search=organic" class="search-tag">Organic</a>
                    <a href="<?php echo SITE_URL; ?>/products.php?search=reusable" class="search-tag">Reusable</a>
                    <a href="<?php echo SITE_URL; ?>/products.php?search=zero+waste" class="search-tag">Zero Waste</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <div class="logo-text">
                <span class="logo-main">DragonStone</span>
            </div>
            <button class="mobile-menu-close" id="mobileMenuClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="mobile-menu-content">
            <?php if ($is_logged_in): ?>
            <div class="mobile-user-info">
                <div class="user-avatar-large">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-info">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['first_name'] ?? 'User'); ?></span>
                    <a href="<?php echo SITE_URL; ?>/ecopoints.php" class="ecopoints-link">
                        <i class="fas fa-leaf"></i> <?php echo number_format($user_ecopoints); ?> Points
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
            <ul class="mobile-nav-links">
                <li><a href="<?php echo SITE_URL; ?>"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>/products.php"><i class="fas fa-shopping-bag"></i> Shop</a></li>
                <li class="mobile-submenu">
                    <button class="mobile-submenu-toggle">
                        <span><i class="fas fa-list"></i> Categories</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <ul class="mobile-submenu-content">
                        <?php foreach ($categories as $category): ?>
                        <li><a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo urlencode($category['slug']); ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li><a href="<?php echo SITE_URL; ?>/subscriptions.php"><i class="fas fa-sync"></i> Subscribe</a></li>
                <li><a href="<?php echo SITE_URL; ?>/community.php"><i class="fas fa-users"></i> Community</a></li>
                <li><a href="<?php echo SITE_URL; ?>/about.php"><i class="fas fa-info-circle"></i> About</a></li>
                <?php if ($is_logged_in): ?>
                <li class="divider"></li>
                <li><a href="<?php echo SITE_URL; ?>/profile.php"><i class="fas fa-user-circle"></i> My Profile</a></li>
                <li><a href="<?php echo SITE_URL; ?>/profile.php?tab=orders"><i class="fas fa-box"></i> My Orders</a></li>
                <?php if (is_admin()): ?>
                <li><a href="<?php echo SITE_URL; ?>/admin/"><i class="fas fa-cog"></i> Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="<?php echo SITE_URL; ?>/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php else: ?>
                <li class="divider"></li>
                <li><a href="<?php echo SITE_URL; ?>/login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <li><a href="<?php echo SITE_URL; ?>/register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Navbar Spacer -->
<div class="navbar-spacer"></div>

<!-- Navbar JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileMenuClose = document.getElementById('mobileMenuClose');
    const mobileMenu = document.getElementById('mobileMenu');

    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
            mobileMenu.classList.add('active');
            mobileMenuToggle.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }

    if (mobileMenuClose) {
        mobileMenuClose.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
            if (mobileMenuToggle) mobileMenuToggle.classList.remove('active');
            document.body.style.overflow = '';
        });
    }

    // User Dropdown Toggle
    const userMenuToggle = document.getElementById('userMenuToggle');
    const userDropdown = document.getElementById('userDropdown');

    if (userMenuToggle && userDropdown) {
        userMenuToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            userDropdown.classList.toggle('active');
        });

        document.addEventListener('click', (e) => {
            if (!userDropdown.contains(e.target) && !userMenuToggle.contains(e.target)) {
                userDropdown.classList.remove('active');
            }
        });
    }

    // Search Toggle
    const searchToggle = document.getElementById('searchToggle');
    const searchClose = document.getElementById('searchClose');
    const searchOverlay = document.getElementById('searchOverlay');

    if (searchToggle && searchOverlay) {
        searchToggle.addEventListener('click', () => {
            searchOverlay.classList.add('active');
            setTimeout(() => {
                const input = document.getElementById('searchInput');
                if (input) input.focus();
            }, 300);
        });
    }

    if (searchClose && searchOverlay) {
        searchClose.addEventListener('click', () => {
            searchOverlay.classList.remove('active');
        });
    }

    // Mobile Submenu Toggle
    const submenuToggles = document.querySelectorAll('.mobile-submenu-toggle');
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
            const parent = toggle.closest('.mobile-submenu');
            parent.classList.toggle('active');
        });
    });
});
</script>