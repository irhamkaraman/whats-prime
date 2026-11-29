# Product Requirements Document (PRD) — whats-prime

## 1. Ringkasan Produk
**whats-prime** adalah platform WhatsApp Client & API Gateway berbasis **Laravel 13**, **Inertia v3**, **Svelte 5**, **PostgreSQL**, dan **Redis** yang menghubungkan akun WhatsApp klien ke engine **WAHA (WhatsApp HTTP API)** melalui satu gerbang backend terpusat.

## 2. Tujuan Bisnis (Fokus Fase 1: Free Tier MVP)
- Memudahkan klien menghubungkan 1 nomor WhatsApp melalui scan QR Code atau Pairing Code.
- Menyediakan REST API & dashboard terpadu untuk mengirim pesan teks, gambar, dan dokumen dengan kontrol kuota otomatis.
- Memusatkan komunikasi ke WAHA menggunakan **1 global API Key milik Administrator** di sisi server, sementara klien cukup memakai API Token per device yang terisolasi di database aplikasi.
- Menyediakan visibilitas pemakaian kuota, riwayat pesan masuk/keluar, auto-reply berbasis kata kunci, dan forwarding webhook klien.

## 3. Pengguna & Peran
| Peran | Deskripsi | Hak Akses Utama |
|---|---|---|
| **Client (User)** | Pengguna terdaftar pada tier Free | Mengelola maksimal 1 device, pairing QR/Code, generate/rotate API Token, kirim pesan (UI & API), atur webhook & auto-reply, lihat log pesan & sisa kuota. |
| **Administrator** | Pengelola platform & server WAHA | Memantau seluruh user dan penggunaan kuota, melakukan top-up/penyesuaian kuota manual, serta memantau status koneksi ke server WAHA. |

## 4. Aturan Tier Free & Kuota
- Setiap user baru otomatis mendapatkan **Free Tier Quota**:
  - Maksimal **1 WhatsApp Device** (`max_devices = 1`).
  - **1.000 kuota pesan teks** (`text_quota_remaining = 1000`).
  - **800 kuota pesan gambar/dokumen** (`media_quota_remaining = 800`).
- Kuota bersifat **sekali pakai** (non-reset otomatis); penambahan/penyesuaian kuota dilakukan manual oleh Administrator melalui panel admin.
- Pengurangan kuota dilakukan secara **atomik** sebelum request dikirim ke WAHA dan dicatat di ledger transaksi kuota (`quota_transactions`). Jika pengiriman ke WAHA gagal permanen, kuota dikembalikan (`refund`).

## 5. Fitur Utama MVP
1. **Manajemen Kuota & Ledger Transaksi:** Pelacakan sisa kuota teks & media di PostgreSQL beserta audit trail penambahan/pemakaian/refund.
2. **Manajemen Device & Pairing:** Provisioning session WAHA berprefix `wp_<ulid>`, start/stop/logout, polling QR Code & request Pairing Code nomor HP.
3. **REST API Gateway Klien (`/api/v1`):** Endpoint terautentikasi `X-Api-Key` / `Bearer` token per device untuk cek status device & kirim pesan teks, gambar, serta dokumen.
4. **Log Pesan Masuk/Keluar:** Penyimpanan seluruh pesan keluar dan pesan masuk (via webhook WAHA) di PostgreSQL lengkap dengan status dan biaya kuota.
5. **Webhook Forwarding & Auto-Reply Sederhana:** Pengiriman webhook asinkron via Redis Queue ke URL klien (ditandatangani HMAC-SHA256) serta balasan otomatis berdasarkan pencocokan kata kunci (`exact` / `contains`).
6. **Dashboard Web & Admin Panel:** Antarmuka Svelte 5 untuk ringkasan kuota, koneksi device, uji kirim pesan, log pesan, auto-reply, dan manajemen kuota oleh Admin.

## 6. Explicit Non-Goals (Di Luar Ruang Lingkup Fase 1)
- Integrasi payment gateway / top-up mandiri.
- Live Chat Inbox interaktif multi-agen ala WhatsApp Web penuh.
- Broadcast/Campaign CSV massal terjadwal.
- Mengekspos `WAHA_API_KEY` secara langsung ke klien atau mendaftarkan user langsung sebagai key terpisah di WAHA.
