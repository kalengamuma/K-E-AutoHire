<?php
include 'config.php';
requireAdmin();

if (isset($_GET['id'])) {
    $vehicleId = $_GET['id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM vehicles WHERE id = ?");
        $stmt->execute([$vehicleId]);
        
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>