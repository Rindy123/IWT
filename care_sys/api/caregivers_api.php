 <?php
// api/caregivers_api.php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

// Ensure admin is logged in
if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // List or single record
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM caregivers WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode($stmt->fetch());
    } else {
        $stmt = $pdo->query("SELECT * FROM caregivers ORDER BY created_at DESC");
        echo json_encode($stmt->fetchAll());
    }
    exit;
}

if ($method === 'POST') {
    // Create new caregiver
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $license = $_POST['license_number'] ?? '';
    $notes = $_POST['notes'] ?? '';

    if (empty($name)) {
        http_response_code(400);
        echo json_encode(['error' => 'Name is required']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO caregivers (name, phone, email, license_number, notes) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $phone, $email, $license, $notes]);
    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    exit;
}

if ($method === 'PUT') {
    // Update caregiver
    parse_str(file_get_contents("php://input"), $putVars);
    $id = $putVars['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing ID']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE caregivers 
        SET name=?, phone=?, email=?, license_number=?, notes=? 
        WHERE id=?");
    $stmt->execute([
        $putVars['name'], 
        $putVars['phone'], 
        $putVars['email'], 
        $putVars['license_number'], 
        $putVars['notes'], 
        $id
    ]);
    echo json_encode(['success' => true]);
    exit;
}

if ($method === 'DELETE') {
    // Delete caregiver
    parse_str(file_get_contents("php://input"), $delVars);
    $id = $delVars['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing ID']);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM caregivers WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

// Default fallback
http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
