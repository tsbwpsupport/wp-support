<?php
/**
 * Cliente da API REST do WordPress
 * Realiza chamadas usando App Password para autenticação
 */

class WordPressClient {
    private $url;
    private $username;
    private $appPassword;
    private $apiBase;
    
    public function __construct($url, $username, $appPassword) {
        $this->url = rtrim($url, '/');
        $this->username = $username;
        $this->appPassword = $appPassword;
        $this->apiBase = $this->url . '/wp-json';
    }
    
    /**
     * Fazer requisição HTTP autenticada
     */
    private function request($endpoint, $method = 'GET', $data = null) {
        $ch = curl_init();
        
        $url = $this->apiBase . $endpoint;
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, $this->username . ':' . $this->appPassword);
        
        $headers = [
            'Content-Type: application/json',
            'Accept: application/json'
        ];
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        } elseif ($method === 'PUT') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            if ($data !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        } elseif ($method === 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        }
        
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);
        
        if ($error) {
            throw new Exception("Erro na conexão: " . $error);
        }
        
        $body = json_decode($response, true);
        
        return [
            'code' => $httpCode,
            'body' => $body,
            'raw' => $response
        ];
    }
    
    /**
     * Testar conexão com o site
     */
    public function testConnection() {
        try {
            $response = $this->request('/wp/v2/users/me');
            
            if ($response['code'] === 200 && isset($response['body']['id'])) {
                return [
                    'success' => true,
                    'message' => 'Conexão bem-sucedida!',
                    'user' => $response['body']
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Falha na autenticação. Verifique as credenciais.'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Erro na conexão: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Obter informações do site
     */
    public function getSiteInfo() {
        $response = $this->request('');
        
        if ($response['code'] === 200) {
            return [
                'name' => $response['body']['name'] ?? '',
                'description' => $response['body']['description'] ?? '',
                'version' => $response['body']['version'] ?? ''
            ];
        }
        
        return null;
    }
    
    /**
     * Verificar updates disponíveis
     */
    public function checkUpdates() {
        $response = $this->request('/wp/v2/updates/check', 'POST');
        
        if ($response['code'] !== 200) {
            // Fallback: tentar endpoint alternativo
            $response = $this->request('/wp/v2/updates', 'GET');
        }
        
        return [
            'code' => $response['code'],
            'data' => $response['body']
        ];
    }
    
    /**
     * Atualizar WordPress Core
     */
    public function updateCore() {
        $response = $this->request('/wp/v2/updates/core', 'POST');
        return $this->processUpdateResponse($response, 'core');
    }
    
    /**
     * Atualizar Plugins
     */
    public function updatePlugins() {
        $response = $this->request('/wp/v2/updates/plugins', 'POST');
        return $this->processUpdateResponse($response, 'plugins');
    }
    
    /**
     * Atualizar Themes
     */
    public function updateThemes() {
        $response = $this->request('/wp/v2/updates/themes', 'POST');
        return $this->processUpdateResponse($response, 'themes');
    }
    
    /**
     * Processar resposta de atualização
     */
    private function processUpdateResponse($response, $type) {
        if ($response['code'] === 200) {
            return [
                'success' => true,
                'message' => ucfirst($type) . ' atualizado(s) com sucesso!',
                'details' => $response['body']
            ];
        }
        
        return [
            'success' => false,
            'message' => 'Falha ao atualizar ' . $type,
            'details' => $response['body']
        ];
    }
    
    /**
     * Obter lista de plugins
     */
    public function getPlugins() {
        $response = $this->request('/wp/v2/plugins');
        
        if ($response['code'] === 200) {
            return $response['body'];
        }
        
        return [];
    }
    
    /**
     * Obter lista de themes
     */
    public function getThemes() {
        $response = $this->request('/wp/v2/themes');
        
        if ($response['code'] === 200) {
            return $response['body'];
        }
        
        return [];
    }
    
    /**
     * Obter versão do WordPress
     */
    public function getVersion() {
        $info = $this->getSiteInfo();
        return $info['version'] ?? 'Desconhecida';
    }
}