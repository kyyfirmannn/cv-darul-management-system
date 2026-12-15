<aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between hidden lg:flex">
    <div class="p-4 space-y-6">
        <!-- Tombol Buat Pesanan -->
        <a href="{{ route('client.catalog') }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-full shadow-sm flex items-center justify-center space-x-2 transition text-sm">
            <i class="fa-solid fa-plus"></i>
            <span>Pesan Baru WO</span>
        </a>

        <!-- Menu Navigasi Utama -->
        <nav class="space-y-1">
            <a href="{{ route('client.dashboard') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 text-sm font-medium transition">
                <i class="fa-solid fa-house w-5 text-center text-slate-400"></i>
                <span>Beranda Klien</span>
            </a>
            <a href="{{ route('client.catalog') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 text-sm font-medium transition">
                <i class="fa-solid fa-box-archive w-5 text-center text-slate-400"></i>
                <span>Pesan Perlengkapan</span>
            </a>
            <a href="{{ route('client.tracking') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 text-sm font-medium transition">
                <i class="fa-solid fa-truck-fast w-5 text-center text-slate-400"></i>
                <span class="flex-1">Pesanan & Lacak</span>
                <span class="bg-slate-200 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded-full">3</span>
            </a>
            <a href="{{ route('client.invoices') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 text-sm font-medium transition">
                <i class="fa-solid fa-file-invoice-dollar w-5 text-center text-slate-400"></i>
                <span>Invoice & Tagihan</span>
            </a>
            <a href="{{ route('client.profile') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50 text-sm font-medium transition">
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