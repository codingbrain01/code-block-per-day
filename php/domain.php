<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$rawDomain = trim($input['domain'] ?? ($_POST['domain'] ?? ''));

if ($rawDomain === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Enter a domain']);
    exit;
}

// Strip protocol or path if the user pastes a full URL
$host = parse_url($rawDomain, PHP_URL_HOST);
$domain = strtolower($host ?: $rawDomain);
$domain = preg_replace('/^www\./', '', $domain);
$domain = trim($domain, '/.');

$isValidDomain = (bool) preg_match(
    '/^(?!-)[a-z0-9-]{1,63}(?<!-)(\.(?!-)[a-z0-9-]{1,63}(?<!-))+$/i',
    $domain
);

if (!$isValidDomain || strlen($domain) > 253) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid domain']);
    exit;
}

$hasDns = checkdnsrr($domain, 'A') || checkdnsrr($domain, 'AAAA') || checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'NS');
$safeDomain = htmlspecialchars($domain, ENT_QUOTES, 'UTF-8');

echo json_encode([
    'success' => true,
    'domain' => $safeDomain,
    'registered' => $hasDns,
    'statusText' => $hasDns ? 'DNS Active (Taken)' : 'No DNS Found (Check Registrar)',
    'message' => $hasDns ? "{$safeDomain} resolves" : "{$safeDomain} (No DNS)"
]);