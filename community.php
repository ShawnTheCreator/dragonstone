<?php
// Enable full error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/config.php';
require_once 'includes/functions.php';

// ---------- Get forum categories and post counts ----------
try {
    $forum_stmt = $pdo->query("
        SELECT fc.*, COUNT(fp.id) AS post_count 
        FROM forum_categories fc
        LEFT JOIN forum_posts fp ON fc.id = fp.category_id
        GROUP BY fc.id
        ORDER BY fc.created_at DESC
    ");
    $forum_categories = $forum_stmt->fetchAll();
} catch (PDOException $e) {
    die("Forum query error: " . $e->getMessage());
}

// ---------- Get recent posts ----------
try {
    $posts_stmt = $pdo->query("
        SELECT fp.*, u.first_name, u.last_name, fc.name AS category_name
        FROM forum_posts fp
        JOIN users u ON fp.user_id = u.user_id
        JOIN forum_categories fc ON fp.category_id = fc.id
        ORDER BY fp.created_at DESC
        LIMIT 6
    ");
    $recent_posts = $posts_stmt->fetchAll();
} catch (PDOException $e) {
    die("Recent posts query error: " . $e->getMessage());
}

// ---------- Get active challenges ----------
try {
    // Comment out this block if 'challenges' table doesn't exist
    $challenges_stmt = $pdo->query("
        SELECT * FROM challenges
        WHERE is_active = 1
        AND (end_date IS NULL OR end_date >= CURDATE())
        ORDER BY created_at DESC
        LIMIT 4
    ");
    $challenges = $challenges_stmt->fetchAll();
} catch (PDOException $e) {
    // Handle gracefully if table missing
    $challenges = [];
    // Optionally log error
    // error_log("Challenges query error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Hub - DragonStone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="community-hero">
    <div class="container">
        <h1><i class="fas fa-users"></i> Community Hub</h1>
        <p>Join our growing community of eco-conscious individuals. Share tips, participate in challenges, and make a difference together.</p>
    </div>
</div>

<section class="forums-section">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Discuss</span>
            <h2 class="section-title">Community Forums</h2>
            <p class="section-subtitle">Connect with like-minded individuals and share your journey</p>
        </div>
        <div class="forum-grid">
            <?php foreach ($forum_categories as $forum): ?>
            <div class="forum-card">
                <div class="forum-icon"><i class="fas fa-comments"></i></div>
                <div class="forum-info">
                    <h3><?= htmlspecialchars($forum['name']); ?></h3>
                    <p><?= htmlspecialchars($forum['description']); ?></p>
                    <span class="forum-meta"><i class="fas fa-comments"></i> <?= $forum['post_count']; ?> posts</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="posts-section">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Latest</span>
            <h2 class="section-title">Recent Discussions</h2>
        </div>
        <div class="posts-grid">
            <?php foreach ($recent_posts as $post): ?>
            <div class="post-card">
                <div class="post-header">
                    <div class="post-avatar"><?= strtoupper(substr($post['first_name'], 0, 1)); ?></div>
                    <div class="post-author">
                        <span class="post-author-name"><?= htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?></span>
                        <span class="post-date"><?= format_date($post['created_at']); ?></span>
                    </div>
                </div>
                <h3 class="post-title"><?= htmlspecialchars($post['title']); ?></h3>
                <p class="post-content"><?= truncate_text(htmlspecialchars($post['content']), 120); ?></p>
                <div class="post-footer">
                    <span><i class="fas fa-folder"></i> <?= htmlspecialchars($post['category_name']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($challenges)): ?>
<section class="challenges-section">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Get Involved</span>
            <h2 class="section-title">Active Challenges</h2>
            <p class="section-subtitle">Participate in challenges and earn EcoPoints</p>
        </div>
        <div class="challenges-grid">
            <?php foreach ($challenges as $challenge): ?>
            <div class="challenge-card">
                <span class="challenge-badge"><?= ucfirst($challenge['difficulty']); ?></span>
                <h3><?= htmlspecialchars($challenge['title']); ?></h3>
                <p><?= htmlspecialchars($challenge['description']); ?></p>
                <div>
                    <span class="challenge-points"><?= $challenge['points_reward']; ?></span>
                    <span class="challenge-points-label">EcoPoints Reward</span>
                </div>
                <a href="#" class="btn btn-secondary" style="margin-top: 1rem; background: white; color: var(--primary); border: none;">Join Challenge</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
</body>
</html>
