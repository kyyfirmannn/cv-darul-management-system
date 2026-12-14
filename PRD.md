# Product Requirements Document (PRD): Sistem Informasi Manajemen Inventaris dan Operasional CV Darul

> Disusun dari SRS dan SDD Kelompok 4. Butir bertanda **(usulan)** adalah keputusan tambahan untuk melengkapi atau menyelaraskan kedua dokumen tersebut.

## 1. Gambaran Umum & Tujuan

- **Deskripsi Singkat:**
  Aplikasi berbasis web untuk mengelola operasional CV Darul, penyedia jasa Wedding Organizer dan persewaan perlengkapan pesta. Sistem mencakup pemesanan, inventaris multi-gudang, penjadwalan kru, pemantauan armada, invoice, dan keuangan. Tujuannya mengurangi pencatatan manual, selisih stok, barang tertinggal, dan keterlambatan pengiriman.

- **Target Pengguna:**
  - **Admin**: gabungan Owner, Manajer, Keuangan, dan Admin Gudang, dengan hak akses dibedakan per sub-peran.
  - **Kru**: melihat tugas, mengonfirmasi pengiriman, melaporkan insiden, dan mengunggah dokumentasi.
  - **Klien / Wedding Organizer**: mendaftar, memesan, membayar, memantau status, dan memberi ulasan.

### Matriks Hak Akses

Keterangan: **K** = kelola, **L** = lihat saja, **-** = tidak ada akses. Kru dan Klien hanya mengakses data miliknya atau tugasnya.

| Modul | Super Admin (Owner) | Manajer Operasional | Keuangan | Admin Gudang | Kru | Klien |
|---|---|---|---|---|---|---|
| Akun dan hak akses | K | - | - | - | - | - |
| Log audit | L | - | - | - | - | - |
| Dashboard | L | L | L | L | - | - |
| Katalog perlengkapan | K | L | L | K | - | L |
| Pesanan | K | K | L | L | - | K (milik sendiri) |
| Master barang dan gudang | K | L | L | K | - | - |
| Barang masuk/keluar | L | K (setujui) | - | K | K (konfirmasi) | - |
| Quality control | L | K | - | K | - | - |
| Stok opname | L | L | L (audit) | K | - | - |
| Laporan kerusakan | L | L | L | K | K (buat) | - |
| Jadwal dan penugasan | K | K | - | L | L (tugas sendiri) | - |
| Armada dan peta GPS | L | K | - | - | K (kirim posisi) | - |
| Invoice dan pembayaran | L | K (buat invoice) | K | - | - | K (unggah bukti) |
| Upah dan bonus | L | K (hitung) | K (bayar) | - | L (milik sendiri) | - |
| Dana operasional | L | L | K | - | - | - |
| Laporan PDF/Excel | L | L | L | L (inventaris) | - | - |

## 2. Lingkup Fitur (Scope)

### In-Scope (Wajib Dibangun di Versi Ini / MVP)

1. **Login dan Hak Akses (Semua Peran)**
   Login dengan email dan password, registrasi khusus klien, dan pengalihan ke dashboard sesuai peran.

2. **Manajemen Pengguna (Super Admin)**
   Tambah, ubah, dan nonaktifkan akun admin serta kru, termasuk menentukan sub-peran admin.

3. **Katalog dan Pemesanan (Klien)**
   Klien melihat katalog, memilih tanggal acara dan jumlah barang, mengecek ketersediaan, lalu mengirim pesanan.

4. **Review Pesanan (Manajer Operasional / Super Admin)**
   Menyetujui atau menolak pesanan. Persetujuan mengunci stok pada tanggal acara.

5. **Invoice dan Pembayaran (Keuangan, Klien)**
   Membuat invoice PDF, unggah bukti transfer, verifikasi pembayaran, dan penandaan jatuh tempo.

6. **Inventaris Multi-Gudang (Admin Gudang)**
   Master barang, kategori, gudang, pemasok, barang masuk/keluar, stok opname, kerusakan, dan perbaikan.

