<?php

namespace App\Support;

/**
 * Pusat data dummy dan matriks hak akses Admin Portal CV Darul.
 * Dirancang agar mudah diganti dengan query database/Eloquent pada tahap backend.
 */
class AdminPortalData
{
    public const DEFAULT_ROLE = 'super_admin';

    /**
     * Daftar sub-peran admin untuk pratinjau RBAC sesuai PRD.
     */
    public static function roles(): array
    {
        return [
            'super_admin' => [
                'id' => 'super_admin',
                'short_label' => 'Super Admin',
                'name' => 'Bapak Darul',
                'full_title' => 'Bapak Darul (Super Admin)',
                'role_label' => 'Super Admin / Owner',
                'emp_id' => 'OWN-001-000',
                'email' => 'owner@cvdarul.co.id',
                'phone' => '+62 811-220-001',
                'office' => 'Headquarter Cimahi - Padalarang',
                'avatar_bg' => '#188038',
                'initial' => 'B',
                'portal_name' => 'Executive Owner',
                'icon' => 'shield_person',
            ],
            'manajer' => [
                'id' => 'manajer',
                'short_label' => 'Manajer',
                'name' => 'Darul',
                'full_title' => 'Darul (Manajer)',
                'role_label' => 'Manajer Operasional',
                'emp_id' => 'ADM-001-001',
                'email' => 'darul.manajer@cvdarul.co.id',
                'phone' => '+62 811-987-654',
                'office' => 'Kantor Pusat Padalarang',
                'avatar_bg' => '#0B57D0',
                'initial' => 'D',
                'portal_name' => 'OpsControl Manager',
                'icon' => 'admin_panel_settings',
            ],
            'keuangan' => [
                'id' => 'keuangan',
                'short_label' => 'Keuangan',
                'name' => 'Ibu Darul',
                'full_title' => 'Ibu Darul (Keuangan)',
                'role_label' => 'Keuangan & Payroll',
                'emp_id' => 'FIN-001-002',
                'email' => 'keuangan@cvdarul.co.id',
                'phone' => '+62 811-220-002',
                'office' => 'Kantor Pusat Padalarang',
                'avatar_bg' => '#E37400',
                'initial' => 'I',
                'portal_name' => 'Finance & Billing',
                'icon' => 'account_balance_wallet',
            ],
            'gudang' => [
                'id' => 'gudang',
                'short_label' => 'Gudang',
                'name' => 'Rizky Firmansyah',
                'full_title' => 'Rizky (Admin Gudang)',
                'role_label' => 'Admin Gudang & Logistik',
                'emp_id' => 'GDG-002-003',
                'email' => 'admin.gudang@cvdarul.co.id',
                'phone' => '+62 812-8877-6655',
                'office' => 'Gudang 1 - Besi Padalarang',
                'avatar_bg' => '#6750A4',
                'initial' => 'R',
                'portal_name' => 'Warehouse Admin',
                'icon' => 'warehouse',
            ],
        ];
    }

    /**
     * Matriks Hak Akses dari PRD.md:
     * 'K' = Kelola, 'L' = Lihat saja, '-' = Tidak ada akses.
     */
    public static function permissions(): array
    {
        return [
            'akun_akses'       => ['super_admin' => 'K', 'manajer' => '-', 'keuangan' => '-', 'gudang' => '-'],
            'log_audit'        => ['super_admin' => 'L', 'manajer' => '-', 'keuangan' => '-', 'gudang' => '-'],
            'dashboard'        => ['super_admin' => 'L', 'manajer' => 'L', 'keuangan' => 'L', 'gudang' => 'L'],
            'katalog'          => ['super_admin' => 'K', 'manajer' => 'L', 'keuangan' => 'L', 'gudang' => 'K'],
            'pesanan'          => ['super_admin' => 'K', 'manajer' => 'K', 'keuangan' => 'L', 'gudang' => 'L'],
            'master_gudang'    => ['super_admin' => 'K', 'manajer' => 'L', 'keuangan' => 'L', 'gudang' => 'K'],
            'barang_mutasi'    => ['super_admin' => 'L', 'manajer' => 'K', 'keuangan' => '-', 'gudang' => 'K'],
            'qc'               => ['super_admin' => 'L', 'manajer' => 'K', 'keuangan' => '-', 'gudang' => 'K'],
            'stok_opname'      => ['super_admin' => 'L', 'manajer' => 'L', 'keuangan' => 'L', 'gudang' => 'K'],
            'kerusakan'        => ['super_admin' => 'L', 'manajer' => 'L', 'keuangan' => 'L', 'gudang' => 'K'],
            'jadwal'           => ['super_admin' => 'K', 'manajer' => 'K', 'keuangan' => '-', 'gudang' => 'L'],
            'armada_gps'       => ['super_admin' => 'L', 'manajer' => 'K', 'keuangan' => '-', 'gudang' => '-'],
            'invoice'          => ['super_admin' => 'L', 'manajer' => 'K', 'keuangan' => 'K', 'gudang' => '-'],
            'upah_bonus'       => ['super_admin' => 'L', 'manajer' => 'K', 'keuangan' => 'K', 'gudang' => '-'],
            'dana_operasional' => ['super_admin' => 'L', 'manajer' => 'L', 'keuangan' => 'K', 'gudang' => '-'],
            'laporan'          => ['super_admin' => 'L', 'manajer' => 'L', 'keuangan' => 'L', 'gudang' => 'L'],
        ];
    }

