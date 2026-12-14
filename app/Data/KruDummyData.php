<?php

namespace App\Data;

/**
 * Pusat data dummy sementara untuk Portal Kru Lapangan (Field Worker Portal).
 * Struktur field disesuaikan dengan skema tabel pada PRD.md agar mudah
 * diganti dengan query database/Eloquent pada tahap backend nanti.
 */
class KruDummyData
{
    /**
     * Profil kru yang sedang masuk (tabel users + karyawan).
     *
     * @return array<string, mixed>
     */
    public static function crewProfile(): array
    {
        return [
            'id_user' => 'USR-KRU-04',
            'id_karyawan' => 'EMP-026-004',
            'nama' => 'Ahmad Supriadi',
            'inisial' => 'A',
            'jabatan' => 'Kru Lapangan Senior',
            'role' => 'kru',
            'hub' => 'Hub Padalarang & Cikarang',
            'email' => 'ahmad23@cvdarul.co.id',
            'no_hp' => '+62 812-3456-7890',
            'portal_name' => 'Field Crew Portal',
        ];
    }

    /**
     * Item menu sidebar/drawer sesuai matriks hak akses Kru pada PRD.md.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function navItems(): array
    {
        return [
            [
                'id' => 'beranda',
                'label' => 'Beranda Kru',
                'short_label' => 'Beranda',
                'icon' => 'home',
                'route' => 'kru.beranda',
                'active_patterns' => ['kru.beranda', 'kru.home'],
            ],
            [
                'id' => 'jadwal',
                'label' => 'Jadwal & Loading List',
                'short_label' => 'Jadwal',
                'icon' => 'event_note',
                'route' => null,
                'active_patterns' => ['kru.jadwal*'],
            ],
            [
                'id' => 'lapor',
                'label' => 'Lapor Kerusakan',
                'short_label' => 'Lapor',
                'icon' => 'report_problem',
                'route' => null,
                'active_patterns' => ['kru.lapor-kerusakan*'],
            ],
            [
                'id' => 'gps',
                'label' => 'Peta & Posisi GPS',
                'short_label' => 'GPS',
                'icon' => 'map',
                'route' => null,
                'active_patterns' => ['kru.gps*'],
            ],
            [
                'id' => 'profil',
                'label' => 'Upah & Profil',
                'short_label' => 'Profil',
                'icon' => 'badge',
                'route' => null,
                'active_patterns' => ['kru.profil*'],
            ],
        ];
    }

    /**
     * Definisi 5 tahap siklus status tugas lapangan berdasarkan PRD.md.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function statusFlow(): array
    {
        return [
            'Dijadwalkan' => [
                'kode' => 'Dijadwalkan',
                'urutan' => 1,
                'label' => 'Dijadwalkan',
                'label_pendek' => 'Siap Berangkat',
                'badge_variant' => 'scheduled',
                'icon' => 'schedule',
                'instruksi_dengan_armada' => 'Periksa kelengkapan barang pada loading list bersama tim, lalu konfirmasi keberangkatan armada.',
                'instruksi_tanpa_armada' => 'Cek daftar perlengkapan yang harus ditangani di lokasi, lalu konfirmasi saat tim mulai berangkat.',
                'tombol_lanjut' => 'Konfirmasi Barang Berangkat',
                'tombol_lanjut_tanpa_armada' => 'Konfirmasi Mulai Tugas',
                'status_berikutnya' => 'Dalam_Pengiriman',
                'butuh_foto' => false,
                'judul_modal_foto' => null,
            ],
            'Dalam_Pengiriman' => [
                'kode' => 'Dalam_Pengiriman',
                'urutan' => 2,
                'label' => 'Dalam Pengiriman',
                'label_pendek' => 'Perjalanan / Setup',
                'badge_variant' => 'shipping',
                'icon' => 'local_shipping',
                'instruksi_dengan_armada' => 'Kirim posisi GPS selama perjalanan. Setibanya di venue dan selesai pasang, unggah foto lalu konfirmasi.',
                'instruksi_tanpa_armada' => 'Penugasan tanpa armada perusahaan. Setelah tim tiba dan selesai memasang perlengkapan, unggah foto bukti pasang.',
                'tombol_lanjut' => 'Konfirmasi Tiba & Dipasang (+ Foto)',
                'tombol_lanjut_tanpa_armada' => 'Konfirmasi Tiba & Dipasang (+ Foto)',
                'status_berikutnya' => 'Dipasang',
                'butuh_foto' => true,
                'judul_modal_foto' => 'Unggah Foto Bukti Pemasangan',
            ],
            'Dipasang' => [
                'kode' => 'Dipasang',
                'urutan' => 3,
                'label' => 'Dipasang',
                'label_pendek' => 'Terpasang',
                'badge_variant' => 'installed',
                'icon' => 'check_circle',
                'instruksi_dengan_armada' => 'Perlengkapan sudah terpasang di venue. Setelah acara selesai, tekan tombol di bawah untuk memulai pembongkaran.',
                'instruksi_tanpa_armada' => 'Perlengkapan sudah terpasang di venue. Setelah acara selesai, tekan tombol di bawah untuk memulai pembongkaran.',
                'tombol_lanjut' => 'Mulai Pembongkaran',
                'tombol_lanjut_tanpa_armada' => 'Mulai Pembongkaran',
                'status_berikutnya' => 'Dalam_Pembongkaran',
                'butuh_foto' => false,
                'judul_modal_foto' => null,
            ],
            'Dalam_Pembongkaran' => [
                'kode' => 'Dalam_Pembongkaran',
                'urutan' => 4,
                'label' => 'Dalam Pembongkaran',
                'label_pendek' => 'Pembongkaran',
                'badge_variant' => 'teardown',
                'icon' => 'construction',
                'instruksi_dengan_armada' => 'Bongkar perlengkapan, periksa kondisi fisik, unggah foto hasil pembongkaran, lalu konfirmasi barang kembali ke gudang.',
                'instruksi_tanpa_armada' => 'Bongkar dan rapikan perlengkapan, unggah foto hasil pembongkaran, lalu konfirmasi tugas pembongkaran selesai.',
                'tombol_lanjut' => 'Konfirmasi Kembali ke Gudang (+ Foto)',
                'tombol_lanjut_tanpa_armada' => 'Konfirmasi Barang Kembali (+ Foto)',
                'status_berikutnya' => 'Kembali',
                'butuh_foto' => true,
                'judul_modal_foto' => 'Unggah Foto Hasil Pembongkaran',
            ],
            'Kembali' => [
                'kode' => 'Kembali',
                'urutan' => 5,
                'label' => 'Kembali',
                'label_pendek' => 'Kembali ke Gudang',
                'badge_variant' => 'returned',
                'icon' => 'inventory_2',
                'instruksi_dengan_armada' => 'Barang telah kembali ke gudang dan menunggu pemeriksaan akhir (QC) Admin Gudang sebelum pesanan berstatus Selesai.',
                'instruksi_tanpa_armada' => 'Pembongkaran selesai & perlengkapan tercatat kembali. Menunggu konfirmasi akhir Admin Gudang.',
                'tombol_lanjut' => null,
                'tombol_lanjut_tanpa_armada' => null,
                'status_berikutnya' => null,
                'butuh_foto' => false,
                'judul_modal_foto' => null,
            ],
        ];
    }

    /**
     * Tugas utama hari ini milik kru (tabel jadwal + penugasan + pesanan + detail_pesanan + armada).
     *
     * @return array<string, mixed>
     */
    public static function todayMainTask(): array
    {
        return [
            'id_penugasan' => 'PNG-042',
            'id_jadwal' => 'JDW-042',
            'id_pesanan' => 'ORD-042',
            'judul_acara' => 'Pernikahan Risa & Aldi',
            'klien_wo' => 'Citra Wedding Organizer',
            'lokasi_acara' => 'Hotel Mulia, Senayan — Grand Ballroom',
            'tanggal_acara' => '14 Desember 2026',
            'jam_tugas' => '08:00 – 17:00 WIB',
            'tim_kru' => 'Kru Lapangan 04 (5 Orang)',
            'peran_kru' => 'Koordinator Lapangan',
            'status' => 'Dijadwalkan',
            'catatan_manajer' => 'Akses melalui Loading Dock B pukul 07.00 WIB. Pastikan seluruh cover kursi bebas noda.',
            'armada' => [
                'id_armada' => 'ARM-01',
                'plat_nomor' => 'B 1234 CD',
                'jenis_kendaraan' => 'Truk Engkel Box',
                'kapasitas' => '4 Ton',
                'driver' => 'Rizky Maulana',
                'posisi_terakhir' => 'Gudang 1 Padalarang (Siap Berangkat)',
            ],
            'tanpa_armada_info' => [
                'judul' => 'Tanpa Penugasan Armada Perusahaan',
                'keterangan' => 'Kolom id_armada kosong (null). Pengiriman lokasi/GPS armada dinonaktifkan dan kru menuju venue secara mandiri.',
            ],
            'loading_list' => [
                [
                    'id_barang' => 'TS-001',
                    'nama_barang' => 'Tenda Sarnafil 5×5m',
                    'jumlah' => 2,
                    'satuan' => 'Unit',
                    'gudang' => 'Gudang 1 - Besi',
                    'catatan_qc' => 'Rangka lengkap & terpal bersih',
                ],
                [
                    'id_barang' => 'KF-442',
                    'nama_barang' => 'Kursi Futura + Cover Kain',
                    'jumlah' => 150,
                    'satuan' => 'Pcs',
                    'gudang' => 'Gudang 2 - Dekorasi & Kain',
                    'catatan_qc' => 'Sudah steam-pressed',
                ],
                [
                    'id_barang' => 'MJ-201',
                    'nama_barang' => 'Meja IBM 180×45cm + Taplak',
                    'jumlah' => 10,
                    'satuan' => 'Unit',
                    'gudang' => 'Gudang 2 - Dekorasi & Kain',
                    'catatan_qc' => 'Taplak putih bersih',
                ],
            ],
        ];
    }

