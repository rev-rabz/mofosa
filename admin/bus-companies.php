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
            $name = $_POST['name'] ?? '';
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
            $redirect_url = $_POST['redirect_url'] ?? '';
            $display_order = $_POST['display_order'] ?? 0;
            
            if (empty($name) || empty($redirect_url)) {
                throw new Exception('Company name and redirect URL are required');
            }
            
            $logo_path = null;
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['logo'];
                
                // Validate file type
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                if (!in_array($ext, $allowed_extensions)) {
                    throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed_extensions));
                }
                
                // Validate file size (max 2MB for logos)
                if ($file['size'] > 2 * 1024 * 1024) {
                    throw new Exception('Logo file size exceeds 2MB limit');
                }
                
                $filename = 'bus_' . time() . '_' . uniqid() . '.' . $ext;
                $target = BUS_LOGOS_DIR . $filename;
                
                // Ensure directory exists and is writable
                if (!file_exists(BUS_LOGOS_DIR)) {
                    if (!mkdir(BUS_LOGOS_DIR, 0755, true)) {
                        throw new Exception('Failed to create bus logos directory');
                    }
                }
                
                if (!is_writable(BUS_LOGOS_DIR)) {
                    throw new Exception('Bus logos directory is not writable');
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload logo. Please check directory permissions.');
                }
                
                $logo_path = 'assets/images/' . $filename;
            } elseif (isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_msg = $upload_errors[$_FILES['logo']['error']] ?? 'Unknown upload error';
                throw new Exception('Logo upload error: ' . $error_msg);
            }
            
            $stmt = $pdo->prepare("INSERT INTO bus_companies (name, slug, logo_path, redirect_url, display_order) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $logo_path, $redirect_url, $display_order]);
            $message = 'Bus company added successfully!';
            $message_type = 'success';
        } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
            $id = $_POST['id'] ?? 0;
            $name = $_POST['name'] ?? '';
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
            $redirect_url = $_POST['redirect_url'] ?? '';
            $display_order = $_POST['display_order'] ?? 0;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            if (empty($name) || empty($redirect_url)) {
                throw new Exception('Company name and redirect URL are required');
            }
            
            if ($id <= 0) {
                throw new Exception('Invalid company ID');
            }
            
            $logo_path = $_POST['existing_logo'] ?? null;
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['logo'];
                
                // Validate file type
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                if (!in_array($ext, $allowed_extensions)) {
                    throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed_extensions));
                }
                
                // Validate file size (max 2MB for logos)
                if ($file['size'] > 2 * 1024 * 1024) {
                    throw new Exception('Logo file size exceeds 2MB limit');
                }
                
                $filename = 'bus_' . time() . '_' . uniqid() . '.' . $ext;
                $target = BUS_LOGOS_DIR . $filename;
                
                // Ensure directory exists and is writable
                if (!file_exists(BUS_LOGOS_DIR)) {
                    if (!mkdir(BUS_LOGOS_DIR, 0755, true)) {
                        throw new Exception('Failed to create bus logos directory');
                    }
                }
                
                if (!is_writable(BUS_LOGOS_DIR)) {
                    throw new Exception('Bus logos directory is not writable');
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload logo. Please check directory permissions.');
                }
                
                $logo_path = 'assets/images/' . $filename;
            } elseif (isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_msg = $upload_errors[$_FILES['logo']['error']] ?? 'Unknown upload error';
                throw new Exception('Logo upload error: ' . $error_msg);
            }
            
            $stmt = $pdo->prepare("UPDATE bus_companies SET name = ?, slug = ?, logo_path = ?, redirect_url = ?, display_order = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$name, $slug, $logo_path, $redirect_url, $display_order, $is_active, $id]);
            $message = 'Bus company updated successfully!';
            $message_type = 'success';
        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $id = $_POST['id'] ?? 0;
            if ($id <= 0) {
                throw new Exception('Invalid company ID');
            }
            
            $pdo->prepare("DELETE FROM bus_companies WHERE id = ?")->execute([$id]);
            $message = 'Bus company deleted successfully!';
            $message_type = 'success';
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = 'danger';
    } catch (PDOException $e) {
        $message = 'Database error: ' . $e->getMessage();
        $message_type = 'danger';
    }
}

// Get all bus companies
$companies = $pdo->query("SELECT * FROM bus_companies ORDER BY display_order, name")->fetchAll();

// Get company to edit
$edit_company = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM bus_companies WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_company = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Companies - MOFOSA Admin</title>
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
                <h4 class="mb-0">Bus Companies Management</h4>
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
                    <i class="bi bi-<?php echo $edit_company ? 'pencil' : 'plus-circle'; ?>"></i>
                    <?php echo $edit_company ? 'Edit' : 'Add New'; ?> Bus Company
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $edit_company ? 'edit' : 'add'; ?>">
                    <?php if ($edit_company): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_company['id']; ?>">
                        <input type="hidden" name="existing_logo" value="<?php echo htmlspecialchars($edit_company['logo_path'] ?? ''); ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Name *</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($edit_company['name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Redirect URL *</label>
                            <input type="url" class="form-control" name="redirect_url" value="<?php echo htmlspecialchars($edit_company['redirect_url'] ?? ''); ?>" placeholder="https://example.com" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Logo</label>
                            <input type="file" class="form-control" name="logo" accept="image/*">
                            <?php if ($edit_company && isset($edit_company['logo_path']) && !empty($edit_company['logo_path'])): ?>
                                <small class="text-muted">Current: <img src="<?php echo htmlspecialchars(getAssetUrl($edit_company['logo_path'])); ?>" style="max-height: 50px;"></small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" class="form-control" name="display_order" value="<?php echo $edit_company['display_order'] ?? 0; ?>">
                        </div>
                        <?php if ($edit_company): ?>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Status</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" <?php echo ($edit_company['is_active'] ?? 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <?php echo $edit_company ? 'Update' : 'Add'; ?> Company
                            </button>
                            <?php if ($edit_company): ?>
                                <a href="bus-companies.php" class="btn btn-secondary">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Companies List -->
        <h5 class="mb-3">All Companies (<?php echo count($companies); ?>)</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Name</th>
                        <th>Redirect URL</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($companies as $company): ?>
                        <tr>
                            <td>
                                <?php if (isset($company['logo_path']) && !empty($company['logo_path'])): ?>
                                    <img src="<?php echo htmlspecialchars(getAssetUrl($company['logo_path'])); ?>" style="max-height: 40px;">
                                <?php else: ?>
                                    <span class="text-muted">No logo</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($company['name'] ?? ''); ?></td>
                            <td>
                                <?php if (isset($company['redirect_url']) && !empty($company['redirect_url'])): ?>
                                    <a href="<?php echo htmlspecialchars($company['redirect_url']); ?>" target="_blank"><?php echo htmlspecialchars(substr($company['redirect_url'], 0, 40)); ?>...</a>
                                <?php else: ?>
                                    <span class="text-muted">No URL</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $company['display_order']; ?></td>
                            <td>
                                <?php if ($company['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?edit=<?php echo $company['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $company['id']; ?>">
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

