@extends('layouts.kru')

@section('title', 'Beranda Kru — CV Darul Field Crew Portal')

@section('content')
<div class="d-flex flex-column gap-4">

    {{-- Header Sapaan Kru --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
        <div>
            <h1 class="font-display fw-bold h3 text-dark mb-1">
                Selamat Datang, {{ $crew['nama'] }}
            </h1>
            <p class="text-secondary small mb-0">
                {{ $crew['jabatan'] }} • ID {{ $crew['id_karyawan'] }} • {{ $crew['hub'] }}
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-2" style="background-color: #EDF2FA; color: #0B57D0;">
                <span class="material-symbols-rounded me-1" style="font-size: 16px;">today</span>
                {{ $mainTask['tanggal_acara'] }}
            </span>
        </div>
    </div>

    {{-- Panel Kontrol Simulasi Pengujian UI (5 Status PRD & Opsi Dengan/Tanpa Armada) --}}
    <section class="kru-card p-3 p-sm-4" aria-label="Simulasi Pengujian Status dan Armada">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="material-symbols-rounded" style="font-size: 18px; color: #0B57D0;">tune</span>
                    <h2 class="font-display fw-semibold small text-uppercase mb-0" style="letter-spacing: 0.04em; color: #0B57D0;">
                        Simulasi Uji Alur Tugas (UI)
                    </h2>
                </div>
                <p class="text-secondary mb-0" style="font-size: 12px;">
                    Uji perubahan status PRD dan kondisi penugasan armada langsung di halaman ini.
                </p>
            </div>

            {{-- Toggle Dengan / Tanpa Penugasan Armada --}}
            <div class="d-flex flex-column flex-sm-row gap-2">
                <button type="button"
                        id="btnModeWithArmada"
                        class="kru-btn kru-btn-primary"
                        onclick="setArmadaMode(true)">
                    <span class="material-symbols-rounded" style="font-size: 18px;">local_shipping</span>
                    <span>Dengan Armada ({{ $mainTask['armada']['plat_nomor'] }})</span>
                </button>
                <button type="button"
                        id="btnModeWithoutArmada"
                        class="kru-btn kru-btn-outline"
                        onclick="setArmadaMode(false)">
                    <span class="material-symbols-rounded" style="font-size: 18px;">directions_walk</span>
                    <span>Tanpa Armada</span>
                </button>
            </div>
        </div>
    </section>

    {{-- Hero Card: Tugas Utama Hari Ini --}}
    <section class="kru-hero-card p-4 p-md-5 kru-searchable-task"
             data-search-text="{{ strtolower($mainTask['judul_acara'] . ' ' . $mainTask['lokasi_acara'] . ' ' . $mainTask['id_pesanan'] . ' ' . $mainTask['armada']['plat_nomor']) }}">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge rounded-pill text-uppercase fw-bold px-3 py-2"
                      style="background-color: rgba(255,255,255,0.16); color: #FFFFFF; letter-spacing: 0.05em;">
                    Tugas Utama Hari Ini • #{{ $mainTask['id_pesanan'] }}
                </span>
                <span id="heroArmadaChip" class="badge rounded-pill px-3 py-2" style="background-color: rgba(255,255,255,0.14); color: #D3E3FD;">
                    <span class="material-symbols-rounded me-1" style="font-size: 14px;">local_shipping</span>
                    <span>Armada: {{ $mainTask['armada']['plat_nomor'] }}</span>
                </span>
            </div>

            <x-kru.status-badge id="heroStatusBadge" :status="$mainTask['status']" :statusFlow="$statusFlow" />
        </div>

        <h2 class="font-display fw-bold h4 mb-2">
            {{ $mainTask['judul_acara'] }} — {{ $mainTask['lokasi_acara'] }}
        </h2>

        <p class="kru-hero-subtitle small mb-3">
            {{ $mainTask['jam_tugas'] }} • {{ $mainTask['tim_kru'] }} • Peran: {{ $mainTask['peran_kru'] }}
        </p>

        {{-- Kotak Info Armada (Adaptif: Dengan Armada vs Tanpa Armada) --}}
        <div id="armadaInfoBox" class="p-3 rounded-4 mb-3" style="background-color: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">
            <div id="armadaWithBox" class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div class="d-flex align-items-start gap-2">
                    <span class="material-symbols-rounded mt-1" style="font-size: 20px; color: #C2E7FF;">local_shipping</span>
                    <div>
                        <div class="fw-semibold small text-white">
                            {{ $mainTask['armada']['plat_nomor'] }} • {{ $mainTask['armada']['jenis_kendaraan'] }} ({{ $mainTask['armada']['kapasitas'] }})
                        </div>
                        <div class="kru-hero-subtitle" style="font-size: 12px;">
                            Supir: {{ $mainTask['armada']['driver'] }} • Posisi: <span id="armadaLastPos">{{ $mainTask['armada']['posisi_terakhir'] }}</span>
                        </div>
                    </div>
                </div>
                <span class="badge rounded-pill align-self-start align-self-md-center" style="background-color: #C2E7FF; color: #001D35;">
                    Penugasan Dengan Armada
                </span>
            </div>

            <div id="armadaWithoutBox" class="d-none">
                <div class="d-flex align-items-start gap-2">
                    <span class="material-symbols-rounded mt-1" style="font-size: 20px; color: #FEF7E0;">info</span>
                    <div>
                        <div class="fw-semibold small text-white">
                            {{ $mainTask['tanpa_armada_info']['judul'] }}
                        </div>
                        <div class="kru-hero-subtitle" style="font-size: 12px;">
                            {{ $mainTask['tanpa_armada_info']['keterangan'] }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Instruksi Singkat Berdasarkan Status Aktif --}}
        <div class="p-3 rounded-4 mb-4" style="background-color: rgba(4, 30, 73, 0.45); border: 1px solid rgba(211, 227, 253, 0.25);">
            <div class="d-flex align-items-start gap-2">
                <span class="material-symbols-rounded" style="font-size: 20px; color: #C2E7FF;">assistant_direction</span>
                <div>
                    <div class="fw-semibold" style="font-size: 12px; color: #C2E7FF;">Instruksi Langkah Saat Ini:</div>
                    <div id="heroStageInstruction" class="small text-white mt-1">
                        {{ $statusFlow[$mainTask['status']]['instruksi_dengan_armada'] }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol Aksi Besar (Area Sentuh Minimal 44x44 px, 1 Kolom di HP) --}}
        <div class="row g-2">
            <div class="col-12 col-sm-auto" id="primaryActionWrap">
                <button type="button"
                        id="btnPrimaryStageAction"
                        class="kru-btn kru-btn-light w-100"
                        onclick="handlePrimaryStageAction()">
                    <span class="material-symbols-rounded" id="btnPrimaryStageIcon" style="font-size: 20px;">check_circle</span>
                    <span id="btnPrimaryStageText">{{ $statusFlow[$mainTask['status']]['tombol_lanjut'] }}</span>
                </button>
            </div>

            <div class="col-12 col-sm-auto d-none" id="resetStageWrap">
                <button type="button"
                        class="kru-btn kru-btn-light w-100"
                        onclick="setTaskStatus('Dijadwalkan')">
                    <span class="material-symbols-rounded" style="font-size: 20px;">replay</span>
                    <span>Ulangi Simulasi dari Dijadwalkan</span>
                </button>
            </div>

            <div class="col-12 col-sm-auto" id="gpsActionWrap">
                <button type="button"
                        id="btnSendGps"
                        class="kru-btn kru-btn-ghost-light w-100"
                        onclick="simulateSendGps()">
                    <span class="material-symbols-rounded" style="font-size: 20px;">near_me</span>
                    <span>Kirim Posisi GPS Armada</span>
                </button>
            </div>

            <div class="col-12 col-sm-auto">
                <button type="button"
                        class="kru-btn kru-btn-danger w-100"
                        onclick="openDamagePreview()">
                    <span class="material-symbols-rounded" style="font-size: 20px;">report_problem</span>
                    <span>Lapor Kerusakan / Kehilangan</span>
                </button>
            </div>
        </div>
    </section>

    {{-- Stepper 5 Tahap Status Pekerjaan Lapangan (PRD Flow) --}}
    <section class="kru-card p-3 p-sm-4">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                    Alur Status Tugas Lapangan (#{{ $mainTask['id_pesanan'] }})
                </h2>
                <p class="text-secondary mb-0" style="font-size: 12px;">
                    Klik tahap mana saja untuk menguji tampilan & instruksi status tersebut.
                </p>
            </div>
            <span class="small fw-semibold" style="color: #0B57D0;">
                Tahap <span id="stageProgressCounter">1</span> dari 5
            </span>
        </div>

        <div class="row g-2 row-cols-1 row-cols-md-2 row-cols-xl-5">
            @foreach ($statusFlow as $kode => $step)
                <div class="col">
                    <button type="button"
                            id="stageCard-{{ $kode }}"
                            class="kru-step-card {{ $mainTask['status'] === $kode ? 'is-active' : '' }}"
                            onclick="setTaskStatus('{{ $kode }}')">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="fw-bold" style="font-size: 11px; color: #0B57D0;">
                                Tahap {{ $step['urutan'] }}
                            </span>
                            <span class="material-symbols-rounded stage-card-icon" style="font-size: 20px; color: #0B57D0;">
                                {{ $mainTask['status'] === $kode ? 'check_circle' : 'radio_button_unchecked' }}
                            </span>
                        </div>
                        <div class="font-display fw-semibold text-dark" style="font-size: 14px;">
                            {{ $step['label'] }}
                        </div>
                        <div class="text-secondary stage-card-sub" style="font-size: 12px;">
                            {{ $step['label_pendek'] }}
                        </div>
                    </button>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Ringkasan Loading List Barang Tugas Ini & Dokumentasi Foto --}}
    <div class="row g-3">
        {{-- Kolom Loading List --}}
        <div class="col-12 col-lg-7">
            <section class="kru-card p-3 p-sm-4 h-100">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                            Ringkasan Loading List (#{{ $mainTask['id_pesanan'] }})
                        </h2>
                        <p class="text-secondary mb-0" style="font-size: 12px;">
                            Daftar perlengkapan khusus tugas ini yang harus dikonfirmasi kru.
                        </p>
                    </div>
                    <span id="loadingCheckCounter" class="badge rounded-pill px-3 py-2" style="background-color: #EDF2FA; color: #0B57D0;">
                        0 / {{ count($mainTask['loading_list']) }} Tercek
                    </span>
                </div>

                <div class="d-flex flex-column gap-2">
                    @foreach ($mainTask['loading_list'] as $idx => $item)
                        <label class="d-flex align-items-start gap-3 p-3 rounded-4 border bg-light bg-opacity-50 kru-searchable-task"
                               style="min-height: 56px; cursor: pointer;"
                               data-search-text="{{ strtolower($item['nama_barang'] . ' ' . $item['id_barang'] . ' ' . $item['gudang']) }}">
                            <input type="checkbox"
                                   class="form-check-input mt-1 flex-shrink-0 loading-item-check"
                                   style="width: 22px; height: 22px;"
                                   onchange="updateLoadingChecklistCounter()">
                            <span class="flex-grow-1 min-w-0">
                                <span class="d-flex flex-wrap align-items-center justify-content-between gap-1">
                                    <span class="fw-semibold small text-dark">{{ $item['nama_barang'] }}</span>
                                    <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-semibold">
                                        {{ $item['jumlah'] }} {{ $item['satuan'] }}
                                    </span>
                                </span>
                                <span class="d-block text-secondary mt-1" style="font-size: 12px;">
                                    #{{ $item['id_barang'] }} • {{ $item['gudang'] }} • {{ $item['catatan_qc'] }}
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>

                @if (!empty($mainTask['catatan_manajer']))
                    <div class="mt-3 p-3 rounded-4 border" style="background-color: #FEF7E0; border-color: #F6D88C !important;">
                        <div class="fw-semibold small" style="color: #8A4B00;">Catatan Manajer Operasional</div>
                        <div class="small text-dark mt-1">{{ $mainTask['catatan_manajer'] }}</div>
                    </div>
                @endif
            </section>
        </div>

        {{-- Kolom Dokumentasi Foto Lapangan (Kamera HP) --}}
        <div class="col-12 col-lg-5">
            <section class="kru-card p-3 p-sm-4 h-100 d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                            Dokumentasi Foto Lapangan
                        </h2>
                        <span class="badge rounded-pill" style="background-color: #EDF2FA; color: #0B57D0;">Kamera HP</span>
                    </div>
                    <p class="text-secondary small mb-3">
                        Unggah foto bukti saat barang terpasang (<code>Dipasang</code>) dan setelah pembongkaran (<code>Kembali</code>).
                    </p>

                    <div id="uploadedPhotosContainer" class="d-flex flex-column gap-2">
                        <div id="noPhotosPlaceholder" class="kru-upload-zone">
                            <span class="material-symbols-rounded mb-1" style="font-size: 32px; color: #0B57D0;">add_a_photo</span>
                            <div class="fw-semibold small text-dark">Belum ada foto diunggah</div>
                            <div class="text-secondary mt-1" style="font-size: 12px;">
                                Foto dari kamera smartphone akan tampil di sini sebagai bukti dokumentasi.
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button"
                        class="kru-btn kru-btn-outline w-100"
                        onclick="openPhotoModal('Unggah Dokumentasi Lapangan', null)">
                    <span class="material-symbols-rounded" style="font-size: 20px;">photo_camera</span>
                    <span>Ambil / Pilih Foto Dokumentasi</span>
                </button>
            </section>
        </div>
    </div>

    {{-- Tugas Lain Hari Ini --}}
    <section>
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                Jadwal Tugas Lainnya Hari Ini
            </h2>
            <span class="text-secondary small">{{ count($otherTodayTasks) }} tugas</span>
        </div>
        <div class="row g-3">
            @foreach ($otherTodayTasks as $task)
                <div class="col-12 col-md-6">
                    <x-kru.task-card :task="$task" :statusFlow="$statusFlow" />
                </div>
            @endforeach
        </div>
    </section>

    {{-- Tugas Selesai Minggu Ini --}}
    <section>
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                Tugas Selesai Minggu Ini
            </h2>
            <span class="text-secondary small">{{ count($completedTasks) }} selesai</span>
        </div>
        <div class="row g-3">
            @foreach ($completedTasks as $task)
                <div class="col-12 col-md-6">
                    <x-kru.task-card :task="$task" :statusFlow="$statusFlow" />
                </div>
            @endforeach
        </div>
    </section>

</div>

{{-- Modal Unggah Foto Kamera HP (Tahap Dipasang & Pembongkaran/Kembali) --}}
<div class="modal fade" id="kruPhotoModal" tabindex="-1" aria-labelledby="kruPhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <div>
                    <div class="text-primary fw-bold" style="font-size: 11px;">#{{ $mainTask['id_pesanan'] }} • DOKUMENTASI LAPANGAN</div>
                    <h3 class="modal-title font-display fw-semibold fs-5 text-dark" id="kruPhotoModalLabel">
                        Unggah Foto Bukti Lapangan
                    </h3>
                </div>
                <button type="button" class="btn-close kru-touch-target" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small text-secondary mb-3">
                    Ambil foto langsung menggunakan kamera belakang smartphone atau pilih dari galeri.
                </p>

                <div class="kru-upload-zone mb-3">
                    <span class="material-symbols-rounded mb-2" style="font-size: 36px; color: #0B57D0;">photo_camera</span>
                    <label for="kruPhotoInput" class="d-block fw-semibold small text-dark mb-2">
                        Foto Bukti Lapangan (Kamera HP / Galeri)
                    </label>
                    <input id="kruPhotoInput"
                           type="file"
                           accept="image/*"
                           capture="environment"
                           class="form-control"
                           style="min-height: 44px;"
                           onchange="previewSelectedPhoto(this)">
                </div>

                <div id="photoPreviewWrap" class="d-none text-center">
                    <img id="photoPreviewImg" src="" alt="Preview foto lapangan" class="img-fluid rounded-3 border" style="max-height: 220px; object-fit: cover;">
                    <div id="photoPreviewName" class="small text-secondary mt-2"></div>
                </div>
            </div>
            <div class="modal-footer border-top d-flex flex-column flex-sm-row gap-2">
                <button type="button" class="kru-btn kru-btn-outline flex-fill" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="kru-btn kru-btn-primary flex-fill" onclick="confirmPhotoUpload()">
                    <span class="material-symbols-rounded" style="font-size: 18px;">cloud_upload</span>
                    <span>Simpan & Konfirmasi</span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Pratinjau Lapor Kerusakan Cepat (Akses dari halaman Beranda selama penugasan) --}}
