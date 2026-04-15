<?php
/**
 * API para atualização de site individual
 */

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/WordPressClient.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Método não permitido'
    ]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['site_id'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'site_id é obrigatório'
    ]);
    exit;
}

$db = Database::getInstance();
$site = $db->getSiteById($input['site_id']);

if (!$site) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'error' => 'Site não encontrado'
    ]);
    exit;
}

$type = $input['type'] ?? 'all';
$validTypes = ['all', 'core', 'plugins', 'themes'];

if (!in_array($type, $validTypes)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Tipo de atualização inválido. Use: ' . implode(', ', $validTypes)
    ]);
    exit;
}

$client = new WordPressClient(
    $site['url'],
    $site['username'],
    $site['app_password']
);

$results = [];
$overallSuccess = true;
$messages = [];

try {
    if ($type === 'all' || $type === 'core') {
        $result = $client->updateCore();
        $results['core'] = $result;
        if (!$result['success']) {
            $overallSuccess = false;
        }
        $messages[] = "Core: " . $result['message'];
    }
    
    if ($type === 'all' || $type === 'plugins') {
        $result = $client->updatePlugins();
        $results['plugins'] = $result;
        if (!$result['success']) {
            $overallSuccess = false;
        }
        $messages[] = "Plugins: " . $result['message'];
    }
    
    if ($type === 'all' || $type === 'themes') {
        $result = $client->updateThemes();
        $results['themes'] = $result;
        if (!$result['success']) {
            $overallSuccess = false;
        }
        $messages[] = "Themes: " . $result['message'];
    }
    
    // Registrar log
    $db->addLog([
        'site_id' => $site['id'],
        'site_name' => $site['name'],
        'site_url' => $site['url'],
        'action' => 'update',
        'type' => $type,
        'status' => $overallSuccess ? 'success' : 'partial',
        'message' => implode(' | ', $messages),
        'details' => $results
    ]);
    
    echo json_encode([
        'success' => $overallSuccess,
        'message' => implode(' | ', $messages),
        'details' => $results
    ]);
    
} catch (Exception $e) {
    // Registrar log de erro
    $db->addLog([
        'site_id' => $site['id'],
        'site_name' => $site['name'],
        'site_url' => $site['url'],
        'action' => 'update',
        'type' => $type,
        'status' => 'error',
        'message' => $e->getMessage(),
        'details' => []
    ]);
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Erro durante atualização: ' . $e->getMessage()
    ]);
}