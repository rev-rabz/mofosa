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
            $website_url = $_POST['website_url'] ?? '';
            $description = $_POST['description'] ?? '';
            $partner_type = $_POST['partner_type'] ?? '';
            $display_order = $_POST['display_order'] ?? 0;
            
            $logo_path = null;
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['logo'];
                
                // Validate file type
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                if (!in_array($ext, $allowed_extensions)) {
                    throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed_extensions));
                }
                
                // Validate file size (max 2MB)
                if ($file['size'] > 2 * 1024 * 1024) {
                    throw new Exception('Logo file size exceeds 2MB limit');
                }
                
                $filename = 'partner_' . time() . '_' . uniqid() . '.' . $ext;
                $target = PARTNERS_DIR . $filename;
                
                // Ensure directory exists and is writable
                if (!file_exists(PARTNERS_DIR)) {
                    if (!mkdir(PARTNERS_DIR, 0755, true)) {
                        throw new Exception('Failed to create partners directory');
                    }
                }
                
                if (!is_writable(PARTNERS_DIR)) {
                    throw new Exception('Partners directory is not writable');
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload logo');
                }
                
                $logo_path = 'assets/images/partners/' . $filename;
            }
            
            $stmt = $pdo->prepare("INSERT INTO partners (name, logo_path, website_url, description, partner_type, display_order) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $logo_path, $website_url, $description, $partner_type, $display_order]);
            $message = 'Partner added successfully!';
            $message_type = 'success';
        } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
            $id = $_POST['id'] ?? 0;
            $name = $_POST['name'] ?? '';
            $website_url = $_POST['website_url'] ?? '';
            $description = $_POST['description'] ?? '';
            $partner_type = $_POST['partner_type'] ?? '';
            $display_order = $_POST['display_order'] ?? 0;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            // Get existing partner
            $stmt = $pdo->prepare("SELECT * FROM partners WHERE id = ?");
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            
            if (!$existing) {
                throw new Exception('Partner not found');
            }
            
            $logo_path = $existing['logo_path'];
            
            // Handle logo upload
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['logo'];
                
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                if (!in_array($ext, $allowed_extensions)) {
                    throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed_extensions));
                }
                
                if ($file['size'] > 2 * 1024 * 1024) {
                    throw new Exception('Logo file size exceeds 2MB limit');
                }
                
                $filename = 'partner_' . time() . '_' . uniqid() . '.' . $ext;
                $target = PARTNERS_DIR . $filename;
                
                if (!file_exists(PARTNERS_DIR)) {
                    if (!mkdir(PARTNERS_DIR, 0755, true)) {
                        throw new Exception('Failed to create partners directory');
                    }
                }
                
                if (!is_writable(PARTNERS_DIR)) {
                    throw new Exception('Partners directory is not writable');
                }
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    throw new Exception('Failed to upload logo');
                }
                
                // Delete old logo if exists
                if ($logo_path && file_exists(dirname(__DIR__) . '/' . $logo_path)) {
                    @unlink(dirname(__DIR__) . '/' . $logo_path);
                }
                
                $logo_path = 'assets/images/partners/' . $filename;
            }
            
            $stmt = $pdo->prepare("UPDATE partners SET name = ?, logo_path = ?, website_url = ?, description = ?, partner_type = ?, display_order = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$name, $logo_path, $website_url, $description, $partner_type, $display_order, $is_active, $id]);
            $message = 'Partner updated successfully!';
            $message_type = 'success';
        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $id = $_POST['id'] ?? 0;
            if ($id > 0) {
                // Get partner to delete logo
                $stmt = $pdo->prepare("SELECT logo_path FROM partners WHERE id = ?");
                $stmt->execute([$id]);
                $partner = $stmt->fetch();
                
                if ($partner && $partner['logo_path'] && file_exists(dirname(__DIR__) . '/' . $partner['logo_path'])) {
                    @unlink(dirname(__DIR__) . '/' . $partner['logo_path']);
                }
                
                $pdo->prepare("DELETE FROM partners WHERE id = ?")->execute([$id]);
                $message = 'Partner deleted successfully!';
                $message_type = 'success';
            } else {
                throw new Exception('Invalid partner ID');
            }
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = 'danger';
    }
}

// Get all partners
$partners = $pdo->query("SELECT * FROM partners ORDER BY display_order ASC, name ASC")->fetchAll();

