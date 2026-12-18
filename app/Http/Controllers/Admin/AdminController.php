<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminPortalData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function switchPreviewRole(Request $request, string $role): RedirectResponse
    {
        $roles = AdminPortalData::roles();
        if (array_key_exists($role, $roles)) {
            $request->session()->put('admin_preview_role', $role);
        }

        $target = url()->previous();
        if (! $target || ! str_contains($target, '/admin')) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->to($target);
    }

    public function dashboard(Request $request): View
    {
        $shared = $this->sharedViewData($request, 'dashboard');
        $orders = AdminPortalData::orders();
        $inventory = AdminPortalData::inventory();
        $fleet = AdminPortalData::fleet();
        $invoices = AdminPortalData::invoices();

        $pendingOrders = array_values(array_filter($orders, fn ($o) => $o['status'] === 'Menunggu_Review'));
        $totalRusak = array_sum(array_column($inventory, 'rusak'));
        $trukJalan = count(array_filter($fleet, fn ($f) => $f['status'] === 'BERGERAK'));
        $unpaidTotal = array_sum(array_map(
            fn ($inv) => $inv['status_bayar'] !== 'Lunas' ? max(0, $inv['total'] - $inv['diskon']) : 0,
            $invoices
        ));

        return view('admin.dashboard', array_merge($shared, [
            'orders' => $orders,
            'pendingOrders' => $pendingOrders,
            'pendingCount' => count($pendingOrders),
            'totalRusak' => $totalRusak,
            'trukJalan' => $trukJalan,
            'totalArmada' => count($fleet),
            'unpaidTotal' => $unpaidTotal,
            'occupancy' => AdminPortalData::occupancyByCategory(),
            'revenueOverview' => AdminPortalData::revenueOverview(),
        ]));
    }

    public function orders(Request $request): View
    {
        $shared = $this->sharedViewData($request, 'orders');
        if (! AdminPortalData::canView($shared['currentRole'], 'pesanan')) {
            return $this->restricted($shared, 'Pesanan & Approval');
        }

        return view('admin.orders', array_merge($shared, [
            'orders' => AdminPortalData::orders(),
            'statusTabs' => ['Semua', 'Menunggu_Review', 'Dikonfirmasi', 'Lunas', 'Dijadwalkan', 'Dalam_Pengiriman', 'Dipasang', 'Selesai', 'Ditolak'],
        ]));
    }

    public function inventory(Request $request): View
    {
        $shared = $this->sharedViewData($request, 'inventory');
        if (! AdminPortalData::canView($shared['currentRole'], 'master_gudang')) {
            return $this->restricted($shared, 'Inventaris Gudang');
        }

        return view('admin.inventory', array_merge($shared, [
            'warehouses' => AdminPortalData::warehouses(),
            'categories' => ['Semua', 'tenda', 'kursi', 'meja', 'kain', 'panggung', 'blower', 'ac'],
            'logisticsLogs' => AdminPortalData::logisticsLogs(),
            'damageReports' => AdminPortalData::damageReports(),
            'stokOpnameHistory' => AdminPortalData::stokOpnameHistory(),
        ]));
    }

    public function schedule(Request $request): View
    {
        $shared = $this->sharedViewData($request, 'schedule');
        if (! AdminPortalData::canView($shared['currentRole'], 'jadwal')) {
            return $this->restricted($shared, 'Jadwal & Kru');
        }

        $orders = AdminPortalData::orders();
        $lunasOrders = array_values(array_filter($orders, fn ($o) => $o['status'] === 'Lunas'));

        return view('admin.schedule', array_merge($shared, [
            'schedules' => AdminPortalData::schedules(),
            'lunasOrders' => $lunasOrders,
            'fleet' => AdminPortalData::fleet(),
            'days' => [
                ['key' => 'Sen 12', 'd_name' => 'SEN', 'd_num' => '12'],
                ['key' => 'Sel 13', 'd_name' => 'SEL', 'd_num' => '13'],
                ['key' => 'Rab 14', 'd_name' => 'RAB', 'd_num' => '14'],
                ['key' => 'Kam 15', 'd_name' => 'KAM', 'd_num' => '15'],
                ['key' => 'Jum 16', 'd_name' => 'JUM', 'd_num' => '16'],
                ['key' => 'Sab 17', 'd_name' => 'SAB', 'd_num' => '17'],
            ],
        ]));
    }

    public function fleet(Request $request): View
    {
        $shared = $this->sharedViewData($request, 'fleet');
        if (! AdminPortalData::canView($shared['currentRole'], 'armada_gps')) {
            return $this->restricted($shared, 'Monitoring GPS Live');
        }

        return view('admin.fleet', array_merge($shared, [
            'fleet' => AdminPortalData::fleet(),
        ]));
    }

    public function finance(Request $request): View
    {
        $shared = $this->sharedViewData($request, 'finance');
        if (! AdminPortalData::canView($shared['currentRole'], 'invoice')) {
            return $this->restricted($shared, 'Keuangan & Payroll');
        }

        $orders = AdminPortalData::orders();
        $confirmedOrders = array_values(array_filter($orders, fn ($o) => $o['status'] === 'Dikonfirmasi'));

        return view('admin.finance', array_merge($shared, [
            'operationalCash' => AdminPortalData::operationalCash(),
            'payroll' => AdminPortalData::payroll(),
            'invoices' => AdminPortalData::invoices(),
            'orders' => $orders,
            'confirmedOrders' => $confirmedOrders,
        ]));
    }

    public function audit(Request $request): View
    {
        $shared = $this->sharedViewData($request, 'audit');
        if (! AdminPortalData::canView($shared['currentRole'], 'log_audit')) {
            return $this->restricted($shared, 'Log Audit & Notifikasi');
        }

        return view('admin.audit', $shared);
    }

    public function settings(Request $request): View
    {
        $shared = $this->sharedViewData($request, 'settings');
        if (! AdminPortalData::canView($shared['currentRole'], 'akun_akses')) {
            return $this->restricted($shared, 'Pengaturan & Akses');
        }

        return view('admin.settings', array_merge($shared, [
            'users' => AdminPortalData::users(),
            'matrix' => AdminPortalData::permissions(),
        ]));
    }

    private function restricted(array $shared, string $title): View
    {
        return view('admin.restricted', array_merge($shared, [
            'restrictedTitle' => $title,
        ]));
    }

    private function resolveRole(Request $request): string
    {
        $roles = AdminPortalData::roles();
        $queryRole = $request->query('role');

        if (is_string($queryRole) && array_key_exists($queryRole, $roles)) {
            $request->session()->put('admin_preview_role', $queryRole);
            return $queryRole;
        }

        $sessionRole = $request->session()->get('admin_preview_role', AdminPortalData::DEFAULT_ROLE);

        return array_key_exists($sessionRole, $roles) ? $sessionRole : AdminPortalData::DEFAULT_ROLE;
    }

    private function sharedViewData(Request $request, string $activePage): array
    {
        $currentRole = $this->resolveRole($request);
        $allRoles = AdminPortalData::roles();
        $inventory = AdminPortalData::inventory();
        $auditLogs = AdminPortalData::auditLogs();

        $totalAset = array_sum(array_column($inventory, 'total')) ?: 1;
        $totalBagus = array_sum(array_column($inventory, 'bagus'));
        $pctReady = (int) round(($totalBagus / $totalAset) * 100);
        $unreadNotifs = count(array_filter($auditLogs, fn ($l) => $l['unread']));

        return [
            'currentRole' => $currentRole,
            'roleMeta' => $allRoles[$currentRole],
            'allRoles' => $allRoles,
            'navItems' => AdminPortalData::navItems($currentRole),
            'activePage' => $activePage,
            'searchQuery' => (string) $request->query('q', ''),
            'auditLogs' => $auditLogs,
            'unreadNotifs' => $unreadNotifs,
            'inventory' => $inventory,
            'inventoryStats' => [
                'total_aset' => $totalAset,
                'total_bagus' => $totalBagus,
                'pct_ready' => $pctReady,
            ],
            'can' => [
                'create_order' => AdminPortalData::canManage($currentRole, 'pesanan'),
                'manage_orders' => AdminPortalData::canManage($currentRole, 'pesanan'),
                'view_orders' => AdminPortalData::canView($currentRole, 'pesanan'),
                'view_inventory' => AdminPortalData::canView($currentRole, 'master_gudang'),
                'manage_inventory' => AdminPortalData::canManage($currentRole, 'master_gudang'),
                'view_mutasi_qc' => AdminPortalData::canView($currentRole, 'barang_mutasi'),
                'manage_mutasi_qc' => AdminPortalData::canManage($currentRole, 'barang_mutasi'),
                'manage_stok_opname' => AdminPortalData::canManage($currentRole, 'stok_opname'),
                'manage_kerusakan' => AdminPortalData::canManage($currentRole, 'kerusakan'),
                'view_schedule' => AdminPortalData::canView($currentRole, 'jadwal'),
                'manage_schedule' => AdminPortalData::canManage($currentRole, 'jadwal'),
                'view_fleet' => AdminPortalData::canView($currentRole, 'armada_gps'),
                'manage_fleet' => AdminPortalData::canManage($currentRole, 'armada_gps'),
                'view_finance' => AdminPortalData::canView($currentRole, 'invoice'),
                'create_invoice' => AdminPortalData::canManage($currentRole, 'invoice'),
                'verify_payment' => $currentRole === 'keuangan',
                'calc_upah' => $currentRole === 'manajer',
                'pay_upah' => $currentRole === 'keuangan',
                'manage_dana_operasional' => AdminPortalData::canManage($currentRole, 'dana_operasional'),
                'view_audit' => AdminPortalData::canView($currentRole, 'log_audit'),
                'view_settings' => AdminPortalData::canView($currentRole, 'akun_akses'),
                'manage_settings' => AdminPortalData::canManage($currentRole, 'akun_akses'),
                'export_reports' => AdminPortalData::canView($currentRole, 'laporan'),
            ],
        ];
    }
}
