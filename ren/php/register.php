<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


header('Content-Type: application/json');

const DEBUG = true;

// include your Aiven PDO connection
require __DIR__ . '/conf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Method not allowed']);
    exit;
}

$email = trim($_POST['email'] ?? '');
$pwd   = $_POST['password'] ?? '';

// Basic validation
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status'=>'error','message'=>'Invalid email']);
    exit;
}

if (!$pwd || strlen($pwd) < 3) {
    echo json_encode(['status'=>'error','message'=>'Password too short']);
    exit;
}

try {
    // Check if email exists
    $stmt = $pdo->prepare("SELECT 1 FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['status'=>'error','message'=>'Email already exists']);
        exit;
    }

    // Hash password
    $hash = password_hash($pwd, PASSWORD_DEFAULT);

    // Insert user
    $ins = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $ins->execute([$email, $hash]);

    echo json_encode(['status'=>'ok','message'=>'Registered successfully']);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status'=>'error',
        'message' => DEBUG ? $e->getMessage() : 'Server error!'
    ]);
}
