<?php
require_once __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['code' => 405, 'message' => 'Method not allowed.']);
    exit;
}

$input = getJsonInput();
$email = trim($input['email'] ?? $input['identity'] ?? '');
$password = trim($input['password'] ?? '');

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['code' => 400, 'message' => 'Email and password are required.']);
    exit;
}

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        http_response_code(400);
        echo json_encode([
            'code' => 400,
            'message' => 'Failed to authenticate. Invalid email or password.',
            'data' => []
        ]);
        exit;
    }

    // Generate token valid for 7 days
    $payload = [
        'id' => $user['id'],
        'email' => $user['email'],
        'role' => $user['role'],
        'exp' => time() + (7 * 24 * 3600)
    ];
    $token = createAuthToken($payload);

    $record = [
        'id' => $user['id'],
        'email' => $user['email'],
        'role' => $user['role'],
        'name' => $user['name'] ?? 'Admin',
        'created' => $user['created_at'],
        'updated' => $user['updated_at']
    ];

    echo json_encode([
        'token' => $token,
        'record' => $record
    ]);

} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode(['code' => 500, 'message' => 'Authentication error: ' . $e->getMessage()]);
}

