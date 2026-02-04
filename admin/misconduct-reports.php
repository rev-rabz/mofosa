<?php
require_once 'config.php';
requireLogin();

$pdo = getDB();

$message = '';
$message_type = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $id = $_POST['id'] ?? 0;
        $status = $_POST['status'] ?? 'pending';
        $admin_notes = $_POST['admin_notes'] ?? '';
        
        try {
            $stmt = $pdo->prepare("UPDATE misconduct_reports SET status = ?, admin_notes = ? WHERE id = ?");
            $stmt->execute([$status, $admin_notes, $id]);
            $message = 'Report status updated successfully!';
            $message_type = 'success';
        } catch (PDOException $e) {
            $message = 'Error updating report: ' . $e->getMessage();
            $message_type = 'error';
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = $_POST['id'] ?? 0;
        try {
            $pdo->prepare("DELETE FROM misconduct_reports WHERE id = ?")->execute([$id]);
            $message = 'Report deleted successfully!';
            $message_type = 'success';
        } catch (PDOException $e) {
            $message = 'Error deleting report: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}

// Get filter
$filter = $_GET['filter'] ?? 'all';
$where_clause = '';
if ($filter === 'pending') {
    $where_clause = "WHERE status = 'pending'";
} elseif ($filter === 'resolved') {
    $where_clause = "WHERE status = 'resolved'";
} elseif ($filter === 'investigating') {
    $where_clause = "WHERE status = 'investigating'";
}

// Get reports
$reports = $pdo->query("SELECT * FROM misconduct_reports $where_clause ORDER BY created_at DESC")->fetchAll();

// Get statistics
$total_reports = $pdo->query("SELECT COUNT(*) FROM misconduct_reports")->fetchColumn();
$pending_reports = $pdo->query("SELECT COUNT(*) FROM misconduct_reports WHERE status = 'pending'")->fetchColumn();
$resolved_reports = $pdo->query("SELECT COUNT(*) FROM misconduct_reports WHERE status = 'resolved'")->fetchColumn();
$investigating_reports = $pdo->query("SELECT COUNT(*) FROM misconduct_reports WHERE status = 'investigating'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Misconduct Reports - MOFOSA Admin</title>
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
        .card {
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: none;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="col-md-9 main-content">
        <div class="header-bar">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-shield-exclamation"></i> Misconduct Reports</h4>
                <a href="index.php" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
            </div>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <h5 class="text-muted mb-2">Total Reports</h5>
                    <h2 class="mb-0"><?php echo $total_reports; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h5 class="text-muted mb-2">Pending</h5>
                    <h2 class="mb-0 text-warning"><?php echo $pending_reports; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h5 class="text-muted mb-2">Investigating</h5>
                    <h2 class="mb-0 text-info"><?php echo $investigating_reports; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h5 class="text-muted mb-2">Resolved</h5>
                    <h2 class="mb-0 text-success"><?php echo $resolved_reports; ?></h2>
                </div>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="btn-group" role="group">
                    <a href="?filter=all" class="btn btn-<?php echo $filter === 'all' ? 'primary' : 'outline-primary'; ?>">All</a>
                    <a href="?filter=pending" class="btn btn-<?php echo $filter === 'pending' ? 'warning' : 'outline-warning'; ?>">Pending</a>
                    <a href="?filter=investigating" class="btn btn-<?php echo $filter === 'investigating' ? 'info' : 'outline-info'; ?>">Investigating</a>
                    <a href="?filter=resolved" class="btn btn-<?php echo $filter === 'resolved' ? 'success' : 'outline-success'; ?>">Resolved</a>
                </div>
            </div>
        </div>
        
        <!-- Reports List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Reports (<?php echo count($reports); ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (empty($reports)): ?>
                    <p class="text-muted text-center py-5">No reports found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Reporter</th>
                                    <th>Company</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reports as $report): ?>
                                    <tr>
                                        <td>
                                            #<?php echo $report['id']; ?>
                                            <?php if (!empty($report['image_path'])): ?>
                                                <i class="bi bi-image text-primary" title="Has evidence image"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($report['reporter_name']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($report['reporter_email']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($report['company_name']); ?></td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php 
                                                $type_labels = [
                                                    'scammer' => 'Scammer',
                                                    'crew_misconduct' => 'Crew Misconduct',
                                                    'other' => 'Other'
                                                ];
                                                echo $type_labels[$report['report_type']] ?? 'Other';
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo date('M d, Y', strtotime($report['created_at'])); ?><br>
                                            <small class="text-muted"><?php echo date('h:i A', strtotime($report['created_at'])); ?></small>
                                        </td>
                                        <td>
                                            <?php
                                            $status_colors = [
                                                'pending' => 'warning',
                                                'investigating' => 'info',
                                                'resolved' => 'success'
                                            ];
                                            $color = $status_colors[$report['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $color; ?>"><?php echo ucfirst($report['status']); ?></span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $report['id']; ?>">
                                                <i class="bi bi-eye"></i> View
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    <!-- View Modal -->
                                    <div class="modal fade" id="viewModal<?php echo $report['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Report #<?php echo $report['id']; ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form method="POST" action="">
                                                        <input type="hidden" name="id" value="<?php echo $report['id']; ?>">
                                                        <input type="hidden" name="action" value="update_status">
                                                        
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Reporter Name</strong></label>
                                                                <p><?php echo htmlspecialchars($report['reporter_name']); ?></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Email</strong></label>
                                                                <p><?php echo htmlspecialchars($report['reporter_email']); ?></p>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Phone</strong></label>
                                                                <p><?php echo htmlspecialchars($report['reporter_phone'] ?: 'N/A'); ?></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Company</strong></label>
                                                                <p><?php echo htmlspecialchars($report['company_name']); ?></p>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Incident Date</strong></label>
                                                                <p><?php echo $report['incident_date'] ? date('M d, Y', strtotime($report['incident_date'])) : 'N/A'; ?></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Location</strong></label>
                                                                <p><?php echo htmlspecialchars($report['incident_location'] ?: 'N/A'); ?></p>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label"><strong>Description</strong></label>
                                                            <div class="border p-3 rounded bg-light">
                                                                <?php echo nl2br(htmlspecialchars($report['description'])); ?>
                                                            </div>
                                                        </div>
                                                        
                                                        <?php if (!empty($report['image_path'])): ?>
                                                        <div class="mb-3">
                                                            <label class="form-label"><strong>Evidence Image</strong></label>
                                                            <div class="border p-3 rounded bg-light text-center">
                                                                <img src="<?php echo htmlspecialchars(getAssetUrl($report['image_path'])); ?>" alt="Evidence Image" class="img-fluid" style="max-height: 400px; border-radius: 8px; cursor: pointer;" onclick="window.open(this.src, '_blank')">
                                                                <div class="mt-2">
                                                                    <a href="<?php echo htmlspecialchars(getAssetUrl($report['image_path'])); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                        <i class="bi bi-arrows-fullscreen"></i> View Full Size
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                        
                                                        <div class="mb-3">
                                                            <label for="status<?php echo $report['id']; ?>" class="form-label"><strong>Status</strong></label>
                                                            <select class="form-select" id="status<?php echo $report['id']; ?>" name="status">
                                                                <option value="pending" <?php echo $report['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                                <option value="investigating" <?php echo $report['status'] === 'investigating' ? 'selected' : ''; ?>>Investigating</option>
                                                                <option value="resolved" <?php echo $report['status'] === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label for="admin_notes<?php echo $report['id']; ?>" class="form-label"><strong>Admin Notes</strong></label>
                                                            <textarea class="form-control" id="admin_notes<?php echo $report['id']; ?>" name="admin_notes" rows="3"><?php echo htmlspecialchars($report['admin_notes'] ?? ''); ?></textarea>
                                                        </div>
                                                        
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-primary">Update Status</button>
                                                            <button type="button" class="btn btn-danger" onclick="if(confirm('Are you sure you want to delete this report?')) { document.getElementById('deleteForm<?php echo $report['id']; ?>').submit(); }">
                                                                <i class="bi bi-trash"></i> Delete
                                                            </button>
                                                        </div>
                                                    </form>
                                                    
                                                    <form id="deleteForm<?php echo $report['id']; ?>" method="POST" style="display: none;">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $report['id']; ?>">
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

