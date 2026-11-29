# Software Requirements Specification (SRS) — whats-prime

## 1. Kebutuhan Fungsional (Functional Requirements)

### FR-01: Registrasi & Inisialisasi Kuota
- **FR-01.1:** Sistem menggunakan Laravel Fortify untuk autentikasi (termasuk dukungan Passkeys & 2FA yang sudah tersedia).
- **FR-01.2:** Setiap user baru memiliki role default `client` dan otomatis memperoleh record `user_quotas` (`max_devices = 1`, `text_quota_total = 1000`, `text_quota_remaining = 1000`, `media_quota_total = 800`, `media_quota_remaining = 800`) serta entri awal pada `quota_transactions`.

### FR-02: Manajemen Device & Koneksi WAHA
- **FR-02.1:** User hanya dapat membuat hingga `max_devices` device (default `1` untuk Free Tier).
- **FR-02.2:** Nama session pada WAHA wajib menggunakan format terisolasi `wp_<ulid>` agar tidak mengganggu session lain pada server WAHA.
- **FR-02.3:** User dapat memulai (`start`), menghentikan (`stop`), sinkronisasi status (`sync`), mengambil QR Code (`GET /api/{session}/auth/qr`), atau meminta Pairing Code (`POST /api/{session}/auth/request-code`).
- **FR-02.4:** User dapat membuat dan merotasi API Token khusus device (`wp_live_...`). Token asli hanya ditampilkan sekali; yang disimpan di database adalah hash SHA-256 (`api_token_hash`) dan prefix identifikasi (`api_token_prefix`).

### FR-03: Pengiriman Pesan & Penegakan Kuota (Dashboard & API)
- **FR-03.1:** Pengiriman pesan teks mengonsumsi **1 kuota teks**; pengiriman gambar atau dokumen mengonsumsi **1 kuota media**.
- **FR-03.2:** Sebelum memanggil WAHA (`POST /api/sendText`, `/api/sendImage`, `/api/sendFile`), sistem wajib memeriksa status device (`WORKING`), memeriksa sisa kuota dengan lock atomik (Redis + `lockForUpdate`), mengurangi kuota, dan mencatat `message_logs` + `quota_transactions`.
- **FR-03.3:** Apabila pemanggilan ke WAHA gagal, status log diubah menjadi `failed`, pesan error teknis disanitasi untuk klien, dan kuota dikembalikan otomatis (`refund`).

### FR-04: Endpoint REST API Klien (`/api/v1`)
- `GET /api/v1/device`: Informasi status device terhubung dan sisa kuota pemilik token.
- `POST /api/v1/messages/text`: Kirim pesan teks (`to`, `text`, opsional `reply_to`).
- `POST /api/v1/messages/media`: Kirim pesan gambar atau dokumen (`to`, `type: image|document`, `media_url` atau `file`, opsional `caption`, `filename`).
- Seluruh endpoint `/api/v1` diautentikasi melalui header `X-Api-Key` atau `Authorization: Bearer <token>` dan dibatasi oleh rate limiter berbasis Redis.

### FR-05: Webhook Masuk WAHA, Auto-Reply & Forwarding Klien
- **FR-05.1:** Endpoint `POST /api/webhooks/waha` menerima event dari WAHA (`session.status`, `message`) dengan verifikasi secret/HMAC.
- **FR-05.2:** Event `session.status` memperbarui status device lokal dan invalidasi cache Redis.
- **FR-05.3:** Event `message` masuk (`fromMe = false`) disimpan ke `message_logs` (`direction = inbound`), dievaluasi terhadap `auto_reply_rules` aktif milik device (jika cocok dan kuota teks tersedia, kirim balasan), lalu di-dispatch ke Redis Queue (`ForwardClientWebhookJob`) apabila klien mengonfigurasi `webhook_url`.

### FR-06: Panel Administrator
- **FR-06.1:** Hanya user dengan role `admin` yang dapat mengakses halaman `/admin/quotas`.
- **FR-06.2:** Admin dapat melihat daftar user, pemakaian kuota teks/media, jumlah device, serta menambah/menyesuaikan kuota teks atau media dengan alasan audit wajib.

## 2. Kebutuhan Non-Fungsional (Non-Functional Requirements)

| Kategori | Spesifikasi |
|---|---|
| **Database** | PostgreSQL (`pgsql`) dengan foreign key ketat, composite index pada query log/transaksi, dan transaksi ACID. |
| **Cache & Queue** | Redis (`predis`) untuk session, cache status WAHA, distributed atomic lock (`Cache::lock`), rate limiting, dan Redis Queue worker. |
| **Keamanan** | Token API di-hash SHA-256 + `hash_equals`; validasi SSRF pada `webhook_url` klien (tolak skema non-HTTP(S) & IP privat/loopback); HMAC-SHA256 pada webhook keluar; sanitasi input via `FormRequest`; otorisasi via Policy & Middleware. |
| **Arsitektur Kode** | Laravel 13 + Inertia v3 + Svelte 5 dengan pemisahan ketat SRP & SoC (Thin Controller, FormRequest, Action, Service, Gateway/Interface + DTO, Resource, Policy). |
| **Kualitas & Uji** | PHP 8.3 strict return types, lolos Larastan level 7, Laravel Pint preset `laravel`, dan Pest feature/unit tests (`Http::fake()`). |
