<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$name = trim($input['name'] ?? ($_POST['name'] ?? ''));

if ($name === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Please enter your name!']);
    exit;
}

$safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

echo json_encode([
    'success' => true,
    'message' => "Hello, {$safeName}!"
]);