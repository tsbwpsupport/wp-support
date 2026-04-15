<?php
/**
 * API para atualização em massa de todos os sites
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
$type = $input['type'] ?? 'all';

$db = Database::getInstance();
$sites = $db->getSites();

if (empty($sites)) {
    echo json_encode([
        'success' => false,
        'error' => 'Nenhum site cadastrado'
    ]);
    exit;
}

$results = [];
$totalSites = count($sites);
$successCount = 0;
$errorCount = 0;

foreach ($sites as $site) {
    $client = new WordPressClient(
        $site['url'],
        $site['username'],
        $site['app_password']
    );
    
    $siteResult = [
        'id' => $site['id'],
        'name' => $site['name'],
        'url' => $site['url'],
        'success' => false,
        'message' => '',
        'details' => []
    ];
    
    try {
        $messages = [];
        $siteSuccess = true;
        $details = [];
        
        if ($type === 'all' || $type === 'core') {
            $result = $client->updateCore();
            $details['core'] = $result;
            if (!$result['success']) {
                $siteSuccess = false;
            }
            $messages[] = "Core: " . $result['message'];
        }
        
        if ($type === 'all' || $type === 'plugins') {
            $result = $client->updatePlugins();
            $details['plugins'] = $result;
            if (!$result['success']) {
                $siteSuccess = false;
            }
            $messages[] = "Plugins: " . $result['message'];
        }
        
        if ($type === 'all' || $type === 'themes') {
            $result = $client->updateThemes();
            $details['themes'] = $result;
            if (!$result['success']) {
                $siteSuccess = false;
            }
            $messages[] = "Themes: " . $result['message'];
        }
        
        $siteResult['success'] = $siteSuccess;
        $siteResult['message'] = implode(' | ', $messages);
        $siteResult['details'] = $details;
        
        if ($siteSuccess) {
            $successCount++;
        } else {
            $errorCount++;
        }
        
        // Registrar log
        $db->addLog([
            'site_id' => $site['id'],
            'site_name' => $site['name'],
            'site_url' => $site['url'],
            'action' => 'update_all',
            'type' => $type,
            'status' => $siteSuccess ? 'success' : 'partial',
            'message' => implode(' | ', $messages),
            'details' => $details
        ]);
        
    } catch (Exception $e) {
        $siteResult['success'] = false;
        $siteResult['message'] = 'Erro: ' . $e->getMessage();
        $errorCount++;
        
        // Registrar log de erro
        $db->addLog([
            'site_id' => $site['id'],
            'site_name' => $site['name'],
            'site_url' => $site['url'],
            'action' => 'update_all',
            'type' => $type,
            'status' => 'error',
            'message' => $e->getMessage(),
            'details' => []
        ]);
    }
    
    $results[] = $siteResult;
}

echo json_encode([
    'success' => true,
    'summary' => [
        'total' => $totalSites,
        'success' => $successCount,
        'errors' => $errorCount
    ],
    'results' => $results
]);