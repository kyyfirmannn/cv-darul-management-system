<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Darul — Wedding Organizer ERP & Client / WO Portal</title>
    <!-- Tailwind CSS & FontAwesome CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            body * { visibility: hidden; }
            #printableInvoiceArea, #printableInvoiceArea * { visibility: visible; }
            #printableInvoiceArea {
                position: fixed;
                inset: 0;
                width: 100%;
                padding: 24px;
                background: #ffffff;
                box-shadow: none !important;
                border: none !important;
            }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-[#f8f9fc] text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 flex items-center justify-between px-4 py-2.5 shadow-sm">
        <div class="flex items-center space-x-4">
            <button id="sidebarToggle" type="button" class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition cursor-pointer">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
            <a href="{{ route('client.dashboard') }}" class="flex items-center space-x-2">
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
            </a>
        </div>

        <!-- Search Bar -->
        <div class="flex-1 max-w-xl mx-8 hidden md:block">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input id="searchInput" type="text" placeholder="Telusuri pesanan WO, stok gudang, armada truk, atau invoice..." class="w-full pl-10 pr-16 py-2 bg-slate-100 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-blue-500 transition">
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
            <button type="button" class="relative p-2 text-slate-600 hover:bg-slate-100 rounded-full transition cursor-pointer">
                <i class="fa-regular fa-bell"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
            </button>
            <a href="{{ route('client.profile') }}" class="w-8 h-8 rounded-full bg-red-600 text-white font-bold flex items-center justify-center text-xs shadow-xs">C</a>
        </div>
    </header>

    <div class="flex flex-1">
        <!-- Sidebar Navigation -->
        <aside id="sidebar" class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between hidden lg:flex shrink-0">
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
                        <span class="flex-1">Pesanan &amp; Lacak</span>
                        <span class="bg-slate-200 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded-full">4</span>
                    </a>
                    <a href="{{ route('client.invoices') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg bg-blue-50 text-blue-700 text-sm font-semibold transition">
                        <i class="fa-solid fa-file-invoice-dollar w-5 text-center text-blue-600"></i>
                        <span>Invoice &amp; Tagihan</span>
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
                    <p class="text-[9px] text-slate-400 mt-1">CV Darul ERP v2.6 • SDD &amp; SRS Compliant</p>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-6 md:p-8 overflow-y-auto">
            <!-- Header Halaman -->
            <div class="mb-6">
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 tracking-tight">Invoice &amp; Tagihan Mitra WO</h1>
                <p class="text-xs md:text-sm text-slate-500 mt-0.5">Unduh PDF tagihan resmi atau unggah resi bukti transfer bank Anda.</p>
            </div>

            <!-- Notifikasi Berhasil Upload -->
            <div id="uploadSuccessBanner" class="hidden mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-800 flex items-center justify-between gap-3">
                <span id="uploadSuccessText" class="font-semibold">Bukti transfer berhasil diunggah dan sedang diverifikasi.</span>
                <button type="button" onclick="document.getElementById('uploadSuccessBanner').classList.add('hidden')" class="font-bold text-emerald-700 hover:underline cursor-pointer">Tutup</button>
            </div>

            <!-- Grid Invoice -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Invoice 1 (#INV-0422 - LUNAS) -->
                <div data-search="#INV-0422 #ORD-042 LUNAS 8.750.000" class="invoice-card bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:border-slate-300 transition flex flex-col justify-between">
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
                        <button type="button" onclick="openInvoiceModal('INV-0422')" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-xl text-sm transition flex items-center justify-center space-x-2 shadow-xs cursor-pointer">
                            <span>Detail &amp; Unduh PDF</span>
                        </button>
                    </div>
                </div>

                <!-- Invoice 2 (#INV-0423 - BELUM LUNAS) -->
                <div data-search="#INV-0423 #ORD-015 BELUM LUNAS 8.200.000" class="invoice-card bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:border-slate-300 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="font-mono font-bold text-base text-blue-600">#INV-0423</span>
                            <span id="badge-INV-0423" class="bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold px-3 py-0.5 rounded-full">BELUM LUNAS</span>
                        </div>
                        <p class="text-xs text-slate-500 mb-4">ID Pesanan: <strong>#ORD-015</strong> • Tanggal: 2026-06-16</p>

                        <div class="mb-6">
                            <p class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Rp 8.200.000</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                        <button type="button" onclick="openInvoiceModal('INV-0423')" class="flex-[2] bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-xl text-sm transition flex items-center justify-center space-x-1 shadow-xs cursor-pointer">
                            <span>Detail &amp; Unduh PDF</span>
                        </button>
                        <button type="button" onclick="openUploadModal('INV-0423')" class="flex-[1.5] bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 px-3 rounded-xl text-sm transition flex items-center justify-center space-x-1 shadow-xs cursor-pointer">
                            <span>Bayar / Upload Bukti</span>
                        </button>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- MODAL DETAIL & UNDUH PDF INVOICE -->
    <div id="invoiceModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-[2px]">
        <div id="printableInvoiceArea" class="w-full max-w-lg rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
            <!-- Header Modal -->
            <div class="px-6 pt-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-4">
                <div>
                    <span class="text-[11px] font-bold text-[#0B57D0] tracking-wide uppercase block">DOKUMEN TAGIHAN RESMI</span>
                    <h2 id="invModalTitle" class="text-[20px] font-bold text-slate-900 mt-0.5">Invoice #INV-0422</h2>
                </div>
                <span id="invModalBadge" class="px-3.5 py-1 rounded-full text-[11px] font-bold bg-[#E6F4EA] text-[#137333]">LUNAS</span>
            </div>

            <!-- Body Modal -->
            <div class="px-6 py-5 max-h-[75vh] overflow-y-auto space-y-5">
                <!-- Info Klien & Rekening -->
                <div class="rounded-2xl bg-slate-50/90 border border-slate-200/80 p-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-[11.5px] text-slate-500">Ditagihkan Kepada:</p>
                        <p class="text-[13.5px] font-bold text-slate-900 mt-0.5">Citra Wedding Organizer</p>
                        <p class="text-[11.5px] text-slate-500 mt-0.5">Client ID: CW-8892</p>
                    </div>
                    <div class="sm:text-right space-y-0.5">
                        <p class="text-[11.5px] text-slate-500">Tanggal Invoice: <strong id="invModalDate" class="font-bold text-slate-800">2026-06-12</strong></p>
                        <p class="text-[11.5px] text-slate-500">Metode: <strong id="invModalMethod" class="font-bold text-slate-800">Bank Transfer BCA</strong></p>
                        <p class="text-[11.5px] text-slate-500">Rekening: <strong id="invModalAccount" class="font-bold text-slate-800">BCA 7720-8819-00 (CV Darul)</strong></p>
                    </div>
                </div>

                <!-- Daftar Layanan & Barang -->
                <div>
                    <p id="invModalOrderLabel" class="text-xs font-bold text-slate-800 mb-3">Daftar Layanan &amp; Barang (#ORD-042):</p>
                    <div id="invModalItems" class="divide-y divide-slate-100"></div>

                    <!-- Diskon Kemitraan -->
                    <div class="flex items-center justify-between pt-3 mt-2 border-t border-slate-100 text-xs">
                        <span class="text-slate-600">Diskon Kemitraan</span>
                        <span id="invModalDiscount" class="font-medium text-slate-600">-Rp 250.000</span>
                    </div>

                    <!-- Total Tagihan -->
                    <div class="flex items-center justify-between pt-4 mt-3 border-t border-slate-200">
                        <span class="text-[15px] font-bold text-[#0B57D0]">Total Tagihan</span>
                        <span id="invModalTotal" class="text-[17px] font-extrabold text-[#0B57D0]">Rp 8.750.000</span>
                    </div>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="no-print px-6 py-4 bg-white flex items-center justify-end gap-4">
                <button type="button" onclick="closeInvoiceModal()" class="px-3 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 transition cursor-pointer">
                    Tutup
                </button>
                <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] text-white font-semibold text-xs inline-flex items-center gap-2 shadow-xs transition cursor-pointer">
                    <i class="fa-solid fa-download"></i>
                    <span>Cetak / Unduh PDF Invoice</span>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL BAYAR / UPLOAD BUKTI TRANSFER -->
    <div id="uploadModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-[2px]">
        <div class="w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
            <div class="px-6 pt-6 pb-4 border-b border-slate-100 flex items-start justify-between">
                <div>
                    <span id="uploadInvCode" class="text-xs font-bold text-[#0B57D0]">#INV-0423</span>
                    <h3 class="text-lg font-bold text-slate-900 mt-0.5">Bayar / Upload Bukti Transfer</h3>
                </div>
                <button type="button" onclick="closeUploadModal()" class="p-1.5 rounded-full text-slate-500 hover:bg-slate-100 cursor-pointer">✕</button>
            </div>

            <form onsubmit="submitPaymentProof(event)" class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Rekening Tujuan Transfer</label>
                    <select class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-blue-500">
                        <option>BCA 7720-8819-00 (a.n. CV Darul)</option>
                        <option>Mandiri 130-00-8821902-1 (a.n. CV Darul)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal Transfer</label>
                    <input type="text" value="Rp 8.200.000" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Unggah Resi Bukti Transfer (JPG, PNG, PDF)</label>
                    <input type="file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#0B57D0] hover:file:bg-blue-100 cursor-pointer">
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeUploadModal()" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-600 hover:bg-slate-100 cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs cursor-pointer">Kirim Bukti</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle Sidebar
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.getElementById('sidebar')?.classList.toggle('hidden');
        });

        // Pencarian Invoice
        document.getElementById('searchInput')?.addEventListener('input', (e) => {
            const q = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.invoice-card').forEach(card => {
                const hay = (card.getAttribute('data-search') || '').toLowerCase();
                card.classList.toggle('hidden', !hay.includes(q));
            });
        });

        // Data Modal Detail & Unduh PDF
        const invoiceDetails = {
            'INV-0422': {
                title: 'Invoice #INV-0422',
                status: 'LUNAS',
                statusClass: 'px-3.5 py-1 rounded-full text-[11px] font-bold bg-[#E6F4EA] text-[#137333]',
                date: '2026-06-12',
                method: 'Bank Transfer BCA',
                account: 'BCA 7720-8819-00 (CV Darul)',
                orderLabel: 'Daftar Layanan & Barang (#ORD-042):',
                items: [
                    { name: 'Tenda Sarnafil 5×5m', qtyPrice: '2 × Rp 2.000.000', subtotal: 'Rp 4.000.000' },
                    { name: 'Kursi Futura + Cover Kain', qtyPrice: '150 × Rp 25.000', subtotal: 'Rp 3.750.000' },
                    { name: 'Meja IBM 180×45cm + Taplak', qtyPrice: '10 × Rp 150.000', subtotal: 'Rp 1.500.000' }
                ],
                discount: '-Rp 250.000',
                total: 'Rp 8.750.000'
            },
            'INV-0423': {
                title: 'Invoice #INV-0423',
                status: 'BELUM LUNAS',
                statusClass: 'px-3.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200',
                date: '2026-06-16',
                method: 'Bank Transfer BCA',
                account: 'BCA 7720-8819-00 (CV Darul)',
                orderLabel: 'Daftar Layanan & Barang (#ORD-015):',
                items: [
                    { name: 'Kursi Tiffany Gold Acrylic', qtyPrice: '80 × Rp 65.000', subtotal: 'Rp 5.200.000' },
                    { name: 'AC Standing 5 PK', qtyPrice: '4 × Rp 850.000', subtotal: 'Rp 3.400.000' }
                ],
                discount: '-Rp 400.000',
                total: 'Rp 8.200.000'
            }
        };

        function openInvoiceModal(invId) {
            const inv = invoiceDetails[invId] || invoiceDetails['INV-0422'];
            document.getElementById('invModalTitle').textContent = inv.title;

            const badge = document.getElementById('invModalBadge');
            badge.textContent = inv.status;
            badge.className = inv.statusClass;

            document.getElementById('invModalDate').textContent = inv.date;
            document.getElementById('invModalMethod').textContent = inv.method;
            document.getElementById('invModalAccount').textContent = inv.account;
            document.getElementById('invModalOrderLabel').textContent = inv.orderLabel;
            document.getElementById('invModalDiscount').textContent = inv.discount;
            document.getElementById('invModalTotal').textContent = inv.total;

            document.getElementById('invModalItems').innerHTML = inv.items.map(item => `
                <div class="py-3 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[13px] font-bold text-slate-900">${item.name}</p>
                        <p class="text-[11.5px] text-slate-500 mt-0.5">${item.qtyPrice}</p>
                    </div>
                    <span class="text-[13px] font-bold text-slate-900 shrink-0">${item.subtotal}</span>
                </div>
            `).join('');

            const modal = document.getElementById('invoiceModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeInvoiceModal() {
            const modal = document.getElementById('invoiceModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('invoiceModal').addEventListener('click', (e) => {
            if (e.target.id === 'invoiceModal') closeInvoiceModal();
        });

        // Modal Bayar / Upload Bukti
        let activeUploadInv = 'INV-0423';

        function openUploadModal(invId) {
            activeUploadInv = invId;
            document.getElementById('uploadInvCode').textContent = '#' + invId;
            const modal = document.getElementById('uploadModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeUploadModal() {
            const modal = document.getElementById('uploadModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitPaymentProof(e) {
            e.preventDefault();
            closeUploadModal();
            const badge = document.getElementById('badge-' + activeUploadInv);
            if (badge) {
                badge.textContent = 'MENUNGGU VERIFIKASI';
                badge.className = 'bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold px-3 py-0.5 rounded-full';
            }
            const banner = document.getElementById('uploadSuccessBanner');
            document.getElementById('uploadSuccessText').textContent = `Resi bukti transfer untuk #${activeUploadInv} berhasil diunggah dan sedang diverifikasi bagian Keuangan.`;
            banner.classList.remove('hidden');
        }

        document.getElementById('uploadModal').addEventListener('click', (e) => {
            if (e.target.id === 'uploadModal') closeUploadModal();
        });
    </script>
</body>
</html>