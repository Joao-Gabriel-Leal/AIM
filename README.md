# FAKEGLPI

Sistema web corporativo de gestão interna de atendimentos, inspirado no GLPI, com foco em operação moderna, rápida e organizada.

## Stack

- Backend: PHP 8.2+ com Laravel 12
- Banco: PostgreSQL
- Frontend: Blade + TailwindCSS 4 + Vite
- Tempo real: Laravel Echo + Pusher compatível
- Arquitetura: Models, Controllers, Services, Policies, Requests e eventos de broadcast

## Módulos entregues

- Multi-setor com permissões por setor
- Chamados com categorias, prioridades, status, SLA e atribuição
- Chat dentro do chamado com anexos
- Avaliação pós-atendimento com reabertura automática
- Patrimônio com histórico de movimentação e QR Code
- Licenças com pools, validade e atribuição por usuário ou máquina
- Base de conhecimento com busca e sugestão automática ao abrir chamado
- Dashboard executivo e operacional
- Notificações por e-mail e no sistema

## Perfis suportados

- Super Admin global
- Admin de setor
- Técnico
- Usuário comum

Um mesmo usuário pode ter papéis diferentes em setores diferentes via `sector_memberships`.

## Setup local

1. Instale dependências PHP e frontend:

```bash
composer install
npm install
```

2. Crie o `.env` e ajuste PostgreSQL / WebSockets:

```bash
cp .env.example .env
php artisan key:generate
```

3. Configure no `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=fakeglpi
DB_USERNAME=postgres
DB_PASSWORD=postgres

BROADCAST_CONNECTION=pusher
PUSHER_APP_ID=local-app
PUSHER_APP_KEY=local-key
PUSHER_APP_SECRET=local-secret
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
PUSHER_APP_CLUSTER=mt1
```

4. Rode banco, link público e seed:

```bash
php artisan migrate --seed
php artisan storage:link
```

5. Suba a aplicação:

```bash
php artisan serve
npm run dev
```

6. Suba um servidor Pusher compatível.

Pode ser Pusher, Soketi ou outra camada compatível com o driver `pusher`.

## Conta demo

- E-mail: `dev@admin.com.br`
- Senha: `password`

## Estrutura principal

- `app/Models`: entidades do domínio
- `app/Services`: regras de negócio e orquestração
- `app/Policies`: controle de acesso por setor
- `app/Http/Requests`: validações por caso de uso
- `app/Events`: eventos de broadcast do chat
- `database/migrations`: schema PostgreSQL
- `resources/views`: interface Blade dark

## Observação

O projeto foi estruturado no skeleton oficial do Laravel 12. Neste ambiente eu não tinha `php`/`composer` disponíveis para executar migrações, testes, build ou lint, então a validação final de runtime fica pendente após instalar o runtime PHP localmente.
