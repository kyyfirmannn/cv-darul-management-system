<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Darul — Wedding Organizer ERP & Field Crew Portal</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <!-- TOP NAVBAR -->
    <header class="sticky top-0 z-30 flex items-center justify-between h-16 px-4 bg-white border-b border-slate-200">
        <!-- Left: Hamburger & Brand -->
        <div class="flex items-center gap-3 w-64">
            <button id="sidebarToggle" class="p-2 text-slate-600 rounded-lg hover:bg-slate-100">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            <div class="flex items-center gap-2.5">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-blue-50 text-blue-600">
                    <i data-lucide="home" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="font-bold text-slate-900 text-sm tracking-tight">CV Darul</span>
                        <span class="px-1.5 py-0.5 text-[10px] font-semibold text-blue-600 bg-blue-50 rounded-md">Workspace</span>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-tight">Field Crew Portal</p>
                </div>
            </div>
        </div>

        <!-- Center: Search Bar -->
        <div class="flex-1 max-w-xl mx-4">
            <div class="relative flex items-center">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5"></i>
                <input type="text" 
                       placeholder="Telusuri pesanan WO, stok gudang, armada truk, atau invoice..." 
                       class="w-full py-2 pl-10 pr-14 text-sm bg-slate-100/80 border border-transparent rounded-full focus:bg-white focus:border-blue-300 focus:outline-none transition">
                <span class="absolute right-3 px-2 py-0.5 text-[10px] font-semibold text-slate-500 bg-white border border-slate-200 rounded-md">ERP</span>
            </div>
        </div>

        <!-- Right: Role Switch, Notifications, Apps, Profile -->
        <div class="flex items-center gap-3">
            <button class="hidden md:flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50/70 border border-blue-100 rounded-full hover:bg-blue-100 transition">
                <i data-lucide="arrow-left-right" class="w-3.5 h-3.5"></i>
                <span>Peran: Ahmad Supriadi</span>
            </button>

            <button class="relative p-2 text-slate-600 rounded-full hover:bg-slate-100">
                <i data-lucide="bell" class="w-5 h-5"></i>
                <span class="absolute top-1 right-1 flex items-center justify-center w-4 h-4 text-[10px] font-bold text-white bg-red-600 rounded-full">3</span>
            </button>

            <button class="p-2 text-slate-600 rounded-full hover:bg-slate-100">
                <i data-lucide="grip" class="w-5 h-5"></i>
            </button>

            <div class="flex items-center justify-center w-8 h-8 font-bold text-white bg-teal-700 rounded-full text-sm cursor-pointer ring-2 ring-teal-100">
                A
            </div>
        </div>
    </header>

    <!-- MAIN WRAPPER -->
    <div class="flex min-h-[calc(100vh-4rem)]">
        
        <!-- SIDEBAR -->
        <aside id="sidebar" class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-4 shrink-0 transition-all">
            <div>
                <!-- CTA Button: Lapor Kerusakan -->
                <button onclick="alert('Membuka formulir Lapor Kerusakan...')" class="flex items-center gap-3 w-3/4 px-4 py-3 mb-5 text-sm font-semibold text-slate-700 bg-sky-100/90 hover:bg-sky-200/80 rounded-2xl shadow-sm transition">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-slate-700"></i>
                    <span>Lapor Kerusakan</span>
                </button>

                <!-- Navigation Menu -->
                <nav class="space-y-1 text-sm font-medium">
                    <a href="{{ route('crew.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-blue-700 bg-blue-100/70 rounded-full font-semibold">                        <i data-lucide="home" class="w-4 h-4 fill-blue-700 text-blue-700"></i>
                        <span>Beranda Kru</span>
                    </a>

                    <a href="{{ route('crew.schedule') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-slate-600 hover:bg-slate-50 rounded-full transition">
                        <i data-lucide="clipboard-check" class="w-4 h-4 text-slate-500"></i>
                        <span>Jadwal & QC Tugas</span>
                    </a>

                    <a href="#" class="flex items-center gap-3 px-3.5 py-2.5 text-slate-600 hover:bg-slate-50 rounded-full transition">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-slate-500"></i>
                        <span>Lapor Kerusakan</span>
                    </a>

                    <a href="#" class="flex items-center gap-3 px-3.5 py-2.5 text-slate-600 hover:bg-slate-50 rounded-full transition">
                        <i data-lucide="map" class="w-4 h-4 text-slate-500"></i>
                        <span>Peta & Rute Live</span>
                    </a>

                    <a href="{{ route('crew.profil-riwayat') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-slate-600 hover:bg-slate-50 rounded-full transition">
                        <i data-lucide="contact" class="w-4 h-4 text-slate-500"></i>
                        <span>Profil & Riwayat</span>
                    </a>
                </nav>
            </div>

            <!-- Sidebar Bottom: Kesiapan Inventaris LIFO -->
            <div class="pt-4 border-t border-slate-100 space-y-2.5">
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <i data-lucide="cloud" class="w-4 h-4 text-blue-600"></i>
                    <span>Kesiapan Inventaris LIFO</span>
                </div>
                
                <!-- Progress Bar 96% -->
                <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: 96%"></div>
                </div>

                <p class="text-[11px] text-slate-500">1.234 dari 1.284 unit siap sewa (96%)</p>
                
                <div class="flex items-center gap-2 pt-1 text-[10px] text-slate-400">
                    <i data-lucide="info" class="w-3.5 h-3.5 text-slate-500 shrink-0"></i>
                    <span>CV Darul ERP v2.6 • SDD & SRS Compliant</span>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 p-6 md:p-8 max-w-6xl mx-auto space-y-6">
            
            <!-- Greeting Header -->
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Selamat Datang, Ahmad Supriadi</h1>
                <p class="text-xs text-slate-500 mt-1">Kru Lapangan Senior • ID EMP-026-004 • Hub Padalarang & Cikarang</p>
            </div>

            <!-- Blue Gradient Hero Card: TUGAS UTAMA HARI INI -->
            <div class="relative overflow-hidden p-6 md:p-7 rounded-2xl bg-gradient-to-r from-[#0B57D0] via-[#0947AD] to-[#063585] text-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <span class="px-3 py-1 text-[10px] font-bold tracking-wider uppercase bg-white/15 text-blue-100 rounded-full">
                        TUGAS UTAMA HARI INI
                    </span>
                    <span id="hero-status-badge" class="px-3 py-1 text-xs font-semibold text-blue-900 bg-blue-100 rounded-full">
                        Status: Pemasangan
                    </span>
                </div>

                <h2 class="text-xl md:text-2xl font-bold tracking-tight">
                    Pernikahan Risa & Aldi — Hotel Mulia, Senayan
                </h2>
                <p class="text-xs md:text-sm text-blue-100/90 mt-1.5">
                    08:00 WIB • Kru Lapangan 04 (5 Orang) • Armada: B 1234 CD
                </p>

                <!-- Action Buttons inside Hero Card -->
                <div class="flex flex-wrap items-center gap-3 mt-6">
                    <button onclick="alert('Membuka checklist Verifikasi Keberangkatan & LIFO...')" class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-blue-900 bg-white hover:bg-blue-50 rounded-full shadow-xs transition">
                        <i data-lucide="clipboard-check" class="w-4 h-4 text-blue-700"></i>
                        <span>Verifikasi Keberangkatan & LIFO</span>
                    </button>

                    <button onclick="alert('Membuka form Lapor Kerusakan / Cacat lapangan...')" class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-white bg-red-700 hover:bg-red-800 rounded-full shadow-xs transition">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                        <span>Lapor Kerusakan / Cacat</span>
                    </button>

                    <button onclick="alert('Menampilkan pelacakan Rute Live GPS Armada B 1234 CD...')" class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-white bg-white/15 hover:bg-white/25 border border-white/20 rounded-full transition">
                        <i data-lucide="navigation" class="w-3.5 h-3.5"></i>
                        <span>Rute Live GPS</span>
                    </button>
                </div>
            </div>

            <!-- Section: Status Pekerjaan Lapangan (#ORD-042) -->
            <div class="p-6 bg-white border border-slate-200/80 rounded-2xl shadow-2xs">
                <h3 class="text-sm font-bold text-slate-900 mb-4">Status Pekerjaan Lapangan (#ORD-042)</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Tahap 1 -->
                    <div onclick="setStage(1, 'Loading')" id="stage-card-1" class="stage-card cursor-pointer p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:border-blue-300 transition">
                        <div class="flex items-center justify-between mb-2">
                            <span id="stage-label-1" class="text-xs font-semibold text-slate-500">Tahap 1</span>
                            <div id="stage-icon-1" class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center"></div>
                        </div>
                        <h4 class="text-base font-bold text-slate-900">Loading</h4>
                        <p id="stage-desc-1" class="text-xs text-slate-500 mt-1">Klik untuk konfirmasi tahap ini</p>
                    </div>

                    <!-- Tahap 2 (Active Default) -->
                    <div onclick="setStage(2, 'Pemasangan')" id="stage-card-2" class="stage-card cursor-pointer p-4 rounded-xl border-2 border-blue-600 bg-blue-50/40 transition">
                        <div class="flex items-center justify-between mb-2">
                            <span id="stage-label-2" class="text-xs font-semibold text-blue-600">Tahap 2</span>
                            <div id="stage-icon-2" class="w-5 h-5 rounded-full border-2 border-blue-600 text-blue-600 flex items-center justify-center">
                                <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                            </div>
                        </div>
                        <h4 class="text-base font-bold text-slate-900">Pemasangan</h4>
                        <p id="stage-desc-2" class="text-xs text-slate-600 mt-1">Sedang berlangsung saat ini</p>
                    </div>

                    <!-- Tahap 3 -->
                    <div onclick="setStage(3, 'Pembongkaran')" id="stage-card-3" class="stage-card cursor-pointer p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:border-blue-300 transition">
                        <div class="flex items-center justify-between mb-2">
                            <span id="stage-label-3" class="text-xs font-semibold text-slate-500">Tahap 3</span>
                            <div id="stage-icon-3" class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center"></div>
                        </div>
                        <h4 class="text-base font-bold text-slate-900">Pembongkaran</h4>
                        <p id="stage-desc-3" class="text-xs text-slate-500 mt-1">Klik untuk konfirmasi tahap ini</p>
                    </div>
                </div>
            </div>

            <!-- Section: Tugas Selesai Minggu Ini -->
            <div class="p-6 bg-white border border-slate-200/80 rounded-2xl shadow-2xs">
                <h3 class="text-sm font-bold text-slate-900 mb-4">Tugas Selesai Minggu Ini</h3>

                <div class="divide-y divide-slate-100">
                    <!-- Task 1 -->
                    <div class="flex items-center justify-between py-3.5 first:pt-0">
                        <div>
                            <h4 class="text-sm font-bold text-slate-900">Instalasi Tenda VIP — Klub Golf Sentul</h4>
                            <p class="text-xs text-slate-500 mt-0.5">12 Juni 2026 • Dokumentasi Foto Terunggah</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold text-emerald-700 bg-emerald-50 rounded-full">
                            Selesai
                        </span>
                    </div>

                    <!-- Task 2 -->
                    <div class="flex items-center justify-between py-3.5 last:pb-0">
                        <div>
                            <h4 class="text-sm font-bold text-slate-900">Bongkar Panggung CSR — Plaza Indonesia</h4>
                            <p class="text-xs text-slate-500 mt-0.5">10 Juni 2026 • QC Kembali Gudang OK</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold text-emerald-700 bg-emerald-50 rounded-full">
                            Selesai
                        </span>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        // Render ikon Lucide
        lucide.createIcons();

        // Toggle Sidebar
        document.getElementById('sidebarToggle').addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('hidden');
        });

        // Interaksi klik tahap pekerjaan lapangan
        function setStage(activeNum, stageName) {
            document.getElementById('hero-status-badge').textContent = `Status: ${stageName}`;

            for (let i = 1; i <= 3; i++) {
                const card = document.getElementById(`stage-card-${i}`);
                const label = document.getElementById(`stage-label-${i}`);
                const icon = document.getElementById(`stage-icon-${i}`);
                const desc = document.getElementById(`stage-desc-${i}`);

                if (i === activeNum) {
                    card.className = 'stage-card cursor-pointer p-4 rounded-xl border-2 border-blue-600 bg-blue-50/40 transition';
                    label.className = 'text-xs font-semibold text-blue-600';
                    icon.className = 'w-5 h-5 rounded-full border-2 border-blue-600 text-blue-600 flex items-center justify-center';
                    icon.innerHTML = '<i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>';
                    desc.className = 'text-xs text-slate-600 mt-1';
                    desc.textContent = 'Sedang berlangsung saat ini';
                } else {
                    card.className = 'stage-card cursor-pointer p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:border-blue-300 transition';
                    label.className = 'text-xs font-semibold text-slate-500';
                    icon.className = 'w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center';
                    icon.innerHTML = '';
                    desc.className = 'text-xs text-slate-500 mt-1';
                    desc.textContent = 'Klik untuk konfirmasi tahap ini';
                }
            }
            lucide.createIcons();
        }
    </script>
</body>
</html>