7. **Jadwal dan Penugasan (Manajer Operasional)**
   Jadwal loading, pemasangan, dan pembongkaran beserta penugasan kru dan armada.

8. **Tugas Lapangan (Kru)**
   Jadwal dan loading list, konfirmasi berangkat dan tiba, laporan insiden, dan unggah foto.

9. **Pemantauan Armada (Manajer Operasional)**
   Peta posisi armada yang diperbarui setiap 10–15 detik. Data lokasi boleh disimulasikan.

10. **Keuangan Internal (Manajer, Keuangan)**
    Perhitungan upah dan bonus, pembayaran upah, dan pencatatan dana operasional.

11. **Dashboard dan Laporan**
    Ringkasan pesanan, stok, armada, piutang, grafik pendapatan, penggunaan alat, serta ekspor PDF/Excel.

12. **Ulasan dan Notifikasi**
    Klien memberi penilaian setelah pesanan selesai. Notifikasi tampil di dalam aplikasi.

13. **Akses via HP (Semua Peran)**
    Seluruh fitur dapat dibuka lewat browser smartphone dengan tampilan web responsif, tanpa instalasi aplikasi.

### Out-of-Scope (JANGAN Dibangun Sekarang)

- Integrasi WhatsApp Gateway, email, dan push notification asli.
- Payment gateway atau pengecekan mutasi bank otomatis.
- Integrasi perangkat GPS fisik.
- Deployment publik: VPS, domain, SSL/HTTPS, backup harian otomatis, dan target uptime 99,9%.
- Mode offline atau cache data sementara.

Butir di atas sebagian tercantum di SRS/SDD sebagai rancangan produksi. Versi ini berfokus pada implementasi untuk mata kuliah dan dijalankan secara lokal.

## 3. Tech Stack & Constraints (Batasan Teknis)

1. **Frontend:** Blade Template, HTML, CSS, dan Bootstrap 5.
2. **Backend:** PHP 8.5+ dan Laravel dengan arsitektur MVC.
3. **Database:** MySQL 8.0 (InnoDB).
4. **Web Server Lokal:** Apache (XAMPP atau Laragon).
5. **Library pendukung (usulan):** Leaflet.js dengan OpenStreetMap (peta), Chart.js (grafik), Dompdf (PDF), Laravel Excel (Excel).

### Panduan UI (Gaya Google / Material)

- Latar terang, warna utama biru (`#0B57D0`), kartu putih bersudut membulat (16 px) dengan bayangan tipis.
- Font sans-serif (Inter atau Roboto), kontras teks minimal 4,5:1.
- Top bar berisi logo, pencarian global, penanda peran, notifikasi, dan avatar.
- Sidebar kiri berisi tombol utama **"+ Pesanan Baru WO"** dan menu berbentuk pil pada item aktif. Di layar kecil sidebar menjadi drawer.
- Menu admin: Beranda Overview, Pesanan & Approval, Inventaris Gudang, Jadwal & Kru, Monitoring GPS Live, Keuangan & Payroll, Log Audit & Notifikasi, Pengaturan & Akses.
- Menu yang tidak boleh diakses suatu sub-peran disembunyikan.
- Halaman kru memakai tombol besar dan instruksi singkat.

Rancangan UI ini menggantikan tampilan sidebar biru gelap pada SRS dan SDD.

**Acuan visual:** `prototype/UI/webPrototype.html`. Ikuti tata letak, warna, dan komponennya saat membuat Blade view. Jika berbeda dengan PRD soal fitur atau hak akses, PRD yang dipakai.

### Ketentuan Tampilan HP (Responsif)

- Menggunakan grid dan breakpoint Bootstrap 5, mulai lebar layar 360 px.
- Di bawah 992 px, sidebar menjadi drawer yang dibuka lewat tombol menu.
- Kartu ringkasan dan formulir tersusun satu kolom di HP.
- Tabel lebar dapat digeser ke samping atau diubah menjadi daftar kartu.
- Tombol dan area sentuh minimal 44 × 44 px.
- Unggah foto dan bukti bayar dapat langsung memakai kamera atau galeri HP.