    /**
     * Daftar tugas lain hari ini milik kru (menunjukkan variasi tugas tanpa armada).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function todayOtherTasks(): array
    {
        return [
            [
                'id_penugasan' => 'PNG-045',
                'id_pesanan' => 'ORD-045',
                'judul_acara' => 'Cek Lokasi & Persiapan Tenda — Gathering Korporat ABC',
                'lokasi_acara' => 'ICE BSD, Hall 3 Tangerang',
                'waktu' => '19:00 – 21:00 WIB',
                'tim_kru' => 'Tim Survei Lapangan (2 Orang)',
                'status' => 'Dijadwalkan',
                'memiliki_armada' => false,
                'info_armada' => 'Tanpa Armada (Kendaraan Mandiri)',
                'jumlah_item' => 0,
                'catatan' => 'Koordinasi titik rigging & loading dock H-1 sebelum pengiriman truk besok.',
            ],
        ];
    }

    /**
     * Daftar tugas yang sudah selesai dikerjakan kru pada minggu ini.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function completedTasksThisWeek(): array
    {
        return [
            [
                'id_penugasan' => 'PNG-038',
                'id_pesanan' => 'ORD-038',
                'judul_acara' => 'Instalasi Tenda VIP — Klub Golf Sentul',
                'lokasi_acara' => 'Sentul Highlands, Bogor',
                'waktu' => '12 Des 2026 • Dokumentasi Foto Terunggah',
                'tim_kru' => 'Kru Lapangan 04 (5 Orang)',
                'status' => 'Kembali',
                'memiliki_armada' => true,
                'info_armada' => 'Armada B 1234 CD',
                'jumlah_item' => 4,
                'catatan' => 'QC kembali ke gudang dinyatakan lengkap tanpa kerusakan.',
            ],
            [
                'id_penugasan' => 'PNG-034',
                'id_pesanan' => 'ORD-034',
                'judul_acara' => 'Bongkar Panggung CSR — Plaza Indonesia',
                'lokasi_acara' => 'Thamrin, Jakarta Pusat',
                'waktu' => '10 Des 2026 • QC Kembali Gudang OK',
                'tim_kru' => 'Kru Lapangan 04 (4 Orang)',
                'status' => 'Kembali',
                'memiliki_armada' => false,
                'info_armada' => 'Tanpa Penugasan Armada',
                'jumlah_item' => 2,
                'catatan' => 'Pembongkaran selesai tepat waktu.',
            ],
        ];
    }

    /**
     * Notifikasi khusus tugas kru (tabel notifikasi, difilter per id_user kru).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function notifications(): array
    {
        return [
            [
                'id' => 'NTF-01',
                'judul' => 'Tugas Baru Hari Ini (#ORD-042)',
                'pesan' => 'Pernikahan Risa & Aldi di Hotel Mulia, Senayan dijadwalkan pukul 08:00 WIB.',
                'waktu' => '15 menit lalu',
                'tipe' => 'info',
                'dibaca' => false,
            ],
            [
                'id' => 'NTF-02',
                'judul' => 'Loading List Lolos QC Gudang',
                'pesan' => '3 jenis barang (Tenda Sarnafil, Kursi Futura, Meja IBM) siap dimuat.',
                'waktu' => '1 jam lalu',
                'tipe' => 'success',
                'dibaca' => false,
            ],
            [
                'id' => 'NTF-03',
                'judul' => 'Penugasan Survei Malam (#ORD-045)',
                'pesan' => 'Jadwal pukul 19:00 WIB di ICE BSD berstatus Tanpa Penugasan Armada.',
                'waktu' => '2 jam lalu',
                'tipe' => 'warning',
                'dibaca' => true,
            ],
        ];
    }

    /**
     * Ringkasan progres tugas milik kru sendiri (bukan stok global gudang).
     *
     * @return array<string, mixed>
     */
    public static function progressSummary(): array
    {
        return [
            'selesai' => 2,
            'total' => 4,
            'persen' => 50,
            'keterangan' => '2 dari 4 tugas minggu ini selesai',
        ];
    }
}