    public static function accessLevel(string $role, string $module): string
    {
        $matrix = self::permissions();
        return $matrix[$module][$role] ?? '-';
    }

    public static function canView(string $role, string $module): bool
    {
        return self::accessLevel($role, $module) !== '-';
    }

    public static function canManage(string $role, string $module): bool
    {
        return self::accessLevel($role, $module) === 'K';
    }

    /**
     * Daftar menu sidebar Admin Portal sesuai PRD, otomatis disaring oleh hak akses.
     */
    public static function navItems(string $role): array
    {
        $pendingOrders = count(array_filter(self::orders(), fn ($o) => $o['status'] === 'Menunggu_Review'));
        $urgentLogs = count(array_filter(self::auditLogs(), fn ($l) => $l['type'] === 'URGENT' && $l['unread']));

        $items = [
            [
                'id' => 'dashboard',
                'route' => 'admin.dashboard',
                'label' => 'Beranda Overview',
                'icon' => 'dashboard',
                'module' => 'dashboard',
                'badge' => null,
            ],
            [
                'id' => 'orders',
                'route' => 'admin.orders',
                'label' => 'Pesanan & Approval',
                'icon' => 'assignment_turned_in',
                'module' => 'pesanan',
                'badge' => $pendingOrders ?: null,
            ],
            [
                'id' => 'inventory',
                'route' => 'admin.inventory',
                'label' => 'Inventaris Gudang',
                'icon' => 'inventory_2',
                'module' => 'master_gudang',
                'badge' => null,
            ],
            [
                'id' => 'schedule',
                'route' => 'admin.schedule',
                'label' => 'Jadwal & Kru',
                'icon' => 'calendar_month',
                'module' => 'jadwal',
                'badge' => null,
            ],
            [
                'id' => 'fleet',
                'route' => 'admin.fleet',
                'label' => 'Monitoring GPS Live',
                'icon' => 'local_shipping',
                'module' => 'armada_gps',
                'badge' => null,
            ],
            [
                'id' => 'finance',
                'route' => 'admin.finance',
                'label' => 'Keuangan & Payroll',
                'icon' => 'payments',
                'module' => 'invoice',
                'badge' => null,
            ],
            [
                'id' => 'audit',
                'route' => 'admin.audit',
                'label' => 'Log Audit & Notifikasi',
                'icon' => 'notifications_active',
                'module' => 'log_audit',
                'badge' => $urgentLogs ?: null,
            ],
            [
                'id' => 'settings',
                'route' => 'admin.settings',
                'label' => 'Pengaturan & Akses',
                'icon' => 'settings',
                'module' => 'akun_akses',
                'badge' => null,
            ],
        ];

        return array_values(array_filter($items, fn ($item) => self::canView($role, $item['module'])));
    }

    public static function warehouses(): array
    {
        return [
            ['id' => 'GDG-01', 'name' => 'Gudang 1 - Besi', 'jenis' => 'Konstruksi Berat', 'lokasi' => 'Jl. Raya Padalarang No. 45, Kab. Bandung Barat'],
            ['id' => 'GDG-02', 'name' => 'Gudang 2 - Dekorasi & Kain', 'jenis' => 'Tekstil & Furnitur', 'lokasi' => 'Jl. Cimindi Raya No. 112, Cimahi'],
            ['id' => 'GDG-03', 'name' => 'Gudang 3 - Elektrikal', 'jenis' => 'Pendingin & Panggung', 'lokasi' => 'Jl. Gatot Subroto No. 88, Cimahi'],
        ];
    }