// Get partner to edit
$edit_partner = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM partners WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_partner = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partners - MOFOSA Admin</title>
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
            border-radius: 10px;
        }
        .card {
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: none;
            border-radius: 10px;
        }
        .card-header {
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            color: white;
            border-bottom: none;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
        }
        .card-header h5 {
            margin: 0;
            color: white;
        }
        .card-body {
            padding: 20px;
        }
        .table {
            background: white;
        }
        .table thead {
            background: #f8f9fa;
        }
        .table thead th {
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: #495057;
        }
        .table tbody tr:hover {
            background: #f8f9fa;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .btn-primary {
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #DAA520 0%, #B8860B 100%);
        }
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: #B8860B;
            box-shadow: 0 0 0 0.2rem rgba(184, 134, 11, 0.25);
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="col-md-9 main-content">
        <div class="header-bar">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-people"></i> Partners</h4>
                <a href="index.php" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> <?php echo $edit_partner ? 'Edit' : 'Add New'; ?> Partner</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $edit_partner ? 'edit' : 'add'; ?>">
                    <?php if ($edit_partner): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_partner['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Partner Name</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($edit_partner['name'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Website URL</label>
                            <input type="url" class="form-control" name="website_url" value="<?php echo htmlspecialchars($edit_partner['website_url'] ?? ''); ?>" placeholder="https://example.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Partner Type</label>
                            <select class="form-select" name="partner_type">
                                <option value="">Select Type</option>
                                <option value="community" <?php echo ($edit_partner['partner_type'] ?? '') === 'community' ? 'selected' : ''; ?>>Community Organization</option>
                                <option value="education" <?php echo ($edit_partner['partner_type'] ?? '') === 'education' ? 'selected' : ''; ?>>Educational Institution</option>
                                <option value="ngo" <?php echo ($edit_partner['partner_type'] ?? '') === 'ngo' ? 'selected' : ''; ?>>NGO</option>
                                <option value="government" <?php echo ($edit_partner['partner_type'] ?? '') === 'government' ? 'selected' : ''; ?>>Government Agency</option>
                                <option value="business" <?php echo ($edit_partner['partner_type'] ?? '') === 'business' ? 'selected' : ''; ?>>Business Partner</option>
                                <option value="other" <?php echo ($edit_partner['partner_type'] ?? '') === 'other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Logo</label>
                            <input type="file" class="form-control" name="logo" accept="image/*">
                            <?php if ($edit_partner && isset($edit_partner['logo_path']) && !empty($edit_partner['logo_path'])): ?>
                                <small class="text-muted">Current: <img src="<?php echo htmlspecialchars(getAssetUrl($edit_partner['logo_path'])); ?>" style="max-height: 50px;"></small>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($edit_partner['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" class="form-control" name="display_order" value="<?php echo $edit_partner['display_order'] ?? 0; ?>">
                        </div>
                        <?php if ($edit_partner): ?>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Status</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" <?php echo ($edit_partner['is_active'] ?? 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <?php echo $edit_partner ? 'Update' : 'Add'; ?> Partner
                            </button>
                            <?php if ($edit_partner): ?>
                                <a href="partners.php" class="btn btn-secondary">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Partners List -->
        <h5 class="mb-3">All Partners (<?php echo count($partners); ?>)</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Website</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($partners as $partner): ?>
                        <tr>
                            <td>
                                <?php if (isset($partner['logo_path']) && !empty($partner['logo_path'])): ?>
                                    <img src="<?php echo htmlspecialchars(getAssetUrl($partner['logo_path'])); ?>" style="max-height: 40px;">
                                <?php else: ?>
                                    <span class="text-muted">No logo</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($partner['name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($partner['partner_type'] ?: 'N/A')); ?></td>
                            <td>
                                <?php if (isset($partner['website_url']) && !empty($partner['website_url'])): ?>
                                    <a href="<?php echo htmlspecialchars($partner['website_url']); ?>" target="_blank"><?php echo htmlspecialchars(substr($partner['website_url'], 0, 30)); ?>...</a>
                                <?php else: ?>
                                    <span class="text-muted">No URL</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $partner['display_order']; ?></td>
                            <td>
                                <?php if ($partner['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?edit=<?php echo $partner['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $partner['id']; ?>">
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

