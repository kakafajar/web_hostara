# Product Requirements Document — NexaHost

Status: Draft MVP | Bahasa: Indonesia | Brand sementara: NexaHost

## 1. Ringkasan produk
Landing page penjualan shared hosting untuk pasar Indonesia. Referensi struktur: https://www.rumahweb.com/ dan https://www.rumahweb.com/hosting-murah/. Adaptasi pola navigasi, promosi, pencarian domain dan informasi produk tanpa menyalin logo, aset, teks atau identitas visual pihak lain.

## 2. Tujuan dan metrik
- Membantu pengunjung memahami perbedaan paket dan memilih paket yang cocok.
- Mengarahkan pengguna ke pemesanan atau konsultasi yang benar-benar tersedia.
- Ukur klik CTA, pemilihan paket, pencarian domain, dan konversi checkout apabila integrasi tersedia. Target awal usulan: LCP <= 2,5 detik, CLS <= 0,1, INP <= 200 ms pada persentil ke-75 setelah data lapangan tersedia.

## 3. Persona
- Mahasiswa: portfolio dan proyek kuliah dengan anggaran terbatas.
- UMKM: profil perusahaan, katalog, email bisnis.
- Freelancer/developer: beberapa website klien dengan kebutuhan PHP dan database.
- Blogger: instalasi CMS sederhana.

## 4. Scope
MVP: satu landing page publik, data paket terpusat, navigasi anchor, pilihan periode, perbandingan paket, form minat pemesanan, pencarian domain dengan status integrasi yang jujur, FAQ dan tautan kontak. Tidak termasuk panel pelanggan, pembayaran nyata, registrasi domain, provisioning, autentikasi, atau dashboard admin. Fase 2: billing WHMCS atau backend order, payment gateway, registrar, WHM/cPanel provisioning, portal pelanggan.

## 5. Functional requirements
| ID | Requirement | Acceptance criteria |
|---|---|---|
| FR01 | Promo bar dan navbar | Menu desktop dan mobile berfungsi, tautan menuju section nyata; promo hanya tampil bila aktif. |
| FR02 | Hero | Headline, harga dengan periode yang jelas, CTA menuju pricing, ilustrasi ringan. |
| FR03 | Domain search | Input label, ekstensi, validasi server dan client; jika API tidak tersedia tampilkan status belum terhubung, bukan hasil palsu. |
| FR04 | Trust section | Hanya tampilkan teknologi/partner dan statistik yang sudah terverifikasi. |
| FR05 | Pricing | Empat paket, harga IDR, pilihan bulanan/tahunan, total tagihan dan renewal jika tersedia; tanpa diskon fiktif. |
| FR06 | Comparison | Bandingkan kapasitas, jumlah website, email, SSL dan backup; mobile dapat scroll dengan label jelas. |
| FR07 | Benefits | Jelaskan storage, keamanan, control panel dan support sesuai layanan aktual. |
| FR08 | Use cases | Tautkan persona ke paket yang sesuai. |
| FR09 | How it works | Pilih paket, domain, pesan, aktivasi; jelaskan bahwa aktivasi bergantung integrasi. |
| FR10 | Testimonials | Sembunyikan section sampai testimoni asli dan izin tersedia. |
| FR11 | FAQ | Accordion dapat dioperasikan keyboard dan screen reader. |
| FR12 | Order interest | Pilih paket dan periode; ringkasan order; form nama/email/domain opsional; validasi, CSRF dan rate limit. Jika penyimpanan belum aktif, jangan klaim berhasil. |
| FR13 | Final CTA dan footer | CTA kembali ke pricing; kontak, kebijakan dan tautan legal aktual. Jangan gunakan link mati. |
| FR14 | Login | Hanya tampil jika portal pelanggan sudah ada. |

## 6. Katalog paket (data simulasi)
| Paket | Bulanan | Tahunan (12x, tanpa diskon) | Website | NVMe | Email | SSL | Backup |
|---|---:|---:|---:|---:|---:|---|---|
| Starter | 10000 | 120000 | 1 | 1 GB | 1 | Ya | Belum ditetapkan |
| Personal | 20000 | 240000 | 3 | 5 GB | 5 | Ya | Belum ditetapkan |
| Business | 35000 | 420000 | 10 | 15 GB | 20 | Ya | Ya (jadwal TBD) |
| Professional | 65000 | 780000 | 25 | 30 GB | 50 | Ya | Ya (jadwal TBD) |

