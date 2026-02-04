<?php
require_once 'config.php';
requireLogin();

$pdo = getDB();
$message = '';
$message_type = '';

// Get current admin user
$admin = getCurrentAdmin();
if (!$admin && isset($_SESSION['admin_username'])) {
    // Try to migrate legacy admin to database
    if ($_SESSION['admin_username'] === ADMIN_USERNAME) {
        $admin = migrateLegacyAdmin($_SESSION['admin_username'], ADMIN_PASSWORD);
    }
    
    // If still no admin, create a basic admin object
    if (!$admin) {
        $admin = [
            'id' => null,
            'username' => $_SESSION['admin_username'],
            'email' => '',
            'full_name' => 'Administrator',
            'phone' => '',
            'avatar' => null
        ];
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
            case 'update_profile':
                $full_name = $_POST['full_name'] ?? '';
                $email = $_POST['email'] ?? '';
                $phone = $_POST['phone'] ?? '';
                
                if ($admin['id']) {
                    // Update in database
                    $avatar = $admin['avatar'] ?? null;
                    
                    // Handle avatar upload
                    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                        $file = $_FILES['avatar'];
                        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                        
                        if (!in_array($ext, $allowed)) {
                            throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed));
                        }
                        
                        // Validate file size (max 2MB for avatars)
                        if ($file['size'] > 2 * 1024 * 1024) {
                            throw new Exception('Avatar file size exceeds 2MB limit');
                        }
                        
                        // Ensure directory exists and is writable
                        if (!file_exists(AVATAR_DIR)) {
                            if (!mkdir(AVATAR_DIR, 0755, true)) {
                                throw new Exception('Failed to create avatars directory');
                            }
                        }
                        
                        if (!is_writable(AVATAR_DIR)) {
                            throw new Exception('Avatars directory is not writable');
                        }
                        
                        $filename = 'avatar_' . $admin['id'] . '_' . time() . '.' . $ext;
                        $target = AVATAR_DIR . $filename;
                        
                        if (!move_uploaded_file($file['tmp_name'], $target)) {
                            throw new Exception('Failed to upload avatar. Please check directory permissions.');
                        }
                        
                        // Delete old avatar if exists
                        if ($admin['avatar']) {
                            $old_avatar_path = dirname(__DIR__) . '/' . $admin['avatar'];
                            if (file_exists($old_avatar_path)) {
                                unlink($old_avatar_path);
                            }
                        }
                        
                        $avatar = 'assets/uploads/avatars/' . $filename;
                    } elseif (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
                        $upload_errors = [
                            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                            UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                        ];
                        $error_msg = $upload_errors[$_FILES['avatar']['error']] ?? 'Unknown upload error';
                        throw new Exception('Avatar upload error: ' . $error_msg);
                    }
                    
                    $stmt = $pdo->prepare("UPDATE admin_users SET full_name = ?, email = ?, phone = ?, avatar = ? WHERE id = ?");
                    $stmt->execute([$full_name, $email, $phone, $avatar, $admin['id']]);
                    
                    // Update session
                    $_SESSION['admin_username'] = $admin['username'];
                    if ($full_name) $_SESSION['admin_full_name'] = $full_name;
                    
                    $message = 'Profile updated successfully!';
                    $message_type = 'success';
                    
                    // Reload admin data
                    $admin = getCurrentAdmin();
                } else {
                    // Try to migrate legacy admin to database
                    if (isset($_SESSION['admin_username']) && $_SESSION['admin_username'] === ADMIN_USERNAME) {
                        $migrated = migrateLegacyAdmin($_SESSION['admin_username'], ADMIN_PASSWORD);
                        if ($migrated) {
                            // Retry update after migration
                            $avatar = null;
                            
                            // Handle avatar upload
                            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                                $file = $_FILES['avatar'];
                                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                                
                                if (!in_array($ext, $allowed)) {
                                    throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed));
                                }
                                
                                // Validate file size (max 2MB for avatars)
                                if ($file['size'] > 2 * 1024 * 1024) {
                                    throw new Exception('Avatar file size exceeds 2MB limit');
                                }
                                
                                // Ensure directory exists and is writable
                                if (!file_exists(AVATAR_DIR)) {
                                    if (!mkdir(AVATAR_DIR, 0755, true)) {
                                        throw new Exception('Failed to create avatars directory');
                                    }
                                }
                                
                                if (!is_writable(AVATAR_DIR)) {
                                    throw new Exception('Avatars directory is not writable');
                                }
                                
                                $filename = 'avatar_' . $migrated['id'] . '_' . time() . '.' . $ext;
                                $target = AVATAR_DIR . $filename;
                                
                                if (!move_uploaded_file($file['tmp_name'], $target)) {
                                    throw new Exception('Failed to upload avatar. Please check directory permissions.');
                                }
                                
                                $avatar = 'assets/uploads/avatars/' . $filename;
                            } elseif (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
                                $upload_errors = [
                                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                                ];
                                $error_msg = $upload_errors[$_FILES['avatar']['error']] ?? 'Unknown upload error';
                                throw new Exception('Avatar upload error: ' . $error_msg);
                            }
                            
                            $stmt = $pdo->prepare("UPDATE admin_users SET full_name = ?, email = ?, phone = ?, avatar = ? WHERE id = ?");
                            $stmt->execute([$full_name, $email, $phone, $avatar, $migrated['id']]);
                            
                            // Update session
                            $_SESSION['admin_user_id'] = $migrated['id'];
                            $_SESSION['admin_username'] = $migrated['username'];
                            if ($full_name) $_SESSION['admin_full_name'] = $full_name;
                            
                            $message = 'Profile updated successfully! Your account has been migrated to the new system.';
                            $message_type = 'success';
                            
                            // Reload admin data
                            $admin = getCurrentAdmin();
                        } else {
                            $message = 'Unable to migrate account. Please contact administrator.';
                            $message_type = 'danger';
                        }
                    } else {
                        $message = 'Profile update not available. Please log in again.';
                        $message_type = 'warning';
                    }
                }
                break;
                
            case 'change_password':
                $current_password = $_POST['current_password'] ?? '';
                $new_password = $_POST['new_password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';
                
                if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                    $message = 'All password fields are required.';
                    $message_type = 'danger';
                } elseif ($new_password !== $confirm_password) {
                    $message = 'New passwords do not match.';
                    $message_type = 'danger';
                } elseif (strlen($new_password) < 6) {
                    $message = 'Password must be at least 6 characters long.';
                    $message_type = 'danger';
                } elseif ($admin['id']) {
                    // Verify current password
                    if (password_verify($current_password, $admin['password'])) {
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                        $stmt->execute([$hashed_password, $admin['id']]);
                        
                        $message = 'Password changed successfully!';
                        $message_type = 'success';
                    } else {
                        $message = 'Current password is incorrect.';
                        $message_type = 'danger';
                    }
                } else {
                    // Try to migrate legacy admin to database first
                    if (isset($_SESSION['admin_username']) && $_SESSION['admin_username'] === ADMIN_USERNAME) {
                        if (password_verify($current_password, ADMIN_PASSWORD)) {
                            // Migrate admin to database
                            $migrated = migrateLegacyAdmin($_SESSION['admin_username'], ADMIN_PASSWORD);
                            
                            if ($migrated) {
                                // Update password in database
                                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                                $stmt = $pdo->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                                $stmt->execute([$hashed_password, $migrated['id']]);
                                
                                // Update session
                                $_SESSION['admin_user_id'] = $migrated['id'];
                                
                                $message = 'Password changed successfully! Your account has been migrated to the new system.';
                                $message_type = 'success';
                                
                                // Reload admin data
                                $admin = getCurrentAdmin();
                            } else {
                                $message = 'Unable to migrate account. Please contact administrator.';
                                $message_type = 'danger';
                            }
                        } else {
                            $message = 'Current password is incorrect.';
                            $message_type = 'danger';
                        }
                    } else {
                        $message = 'Password change not available. Please log in again.';
                        $message_type = 'warning';
                    }
                }
                break;
            }
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = 'danger';
    } catch (PDOException $e) {
        $message = 'Database error: ' . $e->getMessage();
        $message_type = 'danger';
    }
}

