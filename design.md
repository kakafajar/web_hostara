# Design System & UI Specification — NexaHost

Referensi: https://www.rumahweb.com/ dan https://www.rumahweb.com/hosting-murah/. Interpretasi struktur berdasarkan konten publik, bukan salinan pixel-perfect. Brand, palet dan layout adalah rancangan baru. Gunakan bersama PRD.md.

## 1. Visual direction
Modern, ringan, terpercaya, conversion-oriented. Dominasi putih, aksen violet, headline navy, ilustrasi server isometrik orisinal. Hindari gradien berlebihan, efek glassmorphism, animasi terus-menerus, card bertumpuk, dan ilustrasi yang menghalangi CTA.

## 2. Design tokens
```css
:root {
  --primary: #7047EB;
  --primary-hover: #5935C9;
  --secondary: #4F46E5;
  --navy: #101828;
  --muted: #475467;
  --background: #F8FAFC;
  --surface: #FFFFFF;
  --border: #E4E7EC;
  --success: #16A34A;
  --error: #B42318;
  --tint: #F3EFFF;
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 20px;
  --shadow: 0 8px 28px rgba(16,24,40,.07);
}
```
Typography: Plus Jakarta Sans, fallback system sans-serif. H1 56/64 desktop, 34/42 mobile, weight 800; H2 36/44 desktop, 28/36 mobile, weight 700; H3 22/30 weight 700; body 16/26; caption 14/22. Spacing scale 4, 8, 12, 16, 24, 32, 48, 64, 80, 96 px. Container max 1200px; gutters 24px desktop, 16px mobile. Desktop 12 columns, tablet 8, mobile 4. Section spacing 80–96px desktop, 48–56px mobile. Test contrast; use darker green for small text on white.

## 3. Wireframe desktop
```text
[ Promo bar — optional, verified promotion ]
[ Logo     Hosting Domain Fitur FAQ       Login | Pilih Hosting ]
[ Headline + subcopy + price + CTA      | Original server artwork ]
[             Domain search field + TLD + Cek Domain             ]
[                   Verified technology strip                     ]
[                  Pilih Paket Hosting Anda                       ]
[                    Bulanan / Tahunan                            ]
[ Starter ] [ Personal ] [ Business (recommended) ] [ Professional ]
[                     Compare plans table                         ]
[                  Feature grid 3 x 2                              ]
[ Artwork / why choose us text ]
[ Use case cards ]
[ Step 1  →  Step 2  →  Step 3  →  Step 4 ]
[ Verified testimonials — optional ]
[ FAQ accordion ]
[ Violet final CTA ]
[ Dark navy footer ]
```

## 4. Section specifications
| Section | Layout dan detail |
|---|---|
| Promo bar | Tinggi minimum 36px, violet gelap, teks putih, link ke pricing. Sembunyikan jika tidak ada promo valid. |
| Navbar | 72px desktop, 64px mobile, sticky, white, border bawah. Logo wordmark orisinal. Link anchor, CTA solid. Login conditional. |
| Hero | 2 kolom 55/45, min-height sekitar 480px desktop, background tint/white. Eyebrow “Shared Hosting”; H1 “Onlinekan Ide Besarmu dengan Hosting yang Tepat”; subcopy singkat; harga mulai Rp10.000/bulan hanya preview sampai disetujui; CTA “Pilih Hosting” dan “Bandingkan Paket”. Ilustrasi server kanan. |
| Domain | Surface putih, border dan shadow ringan, heading “Temukan domain untuk website Anda”, input + ekstensi + CTA. Hasil inline: idle/loading/success/unavailable/error/not-configured. Jangan simulasi ketersediaan sebagai fakta. |
| Trust | Logo teknologi asli berizin atau ikon fitur generik terverifikasi. Tidak mengarang jumlah pelanggan atau sertifikasi. |
| Pricing | Heading center, toggle periode, 4 kolom, card padding 24px, radius 16px. Business border primary 2px dengan label rekomendasi. Harga 32px; periode dan total tagihan eksplisit. Tombol konsisten; daftar fitur dengan ikon check. |
| Comparison | Tabel header dengan nama paket; kolom fitur kiri, nilai center; sticky kolom fitur jika memungkinkan; scroll horizontal hanya dalam tabel. |
| Features | 3x2 desktop, ikon outline 24px dalam tile tint 48px; NVMe, SSL, control panel, backup, email, keamanan/support jika terverifikasi. |
| Why us | Ilustrasi kiri, teks kanan, daftar manfaat yang terbukti; tidak ada klaim uptime tanpa SLA. |
| Use cases | 4 card ringan: Portfolio, Blog, UMKM, Developer; CTA ke paket sesuai. |
| How it works | 4 langkah bernomor; pilih paket, tentukan domain, pesan, aktivasi. Tunjukkan status MVP secara jelas. |
| Testimonials | 3 card hanya jika data asli; tidak gunakan avatar palsu atau rating buatan. |
| FAQ | Max-width 800px; accordion border-bottom, satu atau beberapa panel terbuka, ikon plus/minus. |
| Final CTA | Violet background, heading putih, tombol putih berteks violet, aksen grafis halus. |
| Footer | Navy, 4 kolom: brand, produk, bantuan, legal. Kontak dan payment logo hanya jika tersedia/berizin. |

