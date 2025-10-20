 <?php
// api/elders_api.php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

// ---- (1) Optional: Disable this during local testing ----
// Protect API endpoints
// if (empty($_SESSION['admin_id'])) {
//     http_response_code(401);
//     echo json_encode(['error' => 'Unauthorized']);
//     exit;
// }

$method = $_SERVER['REQUEST_METHOD'];

// ---- (2) GET (Fetch) ----
if ($method === 'GET') {
    // Fetch a single elder by ID
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare('SELECT * FROM elders WHERE id = ?');
        $stmt->execute([$_GET['id']]);
        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        exit;
    }

    // Fetch all elders (for dashboard or listing)
    $stmt = $pdo->query('SELECT * FROM elders ORDER BY created_at DESC');
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($data);
    exit;
}

// ---- (3) POST (Create new Elder) ----
if ($method === 'POST') {
    $first = $_POST['first_name'] ?? '';
    $last = $_POST['last_name'] ?? '';
    $dob = $_POST['dob'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $address = $_POST['address'] ?? '';
    $phone = $_POST['contact_phone'] ?? '';
    $notes = $_POST['medical_notes'] ?? '';
    $photoPath = null;

    // handle image upload
   if (!empty($_FILES['photo']['name'])) {
    $uploadDir = realpath(__DIR__ . '/../public/uploads');
    
    // If uploads folder doesn't exist, create it
    if (!$uploadDir) {
        $uploadDir = __DIR__ . '/../public/uploads';
        mkdir($uploadDir, 0777, true);
    }

    $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_\.-]/', '_', $_FILES['photo']['name']);
    $targetFile = $uploadDir . DIRECTORY_SEPARATOR . $filename;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
        // This path will be stored in DB (for browser use)
        $photoPath = 'uploads/' . $filename;
    }
}


    $stmt = $pdo->prepare("INSERT INTO elders (first_name, last_name, dob, gender, address, contact_phone, medical_notes, photo) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$first, $last, $dob, $gender, $address, $phone, $notes, $photoPath]);

    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    exit;
}

// ---- (4) PUT (Update existing Elder) ----
if ($method === 'PUT') {
    parse_str(file_get_contents("php://input"), $putVars);
    $id = $putVars['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing ID']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE elders 
        SET first_name=?, last_name=?, dob=?, gender=?, address=?, contact_phone=?, medical_notes=? 
        WHERE id=?");
    $stmt->execute([
        $putVars['first_name'],
        $putVars['last_name'],
        $putVars['dob'],
        $putVars['gender'],
        $putVars['address'],
        $putVars['contact_phone'],
        $putVars['medical_notes'],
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

    $stmt = $pdo->prepare("DELETE FROM elders WHERE id=?");
    $stmt->execute([$id]);

    echo json_encode(['success' => true]);
    exit;
}

// ---- (6) Default (Invalid request) ----
http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;
