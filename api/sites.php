<?php
/**
 * API para gerenciamento de sites (CRUD)
 */

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/WordPressClient.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = Database::getInstance();

switch ($method) {
    case 'GET':
        // Listar todos os sites
        $sites = $db->getSites();
        
        // Adicionar status de conexão para cada site
        foreach ($sites as &$site) {
            $client = new WordPressClient(
                $site['url'],
                $site['username'],
                $site['app_password']
            );
            
            $test = $client->testConnection();
            $site['connected'] = $test['success'];
            $site['last_checked'] = date('Y-m-d H:i:s');
        }
        
        echo json_encode([
            'success' => true,
            'data' => $sites
        ]);
        break;
        
    case 'POST':
        // Adicionar novo site
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['url']) || !isset($input['username']) || !isset($input['app_password'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Campos obrigatórios: url, username, app_password'
            ]);
            break;
        }
        
        // Testar conexão antes de salvar
        $client = new WordPressClient(
            $input['url'],
            $input['username'],
            $input['app_password']
        );
        
        $test = $client->testConnection();
        
        if (!$test['success']) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Falha na conexão: ' . $test['message']
            ]);
            break;
        }
        
        $site = $db->addSite($input);
        
        // Remover senha da resposta
        unset($site['app_password']);
        
        echo json_encode([
            'success' => true,
            'data' => $site,
            'message' => 'Site adicionado com sucesso!'
        ]);
        break;
        
    case 'PUT':
        // Atualizar site existente
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'ID do site é obrigatório'
            ]);
            break;
        }
        
        $site = $db->getSiteById($input['id']);
        
        if (!$site) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Site não encontrado'
            ]);
            break;
        }
        
        // Se estiver atualizando credenciais, testar conexão
        if (isset($input['app_password']) || isset($input['username']) || isset($input['url'])) {
            $client = new WordPressClient(
                $input['url'] ?? $site['url'],
                $input['username'] ?? $site['username'],
                $input['app_password'] ?? $site['app_password']
            );
            
            $test = $client->testConnection();
            
            if (!$test['success']) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'error' => 'Falha na conexão: ' . $test['message']
                ]);
                break;
            }
        }
        
        $updated = $db->updateSite($input['id'], $input);
        
        if ($updated) {
            unset($updated['app_password']);
            echo json_encode([
                'success' => true,
                'data' => $updated,
                'message' => 'Site atualizado com sucesso!'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'Erro ao atualizar site'
            ]);
        }
        break;
        
    case 'DELETE':
        // Remover site
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'ID do site é obrigatório'
            ]);
            break;
        }
        
        if ($db->deleteSite($input['id'])) {
            echo json_encode([
                'success' => true,
                'message' => 'Site removido com sucesso!'
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Site não encontrado'
            ]);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'error' => 'Método não permitido'
        ]);
}