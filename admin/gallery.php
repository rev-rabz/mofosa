<?php
require_once 'config.php';
requireLogin();

$pdo = getDB();
$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action']) && $_POST['action'] === 'add') {
            if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
                throw new Exception('Please select a file to upload');
            }
            
            if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $title = $_POST['title'] ?? '';
                $description = $_POST['description'] ?? '';
                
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
                
                $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $ext;
                $target = GALLERY_DIR . $filename;
                
                // Ensure directory exists and is writable
                if (!file_exists(GALLERY_DIR)) {
                    if (!mkdir(GALLERY_DIR, 0755, true)) {
                        throw new Exception('Failed to create gallery directory');
                    }
                }
                
                if (!is_writable(GALLERY_DIR)) {
                    throw new Exception('Gallery directory is not writable');
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload image. Please check directory permissions.');
                }
                
                $stmt = $pdo->prepare("INSERT INTO gallery (image_path, title, description) VALUES (?, ?, ?)");
                $stmt->execute(['assets/images/gallery/' . $filename, $title, $description]);
                $message = 'Photo added successfully!';
                $message_type = 'success';
            } else {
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
        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $id = $_POST['id'] ?? 0;
            if ($id <= 0) {
                throw new Exception('Invalid photo ID');
            }
            
            $stmt = $pdo->prepare("SELECT image_path FROM gallery WHERE id = ?");
            $stmt->execute([$id]);
            $photo = $stmt->fetch();
            
            if ($photo) {
                // Convert relative path to absolute path using getAssetUrl logic
                $relative_path = $photo['image_path'];
                // Remove 'assets/' prefix if present
                $path = ltrim($relative_path, '/');
                if (strpos($path, 'assets/') === 0) {
                    $path = substr($path, 7);
                }
                $absolute_path = dirname(__DIR__) . '/assets/' . $path;
                
                if (file_exists($absolute_path)) {
                    if (!unlink($absolute_path)) {
                        throw new Exception('Failed to delete image file');
                    }
                }
                
                $pdo->prepare("DELETE FROM gallery WHERE id = ?")->execute([$id]);
                $message = 'Photo deleted successfully!';
                $message_type = 'success';
            } else {
                throw new Exception('Photo not found');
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

// Get all gallery photos
$photos = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Management - MOFOSA Admin</title>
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
        .photo-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .photo-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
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
                <h4 class="mb-0">Gallery Management</h4>
                <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Add Photo Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Photo or Video</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Photo or Video</label>
                            <input type="file" class="form-control" name="image" accept="image/*,video/*" required>
                            <small class="text-muted">Images: JPG, PNG, GIF, WEBP (max 5MB) | Videos: MP4, WEBM, MOV, AVI, MKV (max 50MB)</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title (Optional)</label>
                            <input type="text" class="form-control" name="title">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Description (Optional)</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Upload Media</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Gallery Grid -->
        <h5 class="mb-3">All Media (<?php echo count($photos); ?>)</h5>
        <div class="row">
            <?php foreach ($photos as $photo): ?>
                <div class="col-md-3">
                    <div class="photo-card">
                        <?php 
                        $media_type = $photo['media_type'] ?? 'image';
                        if ($media_type === 'video'): 
                        ?>
                            <video width="100%" height="200" style="object-fit: cover;" controls>
                                <source src="<?php echo htmlspecialchars(getAssetUrl($photo['image_path'])); ?>" type="video/<?php echo pathinfo($photo['image_path'], PATHINFO_EXTENSION); ?>">
                                Your browser does not support the video tag.
                            </video>
                        <?php else: ?>
                            <img src="<?php echo htmlspecialchars(getAssetUrl($photo['image_path'])); ?>" alt="<?php echo htmlspecialchars($photo['title']); ?>">
                        <?php endif; ?>
                        <div class="p-3">
                            <?php if ($photo['title']): ?>
                                <h6><?php echo htmlspecialchars($photo['title']); ?></h6>
                            <?php endif; ?>
                            <?php if ($photo['description']): ?>
                                <p class="text-muted small"><?php echo htmlspecialchars(substr($photo['description'], 0, 50)); ?>...</p>
                            <?php endif; ?>
                            <form method="POST" class="mt-2" onsubmit="return confirm('Are you sure you want to delete this photo?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $photo['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm w-100">
                                    <i class="bi bi-trash"></i> Delete <?php echo $media_type === 'video' ? 'Video' : 'Photo'; ?>
                                </button>
                            </form>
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

