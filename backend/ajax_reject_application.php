<?php
include 'config.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $app_id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("UPDATE driver_applications SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$app_id]);
        echo json_encode(['success' => true, 'message' => 'Application rejected successfully']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>