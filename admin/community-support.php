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
            $stmt = $pdo->prepare("UPDATE community_support_requests SET status = ?, admin_notes = ? WHERE id = ?");
            $stmt->execute([$status, $admin_notes, $id]);
            $message = 'Request status updated successfully!';
            $message_type = 'success';
        } catch (PDOException $e) {
            $message = 'Error updating request: ' . $e->getMessage();
            $message_type = 'danger';
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = $_POST['id'] ?? 0;
        try {
            $pdo->prepare("DELETE FROM community_support_requests WHERE id = ?")->execute([$id]);
            $message = 'Request deleted successfully!';
            $message_type = 'success';
        } catch (PDOException $e) {
            $message = 'Error deleting request: ' . $e->getMessage();
            $message_type = 'danger';
        }
    }
}

// Get filter
$filter = $_GET['filter'] ?? 'all';
$where_clause = '';
if ($filter === 'pending') {
    $where_clause = "WHERE status = 'pending'";
} elseif ($filter === 'reviewed') {
    $where_clause = "WHERE status = 'reviewed'";
} elseif ($filter === 'approved') {
    $where_clause = "WHERE status = 'approved'";
} elseif ($filter === 'rejected') {
    $where_clause = "WHERE status = 'rejected'";
}

// Get requests
$requests = $pdo->query("SELECT * FROM community_support_requests $where_clause ORDER BY created_at DESC")->fetchAll();

// Get statistics
$total_requests = $pdo->query("SELECT COUNT(*) FROM community_support_requests")->fetchColumn();
$pending_requests = $pdo->query("SELECT COUNT(*) FROM community_support_requests WHERE status = 'pending'")->fetchColumn();
$reviewed_requests = $pdo->query("SELECT COUNT(*) FROM community_support_requests WHERE status = 'reviewed'")->fetchColumn();
$approved_requests = $pdo->query("SELECT COUNT(*) FROM community_support_requests WHERE status = 'approved'")->fetchColumn();
$rejected_requests = $pdo->query("SELECT COUNT(*) FROM community_support_requests WHERE status = 'rejected'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Support Requests - MOFOSA Admin</title>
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
            border-radius: 10px;
        }
        .card-body {
            padding: 20px;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            text-align: center;
        }
        .stat-card h5 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .stat-card h3 {
            color: #333;
            font-weight: 700;
            margin: 0;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
        .status-pending { 
            background: #ffc107; 
            color: #000; 
        }
        .status-reviewed { 
            background: #17a2b8; 
            color: #fff; 
        }
        .status-approved { 
            background: #28a745; 
            color: #fff; 
        }
        .status-rejected { 
            background: #dc3545; 
            color: #fff; 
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
        .nav-tabs {
            border-bottom: 2px solid #dee2e6;
        }
        .nav-tabs .nav-link {
            color: #666;
            border: none;
            border-bottom: 3px solid transparent;
            padding: 10px 20px;
        }
        .nav-tabs .nav-link:hover {
            border-color: transparent;
            color: #B8860B;
        }
        .nav-tabs .nav-link.active {
            color: #B8860B;
            border-bottom-color: #B8860B;
            background: transparent;
        }
        .modal-header {
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            color: white;
            border-bottom: none;
        }
        .modal-header .btn-close {
            filter: invert(1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #DAA520 0%, #B8860B 100%);
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="col-md-9 main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-heart"></i> Community Support Requests</h2>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <h5>Total Requests</h5>
                    <h3><?php echo $total_requests; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left: 4px solid #ffc107;">
                    <h5>Pending</h5>
                    <h3 style="color: #ffc107;"><?php echo $pending_requests; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left: 4px solid #17a2b8;">
                    <h5>Reviewed</h5>
                    <h3 style="color: #17a2b8;"><?php echo $reviewed_requests; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left: 4px solid #28a745;">
                    <h5>Approved</h5>
                    <h3 style="color: #28a745;"><?php echo $approved_requests; ?></h3>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'all' ? 'active' : ''; ?>" href="?filter=all">All</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'pending' ? 'active' : ''; ?>" href="?filter=pending">
                    Pending <span class="badge bg-warning"><?php echo $pending_requests; ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'reviewed' ? 'active' : ''; ?>" href="?filter=reviewed">Reviewed</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'approved' ? 'active' : ''; ?>" href="?filter=approved">Approved</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'rejected' ? 'active' : ''; ?>" href="?filter=rejected">Rejected</a>
            </li>
        </ul>

        <!-- Requests List -->
        <div class="card">
            <div class="card-body">
                <?php if (empty($requests)): ?>
                    <p class="text-muted text-center py-5">No requests found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Organization</th>
                                    <th>Support Type</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $request): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($request['created_at'])); ?></td>
                                        <td><?php echo htmlspecialchars($request['name']); ?></td>
                                        <td><?php echo htmlspecialchars($request['email']); ?></td>
                                        <td><?php echo htmlspecialchars($request['phone'] ?: 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($request['organization'] ?: 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $request['support_type']))); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $request['status']; ?>">
                                                <?php echo ucfirst($request['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $request['id']; ?>">
                                                <i class="bi bi-eye"></i> View
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- View Modal -->
                                    <div class="modal fade" id="viewModal<?php echo $request['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Request Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <strong>Name:</strong><br>
                                                            <?php echo htmlspecialchars($request['name']); ?>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <strong>Email:</strong><br>
                                                            <a href="mailto:<?php echo htmlspecialchars($request['email']); ?>">
                                                                <?php echo htmlspecialchars($request['email']); ?>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <strong>Phone:</strong><br>
                                                            <?php echo htmlspecialchars($request['phone'] ?: 'N/A'); ?>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <strong>Organization:</strong><br>
                                                            <?php echo htmlspecialchars($request['organization'] ?: 'N/A'); ?>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong>Support Type:</strong><br>
                                                        <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $request['support_type']))); ?>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong>Message:</strong><br>
                                                        <p><?php echo nl2br(htmlspecialchars($request['message'])); ?></p>
                                                    </div>
                                                    <?php if ($request['admin_notes']): ?>
                                                        <div class="mb-3">
                                                            <strong>Admin Notes:</strong><br>
                                                            <p class="text-muted"><?php echo nl2br(htmlspecialchars($request['admin_notes'])); ?></p>
                                                        </div>
                                                    <?php endif; ?>
                                                    <form method="POST" class="mt-4">
                                                        <input type="hidden" name="action" value="update_status">
                                                        <input type="hidden" name="id" value="<?php echo $request['id']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label">Status</label>
                                                            <select class="form-select" name="status">
                                                                <option value="pending" <?php echo $request['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                                <option value="reviewed" <?php echo $request['status'] === 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                                                                <option value="approved" <?php echo $request['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                                                <option value="rejected" <?php echo $request['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Admin Notes</label>
                                                            <textarea class="form-control" name="admin_notes" rows="3"><?php echo htmlspecialchars($request['admin_notes'] ?? ''); ?></textarea>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-primary">Update Status</button>
                                                            <button type="submit" name="action" value="delete" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this request?');">Delete</button>
                                                        </div>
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
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

