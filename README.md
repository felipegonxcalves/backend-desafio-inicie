## Backend Laravel - API de Alunos e Chat em Tempo Real

Este projeto é uma API REST em Laravel com:
- CRUD de Alunos utilizando a tabela `users`;
- Autenticação por token (Laravel Sanctum);
- Chat em tempo real baseado em Redis + Laravel Echo Server (Socket.IO);
- Endpoints documentados em arquivos `.md` na raiz do projeto.

As consultas de Alunos e Chat utilizam SQL no `Model` para melhor previsibilidade de desempenho.

### Requisitos

- PHP 8.2+ (ou compatível com o seu ambiente)
- Composer
- MySQL 8+
- Redis Server
- Node.js 18+ e npm

Extensões PHP necessárias (ajuste a versão conforme a sua instalação):

```
sudo apt update
sudo apt install -y \
  php8.2-redis php8.2-xml php8.2-mbstring php8.2-mysql php8.2-cli php8.2-curl
```

Se estiver usando outra versão do PHP, substitua `8.2` pela sua versão.

### Passos para instalar

1. Clonar o repositório

```
git clone <URL_DO_REPOSITORIO>
cd backend-desafio-inicie
```

2. Instalar dependências PHP

```
composer install
```

3. Criar e configurar o arquivo `.env`

```
cp .env.example .env
php artisan key:generate
```

Edite o `.env` com suas credenciais de banco e Redis:

```
APP_NAME=BackendDesafio
APP_ENV=local
APP_KEY=base64:gerada-pelo-comando
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=seu_banco
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha

BROADCAST_DRIVER=redis
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

4. Criar tabelas do banco

Se você já possui as migrations, rode:

```
php artisan migrate
```

5. Popular usuário de teste (seeder)

Execute a seeder para criar um usuário padrão para login:

```
php artisan db:seed
```

Credenciais do usuário de teste:

- Email: aluno@teste.com.br
- Senha: 123456

Caso a migration da tabela `chats` não exista, crie a tabela manualmente:

```
CREATE TABLE IF NOT EXISTS chats (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  remetente_id BIGINT UNSIGNED NOT NULL,
  destinatario_id BIGINT UNSIGNED NOT NULL,
  mensagem TEXT NOT NULL,
  lida TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

Certifique-se de que a tabela `users` já existe (padrão do Laravel) com colunas `id`, `name`, `email`, `password`, `created_at`, `updated_at`.

### Executando o projeto

1. Iniciar o Redis

```
redis-server
```

2. Iniciar o Laravel Echo Server (WebSocket via Socket.IO)

Instale globalmente, se ainda não tiver:

```
npm install -g laravel-echo-server
```

Inicialize a configuração (responda com host `localhost`, porta `6001`, http e database `redis`):

```
laravel-echo-server init
```

Inicie o servidor:

```
laravel-echo-server start
```

3. Iniciar o servidor HTTP do Laravel

```
php artisan serve --host=0.0.0.0 --port=8000
```

### Autenticação

O projeto utiliza Laravel Sanctum para autenticação via token. Fluxo básico:

1. Registrar usuário ou utilizar um existente na tabela `users`.
2. Login para obter token de acesso.
3. Utilizar o token como Bearer Token nas requisições protegidas.

Endpoints detalhados em `AUTH_API_DOCUMENTATION.md`.

### Chat em tempo real

O backend publica eventos em canais públicos no padrão `chat-{userId}`. O frontend deve ouvir o canal do destinatário, por exemplo `chat-2` para o usuário de id 2.

Evento broadcast: `mensagem.enviada`.

Passos obrigatórios para o chat funcionar:
- Redis rodando;
- `BROADCAST_DRIVER=redis` no `.env`;
- Laravel Echo Server iniciado em `http://localhost:6001`;
- Frontend ouvindo o canal público correto.

Documentação e exemplos em `CHAT_API_DOCUMENTATION.md` e `TEST_WEBSOCKET.md`.

### Endpoints da API

- Alunos: ver `API_ENDPOINTS.md`.
- Autenticação: ver `AUTH_API_DOCUMENTATION.md`.
- Chat: ver `CHAT_API_DOCUMENTATION.md`.

### Testes rápidos via curl

Enviar mensagem (substitua os ids e texto):

```
curl -X POST http://localhost:8000/api/chat/enviar \
  -H "Content-Type: application/json" \
  -d '{
    "remetente_id": 1,
    "destinatario_id": 2,
    "mensagem": "Olá"
  }'
```

Listar alunos:

```
curl http://localhost:8000/api/alunos
```

### Observações

- Caso falte alguma extensão PHP, instale a extensão correspondente à sua versão do PHP.
- Em desenvolvimento os canais do chat foram configurados como públicos para simplificar o uso local.
- Em produção, recomenda-se utilizar canais privados com autenticação e filas de jobs para broadcast assíncrono.