## 5. Komponen dan states
- Button primary: tinggi 48px, padding horizontal 24px, radius 10px, white text; hover dark violet; focus-visible ring 2px dengan offset; disabled opacity dan cursor. Secondary: outline violet. Loading: spinner + label, cegah klik ganda.
- Form input: min-height 48px, label di luar input, placeholder sebagai contoh; error merah dengan pesan yang jelas, aria-describedby; jangan gunakan warna sebagai satu-satunya sinyal.
- Billing toggle: dua pilihan accessible, default bulanan, ubah harga/total seluruh card serentak. Tahunan tanpa klaim hemat jika tarif sama.
- Pricing card: judul, deskripsi, harga, total/renewal, CTA, divider, fitur; gunakan flex agar CTA sejajar desktop. Detail belum tersedia ditandai TBD hanya pada preview.
- Mobile nav: tombol menu dengan aria-expanded, panel bawah navbar, tutup saat memilih link/Escape.
- FAQ: button + panel dengan aria-expanded/aria-controls, animasi singkat opsional.
- Order form: ringkasan paket, periode, nama/email/domain opsional, persetujuan privasi; state validasi, loading, error dan success nyata.

## 6. Responsive behavior
<640px: navbar hamburger, hero stack dengan teks dahulu, domain form stack, pricing 1 kolom, features 1 kolom, footer 1–2 kolom. 640–1023px: pricing 2 kolom, features 2 kolom, hero stack atau 2 kolom jika cukup. >=1024px: hero split, pricing 4 kolom, features 3 kolom, footer 4 kolom. Minimum target sentuh 44px, hindari horizontal overflow kecuali comparison table. Jangan menyembunyikan harga, periode atau ketentuan pada mobile.

## 7. Copywriting dan FAQ
Tone: ramah, profesional, jelas, hindari jargon tanpa penjelasan. Gunakan “Anda” konsisten.
- Apa itu shared hosting? Layanan hosting yang menggunakan sumber daya server bersama pelanggan lain.
- Paket apa untuk portfolio? Starter sebagai contoh awal, sesuai kapasitas aktual.
- Apakah domain termasuk? Tergantung paket dan promosi yang dikonfirmasi.
- Apakah SSL tersedia? Sesuai spesifikasi paket aktual.
- Apakah bisa upgrade? Jelaskan setelah kebijakan upgrade tersedia.
- Bagaimana aktivasi dan pembayaran? Tergantung sistem billing yang tersedia; MVP menerima minat pemesanan bila dikonfigurasi.

## 8. Asset dan motion
Gunakan ilustrasi server orisinal atau berlisensi, rasio 4:3, WebP/AVIF, dimensi eksplisit. Lucide outline icons dengan stroke konsisten. Jangan hotlink aset Rumahweb atau menyalin logonya. Motion 150–250ms untuk hover dan accordion; hormati prefers-reduced-motion. Hindari carousel autoplay.

## 9. Instruksi implementasi AI agent
Implementasikan setiap section sebagai Blade component/partial terpisah, Tailwind utility dan token CSS terpusat, Alpine untuk toggle/menu/FAQ. Jangan gunakan inline style kecuali kebutuhan dinamis yang terjustifikasi. Data paket dari config/hosting.php. Gunakan tautan anchor nyata, bukan href="#". Jangan membuat tombol tidak berfungsi. Buat preview mode yang menandai data demo dan production mode yang menyembunyikan klaim tidak terverifikasi. Uji semua breakpoint, focus, contrast, build dan aksesibilitas. Ikuti PRD untuk batasan backend, integrasi dan data. Jangan menyalin kode sumber referensi.

## 10. Admin Dashboard UI Specification
Mengadopsi struktur dashboard modern dengan sidebar berwarna di kiri dan area konten putih bersih di kanan, tetap menggunakan identitas visual Hostara:
- **Sidebar Kiri**: Lebar 240px pada desktop (menjadi drawer slide-over pada mobile dengan tombol menu `aria-expanded` dan tutup `Escape`), latar solid `--primary` (`#7047EB`), wordmark Hostara putih di atas. Item navigasi aktif memakai gaya tab cutout putih (`bg-white text-[#7047EB] rounded-l-full`) yang menyatu dengan panel konten utama; item non-aktif memakai teks putih `text-white/85`.
- **Area Konten Utama**: Latar putih bersih (`#FFFFFF`) di dalam frame lembut `#F8FAFC`. Header halaman menampilkan `<h1>` judul menu, subjudul jumlah data nyata dari database, serta profil admin dan tautan kembali ke website publik.
- **Tab Filter & Tabel Kartu Terpisah**: Tab filter status bergaya underline (garis bawah aktif `--primary` `#7047EB`). Daftar data menggunakan baris kartu terpisah (`border-spacing-y`, `rounded-[12px]`, border `#E4E7EC`) dengan sorotan aktif/hover `#7047EB` berteks putih untuk baris yang sedang dipilih atau disorot kursor, indikator status dengan titik warna + teks yang jelas, dan tombol aksi nyata (edit, ubah status, lihat detail).
- **Kejujuran Data**: Kartu ringkasan hanya menampilkan metrik nyata dari database (tanpa grafik atau angka fiktif), dan setiap tabel wajib memiliki empty state yang jelas.
