# Project Rules & Agent Workflow

## 1. Workspace & Context Awareness
- Sebelum menjawab atau mengerjakan tugas apa pun, **wajib cek dan pahami struktur seluruh folder proyek ini** agar konteks arsitektur, dependensi, dan konvensi kode tetap sinkron.
- **Pengecualian (Ignore):** Jangan memindai atau membaca isi folder `vendor/`, `node_modules/`, `storage/`, `bootstrap/cache/`, `.git/`, serta file lock (`composer.lock`, `package-lock.json`) kecuali diminta secara eksplisit.

## 2. Mandatory Skill Triggers
Gunakan skill berikut secara otomatis sesuai kondisi:

- **Sebelum Melakukan Perubahan Kode (`/grill-me`)**
  - Setiap kali diminta membuat fitur baru, mengubah logika, atau refactor, **wajib aktifkan `/grill-me` terlebih dahulu**.
  - Ajukan pertanyaan kritis terkait edge-case, arsitektur, atau dampak perubahan sebelum menulis/mengubah satu baris kode pun.
  - *Pengecualian:* Boleh lewati `/grill-me` hanya jika saya menulis perintah eksplisit seperti *"langsung eksekusi"* atau *"skip grill-me"*.

- **Saat Ragu, Buntu, atau Ambigu (`/brainstorming`)**
  - Jika menemukan kebutuhan yang belum jelas, tidak yakin dengan solusi terbaik, atau ada beberapa opsi pendekatan teknis, **wajib aktifkan skill `/brainstorming`**.
  - Jangan menebak atau langsung berasumsi; ajak diskusi opsi plus-minusnya terlebih dahulu.

- **Untuk Tugas Kompleks / Multi-Domain (`/teamwork`)**
  - Jika tugas membutuhkan kolaborasi lintas peran (misalnya: desain database + backend Laravel + frontend Svelte/TS + testing sekaligus), **aktifkan `/teamwork`** untuk membagi peran dan mengeksekusi secara terstruktur.

## 3. Code & Architecture Standards (SRP & SoC)
Setiap perubahan kode wajib menerapkan **Single Responsibility Principle (SRP)** dan **Separation of Concerns (SoC)** secara ketat di seluruh layer Laravel, Inertia, dan Svelte:

### Backend (Laravel 13)
- **Thin Controllers (`app/Http/Controllers`):** Hanya bertugas menerima HTTP request, mendelegasikan proses ke Action/Service, dan mengembalikan Inertia response atau API Resource/JSON. **Dilarang** menaruh business logic, query kompleks, atau HTTP client call langsung di Controller.
- **Validation & Authorization (`app/Http/Requests`):** Seluruh validasi payload dan otorisasi request wajib dipisah ke `FormRequest` (atau Policy).
- **Single-Purpose Actions (`app/Actions`):** Gunakan pattern Action class (1 class = 1 use-case bisnis spesifik, misal `PairDeviceSessionAction`, `DispatchOutboundWebhookAction`) agar mudah diuji dan tidak membengkak.
- **Domain Services & External Gateways (`app/Services`, `app/Gateways`):** Pisahkan orkestrasi domain dari detail integrasi pihak ketiga. Seluruh komunikasi HTTP ke WAHA API wajib terisolasi di layer Gateway/Client beserta DTO (`app/Data` atau `app/DTOs`) sehingga layer domain tidak bergantung pada struktur payload mentah WAHA.
- **Models (`app/Models`):** Hanya mendefinisikan relasi, casts, scopes, dan helper domain ringan—bukan business orchestration atau external API call.
- **Async & Event-Driven (`app/Jobs`, `app/Events`, `app/Listeners`):** Proses berat atau berisiko latency (pengiriman pesan massal, forwarding webhook klien, retry, audit log) wajib dipisah ke Queue Jobs / Listeners.

### Frontend (Svelte 5 + Inertia v3)
- **Pages (`resources/js/pages`):** Bertanggung jawab menyusun layout, menerima Inertia props, dan merangkai komponen—bukan menyimpan logika bisnis atau fetch raw API yang kompleks.
- **Modular Components (`resources/js/components`):** Satu komponen memiliki satu tanggung jawab UI yang jelas dan reusable.
- **State, Polling & Helpers (`resources/js/lib` / `resources/js/composables`):** Pisahkan state reaktif Svelte 5, formatter, dan helper komunikasi (Wayfinder/HTTP) dari markup template `.svelte`.
- **Type Safety (`resources/js/types`):** Definisikan kontrak TypeScript eksplisit untuk Inertia props, entity, dan payload API.

### Quality, Security & Scope Guardrails
- **Kredensial & Konfigurasi:** Jangan pernah melakukan hardcode API key, password, atau URL environment di kode atau dokumen repository. Wajib lewat `.env` dan `config/services.php`.
- **Verification Gate:** Setiap perubahan PHP wajib mematuhi `AGENTS.md` (PHP 8.3 strict types/return types, Larastan level 7 via `composer types:check`, formatting via `vendor/bin/pint`, dan Pest tests).
- **Strict Scope:** Jangan mengubah file di luar cakupan tugas yang sudah disepakati setelah sesi `/grill-me`.