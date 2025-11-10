<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

// Get filter parameters
$category_slug = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$featured = isset($_GET['featured']) ? 1 : 0;
$new = isset($_GET['new']) ? 1 : 0;
$sale = isset($_GET['sale']) ? 1 : 0;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = PRODUCTS_PER_PAGE;
$offset = ($page - 1) * $per_page;

// Build query
$where = [];
$params = [];

if ($category_slug) {
    $where[] = "c.slug = ?";
    $params[] = $category_slug;
}

if ($search) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $search_term = "%{$search}%";
    $params[] = $search_term;
    $params[] = $search_term;
}

if ($featured) {
    $where[] = "p.is_featured = 1";
}

if ($new) {
    $where[] = "p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
}

if ($sale) {
    $where[] = "p.compare_at_price IS NOT NULL AND p.compare_at_price > p.price";
}

$where_clause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$count_sql = "
    SELECT COUNT(*) as total 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    {$where_clause}
";
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_products = $count_stmt->fetch()['total'];
$total_pages = ceil($total_products / $per_page);

// Get products
$sql = "
    SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    {$where_clause}
    ORDER BY p.created_at DESC 
    LIMIT {$per_page} OFFSET {$offset}
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get current category info
$current_category = null;
if ($category_slug) {
    $cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
    $cat_stmt->execute([$category_slug]);
    $current_category = $cat_stmt->fetch();
}

// Page title
$page_title = 'All Products';
if ($featured) $page_title = 'Best Sellers';
if ($new) $page_title = 'New Arrivals';
if ($sale) $page_title = 'On Sale';
if ($search) $page_title = 'Search Results for "' . htmlspecialchars($search) . '"';
if ($current_category) $page_title = htmlspecialchars($current_category['name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - DragonStone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .products-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 4rem 0 2rem;
            color: white;
            text-align: center;
        }
        .products-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: white;
        }
        .products-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .products-container {
            padding: 3rem 0;
        }
        .products-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .products-count {
            color: var(--gray);
        }
        .pagination {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin-top: 3rem;
        }
        .pagination a, .pagination span {
            padding: 0.5rem 1rem;
            border: 1px solid var(--primary);
            border-radius: 8px;
            text-decoration: none;
            color: var(--primary);
            transition: var(--transition);
        }
        .pagination a:hover {
            background: var(--primary);
            color: white;
        }
        .pagination .active {
            background: var(--primary);
            color: white;
        }
        .no-products {
            text-align: center;
            padding: 4rem 0;
        }
        .no-products i {
            font-size: 4rem;
            color: var(--gray);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="products-header">
        <div class="container">
            <h1><?php echo $page_title; ?></h1>
            <?php if ($current_category): ?>
            <p><?php echo htmlspecialchars($current_category['description']); ?></p>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="products-container">
        <div class="container">
            <div class="products-toolbar">
                <div class="products-count">
                    Showing <?php echo count($products); ?> of <?php echo $total_products; ?> products
                </div>
            </div>
            
            <?php if (count($products) > 0): ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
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
            
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">Previous</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $page): ?>
                    <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">Next</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <?php else: ?>
            <div class="no-products">
                <i class="fas fa-search"></i>
                <h2>No products found</h2>
                <p>Try adjusting your search or filters</p>
                <a href="products.php" class="btn btn-primary" style="margin-top: 1rem;">View All Products</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
