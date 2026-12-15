<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Darul — Wedding Organizer ERP & Client / WO Portal</title>
    <!-- Tailwind CSS & FontAwesome CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fc] text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 flex items-center justify-between px-4 py-2.5 shadow-sm">
        <div class="flex items-center space-x-4">
            <button class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
            <div class="flex items-center space-x-2">
                <div class="bg-blue-600 text-white p-2 rounded-lg flex items-center justify-center font-bold text-sm">
                    <i class="fa-solid fa-building-shield"></i>
                </div>
                <div>
                    <div class="flex items-center space-x-1.5">
                        <span class="font-bold text-slate-900 tracking-tight text-base">CV Darul</span>
                        <span class="bg-blue-100 text-blue-700 text-[10px] font-semibold px-2 py-0.5 rounded-full">Workspace</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Client / WO Portal</p>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="flex-1 max-w-xl mx-8">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" placeholder="Telusuri pesanan WO, stok gudang, armada truk, atau invoice..." class="w-full pl-10 pr-16 py-2 bg-slate-100 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-blue-500 transition">
                <span class="absolute inset-y-0 right-0 flex items-center pr-3">
                    <span class="text-[10px] bg-white border border-slate-200 text-slate-500 px-1.5 py-0.5 rounded font-mono shadow-xs">ERP</span>
                </span>
            </div>
        </div>

        <!-- Right User / Profile Area -->
        <div class="flex items-center space-x-3">
            <div class="hidden md:flex items-center space-x-2 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-full text-xs font-medium text-slate-700">
                <i class="fa-solid fa-user-tie text-slate-500"></i>
                <span>Peran: <strong>Citra Wedding Organizer</strong></span>
            </div>
            <button class="relative p-2 text-slate-600 hover:bg-slate-100 rounded-full transition">
                <i class="fa-regular fa-bell"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
            </button>
            <div class="w-8 h-8 rounded-full bg-red-600 text-white font-bold flex items-center justify-center text-xs shadow-xs">C</div>
        </div>
    </header>

    <div class="flex flex-1">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between hidden lg:flex">
            <div class="p-4 space-y-6">
                <!-- Tombol Buat Pesanan -->
                <button onclick="window.location.href='/pesanan/baru'" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-full shadow-sm flex items-center justify-center space-x-2 transition text-sm">
                    <i class="fa-solid fa-plus"></i>
                    <span>Pesan Baru WO</span>
                </button>

                <!-- Menu Navigasi Utama -->
                <nav class="space-y-1">
                    <a href="#" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 text-sm font-medium transition">
                        <i class="fa-solid fa-house w-5 text-center text-slate-400"></i>
                        <span>Beranda Klien</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 text-sm font-medium transition">
                        <i class="fa-solid fa-box-archive w-5 text-center text-slate-400"></i>
                        <span>Pesan Perlengkapan</span>
                    </a>
                    <a href="/pesanan/lacak" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 text-sm font-medium transition">
                        <i class="fa-solid fa-truck-fast w-5 text-center text-slate-400"></i>
                        <span class="flex-1">Pesanan & Lacak</span>
                        <span class="bg-slate-200 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded-full">3</span>
                    </a>
                    <a href="/invoice" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg bg-blue-50 text-blue-700 text-sm font-semibold transition">
                        <i class="fa-solid fa-file-invoice-dollar w-5 text-center text-blue-600"></i>
                        <span>Invoice & Tagihan</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 text-sm font-medium transition">
                        <i class="fa-solid fa-id-card w-5 text-center text-slate-400"></i>
                        <span>Profil Mitra WO</span>
                    </a>
                </nav>
            </div>

            <!-- Footer Widget Inventaris LIFO -->
            <div class="p-4 border-t border-slate-200">
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-[11px] font-bold text-slate-700 flex items-center gap-1">
                            <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                            Kesiapan Inventaris LIFO
                        </span>
                        <span class="text-[11px] text-blue-600 font-bold">96%</span>
                    </div>
                    <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden mb-2">
                        <div class="bg-blue-600 h-full rounded-full" style="width: 96%;"></div>
                    </div>
                    <p class="text-[10px] text-slate-500">1.234 dari 1.284 unit siap sewa (96%)</p>
                    <p class="text-[9px] text-slate-400 mt-1">CV Darul ERP v2.6 • SUD & SRS Compliant</p>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-6 md:p-8 overflow-y-auto">
            <!-- Header Halaman -->
            <div class="mb-6">
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 tracking-tight">Invoice & Tagihan Mitra WO</h1>
                <p class="text-xs md:text-sm text-slate-500 mt-0.5">Unduh PDF tagihan resmi atau unggah resi bukti transfer bank Anda.</p>
            </div>

            <!-- Grid Invoice -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Invoice 1 (#INV-0422 - LUNAS) -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:border-slate-300 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="font-mono font-bold text-base text-blue-600">#INV-0422</span>
                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold px-3 py-0.5 rounded-full">LUNAS</span>
                        </div>
                        <p class="text-xs text-slate-500 mb-4">ID Pesanan: <strong>#ORD-042</strong> • Tanggal: 2026-06-12</p>
                        
                        <div class="mb-6">
                            <p class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Rp 8.750.000</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-xl text-sm transition flex items-center justify-center space-x-2 shadow-xs">
                            <span>Detail & Unduh PDF</span>
                        </button>
                    </div>
                </div>

                <!-- Invoice 2 (#INV-0423 - BELUM LUNAS) -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:border-slate-300 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="font-mono font-bold text-base text-blue-600">#INV-0423</span>
                            <span class="bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold px-3 py-0.5 rounded-full">BELUM LUNAS</span>
                        </div>
                        <p class="text-xs text-slate-500 mb-4">ID Pesanan: <strong>#ORD-015</strong> • Tanggal: 2026-06-16</p>
                        
                        <div class="mb-6">
                            <p class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Rp 8.200.000</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                        <button class="flex-[2] bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-xl text-sm transition flex items-center justify-center space-x-1 shadow-xs">
                            <span>Detail & Unduh PDF</span>
                        </button>
                        <button class="flex-[1.5] bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 px-3 rounded-xl text-sm transition flex items-center justify-center space-x-1 shadow-xs">
                            <span>Bayar / Upload Bukti</span>
                        </button>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>