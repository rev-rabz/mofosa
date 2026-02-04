<?php
require_once 'config.php';
requireLogin();

$pdo = getDB();
$message = '';
$message_type = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $id = $_POST['id'] ?? 0;
    $status = $_POST['status'] ?? 'new';
    
    $stmt = $pdo->prepare("UPDATE advertising_inquiries SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    $message = 'Status updated successfully!';
    $message_type = 'success';
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM advertising_inquiries WHERE id = ?");
    $stmt->execute([$id]);
    $message = 'Inquiry deleted successfully!';
    $message_type = 'success';
}

// Get filter
$filter = $_GET['filter'] ?? 'all';

// Build query
$query = "SELECT * FROM advertising_inquiries";
if ($filter !== 'all') {
    $query .= " WHERE status = ?";
    $query .= " ORDER BY created_at DESC";
    $inquiries = $pdo->prepare($query);
    $inquiries->execute([$filter]);
} else {
    $query .= " ORDER BY created_at DESC";
    $inquiries = $pdo->query($query);
}
$inquiries = $inquiries->fetchAll();

// Get counts
$total_count = $pdo->query("SELECT COUNT(*) FROM advertising_inquiries")->fetchColumn();
$new_count = $pdo->query("SELECT COUNT(*) FROM advertising_inquiries WHERE status = 'new'")->fetchColumn();
$contacted_count = $pdo->query("SELECT COUNT(*) FROM advertising_inquiries WHERE status = 'contacted'")->fetchColumn();
$closed_count = $pdo->query("SELECT COUNT(*) FROM advertising_inquiries WHERE status = 'closed'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advertising Inquiries - MOFOSA Admin</title>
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
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .stat-icon {
            font-size: 30px;
            color: #DAA520;
        }
        .header-bar {
            background: white;
            padding: 15px 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .inquiry-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .status-badge {
            font-size: 0.75em;
            padding: 0.3em 0.6em;
            border-radius: 0.25rem;
        }
        .status-new { background-color: #0d6efd; color: white; }
        .status-contacted { background-color: #ffc107; color: black; }
        .status-closed { background-color: #198754; color: white; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="col-md-9 main-content">
        <div class="header-bar">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Advertising Inquiries</h4>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            </div>
        </div>
        
        <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3><?php echo $total_count; ?></h3>
                            <p class="text-muted mb-0">Total Inquiries</p>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-inbox"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3><?php echo $new_count; ?></h3>
                            <p class="text-muted mb-0">New</p>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3><?php echo $contacted_count; ?></h3>
                            <p class="text-muted mb-0">Contacted</p>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3><?php echo $closed_count; ?></h3>
                            <p class="text-muted mb-0">Closed</p>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filter Tabs -->
        <div class="card mb-4">
            <div class="card-body">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $filter === 'all' ? 'active' : ''; ?>" href="?filter=all">All</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $filter === 'new' ? 'active' : ''; ?>" href="?filter=new">New</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $filter === 'contacted' ? 'active' : ''; ?>" href="?filter=contacted">Contacted</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $filter === 'closed' ? 'active' : ''; ?>" href="?filter=closed">Closed</a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Inquiries List -->
        <?php if (empty($inquiries)): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                <p class="text-muted mt-3">No inquiries found.</p>
            </div>
        </div>
        <?php else: ?>
        <?php foreach ($inquiries as $inquiry): ?>
        <div class="inquiry-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5><?php echo htmlspecialchars($inquiry['name']); ?></h5>
                    <p class="text-muted mb-1">
                        <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($inquiry['email']); ?>
                        <?php if ($inquiry['phone']): ?>
                            | <i class="bi bi-telephone"></i> <?php echo htmlspecialchars($inquiry['phone']); ?>
                        <?php endif; ?>
                    </p>
                    <?php if ($inquiry['company']): ?>
                        <p class="text-muted mb-1"><i class="bi bi-building"></i> <?php echo htmlspecialchars($inquiry['company']); ?></p>
                    <?php endif; ?>
                    <?php if ($inquiry['package']): ?>
                        <p class="mb-1"><strong>Package:</strong> <?php echo htmlspecialchars(ucfirst($inquiry['package'])); ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <span class="status-badge status-<?php echo htmlspecialchars($inquiry['status']); ?>">
                        <?php echo htmlspecialchars(ucfirst($inquiry['status'])); ?>
                    </span>
                </div>
            </div>
            
            <?php if ($inquiry['message']): ?>
            <div class="mb-3">
                <p><strong>Message:</strong></p>
                <p class="text-muted"><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></p>
            </div>
            <?php endif; ?>
            
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="bi bi-clock"></i> <?php echo date('M d, Y h:i A', strtotime($inquiry['created_at'])); ?>
                </small>
                <div>
                    <form method="POST" style="display: inline-block;" class="me-2">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?php echo $inquiry['id']; ?>">
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto; display: inline-block;">
                            <option value="new" <?php echo $inquiry['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                            <option value="contacted" <?php echo $inquiry['status'] === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                            <option value="closed" <?php echo $inquiry['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                        </select>
                    </form>
                    <a href="?action=delete&id=<?php echo $inquiry['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this inquiry?')">
                        <i class="bi bi-trash"></i> Delete
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
    </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

