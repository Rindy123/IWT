<?php
// create_admin.php (run once)
require_once 'api/db.php';
$username = 'admin';
$password = 'Admin@123'; // change immediately
$hash = password_hash($password, PASSWORD_DEFAULT);
$full = 'System Admin';

$stmt = $pdo->prepare("INSERT INTO admins (username,password_hash,full_name,email) VALUES (?, ?, ? , ?)");
try {
    $stmt->execute([$username, $hash, $full, 'admin@caresys.local']);
    echo "Admin created\n";
} catch (Exception $e) {
    echo "Error: ".$e->getMessage();
}
