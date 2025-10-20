<?php
// api/appointments_api.php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

// ---- (1) Optional: comment during testing ----
// if (empty($_SESSION['admin_id'])) {
//     http_response_code(401);
//     echo json_encode(['error' => 'Unauthorized']);
//     exit;
// }

$method = $_SERVER['REQUEST_METHOD'];

// ---- (2) GET ----
if ($method === 'GET') {
    // Single appointment
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare('SELECT * FROM appointments WHERE id = ?');
        $stmt->execute([$_GET['id']]);
        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        exit;
    }

    // Fetch all appointments
    $stmt = $pdo->query("SELECT a.*, 
                                e.first_name AS elder_first_name, 
                                e.last_name AS elder_last_name,
                                c.name AS caregiver_name
                         FROM appointments a
                         LEFT JOIN elders e ON a.elder_id = e.id
                         LEFT JOIN caregivers c ON a.caregiver_id = c.id
                         ORDER BY a.appointment_datetime DESC");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($data);
    exit;
}

// ---- (3) POST (Create) ----
if ($method === 'POST') {
    $elder_id = $_POST['elder_id'] ?? null;
    $caregiver_id = $_POST['caregiver_id'] ?? null;
    $datetime = $_POST['appointment_datetime'] ?? null;
    $status = $_POST['status'] ?? 'Scheduled';
    $notes = $_POST['notes'] ?? '';

    if (!$elder_id || !$caregiver_id || !$datetime) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO appointments (elder_id, caregiver_id, appointment_datetime, status, notes)
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$elder_id, $caregiver_id, $datetime, $status, $notes]);

    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    exit;
}

// ---- (4) PUT (Update) ----
if ($method === 'PUT') {
    parse_str(file_get_contents("php://input"), $putVars);
    $id = $putVars['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing ID']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE appointments 
                           SET elder_id=?, caregiver_id=?, appointment_datetime=?, status=?, notes=? 
                           WHERE id=?");
    $stmt->execute([
        $putVars['elder_id'],
        $putVars['caregiver_id'],
        $putVars['appointment_datetime'],
        $putVars['status'],
        $putVars['notes'],
        $id
    ]);

    echo json_encode(['success' => true]);
    exit;
}

// ---- (5) DELETE ----
if ($method === 'DELETE') {
    parse_str(file_get_contents("php://input"), $delVars);
    $id = $delVars['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing ID']);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id=?");
    $stmt->execute([$id]);

    echo json_encode(['success' => true]);
    exit;
}

// ---- (6) Default ----
http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;
