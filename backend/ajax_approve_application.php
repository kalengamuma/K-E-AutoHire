<?php
include 'config.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $app_id = $_GET['id'];
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("UPDATE driver_applications SET status = 'approved' WHERE id = ?");
        $stmt->execute([$app_id]);
        $stmt = $pdo->prepare("SELECT user_id FROM driver_applications WHERE id = ?");
        $stmt->execute([$app_id]);
        $application = $stmt->fetch();
        $stmt = $pdo->prepare("UPDATE users SET approved = TRUE, status = 'active' WHERE id = ?");
        $stmt->execute([$application['user_id']]);
        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Application approved successfully']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>