    public static function inventory(): array
    {
        return [
            ['id' => 'TS-001', 'nama' => 'Tenda Sarnafil 5×5m', 'kategori' => 'tenda', 'total' => 50, 'bagus' => 45, 'rusak' => 5, 'terkunci' => 8, 'harga' => 2000000, 'satuan' => 'Unit/hari', 'gudang' => 'Gudang 1 - Besi', 'metode' => 'LIFO'],
            ['id' => 'KF-442', 'nama' => 'Kursi Futura + Cover Kain', 'kategori' => 'kursi', 'total' => 450, 'bagus' => 438, 'rusak' => 12, 'terkunci' => 150, 'harga' => 25000, 'satuan' => 'Pcs/hari', 'gudang' => 'Gudang 2 - Dekorasi & Kain', 'metode' => 'LIFO'],
            ['id' => 'KT-108', 'nama' => 'Kursi Tiffany Gold Acrylic', 'kategori' => 'kursi', 'total' => 120, 'bagus' => 102, 'rusak' => 18, 'terkunci' => 90, 'harga' => 65000, 'satuan' => 'Pcs/hari', 'gudang' => 'Gudang 2 - Dekorasi & Kain', 'metode' => 'LIFO'],
            ['id' => 'MJ-201', 'nama' => 'Meja IBM 180×45cm + Taplak', 'kategori' => 'meja', 'total' => 80, 'bagus' => 78, 'rusak' => 2, 'terkunci' => 15, 'harga' => 150000, 'satuan' => 'Unit/hari', 'gudang' => 'Gudang 2 - Dekorasi & Kain', 'metode' => 'LIFO'],
            ['id' => 'PG-301', 'nama' => 'Panggung Rigging 10×12m', 'kategori' => 'panggung', 'total' => 12, 'bagus' => 11, 'rusak' => 1, 'terkunci' => 2, 'harga' => 8500000, 'satuan' => 'Set/acara', 'gudang' => 'Gudang 1 - Besi', 'metode' => 'LIFO'],
            ['id' => 'AC-501', 'nama' => 'AC Standing 5 PK', 'kategori' => 'ac', 'total' => 32, 'bagus' => 30, 'rusak' => 2, 'terkunci' => 8, 'harga' => 750000, 'satuan' => 'Unit/hari', 'gudang' => 'Gudang 3 - Elektrikal', 'metode' => 'LIFO'],
            ['id' => 'BL-602', 'nama' => 'Misty Fan / Blower Air', 'kategori' => 'blower', 'total' => 40, 'bagus' => 38, 'rusak' => 2, 'terkunci' => 6, 'harga' => 350000, 'satuan' => 'Unit/hari', 'gudang' => 'Gudang 3 - Elektrikal', 'metode' => 'LIFO'],
            ['id' => 'KN-701', 'nama' => 'Kain Dekorasi Plafon & Tirai VIP', 'kategori' => 'kain', 'total' => 500, 'bagus' => 492, 'rusak' => 8, 'terkunci' => 120, 'harga' => 45000, 'satuan' => 'Roll/hari', 'gudang' => 'Gudang 2 - Dekorasi & Kain', 'metode' => 'LIFO'],
        ];
    }

