<?php
/**
 * Classe de gerenciamento de dados usando arquivos JSON
 * Substitui o SQLite para eliminar dependências de extensões
 */

class Database {
    private static $instance = null;
    private $dataDir;
    private $sitesFile;
    private $logsFile;
    
    private function __construct() {
        $this->dataDir = __DIR__ . '/../data';
        $this->sitesFile = $this->dataDir . '/sites.json';
        $this->logsFile = $this->dataDir . '/logs.json';
        
        // Criar diretório se não existir
        if (!is_dir($this->dataDir)) {
            mkdir($this->dataDir, 0755, true);
        }
        
        // Inicializar arquivos se não existirem
        if (!file_exists($this->sitesFile)) {
            file_put_contents($this->sitesFile, json_encode([]));
        }
        if (!file_exists($this->logsFile)) {
            file_put_contents($this->logsFile, json_encode([]));
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Ler dados de um arquivo JSON
     */
    private function readFile($file) {
        if (!file_exists($file)) {
            return [];
        }
        
        $content = file_get_contents($file);
        $data = json_decode($content, true);
        
        return is_array($data) ? $data : [];
    }
    
    /**
     * Escrever dados em um arquivo JSON
     */
    private function writeFile($file, $data) {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return file_put_contents($file, $json);
    }
    
    /**
     * Obter todos os sites
     */
    public function getSites() {
        return $this->readFile($this->sitesFile);
    }
    
    /**
     * Obter um site por ID
     */
    public function getSiteById($id) {
        $sites = $this->getSites();
        foreach ($sites as $site) {
            if ($site['id'] == $id) {
                return $site;
            }
        }
        return null;
    }
    
    /**
     * Adicionar novo site
     */
    public function addSite($data) {
        $sites = $this->getSites();
        
        // Gerar novo ID
        $maxId = 0;
        foreach ($sites as $site) {
            if ($site['id'] > $maxId) {
                $maxId = $site['id'];
            }
        }
        
        $newSite = [
            'id' => $maxId + 1,
            'url' => rtrim($data['url'], '/'),
            'username' => $data['username'],
            'app_password' => $data['app_password'],
            'name' => $data['name'] ?? parse_url($data['url'], PHP_URL_HOST),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $sites[] = $newSite;
        $this->writeFile($this->sitesFile, $sites);
        
        return $newSite;
    }
    
    /**
     * Atualizar site existente
     */
    public function updateSite($id, $data) {
        $sites = $this->getSites();
        
        foreach ($sites as &$site) {
            if ($site['id'] == $id) {
                if (isset($data['url'])) {
                    $site['url'] = rtrim($data['url'], '/');
                }
                if (isset($data['username'])) {
                    $site['username'] = $data['username'];
                }
                if (isset($data['app_password'])) {
                    $site['app_password'] = $data['app_password'];
                }
                if (isset($data['name'])) {
                    $site['name'] = $data['name'];
                }
                $site['updated_at'] = date('Y-m-d H:i:s');
                
                $this->writeFile($this->sitesFile, $sites);
                return $site;
            }
        }
        
        return null;
    }
    
    /**
     * Remover site
     */
    public function deleteSite($id) {
        $sites = $this->getSites();
        
        foreach ($sites as $key => $site) {
            if ($site['id'] == $id) {
                unset($sites[$key]);
                $this->writeFile($this->sitesFile, array_values($sites));
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Adicionar log
     */
    public function addLog($data) {
        $logs = $this->readFile($this->logsFile);
        
        $newLog = [
            'id' => uniqid(),
            'site_id' => $data['site_id'],
            'site_name' => $data['site_name'],
            'site_url' => $data['site_url'],
            'action' => $data['action'],
            'type' => $data['type'],
            'status' => $data['status'],
            'message' => $data['message'],
            'details' => $data['details'] ?? [],
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        array_unshift($logs, $newLog);
        
        // Manter apenas os últimos 1000 logs
        $logs = array_slice($logs, 0, 1000);
        
        $this->writeFile($this->logsFile, $logs);
        
        return $newLog;
    }
    
    /**
     * Obter logs
     */
    public function getLogs($siteId = null, $limit = 100) {
        $logs = $this->readFile($this->logsFile);
        
        if ($siteId !== null) {
            $logs = array_filter($logs, function($log) use ($siteId) {
                return $log['site_id'] == $siteId;
            });
        }
        
        return array_slice($logs, 0, $limit);
    }
}