// Reload admin data after updates
if ($admin && isset($admin['id']) && $admin['id']) {
    $admin = getCurrentAdmin();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - MOFOSA Admin</title>
    <link rel="icon" type="image/png" href="<?php echo getAssetUrl('images/MOFOSA-removebg-preview.png'); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f5f5f5;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            color: white;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
        }
        .main-content {
            padding: 30px;
        }
        .header-bar {
            background: white;
            padding: 15px 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #DAA520;
            margin: 0 auto 20px;
            display: block;
        }
        .avatar-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            border: 4px solid #DAA520;
        }
        .profile-info-item {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .profile-info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #666;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
            font-size: 1.1rem;
            word-break: break-all;
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 100%;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="col-md-9 main-content">
        <div class="header-bar">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">My Profile</h4>
                <span>Welcome, <?php echo htmlspecialchars($admin['full_name'] ?: $admin['username']); ?></span>
            </div>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <!-- Profile Information -->
            <div class="col-md-4">
                <div class="profile-card text-center">
                    <?php if ($admin['avatar']): ?>
                        <img src="<?php echo htmlspecialchars(getAssetUrl($admin['avatar'])); ?>" alt="Avatar" class="profile-avatar">
                    <?php else: ?>
                        <div class="avatar-placeholder">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    <?php endif; ?>
                    
                    <h3><?php echo htmlspecialchars($admin['full_name'] ?: $admin['username']); ?></h3>
                    <p class="text-muted"><?php echo htmlspecialchars($admin['username']); ?></p>
                    
                    <div class="mt-4">
                        <div class="profile-info-item text-start">
                            <div class="info-label"><i class="bi bi-envelope"></i> Email</div>
                            <div class="info-value"><?php echo htmlspecialchars($admin['email'] ?: 'Not set'); ?></div>
                        </div>
                        <div class="profile-info-item text-start">
                            <div class="info-label"><i class="bi bi-telephone"></i> Phone</div>
                            <div class="info-value"><?php echo htmlspecialchars($admin['phone'] ?: 'Not set'); ?></div>
                        </div>
                        <?php if ($admin['id'] && $admin['last_login']): ?>
                        <div class="profile-info-item text-start">
                            <div class="info-label"><i class="bi bi-clock-history"></i> Last Login</div>
                            <div class="info-value"><?php echo date('M d, Y h:i A', strtotime($admin['last_login'])); ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Profile Settings -->
            <div class="col-md-8">
                <!-- Update Profile Form -->
                <div class="profile-card">
                    <h5 class="mb-4"><i class="bi bi-person-gear"></i> Update Profile</h5>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="update_profile">
                        
                        <div class="mb-3">
                            <label class="form-label">Avatar</label>
                            <input type="file" class="form-control" name="avatar" accept="image/*">
                            <small class="text-muted">Upload a profile picture (JPG, PNG, GIF - Max 2MB)</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($admin['full_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($admin['phone'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($admin['username']); ?>" disabled>
                                <small class="text-muted">Username cannot be changed</small>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Profile
                        </button>
                    </form>
                </div>
                
                <!-- Change Password Form -->
                <div class="profile-card">
                    <h5 class="mb-4"><i class="bi bi-shield-lock"></i> Change Password</h5>
                    <form method="POST">
                        <input type="hidden" name="action" value="change_password">
                        
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" name="new_password" required minlength="6">
                                <small class="text-muted">Minimum 6 characters</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" name="confirm_password" required minlength="6">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-key"></i> Change Password
                        </button>
                    </form>
                </div>
                
                <!-- Account Statistics -->
                <?php if ($admin['id']): ?>
                <div class="profile-card">
                    <h5 class="mb-4"><i class="bi bi-graph-up"></i> Account Statistics</h5>
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            <div class="p-3 bg-light rounded">
                                <h3 class="text-primary"><?php echo date('M Y', strtotime($admin['created_at'])); ?></h3>
                                <small class="text-muted">Member Since</small>
                            </div>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="p-3 bg-light rounded">
                                <h3 class="text-success"><?php echo $admin['last_login'] ? date('M d', strtotime($admin['last_login'])) : 'Never'; ?></h3>
                                <small class="text-muted">Last Login</small>
                            </div>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="p-3 bg-light rounded">
                                <h3 class="text-info">Active</h3>
                                <small class="text-muted">Account Status</small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

