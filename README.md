# WebChat System (estilo Escallo)

Sistema em Laravel para atendimento via webchat com link automático (modelo usado em textos automáticos do WhatsApp), incluindo área administrativa.

## Análise do link fornecido

Link analisado:
`https://webchat.escallo.com.br/0dcb5594/?auto_inicio=1&auth=...`

- **Serviço (Escallo WebChat):** plataforma de chat web/atendimento (omnicanal) usada por empresas para iniciar conversa com clientes por um link.
- **Estrutura do link:**
  - `/{slug}/` => identifica o workspace/conta (ex.: `0dcb5594`).
  - `auto_inicio=1` => inicia o atendimento automaticamente ao abrir.
  - `auth=<base64url>` => payload de identificação do cliente (Base64 URL-safe de um JSON).
- **Payload `auth` decodificado (exemplo):**
  ```json
  {
    "nome": "Agência Wei9",
    "telefone": "031984584233",
    "token": "2993f6b5a9bf9ef2e81dc8823416abd2",
    "emitidoEm": 1797001419
  }
  ```
- **Funcionamento:** o WhatsApp envia um texto automático com esse link; ao clicar, o cliente já chega identificado (nome/telefone/token) e a conversa inicia.

## O que este sistema faz

- Página pública de chat por workspace: `/{slug}/?auto_inicio=1&auth=...`
- Decodifica `auth` (base64url JSON), cria/recupera conversa e registra mensagem inicial automática.
- Chat com envio de mensagens do cliente (polling) e resposta pelo admin.
- Área administrativa (login por sessão):
  - Dashboard
  - CRUD de Workspaces (slug, cores, mensagens)
  - Gerador de link no mesmo formato (pronto para colar no WhatsApp)
  - Lista/visualização de conversas e resposta do atendente

## Requisitos

- PHP 8.2+
- Composer
- Extensões comuns do Laravel (mbstring, openssl, pdo_sqlite/sqlite3, etc.)

## Instalação

```bash
cd webchat-system
composer install
copy .env.example .env   # Windows (ou cp .env.example .env)
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Acesse:
- Admin: http://localhost:8000/admin
- Login padrão: `admin@local.test` / `admin123` (configure no `.env`)
- Chat de exemplo (seed): http://localhost:8000/0dcb5594/?auto_inicio=1&auth=eyJub21lIjoiQWfDqm5jaWEgV2VpOSIsInRlbGVmb25lIjoiMDMxOTg0NTg0MjMzIiwidG9rZW4iOiIyOTkzZjZiNWE5YmY5ZWYyZTgxZGM4ODIzNDE2YWJkMiIsImVtaXRpZG9FbSI6MTc5NzAwMTQxOX0

## Gerar link (mesmo formato)

No admin: **Gerar Link** -> selecione o workspace, informe nome e telefone. O sistema gera:
- link do webchat (`/slug/?auto_inicio=1&auth=...`)
- texto pronto para WhatsApp
- link `wa.me` com mensagem pronta
- payload JSON do `auth`

## Estrutura principal

- `routes/web.php` - rotas públicas/admin
- `app/Http/Controllers/ChatController.php` - decode do auth, chat e mensagens
- `app/Http/Controllers/Admin/*` - admin (auth, dashboard, workspaces, links, conversas)
- `app/Models/*` - Workspace, Conversation, Message
- `resources/views/chat/show.blade.php` - tela do chat
- `resources/views/admin/*` - painel admin
- `database/migrations/*` - tabelas
- `database/seeders/DatabaseSeeder.php` - workspace de exemplo (Agência Wei9 / 0dcb5594)

## Observações

- Auth do admin é simples por sessão (env). Para produção, troque por autenticação Laravel completa.
- O chat usa polling (simples e compatível). Pode evoluir para WebSockets.
- Campo `webhook_url` no workspace fica pronto para integração futura.