    public static function orders(): array
    {
        return [
            [
                'id' => 'ORD-992',
                'wo' => 'Citra Wedding Organizer',
                'acara' => 'Pernikahan Risa & Aldi',
                'tgl_pesan' => '2026-06-20',
                'tgl_acara' => '2026-06-29',
                'lokasi' => 'Hotel Mulia, Senayan',
                'status' => 'Menunggu_Review',
                'stok_valid' => true,
                'field_manager' => 'Bpk. Heru S.',
                'catatan' => 'Akses melalui Loading Dock B pukul 07.00 WIB.',
                'items' => [
                    ['id_barang' => 'TS-001', 'nama' => 'Tenda Sarnafil 5×5m', 'qty' => 5, 'harga' => 2000000],
                    ['id_barang' => 'KF-442', 'nama' => 'Kursi Futura + Cover Kain', 'qty' => 150, 'harga' => 25000],
                ],
            ],
            [
                'id' => 'ORD-993',
                'wo' => 'PT Indo Makmur Event',
                'acara' => 'Gathering Korporat ABC',
                'tgl_pesan' => '2026-06-22',
                'tgl_acara' => '2026-07-02',
                'lokasi' => 'ICE BSD, Tangerang',
                'status' => 'Menunggu_Review',
                'stok_valid' => true,
                'field_manager' => 'Darul',
                'catatan' => 'Butuh instalasi panggung rigging H-1 malam.',
                'items' => [
                    ['id_barang' => 'PG-301', 'nama' => 'Panggung Rigging 10×12m', 'qty' => 1, 'harga' => 8500000],
                    ['id_barang' => 'AC-501', 'nama' => 'AC Standing 5 PK', 'qty' => 6, 'harga' => 750000],
                ],
            ],
            [
                'id' => 'ORD-042',
                'wo' => 'Citra Wedding Organizer',
                'acara' => 'Resepsi Grand Ballroom',
                'tgl_pesan' => '2026-06-10',
                'tgl_acara' => '2026-06-25',
                'lokasi' => 'Grand Ballroom, Jakarta Pusat',
                'status' => 'Dalam_Pengiriman',
                'stok_valid' => true,
                'field_manager' => 'Bpk. Heru S.',
                'catatan' => 'Armada B 1234 CD sedang dalam perjalanan.',
                'items' => [
                    ['id_barang' => 'TS-001', 'nama' => 'Tenda Sarnafil 5×5m', 'qty' => 2, 'harga' => 2000000],
                    ['id_barang' => 'KF-442', 'nama' => 'Kursi Futura + Cover Kain', 'qty' => 150, 'harga' => 25000],
                    ['id_barang' => 'MJ-201', 'nama' => 'Meja IBM 180×45cm + Taplak', 'qty' => 10, 'harga' => 150000],
                ],
            ],
            [
                'id' => 'ORD-015',
                'wo' => 'Citra Wedding Organizer',
                'acara' => 'Pernikahan Budi & Ani',
                'tgl_pesan' => '2026-06-15',
                'tgl_acara' => '2026-07-10',
                'lokasi' => 'Gedung Sate Convention, Bandung',
                'status' => 'Dikonfirmasi',
                'stok_valid' => true,
                'field_manager' => 'Ahmad Supriadi',
                'catatan' => 'Jadwal loading disiapkan H-2.',
                'items' => [
                    ['id_barang' => 'KT-108', 'nama' => 'Kursi Tiffany Gold Acrylic', 'qty' => 80, 'harga' => 65000],
                    ['id_barang' => 'AC-501', 'nama' => 'AC Standing 5 PK', 'qty' => 4, 'harga' => 750000],
                ],
            ],
            [
                'id' => 'ORD-048',
                'wo' => 'Mahkota Royal Wedding',
                'acara' => 'Akad & Resepsi Villa Lembang',
                'tgl_pesan' => '2026-06-18',
                'tgl_acara' => '2026-07-06',
                'lokasi' => 'Villa Istana Bunga, Lembang',
                'status' => 'Lunas',
                'stok_valid' => true,
                'field_manager' => 'Darul',
                'catatan' => 'Pembayaran terverifikasi, siap dibuatkan jadwal loading & kru.',
                'items' => [
                    ['id_barang' => 'TS-001', 'nama' => 'Tenda Sarnafil 5×5m', 'qty' => 3, 'harga' => 2000000],
                    ['id_barang' => 'KN-701', 'nama' => 'Kain Dekorasi Plafon & Tirai VIP', 'qty' => 40, 'harga' => 45000],
                ],
            ],
            [
                'id' => 'ORD-011',
                'wo' => 'Mahkota Royal Wedding',
                'acara' => 'Pernikahan Azahra & Dimas',
                'tgl_pesan' => '2026-06-05',
                'tgl_acara' => '2026-06-24',
                'lokasi' => 'Cisarua, Bogor',
                'status' => 'Dipasang',
                'stok_valid' => true,
                'field_manager' => 'Ahmad Supriadi',
                'catatan' => 'Instalasi tenda VIP selesai 100%.',
                'items' => [
                    ['id_barang' => 'TS-001', 'nama' => 'Tenda Sarnafil 5×5m', 'qty' => 4, 'harga' => 2000000],
                    ['id_barang' => 'BL-602', 'nama' => 'Misty Fan / Blower Air', 'qty' => 6, 'harga' => 350000],
                ],
            ],
        ];
    }