Seluruh angka dan spesifikasi harus dikonfirmasi pemilik bisnis sebelum publikasi. Business diberi label “Rekomendasi”, bukan klaim penjualan terpopuler. CPU, RAM, inode, bandwidth, batas penggunaan, lokasi server, SLA, pajak, renewal, refund, dukungan dan harga domain masih TBD; jangan mengarang. Format mata uang id-ID. Hitung harga di server dari katalog, bukan dari input harga pengguna.

## 7. User flow
Pengunjung → hero → pricing → pilih periode → pilih paket → ringkasan → masukkan data kontak/domain → kirim minat (jika penyimpanan aktif) → konfirmasi. Jika WHMCS aktif, CTA mengarah ke URL order yang dikonfigurasi. Jangan menampilkan status lunas/aktif pada MVP.

## 8. Arsitektur teknis
Laravel + Blade + Tailwind CSS + Alpine.js + Vite + Lucide Icons. Gunakan versi dependensi yang kompatibel dengan proyek. MySQL opsional untuk form minat; katalog MVP di config/hosting.php. Pisahkan komponen dan aset, tanpa CSS/JS inline yang tidak perlu.

```text
app/Http/Controllers/LandingController.php
app/Http/Controllers/LeadController.php
app/Http/Controllers/DomainController.php
app/Http/Requests/StoreLeadRequest.php
config/hosting.php
resources/views/layouts/app.blade.php
resources/views/landing/index.blade.php
resources/views/components/landing/*.blade.php
resources/css/app.css
resources/js/app.js
routes/web.php
tests/Feature/
```

Routes: GET /; GET /domain/check (hanya jika integrasi tersedia); POST /leads (jika form aktif). Gunakan anchor #hosting, #domain, #fitur, #faq. Data konfigurasi meliputi brand, kontak, pricing, periode, feature flags, checkout URL, domain provider dan promo aktif.

## 9. Data model opsional
`leads`: id, name, email, plan_slug, billing_cycle, domain nullable, consent_at, status (new/contacted/closed), created_at, updated_at. Tidak menyimpan data pembayaran. Validasi plan_slug dan billing_cycle terhadap konfigurasi. Kebijakan retensi data ditentukan sebelum peluncuran. Jika DB belum digunakan, matikan form submission atau arahkan ke kanal kontak nyata.

## 10. Integrasi fase 2
WHMCS untuk billing/order dan provisioning module; atau backend sendiri dengan payment gateway, registrar dan WHM API. Simpan kredensial server-side di env; verifikasi webhook, gunakan idempotency, retry dan audit log; provisioning hanya setelah pembayaran terverifikasi. Jangan memasukkan API key ke frontend. Tentukan tanggung jawab billing agar tidak ada dua sumber status pembayaran.

## 11. Non-functional requirements
Responsive 360–1440+ px, WCAG 2.2 AA sebagai target, keyboard navigation, semantic HTML, reduced motion, optimasi gambar WebP/AVIF, lazy-load di bawah fold, SEO title/description, Open Graph, canonical, sitemap/robots sesuai deployment. Structured data hanya untuk informasi nyata. HTTPS, CSRF, validasi, escaping, rate limiting, akses DB minimum, env secrets, consent dan privacy notice.

## 12. Testing dan definition of done
- Semua anchor, navbar mobile, periode, pricing, FAQ, form dan fallback integrasi diuji.
- Uji harga total/renewal, input tidak valid, manipulasi plan, rate limit, dan kegagalan provider.
- Uji layar 360, 390, 768, 1024, 1440 px; tidak ada overflow global.
- Uji keyboard, focus ring, kontras, label form, reduced motion.
- Build production berhasil, test Laravel lulus, tidak ada error console, README dan .env.example tersedia tanpa secret.
- Konten dummy diberi label preview atau disembunyikan pada produksi; tidak ada klaim, logo partner, testimoni, diskon atau jaminan yang tidak disetujui.

## 13. Instruksi AI coding agent
Baca PRD.md dan design.md sebelum coding. Implementasikan layout dan komponen dahulu, lalu katalog/interaction, form opsional dan pengujian. Gunakan data terpusat, komponen reusable, semantic HTML. Jangan memperluas scope ke provisioning/payment tanpa persetujuan. Dokumentasikan keputusan dan konfigurasi yang masih TBD. Jika repository sudah ada, pertahankan struktur dan versi dependensinya; jangan menimpa kode yang tidak relevan.
