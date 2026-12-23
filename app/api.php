<?php
header('Content-Type: application/json');
try {
    $pdo = new PDO('mysql:host=db;dbname=lab_db;charset=utf8mb4', 'lab_user', 'lab_password');
    $version = $pdo->query('SELECT VERSION()')->fetchColumn();
    echo json_encode(['status' => 'ok', 'mariadb_version' => $version]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

