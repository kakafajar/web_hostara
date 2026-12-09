<?php

return [
    'brand' => [
        'name' => 'Hostara',
        'tagline' => 'Shared Hosting Indonesia untuk Website Anda',
        'email' => env('HOSTING_CONTACT_EMAIL', 'halo@hostara.id'),
        'whatsapp' => env('HOSTING_CONTACT_WHATSAPP', null),
        'location' => 'Indonesia',
    ],

    'features' => [
        'preview_mode' => (bool) env('HOSTING_PREVIEW_MODE', true),
        'promo_active' => (bool) env('HOSTING_PROMO_ACTIVE', false),
        'promo_text' => env('HOSTING_PROMO_TEXT', ''),
        'login_enabled' => (bool) env('HOSTING_LOGIN_ENABLED', true),
        'login_url' => env('HOSTING_LOGIN_URL', null),
        'register_url' => env('HOSTING_REGISTER_URL', null),
        'domain_api_enabled' => (bool) env('HOSTING_DOMAIN_API_ENABLED', false),
        'lead_storage_enabled' => (bool) env('HOSTING_LEAD_STORAGE_ENABLED', true),
        'whmcs_enabled' => (bool) env('HOSTING_WHMCS_ENABLED', false),
        'checkout_url' => env('HOSTING_CHECKOUT_URL', null),
    ],

    'billing_cycles' => [
        'monthly' => [
            'label' => 'Bulanan',
            'months' => 1,
            'suffix' => '/bulan',
        ],
        'yearly' => [
            'label' => 'Tahunan',
            'months' => 12,
            'suffix' => '/tahun',
        ],
    ],

    // Katalog simulasi MVP sesuai PRD.md; wajib dikonfirmasi sebelum peluncuran produksi.
    'plans' => [
        'starter' => [
            'slug' => 'starter',
            'name' => 'Starter',
            'summary' => 'Cocok untuk portfolio pribadi, tugas kuliah, atau website satu halaman.',
            'monthly_price' => 10000,
            'yearly_price' => 120000,
            'recommended' => false,
            'badge' => null,
            'specs' => [
                'websites' => '1 Website',
                'nvme' => '1 GB NVMe',
                'email' => '1 Akun Email',
                'ssl' => 'Ya (SSL Standar)',
                'backup' => 'Belum ditetapkan',
            ],
            'highlights' => [
                '1 Website aktif',
                'Penyimpanan 1 GB NVMe',
                '1 Akun email bisnis',
                'Sertifikat SSL tersedia',
                'Backup: belum ditetapkan (TBD)',
            ],
        ],
        'personal' => [
            'slug' => 'personal',
            'name' => 'Personal',
            'summary' => 'Pas untuk blog aktif, profil profesional, atau beberapa proyek ringan.',
            'monthly_price' => 20000,
            'yearly_price' => 240000,
            'recommended' => false,
            'badge' => null,
            'specs' => [
                'websites' => '3 Website',
                'nvme' => '5 GB NVMe',
                'email' => '5 Akun Email',
                'ssl' => 'Ya (SSL Standar)',
                'backup' => 'Belum ditetapkan',
            ],
            'highlights' => [
                'Hingga 3 Website aktif',
                'Penyimpanan 5 GB NVMe',
                '5 Akun email bisnis',
                'Sertifikat SSL tersedia',
                'Backup: belum ditetapkan (TBD)',
            ],
        ],
        'business' => [
            'slug' => 'business',
            'name' => 'Business',
            'summary' => 'Pilihan seimbang untuk website UMKM, katalog produk, dan email tim.',
            'monthly_price' => 35000,
            'yearly_price' => 420000,
            'recommended' => true,
            'badge' => 'Rekomendasi',
            'specs' => [
                'websites' => '10 Website',
                'nvme' => '15 GB NVMe',
                'email' => '20 Akun Email',
                'ssl' => 'Ya (SSL Standar)',
                'backup' => 'Ya (jadwal TBD)',
            ],
            'highlights' => [
                'Hingga 10 Website aktif',
                'Penyimpanan 15 GB NVMe',
                '20 Akun email bisnis',
                'Sertifikat SSL tersedia',
                'Backup tersedia (jadwal TBD)',
            ],
        ],
        'professional' => [
            'slug' => 'professional',
            'name' => 'Professional',
            'summary' => 'Dirancang untuk freelancer atau agensi yang mengelola banyak website klien.',
            'monthly_price' => 65000,
            'yearly_price' => 780000,
            'recommended' => false,
            'badge' => null,
            'specs' => [
                'websites' => '25 Website',
                'nvme' => '30 GB NVMe',
                'email' => '50 Akun Email',
                'ssl' => 'Ya (SSL Standar)',
                'backup' => 'Ya (jadwal TBD)',
            ],
            'highlights' => [
                'Hingga 25 Website aktif',
                'Penyimpanan 30 GB NVMe',
                '50 Akun email bisnis',
                'Sertifikat SSL tersedia',
                'Backup tersedia (jadwal TBD)',
            ],
        ],
    ],

    'tlds' => ['.id', '.com', '.co.id', '.my.id', '.net', '.org'],

    'technology_strip' => [
        [
            'icon' => 'hard-drive',
            'label' => 'Penyimpanan NVMe',
            'detail' => 'Alokasi storage berbasis NVMe pada setiap paket.',
        ],
        [
            'icon' => 'shield-check',
            'label' => 'Sertifikat SSL',
            'detail' => 'Dukungan enkripsi HTTPS untuk keamanan pengunjung.',
        ],
        [
            'icon' => 'sliders-horizontal',
            'label' => 'Control Panel',
            'detail' => 'Pengelolaan file, database, dan email terpusat.',
        ],
        [
            'icon' => 'server',
            'label' => 'PHP & Database',
            'detail' => 'Siap untuk website statis, CMS, maupun aplikasi PHP.',
        ],
    ],

    'benefits' => [
        [
            'icon' => 'hard-drive',
            'title' => 'Penyimpanan NVMe Terukur',
            'description' => 'Kapasitas mulai 1 GB hingga 30 GB NVMe sesuai paket yang Anda pilih tanpa biaya tersembunyi.',
        ],
        [
            'icon' => 'shield-check',
            'title' => 'Sertifikat SSL Tersedia',
            'description' => 'Setiap paket menyertakan dukungan SSL agar website dapat diakses melalui HTTPS.',
        ],
        [
            'icon' => 'sliders-horizontal',
            'title' => 'Control Panel Praktis',
            'description' => 'Kelola domain, file website, database, dan akun email dari satu antarmuka manajemen.',
        ],
        [
            'icon' => 'database-backup',
            'title' => 'Opsi Backup Paket Menengah',
            'description' => 'Paket Business dan Professional menyertakan dukungan backup dengan jadwal yang sedang difinalisasi.',
        ],
        [
            'icon' => 'mail',
            'title' => 'Email dengan Domain Sendiri',
            'description' => 'Buat alamat email bisnis mulai dari 1 hingga 50 akun sesuai kebutuhan tim Anda.',
        ],
        [
            'icon' => 'life-buoy',
            'title' => 'Konsultasi Pemilihan Paket',
            'description' => 'Kirim minat pemesanan atau hubungi kontak kami untuk memastikan paket sesuai kebutuhan website Anda.',
        ],
    ],

    'use_cases' => [
        [
            'persona' => 'Mahasiswa & Portfolio',
            'title' => 'Portfolio & Proyek Kuliah',
            'description' => 'Tampilkan karya, CV online, atau tugas akhir dengan biaya bulanan yang terjangkau.',
            'recommended_plan' => 'starter',
            'plan_label' => 'Cocok dengan Starter',
        ],
        [
            'persona' => 'Blogger',
            'title' => 'Blog & Instalasi CMS',
            'description' => 'Kelola beberapa blog pribadi atau situs konten dengan ruang penyimpanan NVMe 5 GB.',
            'recommended_plan' => 'personal',
            'plan_label' => 'Cocok dengan Personal',
        ],
        [
            'persona' => 'UMKM',
            'title' => 'Profil Usaha & Katalog',
            'description' => 'Bangun kehadiran online bisnis beserta hingga 20 akun email resmi perusahaan.',
            'recommended_plan' => 'business',
            'plan_label' => 'Cocok dengan Business',
        ],
        [
            'persona' => 'Freelancer & Developer',
            'title' => 'Banyak Website Klien',
            'description' => 'Kelola hingga 25 website klien dan database dalam satu paket dengan 30 GB NVMe.',
            'recommended_plan' => 'professional',
            'plan_label' => 'Cocok dengan Professional',
        ],
    ],

    'steps' => [
        [
            'number' => '1',
            'title' => 'Pilih Paket',
            'description' => 'Tentukan paket Starter, Personal, Business, atau Professional serta periode bulanan atau tahunan.',
        ],
        [
            'number' => '2',
            'title' => 'Tentukan Domain',
            'description' => 'Periksa status domain melalui kolom pencarian atau cantumkan nama domain yang sudah Anda siapkan.',
        ],
        [
            'number' => '3',
            'title' => 'Kirim Minat Pemesanan',
            'description' => 'Lengkapi nama, email, dan persetujuan privasi pada formulir ringkasan paket di halaman ini.',
        ],
        [
            'number' => '4',
            'title' => 'Aktivasi Bertahap',
            'description' => 'Pada tahap MVP, tim mengonfirmasi minat Anda secara manual. Aktivasi otomatis menunggu integrasi billing Fase 2.',
        ],
    ],

    'faqs' => [
        [
            'question' => 'Apa itu shared hosting?',
            'answer' => 'Shared hosting adalah layanan hosting di mana beberapa website berbagi sumber daya server yang sama. Skema ini membuat biaya lebih hemat dan pengelolaan lebih praktis untuk website baru maupun berkembang.',
        ],
        [
            'question' => 'Paket apa yang cocok untuk portfolio atau tugas kuliah?',
            'answer' => 'Paket Starter dapat menjadi pilihan awal karena menyediakan 1 website, 1 GB NVMe, 1 akun email, dan SSL, sesuai dengan kapasitas simulasi yang tercantum.',
        ],
        [
            'question' => 'Apakah pendaftaran domain sudah termasuk dalam paket?',
            'answer' => 'Ketersediaan promo atau bundel domain bergantung pada kebijakan dan integrasi registrar yang dikonfirmasi saat peluncuran resmi.',
        ],
        [
            'question' => 'Apakah sertifikat SSL sudah tersedia di semua paket?',
            'answer' => 'Ya, seluruh paket dari Starter hingga Professional pada katalog ini mencantumkan ketersediaan sertifikat SSL.',
        ],
        [
            'question' => 'Apakah paket bisa di-upgrade di kemudian hari?',
            'answer' => 'Kebijakan dan prosedur upgrade paket akan diumumkan secara rinci bersamaan dengan aktivasi sistem billing pada Fase 2.',
        ],
        [
            'question' => 'Bagaimana proses aktivasi dan pembayaran saat ini?',
            'answer' => 'Halaman ini berada pada tahap MVP sehingga belum memproses pembayaran langsung atau provisioning otomatis. Anda dapat mengirim minat pemesanan untuk ditindaklanjuti saat sistem billing siap.',
        ],
    ],
];
