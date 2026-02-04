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
            $question = $_POST['question'] ?? '';
            $answer = $_POST['answer'] ?? '';
            $display_order = isset($_POST['display_order']) ? (int)$_POST['display_order'] : 0;
            
            if (empty($question) || empty($answer)) {
                throw new Exception('Question and answer are required');
            }
            
            $stmt = $pdo->prepare("INSERT INTO faqs (question, answer, display_order) VALUES (?, ?, ?)");
            $stmt->execute([$question, $answer, $display_order]);
            $message = 'FAQ added successfully!';
            $message_type = 'success';
        } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
            $id = $_POST['id'] ?? 0;
            $question = $_POST['question'] ?? '';
            $answer = $_POST['answer'] ?? '';
            $display_order = isset($_POST['display_order']) ? (int)$_POST['display_order'] : 0;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            if (empty($question) || empty($answer)) {
                throw new Exception('Question and answer are required');
            }
            
            $stmt = $pdo->prepare("UPDATE faqs SET question = ?, answer = ?, display_order = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$question, $answer, $display_order, $is_active, $id]);
            $message = 'FAQ updated successfully!';
            $message_type = 'success';
        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $id = $_POST['id'] ?? 0;
            $stmt = $pdo->prepare("DELETE FROM faqs WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'FAQ deleted successfully!';
            $message_type = 'success';
        }
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $message_type = 'danger';
    }
}

// Get edit ID
$edit_id = $_GET['edit'] ?? null;
$edit_faq = null;
if ($edit_id) {
    $stmt = $pdo->prepare("SELECT * FROM faqs WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_faq = $stmt->fetch();
}

// Get all FAQs
$faqs = $pdo->query("SELECT * FROM faqs ORDER BY display_order, id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage FAQs - MOFOSA Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            padding: 20px;
            color: white;
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.2);
        }
        .main-content {
            padding: 30px;
        }
        .header-bar {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #DAA520 0%, #B8860B 100%);
        }
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        .badge {
            padding: 6px 12px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="col-md-9 main-content">
        <div class="header-bar">
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-question-circle"></i> Manage FAQs</h2>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-plus-circle"></i> <?php echo $edit_faq ? 'Edit FAQ' : 'Add New FAQ'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="<?php echo $edit_faq ? 'edit' : 'add'; ?>">
                            <?php if ($edit_faq): ?>
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($edit_faq['id']); ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="question" class="form-label">Question <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="question" name="question" rows="2" required><?php echo $edit_faq ? htmlspecialchars($edit_faq['question']) : ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="answer" class="form-label">Answer <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="answer" name="answer" rows="4" required><?php echo $edit_faq ? htmlspecialchars($edit_faq['answer']) : ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="display_order" class="form-label">Display Order</label>
                                <input type="number" class="form-control" id="display_order" name="display_order" value="<?php echo $edit_faq ? htmlspecialchars($edit_faq['display_order']) : '0'; ?>" min="0">
                                <small class="text-muted">Lower numbers appear first</small>
                            </div>
                            
                            <?php if ($edit_faq): ?>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" <?php echo $edit_faq['is_active'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            <?php endif; ?>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-circle"></i> <?php echo $edit_faq ? 'Update FAQ' : 'Add FAQ'; ?>
                            </button>
                            
                            <?php if ($edit_faq): ?>
                                <a href="faqs.php" class="btn btn-secondary w-100 mt-2">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-list-ul"></i> All FAQs (<?php echo count($faqs); ?>)
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($faqs)): ?>
                            <p class="text-muted text-center py-4">No FAQs added yet. Add your first FAQ using the form on the left.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order</th>
                                            <th>Question</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($faqs as $faq): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($faq['display_order']); ?></td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars(substr($faq['question'], 0, 60)); ?><?php echo strlen($faq['question']) > 60 ? '...' : ''; ?></strong>
                                                </td>
                                                <td>
                                                    <?php if ($faq['is_active']): ?>
                                                        <span class="badge bg-success">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="?edit=<?php echo $faq['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this FAQ?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $faq['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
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

