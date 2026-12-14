<?php
header('Content-Type: application/json; charset=utf-8');

$dataDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

function sanitizeUsername($raw) {
    $clean = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string)$raw));
    return substr($clean, 0, 40);
}

function getUserFile($dataDir, $username) {
    return $dataDir . DIRECTORY_SEPARATOR . $username . '.json';
}

function readUserRecords($file) {
    if (!file_exists($file)) {
        return [];
    }
    $raw = file_get_contents($file);
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET' && $action === 'list') {
    $username = sanitizeUsername($_GET['username'] ?? '');
    if ($username === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Ingresa un username válido (letras, números, - o _).']);
        exit;
    }

    $records = readUserRecords(getUserFile($dataDir, $username));
    echo json_encode(['ok' => true, 'username' => $username, 'formulas' => $records]);
    exit;
}

if ($method === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true);
    if (!is_array($body)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'JSON inválido.']);
        exit;
    }

    $username = sanitizeUsername($body['username'] ?? '');
    if ($username === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Ingresa un username válido (letras, números, - o _).']);
        exit;
    }

    $file = getUserFile($dataDir, $username);
    $records = readUserRecords($file);

    if ($action === 'save') {
        $items = $body['items'] ?? null;
        if (!is_array($items) || count($items) === 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'La pizarra está vacía.']);
            exit;
        }

        $title = trim((string)($body['title'] ?? ''));
        if ($title === '') {
            $title = 'Fórmula ' . date('d/m H:i');
        }
        $title = mb_substr($title, 0, 80);

        $entry = [
            'id' => bin2hex(random_bytes(6)),
            'title' => $title,
            'bgIndex' => (int)($body['bgIndex'] ?? 0),
            'items' => $items,
            'savedAt' => date('c')
        ];

        array_unshift($records, $entry);
        $records = array_slice($records, 0, 50);

        file_put_contents($file, json_encode($records, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        echo json_encode(['ok' => true, 'entry' => $entry]);
        exit;
    }

    if ($action === 'delete') {
        $id = (string)($body['id'] ?? '');
        $filtered = array_values(array_filter($records, fn($r) => ($r['id'] ?? '') !== $id));
        file_put_contents($file, json_encode($filtered, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        echo json_encode(['ok' => true]);
        exit;
    }
}

http_response_code(404);
echo json_encode(['ok' => false, 'error' => 'Acción no encontrada.']);
