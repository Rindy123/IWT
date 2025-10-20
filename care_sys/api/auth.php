<?php
// api/auth.php
session_start();
header('Content-Type: application/json');

require_once __DIR__.'/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // login
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, username, password_hash, full_name FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        echo json_encode(['success' => true, 'name' => $admin['full_name']]);
        exit;
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        exit;
    }
} elseif ($method === 'GET') {
    // check session
    if (!empty($_SESSION['admin_id'])) {
        echo json_encode(['logged_in' => true, 'name' => $_SESSION['admin_name']]);
    } else {
        echo json_encode(['logged_in' => false]);
    }
} elseif ($method === 'DELETE') {
    // logout
    session_unset();
    session_destroy();
    echo json_encode(['logged_out' => true]);
}
