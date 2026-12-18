<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function dashboard(): View
    {
        $portal = [
            'brand_name' => 'CV Darul',
            'badge_name' => 'Workspace',
            'portal_label' => 'Client / WO Portal',
            'role_label' => 'Citra Wedding Organizer',
            'avatar_initial' => 'C',
            'unread_notifications' => 3,
            'cta_label' => 'Pesan Baru WO',
            'footer_version' => 'CV Darul ERP v2.6 • SDD & SRS Compliant',
            'inventory_readiness' => [
                'title' => 'Kesiapan Inventaris Gudang',
                'percent' => 98,
                'summary' => '1.254 dari 1.284 unit siap sewa (98%)',
            ],
        ];

        $menuItems = [
            [
                'key' => 'beranda',
                'label' => 'Beranda Klien',
                'icon' => 'bi-house-door',
                'route' => 'client.dashboard',
                'badge' => null,
            ],
            [
                'key' => 'katalog',
                'label' => 'Katalog & Pesan',
                'icon' => 'bi-box-seam',
                'route' => 'client.dashboard',
                'badge' => null,
            ],
            [
                'key' => 'pesanan',
                'label' => 'Pesanan Saya',
                'icon' => 'bi-truck',
                'route' => 'client.dashboard',
                'badge' => 3,
            ],
            [
                'key' => 'invoice',
                'label' => 'Invoice & Bayar',
                'icon' => 'bi-receipt',
                'route' => 'client.dashboard',
                'badge' => null,
            ],
            [
                'key' => 'ulasan',
                'label' => 'Ulasan & Notifikasi',
                'icon' => 'bi-bell',
                'route' => 'client.dashboard',
                'badge' => null,
            ],
        ];

        $hero = [
            'tag' => 'MITRA WEDDING ORGANIZER • PESANAN MILIK SENDIRI',
            'title' => 'Cek Stok & Pesan Perlengkapan Acara',
            'description' => 'Pilih barang sesuai tanggal acara (ketersediaan otomatis menghitung bentrok H-1 s/d H+1 jika jadwal belum terbit), pantau status pesanan, lalu unggah bukti transfer.',
            'button_text' => 'Pesan Baru Sekarang',
            'stats' => [
                ['value' => '42', 'label' => 'Total Pesanan', 'rating' => false],
                ['value' => '38', 'label' => 'Pesanan Selesai', 'rating' => false],
                ['value' => '4.9', 'label' => 'Rating Mitra', 'rating' => true],
            ],
        ];

        $orders = [
            [
                'code' => '#ORD-982',
                'status' => 'Menunggu_Review',
                'status_label' => 'Menunggu Review',
                'status_class' => 'badge-status-review',
                'title' => 'Pernikahan Risa & Aldi',
                'date' => '2026-06-29',
                'venue' => 'Hotel Mulia, Senayan',
                'total' => 'Rp 13.750.000',
                'action_text' => 'Detail Pesanan',
            ],
            [
                'code' => '#ORD-042',
                'status' => 'Dalam_Pengiriman',
                'status_label' => 'Dalam Pengiriman',
                'status_class' => 'badge-status-shipping',
                'title' => 'Resepsi Grand Ballroom',
                'date' => '2026-06-25',
                'venue' => 'Grand Ballroom, Jakarta Pusat',
                'total' => 'Rp 9.250.000',
                'action_text' => 'Lacak Status',
            ],
            [
                'code' => '#ORD-015',
                'status' => 'Invoice_Dibuat',
                'status_label' => 'Invoice Dibuat (Unggah Bukti)',
                'status_class' => 'badge-status-confirmed',
                'title' => 'Pernikahan Budi & Ani',
                'date' => '2026-07-10',
                'venue' => 'Gedung Sate Convention, Bandung',
                'total' => 'Rp 8.200.000',
                'action_text' => 'Unggah Bukti Bayar',
            ],
        ];

        return view('client.dashboard', compact('portal', 'menuItems', 'hero', 'orders') + [
            'activeMenu' => 'beranda',
        ]);
    }

    public function catalog(): View
    {
        return view('client.catalog');
    }

    public function orders(): View
    {
        return view('client.pesanan');
    }

    public function tracking(): View
    {
        return view('client.pesanan-lacak');
    }

    public function invoices(): View
    {
        return view('client.invoice');
    }

    public function profile(): View
    {
        return view('client.profil');
    }
}