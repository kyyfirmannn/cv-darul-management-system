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
                'route' => 'kru.jadwal',
                'active_patterns' => ['kru.jadwal*', 'kru.tugas*'],
            ],
            [
                'id' => 'lapor',
                'label' => 'Lapor Kerusakan',
                'short_label' => 'Lapor',
                'icon' => 'report_problem',
                'route' => 'kru.lapor-kerusakan',
                'active_patterns' => ['kru.lapor-kerusakan*'],
            ],
            [
                'id' => 'gps',
                'label' => 'Peta & Posisi GPS',
                'short_label' => 'GPS',
                'icon' => 'map',
                'route' => 'kru.gps',
                'active_patterns' => ['kru.gps*'],
            ],
            [
                'id' => 'profil',
                'label' => 'Riwayat Upah & Bonus',
                'short_label' => 'Upah',
                'icon' => 'payments',
                'route' => 'kru.upah',
                'active_patterns' => ['kru.upah*', 'kru.profil*'],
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
                'id_jadwal' => 'JDW-045',
                'id_penugasan' => 'PNG-045',
                'id_pesanan' => 'ORD-045',
                'judul_acara' => 'Cek Lokasi & Persiapan Tenda — Gathering Korporat ABC',
                'lokasi_acara' => 'ICE BSD, Hall 3 Tangerang',
                'waktu' => '19:00 – 21:00 WIB',
                'tim_kru' => 'Tim Survei Lapangan (2 Orang)',
                'status' => 'Dijadwalkan',
                'memiliki_armada' => false,
                'info_armada' => 'Tanpa Armada (Kendaraan Mandiri)',
                'jumlah_item' => 1,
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
                'id_jadwal' => 'JDW-038',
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
                'id_jadwal' => null,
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

    /**
     * Pilihan hari kalender mingguan untuk halaman Daftar Jadwal & Penugasan.
     *
     * @return array<int, array<string, string>>
     */
    public static function scheduleDays(): array
    {
        return [
            [
                'key' => 'Sen 14',
                'hari_singkat' => 'SEN',
                'tanggal' => '14',
                'label_lengkap' => 'Senin, 14 Des 2026 (Hari Ini)',
            ],
            [
                'key' => 'Sel 15',
                'hari_singkat' => 'SEL',
                'tanggal' => '15',
                'label_lengkap' => 'Selasa, 15 Des 2026',
            ],
            [
                'key' => 'Rab 16',
                'hari_singkat' => 'RAB',
                'tanggal' => '16',
                'label_lengkap' => 'Rabu, 16 Des 2026',
            ],
            [
                'key' => 'Kam 17',
                'hari_singkat' => 'KAM',
                'tanggal' => '17',
                'label_lengkap' => 'Kamis, 17 Des 2026',
            ],
            [
                'key' => 'Jum 18',
                'hari_singkat' => 'JUM',
                'tanggal' => '18',
                'label_lengkap' => 'Jumat, 18 Des 2026',
            ],
            [
                'key' => 'Sab 19',
                'hari_singkat' => 'SAB',
                'tanggal' => '19',
                'label_lengkap' => 'Sabtu, 19 Des 2026',
            ],
        ];
    }

    /**
     * Daftar jadwal & penugasan milik kru sendiri (tabel jadwal + penugasan + pesanan + armada + detail_pesanan).
     * Mencakup seluruh variasi 5 status PRD serta kondisi dengan/tanpa penugasan armada.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function schedules(): array
    {
        return [
            [
                'id_penugasan' => 'PNG-042',
                'id_jadwal' => 'JDW-042',
                'id_pesanan' => 'ORD-042',
                'hari_key' => 'Sen 14',
                'tanggal_label' => '14 Des 2026',
                'jam_tugas' => '08:00 – 17:00 WIB',
                'tgl_loading' => '14 Des 2026, 06:30 WIB',
                'tgl_pemasangan' => '14 Des 2026, 08:00 WIB',
                'tgl_bongkar' => '15 Des 2026, 21:00 WIB',
                'jenis_aktivitas' => 'Pemasangan',
                'judul_acara' => 'Pernikahan Risa & Aldi',
                'klien_wo' => 'Citra Wedding Organizer',
                'lokasi_acara' => 'Hotel Mulia, Senayan — Grand Ballroom',
                'tim_kru' => 'Kru Lapangan 04 (5 Orang)',
                'peran_kru' => 'Koordinator Lapangan',
                'status' => 'Dijadwalkan',
                'memiliki_armada' => true,
                'armada' => [
                    'id_armada' => 'ARM-01',
                    'plat_nomor' => 'B 1234 CD',
                    'jenis_kendaraan' => 'Truk Engkel Box',
                    'kapasitas' => '4 Ton',
                    'driver' => 'Rizky Maulana',
                    'posisi_terakhir' => 'Gudang 1 Padalarang (Siap Muat)',
                    'latitude' => -6.8427,
                    'longitude' => 107.4754,
                    'riwayat_lokasi' => [
                        [
                            'waktu' => '06:30 WIB',
                            'latitude' => '-6.84270',
                            'longitude' => '107.47540',
                            'lokasi' => 'Gudang 1 Padalarang (Standby Loading)',
                        ],
                    ],
                ],
                'dokumentasi_awal' => [],
                'catatan_manajer' => 'Akses melalui Loading Dock B pukul 07.00 WIB. Pastikan semua cover kursi bersih.',
                'qc_checklist' => [
                    'lifo' => true,
                    'qc_fisik' => true,
                    'surat_jalan' => false,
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
            ],
            [
                'id_penugasan' => 'PNG-045',
                'id_jadwal' => 'JDW-045',
                'id_pesanan' => 'ORD-045',
                'hari_key' => 'Sen 14',
                'tanggal_label' => '14 Des 2026',
                'jam_tugas' => '19:00 – 21:00 WIB',
                'tgl_loading' => '-',
                'tgl_pemasangan' => '14 Des 2026, 19:00 WIB',
                'tgl_bongkar' => '16 Des 2026, 22:00 WIB',
                'jenis_aktivitas' => 'Koordinasi & Setup Ringan',
                'judul_acara' => 'Cek Lokasi & Persiapan Tenda — Gathering Korporat ABC',
                'klien_wo' => 'PT Indo Makmur Event',
                'lokasi_acara' => 'ICE BSD, Hall 3 Tangerang',
                'tim_kru' => 'Tim Survei Lapangan (2 Orang)',
                'peran_kru' => 'Teknisi Lapangan',
                'status' => 'Dalam_Pengiriman',
                'memiliki_armada' => false,
                'armada' => null,
                'dokumentasi_awal' => [],
                'catatan_manajer' => 'Penugasan tanpa armada perusahaan (id_armada null). Koordinasi titik rigging sebelum truk utama masuk.',
                'qc_checklist' => [
                    'lifo' => true,
                    'qc_fisik' => true,
                    'surat_jalan' => true,
                ],
                'loading_list' => [
                    [
                        'id_barang' => 'BL-602',
                        'nama_barang' => 'Misty Fan / Blower Air',
                        'jumlah' => 2,
                        'satuan' => 'Unit',
                        'gudang' => 'Gudang 3 - Elektrikal',
                        'catatan_qc' => 'Selang & pompa sudah diuji',
                    ],
                ],
            ],
            [
                'id_penugasan' => 'PNG-047',
                'id_jadwal' => 'JDW-047',
                'id_pesanan' => 'ORD-047',
                'hari_key' => 'Sel 15',
                'tanggal_label' => '15 Des 2026',
                'jam_tugas' => '09:00 – 14:00 WIB',
                'tgl_loading' => '15 Des 2026, 07:00 WIB',
                'tgl_pemasangan' => '15 Des 2026, 09:00 WIB',
                'tgl_bongkar' => '16 Des 2026, 18:00 WIB',
                'jenis_aktivitas' => 'Loading & Pemasangan',
                'judul_acara' => 'Pernikahan Budi & Ani',
                'klien_wo' => 'Citra Wedding Organizer',
                'lokasi_acara' => 'Gedung Sate Convention, Bandung',
                'tim_kru' => 'Kru Lapangan 04 (5 Orang)',
                'peran_kru' => 'Koordinator Lapangan',
                'status' => 'Dipasang',
                'memiliki_armada' => true,
                'armada' => [
                    'id_armada' => 'ARM-04',
                    'plat_nomor' => 'D 4321 AB',
                    'jenis_kendaraan' => 'Truk Fuso Long',
                    'kapasitas' => '12 Ton',
                    'driver' => 'Dedi Kurniawan',
                    'posisi_terakhir' => 'Gedung Sate Convention, Bandung',
                    'latitude' => -6.9025,
                    'longitude' => 107.6188,
                    'riwayat_lokasi' => [
                        [
                            'waktu' => '08:45 WIB',
                            'latitude' => '-6.90250',
                            'longitude' => '107.61880',
                            'lokasi' => 'Tiba di Gedung Sate Convention, Bandung',
                        ],
                        [
                            'waktu' => '07:35 WIB',
                            'latitude' => '-6.88520',
                            'longitude' => '107.55210',
                            'lokasi' => 'Tol Pasteur KM 4',
                        ],
                    ],
                ],
                'dokumentasi_awal' => [
                    [
                        'tahap' => 'Dipasang',
                        'nama' => 'Foto_Instalasi_Gedung_Sate_01.jpg',
                        'waktu' => '10:15 WIB',
                        'src' => null,
                    ],
                ],
                'catatan_manajer' => 'Perlengkapan VIP sudah terpasang. Siapkan jadwal pembongkaran setelah acara usai.',
                'qc_checklist' => [
                    'lifo' => true,
                    'qc_fisik' => true,
                    'surat_jalan' => true,
                ],
                'loading_list' => [
                    [
                        'id_barang' => 'KT-108',
                        'nama_barang' => 'Kursi Tiffany Gold Acrylic',
                        'jumlah' => 80,
                        'satuan' => 'Pcs',
                        'gudang' => 'Gudang 2 - Dekorasi & Kain',
                        'catatan_qc' => 'Bantalan duduk putih terpasang',
                    ],
                    [
                        'id_barang' => 'AC-501',
                        'nama_barang' => 'AC Standing 5 PK',
                        'jumlah' => 4,
                        'satuan' => 'Unit',
                        'gudang' => 'Gudang 3 - Elektrikal',
                        'catatan_qc' => 'Kabel 3-phase siap pakai',
                    ],
                ],
            ],
            [
                'id_penugasan' => 'PNG-049',
                'id_jadwal' => 'JDW-049',
                'id_pesanan' => 'ORD-049',
                'hari_key' => 'Rab 16',
                'tanggal_label' => '16 Des 2026',
                'jam_tugas' => '21:00 – 23:30 WIB',
                'tgl_loading' => '15 Des 2026, 07:00 WIB',
                'tgl_pemasangan' => '15 Des 2026, 10:00 WIB',
                'tgl_bongkar' => '16 Des 2026, 21:00 WIB',
                'jenis_aktivitas' => 'Pembongkaran',
                'judul_acara' => 'Pembongkaran Resepsi Grand Ballroom',
                'klien_wo' => 'Mahkota Royal Wedding',
                'lokasi_acara' => 'Grand Ballroom, Jakarta Pusat',
                'tim_kru' => 'Kru Lapangan 04 (5 Orang)',
                'peran_kru' => 'Koordinator Pembongkaran',
                'status' => 'Dalam_Pembongkaran',
                'memiliki_armada' => true,
                'armada' => [
                    'id_armada' => 'ARM-01',
                    'plat_nomor' => 'B 1234 CD',
                    'jenis_kendaraan' => 'Truk Engkel Box',
                    'kapasitas' => '4 Ton',
                    'driver' => 'Rizky Maulana',
                    'posisi_terakhir' => 'Parkir Loading Dock Grand Ballroom',
                    'latitude' => -6.1951,
                    'longitude' => 106.8230,
                    'riwayat_lokasi' => [
                        [
                            'waktu' => '20:50 WIB',
                            'latitude' => '-6.19510',
                            'longitude' => '106.82300',
                            'lokasi' => 'Parkir Loading Dock Grand Ballroom, Jakarta Pusat',
                        ],
                    ],
                ],
                'dokumentasi_awal' => [
                    [
                        'tahap' => 'Dipasang',
                        'nama' => 'Foto_Panggung_Rigging_Installed.jpg',
                        'waktu' => '09:40 WIB',
                        'src' => null,
                    ],
                ],
                'catatan_manajer' => 'Hitung ulang jumlah kain dekorasi & tenda sebelum dinaikkan kembali ke armada.',
                'qc_checklist' => [
                    'lifo' => true,
                    'qc_fisik' => true,
                    'surat_jalan' => true,
                ],
                'loading_list' => [
                    [
                        'id_barang' => 'PG-301',
                        'nama_barang' => 'Panggung Rigging 10×12m',
                        'jumlah' => 1,
                        'satuan' => 'Set',
                        'gudang' => 'Gudang 1 - Besi',
                        'catatan_qc' => 'Cek kelengkapan baut & clamp',
                    ],
                    [
                        'id_barang' => 'KN-701',
                        'nama_barang' => 'Kain Dekorasi Plafon & Tirai VIP',
                        'jumlah' => 40,
                        'satuan' => 'Roll',
                        'gudang' => 'Gudang 2 - Dekorasi & Kain',
                        'catatan_qc' => 'Lipat rapi & masukkan karung pelindung',
                    ],
                ],
            ],
            [
                'id_penugasan' => 'PNG-051',
                'id_jadwal' => 'JDW-051',
                'id_pesanan' => 'ORD-051',
                'hari_key' => 'Kam 17',
                'tanggal_label' => '17 Des 2026',
                'jam_tugas' => '10:00 – 15:00 WIB',
                'tgl_loading' => '17 Des 2026, 08:00 WIB',
                'tgl_pemasangan' => '17 Des 2026, 10:00 WIB',
                'tgl_bongkar' => '17 Des 2026, 20:00 WIB',
                'jenis_aktivitas' => 'Pemasangan',
                'judul_acara' => 'Syukuran & Tenda Keluarga H. Ridwan',
                'klien_wo' => 'Keluarga H. Ridwan (Direct)',
                'lokasi_acara' => 'Komplek Kota Baru Parahyangan, Padalarang',
                'tim_kru' => 'Kru Lapangan 04 (4 Orang)',
                'peran_kru' => 'Teknisi Tenda',
                'status' => 'Dijadwalkan',
                'memiliki_armada' => false,
                'armada' => null,
                'dokumentasi_awal' => [],
                'catatan_manajer' => 'Lokasi dekat hub Padalarang; tanpa armada truk (barang dibawa tim pickup vendor lokal).',
                'qc_checklist' => [
                    'lifo' => false,
                    'qc_fisik' => true,
                    'surat_jalan' => false,
                ],
                'loading_list' => [
                    [
                        'id_barang' => 'TS-001',
                        'nama_barang' => 'Tenda Sarnafil 5×5m',
                        'jumlah' => 1,
                        'satuan' => 'Unit',
                        'gudang' => 'Gudang 1 - Besi',
                        'catatan_qc' => 'Siap ambil di Gudang 1',
                    ],
                    [
                        'id_barang' => 'KF-442',
                        'nama_barang' => 'Kursi Futura + Cover Kain',
                        'jumlah' => 50,
                        'satuan' => 'Pcs',
                        'gudang' => 'Gudang 2 - Dekorasi & Kain',
                        'catatan_qc' => 'Cover krem',
                    ],
                ],
            ],
            [
                'id_penugasan' => 'PNG-038',
                'id_jadwal' => 'JDW-038',
                'id_pesanan' => 'ORD-038',
                'hari_key' => 'Jum 18',
                'tanggal_label' => '18 Des 2026',
                'jam_tugas' => '08:00 – 12:00 WIB',
                'tgl_loading' => '11 Des 2026, 07:00 WIB',
                'tgl_pemasangan' => '12 Des 2026, 08:00 WIB',
                'tgl_bongkar' => '18 Des 2026, 08:00 WIB',
                'jenis_aktivitas' => 'Pengembalian Gudang',
                'judul_acara' => 'Pengembalian Tenda VIP — Klub Golf Sentul',
                'klien_wo' => 'Sentul Highlands Club',
                'lokasi_acara' => 'Sentul Highlands, Bogor → Gudang 1',
                'tim_kru' => 'Kru Lapangan 04 (5 Orang)',
                'peran_kru' => 'Koordinator Lapangan',
                'status' => 'Kembali',
                'memiliki_armada' => true,
                'armada' => [
                    'id_armada' => 'ARM-02',
                    'plat_nomor' => 'B 5678 EF',
                    'jenis_kendaraan' => 'Truk Double Bak',
                    'kapasitas' => '8 Ton',
                    'driver' => 'Budiman',
                    'posisi_terakhir' => 'Gudang 1 - Besi Padalarang',
                    'latitude' => -6.8427,
                    'longitude' => 107.4754,
                    'riwayat_lokasi' => [
                        [
                            'waktu' => '11:40 WIB',
                            'latitude' => '-6.84270',
                            'longitude' => '107.47540',
                            'lokasi' => 'Tiba kembali di Gudang 1 - Besi Padalarang',
                        ],
                    ],
                ],
                'dokumentasi_awal' => [
                    [
                        'tahap' => 'Dipasang',
                        'nama' => 'Foto_Tenda_Sentul_Terpasang.jpg',
                        'waktu' => '12 Des, 09:20 WIB',
                        'src' => null,
                    ],
                    [
                        'tahap' => 'Kembali',
                        'nama' => 'Foto_Pembongkaran_Sentul_Selesai.jpg',
                        'waktu' => '18 Des, 10:50 WIB',
                        'src' => null,
                    ],
                ],
                'catatan_manajer' => 'Barang sudah tiba di gudang, menunggu QC akhir Admin Gudang.',
                'qc_checklist' => [
                    'lifo' => true,
                    'qc_fisik' => true,
                    'surat_jalan' => true,
                ],
                'loading_list' => [
                    [
                        'id_barang' => 'TS-001',
                        'nama_barang' => 'Tenda Sarnafil 5×5m',
                        'jumlah' => 4,
                        'satuan' => 'Unit',
                        'gudang' => 'Gudang 1 - Besi',
                        'catatan_qc' => 'Lengkap & kembali ke Gudang 1',
                    ],
                ],
            ],
        ];
    }

    /**
     * ID tugas default untuk halaman Detail Tugas ketika diakses tanpa parameter.
     */
    public static function defaultTaskDetailId(): string
    {
        return 'JDW-042';
    }

    /**
     * Cari satu tugas berdasarkan id_jadwal, id_penugasan, atau id_pesanan.
     *
     * @return array<string, mixed>
     */
    public static function findScheduleById(?string $id): array
    {
        $schedules = static::schedules();

        if (!empty($id)) {
            $normalized = strtoupper(trim($id));
            foreach ($schedules as $schedule) {
                if (
                    strtoupper($schedule['id_jadwal']) === $normalized
                    || strtoupper($schedule['id_penugasan']) === $normalized
                    || strtoupper($schedule['id_pesanan']) === $normalized
                ) {
                    return $schedule;
                }
            }
        }

        return $schedules[0];
    }

    /**
     * Opsi kategori jenis & status tindak lanjut laporan kerusakan/kehilangan (tabel laporan_kerusakan PRD.md).
     *
     * @return array<string, mixed>
     */
    public static function damageReportMeta(): array
    {
        return [
            'jenis_options' => [
                [
                    'kode' => 'rusak',
                    'kondisi_label' => 'Rusak Ringan',
                    'keterangan' => 'Barang masih bisa dipakai/diperbaiki ringan di gudang',
                ],
                [
                    'kode' => 'rusak',
                    'kondisi_label' => 'Rusak Berat',
                    'keterangan' => 'Tidak layak sewa dan butuh perbaikan besar',
                ],
                [
                    'kode' => 'hilang',
                    'kondisi_label' => 'Hilang / Kurang',
                    'keterangan' => 'Unit tidak ditemukan saat pembongkaran / loading',
                ],
            ],
            'status_map' => [
                'Menunggu_Tindaklanjut' => [
                    'label' => 'Menunggu Admin Gudang',
                    'badge_class' => 'kru-dmg-badge-pending',
                    'icon' => 'pending_actions',
                ],
                'Dijadwalkan_Perbaikan' => [
                    'label' => 'Dijadwalkan Perbaikan',
                    'badge_class' => 'kru-dmg-badge-repair',
                    'icon' => 'build_circle',
                ],
                'Selesai' => [
                    'label' => 'Selesai Ditangani',
                    'badge_class' => 'kru-dmg-badge-done',
                    'icon' => 'verified',
                ],
            ],
        ];
    }

    /**
     * Daftar laporan kerusakan & kehilangan milik kru yang sedang masuk (tabel laporan_kerusakan).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function damageReports(): array
    {
        return [
            [
                'id_laporan' => 'LPR-104',
                'id_barang' => 'KT-108',
                'nama_barang' => 'Kursi Tiffany Gold Acrylic',
                'gudang' => 'Gudang 2 - Dekorasi & Kain',
                'id_pesanan' => 'ORD-047',
                'id_jadwal' => 'JDW-047',
                'judul_acara' => 'Pernikahan Budi & Ani',
                'jumlah' => 2,
                'satuan' => 'Pcs',
                'jenis' => 'rusak',
                'kondisi_label' => 'Rusak Ringan',
                'deskripsi' => 'Kaki penyangga 2 unit kursi retak saat proses pemindahan di area taman venue.',
                'bukti_foto' => 'foto_kursi_tiffany_retak.jpg',
                'status' => 'Menunggu_Tindaklanjut',
                'jadwal_perbaikan' => 'Belum dijadwalkan',
                'waktu_lapor' => 'Hari ini, 11:20 WIB',
                'status_tugas_saat_lapor' => 'Dipasang',
                'memiliki_armada' => true,
                'plat_nomor' => 'D 4321 AB',
                'id_user' => 'USR-KRU-04',
            ],
            [
                'id_laporan' => 'LPR-101',
                'id_barang' => 'PG-301',
                'nama_barang' => 'Panggung Rigging 10×12m',
                'gudang' => 'Gudang 1 - Besi',
                'id_pesanan' => 'ORD-049',
                'id_jadwal' => 'JDW-049',
                'judul_acara' => 'Pembongkaran Resepsi Grand Ballroom',
                'jumlah' => 1,
                'satuan' => 'Set',
                'jenis' => 'rusak',
                'kondisi_label' => 'Rusak Berat',
                'deskripsi' => 'Satu batang besi penyangga samping melengkung dan pengunci clamp patah saat pembongkaran.',
                'bukti_foto' => 'foto_rigging_melengkung.jpg',
                'status' => 'Dijadwalkan_Perbaikan',
                'jadwal_perbaikan' => '17 Des 2026, 09:00 WIB (Bengkel Gudang 1)',
                'waktu_lapor' => 'Kemarin, 22:15 WIB',
                'status_tugas_saat_lapor' => 'Dalam_Pembongkaran',
                'memiliki_armada' => true,
                'plat_nomor' => 'B 1234 CD',
                'id_user' => 'USR-KRU-04',
            ],
            [
                'id_laporan' => 'LPR-098',
                'id_barang' => 'BL-602',
                'nama_barang' => 'Misty Fan / Blower Air',
                'gudang' => 'Gudang 3 - Elektrikal',
                'id_pesanan' => 'ORD-045',
                'id_jadwal' => 'JDW-045',
                'judul_acara' => 'Cek Lokasi & Persiapan Tenda — Gathering Korporat ABC',
                'jumlah' => 1,
                'satuan' => 'Unit',
                'jenis' => 'hilang',
                'kondisi_label' => 'Hilang / Kurang',
                'deskripsi' => 'Selang cadangan dan nozzle semprot tidak ditemukan di tas perlengkapan saat pengecekan tanpa armada.',
                'bukti_foto' => 'foto_kelengkapan_blower.jpg',
                'status' => 'Selesai',
                'jadwal_perbaikan' => 'Penggantian sparepart selesai 13 Des 2026',
                'waktu_lapor' => '13 Des 2026, 19:40 WIB',
                'status_tugas_saat_lapor' => 'Dalam_Pengiriman',
                'memiliki_armada' => false,
                'plat_nomor' => null,
                'id_user' => 'USR-KRU-04',
            ],
        ];
    }

    /**
     * Ringkasan hak akses dan akumulasi upah milik kru yang sedang login (PRD tabel upah).
     *
     * @return array<string, mixed>
     */
    public static function payrollSummary(): array
    {
        return [
            'periode_aktif' => 'Desember 2026',
            'upah_pokok_standar' => 4500000,
            'catatan_alur' => 'Sesuai PRD: Perhitungan upah & bonus dilakukan oleh Manajer Operasional, dan pembayaran diproses oleh Keuangan.',
            'rekening_tujuan' => 'BCA •••• 8841 a.n. Ahmad Supriadi',
        ];
    }

    /**
     * Riwayat slip upah & bonus milik kru sendiri (tabel upah: id_upah, id_karyawan, periode, upah, bonus, status_bayar, tanggal_bayar).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function payrollHistory(): array
    {
        return [
            [
                'id_upah' => 'UPH-2026-12',
                'id_karyawan' => 'EMP-026-004',
                'periode' => 'Desember 2026',
                'periode_kode' => '2026-12',
                'upah' => 4500000,
                'bonus' => 250000,
                'status_bayar' => 'Menunggu Pembayaran',
                'tanggal_bayar' => 'Jadwal: 28 Des 2026',
                'metode_bayar' => 'Transfer Bank (Menunggu Verifikasi Keuangan)',
                'jumlah_tugas_selesai' => 2,
                'catatan' => 'Bonus dari tugas berstatus Kembali sudah masuk perhitungan; tugas aktif masuk estimasi setelah selesai.',
                'rincian_tugas' => [
                    [
                        'id_jadwal' => 'JDW-038',
                        'id_pesanan' => 'ORD-038',
                        'judul_acara' => 'Instalasi Tenda VIP — Klub Golf Sentul',
                        'tanggal' => '12 Des 2026',
                        'peran' => 'Koordinator Lapangan',
                        'status_tugas' => 'Kembali',
                        'memiliki_armada' => true,
                        'info_armada' => 'Armada B 5678 EF',
                        'bonus_nominal' => 150000,
                        'status_bonus' => 'Disetujui',
                    ],
                    [
                        'id_jadwal' => null,
                        'id_pesanan' => 'ORD-034',
                        'judul_acara' => 'Bongkar Panggung CSR — Plaza Indonesia',
                        'tanggal' => '10 Des 2026',
                        'peran' => 'Kru Pembongkaran',
                        'status_tugas' => 'Kembali',
                        'memiliki_armada' => false,
                        'info_armada' => 'Tanpa Armada',
                        'bonus_nominal' => 100000,
                        'status_bonus' => 'Disetujui',
                    ],
                    [
                        'id_jadwal' => 'JDW-042',
                        'id_pesanan' => 'ORD-042',
                        'judul_acara' => 'Pernikahan Risa & Aldi — Hotel Mulia',
                        'tanggal' => '14 Des 2026',
                        'peran' => 'Koordinator Lapangan',
                        'status_tugas' => 'Dijadwalkan',
                        'memiliki_armada' => true,
                        'info_armada' => 'Armada B 1234 CD',
                        'bonus_nominal' => 150000,
                        'status_bonus' => 'Estimasi (Tugas Aktif)',
                        'is_simulated_task' => true,
                    ],
                    [
                        'id_jadwal' => 'JDW-045',
                        'id_pesanan' => 'ORD-045',
                        'judul_acara' => 'Cek Lokasi & Persiapan — ICE BSD',
                        'tanggal' => '14 Des 2026',
                        'peran' => 'Teknisi Lapangan',
                        'status_tugas' => 'Dalam_Pengiriman',
                        'memiliki_armada' => false,
                        'info_armada' => 'Tanpa Armada',
                        'bonus_nominal' => 75000,
                        'status_bonus' => 'Estimasi (Tugas Aktif)',
                    ],
                ],
            ],
            [
                'id_upah' => 'UPH-2026-11',
                'id_karyawan' => 'EMP-026-004',
                'periode' => 'November 2026',
                'periode_kode' => '2026-11',
                'upah' => 4500000,
                'bonus' => 650000,
                'status_bayar' => 'Dibayar',
                'tanggal_bayar' => '28 Nov 2026',
                'metode_bayar' => 'Transfer Bank BCA •••• 8841',
                'jumlah_tugas_selesai' => 5,
                'catatan' => 'Seluruh upah pokok dan bonus 5 penugasan November telah dibayarkan oleh Keuangan.',
                'rincian_tugas' => [
                    [
                        'id_jadwal' => null,
                        'id_pesanan' => 'ORD-029',
                        'judul_acara' => 'Resepsi Adat Sunda — Balai Kartini',
                        'tanggal' => '24 Nov 2026',
                        'peran' => 'Koordinator Lapangan',
                        'status_tugas' => 'Kembali',
                        'memiliki_armada' => true,
                        'info_armada' => 'Armada B 1234 CD',
                        'bonus_nominal' => 200000,
                        'status_bonus' => 'Dibayar',
                    ],
                    [
                        'id_jadwal' => null,
                        'id_pesanan' => 'ORD-025',
                        'judul_acara' => 'Setup Dekorasi Garden — Mason Pine',
                        'tanggal' => '17 Nov 2026',
                        'peran' => 'Koordinator Lapangan',
                        'status_tugas' => 'Kembali',
                        'memiliki_armada' => true,
                        'info_armada' => 'Armada D 4321 AB',
                        'bonus_nominal' => 200000,
                        'status_bonus' => 'Dibayar',
                    ],
                    [
                        'id_jadwal' => null,
                        'id_pesanan' => 'ORD-021',
                        'judul_acara' => 'Survei & Bongkar Tenda — Cimahi Convention',
                        'tanggal' => '09 Nov 2026',
                        'peran' => 'Teknisi Lapangan',
                        'status_tugas' => 'Kembali',
                        'memiliki_armada' => false,
                        'info_armada' => 'Tanpa Armada',
                        'bonus_nominal' => 250000,
                        'status_bonus' => 'Dibayar',
                    ],
                ],
            ],
            [
                'id_upah' => 'UPH-2026-10',
                'id_karyawan' => 'EMP-026-004',
                'periode' => 'Oktober 2026',
                'periode_kode' => '2026-10',
                'upah' => 4500000,
                'bonus' => 525000,
                'status_bayar' => 'Dibayar',
                'tanggal_bayar' => '28 Okt 2026',
                'metode_bayar' => 'Transfer Bank BCA •••• 8841',
                'jumlah_tugas_selesai' => 4,
                'catatan' => 'Pembayaran upah & insentif proyek Oktober lunas.',
                'rincian_tugas' => [
                    [
                        'id_jadwal' => null,
                        'id_pesanan' => 'ORD-014',
                        'judul_acara' => 'Wedding Expo Booth — Jakarta Convention Center',
                        'tanggal' => '21 Okt 2026',
                        'peran' => 'Koordinator Lapangan',
                        'status_tugas' => 'Kembali',
                        'memiliki_armada' => true,
                        'info_armada' => 'Armada B 1234 CD',
                        'bonus_nominal' => 300000,
                        'status_bonus' => 'Dibayar',
                    ],
                    [
                        'id_jadwal' => null,
                        'id_pesanan' => 'ORD-010',
                        'judul_acara' => 'Instalasi Kursi VIP — Trans Luxury Hotel',
                        'tanggal' => '11 Okt 2026',
                        'peran' => 'Kru Lapangan',
                        'status_tugas' => 'Kembali',
                        'memiliki_armada' => false,
                        'info_armada' => 'Tanpa Armada',
                        'bonus_nominal' => 225000,
                        'status_bonus' => 'Dibayar',
                    ],
                ],
            ],
            [
                'id_upah' => 'UPH-2026-09',
                'id_karyawan' => 'EMP-026-004',
                'periode' => 'September 2026',
                'periode_kode' => '2026-09',
                'upah' => 4500000,
                'bonus' => 400000,
                'status_bayar' => 'Dibayar',
                'tanggal_bayar' => '28 Sep 2026',
                'metode_bayar' => 'Transfer Bank BCA •••• 8841',
                'jumlah_tugas_selesai' => 3,
                'catatan' => 'Pembayaran upah & insentif proyek September lunas.',
                'rincian_tugas' => [
                    [
                        'id_jadwal' => null,
                        'id_pesanan' => 'ORD-004',
                        'judul_acara' => 'Resepsi Outdoor — Taman Kajoe Jakarta',
                        'tanggal' => '19 Sep 2026',
                        'peran' => 'Koordinator Lapangan',
                        'status_tugas' => 'Kembali',
                        'memiliki_armada' => true,
                        'info_armada' => 'Armada B 5678 EF',
                        'bonus_nominal' => 400000,
                        'status_bonus' => 'Dibayar',
                    ],
                ],
            ],
        ];
    }

    /**
     * Data rute perjalanan, titik gudang asal, lokasi acara, dan koordinat simulasi GPS per tugas kru.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function routeTrackingData(): array
    {
        return [
            'JDW-042' => [
                'gudang' => [
                    'nama' => 'Gudang 1 - Besi Padalarang',
                    'alamat' => 'Jl. Raya Padalarang No. 45, Kab. Bandung Barat',
                    'lat' => -6.84270,
                    'lng' => 107.47540,
                ],
                'venue' => [
                    'nama' => 'Hotel Mulia, Senayan — Grand Ballroom',
                    'alamat' => 'Jl. Asia Afrika, Senayan, Jakarta Pusat',
                    'lat' => -6.22440,
                    'lng' => 106.79880,
                ],
                'waypoints' => [
                    ['lat' => -6.84270, 'lng' => 107.47540, 'label' => 'Gudang 1 Padalarang (Berangkat)', 'eta' => '95 Menit', 'speed' => '0 km/j'],
                    ['lat' => -6.69520, 'lng' => 107.43450, 'label' => 'Tol Cipularang KM 92 — Purwakarta', 'eta' => '68 Menit', 'speed' => '58 km/j'],
                    ['lat' => -6.44080, 'lng' => 107.30360, 'label' => 'Simpang Cikopo — Tol Jakarta-Cikampek', 'eta' => '45 Menit', 'speed' => '64 km/j'],
                    ['lat' => -6.27980, 'lng' => 107.04320, 'label' => 'Gerbang Tol Bekasi Barat', 'eta' => '24 Menit', 'speed' => '48 km/j'],
                    ['lat' => -6.24490, 'lng' => 106.87120, 'label' => 'Tol Dalam Kota — Cawang / Semanggi', 'eta' => '11 Menit', 'speed' => '36 km/j'],
                    ['lat' => -6.22440, 'lng' => 106.79880, 'label' => 'Tiba di Hotel Mulia, Senayan', 'eta' => 'Lokasi Tercapai', 'speed' => '0 km/j'],
                ],
                'initial_waypoint_index' => 2,
                'jarak_estimasi' => '128 km',
            ],
            'JDW-045' => [
                'gudang' => [
                    'nama' => 'Hub Padalarang & Cikarang',
                    'alamat' => 'Jl. Raya Padalarang No. 45, Kab. Bandung Barat',
                    'lat' => -6.84270,
                    'lng' => 107.47540,
                ],
                'venue' => [
                    'nama' => 'ICE BSD, Hall 3 Tangerang',
                    'alamat' => 'Jl. BSD Grand Boulevard Raya No. 1, Tangerang',
                    'lat' => -6.30060,
                    'lng' => 106.63680,
                ],
                'waypoints' => [
                    ['lat' => -6.84270, 'lng' => 107.47540, 'label' => 'Hub Padalarang', 'eta' => '115 Menit', 'speed' => '0 km/j'],
                    ['lat' => -6.54800, 'lng' => 107.38200, 'label' => 'Tol Cipularang — Karawang Timur', 'eta' => '80 Menit', 'speed' => '60 km/j'],
                    ['lat' => -6.29250, 'lng' => 106.79600, 'label' => 'Tol JORR — Pondok Indah', 'eta' => '25 Menit', 'speed' => '45 km/j'],
                    ['lat' => -6.30060, 'lng' => 106.63680, 'label' => 'ICE BSD, Hall 3 Tangerang', 'eta' => 'Lokasi Tercapai', 'speed' => '0 km/j'],
                ],
                'initial_waypoint_index' => 1,
                'jarak_estimasi' => '154 km',
            ],
            'JDW-047' => [
                'gudang' => [
                    'nama' => 'Gudang 2 & 3 — Cimahi',
                    'alamat' => 'Jl. Cimindi Raya No. 112, Cimahi',
                    'lat' => -6.89350,
                    'lng' => 107.55820,
                ],
                'venue' => [
                    'nama' => 'Gedung Sate Convention, Bandung',
                    'alamat' => 'Jl. Diponegoro No. 22, Kota Bandung',
                    'lat' => -6.90250,
                    'lng' => 107.61880,
                ],
                'waypoints' => [
                    ['lat' => -6.89350, 'lng' => 107.55820, 'label' => 'Gudang Cimindi (Berangkat)', 'eta' => '25 Menit', 'speed' => '0 km/j'],
                    ['lat' => -6.88910, 'lng' => 107.58190, 'label' => 'Jl. Dr. Djunjunan (Pasteur)', 'eta' => '14 Menit', 'speed' => '34 km/j'],
                    ['lat' => -6.89760, 'lng' => 107.60320, 'label' => 'Flyover Pasupati — Cihampelas', 'eta' => '6 Menit', 'speed' => '32 km/j'],
                    ['lat' => -6.90250, 'lng' => 107.61880, 'label' => 'Gedung Sate Convention, Bandung', 'eta' => 'Lokasi Tercapai', 'speed' => '0 km/j'],
                ],
                'initial_waypoint_index' => 3,
                'jarak_estimasi' => '9.4 km',
            ],
            'JDW-049' => [
                'gudang' => [
                    'nama' => 'Gudang 1 - Besi Padalarang',
                    'alamat' => 'Jl. Raya Padalarang No. 45, Kab. Bandung Barat',
                    'lat' => -6.84270,
                    'lng' => 107.47540,
                ],
                'venue' => [
                    'nama' => 'Grand Ballroom, Jakarta Pusat',
                    'alamat' => 'Jl. M.H. Thamrin, Jakarta Pusat',
                    'lat' => -6.19510,
                    'lng' => 106.82300,
                ],
                'waypoints' => [
                    ['lat' => -6.84270, 'lng' => 107.47540, 'label' => 'Gudang 1 Padalarang', 'eta' => '100 Menit', 'speed' => '0 km/j'],
                    ['lat' => -6.35100, 'lng' => 107.17200, 'label' => 'Tol Jakarta-Cikampek KM 31', 'eta' => '42 Menit', 'speed' => '62 km/j'],
                    ['lat' => -6.22480, 'lng' => 106.85420, 'label' => 'Pancoran — Kuningan', 'eta' => '15 Menit', 'speed' => '28 km/j'],
                    ['lat' => -6.19510, 'lng' => 106.82300, 'label' => 'Grand Ballroom, Jakarta Pusat', 'eta' => 'Lokasi Tercapai', 'speed' => '0 km/j'],
                ],
                'initial_waypoint_index' => 3,
                'jarak_estimasi' => '132 km',
            ],
            'JDW-051' => [
                'gudang' => [
                    'nama' => 'Gudang 1 - Besi Padalarang',
                    'alamat' => 'Jl. Raya Padalarang No. 45, Kab. Bandung Barat',
                    'lat' => -6.84270,
                    'lng' => 107.47540,
                ],
                'venue' => [
                    'nama' => 'Komplek Kota Baru Parahyangan, Padalarang',
                    'alamat' => 'Jl. Parahyangan Raya, Padalarang',
                    'lat' => -6.86320,
                    'lng' => 107.47790,
                ],
                'waypoints' => [
                    ['lat' => -6.84270, 'lng' => 107.47540, 'label' => 'Gudang 1 Padalarang', 'eta' => '10 Menit', 'speed' => '0 km/j'],
                    ['lat' => -6.85310, 'lng' => 107.47650, 'label' => 'Simpang Gerbang Tol Padalarang', 'eta' => '5 Menit', 'speed' => '30 km/j'],
                    ['lat' => -6.86320, 'lng' => 107.47790, 'label' => 'Kota Baru Parahyangan', 'eta' => 'Lokasi Tercapai', 'speed' => '0 km/j'],
                ],
                'initial_waypoint_index' => 0,
                'jarak_estimasi' => '3.2 km',
            ],
            'JDW-038' => [
                'gudang' => [
                    'nama' => 'Gudang 1 - Besi Padalarang',
                    'alamat' => 'Jl. Raya Padalarang No. 45, Kab. Bandung Barat',
                    'lat' => -6.84270,
                    'lng' => 107.47540,
                ],
                'venue' => [
                    'nama' => 'Klub Golf Sentul Highlands, Bogor',
                    'alamat' => 'Sentul City, Kab. Bogor',
                    'lat' => -6.57820,
                    'lng' => 106.87120,
                ],
                'waypoints' => [
                    ['lat' => -6.84270, 'lng' => 107.47540, 'label' => 'Gudang 1 Padalarang', 'eta' => '110 Menit', 'speed' => '0 km/j'],
                    ['lat' => -6.47200, 'lng' => 107.11000, 'label' => 'Tol Cipularang — Cibubur Link', 'eta' => '45 Menit', 'speed' => '55 km/j'],
                    ['lat' => -6.57820, 'lng' => 106.87120, 'label' => 'Klub Golf Sentul Highlands', 'eta' => 'Lokasi Tercapai', 'speed' => '0 km/j'],
                ],
                'initial_waypoint_index' => 0,
                'jarak_estimasi' => '118 km',
            ],
        ];
    }
}
