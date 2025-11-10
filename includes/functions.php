<?php
/**
 * DragonStone E-Commerce Platform
 * Helper Functions
 */

// Sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function is_admin() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'super_admin']);
}

// Get current user ID
function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

// Get or create session ID for cart
function get_session_id() {
    if (!isset($_SESSION['cart_session_id'])) {
        $_SESSION['cart_session_id'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['cart_session_id'];
}

// Format price
function format_price($price) {
    return '$' . number_format($price, 2);
}

// Format date
function format_date($date) {
    return date('M d, Y', strtotime($date));
}

// Calculate tax
function calculate_tax($amount) {
    return $amount * TAX_RATE;
}

// Calculate shipping
function calculate_shipping($subtotal) {
    if ($subtotal >= FREE_SHIPPING_THRESHOLD) {
        return 0;
    }
    return STANDARD_SHIPPING_COST;
}

// Generate order number
function generate_order_number() {
    return 'DS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

// Get cart count
function get_cart_count($pdo) {
    $user_id = get_user_id();
    $session_id = get_session_id();
    
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT SUM(quantity) as count FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->prepare("SELECT SUM(quantity) as count FROM cart WHERE session_id = ?");
        $stmt->execute([$session_id]);
    }
    
    $result = $stmt->fetch();
    return $result['count'] ?? 0;
}

// Get user's ecopoints
function get_user_ecopoints($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT ecopoints FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch();
    return $result['ecopoints'] ?? 0;
}

// Add ecopoints transaction
function add_ecopoints($pdo, $user_id, $points, $type, $source, $reference_id = null, $description = null) {
    // Update user's total points
    $stmt = $pdo->prepare("UPDATE users SET ecopoints = ecopoints + ? WHERE user_id = ?");
    $stmt->execute([$points, $user_id]);
    
    // Record transaction
    $stmt = $pdo->prepare(
        "INSERT INTO ecopoints_transactions (user_id, points, transaction_type, source, reference_id, description) 
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$user_id, $points, $type, $source, $reference_id, $description]);
}

// Redirect helper
function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

// Flash message helper
function set_flash($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

function get_flash($type) {
    if (isset($_SESSION['flash'][$type])) {
        $message = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    return null;
}

// Get featured products
function get_featured_products($pdo, $limit = 8) {
    $stmt = $pdo->prepare(
        "SELECT p.*, c.name AS category_name 
         FROM products p 
         JOIN categories c ON p.category_id = c.id 
         WHERE p.is_featured = 1 AND p.stock_quantity > 0 
         ORDER BY p.created_at DESC 
         LIMIT :limit"
    );
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT); // Bind limit as integer
    $stmt->execute();
    return $stmt->fetchAll();
}


// Get categories
function get_categories($pdo) {
    $stmt = $pdo->query(
        "SELECT * FROM categories WHERE is_active = 1 ORDER BY display_order ASC"
    );
    return $stmt->fetchAll();
}

// Password hashing
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// CSRF Token
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Truncate text
function truncate_text($text, $length = 100) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}
?>
