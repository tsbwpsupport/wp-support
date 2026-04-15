<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WordPress Multi-Site Updater</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🚀 WordPress Multi-Site Updater</h1>
            <p class="subtitle">Gerencie e atualize múltiplos sites WordPress em um só lugar</p>
        </header>

        <nav class="tabs">
            <button class="tab-btn active" data-tab="sites">📍 Sites</button>
            <button class="tab-btn" data-tab="logs">📋 Logs</button>
            <button class="tab-btn" data-tab="settings">⚙️ Configurações</button>
        </nav>

        <!-- Aba Sites -->
        <section id="sites" class="tab-content active">
            <div class="toolbar">
                <button id="btnAddSite" class="btn btn-primary">➕ Adicionar Site</button>
                <button id="btnUpdateAll" class="btn btn-success">🔄 Atualizar Todos</button>
            </div>

            <div id="sitesList" class="cards-container">
                <div class="loading">Carregando sites...</div>
            </div>
        </section>

        <!-- Aba Logs -->
        <section id="logs" class="tab-content">
            <div class="toolbar">
                <select id="filterSite">
                    <option value="">Todos os sites</option>
                </select>
                <button id="btnRefreshLogs" class="btn">🔄 Atualizar</button>
            </div>

            <div id="logsList" class="logs-container">
                <div class="loading">Carregando logs...</div>
            </div>
        </section>

        <!-- Aba Configurações -->
        <section id="settings" class="tab-content">
            <div class="card">
                <h2>ℹ️ Sobre a Aplicação</h2>
                <p><strong>Versão:</strong> 1.0.0</p>
                <p><strong>Armazenamento:</strong> JSON (data/sites.json, data/logs.json)</p>
                <p><strong>Requisitos:</strong> PHP 7.4+ com cURL</p>
            </div>

            <div class="card">
                <h2>📖 Como Usar</h2>
                <ol>
                    <li>No WordPress, vá em Usuários → Perfil</li>
                    <li>Gere um App Password em "Application Passwords"</li>
                    <li>Na aba Sites, clique em "Adicionar Site"</li>
                    <li>Preencha URL, username e App Password</li>
                    <li>Clique em "Testar Conexão e Salvar"</li>
                    <li>Use os botões para verificar e atualizar</li>
                </ol>
            </div>

            <div class="card">
                <h2>🔗 Links Úteis</h2>
                <ul>
                    <li><a href="https://developer.wordpress.org/rest-api/" target="_blank">WordPress REST API Docs</a></li>
                    <li><a href="https://make.wordpress.org/core/2020/11/05/application-passwords-integration-guide/" target="_blank">App Passwords Guide</a></li>
                </ul>
            </div>
        </section>
    </div>

    <!-- Modal Adicionar/Editar Site -->
    <div id="siteModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Adicionar Site</h2>
            <form id="siteForm">
                <input type="hidden" id="siteId">
                
                <div class="form-group">
                    <label for="siteName">Nome do Site *</label>
                    <input type="text" id="siteName" required placeholder="Ex: Meu Site">
                </div>

                <div class="form-group">
                    <label for="siteUrl">URL do Site *</label>
                    <input type="url" id="siteUrl" required placeholder="Ex: https://meusite.com">
                </div>

                <div class="form-group">
                    <label for="siteUsername">Username *</label>
                    <input type="text" id="siteUsername" required placeholder="Ex: admin">
                </div>

                <div class="form-group">
                    <label for="sitePassword">App Password *</label>
                    <input type="password" id="sitePassword" required placeholder="Ex: xxxx xxxx xxxx xxxx xxxx xxxx">
                    <small>Gerado em: WordPress → Usuários → Perfil → Application Passwords</small>
                </div>

                <div class="form-actions">
                    <button type="button" id="btnTestConnection" class="btn">🔌 Testar Conexão</button>
                    <button type="submit" class="btn btn-primary">💾 Salvar</button>
                </div>
            </form>
        </div>
    </div>
<!-- Toast notification -->
    <div id="toast" class="toast"></div>

    <script src="/assets/app.js"></script>
</body>
</html>