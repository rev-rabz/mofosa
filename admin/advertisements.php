<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'config.php';
requireLogin();

$pdo = getDB();
$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action']) && $_POST['action'] === 'add') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $link_url = $_POST['link_url'] ?? '';
            $start_date = $_POST['start_date'] ?? null;
            $end_date = $_POST['end_date'] ?? null;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            if (empty($title)) {
                throw new Exception('Title is required');
            }
            
            $image_path = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['image'];
                
                // Validate file type
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                if (!in_array($ext, $allowed_extensions)) {
                    throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed_extensions));
                }
                
                // Validate file size (max 5MB)
                if ($file['size'] > 5 * 1024 * 1024) {
                    throw new Exception('File size exceeds 5MB limit');
                }
                
                $filename = 'ad_' . time() . '_' . uniqid() . '.' . $ext;
                
                // Ensure AD_DIR exists and is writable
                if (!defined('AD_DIR')) {
                    throw new Exception('AD_DIR constant is not defined');
                }
                
                if (!file_exists(AD_DIR)) {
                    if (!mkdir(AD_DIR, 0755, true)) {
                        throw new Exception('Failed to create advertisement directory: ' . AD_DIR);
                    }
                }
                
                if (!is_writable(AD_DIR)) {
                    throw new Exception('Advertisement directory is not writable: ' . AD_DIR);
                }
                
                $target = AD_DIR . $filename;
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload image file. Please check directory permissions.');
                }
                
                $image_path = 'assets/images/ads/' . $filename;
            } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_msg = $upload_errors[$_FILES['image']['error']] ?? 'Unknown upload error';
                throw new Exception('File upload error: ' . $error_msg);
            } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
                // For new ads, image is required
                throw new Exception('Advertisement image is required');
            }
            
            $stmt = $pdo->prepare("INSERT INTO advertisements (title, description, image_path, link_url, start_date, end_date, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $image_path, $link_url, $start_date ?: null, $end_date ?: null, $is_active]);
            $message = 'Advertisement added successfully!';
            $message_type = 'success';
        } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
            $id = $_POST['id'] ?? 0;
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $link_url = $_POST['link_url'] ?? '';
            $start_date = $_POST['start_date'] ?? null;
            $end_date = $_POST['end_date'] ?? null;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            if (empty($title)) {
                throw new Exception('Title is required');
            }
            
            $image_path = $_POST['existing_image'] ?? null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['image'];
                
                // Validate file type
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                if (!in_array($ext, $allowed_extensions)) {
                    throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed_extensions));
                }
                
                // Validate file size (max 5MB)
                if ($file['size'] > 5 * 1024 * 1024) {
                    throw new Exception('File size exceeds 5MB limit');
                }
                
                $filename = 'ad_' . time() . '_' . uniqid() . '.' . $ext;
                
                // Ensure AD_DIR exists and is writable
                if (!defined('AD_DIR')) {
                    throw new Exception('AD_DIR constant is not defined');
                }
                
                if (!file_exists(AD_DIR)) {
                    if (!mkdir(AD_DIR, 0755, true)) {
                        throw new Exception('Failed to create advertisement directory: ' . AD_DIR);
                    }
                }
                
                if (!is_writable(AD_DIR)) {
                    throw new Exception('Advertisement directory is not writable: ' . AD_DIR);
                }
                
                $target = AD_DIR . $filename;
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload image file. Please check directory permissions.');
                }
                
                $image_path = 'assets/images/ads/' . $filename;
            } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_msg = $upload_errors[$_FILES['image']['error']] ?? 'Unknown upload error';
                throw new Exception('File upload error: ' . $error_msg);
            }
            
            if (empty($title)) {
                throw new Exception('Title is required');
            }
            
            $stmt = $pdo->prepare("UPDATE advertisements SET title = ?, description = ?, image_path = ?, link_url = ?, start_date = ?, end_date = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$title, $description, $image_path, $link_url, $start_date ?: null, $end_date ?: null, $is_active, $id]);
            $message = 'Advertisement updated successfully!';
            $message_type = 'success';
        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $id = $_POST['id'] ?? 0;
            $pdo->prepare("DELETE FROM advertisements WHERE id = ?")->execute([$id]);
            $message = 'Advertisement deleted successfully!';
            $message_type = 'success';
        }
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $message_type = 'danger';
    } catch (PDOException $e) {
        $message = 'Database error: ' . $e->getMessage();
        $message_type = 'danger';
    }
}

// Get all advertisements
try {
    $ads = $pdo->query("SELECT * FROM advertisements ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) {
    $ads = [];
    if (empty($message)) {
        $message = 'Error loading advertisements: ' . $e->getMessage();
        $message_type = 'danger';
    }
}

// Get ad to edit
$edit_ad = null;
if (isset($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM advertisements WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_ad = $stmt->fetch();
    } catch (PDOException $e) {
        $message = 'Error loading advertisement: ' . $e->getMessage();
        $message_type = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advertisements - MOFOSA Admin</title>
    <link rel="icon" type="image/png" href="<?php echo getAssetUrl('images/MOFOSA-removebg-preview.png'); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f5f5f5; }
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
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); }
        .main-content { padding: 30px; }
        .header-bar {
            background: white;
            padding: 15px 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>
            
            <div class="col-md-9 main-content">
        <div class="header-bar">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Advertisement Management</h4>
                <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Add/Edit Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-<?php echo $edit_ad ? 'pencil' : 'plus-circle'; ?>"></i>
                    <?php echo $edit_ad ? 'Edit' : 'Add New'; ?> Advertisement
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $edit_ad ? 'edit' : 'add'; ?>">
                    <?php if ($edit_ad): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_ad['id']; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_ad['image_path'] ?? ''); ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($edit_ad['title'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Link URL</label>
                            <input type="url" class="form-control" name="link_url" value="<?php echo htmlspecialchars($edit_ad['link_url'] ?? ''); ?>" placeholder="https://example.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Advertisement Image *</label>
                            <input type="file" class="form-control" name="image" accept="image/*" <?php echo $edit_ad ? '' : 'required'; ?>>
                            <?php if ($edit_ad && $edit_ad['image_path']): ?>
                                <small class="text-muted">Current: <img src="<?php echo htmlspecialchars(getAssetUrl($edit_ad['image_path'])); ?>" style="max-height: 100px;"></small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="start_date" value="<?php echo $edit_ad['start_date'] ?? ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date" value="<?php echo $edit_ad['end_date'] ?? ''; ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($edit_ad['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" <?php echo ($edit_ad['is_active'] ?? 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label">Active</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <?php echo $edit_ad ? 'Update' : 'Add'; ?> Advertisement
                            </button>
                            <?php if ($edit_ad): ?>
                                <a href="advertisements.php" class="btn btn-secondary">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Ads List -->
        <h5 class="mb-3">All Advertisements (<?php echo count($ads); ?>)</h5>
        <div class="row">
            <?php foreach ($ads as $ad): ?>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <?php if ($ad['image_path']): ?>
                            <img src="<?php echo htmlspecialchars(getAssetUrl($ad['image_path'])); ?>" class="card-img-top" style="max-height: 200px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body">
                            <h6><?php echo htmlspecialchars($ad['title']); ?></h6>
                            <?php if ($ad['description']): ?>
                                <p class="text-muted small"><?php echo htmlspecialchars(substr($ad['description'], 0, 50)); ?>...</p>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between align-items-center">
                                <?php if ($ad['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                                <div>
                                    <a href="?edit=<?php echo $ad['id']; ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $ad['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

