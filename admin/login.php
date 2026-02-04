<?php
require_once 'config.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

// Check if redirected due to timeout
if (isset($_GET['timeout']) && $_GET['timeout'] == '1') {
    $error = 'Your session has expired due to inactivity. Please login again.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Check credentials from database first, fallback to constants for backward compatibility
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    $login_success = false;
    
    if ($user && password_verify($password, $user['password'])) {
        // Database user found
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['admin_user_id'] = $user['id'];
        $_SESSION['last_activity'] = time(); // Set initial activity time
        
        // Update last login
        $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
        
        $login_success = true;
    } elseif ($username === ADMIN_USERNAME && password_verify($password, ADMIN_PASSWORD)) {
        // Legacy admin - migrate to database
        $migrated_user = migrateLegacyAdmin($username, ADMIN_PASSWORD);
        
        if ($migrated_user) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $migrated_user['username'];
            $_SESSION['admin_user_id'] = $migrated_user['id'];
            $_SESSION['last_activity'] = time(); // Set initial activity time
            
            // Update last login
            $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?")->execute([$migrated_user['id']]);
            
            $login_success = true;
        } else {
            // Fallback if migration fails
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['last_activity'] = time(); // Set initial activity time
            $login_success = true;
        }
    }
    
    if ($login_success) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - MOFOSA</title>
    <link rel="icon" type="image/png" href="<?php echo getAssetUrl('images/MOFOSA-removebg-preview.png'); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 30%, #FFD700 60%, #FFA500 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 400px;
            width: 100%;
        }
        .login-logo {
            max-width: 150px;
            margin: 0 auto 30px;
            display: block;
        }
        .btn-primary {
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            border: none;
            padding: 12px;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #DAA520 0%, #FFD700 100%);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="<?php echo getAssetUrl('images/MOFOSA-removebg-preview.png'); ?>" alt="MOFOSA Logo" class="login-logo">
        <h2 class="text-center mb-4">Admin Login</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        
        <div class="mt-3 text-center">
            <small class="text-muted">Default: admin / admin123</small>
        </div>
    </div>
</body>
</html>