### Aturan Ketat (Constraints)

- Password wajib disimpan dalam bentuk hash (bcrypt).
- Hak akses diperiksa di server (middleware/policy), tidak hanya dengan menyembunyikan menu.
- Jumlah stok dan nominal uang tidak boleh negatif.
- Pesanan tidak boleh disetujui jika stok tersedia pada tanggal tersebut tidak cukup.
- Status `Lunas` hanya diberikan setelah Keuangan memverifikasi bukti pembayaran.
- Jadwal hanya dapat dibuat untuk pesanan berstatus `Lunas`.
- Perubahan stok, status pesanan, dan data keuangan dicatat di log audit beserta pelakunya.
- Perubahan yang melibatkan beberapa tabel memakai database transaction.

### Target Non-Fungsional

- Dashboard dan pencarian termuat kurang dari 2 detik pada data uji.
- Tampilan responsif pada desktop (minimal 1280 × 720) dan smartphone.

### Aturan Ketersediaan Stok (usulan)

`stok tersedia = jumlah_stok − jumlah yang sudah dipesan pada tanggal bertabrakan − jumlah rusak yang belum selesai diperbaiki`

Sebelum jadwal dibuat, barang dianggap terpakai mulai H−1 sampai H+1 dari tanggal acara. Setelah ada jadwal, gunakan rentang dari loading sampai barang kembali.

## 4. Core User Flows (Alur Pengguna Utama)

### Siklus Status Pesanan

`Draft → Menunggu_Review → Dikonfirmasi → Invoice_Dibuat → Lunas → Dijadwalkan → Dalam_Pengiriman → Dipasang → Dalam_Pembongkaran → Kembali → Selesai`

Cabang:
- `Menunggu_Review → Ditolak`
- `Invoice_Dibuat → Jatuh_Tempo` (pembayaran susulan yang terverifikasi mengubahnya menjadi `Lunas`, **usulan**)
- `Kembali → Ada_Kerusakan → Dalam_Perbaikan → Selesai`

### 1. Flow Login (Semua Peran)

- Pengguna memasukkan email dan password.
- Jika valid, sistem membuka dashboard sesuai peran dan sub-peran.
- Jika salah, sistem menampilkan "Email atau password salah".

### 2. Flow Klien: Memesan dan Membayar

- Klien mendaftar atau login, lalu membuka katalog.
- Klien memilih barang, jumlah, tanggal, dan lokasi acara.
- Sistem menampilkan ketersediaan dan estimasi harga.
- Klien mengirim pesanan (`Menunggu_Review`).
- Setelah disetujui, klien menerima invoice, mentransfer, lalu mengunggah bukti bayar.
- Klien memantau status sampai `Selesai`, kemudian memberi ulasan.

### 3. Flow Manajer: Approval dan Penjadwalan

- Manajer membuka "Pesanan & Approval" dan meninjau pesanan.
- Manajer menyetujui (`Dikonfirmasi`) atau menolak dengan alasan (`Ditolak`).
- Setelah pesanan `Lunas`, Manajer membuat jadwal serta menugaskan kru dan armada (`Dijadwalkan`).
- Manajer memantau pengiriman di peta.

### 4. Flow Keuangan: Invoice, Verifikasi, dan Upah

- Keuangan memilih pesanan `Dikonfirmasi` dan menekan "Generate Invoice".
- Sistem menghitung jumlah × harga sewa, dikurangi diskon.
- Keuangan menerbitkan invoice (`Invoice_Dibuat`).
- Keuangan memeriksa bukti bayar, lalu menerima (`Lunas`) atau menolaknya dengan alasan.
- Keuangan membayar upah dan bonus yang sudah dihitung Manajer, serta mencatat dana operasional.

### 5. Flow Admin Gudang: Inventaris

