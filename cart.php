<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

$user_id = get_user_id();
$session_id = get_session_id();

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update' && isset($_POST['cart_id']) && isset($_POST['quantity'])) {
            $cart_id = (int)$_POST['cart_id'];
            $quantity = max(1, (int)$_POST['quantity']);
            
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
            $stmt->execute([$quantity, $cart_id]);
            
            set_flash('success', 'Cart updated successfully');
            redirect('/cart.php');
        }
        
        if ($_POST['action'] === 'remove' && isset($_POST['cart_id'])) {
            $cart_id = (int)$_POST['cart_id'];
            
            $stmt = $pdo->prepare("DELETE FROM cart WHERE cart_id = ?");
            $stmt->execute([$cart_id]);
            
            set_flash('success', 'Item removed from cart');
            redirect('/cart.php');
        }
    }
}

// Get cart items
if ($user_id) {
    $stmt = $pdo->prepare(
        "SELECT c.*, p.id AS product_id, p.name, p.price, p.image_url, p.stock_quantity, p.slug
         FROM cart c
         JOIN products p ON c.product_id = p.id
         WHERE c.user_id = ?"
    );
    $stmt->execute([$user_id]);
} else {
    $stmt = $pdo->prepare(
        "SELECT c.*, p.id AS product_id, p.name, p.price, p.image_url, p.stock_quantity, p.slug
         FROM cart c
         JOIN products p ON c.product_id = p.id
         WHERE c.session_id = ?"
    );
    $stmt->execute([$session_id]);
}
$cart_items = $stmt->fetchAll();

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = calculate_tax($subtotal);
$shipping = calculate_shipping($subtotal);
$total = $subtotal + $tax + $shipping;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - DragonStone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .cart-page { padding: 4rem 0; background: var(--light); }
        .cart-header { text-align: center; margin-bottom: 3rem; }
        .cart-header h1 { font-size: 2.5rem; color: var(--dark); }
        .cart-content { display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; }
        .cart-items { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px var(--shadow); }
        .cart-item { display: grid; grid-template-columns: 100px 1fr auto; gap: 1.5rem; padding: 1.5rem 0; border-bottom: 1px solid #eee; }
        .cart-item:last-child { border-bottom: none; }
        .cart-item-image { width: 100px; height: 100px; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: #888; }
        .cart-item-image img { width: 100%; height: 100%; object-fit: cover; }
        .cart-item-details h3 { font-size: 1.2rem; margin-bottom: 0.5rem; }
        .cart-item-price { font-size: 1.1rem; color: var(--primary); font-weight: 600; }
        .cart-item-actions { display: flex; flex-direction: column; gap: 1rem; align-items: flex-end; }
        .quantity-control { display: flex; align-items: center; gap: 0.5rem; }
        .quantity-control button { width: 30px; height: 30px; border: 1px solid var(--primary); background: white; color: var(--primary); border-radius: 4px; cursor: pointer; }
        .quantity-control input { width: 50px; text-align: center; border: 1px solid #ddd; border-radius: 4px; padding: 0.25rem; }
        .remove-btn { background: none; border: none; color: #e53935; cursor: pointer; font-size: 0.9rem; }
        .remove-btn:hover { text-decoration: underline; }
        .cart-summary { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px var(--shadow); height: fit-content; }
        .cart-summary h2 { font-size: 1.5rem; margin-bottom: 1.5rem; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 1rem; }
        .summary-row.total { font-size: 1.3rem; font-weight: 700; padding-top: 1rem; border-top: 2px solid var(--primary); }
        .empty-cart { text-align: center; padding: 4rem 0; }
        .empty-cart i { font-size: 4rem; color: var(--gray); margin-bottom: 1rem; }
        @media (max-width: 768px) {
            .cart-content { grid-template-columns: 1fr; }
            .cart-item { grid-template-columns: 80px 1fr; }
            .cart-item-actions { grid-column: 1 / -1; flex-direction: row; justify-content: space-between; }
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="cart-page">
        <div class="container">
            <div class="cart-header">
                <h1><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h1>
            </div>
            
            <?php if (count($cart_items) > 0): ?>
            <div class="cart-content">
                <div class="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                                No Image
                            <?php endif; ?>
                        </div>
                        <div class="cart-item-details">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="cart-item-price"><?php echo format_price($item['price']); ?></p>
                            <p style="font-size: 0.9rem; color: var(--gray);">In stock: <?php echo $item['stock_quantity']; ?></p>
                        </div>
                        <div class="cart-item-actions">
                            <form method="POST" class="quantity-control">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                <button type="button" onclick="this.nextElementSibling.stepDown(); this.form.submit();">-</button>
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock_quantity']; ?>" onchange="this.form.submit()">
                                <button type="button" onclick="this.previousElementSibling.stepUp(); this.form.submit();">+</button>
                            </form>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                <button type="submit" class="remove-btn"><i class="fas fa-trash"></i> Remove</button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <h2>Order Summary</h2>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span><?php echo format_price($subtotal); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (<?php echo (TAX_RATE * 100); ?>%):</span>
                        <span><?php echo format_price($tax); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span><?php echo $shipping > 0 ? format_price($shipping) : 'FREE'; ?></span>
                    </div>
                    <?php if ($subtotal < FREE_SHIPPING_THRESHOLD): ?>
                    <p style="font-size: 0.85rem; color: var(--primary); margin: 1rem 0;">
                        <i class="fas fa-truck"></i> Add <?php echo format_price(FREE_SHIPPING_THRESHOLD - $subtotal); ?> more for free shipping!
                    </p>
                    <?php endif; ?>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span><?php echo format_price($total); ?></span>
                    </div>
                    <a href="checkout.php" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem; justify-content: center;">Proceed to Checkout</a>
                    <a href="products.php" class="btn btn-secondary" style="width: 100%; margin-top: 0.5rem; justify-content: center;">Continue Shopping</a>
                </div>
            </div>
            <?php else: ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>Your cart is empty</h2>
                <p>Start shopping to add items to your cart</p>
                <a href="products.php" class="btn btn-primary" style="margin-top: 1.5rem;">Browse Products</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
