# WhatsPrime

**Ship WhatsApp notifications and media workflows in minutes—without exposing raw WAHA credentials or building quota plumbing from scratch.**

WhatsPrime is an open-source WhatsApp Client & REST API Gateway built with **Laravel 13**, **Inertia v3**, **Svelte 5**, **PostgreSQL**, and **Redis** on top of **WAHA (WhatsApp HTTP API)**. It centralizes one admin-managed WAHA engine behind scoped client API keys, atomic message quotas, queued webhook delivery, and a built-in `/docs` portal.

[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Svelte](https://img.shields.io/badge/Svelte-5-FF3E00?logo=svelte&logoColor=white)](https://svelte.dev/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](#license)

[Quick Start](#quick-start) · [API Quick Reference](#rest-api-v1-quick-reference) · [Architecture](#architecture--tech-stack) · [Quality Checks](#quality-checks)

---

## Why WhatsPrime?

Self-hosting WAHA directly works for one script, until multiple apps or teammates need access:

- **No leaked master keys** — WhatsPrime holds a single server-side `WAHA_API_KEY` and issues scoped `X-Api-Key` / `Bearer` tokens per user so clients never touch your WAHA server directly.
- **No silent quota overruns** — Text and media credits are deducted atomically in PostgreSQL before dispatch and automatically refunded if the gateway fails permanently.
- **No fragile synchronous requests** — Outbound webhook forwarding runs asynchronously through Redis queues with HMAC-SHA256 signatures and SSRF URL validation.
- **Ready-to-ship developer UX** — Includes a Svelte 5 dashboard, key rotation UI, message logs, admin session controls, and a live `/docs` reference with `llms.txt` and `sitemap.xml`.

---

## Core Capabilities

### For Developers & API Consumers
- **Scoped API Keys (`/api-keys`)** — Create, label, rotate, and revoke client API keys with `last_used_at` tracking.
- **REST API v1 (`/api/v1`)** — Check gateway status and send text messages, remote image/document URLs, or multipart file uploads up to `10 MB`.
- **Built-in Developer Docs (`/docs`)** — Interactive API usage guides, payload examples, and machine-readable `/llms.txt`, `/llms-full.txt`, and `/sitemap.xml`.

### For Platform Administrators
- **Centralized Shared WAHA Sessions (`/admin/waha-sessions/*`)** — Activate, deactivate, start, and stop shared WAHA sessions from one admin panel without exposing engine credentials.
- **Quota & Ledger Management (`/admin/quotas`)** — New accounts start with **1 device slot**, **1,000 text credits**, and **800 media credits** (`QuotaService`). Admins can audit every `quota_transactions` entry and adjust balances manually.

### Security & Guardrails
- **Layered Rate Limiting** — `120 req/min` per IP (`api-ip`), `60 req/min` per API key/user (`client-api`), and `300 req/min` for inbound WAHA webhooks (`waha-webhook`).
- **SSRF & Header Protection** — `WebhookSecurityService` validates external `media_url` and webhook targets against unsafe/private hosts; `ApiSecurityHeaders` hardens API responses.
- **Fortify Authentication** — Email verification, password confirmation, and two-factor authentication (2FA) out of the box.

---

## Architecture & Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | PHP 8.3+, Laravel 13, Laravel Fortify, Laravel Wayfinder |
| **Frontend** | Inertia v3, Svelte 5, Tailwind CSS v4, Lucide Icons |
| **Database & Cache** | PostgreSQL 16/17 (or SQLite for tests), Redis (`predis` / `phpredis`) |
| **WhatsApp Engine** | [WAHA (WhatsApp HTTP API)](https://waha.devlike.pro/) via `WahaHttpGateway` |
| **Testing & Static Analysis** | Pest 4, Larastan (PHPStan), `svelte-check`, Laravel Pint |

---

## Quick Start

### Prerequisites
- **PHP 8.3+** with `pdo_pgsql` (and `pdo_sqlite` for running the Pest in-memory test suite)
- **Composer** & **Node.js 22+ / npm**
- **PostgreSQL**, **Redis**, and a running **WAHA** instance

### 1. Clone & Install Dependencies

```bash
git clone https://github.com/irhamkaraman/whats-prime.git
cd whats-prime
composer run setup
```

`composer run setup` installs PHP/JS dependencies, copies `.env.example` to `.env`, generates `APP_KEY`, runs migrations, and builds frontend assets.

### 2. Configure Environment (`.env`)

Update your database, Redis, and WAHA gateway variables in `.env`:

```env
APP_NAME=WhatsPrime
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=whatsprime_db
DB_USERNAME=whatsprime_user
DB_PASSWORD=your_postgres_password

CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

REDIS_CLIENT=predis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=your_redis_password
REDIS_PORT=6379

# WAHA Engine (Server-side only — never exposed to clients)
WAHA_BASE_URL=http://localhost:3005
WAHA_API_KEY=your_waha_api_key
WAHA_WEBHOOK_SECRET=your_waha_webhook_secret
WAHA_WEBHOOK_PUBLIC_URL=https://your-domain.com/api/webhooks/waha
WAHA_DEFAULT_ENGINE=WEBJS
```

### 3. Run Migrations, Seeders, and Dev Server

```bash
php artisan migrate --seed
composer run dev
```

`composer run dev` starts the Laravel HTTP server, queue worker (`queue:listen`), and Vite dev server concurrently.

---

## REST API v1 Quick Reference

Authenticate every `/api/v1` request using either `X-Api-Key: <token>` or `Authorization: Bearer <token>`.

| Method & Endpoint | Description |
| :--- | :--- |
| `GET /api/v1/device` | Inspect connected shared gateway status and remaining quota |
| `POST /api/v1/messages/text` | Send a text message (`to`, `text`, optional `reply_to`, `device_id`, `api_key_id`) |
| `POST /api/v1/messages/media` | Send an `image` or `document` via `media_url` or multipart `file` (max 10 MB) |
| `POST /api/webhooks/waha` | Inbound webhook endpoint for WAHA events |

### Example: Send a Text Message

```bash
curl -X POST http://localhost:8000/api/v1/messages/text \
  -H "Content-Type: application/json" \
  -H "X-Api-Key: YOUR_CLIENT_API_KEY" \
  -d '{
    "to": "6281234567890",
    "text": "Order #4092 confirmed and ready for dispatch."
  }'
```

### Example: Send a Media Message (URL)

```bash
curl -X POST http://localhost:8000/api/v1/messages/media \
  -H "Content-Type: application/json" \
  -H "X-Api-Key: YOUR_CLIENT_API_KEY" \
  -d '{
    "to": "6281234567890",
    "type": "image",
    "media_url": "https://cdn.example.com/invoices/4092.png",
    "caption": "Receipt for order #4092"
  }'
```

---

## Quality Checks

Run the full verification pipeline before opening a pull request:

```bash
composer run ci:check
```

Or run individual checks:

```bash
composer run lint:check   # Laravel Pint style check
composer run types:check  # Larastan (PHPStan) static analysis
npm run types:check       # Svelte & TypeScript diagnostics
php artisan test          # Pest test suite
```

---

## Project Layout & Docs

```text
app/
├── Actions/          # Single-purpose business use cases (Admin, Device, Message, Webhook)
├── Contracts/        # Gateway interfaces (WahaGatewayInterface)
├── DTOs/             # Typed data transfer objects for WAHA & messaging
├── Gateways/Waha/    # Isolated WAHA HTTP client implementation
├── Http/             # Thin controllers, FormRequests, API Resources, middleware
├── Jobs/             # Async queue jobs (ForwardClientWebhookJob)
├── Models/           # Eloquent models (User, UserQuota, Device, ApiKey, MessageLog, QuotaTransaction)
└── Services/         # Quota ledger, token resolution, SSRF security, SEO metadata
docs/                 # Architecture specs: PRD.md, SDD.md, SRS.md
resources/js/         # Inertia v3 + Svelte 5 pages, design components, composables
```

---

## License

WhatsPrime is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