    public static function invoices(): array
    {
        return [
            ['id' => 'INV-0422', 'order_id' => 'ORD-042', 'wo' => 'Citra Wedding Organizer', 'client_id' => 'CW-8892', 'tanggal' => '2026-06-12', 'jatuh_tempo' => '2026-06-20', 'diskon' => 250000, 'total' => 9000000, 'status_bayar' => 'Lunas', 'metode' => 'Bank Transfer BCA', 'bukti_status' => 'Terverifikasi'],
            ['id' => 'INV-0423', 'order_id' => 'ORD-015', 'wo' => 'Citra Wedding Organizer', 'client_id' => 'CW-8892', 'tanggal' => '2026-06-16', 'jatuh_tempo' => '2026-06-28', 'diskon' => 0, 'total' => 8200000, 'status_bayar' => 'Belum Lunas', 'metode' => 'Menunggu Verifikasi Transfer', 'bukti_status' => 'Menunggu Verifikasi'],
            ['id' => 'INV-0419', 'order_id' => 'ORD-011', 'wo' => 'Mahkota Royal Wedding', 'client_id' => 'MR-4410', 'tanggal' => '2026-06-06', 'jatuh_tempo' => '2026-06-18', 'diskon' => 500000, 'total' => 9600000, 'status_bayar' => 'Jatuh_Tempo', 'metode' => 'Jatuh Tempo', 'bukti_status' => 'Belum Unggah'],
        ];
    }

    public static function logisticsLogs(): array
    {
        return [
            ['id' => 'MUT-01', 'id_barang' => 'TS-001', 'nama_barang' => 'Tenda Sarnafil 5×5m', 'id_pesanan' => 'ORD-042', 'jenis' => 'Barang Keluar (LIFO)', 'jumlah' => 2, 'qc_status' => 'Lolos QC', 'waktu' => 'Hari ini, 06:45', 'oleh' => 'Rizky Firmansyah'],
            ['id' => 'MUT-02', 'id_barang' => 'KF-442', 'nama_barang' => 'Kursi Futura + Cover Kain', 'id_pesanan' => 'ORD-042', 'jenis' => 'Barang Keluar (LIFO)', 'jumlah' => 150, 'qc_status' => 'Menunggu Persetujuan', 'waktu' => 'Hari ini, 07:10', 'oleh' => 'Rizky Firmansyah'],
            ['id' => 'MUT-03', 'id_barang' => 'KT-108', 'nama_barang' => 'Kursi Tiffany Gold Acrylic', 'id_pesanan' => 'ORD-011', 'jenis' => 'Barang Masuk (Kembali)', 'jumlah' => 60, 'qc_status' => 'Perlu Cek Kerusakan', 'waktu' => 'Kemarin, 22:15', 'oleh' => 'Ahmad Supriadi'],
        ];
    }

    public static function damageReports(): array
    {
        return [
            ['id' => 'DMG-201', 'id_barang' => 'KT-108', 'nama_barang' => 'Kursi Tiffany Gold Acrylic', 'id_pesanan' => 'ORD-011', 'jumlah' => 2, 'jenis' => 'Rusak', 'deskripsi' => 'Retak kaki penyangga saat pembongkaran di Sektor B-4.', 'status' => 'Menunggu Perbaikan', 'jadwal_perbaikan' => '2026-06-27', 'pelapor' => 'Ahmad Supriadi'],
            ['id' => 'DMG-202', 'id_barang' => 'TS-001', 'nama_barang' => 'Tenda Sarnafil 5×5m', 'id_pesanan' => 'ORD-042', 'jumlah' => 5, 'jenis' => 'Rusak', 'deskripsi' => 'Resleting dinding tenda macet dan perlu jahit ulang.', 'status' => 'Dalam Perbaikan', 'jadwal_perbaikan' => '2026-06-26', 'pelapor' => 'Rizky Firmansyah'],
        ];
    }

