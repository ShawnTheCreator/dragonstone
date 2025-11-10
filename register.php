<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    redirect('/');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize_input($_POST['first_name'] ?? '');
    $last_name = sanitize_input($_POST['last_name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = 'Email already registered';
        } else {
            // Create new user
            $password_hash = hash_password($password);
            $stmt = $pdo->prepare(
                "INSERT INTO users (email, password_hash, first_name, last_name, role, ecopoints) 
                 VALUES (?, ?, ?, ?, 'customer', 100)"
            );
            
            if ($stmt->execute([$email, $password_hash, $first_name, $last_name])) {
                set_flash('success', 'Registration successful! Please login.');
                redirect('/login.php');
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - DragonStone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .auth-page { min-height: 100vh; display: flex; align-items: center; padding: 2rem 0; }
        .auth-container { max-width: 450px; margin: 0 auto; }
        .auth-card { background: white; padding: 3rem; border-radius: 20px; box-shadow: var(--shadow-lg); }
        .auth-header { text-align: center; margin-bottom: 2rem; }
        .auth-title { font-size: 2rem; color: var(--primary-green); margin-bottom: 0.5rem; }
        .auth-subtitle { color: var(--text-dark); opacity: 0.7; }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--primary-green); }
        .form-input { width: 100%; padding: 1rem; border: 2px solid rgba(79, 111, 82, 0.2); border-radius: 12px; font-size: 1rem; transition: var(--transition); }
        .form-input:focus { outline: none; border-color: var(--sage-green); }
        .alert { padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; }
        .alert-error { background: #fee; color: #c33; border: 1px solid #fcc; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .auth-footer { text-align: center; margin-top: 2rem; color: var(--text-dark); }
        .auth-link { color: var(--sage-green); font-weight: 600; }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <h1 class="auth-title">Join DragonStone</h1>
                    <p class="auth-subtitle">Start your sustainable living journey</p>
                </div>
                
                <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" class="form-input" required value="<?php echo htmlspecialchars($first_name ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" class="form-input" required value="<?php echo htmlspecialchars($last_name ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-input" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-input" required minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-input" required minlength="6">
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <span>Create Account</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
                
                <div class="auth-footer">
                    <p>Already have an account? <a href="login.php" class="auth-link">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
