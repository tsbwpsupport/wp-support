<?php
/**
 * WordPress Multi-Site Updater
 * Router principal da aplicação
 */

// Configurações de erro para desenvolvimento (desative em produção)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/data/error.log');

// Autoload simples
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/src/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Roteamento simples
$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Remove query string
$request = strtok($request, '?');

// Rotas da API
if (strpos($request, '/api/') === 0) {
    header('Content-Type: application/json');
    
    $route = str_replace('/api/', '', $request);
    
    switch ($route) {
        case 'sites':
            require_once __DIR__ . '/api/sites.php';
            break;
        case 'update':
            require_once __DIR__ . '/api/update.php';
            break;
        case 'update-all':
            require_once __DIR__ . '/api/update-all.php';
            break;
        case 'logs':
            require_once __DIR__ . '/api/logs.php';
            break;
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Endpoint não encontrado']);
    }
    exit;
}

// Dashboard web
if ($request === '/' || $request === '/index.php' || $request === '') {
    require_once __DIR__ . '/views/dashboard.php';
    exit;
}

// Assets estáticos
if (strpos($request, '/assets/') === 0) {
    $file = __DIR__ . $request;
    if (file_exists($file)) {
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon'
        ];
        
        if (isset($mimeTypes[$ext])) {
            header('Content-Type: ' . $mimeTypes[$ext]);
            readfile($file);
            exit;
        }
    }
    http_response_code(404);
    echo 'Arquivo não encontrado';
    exit;
}

http_response_code(404);
echo 'Página não encontrada';