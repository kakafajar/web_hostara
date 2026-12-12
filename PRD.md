# Product Requirements Document — Hostara

Status: Fase 2 Draft (Dashboard Admin & Dashboard Pelanggan) | Bahasa: Indonesia | Brand: Hostara

---

## Ringkasan Fase 1 (Sudah Diimplementasikan)
- Landing page penjualan shared hosting (`GET /`) dengan katalog 4 paket (`Starter`, `Personal`, `Business`, `Professional`), toggle periode Bulanan/Tahunan, tabel perbandingan, fitur, use case, FAQ accordion, dan animasi modern.
- Autentikasi halaman penuh (`GET /login`, `GET /register`) lengkap dengan verifikasi kode OTP 6 digit via email (SMTP Brevo/Resend free tier) dan proteksi pemesanan wajib login (`POST /leads`).

---

## 1. Ringkasan Produk Fase 2 (Dashboard Admin & Pelanggan)
Menambahkan **Dashboard Admin** untuk mengelola katalog harga & spesifikasi paket hosting secara dinamis, mengelola akun pelanggan, serta memantau dan memperbarui status pesanan. Di sisi pengguna, ditambahkan **Dashboard Pelanggan** agar pelanggan yang sudah login dan terverifikasi dapat melihat status pesanan layanan dan mengelola profil akunnya.

## 2. Tujuan dan Metrik
- Memungkinkan pemilik bisnis mengubah harga, spesifikasi, dan status aktif paket hosting langsung dari Dashboard Admin tanpa mengubah file kode/konfigurasi.
- Memberikan kendali pengelolaan akun pelanggan (pencarian, verifikasi, aktivasi/penangguhan akun) serta tindak lanjut status pesanan secara terpusat.
- Memberikan transparansi status pesanan kepada pelanggan melalui Dashboard Pelanggan setelah login.

## 3. Persona dan Hak Akses (Role)
- **Admin (`role: admin`)**: Pemilik/pengelola Hostara yang mengatur katalog paket, harga, status pesanan, dan akun pelanggan melalui `/admin`.
- **Pelanggan (`role: customer`)**: Pengguna terdaftar yang terverifikasi OTP untuk memesan paket hosting dan memantau status pesanannya melalui `/dashboard`.

## 4. Scope Fase 2
**Termasuk dalam Fase 2:**
- Pemisahan hak akses berbasis role (`admin` dan `customer`) dengan middleware proteksi route.
- **Dashboard Admin (`/admin`)**:
  - Ringkasan metrik nyata berbasis database (jumlah paket aktif, jumlah pelanggan terdaftar, jumlah pesanan baru, jumlah pesanan selesai) — tanpa angka atau grafik fiktif.
  - **Manajemen Paket & Harga (`/admin/plans`)**: Lihat daftar paket, tambah paket, edit harga bulanan/tahunan & spesifikasi (website, NVMe, email, SSL, backup, badge rekomendasi, urutan tampil), serta aktif/nonaktifkan paket. Perubahan langsung tampil di landing page (`/`).
  - **Manajemen Akun Pelanggan (`/admin/customers`)**: Daftar akun pelanggan, cari berdasarkan nama/email, lihat detail pelanggan beserta riwayat pesanannya, ubah status aktif/nonaktif akun (`is_active`), dan status verifikasi email.
  - **Manajemen Pesanan/Minat (`/admin/orders`)**: Daftar pesanan masuk (`leads`), filter status, perbarui status (`new`, `contacted`, `pending_payment`, `active`, `closed`), dan tambahkan catatan internal admin.
- **Dashboard Pelanggan (`/dashboard`)**:
  - Ringkasan status akun dan daftar pesanan paket milik pelanggan yang sedang login (mencegah akses data milik pengguna lain / IDOR).
  - Tombol langsung untuk memilih/memesan paket baru menuju `/#hosting`.
  - Pengelolaan profil dasar (ubah nama dan ganti kata sandi).

