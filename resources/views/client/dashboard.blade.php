<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Darul — Wedding Organizer ERP & Client / WO Portal</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased selection:bg-blue-100 selection:text-blue-900 overflow-x-hidden">

    <!-- 1. TOP NAVBAR / HEADER -->
    <header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200/80 px-3 sm:px-5 flex items-center justify-between gap-3">
        <!-- Kiri: Hamburger + Logo Gedung/Kantor + Brand -->
        <div class="flex items-center gap-3 min-w-fit">
            <button id="sidebarToggle" type="button" aria-label="Toggle Sidebar" class="p-2 rounded-full text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            <div class="flex items-center gap-2.5 select-none">
                <!-- Logo Ikon Gedung/Kantor Biru Tua -->
                <div class="w-9 h-9 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center shadow-2xs">
                    <i data-lucide="building-2" class="w-5 h-5 text-[#0A2463]"></i>
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center gap-1.5">
                        <span class="font-bold text-[15px] tracking-tight text-slate-900 leading-none">CV Darul</span>
                        <span class="px-1.5 py-0.5 text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200/70 rounded-full leading-none">Workspace</span>
                    </div>
                    <span class="text-[11px] text-slate-500 font-medium mt-0.5 leading-none">Client / WO Portal</span>
                </div>
            </div>
        </div>

        <!-- Tengah: Search Bar (#F1F3F4) -->
        <div class="hidden md:flex flex-1 max-w-xl mx-4">
            <div class="relative w-full group">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input
                    id="searchInput"
                    type="text"
                    placeholder="Telusuri pesanan WO, stok gudang, armada truk, atau invoice..."
                    class="w-full bg-[#F1F3F4] hover:bg-slate-200/70 focus:bg-white text-[13px] text-slate-700 placeholder-slate-400 pl-10 pr-14 py-2 rounded-full border border-transparent focus:border-blue-300 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                >
                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                    <span class="px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 bg-white border border-slate-200/90 rounded-md shadow-2xs">ERP</span>
                </div>
            </div>
        </div>

        <!-- Kanan: Pill Peran, Lonceng (3), Grid 9 Titik, Avatar Merah 'C' -->
        <div class="flex items-center gap-1.5 sm:gap-2.5 min-w-fit">
            <!-- Pill Putih Peran -->
            <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200/90 text-[12px] font-medium text-blue-600 shadow-2xs select-none">
                <i data-lucide="arrow-left-right" class="w-3.5 h-3.5 text-blue-500"></i>
                <span>Peran: <strong class="font-semibold">Citra Wedding Organizer</strong></span>
            </div>

            <!-- Lonceng Notifikasi dengan Titik Merah & Angka 3 -->
            <button type="button" aria-label="Notifikasi" class="relative p-2 rounded-full text-slate-600 hover:bg-slate-100 transition-colors">
                <i data-lucide="bell" class="w-[18px] h-[18px]"></i>
                <span class="absolute top-1 right-1 min-w-[16px] h-4 px-1 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">3</span>
            </button>

            <!-- App Launcher Grid 9 Titik -->
            <button type="button" aria-label="App Launcher" class="hidden sm:flex p-2 rounded-full text-slate-600 hover:bg-slate-100 transition-colors">
                <i data-lucide="grip" class="w-[18px] h-[18px]"></i>
            </button>

            <!-- Avatar Lingkaran Merah Bertuliskan 'C' -->
            <div class="p-0.5 rounded-full bg-gradient-to-tr from-red-600 via-rose-500 to-amber-500 shadow-2xs select-none">
                <div class="w-8 h-8 rounded-full bg-red-600 text-white font-bold text-xs flex items-center justify-center border-2 border-white">
                    C
                </div>
            </div>
        </div>
    </header>

    <!-- Backdrop Mobile Sidebar -->
    <div id="mobileBackdrop" class="fixed inset-0 bg-slate-900/30 backdrop-blur-[1px] z-30 hidden lg:hidden transition-opacity"></div>

    <!-- MAIN LAYOUT -->
    <div class="flex min-h-[calc(100vh-4rem)]">

        <!-- 2. LEFT SIDEBAR -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 top-16 lg:top-0 z-40 w-64 bg-white border-r border-slate-200/80 flex flex-col justify-between transition-transform duration-200 ease-out -translate-x-full lg:translate-x-0 shrink-0">
            <!-- Bagian Atas Sidebar: Tombol CTA + Navigasi Visual -->
            <div class="p-3.5">
                <!-- Tombol Utama '+ Pesan Baru WO' (#C2E7FF, teks #001D35) -->
                <a href="{{ route('client.catalog') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-5 py-3 rounded-2xl bg-[#C2E7FF] hover:bg-[#b1defc] active:scale-[0.99] text-[#001D35] font-semibold text-[13.5px] shadow-sm shadow-blue-900/5 transition-all cursor-pointer">
                    <i data-lucide="plus" class="w-5 h-5 stroke-[2.2]"></i>
                    <span>Pesan Baru WO</span>
                </a>

                <!-- Menu Navigasi (Tampilan Visual Saja) -->
                <nav class="mt-5 space-y-1" aria-label="Menu Navigasi">
                    <!-- Aktif: Beranda Klien (#D3E3FD) -->
                    <a href="{{ route('client.dashboard') }}" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-full text-[13.5px] font-bold bg-[#D3E3FD] text-[#001D35] transition-colors">
                        <i data-lucide="home" class="w-[18px] h-[18px] text-[#0A2463] shrink-0"></i>
                        <span>Beranda Klien</span>
                    </a>

                    <a href="{{ route('client.catalog') }}" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-full text-[13.5px] font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 transition-colors">
                        <i data-lucide="shopping-cart" class="w-[18px] h-[18px] shrink-0"></i>
                        <span>Pesan Perlengkapan</span>
                    </a>

                    <a href="{{ route('client.tracking') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-full text-[13.5px] font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 transition-colors">
                        <div class="flex items-center gap-3">
                            <i data-lucide="truck" class="w-[18px] h-[18px] shrink-0"></i>
                            <span>Pesanan &amp; Lacak</span>
                        </div>
                        <span class="px-2 py-0.5 text-[11px] font-bold bg-rose-100 text-rose-600 rounded-full">3</span>
                    </a>

                    <a href="{{ route('client.invoices') }}" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-full text-[13.5px] font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 transition-colors">
                        <i data-lucide="file-text" class="w-[18px] h-[18px] shrink-0"></i>
                        <span>Invoice &amp; Tagihan</span>
                    </a>

                    <a href="{{ route('client.profile') }}" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-full text-[13.5px] font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 transition-colors">
                        <i data-lucide="building-2" class="w-[18px] h-[18px] shrink-0"></i>
                        <span>Profil Mitra WO</span>
                    </a>
                </nav>
            </div>

            <!-- Bagian Bawah Sidebar: Kesiapan Inventaris LIFO -->
            <div class="p-4 border-t border-slate-200/80 bg-slate-50/40">
                <div class="flex items-center gap-2 text-slate-800 font-semibold text-[12px]">
                    <i data-lucide="database" class="w-4 h-4 text-blue-600 shrink-0"></i>
                    <span>Kesiapan Inventaris LIFO</span>
                </div>

                <!-- Progress Bar Tipis Biru Penuh 98% -->
                <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden mt-2.5">
                    <div class="h-full bg-blue-600 rounded-full" style="width: 98%;"></div>
                </div>

                <p class="text-[11px] text-slate-600 font-medium mt-2">
                    1.254 dari 1.284 unit siap sewa (98%)
                </p>

                <div class="flex items-center gap-1.5 mt-2 pt-2 border-t border-slate-200/60 text-[10px] text-slate-400">
                    <i data-lucide="info" class="w-3 h-3 shrink-0"></i>
                    <span>CV Darul ERP v2.6 • SDD &amp; SRS Compliant</span>
                </div>
            </div>
        </aside>

        <!-- 3. KONTEN UTAMA DASHBOARD (BERANDA KLIEN) -->
        <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full space-y-7">

            <!-- Mobile Search Bar -->
            <div class="md:hidden">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input
                        id="mobileSearchInput"
                        type="text"
                        placeholder="Telusuri pesanan WO, stok gudang..."
                        class="w-full bg-[#F1F3F4] text-[13px] text-slate-700 placeholder-slate-400 pl-10 pr-12 py-2.5 rounded-full border border-slate-200 focus:bg-white focus:border-blue-400 outline-none"
                    >
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 bg-white border border-slate-200 rounded-md">ERP</span>
                </div>
            </div>

            <!-- Hero Banner Gradasi Biru (#0A2463 ke #0052D4) -->
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0A2463] to-[#0052D4] p-6 sm:p-8 text-white shadow-md shadow-blue-950/10">
                <!-- Dekorasi Cahaya Halus -->
                <div class="pointer-events-none absolute -right-16 -top-24 w-80 h-80 rounded-full bg-white/10 blur-2xl"></div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <!-- Sisi Kiri Banner -->
                    <div class="max-w-xl">
                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-slate-950/30 backdrop-blur-xs border border-white/15 text-[10.5px] font-bold tracking-wider uppercase text-blue-50">
                            PREMIUM PARTNER • CITRA WEDDING ORGANIZER
                        </div>

                        <h1 class="mt-3.5 text-2xl sm:text-[28px] font-bold tracking-tight text-white leading-snug">
                            Butuh Perlengkapan Acara Mendadak?
                        </h1>

                        <p class="mt-2 text-[13.5px] sm:text-sm text-blue-100/90 leading-relaxed">
                            Pesan langsung melalui katalog terintegrasi kami. Tim logistik CV Darul siapkan, kirim, dan pasang dalam waktu 24 jam.
                        </p>

                        <div class="mt-5">
                            <a href="{{ route('client.catalog') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white hover:bg-blue-50 active:scale-[0.99] text-[#0A2463] font-semibold text-[13.5px] shadow-sm transition-all cursor-pointer">
                                <span>Pesan Baru Sekarang →</span>
                            </a>
                        </div>
                    </div>

                    <!-- Sisi Kanan Banner: 3 Kartu Statistik Glassmorphism -->
                    <div class="grid grid-cols-3 gap-2.5 sm:gap-3.5 shrink-0">
                        <!-- Kartu 1 -->
                        <div class="w-full sm:w-28 md:w-32 py-4 px-3 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 flex flex-col items-center justify-center text-center">
                            <span class="text-xl sm:text-2xl font-bold text-white tracking-tight">42</span>
                            <span class="text-[11px] text-blue-100/85 font-medium mt-1">Total Pesanan</span>
                        </div>

                        <!-- Kartu 2 -->
                        <div class="w-full sm:w-28 md:w-32 py-4 px-3 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 flex flex-col items-center justify-center text-center">
                            <span class="text-xl sm:text-2xl font-bold text-white tracking-tight">38</span>
                            <span class="text-[11px] text-blue-100/85 font-medium mt-1">Event Selesai</span>
                        </div>

                        <!-- Kartu 3 -->
                        <div class="w-full sm:w-28 md:w-32 py-4 px-3 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 flex flex-col items-center justify-center text-center">
                            <div class="flex items-center gap-1 text-xl sm:text-2xl font-bold text-white tracking-tight">
                                <span>4.9</span>
                                <i data-lucide="star" class="w-5 h-5 text-amber-400 fill-amber-400 shrink-0"></i>
                            </div>
                            <span class="text-[11px] text-blue-100/85 font-medium mt-1">Rating Mitra</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section: Pesanan Sedang Berjalan -->
            <section>
                <!-- Section Header -->
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-[16px] sm:text-[17px] font-bold text-slate-900 tracking-tight">
                        Pesanan Sedang Berjalan
                    </h2>
                    <a href="#semua-pesanan" onclick="return false;" class="inline-flex items-center gap-1 text-[12.5px] font-semibold text-blue-600 hover:text-blue-700 transition-colors">
                        <span>Lihat Semua →</span>
                    </a>
                </div>

                <!-- Grid 2 Kolom Berisi 3 Kartu Pesanan -->
                <div id="ordersGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">

                    <!-- Kartu 1: #ORD-982 -->
                    <article data-search="#ORD-982 Pernikahan Risa & Aldi Hotel Mulia Senayan Menunggu Review" class="order-card bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] hover:shadow-md hover:border-blue-200/80 transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11.5px] font-bold text-blue-600 tracking-wide">#ORD-982</span>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/70">
                                    Menunggu Review
                                </span>
                            </div>

                            <h3 class="mt-2.5 text-[15.5px] font-bold text-slate-900 leading-snug">
                                Pernikahan Risa &amp; Aldi
                            </h3>

                            <div class="mt-1.5 flex items-center gap-1.5 text-[12px] text-slate-500">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                                <span class="truncate">2026-06-29 &bull; Hotel Mulia, Senayan</span>
                            </div>
                        </div>

                        <div>
                            <hr class="my-4 border-slate-100">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-[14.5px] font-bold text-slate-900">
                                    Rp 13.750.000
                                </span>
                                <button type="button" onclick="openLogisticsModal('ORD-982')" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-600 font-semibold text-[12px] transition-colors cursor-pointer">
                                    <span>Lacak Logistik →</span>
                                </button>
                            </div>
                        </div>
                    </article>

                    <!-- Kartu 2: #ORD-042 -->
                    <article data-search="#ORD-042 Resepsi Grand Ballroom Jakarta Pusat Dalam Pengiriman" class="order-card bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] hover:shadow-md hover:border-blue-200/80 transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11.5px] font-bold text-blue-600 tracking-wide">#ORD-042</span>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200/70">
                                    Dalam Pengiriman
                                </span>
                            </div>

                            <h3 class="mt-2.5 text-[15.5px] font-bold text-slate-900 leading-snug">
                                Resepsi Grand Ballroom
                            </h3>

                            <div class="mt-1.5 flex items-center gap-1.5 text-[12px] text-slate-500">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                                <span class="truncate">2026-06-25 &bull; Grand Ballroom, Jakarta Pusat</span>
                            </div>
                        </div>

                        <div>
                            <hr class="my-4 border-slate-100">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-[14.5px] font-bold text-slate-900">
                                    Rp 9.250.000
                                </span>
                                <button type="button" onclick="openLogisticsModal('ORD-042')" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-600 font-semibold text-[12px] transition-colors cursor-pointer">
                                    <span>Lacak Logistik →</span>
                                </button>
                            </div>
                        </div>
                    </article>

                    <!-- Kartu 3: #ORD-015 (Baris Kedua Kolom Kiri) -->
                    <article data-search="#ORD-015 Pernikahan Budi & Ani Gedung Sate Convention Bandung Dikonfirmasi" class="order-card bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] hover:shadow-md hover:border-blue-200/80 transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11.5px] font-bold text-blue-600 tracking-wide">#ORD-015</span>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200/70">
                                    Dikonfirmasi
                                </span>
                            </div>

                            <h3 class="mt-2.5 text-[15.5px] font-bold text-slate-900 leading-snug">
                                Pernikahan Budi &amp; Ani
                            </h3>

                            <div class="mt-1.5 flex items-center gap-1.5 text-[12px] text-slate-500">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                                <span class="truncate">2026-07-10 &bull; Gedung Sate Convention, Bandung</span>
                            </div>
                        </div>

                        <div>
                            <hr class="my-4 border-slate-100">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-[14.5px] font-bold text-slate-900">
                                    Rp 8.200.000
                                </span>
                                <button type="button" onclick="openLogisticsModal('ORD-015')" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-600 font-semibold text-[12px] transition-colors cursor-pointer">
                                    <span>Lacak Logistik →</span>
                                </button>
                            </div>
                        </div>
                    </article>

                </div>

                <!-- Pesan Saat Pencarian Tidak Ditemukan -->
                <div id="emptyState" class="hidden bg-white rounded-2xl border border-slate-200/80 p-8 text-center">
                    <p class="text-sm font-semibold text-slate-700">Pesanan tidak ditemukan</p>
                    <p class="text-xs text-slate-500 mt-1">Coba kata kunci lain seperti <span class="font-medium text-slate-700">#ORD-982</span> atau <span class="font-medium text-slate-700">Risa &amp; Aldi</span>.</p>
                </div>
            </section>

        </main>
    </div>

    <!-- 4. MODAL LOGISTIK & OPERASIONAL PROYEK -->
    <div id="logisticsModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/45 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="logisticsModalTitle">
        <div class="w-full max-w-lg rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
            <!-- Header Modal -->
            <div class="px-6 pt-6 pb-2 flex items-start justify-between gap-4">
                <div>
                    <span id="modalOrderCode" class="text-[12px] font-bold text-blue-600 tracking-wide block">#ORD-982</span>
                    <h2 id="logisticsModalTitle" class="text-[19px] font-bold text-slate-900 tracking-tight mt-0.5">
                        Logistik &amp; Operasional Proyek
                    </h2>
                </div>
                <button id="closeLogisticsModalBtn" type="button" aria-label="Tutup modal" class="p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Body Modal -->
            <div class="px-6 py-4 max-h-[75vh] overflow-y-auto space-y-5">
                <!-- Info Ringkasan Proyek -->
                <div class="rounded-2xl bg-slate-50/90 border border-slate-200/80 px-4 py-3.5 space-y-3">
                    <div>
                        <div class="text-[11.5px] font-medium text-slate-500">Nama Proyek</div>
                        <div id="modalProjectName" class="text-[14px] font-bold text-slate-900 mt-0.5">
                            Citra Wedding Organizer — Pernikahan Risa &amp; Aldi
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-0.5">
                        <div>
                            <div class="text-[11.5px] font-medium text-slate-500">Tanggal Event</div>
                            <div id="modalEventDate" class="text-[13px] font-bold text-slate-900 mt-0.5">2026-06-29</div>
                        </div>
                        <div>
                            <div class="text-[11.5px] font-medium text-slate-500">Field Manager</div>
                            <div id="modalFieldManager" class="text-[13px] font-bold text-slate-900 mt-0.5">Bpk. Heru S.</div>
                        </div>
                    </div>
                </div>

                <!-- Timeline 6 Tahap -->
                <div id="logisticsTimeline" class="space-y-4"></div>

                <!-- Panel Info Peta Armada -->
                <div id="fleetMapNotice" class="hidden rounded-xl bg-blue-50/80 border border-blue-200/80 p-3.5 text-xs text-blue-900 flex items-start justify-between gap-3">
                    <div>
                        <p id="fleetStatusText" class="font-semibold">Status GPS Armada: Menunggu penjadwalan truk</p>
                        <p id="fleetCoordText" class="text-blue-700/80 mt-0.5">Koordinat &amp; rute live armada akan aktif saat status pengiriman berjalan.</p>
                    </div>
                    <button type="button" onclick="document.getElementById('fleetMapNotice').classList.add('hidden')" class="text-blue-600 hover:text-blue-800 font-semibold shrink-0 cursor-pointer">
                        Sembunyikan
                    </button>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="px-6 py-4 bg-white flex items-center justify-end gap-2.5">
                <button id="viewFleetMapBtn" type="button" class="px-4 py-2 rounded-full bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-semibold text-[12.5px] transition-colors cursor-pointer">
                    Lihat Peta Armada
                </button>
                <button id="confirmCloseModalBtn" type="button" class="px-5 py-2 rounded-full bg-[#0052D4] hover:bg-[#0A2463] text-white font-semibold text-[12.5px] shadow-xs transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        // Render ikon Lucide
        lucide.createIcons();

        // Toggle Sidebar Responsif (Mobile & Desktop)
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('mobileBackdrop');
        const sidebarToggle = document.getElementById('sidebarToggle');

        function closeMobileSidebar() {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }

        sidebarToggle.addEventListener('click', () => {
            if (window.innerWidth < 1024) {
                const isClosed = sidebar.classList.contains('-translate-x-full');
                if (isClosed) {
                    sidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                } else {
                    closeMobileSidebar();
                }
            } else {
                sidebar.classList.toggle('hidden');
            }
        });

        backdrop.addEventListener('click', closeMobileSidebar);

        // Filter real-time kartu pesanan pada halaman dashboard
        function filterCards(query) {
            const q = query.toLowerCase().trim();
            const cards = document.querySelectorAll('.order-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const haystack = (card.getAttribute('data-search') || '').toLowerCase();
                const match = haystack.includes(q);
                card.classList.toggle('hidden', !match);
                if (match) visibleCount++;
            });

            document.getElementById('emptyState').classList.toggle('hidden', visibleCount > 0);
        }

        ['searchInput', 'mobileSearchInput'].forEach(id => {
            const input = document.getElementById(id);
            if (input) {
                input.addEventListener('input', (e) => filterCards(e.target.value));
            }
        });

        // Data Logistik per Order
        const logisticsData = {
            'ORD-982': {
                code: '#ORD-982',
                projectName: 'Citra Wedding Organizer — Pernikahan Risa & Aldi',
                eventDate: '2026-06-29',
                fieldManager: 'Bpk. Heru S.',
                fleetStatus: 'Armada belum dijadwalkan (Menunggu Review Manajer)',
                fleetCoord: 'Gudang Pusat CV Darul — Menunggu konfirmasi & penguncian stok oleh Manajer.',
                steps: [
                    { title: 'Pesanan Diajukan oleh WO', time: '2026-06-20, 09:15 WIB', done: true },
                    { title: 'Direview & Dikonfirmasi Manajer (Stok Dikunci)', time: '2026-06-20, 14:30 WIB', done: false },
                    { title: 'Invoice Diterbitkan & Dijadwalkan Masuk Truk', time: 'H-2 Sebelum Acara', done: false },
                    { title: 'Dalam Perjalanan ke Lokasi Venue (GPS Aktif)', time: 'Hari H, 07:00 WIB', done: false },
                    { title: 'Pemasangan Tenda & Dekorasi Selesai (Foto QC)', time: 'Hari H, 11:30 WIB', done: false },
                    { title: 'Pembongkaran & Kembali ke Gudang (QC OK)', time: 'Pasca Acara', done: false }
                ]
            },
            'ORD-042': {
                code: '#ORD-042',
                projectName: 'Citra Wedding Organizer — Resepsi Grand Ballroom',
                eventDate: '2026-06-25',
                fieldManager: 'Bpk. Dimas R.',
                fleetStatus: 'Status GPS Armada: Dalam Perjalanan (Truk Boks B 9142 KDA)',
                fleetCoord: 'Posisi Live: Jl. Jend. Sudirman, Jakarta Pusat • Estimasi tiba 25 menit lagi.',
                steps: [
                    { title: 'Pesanan Diajukan oleh WO', time: '2026-06-18, 14:15 WIB', done: true },
                    { title: 'Direview & Dikonfirmasi Manajer (Stok Dikunci)', time: '2026-06-18, 16:00 WIB', done: true },
                    { title: 'Invoice Diterbitkan & Dijadwalkan Masuk Truk', time: '2026-06-23, 10:00 WIB', done: true },
                    { title: 'Dalam Perjalanan ke Lokasi Venue (GPS Aktif)', time: 'Hari H, 07:00 WIB', done: true },
                    { title: 'Pemasangan Tenda & Dekorasi Selesai (Foto QC)', time: 'Hari H, 11:30 WIB', done: false },
                    { title: 'Pembongkaran & Kembali ke Gudang (QC OK)', time: 'Pasca Acara', done: false }
                ]
            },
            'ORD-015': {
                code: '#ORD-015',
                projectName: 'Citra Wedding Organizer — Pernikahan Budi & Ani',
                eventDate: '2026-07-10',
                fieldManager: 'Bpk. Ridwan K.',
                fleetStatus: 'Status GPS Armada: Terjadwal (Truk Fuso D 8821 XB)',
                fleetCoord: 'Standby di Pool Gudang Bandung • Keberangkatan dijadwalkan 2026-07-09 pukul 06:00 WIB.',
                steps: [
                    { title: 'Pesanan Diajukan oleh WO', time: '2026-06-21, 11:05 WIB', done: true },
                    { title: 'Direview & Dikonfirmasi Manajer (Stok Dikunci)', time: '2026-06-21, 15:40 WIB', done: true },
                    { title: 'Invoice Diterbitkan & Dijadwalkan Masuk Truk', time: 'H-2 Sebelum Acara', done: false },
                    { title: 'Dalam Perjalanan ke Lokasi Venue (GPS Aktif)', time: 'Hari H, 07:00 WIB', done: false },
                    { title: 'Pemasangan Tenda & Dekorasi Selesai (Foto QC)', time: 'Hari H, 11:30 WIB', done: false },
                    { title: 'Pembongkaran & Kembali ke Gudang (QC OK)', time: 'Pasca Acara', done: false }
                ]
            }
        };

        const logisticsModal = document.getElementById('logisticsModal');
        const fleetMapNotice = document.getElementById('fleetMapNotice');

        function openLogisticsModal(orderId) {
            const data = logisticsData[orderId] || logisticsData['ORD-982'];

            document.getElementById('modalOrderCode').textContent = data.code;
            document.getElementById('modalProjectName').textContent = data.projectName;
            document.getElementById('modalEventDate').textContent = data.eventDate;
            document.getElementById('modalFieldManager').textContent = data.fieldManager;

            document.getElementById('fleetStatusText').textContent = data.fleetStatus;
            document.getElementById('fleetCoordText').textContent = data.fleetCoord;
            fleetMapNotice.classList.add('hidden');

            const timelineEl = document.getElementById('logisticsTimeline');
            timelineEl.innerHTML = data.steps.map((step) => {
                const iconHtml = step.done
                    ? `<div class="w-6 h-6 rounded-full bg-[#16A34A] text-white flex items-center justify-center shrink-0 mt-0.5">
                           <svg class="w-3.5 h-3.5 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"></polyline></svg>
                       </div>`
                    : `<div class="w-6 h-6 rounded-full bg-slate-100 border-2 border-slate-300 flex items-center justify-center shrink-0 mt-0.5">
                           <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                       </div>`;

                const titleClass = step.done ? 'text-slate-900 font-semibold' : 'text-slate-500 font-medium';

                return `
                    <div class="flex items-start gap-3.5">
                        ${iconHtml}
                        <div class="flex-1 min-w-0">
                            <p class="text-[13px] leading-snug ${titleClass}">${step.title}</p>
                            <p class="text-[11.5px] text-slate-400 mt-0.5">${step.time}</p>
                        </div>
                    </div>
                `;
            }).join('');

            logisticsModal.classList.remove('hidden');
            logisticsModal.classList.add('flex');
            closeMobileSidebar();
        }

        function closeLogisticsModal() {
            logisticsModal.classList.add('hidden');
            logisticsModal.classList.remove('flex');
        }

        document.getElementById('closeLogisticsModalBtn').addEventListener('click', closeLogisticsModal);
        document.getElementById('confirmCloseModalBtn').addEventListener('click', closeLogisticsModal);
        logisticsModal.addEventListener('click', (e) => {
            if (e.target === logisticsModal) closeLogisticsModal();
        });

        document.getElementById('viewFleetMapBtn').addEventListener('click', () => {
            fleetMapNotice.classList.remove('hidden');
        });
    </script>
</body>
</html>