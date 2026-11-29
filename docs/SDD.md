# Software Design Document (SDD) — whats-prime

## 1. Arsitektur Tingkat Tinggi
Sistem menggunakan **Modular Layered Monolith** di Laravel 13 + Inertia v3 + Svelte 5 dengan **PostgreSQL** sebagai *source of truth* dan **Redis** sebagai *lock coordinator*, *cache*, *rate limiter*, dan *queue broker*.

```mermaid
flowchart LR
    ClientApp["Client System / Dashboard UI"] -->|"X-Api-Key / Inertia Session"| Routes["Routes (web.php / api.php)"]
    Routes --> Middleware["Auth / DeviceToken / RateLimit / Admin"]
    Middleware --> Controller["Thin Controllers + FormRequest"]
    Controller --> Action["Single-Purpose Actions"]
    Action --> QuotaSvc["QuotaService (Redis Lock + PG Tx)"]
    Action --> Gateway["WahaGatewayInterface -> WahaHttpGateway"]
    Gateway -->|"1 Global WAHA_API_KEY"| WAHA["WAHA Server (WEBJS)"]
    WAHA -->|"Webhook POST"| WahaHook["WahaWebhookController"]
    WahaHook --> HandleHook["HandleWahaWebhookAction"]
    HandleHook --> Queue["Redis Queue (ForwardClientWebhookJob)"]
    Queue -->|"HMAC-SHA256 Signed"| ClientHook["Client Webhook URL"]
```

## 2. Desain Skema Database (PostgreSQL)

```mermaid
erDiagram
    users ||--|| user_quotas : has_one
    users ||--o{ quota_transactions : has_many
    users ||--o{ devices : has_many
    users ||--o{ message_logs : has_many
    devices ||--o{ message_logs : has_many
    devices ||--o{ auto_reply_rules : has_many

    users {
        bigint id PK
        string name
        string email UK
        string role "client|admin"
    }
    user_quotas {
        bigint id PK
        bigint user_id FK,UK
        int max_devices "default 1"
        int text_quota_total "default 1000"
        int text_quota_remaining "default 1000"
        int media_quota_total "default 800"
        int media_quota_remaining "default 800"
    }
    quota_transactions {
        bigint id PK
        bigint user_id FK
        bigint device_id FK
        bigint message_log_id FK
        string quota_type "text|media"
        string transaction_type "initial_grant|usage|refund|admin_adjustment"
        int amount
        int balance_after
        string description
    }
    devices {
        bigint id PK
        ulid public_id UK
        bigint user_id FK
        string name
        string session_name UK "wp_<ulid>"
        string phone_number
        string status "stopped|starting|scan_qr_code|working|failed"
        string api_token_hash UK
        string api_token_prefix
        string webhook_url
        text webhook_secret "encrypted"
    }
    message_logs {
        bigint id PK
        ulid public_id UK
        bigint user_id FK
        bigint device_id FK
        string direction "inbound|outbound"
        string message_type "text|image|document"
        string chat_id
        text body
        string media_url
        string media_filename
        string waha_message_id
        string status "queued|sent|delivered|failed|received"
        int quota_charged
        text error_message
    }
    auto_reply_rules {
        bigint id PK
        bigint device_id FK
        string keyword
        string match_type "exact|contains"
        text reply_text
        boolean is_active
    }
```

## 3. Struktur Layer & Tanggung Jawab (SRP & SoC)
- **`app/Enums/`:** Nilai status dan tipe domain yang *type-safe* (`UserRole`, `DeviceStatus`, `MessageDirection`, `MessageType`, `MessageStatus`, `QuotaType`, `QuotaTransactionType`, `AutoReplyMatchType`).
- **`app/DTOs/`:** Objek `readonly` untuk pertukaran data antar-layer (`WahaSessionData`, `WahaQrData`, `SendMessageData`, `WahaSendResultData`, `IncomingWebhookData`).
- **`app/Contracts/WahaGatewayInterface.php` & `app/Gateways/Waha/WahaHttpGateway.php`:** Isolasi total HTTP client ke WAHA API dengan `connectTimeout`, `timeout`, dan parsing error aman.
- **`app/Services/`:**
  - `QuotaService`: Enforces atomic reservation (`Cache::lock` + `DB::transaction` + `lockForUpdate`) & refund + cache invalidation.
  - `DeviceTokenService`: Pembuatan token acak kriptografis, hashing SHA-256, dan verifikasi `hash_equals`.
  - `WebhookSecurityService`: Validasi URL anti-SSRF (blokir skema tidak sah dan IP private/loopback pada URL klien) serta pembuatan & verifikasi signature HMAC-SHA256.
  - `AutoReplyMatcherService`: Pencocokan pesan masuk terhadap aturan keyword aktif.
- **`app/Actions/`:** Orkestrasi 1 use-case per class (`ProvisionDeviceAction`, `SendTextMessageAction`, `SendMediaMessageAction`, `HandleWahaWebhookAction`, dll.).
- **`app/Http/Controllers/`, `Requests/`, `Resources/`, `Middleware/`, `Policies/`:** Validasi, otorisasi, rate limiting, dan serialisasi JSON/Inertia tanpa business logic di Controller.
- **`app/Jobs/ForwardClientWebhookJob.php`:** Pengiriman webhook ke klien di Redis Queue dengan exponential backoff (`[10, 30, 90]`).

## 4. Kontrak API & Alur Keamanan
- **API Klien (`/api/v1`):**
  - Autentikasi: Header `X-Api-Key` atau `Authorization: Bearer <plain_token>` -> di-hash SHA-256 dan dicocokkan ke `devices.api_token_hash` oleh `AuthenticateDeviceApiToken`.
  - Rate Limit: `RateLimiter::for('client-api')` berbasis ID device + IP.
  - Proteksi Kuota: Reservasi dilakukan atomik di DB sebelum request keluar ke WAHA; gagal kirim memicu kompensasi (`refund`).
- **Webhook Masuk WAHA (`/api/webhooks/waha`):**
  - Verifikasi secret header atau HMAC sebelum memproses payload.
  - Abaikan session yang tidak terdaftar pada tabel `devices` (mengamankan session WAHA lain di server yang sama).
- **Kredensial WAHA:** Disimpan pada `.env` (`WAHA_BASE_URL`, `WAHA_API_KEY`, `WAHA_WEBHOOK_SECRET`, `WAHA_DEFAULT_ENGINE`) dan diakses melalui `config('services.waha')`.