**Tidak termasuk pada Fase 2 ini (menunggu persetujuan terpisah):**
- Integrasi Payment Gateway otomatis (Midtrans/Xendit/Tripay).
- Provisioning server otomatis ke WHM/cPanel atau registrar domain.

## 5. Functional Requirements

### A. Autentikasi & Otorisasi
| ID | Requirement | Acceptance Criteria |
|---|---|---|
| FR-A01 | Role dan status akun | Tabel `users` memiliki `role` (`admin` / `customer`) dan `is_active` (`boolean`). Akun yang dinonaktifkan (`is_active = false`) ditolak saat login dengan pesan jelas. |
| FR-A02 | Proteksi route Admin | Seluruh route `/admin/*` dilindungi middleware `auth` + `admin`. Pengguna dengan role `customer` mendapat respons `403 Forbidden`. |
| FR-A03 | Pengalihan setelah login | Pengguna `admin` dapat masuk ke `/admin`; pengguna `customer` diarahkan ke `/dashboard` (atau ke `#pesan` bila membawa parameter `?plan=`). |

### B. Dashboard Admin — Paket & Harga
| ID | Requirement | Acceptance Criteria |
|---|---|---|
| FR-A04 | Daftar paket hosting | Admin melihat seluruh paket beserta harga bulanan, tahunan, status aktif/nonaktif, dan tanda rekomendasi. |
| FR-A05 | Tambah & edit paket | Admin dapat mengubah nama, slug, ringkasan, harga bulanan/tahunan (IDR integer `>= 0`), kuota website, NVMe, email, SSL, backup, highlights, status aktif, dan urutan tampil. |
| FR-A06 | Sinkronisasi ke Landing Page | Landing page (`LandingController`) dan perhitungan harga server (`LeadController`) membaca paket aktif dari database `plans` (dengan fallback aman ke `config/hosting.php` bila tabel kosong). |

### C. Dashboard Admin — Akun Pelanggan & Pesanan
| ID | Requirement | Acceptance Criteria |
|---|---|---|
| FR-A07 | Daftar & pencarian pelanggan | Admin dapat melihat daftar pelanggan (`role = customer`), mencari nama/email, melihat status verifikasi OTP, tanggal daftar, dan jumlah pesanan. |
| FR-A08 | Kelola status akun pelanggan | Admin dapat mengaktifkan/menonaktifkan akun pelanggan (`is_active`) dan melihat riwayat pesanan pelanggan tersebut. Admin tidak dapat menonaktifkan akunnya sendiri. |
| FR-A09 | Kelola status pesanan | Admin dapat melihat daftar pesanan (`leads`), memfilter berdasarkan status, mengubah status (`new`, `contacted`, `pending_payment`, `active`, `closed`), dan menyimpan catatan admin. |

### D. Dashboard Pelanggan
| ID | Requirement | Acceptance Criteria |
|---|---|---|
| FR-C01 | Ringkasan & riwayat pesanan | Pelanggan melihat daftar pesanan miliknya sendiri (paket, periode, total tagihan IDR, domain opsional, tanggal, dan status terkini), lengkap dengan empty state bila belum pernah memesan. |
| FR-C02 | Akses terisolasi (Anti-IDOR) | Pelanggan hanya dapat melihat pesanan yang terhubung dengan `user_id` miliknya sendiri. |
| FR-C03 | Pengelolaan profil & kata sandi | Pelanggan dapat memperbarui nama tampilan dan mengganti kata sandi (wajib memasukkan kata sandi saat ini). |
| FR-C04 | Navigasi konsisten | Navbar landing page menampilkan tautan cepat ke `Dashboard` (atau `Admin Panel` bagi admin) saat pengguna sudah login. |

## 6. Model Data & Migrasi

### 6.1 Perubahan Tabel `users`
- `role`: string(20), default `'customer'`, indexed.
- `is_active`: boolean, default `true`.

