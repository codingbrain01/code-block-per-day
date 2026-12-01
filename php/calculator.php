<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$num1 = $input['num1'] ?? null;
$num2 = $input['num2'] ?? null;
$operator = $input['operator'] ?? '';

if (!is_numeric($num1) || !is_numeric($num2)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Please enter valid numbers.']);
    exit;
}

$a = (float) $num1;
$b = (float) $num2;
$result = 0;
$symbol = '';

switch ($operator) {
    case 'add':
        $result = $a + $b;
        $symbol = '+';
        break;
    case 'subtract':
        $result = $a - $b;
        $symbol = '−';
        break;
    case 'multiply':
        $result = $a * $b;
        $symbol = '×';
        break;
    case 'divide':
        if ($b == 0.0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Cannot divide by zero']);
            exit;
        }
        $result = $a / $b;
        $symbol = '÷';
        break;
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid operator']);
        exit;
}

// Round cleanly to avoid floating-point noise (e.g., 0.30000000000000004)
$formattedResult = round($result, 8);

echo json_encode([
    'success' => true,
    'expression' => "{$a} {$symbol} {$b}",
    'result' => $formattedResult
]);