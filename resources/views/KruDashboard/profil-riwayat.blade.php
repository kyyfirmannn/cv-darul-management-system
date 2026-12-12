<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CV Darul — Profil & Riwayat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
    </style>
</head>
<body class="text-slate-800 antialiased">

@php
    // Pakai route() kalau sudah terdaftar, kalau belum fallback ke '#'
    $r = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    // Data contoh — ganti dengan data dari controller / auth()->user() bila sudah ada
    $kru = $kru ?? [
        'nama'    => 'Ahmad Supriadi',
        'id'      => 'EMP-026-004',
        'posisi'  => 'Kru Lapangan Senior',
        'hub'     => 'Cikarang & Padalarang Hub',
        'email'   => 'ahmad23@cvdarul.co.id',
        'telepon' => '+62 812-3456-7890',
    ];

    $riwayat = $riwayat ?? [
        ['tanggal' => '30 Nov 2026', 'judul' => 'Pengecekan Alat',     'lokasi' => 'Padalarang Hub', 'status' => 'proses'],
        ['tanggal' => '29 Nov 2026', 'judul' => 'Koordinasi Logistik', 'lokasi' => 'Cikarang Hub',   'status' => 'selesai'],
        ['tanggal' => '28 Nov 2026', 'judul' => 'Setup Lapangan',      'lokasi' => 'Padalarang Hub', 'status' => 'selesai'],
    ];