    public static function stokOpnameHistory(): array
    {
        return [
            ['id' => 'OPN-01', 'id_barang' => 'KT-108', 'nama_barang' => 'Kursi Tiffany Gold Acrylic', 'stok_sistem' => 122, 'stok_fisik' => 120, 'selisih' => -2, 'keterangan' => '2 unit masuk bengkel perbaikan cat rangka', 'petugas' => 'Rizky Firmansyah', 'tanggal' => '2026-06-20'],
            ['id' => 'OPN-02', 'id_barang' => 'KF-442', 'nama_barang' => 'Kursi Futura + Cover Kain', 'stok_sistem' => 450, 'stok_fisik' => 450, 'selisih' => 0, 'keterangan' => 'Cocok dengan rak Gudang 2', 'petugas' => 'Rizky Firmansyah', 'tanggal' => '2026-06-19'],
        ];
    }

    public static function orderTotal(array $order): int
    {
        return (int) array_sum(array_map(fn ($item) => $item['qty'] * $item['harga'], $order['items'] ?? []));
    }

    public static function schedules(): array
    {
        return [
            ['id' => 'JDW-01', 'day' => 'Rab 14', 'time' => '06:00 - 08:00', 'title' => 'Briefing Pagi Tim A', 'venue' => 'Headquarter Office Padalarang', 'type' => 'Koordinasi', 'status' => 'Selesai', 'kru' => 'Tim A (6 Orang)', 'order_id' => 'ORD-042'],
            ['id' => 'JDW-02', 'day' => 'Rab 14', 'time' => '08:00 - 12:00', 'title' => 'Pernikahan Risa & Aldi', 'venue' => 'Hotel Mulia, Senayan', 'type' => 'Pemasangan', 'status' => 'Berlangsung', 'kru' => 'Kru Lapangan 04 (5 Orang)', 'order_id' => 'ORD-042'],
            ['id' => 'JDW-03', 'day' => 'Rab 14', 'time' => '13:30 - 17:00', 'title' => 'Gathering Korporat ABC', 'venue' => 'ICE BSD, Tangerang', 'type' => 'Loading', 'status' => 'Mendatang', 'kru' => 'Tim B (4 Orang)', 'order_id' => 'ORD-993'],
            ['id' => 'JDW-04', 'day' => 'Rab 14', 'time' => '19:00 - 22:00', 'title' => 'Konser Jazz Senja', 'venue' => 'Sabuga ITB, Bandung', 'type' => 'Pemasangan', 'status' => 'Mendatang', 'kru' => 'Tim C (8 Orang)', 'order_id' => 'ORD-011'],
            ['id' => 'JDW-05', 'day' => 'Kam 15', 'time' => '09:00 - 14:00', 'title' => 'Pernikahan Budi & Ani', 'venue' => 'Gedung Sate Convention, Bandung', 'type' => 'Pemasangan', 'status' => 'Mendatang', 'kru' => 'Kru Lapangan 04 (5 Orang)', 'order_id' => 'ORD-015'],
            ['id' => 'JDW-06', 'day' => 'Jum 16', 'time' => '21:00 - 23:30', 'title' => 'Pembongkaran Resepsi Grand Ballroom', 'venue' => 'Grand Ballroom, Jakarta Pusat', 'type' => 'Pembongkaran', 'status' => 'Mendatang', 'kru' => 'Tim A & Tim B', 'order_id' => 'ORD-042'],
        ];
    }