<div class="modal fade" id="kruDamageModal" tabindex="-1" aria-labelledby="kruDamageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow-lg" onsubmit="submitQuickDamagePreview(event)">
            <div class="modal-header border-bottom">
                <div>
                    <div class="fw-bold" style="font-size: 11px; color: #B3261E;">#{{ $mainTask['id_pesanan'] }} • INSIDEN LAPANGAN</div>
                    <h3 class="modal-title font-display fw-semibold fs-5 text-dark" id="kruDamageModalLabel">
                        Lapor Kerusakan / Kehilangan Cepat
                    </h3>
                </div>
                <button type="button" class="btn-close kru-touch-target" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4 d-flex flex-column gap-3">
                <div>
                    <label for="quickDamageItem" class="form-label small fw-semibold text-dark">Pilih Barang Tugas</label>
                    <select id="quickDamageItem" class="form-select" style="min-height: 44px;" required>
                        @foreach ($mainTask['loading_list'] as $item)
                            <option value="{{ $item['nama_barang'] }}">{{ $item['nama_barang'] }} (#{{ $item['id_barang'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-12 col-sm-6">
                        <label for="quickDamageQty" class="form-label small fw-semibold text-dark">Jumlah</label>
                        <input id="quickDamageQty" type="number" min="1" value="1" class="form-control" style="min-height: 44px;" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="quickDamageType" class="form-label small fw-semibold text-dark">Jenis Masalah</label>
                        <select id="quickDamageType" class="form-select" style="min-height: 44px;" required>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                            <option value="Hilang / Kurang">Hilang / Kurang</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="quickDamageNote" class="form-label small fw-semibold text-dark">Keterangan Singkat</label>
                    <textarea id="quickDamageNote" rows="2" class="form-control" placeholder="Jelaskan kondisi barang di lapangan..." required></textarea>
                </div>
                <div>
                    <label for="quickDamagePhoto" class="form-label small fw-semibold text-dark">Foto Bukti (Kamera HP)</label>
                    <input id="quickDamagePhoto" type="file" accept="image/*" capture="environment" class="form-control" style="min-height: 44px;">
                </div>
            </div>
            <div class="modal-footer border-top d-flex flex-column flex-sm-row gap-2">
                <button type="button" class="kru-btn kru-btn-outline flex-fill" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="kru-btn kru-btn-danger flex-fill">
                    <span class="material-symbols-rounded" style="font-size: 18px;">send</span>
                    <span>Simulasi Kirim Laporan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const KRU_STATUS_FLOW = @json($statusFlow);
    const KRU_ARMADA_PLAT = @json($mainTask['armada']['plat_nomor']);

    const simState = {
        status: @json($mainTask['status']),
        withArmada: true,
        pendingTargetStatus: null,
        selectedPhotoDataUrl: null,
        selectedPhotoName: null,
        uploadedPhotos: [],
    };

    function renderBerandaSimulation() {
        const current = KRU_STATUS_FLOW[simState.status];
        if (!current) return;

        // 1. Update badge status di Hero Card
        const heroBadge = document.getElementById('heroStatusBadge');
        heroBadge.className = `kru-badge kru-badge-${current.badge_variant}`;
        heroBadge.innerHTML = `
            <span class="material-symbols-rounded" style="font-size: 16px;">${current.icon}</span>
            <span>${current.label}</span>
        `;

        // 2. Update tampilan Dengan / Tanpa Armada
        const btnWith = document.getElementById('btnModeWithArmada');
        const btnWithout = document.getElementById('btnModeWithoutArmada');
        const armadaChip = document.getElementById('heroArmadaChip');
        const armadaWithBox = document.getElementById('armadaWithBox');
        const armadaWithoutBox = document.getElementById('armadaWithoutBox');
        const gpsWrap = document.getElementById('gpsActionWrap');

        if (simState.withArmada) {
            btnWith.className = 'kru-btn kru-btn-primary';
            btnWithout.className = 'kru-btn kru-btn-outline';
            armadaChip.innerHTML = `<span class="material-symbols-rounded me-1" style="font-size: 14px;">local_shipping</span><span>Armada: ${KRU_ARMADA_PLAT}</span>`;
            armadaWithBox.classList.remove('d-none');
            armadaWithoutBox.classList.add('d-none');
            gpsWrap.classList.toggle('d-none', simState.status === 'Kembali');
        } else {
            btnWith.className = 'kru-btn kru-btn-outline';
            btnWithout.className = 'kru-btn kru-btn-primary';
            armadaChip.innerHTML = `<span class="material-symbols-rounded me-1" style="font-size: 14px;">directions_walk</span><span>Tanpa Penugasan Armada</span>`;
            armadaWithBox.classList.add('d-none');
            armadaWithoutBox.classList.remove('d-none');
            gpsWrap.classList.add('d-none');
        }

        // 3. Update instruksi & tombol aksi utama
        const instructionEl = document.getElementById('heroStageInstruction');
        instructionEl.textContent = simState.withArmada
            ? current.instruksi_dengan_armada
            : current.instruksi_tanpa_armada;

        const primaryWrap = document.getElementById('primaryActionWrap');
        const resetWrap = document.getElementById('resetStageWrap');
        const primaryText = document.getElementById('btnPrimaryStageText');
        const primaryIcon = document.getElementById('btnPrimaryStageIcon');

        const nextLabel = simState.withArmada
            ? current.tombol_lanjut
            : current.tombol_lanjut_tanpa_armada;

        if (current.status_berikutnya && nextLabel) {
            primaryWrap.classList.remove('d-none');
            resetWrap.classList.add('d-none');
            primaryText.textContent = nextLabel;
            primaryIcon.textContent = current.butuh_foto ? 'photo_camera' : 'arrow_forward';
        } else {
            primaryWrap.classList.add('d-none');
            resetWrap.classList.remove('d-none');
        }

        // 4. Update stepper 5 tahap
        document.getElementById('stageProgressCounter').textContent = current.urutan;
        Object.entries(KRU_STATUS_FLOW).forEach(([kode, step]) => {
            const card = document.getElementById(`stageCard-${kode}`);
            if (!card) return;
            const icon = card.querySelector('.stage-card-icon');
            const sub = card.querySelector('.stage-card-sub');

            card.classList.remove('is-active', 'is-done');
            if (kode === simState.status) {
                card.classList.add('is-active');
                icon.textContent = 'check_circle';
                icon.style.color = '#0B57D0';
                sub.textContent = 'Status saat ini';
            } else if (step.urutan < current.urutan) {
                card.classList.add('is-done');
                icon.textContent = 'task_alt';
                icon.style.color = '#137333';
                sub.textContent = 'Selesai';
            } else {
                icon.textContent = 'radio_button_unchecked';
                icon.style.color = '#747775';
                sub.textContent = step.label_pendek;
            }
        });
    }

    function setArmadaMode(withArmada) {
        simState.withArmada = withArmada;
        renderBerandaSimulation();
        window.showKruToast(
            withArmada
                ? `Simulasi: Tugas dengan armada (${KRU_ARMADA_PLAT}).`
                : 'Simulasi: Tugas tanpa penugasan armada (id_armada null).',
            withArmada ? 'local_shipping' : 'directions_walk'
        );
    }

    function setTaskStatus(newStatus) {
        if (!KRU_STATUS_FLOW[newStatus]) return;
        simState.status = newStatus;
        renderBerandaSimulation();
        window.showKruToast(`Status tugas diubah ke: ${KRU_STATUS_FLOW[newStatus].label}`, 'check_circle');
    }

    function handlePrimaryStageAction() {
        const current = KRU_STATUS_FLOW[simState.status];
        if (!current || !current.status_berikutnya) return;

        if (current.butuh_foto) {
            openPhotoModal(current.judul_modal_foto, current.status_berikutnya);
            return;
        }

        setTaskStatus(current.status_berikutnya);
    }

    function simulateSendGps() {
        if (!simState.withArmada) return;
        const now = new Date();
        const jam = now.toTimeString().slice(0, 5);
        document.getElementById('armadaLastPos').textContent = `Koordinat GPS terkirim pukul ${jam} WIB (Simulasi)`;
        window.showKruToast(`Posisi GPS armada ${KRU_ARMADA_PLAT} berhasil dikirim.`, 'near_me');
    }

    function openPhotoModal(title, targetStatus) {
        simState.pendingTargetStatus = targetStatus;
        simState.selectedPhotoDataUrl = null;
        simState.selectedPhotoName = null;

        document.getElementById('kruPhotoModalLabel').textContent = title || 'Unggah Foto Bukti Lapangan';
        document.getElementById('kruPhotoInput').value = '';
        document.getElementById('photoPreviewWrap').classList.add('d-none');

        const modalEl = document.getElementById('kruPhotoModal');
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }

    function previewSelectedPhoto(input) {
        const file = input.files && input.files[0];
        if (!file) return;

        simState.selectedPhotoName = file.name;
        const reader = new FileReader();
        reader.onload = (e) => {
            simState.selectedPhotoDataUrl = e.target.result;
            document.getElementById('photoPreviewImg').src = e.target.result;
            document.getElementById('photoPreviewName').textContent = file.name;
            document.getElementById('photoPreviewWrap').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }

    function confirmPhotoUpload() {
        const target = simState.pendingTargetStatus;
        const stageLabel = target && KRU_STATUS_FLOW[target]
            ? KRU_STATUS_FLOW[target].label
            : KRU_STATUS_FLOW[simState.status].label;

        const photoLabel = simState.selectedPhotoName || `Dokumentasi_${stageLabel.replace(/\s+/g, '_')}.jpg`;
        const waktu = new Date().toTimeString().slice(0, 5);

        simState.uploadedPhotos.unshift({
            tahap: stageLabel,
            nama: photoLabel,
            waktu: `${waktu} WIB`,
            src: simState.selectedPhotoDataUrl,
        });

        renderUploadedPhotos();

        const modalEl = document.getElementById('kruPhotoModal');
        bootstrap.Modal.getOrCreateInstance(modalEl).hide();

        if (target) {
            setTaskStatus(target);
        } else {
            window.showKruToast('Foto dokumentasi lapangan berhasil ditambahkan (simulasi UI).', 'photo_camera');
        }
    }

    function renderUploadedPhotos() {
        const container = document.getElementById('uploadedPhotosContainer');
        if (!container) return;

        if (simState.uploadedPhotos.length === 0) return;

        container.innerHTML = simState.uploadedPhotos.map((item) => `
            <div class="d-flex align-items-center gap-3 p-2 rounded-3 border bg-light bg-opacity-50">
                ${item.src
                    ? `<img src="${item.src}" alt="${item.nama}" class="rounded-2 border flex-shrink-0" style="width: 48px; height: 48px; object-fit: cover;">`
                    : `<div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background-color: #D3E3FD; color: #0B57D0;"><span class="material-symbols-rounded">image</span></div>`
                }
                <div class="min-w-0 flex-grow-1">
                    <div class="fw-semibold small text-dark text-truncate">${item.nama}</div>
                    <div class="text-secondary" style="font-size: 12px;">Tahap ${item.tahap} • ${item.waktu}</div>
                </div>
                <span class="badge rounded-pill" style="background-color: #E6F4EA; color: #137333;">Terunggah</span>
            </div>
        `).join('');
    }

    function updateLoadingChecklistCounter() {
        const checks = document.querySelectorAll('.loading-item-check');
        const checkedCount = Array.from(checks).filter((c) => c.checked).length;
        const badge = document.getElementById('loadingCheckCounter');
        if (badge) {
            badge.textContent = `${checkedCount} / ${checks.length} Tercek`;
        }
    }

    window.openDamagePreview = function () {
        const modalEl = document.getElementById('kruDamageModal');
        if (modalEl) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    };

    function submitQuickDamagePreview(event) {
        event.preventDefault();
        const item = document.getElementById('quickDamageItem').value;
        const qty = document.getElementById('quickDamageQty').value;
        const type = document.getElementById('quickDamageType').value;

        bootstrap.Modal.getOrCreateInstance(document.getElementById('kruDamageModal')).hide();
        event.target.reset();
        window.showKruToast(`Simulasi laporan kerusakan: ${item} (${qty} unit, ${type}) dicatat.`, 'report_problem');
    }

    document.addEventListener('DOMContentLoaded', renderBerandaSimulation);
</script>
@endpush
