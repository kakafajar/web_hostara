<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', ($brand['name'] ?? 'Hostara') . ' - Shared Hosting Indonesia untuk Website Anda')</title>
    <meta name="description" content="@yield('meta_description', 'Layanan shared hosting dengan penyimpanan NVMe, SSL, dan pilihan paket fleksibel untuk mahasiswa, blogger, UMKM, dan developer di Indonesia.')">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', ($brand['name'] ?? 'Hostara') . ' - Shared Hosting Indonesia')">
    <meta property="og:description" content="@yield('meta_description', 'Layanan shared hosting dengan penyimpanan NVMe, SSL, dan pilihan paket fleksibel.')">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    </noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-[#101828] antialiased">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-[#7047EB] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white"
    >
        Langsung ke konten utama
    </a>

    @yield('content')
</body>
</html>
