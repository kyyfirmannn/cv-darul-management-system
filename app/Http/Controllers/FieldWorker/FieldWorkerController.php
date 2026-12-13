<?php

namespace App\Http\Controllers\FieldWorker;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FieldWorkerController extends Controller
{
    /**
     * Daftar inventaris sementara hingga model Inventaris terhubung ke database.
     *
     * @return array<int, array{id: string, nama: string, gudang: string}>
     */
    private function inventoryItems(): array
    {
        return [
            ['id' => 'TS-001', 'nama' => 'Tenda Sarnafil 5×5m', 'gudang' => 'Gudang 1 - Besi'],
            ['id' => 'KF-442', 'nama' => 'Kursi Futura + Cover Kain', 'gudang' => 'Gudang 2 - Dekorasi & Kain'],
            ['id' => 'KT-108', 'nama' => 'Kursi Tiffany Gold Acrylic', 'gudang' => 'Gudang 2 - Dekorasi & Kain'],
            ['id' => 'MJ-201', 'nama' => 'Meja IBM 180×45cm + Taplak', 'gudang' => 'Gudang 2 - Dekorasi & Kain'],
            ['id' => 'PG-301', 'nama' => 'Panggung Rigging 10×12m', 'gudang' => 'Gudang 1 - Besi'],
            ['id' => 'AC-501', 'nama' => 'AC Standing 5 PK', 'gudang' => 'Gudang 3 - Elektrikal'],
            ['id' => 'BL-602', 'nama' => 'Misty Fan / Blower Air', 'gudang' => 'Gudang 3 - Elektrikal'],
            ['id' => 'KN-701', 'nama' => 'Kain Dekorasi Plafon & Tirai VIP', 'gudang' => 'Gudang 2 - Dekorasi & Kain'],
        ];
    }

    /**
     * Tampilkan halaman Form Pelaporan Kerusakan / Kehilangan.
     */
    public function damageReport(): View
    {
        return view('KruDashboard.lapor-kerusakan', [
            'inventoryItems' => $this->inventoryItems(),
            'conditions' => [
                'Rusak Ringan',
                'Rusak Berat',
                'Hilang / Kurang',
            ],
        ]);
    }

    /**
     * Validasi dan proses pengiriman laporan kerusakan dari kru lapangan.
     */
    public function storeDamageReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
            'condition' => ['required', 'string', 'in:Rusak Ringan,Rusak Berat,Hilang / Kurang'],
            'description' => ['required', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $selectedItem = collect($this->inventoryItems())
            ->firstWhere('id', $validated['item_id']);

        $itemName = $selectedItem
            ? "{$selectedItem['nama']} (#{$selectedItem['id']})"
            : $validated['item_id'];

        return redirect()
            ->route('crew.lapor-kerusakan')
            ->with('success', "Laporan kerusakan untuk {$itemName} ({$validated['quantity']} unit — {$validated['condition']}) berhasil dikirim ke Manajer.");
    }
}
