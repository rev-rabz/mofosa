<?php
require_once 'config.php';

// Set CORS headers to allow cross-origin requests from main domain
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://mofosa.co.ke');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $pdo = getDB();
    
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $organization = trim($_POST['organization'] ?? '');
    $support_type = trim($_POST['support_type'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($support_type) || empty($message)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }
    
    // Insert inquiry into database
    $stmt = $pdo->prepare("INSERT INTO community_support_requests (name, email, phone, organization, support_type, message, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$name, $email, $phone, $organization, $support_type, $message]);
    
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
    
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your request! We will review it and get back to you soon.'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred. Please try again later.'
    ]);
}
?>