    public static function fleet(): array
    {
        return [
            ['id' => 'ARM-01', 'plat' => 'B 1234 CD', 'jenis' => 'Truk Engkel Box', 'kapasitas' => '4 Ton', 'driver' => 'Ahmad Supriadi', 'status' => 'BERGERAK', 'tujuan' => 'Proyek Merdeka - Tower A (Jl. Merdeka No. 45)', 'eta' => '8 Menit (14:45 WIB)', 'last_update' => '12 detik lalu', 'lat' => -6.8891, 'lng' => 107.4982, 'speed' => '48 km/j', 'project_no' => 'PRJ-2026-089'],
            ['id' => 'ARM-02', 'plat' => 'B 5678 EF', 'jenis' => 'Truk Double Bak', 'kapasitas' => '8 Ton', 'driver' => 'Budiman', 'status' => 'PARKIR', 'tujuan' => 'Gudang 1 - Besi Padalarang', 'eta' => 'Standby Loading', 'last_update' => '2 menit lalu', 'lat' => -6.8422, 'lng' => 107.4750, 'speed' => '0 km/j', 'project_no' => 'PRJ-2026-091'],
            ['id' => 'ARM-03', 'plat' => 'B 9012 GH', 'jenis' => 'Pickup Blind Van', 'kapasitas' => '1.5 Ton', 'driver' => 'Chandra', 'status' => 'IDLE', 'tujuan' => 'Site Sudirman - Standby Acara', 'eta' => 'Lokasi Tercapai', 'last_update' => '1 menit lalu', 'lat' => -6.9147, 'lng' => 107.6098, 'speed' => '0 km/j', 'project_no' => 'PRJ-2026-085'],
            ['id' => 'ARM-04', 'plat' => 'D 4321 AB', 'jenis' => 'Truk Fuso Long', 'kapasitas' => '12 Ton', 'driver' => 'Dedi Kurniawan', 'status' => 'BERGERAK', 'tujuan' => 'ICE BSD Tangerang (Tol Cipularang KM 92)', 'eta' => '35 Menit', 'last_update' => '10 detik lalu', 'lat' => -6.7820, 'lng' => 107.4125, 'speed' => '62 km/j', 'project_no' => 'PRJ-2026-093'],
        ];
    }

    public static function payroll(): array
    {
        return [
            ['id' => 'EMP-026-004', 'nama' => 'Ahmad Supriadi', 'jabatan' => 'Kru Lapangan Senior', 'base_salary' => 4500000, 'jobs' => 24, 'bonus' => 250000, 'status_bayar' => 'Belum Dibayar'],
            ['id' => 'EMP-026-005', 'nama' => 'Dani Ramdani', 'jabatan' => 'Koordinator Dekorasi', 'base_salary' => 4500000, 'jobs' => 18, 'bonus' => 150000, 'status_bayar' => 'Dibayar'],
            ['id' => 'EMP-026-006', 'nama' => 'Rizky Maulana', 'jabatan' => 'Supir Armada Utama', 'base_salary' => 4200000, 'jobs' => 31, 'bonus' => 500000, 'status_bayar' => 'Belum Dibayar'],
            ['id' => 'EMP-026-007', 'nama' => 'Budiman Santoso', 'jabatan' => 'Kru Logistik & Rigging', 'base_salary' => 3900000, 'jobs' => 21, 'bonus' => 200000, 'status_bayar' => 'Dibayar'],
        ];
    }

    public static function operationalCash(): array
    {
        return [
            'weekly_limit' => 12450000,
            'used' => 4210000,
            'last_update' => 'Hari ini, 08:45 WIB',
            'expenses' => [
                ['id' => 'KAS-01', 'ket' => 'BBM Solar Truk B 1234 CD & D 4321 AB', 'nominal' => 1850000, 'tgl' => 'Hari ini, 07:30'],
                ['id' => 'KAS-02', 'ket' => 'Uang Makan & Lembur Tim Setup Hotel Mulia', 'nominal' => 1200000, 'tgl' => 'Kemarin, 19:00'],
                ['id' => 'KAS-03', 'ket' => 'Pembelian Baut & Tali Rigging Cadangan', 'nominal' => 1160000, 'tgl' => '2 hari lalu'],
            ],
        ];
    }

    public static function auditLogs(): array
    {
        return [
            ['id' => 'LOG-101', 'type' => 'URGENT', 'actor' => 'Ahmad Supriadi (Kru)', 'title' => 'LAPORAN KERUSAKAN MASUK!', 'desc' => 'Kru Ahmad melaporkan 2 unit Kursi Tiffany Gold mengalami retak kaki di Sektor B-4 / Gudang B.', 'time' => '2 menit lalu', 'unread' => true],
            ['id' => 'LOG-102', 'type' => 'SYSTEM', 'actor' => 'Ibu Darul (Keuangan)', 'title' => 'Pembayaran WO Sukses — Invoice #INV-0422', 'desc' => 'Transaksi Rp 9.000.000 dari Citra Wedding Organizer telah diverifikasi oleh sistem keuangan.', 'time' => '15 menit lalu', 'unread' => true],
            ['id' => 'LOG-103', 'type' => 'URGENT', 'actor' => 'Sistem Stok LIFO', 'title' => 'STOK MENIPIS KRITIS!', 'desc' => 'Kursi Tiffany Gold Acrylic (KT-108) tersisa 12 unit bebas sewa di Gudang 2. Segera jadwalkan perbaikan.', 'time' => '1 jam lalu', 'unread' => true],
            ['id' => 'LOG-104', 'type' => 'INFO', 'actor' => 'Ahmad Supriadi (Kru)', 'title' => 'Keberangkatan Armada B 1234 CD Terverifikasi', 'desc' => 'Standard QC Checklist & metode LIFO selesai dikonfirmasi oleh Ahmad Supriadi.', 'time' => '2 jam lalu', 'unread' => false],
        ];
    }

