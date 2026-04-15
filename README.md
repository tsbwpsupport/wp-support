# WordPress Multi-Site Updater

Aplicação PHP completa para atualização de múltiplos sites WordPress via API REST usando App Passwords.

## Funcionalidades

- ✅ Gerenciamento de múltiplos sites WordPress
- ✅ Atualização de core, plugins e themes
- ✅ Atualização individual ou em massa
- ✅ Logs de auditoria completos
- ✅ Dashboard web responsivo
- ✅ API RESTful
- ✅ Armazenamento em JSON (sem dependência de banco de dados)

## Requisitos

- PHP 7.4 ou superior
- Extensão cURL habilitada
- Permissão de escrita no diretório `data/`

## Instalação

1. Clone o repositório em seu servidor web
2. Certifique-se de que o diretório `data/` tenha permissão de escrita
3. Acesse a aplicação pelo navegador

## Configuração no WordPress

1. Acesse o painel administrativo do WordPress
2. Vá em **Usuários → Perfil**
3. Role até **Application Passwords**
4. Digite um nome para o aplicativo (ex: "Updater")
5. Clique em **Generate New Password**
6. Copie a senha gerada (formato: `xxxx xxxx xxxx xxxx xxxx xxxx`)

## Como Usar

### Via Dashboard Web

1. Acesse `index.php` no seu navegador
2. Na aba "Sites", clique em "Adicionar Site"
3. Preencha:
   - URL do site (ex: https://meusite.com)
   - Username do WordPress
   - App Password gerado
4. Clique em "Testar Conexão e Salvar"
5. Após adicionar, use os botões para:
   - Verificar updates disponíveis
   - Atualizar tudo (core + plugins + themes)
   - Atualizar apenas core, plugins ou themes
   - Remover site

### Via API

#### Adicionar Site
```bash
curl -X POST http://seu-servidor/api/sites \
  -H "Content-Type: application/json" \
  -d '{
    "url": "https://meusite.com",
    "username": "admin",
    "app_password": "xxxx xxxx xxxx xxxx xxxx xxxx",
    "name": "Meu Site"
}'
```
#### Listar Sites
```bash
curl http://seu-servidor/api/sites
````

#### Atualizar Site Específico
```bash
curl -X POST http://seu-servidor/api/update \
  -H "Content-Type: application/json" \
  -d '{
    "site_id": 1,
    "type": "all"
  }'
````

#### Estrutura de arquivos
"
├── index.php                 # Router principal
├── README.md                 # Esta documentação
├── src/
│   ├── Database.php          # Gerenciamento de dados JSON
│   └── WordPressClient.php   # Cliente da API WordPress
├── api/
│   ├── sites.php             # CRUD de sites
│   ├── update.php            # Atualização individual
│   ├── update-all.php        # Atualização em massa
│   └── logs.php              # Visualização de logs
├── views/
│   └── dashboard.php         # Interface web
├── assets/
│   ├── style.css             # Estilos
│   └── app.js                # JavaScript
└── data/                     # Armazenamento JSON (auto-criado)
    ├── sites.json
    └── logs.json
"