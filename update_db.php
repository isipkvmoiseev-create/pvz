<?php
require_once 'db.php';

session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Недостаточно прав доступа сотрудника.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $table = isset($_POST['table']) ? trim($_POST['table']) : '';
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $field = isset($_POST['field']) ? trim($_POST['field']) : '';
    $value = isset($_POST['value']) ? trim($_POST['value']) : '';

   
    $allowed_tables = ['orders', 'clients', 'reviews'];
 
    $allowed_fields = ['item_name', 'brand', 'cell_number', 'arrival_date', 'status', 'name', 'email', 'text', 'stars', 'password'];

    if (!in_array($table, $allowed_tables) || !in_array($field, $allowed_fields)) {
        echo json_encode(['success' => false, 'error' => 'Попытка изменения запрещенного поля структуры таблицы.']);
        exit;
    }

    try {
     
        $stmt = $db->prepare("UPDATE {$table} SET {$field} = ? WHERE id = ?");
        $stmt->execute([$value, $id]);

        echo json_encode(['success' => true]);
        exit;
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => 'Ошибка выполнения SQL-запроса: ' . $e->getMessage()]);
        exit;
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Недопустимый метод вызова скрипта.']);
}