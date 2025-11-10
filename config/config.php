<?php
/**
 * DragonStone E-Commerce Platform
 * Main Configuration File
 */

// Site Settings
define('SITE_NAME', 'DragonStone');
define('SITE_URL', 'http://localhost/Deliv2');
define('SITE_EMAIL', 'info@dragonstone.com');

// Path Settings
define('BASE_PATH', dirname(__DIR__));
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('ASSETS_PATH', BASE_PATH . '/assets');

// Tax and Shipping
define('TAX_RATE', 0.08); // 8% tax
define('FREE_SHIPPING_THRESHOLD', 50.00);
define('STANDARD_SHIPPING_COST', 5.99);

// EcoPoints Settings
define('ECOPOINTS_PER_DOLLAR', 10); // 10 points per dollar spent
define('ECOPOINTS_TO_DOLLAR', 100); // 100 points = $1

// Pagination
define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 10);

// Session Settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once __DIR__ . '/database.php';

// Timezone
date_default_timezone_set('UTC');
?>
