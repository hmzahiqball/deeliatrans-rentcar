# Deelia Trans — Sistem Operasional, Monitoring Armada & Digital BAST Rental Mobil

Aplikasi web berbasis **Laravel 13** dan **PostgreSQL (Supabase)** untuk mendigitalisasi formulir kertas **Bukti Sewa Deelia Trans Tour N Travel Rent Car**, dilengkapi inspeksi fisik **coret 4 sisi kendaraan**, portal penyewa tanpa login berbasis tautan unik (**E-Signature**), pengamanan dokumen sensitif (**Private Storage + Toggle On/Off Blur + Audit Log**), serta monitoring armada dan transaksi manual.

## Fitur Utama Prototipe E2E
1. **Live Monitoring Board (`/admin/dashboard`)** — Memantau unit *Available*, *Rented*, *Jatuh Tempo Hari Ini*, *Overdue*, dan ringkasan omzet.
2. **Master Armada & Riwayat Kesehatan Mobil (`/admin/vehicles`)** — CRUD kendaraan (No Pol unik, KM, status) serta log lecet/kesehatan persisten lintas transaksi.
3. **Draft Transaksi & Unique Link Client (`/admin/rentals`)** — Cek bentrok jadwal otomatis, rincian biaya, generator kode sewa (`DT-YYYYMM-XXX`), dan tombol salin tautan WA.
4. **Kanvas Coret 4 Sisi Mobil (`/admin/rentals/{id}/inspection/{type}`)** — HTML5 Canvas *touch-friendly* (Kiri, Kanan, Depan, Belakang) dengan pena **Biru (lecet lama)** dan **Merah (lecet baru)**, indikator bensin (0–8), serta 12 checklist kelengkapan.
5. **Portal Client Tanpa Login (`/sewa/{unique_token}`)** — Isi data diri, kompresi & upload foto KTP/jaminan ke penyimpanan privat, review kondisi 4 sisi, setujui 10 poin perjanjian resmi Deelia Trans, dan **E-Signature**.
6. **Privasi KTP & Toggle On/Off Blur** — Gambar jaminan tampil ter-blur default; unblur menggunakan **Temporary Signed URL (5 menit)** dan otomatis tercatat pada **Audit Log** (`/admin/audit-logs`).
7. **Kelola Transaksi Manual & Bukti Sewa Digital PDF** — Pencatatan DP, pelunasan, perpanjangan, denda/tilang elektronik, serta cetak/simpan PDF Bukti Sewa resmi Deelia Trans.

## Dokumentasi Proyek (`docs/`)
- `docs/Laporan_Rancangan_Sistem_dan_ERD_Deelia_Trans.docx` & `.pdf` — Blueprint arsitektur, alur bisnis, dan ERD 8 tabel.
- `docs/Monitoring_Proyek_Deelia_Trans_v1.xlsx` — Workbook manajemen proyek 8 tab (Single Source of Truth).

## Cara Menjalankan Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

### Akun Demo
- **Super Admin (Owner):** `owner@deeliatrans.id` / `password`
- **Admin Operasional:** `admin@deeliatrans.id` / `password`

### Koneksi ke Supabase PostgreSQL (Produksi / Staging)
Ubah konfigurasi `.env` menggunakan **Supavisor Connection Pooler (Port 6543, IPv4)**:
```env
DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.<project-ref>
DB_PASSWORD=<password>
```