@endphp

    <!-- TOP NAVBAR -->
    <header class="sticky top-0 z-30 flex items-center justify-between h-16 px-4 bg-white border-b border-slate-200">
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

        <div class="flex-1 max-w-xl mx-4">
            <div class="relative flex items-center">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5"></i>
                <input type="text" placeholder="Telusuri pesanan WO, stok gudang, armada truk, atau invoice..."
                       class="w-full py-2 pl-10 pr-14 text-sm bg-slate-100/80 border border-transparent rounded-full focus:bg-white focus:border-blue-300 focus:outline-none transition">
                <span class="absolute right-3 px-2 py-0.5 text-[10px] font-semibold text-slate-500 bg-white border border-slate-200 rounded-md">ERP</span>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button class="hidden md:flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50/70 border border-blue-100 rounded-full hover:bg-blue-100 transition">
                <i data-lucide="arrow-left-right" class="w-3.5 h-3.5"></i>
                <span>Peran: {{ $kru['nama'] }}</span>
            </button>
            <button class="relative p-2 text-slate-600 rounded-full hover:bg-slate-100">
                <i data-lucide="bell" class="w-5 h-5"></i>
                <span class="absolute top-1 right-1 flex items-center justify-center w-4 h-4 text-[10px] font-bold text-white bg-red-600 rounded-full">3</span>
            </button>
            <button class="p-2 text-slate-600 rounded-full hover:bg-slate-100">
                <i data-lucide="grip" class="w-5 h-5"></i>
            </button>
            <div class="flex items-center justify-center w-8 h-8 font-bold text-white bg-teal-700 rounded-full text-sm ring-2 ring-teal-100">
                {{ strtoupper(substr($kru['nama'], 0, 1)) }}
            </div>
        </div>
    </header>

    <div class="flex min-h-[calc(100vh-4rem)]">

        <!-- SIDEBAR -->
        <aside id="sidebar" class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-4 shrink-0 transition-all">
            <div>
                <a href="{{ $r('crew.lapor-kerusakan') }}" class="flex items-center gap-3 w-3/4 px-4 py-3 mb-5 text-sm font-semibold text-slate-700 bg-sky-100/90 hover:bg-sky-200/80 rounded-2xl shadow-sm transition">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-slate-700"></i>
                    <span>Lapor Kerusakan</span>
                </a>

                <nav class="space-y-1 text-sm font-medium">
                    <a href="{{ $r('crew.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-slate-600 hover:bg-slate-50 rounded-full transition">
                        <i data-lucide="home" class="w-4 h-4 text-slate-500"></i>
                        <span>Beranda Kru</span>
                    </a>
                    <a href="{{ $r('crew.schedule') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-slate-600 hover:bg-slate-50 rounded-full transition">
                        <i data-lucide="clipboard-check" class="w-4 h-4 text-slate-500"></i>
                        <span>Jadwal & QC Tugas</span>
                    </a>
                    <a href="{{ $r('crew.lapor-kerusakan') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-slate-600 hover:bg-slate-50 rounded-full transition">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-slate-500"></i>
                        <span>Lapor Kerusakan</span>
                    </a>
                    <a href="{{ $r('crew.peta-rute') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-slate-600 hover:bg-slate-50 rounded-full transition">
                        <i data-lucide="map" class="w-4 h-4 text-slate-500"></i>
                        <span>Peta & Rute Live</span>
                    </a>
                    <!-- AKTIF -->
                    <a href="{{ $r('crew.profil-riwayat') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-blue-700 bg-blue-100/70 rounded-full font-semibold">
                        <i data-lucide="contact" class="w-4 h-4 fill-blue-700 text-blue-700"></i>
                        <span>Profil & Riwayat</span>
                    </a>
                </nav>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-2.5">
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <i data-lucide="cloud" class="w-4 h-4 text-blue-600"></i>
                    <span>Kesiapan Inventaris LIFO</span>
                </div>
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

        <!-- MAIN -->
        <main class="flex-1 p-6 md:p-8 max-w-6xl mx-auto space-y-6">

            <!-- Kartu Profil -->
            <div class="flex flex-wrap items-center justify-between gap-5 p-6 bg-white border border-slate-200/80 rounded-3xl">
                <div class="flex items-center gap-5">
                    <div class="p-1 rounded-full" style="background: conic-gradient(#EA4335, #FBBC05, #34A853, #4285F4, #EA4335);">
                        <div class="flex items-center justify-center w-[72px] h-[72px] text-3xl font-bold text-white bg-teal-700 rounded-full border-4 border-white">
                            {{ strtoupper(substr($kru['nama'], 0, 1)) }}
                        </div>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="text-2xl font-bold text-slate-900">{{ $kru['nama'] }}</h1>
                            <span class="px-3 py-1 text-xs font-semibold text-blue-900 bg-blue-100 rounded-full">{{ $kru['id'] }}</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-700">{{ $kru['posisi'] }} • {{ $kru['hub'] }}</p>
                        <p class="mt-0.5 text-sm text-slate-500">{{ $kru['email'] }} • {{ $kru['telepon'] }}</p>
                    </div>
                </div>

                <button id="btn-simpan" type="button"
                        class="px-6 py-3 text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-full transition">
                    Simpan Perubahan
                </button>
            </div>
            <p id="status-simpan" class="text-xs font-medium text-emerald-600 -mt-3 pl-2"></p>

            <!-- Dua kartu -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Keamanan & Hak Akses RBAC -->
                <div class="p-6 bg-white border border-slate-200/80 rounded-3xl">
                    <h3 class="text-lg font-semibold text-slate-900 mb-5">Keamanan & Hak Akses RBAC</h3>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3 px-5 py-4 border border-slate-200 rounded-2xl">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Enkripsi Password & Sesi</p>
                                <p class="text-sm text-slate-600">Bcrypt Hashing + HTTPS Port 443 Aktif</p>
                            </div>
                            <i data-lucide="shield-check" class="w-6 h-6 text-emerald-700 shrink-0"></i>
                        </div>

                        <div class="flex items-center justify-between gap-3 px-5 py-4 border border-slate-200 rounded-2xl">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Automated Daily Database Backup</p>
                                <p class="text-sm text-slate-600">Terjadwal otomatis setiap pukul 23:59 WIB</p>
                            </div>
                            <span class="text-sm font-semibold text-blue-700 shrink-0">Aktif</span>
                        </div>

                        <div class="flex items-center justify-between gap-3 px-5 py-4 border border-slate-200 rounded-2xl">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Notifikasi WhatsApp & Push FCM</p>
                                <p class="text-sm text-slate-600">Broadcast otomatis jadwal kru & tagihan klien</p>
                            </div>
                            <input type="checkbox" id="toggle-notif" checked class="w-5 h-5 accent-blue-600 shrink-0 cursor-pointer">
                        </div>
                    </div>
                </div>

                <!-- Pusat Bantuan & Dokumentasi ERP -->
                <div class="p-6 bg-white border border-slate-200/80 rounded-3xl">
                    <h3 class="text-lg font-semibold text-slate-900 mb-5">Pusat Bantuan & Dokumentasi ERP</h3>

                    <div class="space-y-4">
                        <div class="px-5 py-4 border border-slate-200 rounded-2xl">
                            <p class="text-sm font-semibold text-slate-900">Bagaimana metode LIFO bekerja di Gudang?</p>
                            <p class="mt-1 text-sm text-slate-600">Barang yang terakhir masuk setelah proses QC bersih akan diprioritaskan keluar lebih dulu pada daftar LIFO Picking kru.</p>
                        </div>

                        <div class="px-5 py-4 border border-slate-200 rounded-2xl">
                            <p class="text-sm font-semibold text-slate-900">Mekanisme Anti Double-Booking</p>
                            <p class="mt-1 text-sm text-slate-600">Saat Manajer menekan "Setujui & Kunci Stok", sistem langsung mengunci kuota item pada tanggal acara tersebut.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Tugas -->
            <div class="p-6 bg-white border border-slate-200/80 rounded-3xl">
                <h3 class="text-lg font-semibold text-slate-900 mb-4">Riwayat Tugas</h3>
                <div class="divide-y divide-slate-100">
                    @forelse ($riwayat as $item)
                        <div class="flex items-center justify-between gap-3 py-3.5 first:pt-0 last:pb-0">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">{{ $item['judul'] }} — {{ $item['lokasi'] }}</h4>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $item['tanggal'] }}</p>
                            </div>
                            @if ($item['status'] === 'selesai')
                                <span class="shrink-0 px-3 py-1 text-xs font-semibold text-emerald-700 bg-emerald-50 rounded-full">Selesai</span>
                            @else
                                <span class="shrink-0 px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-50 rounded-full">Proses</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada riwayat tugas.</p>
                    @endforelse
                </div>
            </div>

        </main>
    </div>

    <script>
        lucide.createIcons();

        document.getElementById('sidebarToggle').addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('hidden');
        });

        // Simulasi simpan — sambungkan ke endpoint PUT/PATCH jika sudah ada
        document.getElementById('btn-simpan').addEventListener('click', () => {
            const s = document.getElementById('status-simpan');
            s.textContent = 'Perubahan tersimpan.';
            setTimeout(() => { s.textContent = ''; }, 3000);
        });
    </script>
</body>
</html>