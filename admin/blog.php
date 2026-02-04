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
            $title = $_POST['title'] ?? '';
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
            $content = $_POST['content'] ?? '';
            $excerpt = $_POST['excerpt'] ?? '';
            $author = $_POST['author'] ?? 'Admin';
            $post_type = $_POST['post_type'] ?? 'blog';
            $published = isset($_POST['published']) ? 1 : 0;
            
            if (empty($title) || empty($content)) {
                throw new Exception('Title and content are required');
            }
            
            $featured_image = null;
            if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['featured_image'];
                
                // Validate file type
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                if (!in_array($ext, $allowed_extensions)) {
                    throw new Exception('Invalid image file type. Allowed: ' . implode(', ', $allowed_extensions));
                }
                
                // Validate file size (max 5MB)
                if ($file['size'] > 5 * 1024 * 1024) {
                    throw new Exception('Image file size exceeds 5MB limit');
                }
                
                $filename = 'blog_' . time() . '_' . uniqid() . '.' . $ext;
                $target = BLOG_DIR . $filename;
                
                // Ensure directory exists and is writable
                if (!file_exists(BLOG_DIR)) {
                    if (!mkdir(BLOG_DIR, 0755, true)) {
                        throw new Exception('Failed to create blog images directory');
                    }
                }
                
                if (!is_writable(BLOG_DIR)) {
                    throw new Exception('Blog images directory is not writable');
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload featured image');
                }
                
                $featured_image = 'assets/images/blog/' . $filename;
            } elseif (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_msg = $upload_errors[$_FILES['featured_image']['error']] ?? 'Unknown upload error';
                throw new Exception('Image upload error: ' . $error_msg);
            }
            
            $pdf_file = null;
            if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['pdf_file'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                if ($ext !== 'pdf') {
                    throw new Exception('Only PDF files are allowed for newsletters');
                }
                
                // Validate file size (max 10MB for PDFs)
                if ($file['size'] > 10 * 1024 * 1024) {
                    throw new Exception('PDF file size exceeds 10MB limit');
                }
                
                // Check PHP upload limits
                $max_upload = min(ini_get('upload_max_filesize'), ini_get('post_max_size'));
                if ($file['size'] > convertToBytes($max_upload)) {
                    throw new Exception('File size exceeds PHP upload limit (' . $max_upload . '). Please contact your administrator.');
                }
                
                $filename = 'newsletter_' . time() . '_' . uniqid() . '.pdf';
                $target = NEWSLETTER_DIR . $filename;
                
                // Normalize path separators
                $target = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $target);
                $newsletter_dir = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, NEWSLETTER_DIR);
                
                // Ensure directory exists and is writable
                if (!file_exists($newsletter_dir)) {
                    if (!mkdir($newsletter_dir, 0755, true)) {
                        throw new Exception('Failed to create newsletters directory at: ' . $newsletter_dir . '. Please check directory permissions.');
                    }
                }
                
                if (!is_writable($newsletter_dir)) {
                    // Try to fix permissions
                    @chmod($newsletter_dir, 0755);
                    if (!is_writable($newsletter_dir)) {
                        throw new Exception('Newsletters directory is not writable at: ' . $newsletter_dir . '. Please set directory permissions to 755 or 777.');
                    }
                }
                
                // Check if target file already exists (shouldn't happen with uniqid, but just in case)
                if (file_exists($target)) {
                    $filename = 'newsletter_' . time() . '_' . uniqid() . '_' . rand(1000, 9999) . '.pdf';
                    $target = $newsletter_dir . $filename;
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    $error_details = 'Upload failed. ';
                    $error_details .= 'Temp file: ' . ($file['tmp_name'] ?? 'not set') . ', ';
                    $error_details .= 'Target: ' . $target . ', ';
                    $error_details .= 'Directory writable: ' . (is_writable($newsletter_dir) ? 'yes' : 'no') . ', ';
                    $error_details .= 'PHP upload_max_filesize: ' . ini_get('upload_max_filesize') . ', ';
                    $error_details .= 'PHP post_max_size: ' . ini_get('post_max_size');
                    throw new Exception('Failed to upload PDF file. ' . $error_details);
                }
                
                // Verify file was uploaded successfully
                if (!file_exists($target)) {
                    throw new Exception('File upload verification failed. File was not found at target location.');
                }
                
                $pdf_file = 'assets/newsletters/' . $filename;
            } elseif (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize (' . ini_get('upload_max_filesize') . ')',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE form limit',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_code = $_FILES['pdf_file']['error'];
                $error_msg = $upload_errors[$error_code] ?? 'Unknown upload error (code: ' . $error_code . ')';
                throw new Exception('PDF upload error: ' . $error_msg);
            }
            
            $video_file = null;
            if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['video_file'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                $allowed_video_extensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                if (!in_array($ext, $allowed_video_extensions)) {
                    throw new Exception('Invalid video file type. Allowed: ' . implode(', ', $allowed_video_extensions));
                }
                
                // Validate file size (max 100MB for videos)
                if ($file['size'] > 100 * 1024 * 1024) {
                    throw new Exception('Video file size exceeds 100MB limit');
                }
                
                $filename = 'blog_video_' . time() . '_' . uniqid() . '.' . $ext;
                $target = BLOG_VIDEOS_DIR . $filename;
                
                // Ensure directory exists and is writable
                if (!file_exists(BLOG_VIDEOS_DIR)) {
                    if (!mkdir(BLOG_VIDEOS_DIR, 0755, true)) {
                        throw new Exception('Failed to create blog videos directory');
                    }
                }
                
                if (!is_writable(BLOG_VIDEOS_DIR)) {
                    throw new Exception('Blog videos directory is not writable');
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload video file');
                }
                
                $video_file = 'assets/videos/blog/' . $filename;
            } elseif (isset($_FILES['video_file']) && $_FILES['video_file']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_msg = $upload_errors[$_FILES['video_file']['error']] ?? 'Unknown upload error';
                throw new Exception('Video upload error: ' . $error_msg);
            }
            
            $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, content, excerpt, featured_image, pdf_file, video_file, post_type, author, published) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $pdf_file, $video_file, $post_type, $author, $published]);
            $message = ucfirst($post_type) . ' created successfully!';
            $message_type = 'success';
        } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
            $id = $_POST['id'] ?? 0;
            $title = $_POST['title'] ?? '';
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
            $content = $_POST['content'] ?? '';
            $excerpt = $_POST['excerpt'] ?? '';
            $author = $_POST['author'] ?? 'Admin';
            $post_type = $_POST['post_type'] ?? 'blog';
            $published = isset($_POST['published']) ? 1 : 0;
            
            if (empty($title) || empty($content)) {
                throw new Exception('Title and content are required');
            }
            
            $featured_image = $_POST['existing_image'] ?? null;
            if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['featured_image'];
                
                // Validate file type
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                if (!in_array($ext, $allowed_extensions)) {
                    throw new Exception('Invalid image file type. Allowed: ' . implode(', ', $allowed_extensions));
                }
                
                // Validate file size (max 5MB)
                if ($file['size'] > 5 * 1024 * 1024) {
                    throw new Exception('Image file size exceeds 5MB limit');
                }
                
                $filename = 'blog_' . time() . '_' . uniqid() . '.' . $ext;
                $target = BLOG_DIR . $filename;
                
                // Ensure directory exists and is writable
                if (!file_exists(BLOG_DIR)) {
                    if (!mkdir(BLOG_DIR, 0755, true)) {
                        throw new Exception('Failed to create blog images directory');
                    }
                }
                
                if (!is_writable(BLOG_DIR)) {
                    throw new Exception('Blog images directory is not writable');
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload featured image');
                }
                
                $featured_image = 'assets/images/blog/' . $filename;
            } elseif (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_msg = $upload_errors[$_FILES['featured_image']['error']] ?? 'Unknown upload error';
                throw new Exception('Image upload error: ' . $error_msg);
            }
            
            $pdf_file = $_POST['existing_pdf'] ?? null;
            $video_file = $_POST['existing_video'] ?? null;
            
            if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['pdf_file'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                if ($ext !== 'pdf') {
                    throw new Exception('Only PDF files are allowed for newsletters');
                }
                
                // Validate file size (max 10MB for PDFs)
                if ($file['size'] > 10 * 1024 * 1024) {
                    throw new Exception('PDF file size exceeds 10MB limit');
                }
                
                // Check PHP upload limits
                $max_upload = min(ini_get('upload_max_filesize'), ini_get('post_max_size'));
                if ($file['size'] > convertToBytes($max_upload)) {
                    throw new Exception('File size exceeds PHP upload limit (' . $max_upload . '). Please contact your administrator.');
                }
                
                $filename = 'newsletter_' . time() . '_' . uniqid() . '.pdf';
                $target = NEWSLETTER_DIR . $filename;
                
                // Normalize path separators
                $target = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $target);
                $newsletter_dir = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, NEWSLETTER_DIR);
                
                // Ensure directory exists and is writable
                if (!file_exists($newsletter_dir)) {
                    if (!mkdir($newsletter_dir, 0755, true)) {
                        throw new Exception('Failed to create newsletters directory at: ' . $newsletter_dir . '. Please check directory permissions.');
                    }
                }
                
                if (!is_writable($newsletter_dir)) {
                    // Try to fix permissions
                    @chmod($newsletter_dir, 0755);
                    if (!is_writable($newsletter_dir)) {
                        throw new Exception('Newsletters directory is not writable at: ' . $newsletter_dir . '. Please set directory permissions to 755 or 777.');
                    }
                }
                
                // Check if target file already exists (shouldn't happen with uniqid, but just in case)
                if (file_exists($target)) {
                    $filename = 'newsletter_' . time() . '_' . uniqid() . '_' . rand(1000, 9999) . '.pdf';
                    $target = $newsletter_dir . $filename;
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    $error_details = 'Upload failed. ';
                    $error_details .= 'Temp file: ' . ($file['tmp_name'] ?? 'not set') . ', ';
                    $error_details .= 'Target: ' . $target . ', ';
                    $error_details .= 'Directory writable: ' . (is_writable($newsletter_dir) ? 'yes' : 'no') . ', ';
                    $error_details .= 'PHP upload_max_filesize: ' . ini_get('upload_max_filesize') . ', ';
                    $error_details .= 'PHP post_max_size: ' . ini_get('post_max_size');
                    throw new Exception('Failed to upload PDF file. ' . $error_details);
                }
                
                // Verify file was uploaded successfully
                if (!file_exists($target)) {
                    throw new Exception('File upload verification failed. File was not found at target location.');
                }
                
                $pdf_file = 'assets/newsletters/' . $filename;
            } elseif (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize (' . ini_get('upload_max_filesize') . ')',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE form limit',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_code = $_FILES['pdf_file']['error'];
                $error_msg = $upload_errors[$error_code] ?? 'Unknown upload error (code: ' . $error_code . ')';
                throw new Exception('PDF upload error: ' . $error_msg);
            }
            
            if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['video_file'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                $allowed_video_extensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                if (!in_array($ext, $allowed_video_extensions)) {
                    throw new Exception('Invalid video file type. Allowed: ' . implode(', ', $allowed_video_extensions));
                }
                
                // Validate file size (max 100MB for videos)
                if ($file['size'] > 100 * 1024 * 1024) {
                    throw new Exception('Video file size exceeds 100MB limit');
                }
                
                $filename = 'blog_video_' . time() . '_' . uniqid() . '.' . $ext;
                $target = BLOG_VIDEOS_DIR . $filename;
                
                // Ensure directory exists and is writable
                if (!file_exists(BLOG_VIDEOS_DIR)) {
                    if (!mkdir(BLOG_VIDEOS_DIR, 0755, true)) {
                        throw new Exception('Failed to create blog videos directory');
                    }
                }
                
                if (!is_writable(BLOG_VIDEOS_DIR)) {
                    throw new Exception('Blog videos directory is not writable');
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload video file');
                }
                
                // Delete old video if exists
                if ($video_file && file_exists(dirname(__DIR__) . '/' . $video_file)) {
                    @unlink(dirname(__DIR__) . '/' . $video_file);
                }
                
                $video_file = 'assets/videos/blog/' . $filename;
            } elseif (isset($_FILES['video_file']) && $_FILES['video_file']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_msg = $upload_errors[$_FILES['video_file']['error']] ?? 'Unknown upload error';
                throw new Exception('Video upload error: ' . $error_msg);
            }
            
            $stmt = $pdo->prepare("UPDATE blog_posts SET title = ?, slug = ?, content = ?, excerpt = ?, featured_image = ?, pdf_file = ?, video_file = ?, post_type = ?, author = ?, published = ? WHERE id = ?");
            $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $pdf_file, $video_file, $post_type, $author, $published, $id]);
            $message = ucfirst($post_type) . ' updated successfully!';
            $message_type = 'success';
        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $id = $_POST['id'] ?? 0;
            if ($id > 0) {
                $pdo->prepare("DELETE FROM blog_posts WHERE id = ?")->execute([$id]);
                $message = 'Blog post deleted successfully!';
                $message_type = 'success';
            } else {
                throw new Exception('Invalid post ID');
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

// Get all blog posts
$posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();

// Get post to edit
$edit_post = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_post = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog/Newsletter - MOFOSA Admin</title>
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
                <h4 class="mb-0">Blog/Newsletter Management</h4>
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
                    <i class="bi bi-<?php echo $edit_post ? 'pencil' : 'plus-circle'; ?>"></i>
                    <?php echo $edit_post ? 'Edit' : 'Create New'; ?> Blog Post / Newsletter
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $edit_post ? 'edit' : 'add'; ?>">
                    <?php if ($edit_post): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_post['id']; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_post['featured_image'] ?? ''); ?>">
                        <input type="hidden" name="existing_pdf" value="<?php echo htmlspecialchars($edit_post['pdf_file'] ?? ''); ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Post Type *</label>
                            <select class="form-select" name="post_type" required>
                                <option value="blog" <?php echo ($edit_post['post_type'] ?? 'blog') === 'blog' ? 'selected' : ''; ?>>Blog Post</option>
                                <option value="newsletter" <?php echo ($edit_post['post_type'] ?? '') === 'newsletter' ? 'selected' : ''; ?>>Newsletter (PDF)</option>
                                <option value="safety" <?php echo ($edit_post['post_type'] ?? '') === 'safety' ? 'selected' : ''; ?>>Travel Safety</option>
                            </select>
                            <small class="text-muted">Select "Newsletter" to upload a PDF file</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Author</label>
                            <input type="text" class="form-control" name="author" value="<?php echo htmlspecialchars($edit_post['author'] ?? 'Admin'); ?>">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($edit_post['title'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="published" <?php echo ($edit_post['published'] ?? 0) ? 'checked' : ''; ?>>
                                <label class="form-check-label">Published</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Featured Image</label>
                            <input type="file" class="form-control" name="featured_image" accept="image/*">
                            <?php if ($edit_post && $edit_post['featured_image']): ?>
                                <small class="text-muted">Current: <img src="<?php echo htmlspecialchars(getAssetUrl($edit_post['featured_image'])); ?>" style="max-height: 100px;"></small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">PDF Newsletter File</label>
                            <input type="file" class="form-control" name="pdf_file" accept=".pdf">
                            <?php if ($edit_post && $edit_post['pdf_file']): ?>
                                <small class="text-muted">
                                    Current: <a href="<?php echo htmlspecialchars(getAssetUrl($edit_post['pdf_file'])); ?>" target="_blank">
                                        <i class="bi bi-file-pdf"></i> View PDF
                                    </a>
                                </small>
                            <?php endif; ?>
                            <small class="text-muted d-block">Upload PDF for newsletters (weekly/monthly)</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Video File</label>
                            <input type="file" class="form-control" name="video_file" accept="video/*">
                            <?php if ($edit_post && $edit_post['video_file']): ?>
                                <small class="text-muted">
                                    Current: <a href="<?php echo htmlspecialchars(getAssetUrl($edit_post['video_file'])); ?>" target="_blank">
                                        <i class="bi bi-play-circle"></i> View Video
                                    </a>
                                </small>
                            <?php endif; ?>
                            <small class="text-muted d-block">Upload video for blog posts (MP4, WEBM, MOV, AVI, MKV - max 100MB)</small>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Excerpt (Short Description)</label>
                            <textarea class="form-control" name="excerpt" rows="2"><?php echo htmlspecialchars($edit_post['excerpt'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Content *</label>
                            <textarea class="form-control" name="content" rows="10" required><?php echo htmlspecialchars($edit_post['content'] ?? ''); ?></textarea>
                            <small class="text-muted">You can use HTML tags for formatting. For newsletters, this can be a brief description.</small>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <?php echo $edit_post ? 'Update' : 'Create'; ?> Post
                            </button>
                            <?php if ($edit_post): ?>
                                <a href="blog.php" class="btn btn-secondary">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Posts List -->
        <h5 class="mb-3">All Posts (<?php echo count($posts); ?>)</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td>
                                <?php if (($post['post_type'] ?? 'blog') === 'newsletter'): ?>
                                    <span class="badge bg-info">
                                        <i class="bi bi-file-pdf"></i> Newsletter
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Blog</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($post['featured_image']): ?>
                                    <img src="<?php echo htmlspecialchars(getAssetUrl($post['featured_image'])); ?>" style="max-height: 50px;">
                                <?php elseif ($post['pdf_file']): ?>
                                    <i class="bi bi-file-pdf" style="font-size: 30px; color: #dc3545;"></i>
                                <?php else: ?>
                                    <span class="text-muted">No image</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($post['title']); ?>
                                <?php if ($post['video_file']): ?>
                                    <br><small class="text-muted"><i class="bi bi-play-circle"></i> Video attached</small>
                                <?php elseif ($post['pdf_file']): ?>
                                    <br><small class="text-muted"><i class="bi bi-file-pdf"></i> PDF attached</small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($post['author']); ?></td>
                            <td>
                                <?php if ($post['published']): ?>
                                    <span class="badge bg-success">Published</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($post['created_at'])); ?></td>
                            <td>
                                <a href="?edit=<?php echo $post['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