### 6.2 Tabel Baru `plans`
- `id`: bigIncrements
- `slug`: string(40), unique
- `name`: string(80)
- `summary`: string(255)
- `monthly_price`: unsignedInteger
- `yearly_price`: unsignedInteger
- `websites_limit`: string(40) (contoh: `1 Website`, `10 Website`)
- `nvme_label`: string(40) (contoh: `15 GB NVMe`)
- `email_limit`: string(40) (contoh: `20 Akun Email`)
- `ssl_label`: string(60)
- `backup_label`: string(60)
- `highlights`: json (daftar poin fitur pada kartu pricing)
- `is_recommended`: boolean, default `false`
- `badge_label`: string(40), nullable (contoh: `Rekomendasi`)
- `is_active`: boolean, default `true`
- `sort_order`: unsignedSmallInteger, default `0`
- `created_at`, `updated_at`

### 6.3 Perubahan Tabel `leads`
- `user_id`: foreignId (`nullable`, constrained `users`, `nullOnDelete`) untuk menghubungkan pesanan ke akun pelanggan.
- `admin_note`: text (`nullable`) untuk catatan tindak lanjut admin.

## 7. Arsitektur Teknis & Antarmuka
- **Stack**: Laravel 12, Blade, Tailwind CSS, Alpine.js, Lucide Icons, Vite (mengikuti stack Fase 1).
- **Layout Dashboard**:
  - Layout terpisah (`resources/views/layouts/dashboard.blade.php`) dengan identitas visual Hostara (`#7047EB` primary, `#101828` navy, `#F8FAFC` background, `#FFFFFF` surface, `#E4E7EC` border, `Plus Jakarta Sans`).
  - Sidebar navigasi desktop dengan grup menu jelas dan drawer mobile (`aria-expanded`, tutup dengan `Escape`, target sentuh minimal `44px`).
  - Setiap tabel dan daftar wajib memiliki empty state yang jelas (menjelaskan penyebab dan aksi berikutnya), state validasi form per kolom, serta konfirmasi untuk aksi perubahan status akun.
- **Rencana Struktur File**:
  ```text
  app/Http/Middleware/EnsureUserIsAdmin.php
  app/Http/Controllers/Admin/DashboardController.php
  app/Http/Controllers/Admin/PlanController.php
  app/Http/Controllers/Admin/CustomerController.php
  app/Http/Controllers/Admin/OrderController.php
  app/Http/Controllers/Customer/DashboardController.php
  app/Models/Plan.php
  database/migrations/*_add_role_and_status_to_users_table.php
  database/migrations/*_create_plans_table.php
  database/migrations/*_add_user_id_to_leads_table.php
  database/seeders/PlanSeeder.php
  resources/views/layouts/dashboard.blade.php
  resources/views/admin/*.blade.php
  resources/views/customer/*.blade.php
  ```

## 8. Non-Functional Requirements
- **Keamanan**: CSRF protection pada seluruh form mutasi, password hashing tetap via cast Laravel, rate limiting pada endpoint mutasi sensitif, validasi FormRequest di server, larangan manipulasi `user_id` atau `role` melalui mass assignment publik.
- **Responsivitas & Aksesibilitas**: Tampilan nyaman pada 360px–1440+ px, tanpa horizontal overflow halaman (scroll horizontal hanya pada wrapper tabel bila perlu), kontras warna WCAG AA, navigasi keyboard lengkap, dan fokus ring terlihat jelas.

## 9. Testing & Definition of Done
- Feature test RBAC: tamu (`401`/redirect ke `/login`), customer (`403` saat akses `/admin/*`), admin (`200` di `/admin`).
- Feature test CRUD paket: tambah/ubah harga di `/admin/plans` langsung mengubah harga yang tampil di `/` dan yang dihitung server di `POST /leads`.
- Feature test pengelolaan pelanggan: admin dapat menonaktifkan akun pelanggan, pelanggan nonaktif gagal login, admin ditolak bila mencoba menonaktifkan dirinya sendiri.
- Feature test dashboard pelanggan: hanya menampilkan pesanan milik `Auth::user()`, perubahan profil & kata sandi tervalidasi.
- Seluruh pengujian Laravel lulus (`php artisan test`) dan `npm run build` berhasil tanpa error.