    public static function users(): array
    {
        return [
            ['id' => 'USR-001', 'nama' => 'Bapak Darul', 'email' => 'owner@cvdarul.co.id', 'no_hp' => '0811-220-001', 'role' => 'admin', 'sub_role' => 'super_admin', 'aktif' => true],
            ['id' => 'USR-002', 'nama' => 'Darul', 'email' => 'darul.manajer@cvdarul.co.id', 'no_hp' => '0811-987-654', 'role' => 'admin', 'sub_role' => 'manajer', 'aktif' => true],
            ['id' => 'USR-003', 'nama' => 'Ibu Darul', 'email' => 'keuangan@cvdarul.co.id', 'no_hp' => '0811-220-002', 'role' => 'admin', 'sub_role' => 'keuangan', 'aktif' => true],
            ['id' => 'USR-004', 'nama' => 'Rizky Firmansyah', 'email' => 'admin.gudang@cvdarul.co.id', 'no_hp' => '0812-8877-6655', 'role' => 'admin', 'sub_role' => 'gudang', 'aktif' => true],
            ['id' => 'USR-005', 'nama' => 'Ahmad Supriadi', 'email' => 'ahmad23@cvdarul.co.id', 'no_hp' => '0812-3456-7890', 'role' => 'kru', 'sub_role' => null, 'aktif' => true],
            ['id' => 'USR-006', 'nama' => 'Budiman Santoso', 'email' => 'budiman@cvdarul.co.id', 'no_hp' => '0813-4455-7788', 'role' => 'kru', 'sub_role' => null, 'aktif' => true],
            ['id' => 'USR-007', 'nama' => 'Dani Ramdani', 'email' => 'dani.dekor@cvdarul.co.id', 'no_hp' => '0815-1122-3344', 'role' => 'kru', 'sub_role' => null, 'aktif' => false],
        ];
    }

    public static function revenueOverview(): array
    {
        return [
            ['month' => 'Jan', 'amount' => 48000000],
            ['month' => 'Feb', 'amount' => 62000000],
            ['month' => 'Mar', 'amount' => 75000000],
            ['month' => 'Apr', 'amount' => 58000000],
            ['month' => 'Mei', 'amount' => 92000000],
            ['month' => 'Jun', 'amount' => 112000000],
        ];
    }

    public static function occupancyByCategory(): array
    {
        $calc = function (string $kategori): int {
            $items = array_filter(self::inventory(), fn ($i) => $i['kategori'] === $kategori);
            $total = array_sum(array_column($items, 'total')) ?: 1;
            $locked = array_sum(array_map(fn ($i) => $i['terkunci'] + $i['rusak'], $items));

            return (int) min(96, max(35, round(($locked / $total) * 100) + 45));
        };

        return [
            ['label' => 'Tenda / Tents', 'pct' => $calc('tenda'), 'color' => '#0B57D0'],
            ['label' => 'Kursi / Chairs (Futura & Tiffany)', 'pct' => $calc('kursi'), 'color' => '#006A6A'],
            ['label' => 'Pendingin Ruangan (AC & Blower)', 'pct' => $calc('ac'), 'color' => '#6750A4'],
        ];
    }

    public static function formatRupiah(int|float $num): string
    {
        return 'Rp ' . number_format($num, 0, ',', '.');
    }

    public static function formatShortRupiah(int|float $num): string
    {
        if ($num >= 1000000) {
            $formatted = number_format($num / 1000000, 1, '.', '');
            $formatted = str_ends_with($formatted, '.0') ? substr($formatted, 0, -2) : $formatted;
            return 'Rp ' . $formatted . 'M';
        }

        return self::formatRupiah($num);
    }
}
