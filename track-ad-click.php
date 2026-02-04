<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$config_path = __DIR__ . '/admin/config.php';
if (!file_exists($config_path)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Config not found']);
    exit;
}

require_once $config_path;
$pdo = getDB();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $ad_id = $input['ad_id'] ?? null;
    
    if ($ad_id) {
        try {
            $today = date('Y-m-d');
            $stmt = $pdo->prepare("UPDATE site_statistics SET ad_clicks = ad_clicks + 1 WHERE stat_date = ?");
            $stmt->execute([$today]);
            
            // If no record exists for today, create one
            if ($stmt->rowCount() == 0) {
                $stmt = $pdo->prepare("INSERT INTO site_statistics (stat_date, ad_clicks) VALUES (?, 1) ON DUPLICATE KEY UPDATE ad_clicks = ad_clicks + 1");
                $stmt->execute([$today]);
            }
            
            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid ad ID']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>

