<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan & Lacak - CV Darul Wedding Organizer</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fc] text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 flex items-center justify-between px-4 py-2.5 shadow-2xs">
        <div class="flex items-center space-x-3">
            <button id="sidebarToggle" type="button" aria-label="Toggle Sidebar" class="p-2 text-slate-600 hover:bg-slate-100 rounded-full transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <a href="{{ route('client.dashboard') }}" class="flex items-center space-x-2.5">
                <div class="w-9 h-9 bg-blue-50 border border-blue-100 text-[#0A2463] rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <div class="flex items-center space-x-1.5">
                        <span class="font-bold text-slate-900 tracking-tight text-[15px] leading-none">CV Darul</span>
                        <span class="bg-slate-100 border border-slate-200 text-slate-600 text-[10px] font-semibold px-2 py-0.5 rounded-full leading-none">Workspace</span>
                    </div>
                    <p class="text-[11px] text-slate-500 font-medium mt-0.5 leading-none">Client / WO Portal</p>
                </div>
            </a>
        </div>

        <!-- Search Bar -->
        <div class="flex-1 max-w-xl mx-6 hidden md:block">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input id="searchInput" type="text" placeholder="Telusuri pesanan WO, stok gudang, armada truk, atau invoice..." class="w-full pl-10 pr-16 py-2 bg-[#F1F3F4] border border-transparent rounded-full text-[13px] focus:outline-none focus:bg-white focus:border-blue-400 transition">
                <span class="absolute inset-y-0 right-0 flex items-center pr-3">
                    <span class="text-[10px] bg-white border border-slate-200 text-slate-500 px-1.5 py-0.5 rounded font-semibold shadow-2xs">ERP</span>
                </span>
            </div>
        </div>

        <!-- Right User / Profile Area -->
        <div class="flex items-center space-x-2.5">
            <div class="hidden md:flex items-center space-x-1.5 bg-white border border-slate-200 px-3 py-1.5 rounded-full text-xs font-medium text-blue-600 shadow-2xs">
                <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                <span>Peran: <strong class="font-semibold">Citra Wedding Organizer</strong></span>
            </div>
            <button type="button" aria-label="Notifikasi" class="relative p-2 text-slate-600 hover:bg-slate-100 rounded-full transition cursor-pointer">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span class="absolute top-1 right-1 min-w-[16px] h-4 px-1 bg-red-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center ring-2 ring-white">4</span>
            </button>
            <button type="button" aria-label="App Launcher" class="hidden sm:flex p-2 text-slate-600 hover:bg-slate-100 rounded-full transition cursor-pointer">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="5" cy="5" r="1.5" fill="currentColor"/><circle cx="12" cy="5" r="1.5" fill="currentColor"/><circle cx="19" cy="5" r="1.5" fill="currentColor"/><circle cx="5" cy="12" r="1.5" fill="currentColor"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/><circle cx="19" cy="12" r="1.5" fill="currentColor"/><circle cx="5" cy="19" r="1.5" fill="currentColor"/><circle cx="12" cy="19" r="1.5" fill="currentColor"/><circle cx="19" cy="19" r="1.5" fill="currentColor"/></svg>
            </button>
            <a href="{{ route('client.profile') }}" class="p-0.5 rounded-full bg-gradient-to-tr from-red-600 via-rose-500 to-amber-500">
                <div class="w-8 h-8 rounded-full bg-red-600 text-white font-bold flex items-center justify-center text-xs border-2 border-white">C</div>
            </a>
        </div>
    </header>

    <!-- Backdrop Mobile Sidebar -->
    <div id="mobileBackdrop" class="fixed inset-0 bg-slate-900/30 backdrop-blur-[1px] z-30 hidden lg:hidden"></div>

    <div class="flex flex-1">
        <!-- Sidebar Navigation -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 top-16 lg:top-0 z-40 w-64 bg-white border-r border-slate-200 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0 shrink-0">
            <div class="p-3.5 space-y-5">
                <!-- Tombol Buat Pesanan -->
                <a href="{{ route('client.catalog') }}" class="inline-flex items-center justify-center gap-2.5 px-5 py-3 rounded-2xl bg-[#C2E7FF] hover:bg-[#b1defc] text-[#001D35] font-semibold text-[13.5px] shadow-sm transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                    <span>Pesan Baru WO</span>
                </a>

                <!-- Menu Navigasi Utama -->
                <nav class="space-y-1">
                    <a href="{{ route('client.dashboard') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-full text-slate-600 hover:bg-slate-100 text-[13.5px] font-medium transition">
                        <svg class="w-[18px] h-[18px] text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Beranda Klien</span>
                    </a>
                    <a href="{{ route('client.catalog') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-full text-slate-600 hover:bg-slate-100 text-[13.5px] font-medium transition">
                        <svg class="w-[18px] h-[18px] text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Pesan Perlengkapan</span>
                    </a>
                    <a href="{{ route('client.tracking') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-full bg-[#D3E3FD] text-[#001D35] text-[13.5px] font-bold transition">
                        <svg class="w-[18px] h-[18px] text-[#0A2463] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                        <span class="flex-1">Pesanan &amp; Lacak</span>
                        <span class="bg-[#0B57D0] text-white text-[11px] font-bold px-2 py-0.5 rounded-full">4</span>
                    </a>
                    <a href="{{ route('client.invoices') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-full text-slate-600 hover:bg-slate-100 text-[13.5px] font-medium transition">
                        <svg class="w-[18px] h-[18px] text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Invoice &amp; Tagihan</span>
                    </a>
                    <a href="{{ route('client.profile') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-full text-slate-600 hover:bg-slate-100 text-[13.5px] font-medium transition">
                        <svg class="w-[18px] h-[18px] text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Profil Mitra WO</span>
                    </a>
                </nav>
            </div>

            <!-- Footer Widget Inventaris LIFO -->
            <div class="p-4 border-t border-slate-200 bg-slate-50/40">
                <div class="flex items-center gap-2 text-slate-800 font-semibold text-xs">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                    <span>Kesiapan Inventaris LIFO</span>
                </div>
                <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden mt-2.5">
                    <div class="bg-blue-600 h-full rounded-full" style="width: 96%;"></div>
                </div>
                <p class="text-[11px] text-slate-600 font-medium mt-2">1.234 dari 1.284 unit siap sewa (96%)</p>
                <p class="text-[10px] text-slate-400 mt-2 pt-2 border-t border-slate-200/70">CV Darul ERP v2.6 • SDD &amp; SRS Compliant</p>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-5 md:p-8 max-w-6xl mx-auto w-full overflow-y-auto">
            <!-- Header Halaman -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
                <div>
                    <h1 class="text-xl md:text-[22px] font-bold text-slate-900 tracking-tight">Pesanan Saya &amp; Pelacakan Logistik</h1>
                    <p class="text-xs md:text-[13px] text-slate-500 mt-1">Siklus hidup pesanan terintegrasi (Review &rarr; Kunci Stok &rarr; Pengiriman &rarr; Pemasangan &rarr; Selesai).</p>
                </div>
                <a href="{{ route('client.catalog') }}" class="self-start md:self-auto bg-[#0B57D0] hover:bg-[#0842A0] text-white font-semibold py-2.5 px-5 rounded-full shadow-xs inline-flex items-center justify-center transition text-[13px]">
                    <span>+ Buat Pesanan Baru</span>
                </a>
            </div>

            <!-- Filter Status Tab -->
            <div class="flex items-center space-x-2 overflow-x-auto pb-2 mb-6">
                <button type="button" data-status="Semua" class="status-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition cursor-pointer shrink-0">Semua</button>
                <button type="button" data-status="Menunggu Review" class="status-tab px-4 py-1.5 rounded-full text-xs font-bold bg-[#DCE8FD] border border-[#0B57D0] text-[#0B57D0] transition cursor-pointer shrink-0">Menunggu Review</button>
                <button type="button" data-status="Dikonfirmasi" class="status-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition cursor-pointer shrink-0">Dikonfirmasi</button>
                <button type="button" data-status="Dalam Pengiriman" class="status-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition cursor-pointer shrink-0">Dalam Pengiriman</button>
                <button type="button" data-status="Dipasang" class="status-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition cursor-pointer shrink-0">Dipasang</button>
                <button type="button" data-status="Selesai" class="status-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition cursor-pointer shrink-0">Selesai</button>
                <button type="button" data-status="Ditolak" class="status-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition cursor-pointer shrink-0">Ditolak</button>
            </div>

            <!-- Daftar List Pesanan -->
            <div class="space-y-4">

                <!-- Pesanan Baru (#ORD-888) -->
                <div data-status="Menunggu Review" data-search="#ORD-888 Pesanan Proyek WO Grand Ballroom Hotel Mulia Senayan" class="order-card bg-white border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-2xs hover:border-blue-200 transition">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-bold text-sm text-[#0B57D0]">#ORD-888</span>
                                <span class="bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Menunggu Review</span>
                                <span class="text-xs text-slate-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Acara: <strong class="font-semibold text-slate-700">2026-07-18</strong>
                                </span>
                                <span class="text-xs text-slate-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    PIC Lapangan: <strong class="font-semibold text-slate-700">Menunggu Penugasan</strong>
                                </span>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-900 text-base">Citra Wedding Organizer — Pesanan Proyek WO (Grand Ballroom)</h3>
                                <p class="text-xs text-slate-500 flex flex-wrap items-center gap-1 mt-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Grand Ballroom, Hotel Mulia Senayan</span>
                                    <span>•</span>
                                    <span class="text-slate-400 italic">"Mohon dipastikan semua kain dalam keadaan steam-pressed. Pengiriman via Loading Dock B."</span>
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <span class="bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium">Tenda Sarnafil 5×5m × <strong class="font-bold">2</strong></span>
                                <span class="bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium">Kursi Futura + Cover Kain × <strong class="font-bold">100</strong></span>
                            </div>
                        </div>

                        <div class="flex lg:flex-col items-center lg:items-end justify-between border-t lg:border-t-0 pt-3 lg:pt-0 border-slate-100 shrink-0">
                            <div class="lg:text-right">
                                <p class="text-[11px] text-slate-400">Estimasi Total Sewa</p>
                                <p class="text-[17px] font-bold text-slate-900 mt-0.5">Rp 6.500.000</p>
                            </div>
                            <button type="button" onclick="openLogisticsModal('ORD-888')" class="lg:mt-2.5 text-[#0B57D0] hover:bg-blue-50 font-semibold text-xs inline-flex items-center gap-1.5 bg-white border border-slate-200 px-4 py-1.5 rounded-full transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                Lacak Status
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Pesanan 1 (#ORD-992) -->
                <div data-status="Menunggu Review" data-search="#ORD-992 Pernikahan Risa & Aldi Hotel Mulia Senayan Bpk. Heru S." class="order-card bg-white border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-2xs hover:border-blue-200 transition">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-bold text-sm text-[#0B57D0]">#ORD-992</span>
                                <span class="bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Menunggu Review</span>
                                <span class="text-xs text-slate-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Acara: <strong class="font-semibold text-slate-700">2026-06-29</strong>
                                </span>
                                <span class="text-xs text-slate-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    PIC Lapangan: <strong class="font-semibold text-slate-700">Bpk. Heru S.</strong>
                                </span>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-900 text-base">Citra Wedding Organizer — Pernikahan Risa &amp; Aldi</h3>
                                <p class="text-xs text-slate-500 flex flex-wrap items-center gap-1 mt-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Hotel Mulia, Senayan</span>
                                    <span>•</span>
                                    <span class="text-slate-400 italic">"Akses melalui Loading Dock B pukul 07.00 WIB."</span>
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <span class="bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium">Tenda Sarnafil 5×5m × <strong class="font-bold">5</strong></span>
                                <span class="bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium">Kursi Futura + Cover Kain × <strong class="font-bold">150</strong></span>
                            </div>
                        </div>

                        <div class="flex lg:flex-col items-center lg:items-end justify-between border-t lg:border-t-0 pt-3 lg:pt-0 border-slate-100 shrink-0">
                            <div class="lg:text-right">
                                <p class="text-[11px] text-slate-400">Estimasi Total Sewa</p>
                                <p class="text-[17px] font-bold text-slate-900 mt-0.5">Rp 13.750.000</p>
                            </div>
                            <button type="button" onclick="openLogisticsModal('ORD-992')" class="lg:mt-2.5 text-[#0B57D0] hover:bg-blue-50 font-semibold text-xs inline-flex items-center gap-1.5 bg-white border border-slate-200 px-4 py-1.5 rounded-full transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                Lacak Status
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Pesanan 2 (#ORD-042) -->
                <div data-status="Dalam Pengiriman" data-search="#ORD-042 Resepsi Grand Ballroom Jakarta Pusat Bpk. Heru S." class="order-card bg-white border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-2xs hover:border-blue-200 transition">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-bold text-sm text-[#0B57D0]">#ORD-042</span>
                                <span class="bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Dalam Pengiriman</span>
                                <span class="text-xs text-slate-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Acara: <strong class="font-semibold text-slate-700">2026-06-25</strong>
                                </span>
                                <span class="text-xs text-slate-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    PIC Lapangan: <strong class="font-semibold text-slate-700">Bpk. Heru S.</strong>
                                </span>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-900 text-base">Citra Wedding Organizer — Resepsi Grand Ballroom</h3>
                                <p class="text-xs text-slate-500 flex flex-wrap items-center gap-1 mt-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Grand Ballroom, Jakarta Pusat</span>
                                    <span>•</span>
                                    <span class="text-slate-400 italic">"Armada B 1234 CD sedang dalam perjalanan."</span>
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <span class="bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium">Tenda Sarnafil 5×5m × <strong class="font-bold">2</strong></span>
                                <span class="bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium">Kursi Futura + Cover Kain × <strong class="font-bold">150</strong></span>
                                <span class="bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium">Meja IBM 180×45cm + Taplak × <strong class="font-bold">10</strong></span>
                            </div>
                        </div>

                        <div class="flex lg:flex-col items-center lg:items-end justify-between border-t lg:border-t-0 pt-3 lg:pt-0 border-slate-100 shrink-0">
                            <div class="lg:text-right">
                                <p class="text-[11px] text-slate-400">Estimasi Total Sewa</p>
                                <p class="text-[17px] font-bold text-slate-900 mt-0.5">Rp 9.250.000</p>
                            </div>
                            <button type="button" onclick="openLogisticsModal('ORD-042')" class="lg:mt-2.5 text-[#0B57D0] hover:bg-blue-50 font-semibold text-xs inline-flex items-center gap-1.5 bg-white border border-slate-200 px-4 py-1.5 rounded-full transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                Lacak Status
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Pesanan 3 (#ORD-015) -->
                <div data-status="Dikonfirmasi" data-search="#ORD-015 Pernikahan Budi & Ani Gedung Sate Convention Bandung Ahmad Supriadi" class="order-card bg-white border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-2xs hover:border-blue-200 transition">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-bold text-sm text-[#0B57D0]">#ORD-015</span>
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Dikonfirmasi</span>
                                <span class="text-xs text-slate-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Acara: <strong class="font-semibold text-slate-700">2026-07-10</strong>
                                </span>
                                <span class="text-xs text-slate-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    PIC Lapangan: <strong class="font-semibold text-slate-700">Ahmad Supriadi</strong>
                                </span>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-900 text-base">Citra Wedding Organizer — Pernikahan Budi &amp; Ani</h3>
                                <p class="text-xs text-slate-500 flex flex-wrap items-center gap-1 mt-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Gedung Sate Convention, Bandung</span>
                                    <span>•</span>
                                    <span class="text-slate-400 italic">"Jadwal loading disiapkan H-2."</span>
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <span class="bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium">Kursi Tiffany Gold Acrylic × <strong class="font-bold">80</strong></span>
                                <span class="bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium">AC Standing 5 PK × <strong class="font-bold">4</strong></span>
                            </div>
                        </div>

                        <div class="flex lg:flex-col items-center lg:items-end justify-between border-t lg:border-t-0 pt-3 lg:pt-0 border-slate-100 shrink-0">
                            <div class="lg:text-right">
                                <p class="text-[11px] text-slate-400">Estimasi Total Sewa</p>
                                <p class="text-[17px] font-bold text-slate-900 mt-0.5">Rp 8.200.000</p>
                            </div>
                            <button type="button" onclick="openLogisticsModal('ORD-015')" class="lg:mt-2.5 text-[#0B57D0] hover:bg-blue-50 font-semibold text-xs inline-flex items-center gap-1.5 bg-white border border-slate-200 px-4 py-1.5 rounded-full transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                Lacak Status
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Modal Logistik & Operasional Proyek -->
    <div id="logisticsModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/45 backdrop-blur-[2px]">
        <div class="w-full max-w-lg rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
            <!-- Header Modal -->
            <div class="px-6 pt-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-4">
                <div>
                    <span id="modalOrderCode" class="text-xs font-bold text-[#0B57D0] block">#ORD-888</span>
                    <h2 class="text-[19px] font-bold text-slate-900 mt-0.5">Logistik &amp; Operasional Proyek</h2>
                </div>
                <button type="button" onclick="closeLogisticsModal()" aria-label="Tutup" class="p-1.5 rounded-full text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Body Modal -->
            <div class="px-6 py-5 max-h-[75vh] overflow-y-auto space-y-5">
                <!-- Kartu Info Proyek -->
                <div class="rounded-2xl bg-slate-50/90 border border-slate-200/80 px-4 py-3.5 space-y-3">
                    <div>
                        <div class="text-xs text-slate-500">Nama Proyek</div>
                        <div id="modalProjectName" class="text-[14px] font-bold text-slate-900 mt-0.5 leading-snug">
                            Citra Wedding Organizer — Pesanan Proyek WO (Grand Ballroom)
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-slate-500">Tanggal Event</div>
                            <div id="modalEventDate" class="text-[13px] font-bold text-slate-900 mt-0.5">2026-07-18</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500">Field Manager</div>
                            <div id="modalFieldManager" class="text-[13px] font-bold text-slate-900 mt-0.5">Menunggu Penugasan</div>
                        </div>
                    </div>
                </div>

                <!-- Timeline Progres (Bisa Diklik) -->
                <div id="logisticsTimeline" class="space-y-4"></div>

                <!-- Panel Peta Armada (Muncul Saat 'Lihat Peta Armada' Dipencet) -->
                <div id="fleetMapPanel" class="hidden rounded-2xl bg-blue-50/80 border border-blue-200 p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-600 animate-pulse"></span>
                            <p id="fleetTitle" class="text-xs font-bold text-slate-900">Pelacakan GPS Armada Logistik</p>
                        </div>
                        <button type="button" onclick="toggleFleetMap(false)" class="text-[11px] font-semibold text-blue-600 hover:underline cursor-pointer">Tutup Peta</button>
                    </div>
                    <p id="fleetDetail" class="text-xs text-slate-600 leading-relaxed"></p>
                    <div class="rounded-xl bg-white border border-blue-100 p-3 flex items-center justify-between text-[11px]">
                        <span id="fleetRouteText" class="font-medium text-slate-700">Gudang Pusat CV Darul &rarr; Lokasi Venue</span>
                        <span id="fleetEtaBadge" class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 font-semibold">Standby</span>
                    </div>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="px-6 py-4 border-t border-slate-100 bg-white flex items-center justify-end gap-2.5">
                <button type="button" onclick="toggleFleetMap()" class="px-4 py-2 rounded-full bg-[#EEF3FC] hover:bg-[#DCE8FD] text-[#0B57D0] font-semibold text-xs transition cursor-pointer">
                    Lihat Peta Armada
                </button>
                <button type="button" onclick="closeLogisticsModal()" class="px-5 py-2 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] text-white font-semibold text-xs transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        // Toggle Sidebar Mobile & Desktop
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
                sidebar.classList.toggle('-translate-x-full', !isClosed);
                backdrop.classList.toggle('hidden', !isClosed);
            } else {
                sidebar.classList.toggle('hidden');
            }
        });
        backdrop.addEventListener('click', closeMobileSidebar);

        // Filter Tab Status + Pencarian
        let activeStatus = 'Menunggu Review';

        function applyFilters() {
            const q = (document.getElementById('searchInput')?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.order-card');

            cards.forEach(card => {
                const status = card.getAttribute('data-status');
                const text = (card.getAttribute('data-search') || '').toLowerCase();
                const show = (activeStatus === 'Semua' || status === activeStatus) && text.includes(q);
                card.classList.toggle('hidden', !show);
            });
        }

        document.querySelectorAll('.status-tab').forEach(btn => {
            btn.addEventListener('click', () => {
                activeStatus = btn.getAttribute('data-status');
                document.querySelectorAll('.status-tab').forEach(tab => {
                    tab.className = tab === btn
                        ? 'status-tab px-4 py-1.5 rounded-full text-xs font-bold bg-[#DCE8FD] border border-[#0B57D0] text-[#0B57D0] transition cursor-pointer shrink-0'
                        : 'status-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition cursor-pointer shrink-0';
                });
                applyFilters();
            });
        });

        document.getElementById('searchInput')?.addEventListener('input', applyFilters);
        applyFilters();

        // Data Modal Logistik
        let currentOrderId = 'ORD-888';

        const logisticsData = {
            'ORD-888': {
                code: '#ORD-888',
                projectName: 'Citra Wedding Organizer — Pesanan Proyek WO (Grand Ballroom)',
                eventDate: '2026-07-18',
                fieldManager: 'Menunggu Penugasan',
                fleetTitle: 'Status Armada: Menunggu Penjadwalan Truk',
                fleetDetail: 'Pesanan masih dalam tahap review manajer. Unit truk boks akan otomatis dialokasikan setelah stok dikunci.',
                fleetRoute: 'Gudang Pusat CV Darul → Grand Ballroom, Hotel Mulia Senayan',
                fleetEta: 'Menunggu Review',
                steps: [
                    { title: 'Pesanan Diajukan oleh WO', time: '2026-12-15, 09:15 WIB', done: true },
                    { title: 'Direview & Dikonfirmasi Manajer (Stok Dikunci)', time: '2026-12-15, 14:30 WIB', done: false },
                    { title: 'Invoice Diterbitkan & Dijadwalkan Masuk Truk', time: 'H-2 Sebelum Acara', done: false },
                    { title: 'Dalam Perjalanan ke Lokasi Venue (GPS Aktif)', time: 'Hari H, 07:00 WIB', done: false },
                    { title: 'Pemasangan Tenda & Dekorasi Selesai (Foto QC)', time: 'Hari H, 11:30 WIB', done: false },
                    { title: 'Pembongkaran & Kembali ke Gudang (QC OK)', time: 'Pasca Acara', done: false }
                ]
            },
            'ORD-992': {
                code: '#ORD-992',
                projectName: 'Citra Wedding Organizer — Pernikahan Risa & Aldi',
                eventDate: '2026-06-29',
                fieldManager: 'Bpk. Heru S.',
                fleetTitle: 'Status Armada: Menunggu Penjadwalan Truk',
                fleetDetail: 'Menunggu konfirmasi ketersediaan Tenda Sarnafil 5×5m (5 unit) dan Kursi Futura (150 unit) dari Gudang.',
                fleetRoute: 'Gudang Pusat CV Darul → Hotel Mulia, Senayan',
                fleetEta: 'Menunggu Review',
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
                fieldManager: 'Bpk. Heru S.',
                fleetTitle: 'GPS Live: Armada B 1234 CD Dalam Perjalanan',
                fleetDetail: 'Driver: Pak Agus • Posisi terakhir melintas di Jl. Jend. Sudirman menuju Loading Dock Grand Ballroom.',
                fleetRoute: 'Gudang Pusat CV Darul → Grand Ballroom, Jakarta Pusat',
                fleetEta: 'Tiba ± 20 Menit',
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
                fieldManager: 'Ahmad Supriadi',
                fleetTitle: 'Status Armada: Terjadwal (Truk Fuso D 8821 XB)',
                fleetDetail: 'Armada telah dialokasikan dan siap muat barang pada H-2 sebelum acara di Gedung Sate Convention.',
                fleetRoute: 'Pool Gudang Bandung → Gedung Sate Convention, Bandung',
                fleetEta: 'Terjadwal H-2',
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

        function renderTimeline(data) {
            document.getElementById('logisticsTimeline').innerHTML = data.steps.map((s, idx) => `
                <button type="button" onclick="toggleStep(${idx})" class="w-full text-left flex items-start gap-3.5 group cursor-pointer">
                    <div class="w-6 h-6 rounded-full ${s.done ? 'bg-[#16A34A] text-white' : 'bg-white border-2 border-slate-300 group-hover:border-blue-500'} flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 transition">
                        ${s.done ? '✓' : '<span class="w-1.5 h-1.5 rounded-full bg-slate-400 group-hover:bg-blue-500"></span>'}
                    </div>
                    <div>
                        <p class="text-[13px] ${s.done ? 'text-slate-900 font-semibold' : 'text-slate-500 font-medium group-hover:text-slate-800'} transition">${s.title}</p>
                        <p class="text-[11.5px] text-slate-400 mt-0.5">${s.time}</p>
                    </div>
                </button>
            `).join('');
        }

        function toggleStep(index) {
            const data = logisticsData[currentOrderId];
            if (!data) return;
            data.steps[index].done = !data.steps[index].done;
            renderTimeline(data);
        }

        function toggleFleetMap(forceState) {
            const panel = document.getElementById('fleetMapPanel');
            if (typeof forceState === 'boolean') {
                panel.classList.toggle('hidden', !forceState);
            } else {
                panel.classList.toggle('hidden');
            }
        }

        function openLogisticsModal(id) {
            currentOrderId = id;
            const data = logisticsData[id] || logisticsData['ORD-888'];
            document.getElementById('modalOrderCode').textContent = data.code;
            document.getElementById('modalProjectName').textContent = data.projectName;
            document.getElementById('modalEventDate').textContent = data.eventDate;
            document.getElementById('modalFieldManager').textContent = data.fieldManager;

            document.getElementById('fleetTitle').textContent = data.fleetTitle;
            document.getElementById('fleetDetail').textContent = data.fleetDetail;
            document.getElementById('fleetRouteText').textContent = data.fleetRoute;
            document.getElementById('fleetEtaBadge').textContent = data.fleetEta;
            toggleFleetMap(false);

            renderTimeline(data);

            const modal = document.getElementById('logisticsModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLogisticsModal() {
            const modal = document.getElementById('logisticsModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('logisticsModal').addEventListener('click', (e) => {
            if (e.target.id === 'logisticsModal') closeLogisticsModal();
        });
    </script>
</body>
</html>