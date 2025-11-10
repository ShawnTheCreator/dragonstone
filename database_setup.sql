-- DragonStone E-Commerce Platform Database Setup
-- Complete schema for all features

CREATE DATABASE IF NOT EXISTS dragonstone_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dragonstone_db;

-- Users Table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('customer', 'support', 'moderator', 'admin', 'super_admin') DEFAULT 'customer',
    ecopoints INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- Categories Table
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Products Table
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(10, 2) NOT NULL,
    compare_at_price DECIMAL(10, 2),
    stock_quantity INT DEFAULT 0,
    sku VARCHAR(100) UNIQUE,
    image_url VARCHAR(500),
    co2_savings DECIMAL(10, 2) DEFAULT 0 COMMENT 'CO2 saved in kg',
    water_savings DECIMAL(10, 2) DEFAULT 0 COMMENT 'Water saved in liters',
    is_featured BOOLEAN DEFAULT FALSE,
    is_subscription_eligible BOOLEAN DEFAULT FALSE,
    ecopoints_reward INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_featured (is_featured),
    INDEX idx_slug (slug)
) ENGINE=InnoDB;

-- Product Images Table
CREATE TABLE product_images (
    image_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    alt_text VARCHAR(255),
    display_order INT DEFAULT 0,
    is_primary BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Addresses Table
CREATE TABLE addresses (
    address_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    address_type ENUM('shipping', 'billing', 'both') DEFAULT 'shipping',
    full_name VARCHAR(200) NOT NULL,
    address_line1 VARCHAR(255) NOT NULL,
    address_line2 VARCHAR(255),
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100),
    postal_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL DEFAULT 'USA',
    phone VARCHAR(20),
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Orders Table
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded') DEFAULT 'pending',
    subtotal DECIMAL(10, 2) NOT NULL,
    tax DECIMAL(10, 2) DEFAULT 0,
    shipping_cost DECIMAL(10, 2) DEFAULT 0,
    discount_amount DECIMAL(10, 2) DEFAULT 0,
    ecopoints_used INT DEFAULT 0,
    total DECIMAL(10, 2) NOT NULL,
    shipping_address_id INT,
    billing_address_id INT,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (shipping_address_id) REFERENCES addresses(address_id),
    FOREIGN KEY (billing_address_id) REFERENCES addresses(address_id),
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_order_number (order_number)
) ENGINE=InnoDB;

-- Order Items Table
CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id)
) ENGINE=InnoDB;

-- Cart Table
CREATE TABLE cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(255),
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_session (session_id)
) ENGINE=InnoDB;

-- Subscriptions Table
CREATE TABLE subscriptions (
    subscription_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    frequency ENUM('weekly', 'biweekly', 'monthly', 'bimonthly', 'quarterly') DEFAULT 'monthly',
    quantity INT DEFAULT 1,
    status ENUM('active', 'paused', 'cancelled') DEFAULT 'active',
    next_delivery_date DATE,
    last_delivery_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id),
    INDEX idx_user (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- EcoPoints Transactions Table
CREATE TABLE ecopoints_transactions (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    points INT NOT NULL,
    transaction_type ENUM('earned', 'redeemed', 'expired', 'bonus') NOT NULL,
    source VARCHAR(100) COMMENT 'purchase, review, community, donation',
    reference_id INT COMMENT 'order_id, review_id, etc',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_type (transaction_type)
) ENGINE=InnoDB;

-- Product Reviews Table
CREATE TABLE product_reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    title VARCHAR(255),
    comment TEXT,
    is_verified_purchase BOOLEAN DEFAULT FALSE,
    is_approved BOOLEAN DEFAULT FALSE,
    helpful_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_product (product_id),
    INDEX idx_approved (is_approved)
) ENGINE=InnoDB;

