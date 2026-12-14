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
        return $this->renderPlaceholder($request, 'orders', 'pesanan', 'Pesanan & Approval');
    }

    public function inventory(Request $request): View
    {
        return $this->renderPlaceholder($request, 'inventory', 'master_gudang', 'Inventaris Gudang');
    }

    public function schedule(Request $request): View
    {
        return $this->renderPlaceholder($request, 'schedule', 'jadwal', 'Jadwal & Kru');
    }

    public function fleet(Request $request): View
    {
        return $this->renderPlaceholder($request, 'fleet', 'armada_gps', 'Monitoring GPS Live');
    }

    public function finance(Request $request): View
    {
        return $this->renderPlaceholder($request, 'finance', 'invoice', 'Keuangan & Payroll');
    }

    public function audit(Request $request): View
    {
        return $this->renderPlaceholder($request, 'audit', 'log_audit', 'Log Audit & Notifikasi');
    }

    public function settings(Request $request): View
    {
        return $this->renderPlaceholder($request, 'settings', 'akun_akses', 'Pengaturan & Akses');
    }

    private function renderPlaceholder(Request $request, string $activePage, string $module, string $title): View
    {
        $shared = $this->sharedViewData($request, $activePage);
        if (! AdminPortalData::canView($shared['currentRole'], $module)) {
            return view('admin.restricted', array_merge($shared, [
                'restrictedTitle' => $title,
            ]));
        }

        return view('admin.placeholder', array_merge($shared, [
            'pageTitle' => $title,
            'moduleLevel' => AdminPortalData::accessLevel($shared['currentRole'], $module),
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
                'view_schedule' => AdminPortalData::canView($currentRole, 'jadwal'),
                'view_fleet' => AdminPortalData::canView($currentRole, 'armada_gps'),
                'view_finance' => AdminPortalData::canView($currentRole, 'invoice'),
                'view_audit' => AdminPortalData::canView($currentRole, 'log_audit'),
                'view_settings' => AdminPortalData::canView($currentRole, 'akun_akses'),
                'export_reports' => AdminPortalData::canView($currentRole, 'laporan'),
            ],
        ];
    }
}
