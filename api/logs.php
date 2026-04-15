<?php
/**
 * API para visualização de logs
 */

require_once __DIR__ . '/../src/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Método não permitido'
    ]);
    exit;
}

$db = Database::getInstance();

$siteId = isset($_GET['site_id']) ? (int)$_GET['site_id'] : null;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 100;

$logs = $db->getLogs($siteId, $limit);

echo json_encode([
    'success' => true,
    'data' => $logs,
    'count' => count($logs)
]);