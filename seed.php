<?php 
require_once 'config/config.php';
require_once 'includes/functions.php';

echo "<!DOCTYPE html><html><head><title>Database Seeder</title><style>
body{font-family:Arial;padding:2rem;max-width:800px;margin:0 auto;}
h1{color:#1a4d2e;}
h2{color:#4f6f52;border-bottom:2px solid #d4af37;padding-bottom:0.5rem;}
.success{color:green;}
</style></head><body>";
echo "<h1>🌱 DragonStone Database Seeder</h1>";

try {
    // =====================
    // Categories (unchanged, just ensures they exist)
    // =====================
    echo "<h2>Ensuring Categories Exist...</h2>";
    $categories = [
        ['name' => 'Kitchen & Dining', 'slug' => 'kitchen-dining', 'description' => 'Eco-friendly kitchen essentials', 'icon' => 'fa-utensils', 'is_active' => 1, 'display_order' => 1],
        ['name' => 'Home & Living', 'slug' => 'home-living', 'description' => 'Sustainable home products', 'icon' => 'fa-home', 'is_active' => 1, 'display_order' => 2],
        ['name' => 'Personal Care', 'slug' => 'personal-care', 'description' => 'Natural personal care items', 'icon' => 'fa-spa', 'is_active' => 1, 'display_order' => 3],
        ['name' => 'Garden & Outdoor', 'slug' => 'garden-outdoor', 'description' => 'Outdoor and garden supplies', 'icon' => 'fa-leaf', 'is_active' => 1, 'display_order' => 4],
        ['name' => 'Cleaning', 'slug' => 'cleaning', 'description' => 'Eco-friendly cleaning products', 'icon' => 'fa-spray-can', 'is_active' => 1, 'display_order' => 5],
        ['name' => 'Fashion & Accessories', 'slug' => 'fashion-accessories', 'description' => 'Sustainable fashion items', 'icon' => 'fa-tshirt', 'is_active' => 1, 'display_order' => 6],
    ];

    foreach ($categories as $cat) {
        $stmt = $pdo->prepare("
            INSERT INTO categories (name, slug, description, icon, is_active, display_order)
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                name = VALUES(name), 
                description = VALUES(description), 
                icon = VALUES(icon), 
                is_active = VALUES(is_active), 
                display_order = VALUES(display_order)
        ");
        $stmt->execute([$cat['name'], $cat['slug'], $cat['description'], $cat['icon'], $cat['is_active'], $cat['display_order']]);
    }
    echo "<p class='success'>✓ Ensured " . count($categories) . " categories</p>";

    // =====================
    // Update Product Images
    // =====================
    echo "<h2>Updating Product Images...</h2>";

    $imageURLs = [
        'https://images.unsplash.com/photo-1600180758895-3d45021e4f1f?auto=format&fit=crop&w=150&q=80',
        'https://images.unsplash.com/photo-1599058917210-3d28a2648f0b?auto=format&fit=crop&w=150&q=80',
        'https://images.unsplash.com/photo-1612831455540-8c6f659c7aa0?auto=format&fit=crop&w=150&q=80',
        'https://images.unsplash.com/photo-1571181305723-7ffb2e7ed6e2?auto=format&fit=crop&w=150&q=80',
        'https://images.unsplash.com/photo-1582719478170-8d9f9f4bfb1a?auto=format&fit=crop&w=150&q=80',
        'https://images.unsplash.com/photo-1580910051070-c6e1e16fc88a?auto=format&fit=crop&w=150&q=80',
        'https://images.unsplash.com/photo-1612831667007-1c56698507bc?auto=format&fit=crop&w=150&q=80',
    ];

    $stmt = $pdo->query("SELECT id FROM products");
    $productIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($productIds as $id) {
        $imageURL = $imageURLs[array_rand($imageURLs)];
        $stmtUpdate = $pdo->prepare("UPDATE products SET image_url = ? WHERE id = ?");
        $stmtUpdate->execute([$imageURL, $id]);
    }

    echo "<p class='success'>✓ Updated " . count($productIds) . " product images with real images</p>";

    echo "<h2 style='color:green;'>✓ Seeder Complete!</h2>";

} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}

echo "</body></html>";
?>
