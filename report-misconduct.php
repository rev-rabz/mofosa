<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$config_path = __DIR__ . '/admin/config.php';
if (!file_exists($config_path)) {
    die('Error: Database configuration file not found.');
}

require_once $config_path;
$pdo = getDB();

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $reporter_name = $_POST['reporter_name'] ?? '';
        $reporter_email = $_POST['reporter_email'] ?? '';
        $reporter_phone = $_POST['reporter_phone'] ?? '';
        $company_name = $_POST['company_name'] ?? '';
        $incident_date = $_POST['incident_date'] ?? null;
        $incident_location = $_POST['incident_location'] ?? '';
        $report_type = $_POST['report_type'] ?? 'other';
        $description = $_POST['description'] ?? '';
        
        if (empty($reporter_name) || empty($reporter_email) || empty($company_name) || empty($description)) {
            throw new Exception('Please fill in all required fields.');
        }
        
        if (!filter_var($reporter_email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Please enter a valid email address.');
        }
        
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['evidence_image']) && $_FILES['evidence_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['evidence_image'];
            
            // Validate file type
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            if (!in_array($ext, $allowed_extensions)) {
                throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed_extensions));
            }
            
            // Validate file size (max 5MB)
            if ($file['size'] > 5 * 1024 * 1024) {
                throw new Exception('Image file size exceeds 5MB limit');
            }
            
            // Ensure directory exists
            if (!defined('REPORTS_DIR')) {
                $reports_dir = __DIR__ . '/assets/images/reports/';
            } else {
                $reports_dir = REPORTS_DIR;
            }
            
            if (!file_exists($reports_dir)) {
                if (!mkdir($reports_dir, 0755, true)) {
                    throw new Exception('Failed to create reports directory');
                }
            }
            
            if (!is_writable($reports_dir)) {
                throw new Exception('Reports directory is not writable');
            }
            
            // Generate unique filename
            $filename = 'report_' . time() . '_' . uniqid() . '.' . $ext;
            $target = $reports_dir . $filename;
            
            if (!move_uploaded_file($file['tmp_name'], $target)) {
                throw new Exception('Failed to upload image. Please check directory permissions.');
            }
            
            $image_path = 'assets/images/reports/' . $filename;
        } elseif (isset($_FILES['evidence_image']) && $_FILES['evidence_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
            ];
            $error_msg = $upload_errors[$_FILES['evidence_image']['error']] ?? 'Unknown upload error';
            throw new Exception('Image upload error: ' . $error_msg);
        }
        
        $stmt = $pdo->prepare("INSERT INTO misconduct_reports (reporter_name, reporter_email, reporter_phone, company_name, incident_date, incident_location, report_type, description, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$reporter_name, $reporter_email, $reporter_phone, $company_name, $incident_date ?: null, $incident_location, $report_type, $description, $image_path]);
        
        // Track form submission
        try {
            $today = date('Y-m-d');
            $stmt = $pdo->prepare("UPDATE site_statistics SET form_submissions = form_submissions + 1 WHERE stat_date = ?");
            $stmt->execute([$today]);
            if ($stmt->rowCount() == 0) {
                $stmt = $pdo->prepare("INSERT INTO site_statistics (stat_date, form_submissions) VALUES (?, 1) ON DUPLICATE KEY UPDATE form_submissions = form_submissions + 1");
                $stmt->execute([$today]);
            }
        } catch (PDOException $e) {
            // Silently fail
        }
        
        $message = 'Your report has been submitted successfully. We will review it and take appropriate action.';
        $message_type = 'success';
        
        // Clear form
        $_POST = [];
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = 'error';
    }
}

// Get active bus companies for dropdown
$bus_companies = $pdo->query("SELECT DISTINCT name FROM bus_companies WHERE is_active = 1 ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Scammer or Crew Misconduct - MOFOSA</title>
    <link rel="icon" type="image/png" href="assets/images/MOFOSA-removebg-preview.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="container py-5">
        <!-- Navigation -->
        <nav class="main-nav mb-4">
            <div class="nav-container">
                <a href="index.php" class="nav-link">Home</a>
                <a href="about.php" class="nav-link">About Us</a>
                <a href="services.php" class="nav-link">Services</a>
                <a href="gallery.php" class="nav-link">Gallery</a>
                <a href="advertising.php" class="nav-link">Advertising</a>
                <a href="blog.php" class="nav-link">Blog & Newsletter</a>
                <a href="report-misconduct.php" class="nav-link active">Report Issue</a>
            </div>
        </nav>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg" style="border-radius: 15px; border: none;">
                    <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%); color: white; border-radius: 15px 15px 0 0;">
                        <h2 class="mb-0"><i class="bi bi-shield-exclamation"></i> Report Scammer or Crew Misconduct</h2>
                        <p class="mb-0 mt-2">Help us maintain a safe and trustworthy bus booking environment</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="reporter_name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="reporter_name" name="reporter_name" required value="<?php echo htmlspecialchars($_POST['reporter_name'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="reporter_email" class="form-label">Your Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="reporter_email" name="reporter_email" required value="<?php echo htmlspecialchars($_POST['reporter_email'] ?? ''); ?>">
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="reporter_phone" class="form-label">Your Phone</label>
                                    <input type="tel" class="form-control" id="reporter_phone" name="reporter_phone" value="<?php echo htmlspecialchars($_POST['reporter_phone'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="company_name" name="company_name" list="companies" required value="<?php echo htmlspecialchars($_POST['company_name'] ?? ''); ?>">
                                    <datalist id="companies">
                                        <?php foreach ($bus_companies as $company): ?>
                                            <option value="<?php echo htmlspecialchars($company); ?>">
                                        <?php endforeach; ?>
                                    </datalist>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="incident_date" class="form-label">Incident Date</label>
                                    <input type="date" class="form-control" id="incident_date" name="incident_date" value="<?php echo htmlspecialchars($_POST['incident_date'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="incident_location" class="form-label">Incident Location</label>
                                    <input type="text" class="form-control" id="incident_location" name="incident_location" placeholder="e.g., Nairobi Bus Station" value="<?php echo htmlspecialchars($_POST['incident_location'] ?? ''); ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="report_type" class="form-label">Report Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="report_type" name="report_type" required>
                                    <option value="scammer" <?php echo (($_POST['report_type'] ?? '') === 'scammer') ? 'selected' : ''; ?>>Scammer</option>
                                    <option value="crew_misconduct" <?php echo (($_POST['report_type'] ?? '') === 'crew_misconduct') ? 'selected' : ''; ?>>Crew Misconduct</option>
                                    <option value="other" <?php echo (($_POST['report_type'] ?? '') === 'other' || empty($_POST['report_type'])) ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="description" name="description" rows="6" required placeholder="Please provide a detailed description of the incident..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="evidence_image" class="form-label">Evidence Image (Optional)</label>
                                <input type="file" class="form-control" id="evidence_image" name="evidence_image" accept="image/*">
                                <small class="text-muted">Upload an image as evidence (Max 5MB, formats: JPG, PNG, GIF, WEBP)</small>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%); border: none;">
                                    <i class="bi bi-send"></i> Submit Report
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