- Admin Gudang mengelola master barang dan gudang.
- Untuk pesanan terjadwal, barang diperiksa (QC). Barang yang tidak lolos diganti dengan unit yang setara.
- Admin Gudang mencatat barang keluar, lalu barang masuk saat kembali (`Kembali`).
- Jika kondisi baik, pesanan menjadi `Selesai`. Jika rusak, dibuat laporan kerusakan dan jadwal perbaikan.
- Saat stok opname, selisih antara stok sistem dan fisik dicatat beserta keterangannya.
- Input negatif atau bukan angka ditolak.

### 6. Flow Kru: Tugas Lapangan

- Kru login dari smartphone dan membuka tugas hari ini beserta loading list.
- Kru mengonfirmasi barang berangkat (`Dalam_Pengiriman`).
- Kru mengonfirmasi tiba, memasang, lalu mengunggah foto (`Dipasang`).
- Setelah acara, kru memulai pembongkaran (`Dalam_Pembongkaran`) dan mengunggah foto hasilnya.
- Kru dapat melaporkan kerusakan atau kehilangan kapan saja selama penugasan.

## 5. Data Model & Database Schema

Database: `db_cv_darul` **(usulan)**. Semua tabel memiliki `created_at` dan `updated_at`. Tipe ID mengikuti SDD, yaitu `VARCHAR(10)`.

### Tabel dari SDD

| Tabel | Kolom |
|---|---|
| `gudang` | `id_gudang` (PK), `nama_gudang` VARCHAR(50) wajib, `jenis` VARCHAR(30), `lokasi` TEXT |
| `barang` | `id_barang` (PK), `id_gudang` (FK), `nama_barang` VARCHAR(100) wajib, `kategori` ENUM(tenda, kursi, meja, kain, panggung, blower, ac), `jumlah_stok` INT ≥ 0, `kondisi` VARCHAR(50), `harga_sewa` DECIMAL(12,2) **(usulan)** |
| `wedding_organizer` | `id_wo` (PK), `id_user` (FK, **usulan**), `nama`, `no_telepon`, `alamat`, `email` (unique) |
| `pesanan` | `id_pesanan` (PK), `id_wo` (FK), `tanggal_pesan`, `tanggal_acara`, `lokasi_acara`, `status` VARCHAR(30), `alasan_tolak` **(usulan)** |
| `detail_pesanan` | `id_detail` (PK), `id_pesanan` (FK, cascade), `id_barang` (FK), `jumlah`, `satuan`, `harga_sewa` |
| `invoice` | `id_invoice` (PK), `id_pesanan` (FK), `tanggal_invoice`, `batas_bayar` **(usulan)**, `diskon`, `total`, `status_bayar` ENUM(Belum Lunas, Lunas) |
| `jadwal` | `id_jadwal` (PK), `id_pesanan` (FK), `tgl_loading`, `tgl_pemasangan`, `tgl_bongkar`, `keterangan` |
| `armada` | `id_armada` (PK), `plat_nomor` (unique), `jenis_kendaraan`, `kapasitas`, `status` |

### Tabel Tambahan (usulan)

Tabel `karyawan`, `penugasan`, dan `dana_operasional` sudah ada di ERD SDD tetapi belum ada di desain fisik. Tabel lainnya diperlukan untuk memenuhi fitur di SRS.

