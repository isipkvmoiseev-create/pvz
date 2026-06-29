<?php
session_start();
require_once 'db.php';


if (!isset($_SESSION['client_id']) || !isset($_SESSION['is_admin_authenticated'])) {
    echo json_encode(['success' => false, 'error' => 'Нет прав доступа']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = intval($_POST['id']);
    $field   = $_POST['field'];
    $value   = trim($_POST['value']);

   
    $allowedFields = ['item_name', 'brand', 'cell_number', 'arrival_date', 'status'];

    if (!in_array($field, $allowedFields)) {
        echo json_encode(['success' => false, 'error' => 'Недопустимое поле']);
        exit;
    }

    try {
        $stmt = $db->prepare("UPDATE orders SET $field = ? WHERE id = ?");
        $stmt->execute([$value, $orderId]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>