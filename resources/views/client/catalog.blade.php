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
            <button id="sidebarToggle" type="button" aria-label="Toggle Sidebar" class="p-2 rounded-full text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none cursor-pointer">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            <a href="{{ route('client.dashboard') }}" class="flex items-center gap-2.5 select-none">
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
            </a>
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
            <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200/90 text-[12px] font-medium text-blue-600 shadow-2xs select-none">
                <i data-lucide="arrow-left-right" class="w-3.5 h-3.5 text-blue-500"></i>
                <span>Peran: <strong class="font-semibold">Citra Wedding Organizer</strong></span>
            </div>

            <button type="button" aria-label="Notifikasi" class="relative p-2 rounded-full text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                <i data-lucide="bell" class="w-[18px] h-[18px]"></i>
                <span class="absolute top-1 right-1 min-w-[16px] h-4 px-1 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">3</span>
            </button>

            <button type="button" aria-label="App Launcher" class="hidden sm:flex p-2 rounded-full text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                <i data-lucide="grip" class="w-[18px] h-[18px]"></i>
            </button>

            <a href="{{ route('client.profile') }}" class="p-0.5 rounded-full bg-gradient-to-tr from-red-600 via-rose-500 to-amber-500 shadow-2xs select-none">
                <div class="w-8 h-8 rounded-full bg-red-600 text-white font-bold text-xs flex items-center justify-center border-2 border-white">
                    C
                </div>
            </a>
        </div>
    </header>

    <!-- Backdrop Mobile Sidebar -->
    <div id="mobileBackdrop" class="fixed inset-0 bg-slate-900/30 backdrop-blur-[1px] z-30 hidden lg:hidden transition-opacity"></div>

    <!-- MAIN LAYOUT -->
    <div class="flex min-h-[calc(100vh-4rem)]">

        <!-- 2. LEFT SIDEBAR -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 top-16 lg:top-0 z-40 w-64 bg-white border-r border-slate-200/80 flex flex-col justify-between transition-transform duration-200 ease-out -translate-x-full lg:translate-x-0 shrink-0">
            <div class="p-3.5">
                <button type="button" onclick="goToStep(1)" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-5 py-3 rounded-2xl bg-[#C2E7FF] hover:bg-[#b1defc] active:scale-[0.99] text-[#001D35] font-semibold text-[13.5px] shadow-sm shadow-blue-900/5 transition-all cursor-pointer">
                    <i data-lucide="plus" class="w-5 h-5 stroke-[2.2]"></i>
                    <span>Pesan Baru WO</span>
                </button>

                <nav class="mt-5 space-y-1" aria-label="Menu Navigasi">
                    <a href="{{ route('client.dashboard') }}" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-full text-[13.5px] font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 transition-colors">
                        <i data-lucide="home" class="w-[18px] h-[18px] shrink-0"></i>
                        <span>Beranda Klien</span>
                    </a>

                    <!-- Aktif: Pesan Perlengkapan (#D3E3FD) -->
                    <a href="{{ route('client.catalog') }}" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-full text-[13.5px] font-bold bg-[#D3E3FD] text-[#001D35] transition-colors">
                        <i data-lucide="shopping-cart" class="w-[18px] h-[18px] text-[#0A2463] shrink-0"></i>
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

            <!-- Kesiapan Inventaris LIFO -->
            <div class="p-4 border-t border-slate-200/80 bg-slate-50/40">
                <div class="flex items-center gap-2 text-slate-800 font-semibold text-[12px]">
                    <i data-lucide="database" class="w-4 h-4 text-blue-600 shrink-0"></i>
                    <span>Kesiapan Inventaris LIFO</span>
                </div>

                <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden mt-2.5">
                    <div class="h-full bg-blue-600 rounded-full" style="width: 96%;"></div>
                </div>

                <p class="text-[11px] text-slate-600 font-medium mt-2">
                    1.234 dari 1.284 unit siap sewa (96%)
                </p>

                <div class="flex items-center gap-1.5 mt-2 pt-2 border-t border-slate-200/60 text-[10px] text-slate-400">
                    <i data-lucide="info" class="w-3 h-3 shrink-0"></i>
                    <span>CV Darul ERP v2.6 • SDD &amp; SRS Compliant</span>
                </div>
            </div>
        </aside>

        <!-- 3. KONTEN UTAMA: BUAT PESANAN BARU (3 LANGKAH) -->
        <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-10 max-w-4xl mx-auto w-full space-y-6">

            <!-- Header Wizard + Badge Persentase Selesai -->
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-[20px] sm:text-[22px] font-bold text-slate-900 tracking-tight">
                        Buat Pesanan Baru (3 Langkah)
                    </h1>
                    <p class="text-[12.5px] text-slate-500 mt-1">
                        Langkah <span id="stepNumberText">1</span>/3 — Pemesanan disarankan minimal H-3 untuk menjamin ketersediaan stok.
                    </p>
                </div>

                <span id="progressBadge" class="px-3.5 py-1 rounded-full bg-[#DCE8FD] text-[#0B57D0] text-[12px] font-bold shrink-0">
                    33% Selesai
                </span>
            </div>

            <!-- Bar Navigasi 3 Tab Langkah -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                <button id="stepTab1" type="button" onclick="goToStep(1)" class="py-2.5 px-4 rounded-full text-[12.5px] font-bold bg-[#0B57D0] text-white shadow-2xs transition-all cursor-pointer">
                    1. Manifes Acara
                </button>
                <button id="stepTab2" type="button" onclick="goToStep(2)" class="py-2.5 px-4 rounded-full text-[12.5px] font-semibold bg-white text-slate-500 border border-slate-200/90 hover:bg-slate-50 transition-all cursor-pointer">
                    2. Pilih Perlengkapan
                </button>
                <button id="stepTab3" type="button" onclick="goToStep(3)" class="py-2.5 px-4 rounded-full text-[12.5px] font-semibold bg-white text-slate-500 border border-slate-200/90 hover:bg-slate-50 transition-all cursor-pointer">
                    3. Ringkasan &amp; Kirim
                </button>
            </div>

            <!-- ========================================================= -->
            <!-- LANGKAH 1: MANIFES ACARA                                  -->
            <!-- ========================================================= -->
            <section id="stepPanel1" class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-[0_1px_3px_rgba(15,23,42,0.03)] space-y-5">
                <h2 class="text-[15.5px] font-bold text-slate-900">
                    Detail Acara &amp; Lokasi Pengiriman
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="eventDate" class="block text-[11.5px] font-semibold text-slate-700 mb-1.5">
                            Tanggal Pelaksanaan Acara
                        </label>
                        <input
                            id="eventDate"
                            type="date"
                            value="2026-07-18"
                            class="w-full rounded-xl border border-slate-300/90 bg-white px-3.5 py-2.5 text-[13.5px] text-slate-800 focus:border-[#0B57D0] focus:ring-3 focus:ring-blue-500/10 outline-none transition-all"
                        >
                    </div>

                    <div>
                        <label for="eventVenue" class="block text-[11.5px] font-semibold text-slate-700 mb-1.5">
                            Nama Venue / Lokasi Detail Acara
                        </label>
                        <input
                            id="eventVenue"
                            type="text"
                            value="Grand Ballroom, Hotel Mulia Senayan"
                            placeholder="Contoh: Grand Ballroom, Hotel Mulia Senayan"
                            class="w-full rounded-xl border border-slate-300/90 bg-white px-3.5 py-2.5 text-[13.5px] text-slate-800 focus:border-[#0B57D0] focus:ring-3 focus:ring-blue-500/10 outline-none transition-all"
                        >
                    </div>
                </div>

                <div>
                    <label for="eventNotes" class="block text-[11.5px] font-semibold text-slate-700 mb-1.5">
                        Catatan Khusus Pengiriman (Opsional)
                    </label>
                    <textarea
                        id="eventNotes"
                        rows="3"
                        placeholder="Catatan akses loading dock, jadwal pemasangan, dll..."
                        class="w-full rounded-xl border border-slate-300/90 bg-white px-3.5 py-2.5 text-[13.5px] text-slate-800 focus:border-[#0B57D0] focus:ring-3 focus:ring-blue-500/10 outline-none transition-all resize-y"
                    >Mohon dipastikan semua kain dalam keadaan steam-pressed. Pengiriman via Loading Dock B.</textarea>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="button" onclick="goToStep(2)" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] active:scale-[0.99] text-white font-semibold text-[13px] shadow-xs transition-all cursor-pointer">
                        <span>Lanjut - Pilih Barang Acara →</span>
                    </button>
                </div>
            </section>

            <!-- ========================================================= -->
            <!-- LANGKAH 2: PILIH PERLENGKAPAN (3 KOLOM + BAR ESTIMASI)    -->
            <!-- ========================================================= -->
            <section id="stepPanel2" class="hidden space-y-5">
                <!-- Grid 3 Kolom Kartu Perlengkapan -->
                <div id="equipmentGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>

                <!-- Bar Bawah: Jenis Barang Terpilih + Estimasi Total + Tombol Kembali & Lanjut Ringkasan -->
                <div class="rounded-2xl bg-[#EEF3FB] border border-slate-200/80 px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p id="selectedTypesCount" class="text-[10.5px] font-bold tracking-wider uppercase text-slate-500">
                            2 JENIS BARANG TERPILIH
                        </p>
                        <p id="step2EstimatedTotal" class="text-[16px] sm:text-[17px] font-bold text-slate-900 mt-0.5">
                            Estimasi Total: Rp 6.500.000
                        </p>
                    </div>

                    <div class="flex items-center gap-2.5 self-end sm:self-center">
                        <button type="button" onclick="goToStep(1)" class="px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-slate-700 font-semibold text-[12.5px] transition-colors cursor-pointer">
                            Kembali
                        </button>
                        <button type="button" onclick="goToStep(3)" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] active:scale-[0.99] text-white font-semibold text-[12.5px] shadow-xs transition-all cursor-pointer">
                            <span>Lanjut Ringkasan →</span>
                        </button>
                    </div>
                </div>
            </section>

            <!-- ========================================================= -->
            <!-- LANGKAH 3: RINGKASAN PESANAN ANDA (STEP 3/3)              -->
            <!-- ========================================================= -->
            <section id="stepPanel3" class="hidden bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-[0_1px_3px_rgba(15,23,42,0.03)] space-y-6">
                <h2 class="text-[16px] font-bold text-slate-900">
                    Ringkasan Pesanan Anda (Step 3/3)
                </h2>

                <!-- Kotak Ringkasan Info Acara -->
                <div class="rounded-2xl bg-[#F8FAFC] border border-slate-200/70 p-4 sm:p-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <span class="text-[11px] font-medium text-slate-500 block">Wedding Organizer</span>
                            <span class="text-[13px] font-bold text-slate-900 mt-0.5 block">Citra Wedding Organizer</span>
                        </div>
                        <div>
                            <span class="text-[11px] font-medium text-slate-500 block">Tanggal Pengiriman / Event</span>
                            <span id="summaryDate" class="text-[13px] font-bold text-slate-900 mt-0.5 block">2026-07-18</span>
                        </div>
                    </div>

                    <div>
                        <span class="text-[11px] font-medium text-slate-500 block">Lokasi Event &amp; Catatan</span>
                        <span id="summaryVenue" class="text-[13px] font-bold text-slate-900 mt-0.5 block">Grand Ballroom, Hotel Mulia Senayan</span>
                        <p id="summaryNotes" class="text-[12px] italic text-slate-500 mt-0.5">
                            "Mohon dipastikan semua kain dalam keadaan steam-pressed. Pengiriman via Loading Dock B."
                        </p>
                    </div>
                </div>

                <!-- Rincian Logistik -->
                <div>
                    <h3 class="text-[10.5px] font-bold tracking-wider uppercase text-slate-400 mb-3">
                        RINCIAN LOGISTIK
                    </h3>

                    <div id="summaryItemsList" class="divide-y divide-slate-100 border-b border-slate-100"></div>

                    <div class="pt-4 flex items-center justify-between">
                        <span class="text-[14px] font-bold text-[#0B57D0]">Estimasi Total Sewa</span>
                        <span id="summaryGrandTotal" class="text-[15.5px] font-bold text-[#0B57D0]">Rp 6.500.000</span>
                    </div>
                </div>

                <!-- Notifikasi Sukses Saat Dikirim -->
                <div id="submitSuccessBox" class="hidden rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-800 flex items-center justify-between gap-3">
                    <span><strong>Pesanan berhasil dikirim!</strong> Pengajuan Anda masuk ke antrean review Manajer CV Darul.</span>
                    <a href="{{ route('client.dashboard') }}" class="font-bold underline shrink-0">Ke Beranda →</a>
                </div>

                <hr class="border-slate-100">

                <!-- Footer Tombol Step 3 -->
                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" onclick="goToStep(2)" class="px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-slate-700 font-semibold text-[12.5px] transition-colors cursor-pointer">
                        Edit Pesanan
                    </button>
                    <button type="button" onclick="confirmSubmitOrder()" class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] active:scale-[0.99] text-white font-semibold text-[12.5px] shadow-xs transition-all cursor-pointer">
                        <i data-lucide="send" class="w-3.5 h-3.5"></i>
                        <span>Kirim Pesanan Sekarang</span>
                    </button>
                </div>
            </section>

        </main>
    </div>

    <script>
        lucide.createIcons();

        // Toggle Sidebar Responsif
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

        // Data 8 Perlengkapan Sesuai Screenshot
        const equipmentItems = [
            { id: 'EQ-01', category: 'Tenda', name: 'Tenda Sarnafil 5×5m', price: 2000000, unit: '/Unit/hari', stock: 37, qty: 2 },
            { id: 'EQ-02', category: 'Kursi', name: 'Kursi Futura + Cover Kain', price: 25000, unit: '/Pcs/hari', stock: 288, qty: 100 },
            { id: 'EQ-03', category: 'Kursi', name: 'Kursi Tiffany Gold Acrylic', price: 65000, unit: '/Pcs/hari', stock: 12, qty: 0 },
            { id: 'EQ-04', category: 'Meja', name: 'Meja IBM 180×45cm + Taplak', price: 150000, unit: '/Unit/hari', stock: 63, qty: 0 },
            { id: 'EQ-05', category: 'Panggung', name: 'Panggung Rigging 10×12m', price: 8500000, unit: '/Set/acara', stock: 9, qty: 0 },
            { id: 'EQ-06', category: 'Ac', name: 'AC Standing 5 PK', price: 750000, unit: '/Unit/hari', stock: 22, qty: 0 },
            { id: 'EQ-07', category: 'Blower', name: 'Misty Fan / Blower Air', price: 350000, unit: '/Unit/hari', stock: 32, qty: 0 },
            { id: 'EQ-08', category: 'Kain', name: 'Kain Dekorasi Plafon & Tirai VIP', price: 45000, unit: '/Roll/hari', stock: 372, qty: 0 }
        ];

        function formatRupiah(num) {
            return 'Rp ' + Number(num).toLocaleString('id-ID');
        }

        // Render Grid 3 Kolom Langkah 2
        function renderEquipmentGrid() {
            const grid = document.getElementById('equipmentGrid');
            const chosenItems = equipmentItems.filter(i => i.qty > 0);
            const totalAmount = chosenItems.reduce((sum, i) => sum + (i.price * i.qty), 0);

            document.getElementById('selectedTypesCount').textContent = `${chosenItems.length} JENIS BARANG TERPILIH`;
            document.getElementById('step2EstimatedTotal').textContent = `Estimasi Total: ${formatRupiah(totalAmount)}`;

            grid.innerHTML = equipmentItems.map((item, idx) => {
                const isSelected = item.qty > 0;
                const cardBorder = isSelected
                    ? 'border-[1.5px] border-[#0B57D0] shadow-xs'
                    : 'border border-slate-200/85 hover:border-slate-300';

                return `
                    <div class="bg-white rounded-2xl p-4 ${cardBorder} flex flex-col justify-between transition-all">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-semibold bg-[#EEF3FB] text-[#0B57D0]">
                                    ${item.category}
                                </span>
                                <span class="text-[11px] font-medium text-slate-400">
                                    Tersedia: ${item.stock}
                                </span>
                            </div>

                            <h3 class="mt-2.5 text-[13.5px] font-bold text-slate-900 leading-snug">
                                ${item.name}
                            </h3>

                            <div class="mt-1">
                                <span class="text-[12.5px] font-bold text-[#0B57D0]">${formatRupiah(item.price)}</span>
                                <span class="text-[10.5px] text-slate-400">${item.unit}</span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between gap-2">
                            <button type="button" onclick="changeQty(${idx}, -1)" aria-label="Kurangi jumlah" class="w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm flex items-center justify-center transition-colors cursor-pointer">
                                -
                            </button>

                            <input
                                type="number"
                                min="0"
                                max="${item.stock}"
                                value="${item.qty}"
                                onchange="setQty(${idx}, this.value)"
                                class="flex-1 min-w-0 text-center rounded-xl border border-slate-200/90 bg-white py-1 text-[12.5px] font-bold text-slate-900 focus:border-[#0B57D0] outline-none"
                            >

                            <button type="button" onclick="changeQty(${idx}, 1)" aria-label="Tambah jumlah" class="w-7 h-7 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] text-white font-bold text-sm flex items-center justify-center transition-colors cursor-pointer">
                                +
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function changeQty(idx, delta) {
            const item = equipmentItems[idx];
            item.qty = Math.max(0, Math.min(item.stock, item.qty + delta));
            renderEquipmentGrid();
        }

        function setQty(idx, rawVal) {
            const item = equipmentItems[idx];
            const val = parseInt(rawVal || '0', 10);
            item.qty = Math.max(0, Math.min(item.stock, isNaN(val) ? 0 : val));
            renderEquipmentGrid();
        }

        // Render Ringkasan Langkah 3
        function renderSummaryStep() {
            const dateVal = document.getElementById('eventDate').value || '-';
            const venueVal = document.getElementById('eventVenue').value.trim() || '-';
            const notesVal = document.getElementById('eventNotes').value.trim();

            document.getElementById('summaryDate').textContent = dateVal;
            document.getElementById('summaryVenue').textContent = venueVal;
            document.getElementById('summaryNotes').textContent = notesVal ? `"${notesVal}"` : 'Tidak ada catatan khusus.';

            const chosenItems = equipmentItems.filter(i => i.qty > 0);
            const listEl = document.getElementById('summaryItemsList');
            let grandTotal = 0;

            if (chosenItems.length === 0) {
                listEl.innerHTML = `<p class="py-3 text-xs text-slate-400">Belum ada barang yang dipilih.</p>`;
            } else {
                listEl.innerHTML = chosenItems.map(item => {
                    const subtotal = item.price * item.qty;
                    grandTotal += subtotal;
                    return `
                        <div class="py-2.5 flex items-center justify-between text-[13px]">
                            <div>
                                <span class="font-bold text-slate-900">${item.name}</span>
                                <span class="text-slate-500"> &times; ${item.qty}</span>
                            </div>
                            <span class="font-bold text-slate-900">${formatRupiah(subtotal)}</span>
                        </div>
                    `;
                }).join('');
            }

            document.getElementById('summaryGrandTotal').textContent = formatRupiah(grandTotal);
        }

        // Navigasi 3 Langkah dengan Warna Hijau untuk Step Selesai
        function goToStep(step) {
            const progressMap = { 1: '33% Selesai', 2: '67% Selesai', 3: '100% Selesai' };
            document.getElementById('stepNumberText').textContent = step;
            document.getElementById('progressBadge').textContent = progressMap[step];

            [1, 2, 3].forEach(n => {
                const panel = document.getElementById(`stepPanel${n}`);
                const tab = document.getElementById(`stepTab${n}`);
                panel.classList.toggle('hidden', n !== step);

                if (n < step) {
                    // Langkah sudah dilewati -> Hijau lembut seperti screenshot
                    tab.className = 'py-2.5 px-4 rounded-full text-[12.5px] font-semibold bg-[#E6F4EA] text-[#137333] border border-[#CEEAD6] transition-all cursor-pointer';
                } else if (n === step) {
                    // Langkah aktif -> Biru utama
                    tab.className = 'py-2.5 px-4 rounded-full text-[12.5px] font-bold bg-[#0B57D0] text-white shadow-2xs transition-all cursor-pointer';
                } else {
                    // Langkah berikutnya -> Putih border abu
                    tab.className = 'py-2.5 px-4 rounded-full text-[12.5px] font-semibold bg-white text-slate-500 border border-slate-200/90 hover:bg-slate-50 transition-all cursor-pointer';
                }
            });

            if (step === 2) {
                renderEquipmentGrid();
            }
            if (step === 3) {
                document.getElementById('submitSuccessBox').classList.add('hidden');
                renderSummaryStep();
            }
        }

        function confirmSubmitOrder() {
            const chosenItems = equipmentItems.filter(i => i.qty > 0);
            if (chosenItems.length === 0) {
                alert('Pilih minimal 1 perlengkapan terlebih dahulu di Langkah 2.');
                return;
            }
            document.getElementById('submitSuccessBox').classList.remove('hidden');
        }

        renderEquipmentGrid();
    </script>
</body>
</html>