| Tabel | Kolom |
|---|---|
| `users` | `id_user` (PK), `nama`, `email` (unique), `password`, `no_hp`, `role` ENUM(admin, kru, klien), `sub_role` ENUM(super_admin, manajer, keuangan, gudang) nullable, `aktif` |
| `karyawan` | `id_karyawan` (PK), `id_user` (FK), `jabatan`, `gaji_pokok` |
| `penugasan` | `id_penugasan` (PK), `id_jadwal` (FK), `id_karyawan` (FK), `id_armada` (FK, nullable), `peran` |
| `upah` | `id_upah` (PK), `id_karyawan` (FK), `periode`, `upah`, `bonus`, `status_bayar`, `tanggal_bayar` |
| `dana_operasional` | `id_dana` (PK), `id_karyawan` (FK), `tanggal`, `periode`, `jumlah`, `keterangan` |
| `pembayaran` | `id_pembayaran` (PK), `id_invoice` (FK), `bukti_transfer`, `tanggal_upload`, `status_verifikasi`, `diverifikasi_oleh` (FK users) |
| `pemasok` | `id_pemasok` (PK), `nama`, `no_telepon`, `alamat` |
| `logistik_log` | `id_log` (PK), `id_barang` (FK), `id_pesanan` (FK, nullable), `id_pemasok` (FK, nullable), `jenis_mutasi`, `jumlah`, `waktu`, `id_user` (FK) |
| `stok_opname` | `id_opname` (PK), `id_barang` (FK), `stok_sistem`, `stok_fisik`, `keterangan`, `id_user` (FK) |
| `laporan_kerusakan` | `id_laporan` (PK), `id_barang` (FK), `id_pesanan` (FK), `jumlah`, `jenis` (rusak/hilang), `deskripsi`, `bukti_foto`, `status`, `jadwal_perbaikan`, `id_user` (FK) |
| `dokumentasi` | `id_dokumentasi` (PK), `id_jadwal` (FK), `id_user` (FK), `foto`, `tahap` |
| `posisi_armada` | `id_posisi` (PK), `id_armada` (FK), `latitude`, `longitude`, `waktu` |
| `ulasan` | `id_ulasan` (PK), `id_pesanan` (FK, unique), `rating` (1–5), `komentar` |
| `notifikasi` | `id_notifikasi` (PK), `id_user` (FK), `pesan`, `dibaca` |
| `log_audit` | `id_log_audit` (PK), `id_user` (FK), `aksi`, `objek`, `waktu` |

### Relasi Utama

- `users` 1–1 `karyawan` atau `wedding_organizer`
- `wedding_organizer` 1–N `pesanan`
- `pesanan` 1–N `detail_pesanan` N–1 `barang` N–1 `gudang`
- `pesanan` 1–1 `invoice` 1–N `pembayaran`
- `pesanan` 1–1 `jadwal` 1–N `penugasan`
- `karyawan` dan `armada` 1–N `penugasan`
- `armada` 1–N `posisi_armada`

## 6. Acceptance Criteria (Kriteria Selesai)

- [ ] Pengguna dengan kredensial valid masuk ke dashboard sesuai perannya, dan kredensial salah ditolak.
- [ ] Setiap sub-peran admin hanya dapat membuka modul sesuai matriks, termasuk saat URL diketik langsung.
- [ ] Super Admin dapat mengelola akun dan sub-peran.
- [ ] Klien dapat mendaftar, memesan, dan hanya melihat pesanan miliknya.
- [ ] Pesanan yang melebihi stok tersedia tidak dapat disetujui.
- [ ] Invoice PDF terbit dengan total yang sesuai rincian barang dan diskon.
- [ ] Status menjadi `Lunas` hanya setelah verifikasi, dan `Jatuh_Tempo` jika melewati batas bayar.
- [ ] Jadwal hanya dapat dibuat untuk pesanan `Lunas`, dan muncul di halaman kru yang ditugaskan.
- [ ] Konfirmasi kru mengubah status pesanan sesuai siklus.
- [ ] Barang keluar dan masuk tercatat, serta stok tersedia ikut diperbarui.
- [ ] Laporan kerusakan beserta foto tersimpan dan dapat ditindaklanjuti sampai selesai.
- [ ] Hasil stok opname menampilkan selisih stok sistem dan fisik.
- [ ] Peta menampilkan posisi armada simulasi yang diperbarui setiap 10–15 detik.
- [ ] Upah dihitung oleh Manajer dan pembayarannya dicatat oleh Keuangan.
- [ ] Dashboard menampilkan data dari database, bukan angka statis.
- [ ] Laporan inventaris dapat diekspor ke PDF dan Excel.
- [ ] Klien dapat memberi satu ulasan untuk pesanan yang selesai.
- [ ] Semua halaman dapat dipakai di desktop dan HP (lebar 360 px) tanpa halaman bergeser ke samping.
- [ ] Kru dapat mengunggah foto dan klien dapat mengunggah bukti bayar langsung dari HP.
