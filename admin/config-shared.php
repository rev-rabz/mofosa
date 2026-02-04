<?php
// Shared Database Configuration
// This file should be copied to both main domain and admin subdomain
// Or use the same database credentials in both config files

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'mofosa_db');
define('DB_USER', 'root'); // Change this to your database username
define('DB_PASS', ''); // Change this to your database password

// Admin Configuration
define('ADMIN_USERNAME', 'admin'); // Change this to your desired username
define('ADMIN_PASSWORD', password_hash('admin123', PASSWORD_DEFAULT)); // Change 'admin123' to your desired password

// Site Configuration
define('SITE_URL', 'https://mofosa.co.ke'); // Change to your domain
define('ADMIN_URL', 'https://admin.mofosa.co.ke'); // Admin subdomain URL
define('UPLOAD_DIR', '../assets/uploads/');
define('GALLERY_DIR', '../assets/images/gallery/');
define('BLOG_DIR', '../assets/images/blog/');
define('AD_DIR', '../assets/images/ads/');
define('NEWSLETTER_DIR', '../assets/newsletters/');
define('AVATAR_DIR', '../assets/uploads/avatars/');

// Session Configuration
session_start();

// Database Connection
function getDB() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Initialize database tables
function initDatabase() {
    $pdo = getDB();
    
    // Create gallery table
    $pdo->exec("CREATE TABLE IF NOT EXISTS gallery (
        id INT AUTO_INCREMENT PRIMARY KEY,
        image_path VARCHAR(255) NOT NULL,
        title VARCHAR(255),
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create bus_companies table
    $pdo->exec("CREATE TABLE IF NOT EXISTS bus_companies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        logo_path VARCHAR(255),
        redirect_url VARCHAR(500) NOT NULL,
        is_active TINYINT(1) DEFAULT 1,
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create blog_posts table
    $pdo->exec("CREATE TABLE IF NOT EXISTS blog_posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        content TEXT NOT NULL,
        excerpt TEXT,
        featured_image VARCHAR(255),
        pdf_file VARCHAR(255),
        post_type VARCHAR(20) DEFAULT 'blog',
        author VARCHAR(100),
        published TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    // Add new columns if they don't exist (for existing installations)
    try {
        $pdo->exec("ALTER TABLE blog_posts ADD COLUMN pdf_file VARCHAR(255) AFTER featured_image");
    } catch (PDOException $e) {
        // Column might already exist, ignore
    }
    
    try {
        $pdo->exec("ALTER TABLE blog_posts ADD COLUMN post_type VARCHAR(20) DEFAULT 'blog' AFTER pdf_file");
    } catch (PDOException $e) {
        // Column might already exist, ignore
    }
    
    // Create advertisements table
    $pdo->exec("CREATE TABLE IF NOT EXISTS advertisements (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        image_path VARCHAR(255),
        link_url VARCHAR(500),
        is_active TINYINT(1) DEFAULT 1,
        start_date DATE,
        end_date DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create advertising_inquiries table
    $pdo->exec("CREATE TABLE IF NOT EXISTS advertising_inquiries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50),
        company VARCHAR(255),
        package VARCHAR(50),
        message TEXT,
        status VARCHAR(20) DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create admin_users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(255),
        full_name VARCHAR(255),
        phone VARCHAR(50),
        avatar VARCHAR(255),
        last_login TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    // Create default admin user if table is empty
    $user_count = $pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn();
    if ($user_count == 0) {
        $default_password = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO admin_users (username, password, email, full_name) VALUES ('admin', '$default_password', 'admin@mofosa.com', 'Administrator')");
    }
    
    // Create directories if they don't exist
    $dirs = [UPLOAD_DIR, GALLERY_DIR, BLOG_DIR, AD_DIR, NEWSLETTER_DIR, AVATAR_DIR];
    foreach ($dirs as $dir) {
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }
    }
    
    // Helper function to get current admin user
    function getCurrentAdmin() {
        if (!isLoggedIn()) {
            return null;
        }
        
        $pdo = getDB();
        
        // If we have admin_user_id in session, get from database
        if (isset($_SESSION['admin_user_id'])) {
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
            $stmt->execute([$_SESSION['admin_user_id']]);
            return $stmt->fetch();
        }
        
        // If we have username in session, try to find in database
        if (isset($_SESSION['admin_username'])) {
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
            $stmt->execute([$_SESSION['admin_username']]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Update session with user ID
                $_SESSION['admin_user_id'] = $user['id'];
                return $user;
            }
        }
        
        return null;
    }
    
    // Migrate legacy admin to database
    function migrateLegacyAdmin($username, $password_hash) {
        $pdo = getDB();
        
        // Check if admin already exists
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        $existing = $stmt->fetch();
        
        if (!$existing) {
            // Create database entry for legacy admin
            $stmt = $pdo->prepare("INSERT INTO admin_users (username, password, email, full_name) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $password_hash, $username . '@mofosa.com', 'Administrator']);
            
            // Get the newly created user
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user) {
                $_SESSION['admin_user_id'] = $user['id'];
                return $user;
            }
        } else {
            // Update session with existing user ID
            $_SESSION['admin_user_id'] = $existing['id'];
            return $existing;
        }
        
        return null;
    }
}

// Initialize database on first run
initDatabase();
?>