-- Community Forums Table
CREATE TABLE forum_categories (
    forum_category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

CREATE TABLE forum_posts (
    post_id INT AUTO_INCREMENT PRIMARY KEY,
    forum_category_id INT NOT NULL,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    is_pinned BOOLEAN DEFAULT FALSE,
    is_locked BOOLEAN DEFAULT FALSE,
    view_count INT DEFAULT 0,
    reply_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (forum_category_id) REFERENCES forum_categories(forum_category_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    INDEX idx_category (forum_category_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB;

CREATE TABLE forum_replies (
    reply_id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES forum_posts(post_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- Sustainability Challenges Table
CREATE TABLE challenges (
    challenge_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    ecopoints_reward INT DEFAULT 0,
    start_date DATE,
    end_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE user_challenges (
    user_challenge_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    challenge_id INT NOT NULL,
    status ENUM('joined', 'in_progress', 'completed', 'failed') DEFAULT 'joined',
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (challenge_id) REFERENCES challenges(challenge_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_challenge (user_id, challenge_id)
) ENGINE=InnoDB;

-- Wishlist Table
CREATE TABLE wishlist (
    wishlist_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, product_id)
) ENGINE=InnoDB;

-- Newsletter Subscribers Table
CREATE TABLE newsletter_subscribers (
    subscriber_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    name VARCHAR(200),
    is_active BOOLEAN DEFAULT TRUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert Sample Categories
INSERT INTO categories (name, slug, description, icon, display_order) VALUES
('Cleaning & Household', 'cleaning', 'Eco-friendly cleaning solutions for a spotless home', 'fa-spray-can', 1),
('Kitchen & Dining', 'kitchen', 'Sustainable kitchenware and dining essentials', 'fa-utensils', 2),
('Home Décor & Living', 'decor', 'Stylish eco-conscious home décor', 'fa-couch', 3),
('Bathroom & Personal Care', 'bathroom', 'Natural personal care products', 'fa-bath', 4),
('Lifestyle & Wellness', 'lifestyle', 'Mindful living essentials', 'fa-spa', 5),
('Kids & Pets', 'kids', 'Safe products for family and pets', 'fa-child', 6),
('Outdoor & Garden', 'outdoor', 'Green your outdoor space', 'fa-seedling', 7);

-- Insert Sample Products
INSERT INTO products (category_id, name, slug, description, short_description, price, compare_at_price, stock_quantity, sku, image_url, co2_savings, water_savings, is_featured, is_subscription_eligible, ecopoints_reward) VALUES
-- Cleaning & Household
(1, 'Eco-Friendly All-Purpose Cleaner', 'eco-all-purpose-cleaner', 'Our plant-based all-purpose cleaner tackles dirt and grime without harsh chemicals. Safe for all surfaces and the environment. Made with biodegradable ingredients that break down naturally.', 'Plant-based cleaner for all surfaces', 12.99, 16.99, 150, 'CLN-001', 'assets/images/products/cleaner-1.jpg', 0.5, 2.5, TRUE, TRUE, 15),
(1, 'Bamboo Cleaning Brush Set', 'bamboo-brush-set', 'Set of 3 durable bamboo brushes with natural bristles. Perfect for dishes, vegetables, and general cleaning. Bamboo is naturally antimicrobial and biodegradable.', 'Sustainable bamboo brush set', 18.99, 24.99, 100, 'CLN-002', 'assets/images/products/brush-set.jpg', 0.3, 1.0, TRUE, FALSE, 20),
(1, 'Reusable Microfiber Cloths (12-Pack)', 'microfiber-cloths', 'Ultra-absorbent microfiber cloths that replace paper towels. Machine washable and long-lasting. Each cloth can be washed up to 500 times.', 'Replace paper towels forever', 24.99, 29.99, 200, 'CLN-003', 'assets/images/products/cloths.jpg', 2.0, 10.0, FALSE, TRUE, 25),
(1, 'Natural Laundry Detergent Pods', 'laundry-pods', 'Concentrated plant-based laundry pods. Free from dyes, phosphates, and artificial fragrances. Works in all water temperatures.', 'Gentle on clothes, tough on stains', 19.99, 24.99, 180, 'CLN-004', 'assets/images/products/laundry-pods.jpg', 1.2, 15.0, TRUE, TRUE, 20),

-- Kitchen & Dining
(2, 'Stainless Steel Straw Set', 'steel-straw-set', 'Set of 4 reusable stainless steel straws with cleaning brush. Say goodbye to single-use plastic. Includes 2 straight and 2 bent straws.', 'Durable reusable straws', 14.99, 18.99, 250, 'KIT-001', 'assets/images/products/straws.jpg', 0.2, 0.5, TRUE, FALSE, 15),
(2, 'Bamboo Cutlery Set', 'bamboo-cutlery', 'Portable bamboo cutlery set with carrying case. Perfect for on-the-go meals. Includes fork, knife, spoon, chopsticks, and straw.', 'Take your utensils anywhere', 16.99, 21.99, 120, 'KIT-002', 'assets/images/products/cutlery.jpg', 0.4, 1.0, FALSE, FALSE, 18),
(2, 'Beeswax Food Wraps (3-Pack)', 'beeswax-wraps', 'Natural alternative to plastic wrap. Reusable, washable, and compostable. Made with organic cotton, beeswax, jojoba oil, and tree resin.', 'Ditch the plastic wrap', 22.99, 27.99, 150, 'KIT-003', 'assets/images/products/wraps.jpg', 0.8, 2.0, TRUE, FALSE, 25),
(2, 'Glass Food Storage Containers', 'glass-containers', 'Set of 5 glass containers with bamboo lids. Microwave and dishwasher safe. Includes 5 different sizes for all your storage needs.', 'Plastic-free food storage', 39.99, 49.99, 90, 'KIT-004', 'assets/images/products/containers.jpg', 1.5, 3.0, TRUE, FALSE, 40),

-- Home Décor & Living
(3, 'Organic Cotton Throw Pillows', 'cotton-pillows', 'Set of 2 decorative pillows made from 100% organic cotton with natural dyes. Hypoallergenic and perfect for sensitive skin.', 'Comfort meets sustainability', 44.99, 54.99, 80, 'DEC-001', 'assets/images/products/pillows.jpg', 0.6, 5.0, TRUE, FALSE, 45),
(3, 'Recycled Glass Vase', 'glass-vase', 'Handcrafted vase made from 100% recycled glass. Each piece is unique. Perfect for fresh or dried flowers.', 'Artisan recycled glass', 32.99, 39.99, 60, 'DEC-002', 'assets/images/products/vase.jpg', 0.9, 2.0, FALSE, FALSE, 35),
(3, 'Jute Area Rug', 'jute-rug', 'Natural jute rug (5x7 ft). Durable, biodegradable, and adds warmth to any room. Hand-woven by artisans.', 'Natural fiber floor covering', 89.99, 119.99, 40, 'DEC-003', 'assets/images/products/rug.jpg', 3.0, 8.0, TRUE, FALSE, 90),
(3, 'Soy Wax Candle Set', 'soy-candles', 'Set of 3 hand-poured soy candles with essential oils. Clean burning and long-lasting. Burns for 40+ hours each.', 'Natural aromatherapy', 34.99, 42.99, 110, 'DEC-004', 'assets/images/products/candles.jpg', 0.4, 1.0, TRUE, FALSE, 35),

-- Bathroom & Personal Care
(4, 'Bamboo Toothbrush (4-Pack)', 'bamboo-toothbrush', 'Biodegradable bamboo toothbrushes with soft BPA-free bristles. Dentist recommended. Handle is 100% compostable.', 'Sustainable oral care', 15.99, 19.99, 200, 'BTH-001', 'assets/images/products/toothbrush.jpg', 0.3, 0.5, TRUE, TRUE, 16),
(4, 'Solid Shampoo Bar', 'shampoo-bar', 'Plastic-free shampoo bar for all hair types. Lasts 2-3 months. Made with natural ingredients and essential oils.', 'Zero-waste hair care', 13.99, 17.99, 150, 'BTH-002', 'assets/images/products/shampoo-bar.jpg', 0.5, 8.0, TRUE, TRUE, 15),
(4, 'Organic Cotton Towel Set', 'cotton-towels', 'Set of 4 ultra-soft towels made from 100% organic cotton. Includes 2 bath towels and 2 hand towels.', 'Luxurious eco-friendly towels', 54.99, 69.99, 70, 'BTH-003', 'assets/images/products/towels.jpg', 1.0, 12.0, FALSE, FALSE, 55),
(4, 'Natural Loofah Sponges', 'loofah-sponges', 'Pack of 3 natural loofah sponges. Biodegradable and compostable. Perfect for gentle exfoliation.', 'Plastic-free exfoliation', 11.99, 14.99, 180, 'BTH-004', 'assets/images/products/loofah.jpg', 0.2, 0.8, FALSE, TRUE, 12),

-- Lifestyle & Wellness
(5, 'Cork Yoga Mat', 'cork-yoga-mat', 'Premium yoga mat made from sustainable cork and natural rubber. Non-slip and antimicrobial. Perfect grip even when wet.', 'Sustainable practice', 79.99, 99.99, 50, 'LIF-001', 'assets/images/products/yoga-mat.jpg', 2.5, 5.0, TRUE, FALSE, 80),
(5, 'Stainless Steel Water Bottle', 'steel-bottle', 'Insulated water bottle keeps drinks cold for 24h or hot for 12h. BPA-free. Available in multiple colors.', 'Stay hydrated sustainably', 29.99, 36.99, 160, 'LIF-002', 'assets/images/products/bottle.jpg', 0.8, 2.0, TRUE, FALSE, 30),
(5, 'Organic Herbal Tea Collection', 'herbal-tea', 'Set of 6 organic herbal teas in compostable packaging. Caffeine-free. Includes chamomile, peppermint, and more.', 'Wellness in every cup', 26.99, 32.99, 130, 'LIF-003', 'assets/images/products/tea.jpg', 0.3, 1.5, FALSE, TRUE, 27),
(5, 'Essential Oil Diffuser', 'oil-diffuser', 'Bamboo ultrasonic diffuser with LED lights. Creates a calming atmosphere. Runs for 6+ hours.', 'Aromatherapy at home', 42.99, 52.99, 85, 'LIF-004', 'assets/images/products/diffuser.jpg', 0.5, 1.0, TRUE, FALSE, 43),

-- Kids & Pets
(6, 'Organic Cotton Baby Blanket', 'baby-blanket', 'Soft organic cotton blanket perfect for babies. Hypoallergenic and chemical-free. Machine washable.', 'Safe for sensitive skin', 36.99, 44.99, 95, 'KID-001', 'assets/images/products/baby-blanket.jpg', 0.4, 3.0, TRUE, FALSE, 37),
(6, 'Natural Rubber Dog Toys', 'dog-toys', 'Set of 3 durable dog toys made from natural rubber. Non-toxic and safe. Perfect for fetch and chewing.', 'Eco-friendly pet fun', 24.99, 29.99, 110, 'KID-002', 'assets/images/products/dog-toys.jpg', 0.6, 1.0, FALSE, FALSE, 25),
(6, 'Bamboo Kids Dinnerware Set', 'kids-dinnerware', 'Colorful 5-piece dinnerware set made from bamboo fiber. Dishwasher safe. Includes plate, bowl, cup, fork, and spoon.', 'Safe mealtime essentials', 32.99, 39.99, 75, 'KID-003', 'assets/images/products/kids-dishes.jpg', 0.7, 2.0, TRUE, FALSE, 33),
(6, 'Organic Catnip Toys (3-Pack)', 'catnip-toys', 'Handmade cat toys filled with organic catnip. Hours of entertainment. Made with natural fabrics.', 'Natural cat entertainment', 16.99, 21.99, 140, 'KID-004', 'assets/images/products/cat-toys.jpg', 0.2, 0.5, FALSE, FALSE, 17),

-- Outdoor & Garden
(7, 'Compost Bin', 'compost-bin', 'Compact countertop compost bin with charcoal filter. Start composting today. Holds 1.3 gallons.', 'Turn waste into nutrients', 44.99, 54.99, 65, 'OUT-001', 'assets/images/products/compost-bin.jpg', 5.0, 3.0, TRUE, FALSE, 45),
(7, 'Seed Starter Kit', 'seed-kit', 'Everything you need to start your garden. Includes seeds, pots, and soil. Grow herbs, vegetables, or flowers.', 'Grow your own food', 28.99, 34.99, 100, 'OUT-002', 'assets/images/products/seed-kit.jpg', 1.0, 5.0, TRUE, FALSE, 29),
(7, 'Recycled Plastic Planter Set', 'planter-set', 'Set of 4 planters made from 100% recycled ocean plastic. Available in multiple sizes and colors.', 'Give plastic a second life', 38.99, 46.99, 80, 'OUT-003', 'assets/images/products/planters.jpg', 2.0, 2.0, FALSE, FALSE, 39),
(7, 'Solar Garden Lights (6-Pack)', 'solar-lights', 'Energy-efficient solar-powered garden lights. Automatic dusk-to-dawn operation. Weather-resistant.', 'Illuminate sustainably', 49.99, 59.99, 90, 'OUT-004', 'assets/images/products/solar-lights.jpg', 3.5, 0.0, TRUE, FALSE, 50);

-- Insert Sample Admin User (password: admin123)
INSERT INTO users (email, password_hash, first_name, last_name, role, ecopoints) VALUES
('admin@dragonstone.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'DragonStone', 'super_admin', 0),
('customer@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John', 'Doe', 'customer', 250);

-- Insert Sample Forum Categories
INSERT INTO forum_categories (name, slug, description, display_order) VALUES
('Sustainable Living Tips', 'sustainable-tips', 'Share and discover tips for living more sustainably', 1),
('DIY Projects', 'diy-projects', 'Share your eco-friendly DIY projects and ideas', 2),
('Product Reviews', 'product-reviews', 'Discuss and review our products', 3),
('Zero Waste Journey', 'zero-waste', 'Share your zero waste journey and challenges', 4),
('General Discussion', 'general', 'General discussions about sustainability', 5);

-- Insert Sample Challenges
INSERT INTO challenges (title, description, ecopoints_reward, start_date, end_date, is_active) VALUES
('Plastic-Free Week', 'Go one week without buying any single-use plastic', 100, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), TRUE),
('Composting Champion', 'Start composting and share your progress', 150, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 60 DAY), TRUE),
('Zero Waste Shopping', 'Complete 5 shopping trips with zero waste packaging', 200, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 45 DAY), TRUE);
