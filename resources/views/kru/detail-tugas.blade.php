@extends('layouts.kru')

@section('title', 'Detail Tugas & Aksi Lapangan — CV Darul Field Crew Portal')

@php
    $armadaBackup = $task['armada'] ?? [
        'id_armada' => 'ARM-SIM',
        'plat_nomor' => 'B 1234 CD',
        'jenis_kendaraan' => 'Truk Engkel Box',
        'kapasitas' => '4 Ton',
        'driver' => 'Rizky Maulana',
        'posisi_terakhir' => 'Hub Padalarang (Simulasi Armada)',
        'latitude' => -6.8427,
        'longitude' => 107.4754,
        'riwayat_lokasi' => [
            [
                'waktu' => '06:30 WIB',
                'latitude' => '-6.84270',
                'longitude' => '107.47540',
                'lokasi' => 'Gudang 1 Padalarang (Simulasi)',
            ],
        ],
    ];
    $currentStatusInfo = $statusFlow[$task['status']] ?? $statusFlow['Dijadwalkan'];
@endphp

@section('content')
<div class="d-flex flex-column gap-4">

    {{-- Bar Navigasi Atas Halaman Detail & Pemilih Tugas Cepat --}}
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('kru.jadwal') }}" class="kru-btn kru-btn-outline">
                <span class="material-symbols-rounded" style="font-size: 18px;">arrow_back</span>
                <span>Kembali ke Jadwal</span>
            </a>
            <a href="{{ route('kru.beranda') }}" class="kru-btn kru-btn-outline">
                <span class="material-symbols-rounded" style="font-size: 18px;">home</span>
                <span>Beranda</span>
            </a>
        </div>

        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-2">
            <label for="taskSwitcherSelect" class="small fw-semibold text-secondary mb-0 flex-shrink-0">
                Ganti Tugas:
            </label>
            <select id="taskSwitcherSelect"
                    class="form-select"
                    style="min-height: 44px; min-width: 240px;"
                    onchange="if (this.value) window.location.href = this.value;">
                @foreach ($schedules as $sch)
                    <option value="{{ route('kru.tugas.detail', ['id' => $sch['id_jadwal']]) }}"
                            @selected($sch['id_jadwal'] === $task['id_jadwal'])>
                        #{{ $sch['id_pesanan'] }} — {{ $sch['judul_acara'] }}
                        ({{ $sch['memiliki_armada'] ? 'Armada' : 'Tanpa Armada' }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Panel Kontrol Simulasi Mode Armada --}}
    <section class="kru-card p-3 p-sm-4" aria-label="Simulasi Uji Penugasan Armada">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="material-symbols-rounded" style="font-size: 18px; color: #0B57D0;">tune</span>
                    <h2 class="font-display fw-semibold small text-uppercase mb-0" style="letter-spacing: 0.04em; color: #0B57D0;">
                        Simulasi Mode Penugasan Armada (UI)
                    </h2>
                </div>
                <p class="text-secondary mb-0" style="font-size: 12px;">
                    Uji perbedaan alur konfirmasi &amp; pengiriman lokasi saat tugas memiliki armada vs tanpa armada.
                </p>
            </div>
            <div class="d-flex flex-column flex-sm-row gap-2">
                <button type="button"
                        id="btnDetailWithArmada"
                        class="kru-btn {{ $task['memiliki_armada'] ? 'kru-btn-primary' : 'kru-btn-outline' }}"
                        onclick="setDetailArmadaMode(true)">
                    <span class="material-symbols-rounded" style="font-size: 18px;">local_shipping</span>
                    <span>Dengan Armada ({{ $armadaBackup['plat_nomor'] }})</span>
                </button>
                <button type="button"
                        id="btnDetailWithoutArmada"
                        class="kru-btn {{ !$task['memiliki_armada'] ? 'kru-btn-primary' : 'kru-btn-outline' }}"
                        onclick="setDetailArmadaMode(false)">
                    <span class="material-symbols-rounded" style="font-size: 18px;">directions_walk</span>
                    <span>Tanpa Armada</span>
                </button>
            </div>
        </div>
    </section>

    {{-- Hero Card Detail Tugas & Jadwal --}}
    <section class="kru-hero-card p-4 p-md-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge rounded-pill text-uppercase fw-bold px-3 py-2"
                      style="background-color: rgba(255,255,255,0.16); color: #FFFFFF; letter-spacing: 0.05em;">
                    #{{ $task['id_pesanan'] }} • {{ $task['id_penugasan'] }}
                </span>
                <span class="badge rounded-pill px-3 py-2" style="background-color: rgba(255,255,255,0.14); color: #FFFFFF;">
                    {{ $task['jenis_aktivitas'] }}
                </span>
                <span id="detailHeroArmadaChip" class="badge rounded-pill px-3 py-2" style="background-color: rgba(255,255,255,0.14); color: #D3E3FD;">
                    <span class="material-symbols-rounded me-1" style="font-size: 14px;">
                        {{ $task['memiliki_armada'] ? 'local_shipping' : 'directions_walk' }}
                    </span>
                    <span>{{ $task['memiliki_armada'] ? 'Armada: ' . $armadaBackup['plat_nomor'] : 'Tanpa Penugasan Armada' }}</span>
                </span>
            </div>

            <x-kru.status-badge id="detailHeroStatusBadge" :status="$task['status']" :statusFlow="$statusFlow" />
        </div>

        <h1 class="font-display fw-bold h3 mb-2">
            {{ $task['judul_acara'] }}
        </h1>
        <p class="kru-hero-subtitle small mb-3">
            Mitra: <strong class="text-white">{{ $task['klien_wo'] }}</strong> •
            {{ $task['lokasi_acara'] }}
        </p>

        <div class="d-flex flex-column flex-md-row flex-wrap gap-2 gap-md-4 kru-hero-subtitle small mb-4">
            <span class="d-inline-flex align-items-center gap-1">
                <span class="material-symbols-rounded" style="font-size: 17px;">schedule</span>
                <span>{{ $task['tanggal_label'] }} • {{ $task['jam_tugas'] }}</span>
            </span>
            <span class="d-inline-flex align-items-center gap-1">
                <span class="material-symbols-rounded" style="font-size: 17px;">groups</span>
                <span>{{ $task['tim_kru'] }}</span>
            </span>
            <span class="d-inline-flex align-items-center gap-1">
                <span class="material-symbols-rounded" style="font-size: 17px;">engineering</span>
                <span>Peran: {{ $task['peran_kru'] }}</span>
            </span>
        </div>

        {{-- 3 Jadwal Operasional (PRD tabel jadwal) --}}
        <div class="row g-2 mb-3">
            <div class="col-12 col-sm-4">
                <div class="p-3 rounded-4" style="background-color: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">
                    <div class="kru-hero-subtitle" style="font-size: 11px;">Jadwal Loading</div>
                    <div class="fw-semibold small text-white mt-1">{{ $task['tgl_loading'] }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="p-3 rounded-4" style="background-color: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">
                    <div class="kru-hero-subtitle" style="font-size: 11px;">Jadwal Pemasangan</div>
                    <div class="fw-semibold small text-white mt-1">{{ $task['tgl_pemasangan'] }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="p-3 rounded-4" style="background-color: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">
                    <div class="kru-hero-subtitle" style="font-size: 11px;">Jadwal Pembongkaran</div>
                    <div class="fw-semibold small text-white mt-1">{{ $task['tgl_bongkar'] }}</div>
                </div>
            </div>
        </div>

        {{-- Instruksi Singkat Tahap Aktif --}}
        <div class="p-3 rounded-4" style="background-color: rgba(4, 30, 73, 0.48); border: 1px solid rgba(211, 227, 253, 0.28);">
            <div class="d-flex align-items-start gap-2">
                <span class="material-symbols-rounded" style="font-size: 20px; color: #C2E7FF;">assistant_direction</span>
                <div>
                    <div class="fw-semibold" style="font-size: 12px; color: #C2E7FF;">Instruksi Langkah Saat Ini:</div>
                    <div id="detailHeroInstruction" class="small text-white mt-1">
                        {{ $task['memiliki_armada'] ? $currentStatusInfo['instruksi_dengan_armada'] : $currentStatusInfo['instruksi_tanpa_armada'] }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stepper 5 Tahap Status PRD (Komponen Reusable) --}}
    <x-kru.status-stepper
        :statusFlow="$statusFlow"
        :currentStatus="$task['status']"
        onSelectFn="setDetailStatus"
        idPrefix="detailStageCard"
        counterId="detailStageCounter"
        title="Alur Status Lapangan (#{{ $task['id_pesanan'] }})"
        subtitle="Klik tahap mana saja untuk menyimulasikan perpindahan status atau gunakan panel aksi di bawah."
    />

    {{-- Grid Utama: Kiri (Aksi Lapangan + Loading List) | Kanan (Armada GPS + Dokumentasi Foto) --}}
    <div class="row g-3">

        {{-- KOLOM KIRI: Panel Aksi Lapangan & Loading List --}}
        <div class="col-12 col-lg-7 d-flex flex-column gap-3">

            {{-- Panel Aksi Lapangan Kontekstual --}}
            <section class="kru-card p-3 p-sm-4" aria-label="Panel Aksi Lapangan">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                            Aksi Konfirmasi Lapangan
                        </h2>
                        <p class="text-secondary mb-0" style="font-size: 12px;">
                            Tombol berukuran minimal 44 × 44 px untuk kemudahan penggunaan di smartphone.
                        </p>
                    </div>
                    <span id="actionPanelStagePill" class="badge rounded-pill px-3 py-2" style="background-color: #EDF2FA; color: #0B57D0;">
                        Tahap {{ $currentStatusInfo['urutan'] }} / 5
                    </span>
                </div>

                {{-- Blok Aksi 1: Dijadwalkan -> Konfirmasi Berangkat --}}
                <div id="actionStage-Dijadwalkan" class="stage-action-pane d-flex flex-column gap-3">
                    <div class="p-3 rounded-4 border bg-light bg-opacity-50">
                        <div class="fw-semibold small text-dark mb-2">Checklist Persiapan Sebelum Berangkat</div>
                        <div class="d-flex flex-column gap-2">
                            <label class="d-flex align-items-center gap-3 p-2 rounded-3 bg-white border" style="min-height: 46px; cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-0 flex-shrink-0" style="width: 22px; height: 22px;" checked>
                                <span class="small text-dark">Seluruh barang pada loading list sudah dicek &amp; lengkap</span>
                            </label>
                            <label class="d-flex align-items-center gap-3 p-2 rounded-3 bg-white border" style="min-height: 46px; cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-0 flex-shrink-0" style="width: 22px; height: 22px;" checked>
                                <span class="small text-dark">Kondisi fisik perlengkapan bersih &amp; siap pasang</span>
                            </label>
                            <label id="qcSuratJalanRow" class="d-flex align-items-center gap-3 p-2 rounded-3 bg-white border {{ $task['memiliki_armada'] ? '' : 'd-none' }}" style="min-height: 46px; cursor: pointer;">
                                <input type="checkbox" class="form-check-input mt-0 flex-shrink-0" style="width: 22px; height: 22px;">
                                <span class="small text-dark">Surat jalan &amp; penugasan armada sudah diterima supir</span>
                            </label>
                        </div>
                    </div>

                    <button type="button"
                            id="btnConfirmDepart"
                            class="kru-btn kru-btn-primary w-100"
                            style="min-height: 48px;"
                            onclick="setDetailStatus('Dalam_Pengiriman')">
                        <span class="material-symbols-rounded" style="font-size: 20px;">local_shipping</span>
                        <span id="btnConfirmDepartText">
                            {{ $task['memiliki_armada'] ? 'Konfirmasi Barang Berangkat' : 'Konfirmasi Mulai Tugas' }}
                        </span>
                    </button>
                </div>

                {{-- Blok Aksi 2: Dalam_Pengiriman -> Kirim Lokasi / Unggah Foto & Konfirmasi Pasang --}}
                <div id="actionStage-Dalam_Pengiriman" class="stage-action-pane d-none flex-column gap-3">
                    <div id="inlineGpsPrompt" class="{{ $task['memiliki_armada'] ? '' : 'd-none' }}">
                        <button type="button"
                                class="kru-btn kru-btn-outline w-100"
                                style="min-height: 48px;"
                                onclick="sendDetailGpsPosition()">
                            <span class="material-symbols-rounded" style="font-size: 20px;">near_me</span>
                            <span>Kirim Lokasi Armada Sekarang</span>
                        </button>
                    </div>

                    <div class="kru-upload-zone">
                        <span class="material-symbols-rounded mb-1" style="font-size: 32px; color: #0B57D0;">add_a_photo</span>
                        <label for="installPhotoInput" class="d-block fw-semibold small text-dark mb-1">
                            Foto Bukti Pemasangan di Venue (Kamera HP / Galeri)
                        </label>
                        <p class="text-secondary mb-2" style="font-size: 12px;">
                            Unggah foto hasil pemasangan sebelum menekan konfirmasi <code>Dipasang</code>.
                        </p>
                        <input id="installPhotoInput"
                               type="file"
                               accept="image/*"
                               capture="environment"
                               class="form-control"
                               style="min-height: 44px;"
                               onchange="handleInlinePhotoPreview(this, 'install')">

                        <div id="installPhotoPreviewBox" class="d-none mt-3 text-center">
                            <img id="installPhotoPreviewImg" src="" alt="Preview foto pemasangan" class="img-fluid rounded-3 border" style="max-height: 180px; object-fit: cover;">
                            <div id="installPhotoPreviewName" class="small text-secondary mt-1"></div>
                        </div>
                    </div>

                    <button type="button"
                            class="kru-btn kru-btn-primary w-100"
                            style="min-height: 48px;"
                            onclick="confirmInstallStage()">
                        <span class="material-symbols-rounded" style="font-size: 20px;">check_circle</span>
                        <span>Konfirmasi Tiba &amp; Dipasang (+ Foto)</span>
                    </button>
                </div>

                {{-- Blok Aksi 3: Dipasang -> Mulai Pembongkaran --}}
                <div id="actionStage-Dipasang" class="stage-action-pane d-none flex-column gap-3">
                    <div class="p-3 rounded-4 border" style="background-color: #D3E3FD; border-color: #0B57D0 !important;">
                        <div class="fw-semibold small" style="color: #041E49;">Perlengkapan Terpasang di Venue</div>
                        <div class="small text-dark mt-1">
                            Semua perlengkapan telah terpasang. Setelah acara selesai, mulai tahap pembongkaran melalui tombol di bawah.
                        </div>
                    </div>

                    <button type="button"
                            class="kru-btn kru-btn-primary w-100"
                            style="min-height: 48px;"
                            onclick="setDetailStatus('Dalam_Pembongkaran')">
                        <span class="material-symbols-rounded" style="font-size: 20px;">construction</span>
                        <span>Mulai Pembongkaran</span>
                    </button>
                </div>

                {{-- Blok Aksi 4: Dalam_Pembongkaran -> Unggah Foto Bongkar & Konfirmasi Kembali --}}
                <div id="actionStage-Dalam_Pembongkaran" class="stage-action-pane d-none flex-column gap-3">
                    <div class="kru-upload-zone">
                        <span class="material-symbols-rounded mb-1" style="font-size: 32px; color: #B3261E;">photo_camera</span>
                        <label for="teardownPhotoInput" class="d-block fw-semibold small text-dark mb-1">
                            Foto Hasil Pembongkaran &amp; Pemuatan Kembali (Kamera HP)
                        </label>
                        <p class="text-secondary mb-2" style="font-size: 12px;">
                            Pastikan semua barang sudah dihitung ulang sebelum konfirmasi kembali ke gudang.
                        </p>
                        <input id="teardownPhotoInput"
                               type="file"
                               accept="image/*"
                               capture="environment"
                               class="form-control"
                               style="min-height: 44px;"
                               onchange="handleInlinePhotoPreview(this, 'teardown')">

                        <div id="teardownPhotoPreviewBox" class="d-none mt-3 text-center">
                            <img id="teardownPhotoPreviewImg" src="" alt="Preview foto pembongkaran" class="img-fluid rounded-3 border" style="max-height: 180px; object-fit: cover;">
                            <div id="teardownPhotoPreviewName" class="small text-secondary mt-1"></div>
                        </div>
                    </div>

                    <button type="button"
                            class="kru-btn kru-btn-primary w-100"
                            style="min-height: 48px;"
                            onclick="confirmTeardownStage()">
                        <span class="material-symbols-rounded" style="font-size: 20px;">inventory_2</span>
                        <span id="btnConfirmReturnText">
                            {{ $task['memiliki_armada'] ? 'Konfirmasi Barang Kembali ke Gudang (+ Foto)' : 'Konfirmasi Barang Kembali (+ Foto)' }}
                        </span>
                    </button>
                </div>

                {{-- Blok Aksi 5: Kembali -> Selesai Tugas Lapangan --}}
                <div id="actionStage-Kembali" class="stage-action-pane d-none flex-column gap-3">
                    <div class="p-3 rounded-4 border" style="background-color: #E6F4EA; border-color: rgba(19, 115, 51, 0.35) !important;">
                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-rounded" style="font-size: 22px; color: #137333;">verified</span>
                            <div>
                                <div class="fw-semibold small" style="color: #137333;">Barang Sudah Kembali ke Gudang</div>
                                <div class="small text-dark mt-1">
                                    Tugas lapangan telah selesai. Admin Gudang akan melakukan pemeriksaan QC akhir sebelum status pesanan menjadi <strong>Selesai</strong>.
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button"
                            class="kru-btn kru-btn-outline w-100"
                            style="min-height: 48px;"
                            onclick="setDetailStatus('Dijadwalkan')">
                        <span class="material-symbols-rounded" style="font-size: 20px;">replay</span>
                        <span>Ulangi Simulasi dari Dijadwalkan</span>
                    </button>
                </div>

                {{-- Tombol Lapor Kerusakan: Selalu Tersedia Kapan Saja Selama Penugasan (PRD Baris 200) --}}
                <div class="mt-3 pt-3 border-top">
                    <button type="button"
                            class="kru-btn kru-btn-danger w-100"
                            style="min-height: 48px;"
                            onclick="openDamagePreview()">
                        <span class="material-symbols-rounded" style="font-size: 20px;">report_problem</span>
                        <span>Lapor Kerusakan / Kehilangan Barang</span>
                    </button>
                </div>
            </section>

            {{-- Panel Loading List Tugas Ini --}}
            <section class="kru-card p-3 p-sm-4" aria-label="Loading List Barang">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                            Loading List Perlengkapan (#{{ $task['id_pesanan'] }})
                        </h2>
                        <p class="text-secondary mb-0" style="font-size: 12px;">
                            Daftar barang khusus penugasan ini untuk dikonfirmasi saat keluar &amp; kembali.
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span id="detailLoadingCounter" class="badge rounded-pill px-3 py-2" style="background-color: #EDF2FA; color: #0B57D0;">
                            0 / {{ count($task['loading_list']) }} Tercek
                        </span>
                    </div>
                </div>

                <div class="d-flex flex-column gap-2 mb-3">
                    @foreach ($task['loading_list'] as $idx => $item)
                        <label class="kru-loading-row d-flex align-items-start gap-3 kru-searchable-task"
                               data-search-text="{{ strtolower($item['nama_barang'] . ' ' . $item['id_barang'] . ' ' . $item['gudang']) }}">
                            <input type="checkbox"
                                   class="form-check-input mt-1 flex-shrink-0 detail-loading-check"
                                   style="width: 22px; height: 22px;"
                                   onchange="toggleLoadingRowStyle(this)">
                            <span class="flex-grow-1 min-w-0">
                                <span class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <span class="fw-semibold small text-dark">{{ $item['nama_barang'] }}</span>
                                    <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-semibold">
                                        {{ $item['jumlah'] }} {{ $item['satuan'] }}
                                    </span>
                                </span>
                                <span class="d-block text-secondary mt-1" style="font-size: 12px;">
                                    #{{ $item['id_barang'] }} • {{ $item['gudang'] }}
                                </span>
                                <span class="d-block text-muted mt-1" style="font-size: 11px;">
                                    QC Gudang: {{ $item['catatan_qc'] }}
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button type="button" class="kru-btn kru-btn-outline flex-fill" onclick="checkAllLoadingItems(true)">
                        <span class="material-symbols-rounded" style="font-size: 18px;">done_all</span>
                        <span>Tandai Semua Lengkap</span>
                    </button>
                    <button type="button" class="kru-btn kru-btn-outline flex-fill" onclick="checkAllLoadingItems(false)">
                        <span class="material-symbols-rounded" style="font-size: 18px;">deselect</span>
                        <span>Reset Checklist</span>
                    </button>
                </div>

                @if (!empty($task['catatan_manajer']))
                    <div class="mt-3 p-3 rounded-4 border" style="background-color: #FEF7E0; border-color: #F6D88C !important;">
                        <div class="fw-semibold small" style="color: #8A4B00;">Catatan Manajer Operasional</div>
                        <div class="small text-dark mt-1">{{ $task['catatan_manajer'] }}</div>
                    </div>
                @endif
            </section>
        </div>

        {{-- KOLOM KANAN: Armada & Kirim Lokasi GPS + Dokumentasi Foto --}}
        <div class="col-12 col-lg-5 d-flex flex-column gap-3">

            {{-- Panel Armada & Kirim Lokasi GPS (PRD: Armada dan peta GPS -> K kirim posisi) --}}
            <section class="kru-card p-3 p-sm-4" aria-label="Armada dan Lokasi GPS">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                            Armada &amp; Kirim Lokasi
                        </h2>
                        <p class="text-secondary mb-0" style="font-size: 12px;">
                            Pembaruan posisi armada menuju lokasi acara.
                        </p>
                    </div>
                    <span id="gpsPanelBadge" class="badge rounded-pill px-3 py-2" style="background-color: #E0F2F1; color: #006A6A;">
                        {{ $task['memiliki_armada'] ? 'Armada Aktif' : 'Tanpa Armada' }}
                    </span>
                </div>

                {{-- Konten Ketika Dengan Armada --}}
                <div id="detailArmadaActivePanel" class="{{ $task['memiliki_armada'] ? '' : 'd-none' }}">
                    <div class="p-3 rounded-4 border mb-3" style="background-color: #F8FAFD;">
                        <div class="d-flex align-items-start gap-2 mb-2">
                            <span class="material-symbols-rounded mt-1" style="font-size: 22px; color: #0B57D0;">local_shipping</span>
                            <div class="min-w-0">
                                <div class="fw-bold small text-dark">
                                    {{ $armadaBackup['plat_nomor'] }} • {{ $armadaBackup['jenis_kendaraan'] }}
                                </div>
                                <div class="text-secondary" style="font-size: 12px;">
                                    Kapasitas {{ $armadaBackup['kapasitas'] }} • Supir: {{ $armadaBackup['driver'] }}
                                </div>
                            </div>
                        </div>
                        <div class="pt-2 border-top d-flex flex-column gap-1" style="font-size: 12px;">
                            <div class="text-secondary">
                                Posisi Terakhir: <strong id="detailArmadaLastPos" class="text-dark">{{ $armadaBackup['posisi_terakhir'] }}</strong>
                            </div>
                            <div class="text-secondary">
                                Koordinat: <code id="detailArmadaCoords">{{ number_format($armadaBackup['latitude'] ?? -6.8427, 5) }}, {{ number_format($armadaBackup['longitude'] ?? 107.4754, 5) }}</code>
                            </div>
                        </div>
                    </div>

                    <button type="button"
                            id="btnDetailSendGps"
                            class="kru-btn kru-btn-primary w-100 mb-2"
                            style="min-height: 48px;"
                            onclick="sendDetailGpsPosition()">
                        <span class="material-symbols-rounded" style="font-size: 20px;">my_location</span>
                        <span>Kirim Lokasi Armada Sekarang</span>
                    </button>

                    <a href="{{ route('kru.gps', ['id' => $task['id_jadwal']]) }}"
                       class="kru-btn kru-btn-outline w-100 mb-3">
                        <span class="material-symbols-rounded" style="font-size: 19px;">map</span>
                        <span>Buka Peta &amp; Rute Live</span>
                    </a>

                    <div class="fw-semibold small text-dark mb-2">Riwayat Pengiriman Posisi</div>
                    <div id="gpsHistoryList" class="d-flex flex-column gap-2"></div>
                </div>

                {{-- Konten Ketika Tanpa Armada --}}
                <div id="detailArmadaEmptyPanel" class="{{ !$task['memiliki_armada'] ? '' : 'd-none' }}">
                    <div class="p-3 rounded-4 border" style="background-color: #FEF7E0; border-color: #F6D88C !important;">
                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-rounded mt-1" style="font-size: 22px; color: #8A4B00;">directions_walk</span>
                            <div>
                                <div class="fw-semibold small" style="color: #8A4B00;">
                                    Tanpa Penugasan Armada Perusahaan
                                </div>
                                <p class="small text-dark mb-0 mt-1">
                                    Kolom <code>id_armada</code> pada penugasan ini kosong (<code>null</code>). Pengiriman koordinat GPS armada dinonaktifkan dan kru dapat langsung memproses status lapangan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Panel Galeri Dokumentasi Foto Lapangan --}}
            <section class="kru-card p-3 p-sm-4" aria-label="Galeri Dokumentasi Foto">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                        Dokumentasi Foto Lapangan
                    </h2>
                    <span id="detailPhotoCountBadge" class="badge rounded-pill" style="background-color: #EDF2FA; color: #0B57D0;">
                        {{ count($task['dokumentasi_awal'] ?? []) }} foto
                    </span>
                </div>
                <p class="text-secondary small mb-3">
                    Rekaman foto bukti pemasangan (<code>Dipasang</code>) &amp; pembongkaran (<code>Kembali</code>).
                </p>

                <div id="detailPhotoGallery" class="d-flex flex-column gap-2 mb-3"></div>

                <button type="button"
                        class="kru-btn kru-btn-outline w-100"
                        onclick="openExtraPhotoModal()">
                    <span class="material-symbols-rounded" style="font-size: 20px;">add_a_photo</span>
                    <span>Tambah Foto Dokumentasi (Kamera HP)</span>
                </button>
            </section>

        </div>
    </div>

</div>

{{-- Modal Tambah Foto Dokumentasi Tambahan --}}
<div class="modal fade" id="detailPhotoModal" tabindex="-1" aria-labelledby="detailPhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <div>
                    <div class="text-primary fw-bold" style="font-size: 11px;">#{{ $task['id_pesanan'] }} • DOKUMENTASI LAPANGAN</div>
                    <h3 class="modal-title font-display fw-semibold fs-5 text-dark" id="detailPhotoModalLabel">
                        Tambah Foto Dokumentasi
                    </h3>
                </div>
                <button type="button" class="btn-close kru-touch-target" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="kru-upload-zone mb-3">
                    <span class="material-symbols-rounded mb-2" style="font-size: 36px; color: #0B57D0;">photo_camera</span>
                    <label for="extraPhotoInput" class="d-block fw-semibold small text-dark mb-2">
                        Pilih atau Ambil Foto dari Kamera HP
                    </label>
                    <input id="extraPhotoInput"
                           type="file"
                           accept="image/*"
                           capture="environment"
                           class="form-control"
                           style="min-height: 44px;"
                           onchange="handleInlinePhotoPreview(this, 'extra')">
                </div>
                <div id="extraPhotoPreviewBox" class="d-none text-center">
                    <img id="extraPhotoPreviewImg" src="" alt="Preview foto tambahan" class="img-fluid rounded-3 border" style="max-height: 200px; object-fit: cover;">
                    <div id="extraPhotoPreviewName" class="small text-secondary mt-2"></div>
                </div>
            </div>
            <div class="modal-footer border-top d-flex flex-column flex-sm-row gap-2">
                <button type="button" class="kru-btn kru-btn-outline flex-fill" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="kru-btn kru-btn-primary flex-fill" onclick="saveExtraPhoto()">
                    <span class="material-symbols-rounded" style="font-size: 18px;">cloud_upload</span>
                    <span>Simpan Foto</span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Lapor Kerusakan / Kehilangan Cepat --}}
<div class="modal fade" id="kruDamageModal" tabindex="-1" aria-labelledby="kruDamageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow-lg" onsubmit="submitDetailDamagePreview(event)">
            <div class="modal-header border-bottom">
                <div>
                    <div class="fw-bold" style="font-size: 11px; color: #B3261E;">#{{ $task['id_pesanan'] }} • LAPORAN INSIDEN</div>
                    <h3 class="modal-title font-display fw-semibold fs-5 text-dark" id="kruDamageModalLabel">
                        Lapor Kerusakan / Kehilangan
                    </h3>
                </div>
                <button type="button" class="btn-close kru-touch-target" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4 d-flex flex-column gap-3">
                <div>
                    <label for="detailDamageItem" class="form-label small fw-semibold text-dark">Pilih Barang Tugas</label>
                    <select id="detailDamageItem" class="form-select" style="min-height: 44px;" required>
                        @foreach ($task['loading_list'] as $item)
                            <option value="{{ $item['nama_barang'] }}">{{ $item['nama_barang'] }} (#{{ $item['id_barang'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-12 col-sm-6">
                        <label for="detailDamageQty" class="form-label small fw-semibold text-dark">Jumlah</label>
                        <input id="detailDamageQty" type="number" min="1" value="1" class="form-control" style="min-height: 44px;" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="detailDamageType" class="form-label small fw-semibold text-dark">Kategori Masalah</label>
                        <select id="detailDamageType" class="form-select" style="min-height: 44px;" required>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                            <option value="Hilang / Kurang">Hilang / Kurang</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="detailDamageNote" class="form-label small fw-semibold text-dark">Keterangan Kejadian</label>
                    <textarea id="detailDamageNote" rows="2" class="form-control" placeholder="Jelaskan kondisi aktual barang..." required></textarea>
                </div>
                <div>
                    <label for="detailDamagePhoto" class="form-label small fw-semibold text-dark">Foto Bukti (Kamera HP)</label>
                    <input id="detailDamagePhoto" type="file" accept="image/*" capture="environment" class="form-control" style="min-height: 44px;">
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
    const INITIAL_TASK = @json($task);
    const ARMADA_BACKUP = @json($armadaBackup);

    const detailState = {
        status: INITIAL_TASK.status,
        withArmada: !!INITIAL_TASK.memiliki_armada,
        lat: Number(ARMADA_BACKUP.latitude ?? -6.8427),
        lng: Number(ARMADA_BACKUP.longitude ?? 107.4754),
        gpsLogs: [...(ARMADA_BACKUP.riwayat_lokasi || [])],
        photos: [...(INITIAL_TASK.dokumentasi_awal || [])],
        pendingPhotos: {
            install: null,
            teardown: null,
            extra: null,
        },
    };

    function renderDetailTask() {
        const current = KRU_STATUS_FLOW[detailState.status];
        if (!current) return;

        // 1. Update status badge & counter
        const heroBadge = document.getElementById('detailHeroStatusBadge');
        heroBadge.className = `kru-badge kru-badge-${current.badge_variant}`;
        heroBadge.innerHTML = `
            <span class="material-symbols-rounded" style="font-size: 16px;">${current.icon}</span>
            <span>${current.label}</span>
        `;

        document.getElementById('actionPanelStagePill').textContent = `Tahap ${current.urutan} / 5`;
        document.getElementById('detailStageCounter').textContent = current.urutan;

        // 2. Update stepper 5 tahap
        Object.entries(KRU_STATUS_FLOW).forEach(([kode, step]) => {
            const card = document.getElementById(`detailStageCard-${kode}`);
            if (!card) return;
            const icon = card.querySelector('.stage-card-icon');
            const sub = card.querySelector('.stage-card-sub');

            card.classList.remove('is-active', 'is-done');
            if (kode === detailState.status) {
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

        // 3. Update mode armada UI
        document.getElementById('btnDetailWithArmada').className =
            detailState.withArmada ? 'kru-btn kru-btn-primary' : 'kru-btn kru-btn-outline';
        document.getElementById('btnDetailWithoutArmada').className =
            !detailState.withArmada ? 'kru-btn kru-btn-primary' : 'kru-btn kru-btn-outline';

        const armadaChip = document.getElementById('detailHeroArmadaChip');
        armadaChip.innerHTML = detailState.withArmada
            ? `<span class="material-symbols-rounded me-1" style="font-size: 14px;">local_shipping</span><span>Armada: ${ARMADA_BACKUP.plat_nomor}</span>`
            : `<span class="material-symbols-rounded me-1" style="font-size: 14px;">directions_walk</span><span>Tanpa Penugasan Armada</span>`;

        document.getElementById('gpsPanelBadge').textContent = detailState.withArmada ? 'Armada Aktif' : 'Tanpa Armada';
        document.getElementById('detailArmadaActivePanel').classList.toggle('d-none', !detailState.withArmada);
        document.getElementById('detailArmadaEmptyPanel').classList.toggle('d-none', detailState.withArmada);
        document.getElementById('qcSuratJalanRow').classList.toggle('d-none', !detailState.withArmada);
        document.getElementById('inlineGpsPrompt').classList.toggle('d-none', !detailState.withArmada);

        const btnGps = document.getElementById('btnDetailSendGps');
        if (btnGps) {
            btnGps.disabled = detailState.status === 'Kembali';
        }

        // 4. Update instruksi & label tombol per mode armada
        document.getElementById('detailHeroInstruction').textContent = detailState.withArmada
            ? current.instruksi_dengan_armada
            : current.instruksi_tanpa_armada;

        document.getElementById('btnConfirmDepartText').textContent = detailState.withArmada
            ? 'Konfirmasi Barang Berangkat'
            : 'Konfirmasi Mulai Tugas';

        document.getElementById('btnConfirmReturnText').textContent = detailState.withArmada
            ? 'Konfirmasi Barang Kembali ke Gudang (+ Foto)'
            : 'Konfirmasi Barang Kembali (+ Foto)';

        // 5. Tampilkan panel aksi sesuai tahap aktif
        document.querySelectorAll('.stage-action-pane').forEach((pane) => {
            pane.classList.add('d-none');
            pane.classList.remove('d-flex');
        });
        const activePane = document.getElementById(`actionStage-${detailState.status}`);
        if (activePane) {
            activePane.classList.remove('d-none');
            activePane.classList.add('d-flex');
        }

        renderGpsHistory();
        renderDetailPhotos();
    }

    function setDetailArmadaMode(withArmada) {
        detailState.withArmada = withArmada;
        renderDetailTask();
        window.showKruToast(
            withArmada
                ? `Mode Dengan Armada (${ARMADA_BACKUP.plat_nomor}) diaktifkan.`
                : 'Mode Tanpa Penugasan Armada (id_armada null) diaktifkan.',
            withArmada ? 'local_shipping' : 'directions_walk'
        );
    }

    function setDetailStatus(newStatus) {
        if (!KRU_STATUS_FLOW[newStatus]) return;
        detailState.status = newStatus;
        renderDetailTask();
        window.showKruToast(`Status tugas diubah ke: ${KRU_STATUS_FLOW[newStatus].label}`, 'check_circle');
    }

    function handleInlinePhotoPreview(input, slot) {
        const file = input.files && input.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (e) => {
            detailState.pendingPhotos[slot] = {
                nama: file.name,
                src: e.target.result,
            };

            const box = document.getElementById(`${slot}PhotoPreviewBox`);
            const img = document.getElementById(`${slot}PhotoPreviewImg`);
            const nameEl = document.getElementById(`${slot}PhotoPreviewName`);

            if (box && img && nameEl) {
                img.src = e.target.result;
                nameEl.textContent = file.name;
                box.classList.remove('d-none');
            }
        };
        reader.readAsDataURL(file);
    }

    function appendPhotoRecord(stageLabel, photoObj, fallbackPrefix) {
        const waktu = new Date().toTimeString().slice(0, 5);
        detailState.photos.unshift({
            tahap: stageLabel,
            nama: photoObj?.nama || `${fallbackPrefix}_${INITIAL_TASK.id_pesanan}.jpg`,
            waktu: `${waktu} WIB`,
            src: photoObj?.src || null,
        });
    }

    function confirmInstallStage() {
        appendPhotoRecord('Dipasang', detailState.pendingPhotos.install, 'Foto_Pemasangan');
        detailState.pendingPhotos.install = null;
        const input = document.getElementById('installPhotoInput');
        if (input) input.value = '';
        document.getElementById('installPhotoPreviewBox')?.classList.add('d-none');

        setDetailStatus('Dipasang');
    }

    function confirmTeardownStage() {
        appendPhotoRecord('Kembali', detailState.pendingPhotos.teardown, 'Foto_Pembongkaran');
        detailState.pendingPhotos.teardown = null;
        const input = document.getElementById('teardownPhotoInput');
        if (input) input.value = '';
        document.getElementById('teardownPhotoPreviewBox')?.classList.add('d-none');

        setDetailStatus('Kembali');
    }

    function openExtraPhotoModal() {
        detailState.pendingPhotos.extra = null;
        const input = document.getElementById('extraPhotoInput');
        if (input) input.value = '';
        document.getElementById('extraPhotoPreviewBox')?.classList.add('d-none');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('detailPhotoModal')).show();
    }

    function saveExtraPhoto() {
        const stageLabel = KRU_STATUS_FLOW[detailState.status]?.label || detailState.status;
        appendPhotoRecord(stageLabel, detailState.pendingPhotos.extra, 'Dokumentasi_Lapangan');
        detailState.pendingPhotos.extra = null;

        bootstrap.Modal.getOrCreateInstance(document.getElementById('detailPhotoModal')).hide();
        renderDetailPhotos();
        window.showKruToast('Foto dokumentasi lapangan ditambahkan (simulasi UI).', 'photo_camera');
    }

    function renderDetailPhotos() {
        const gallery = document.getElementById('detailPhotoGallery');
        const badge = document.getElementById('detailPhotoCountBadge');
        if (!gallery || !badge) return;

        badge.textContent = `${detailState.photos.length} foto`;

        if (detailState.photos.length === 0) {
            gallery.innerHTML = `
                <div class="p-3 rounded-4 border text-center bg-light bg-opacity-50">
                    <span class="material-symbols-rounded text-secondary mb-1" style="font-size: 28px;">photo_library</span>
                    <div class="small fw-semibold text-dark">Belum ada dokumentasi foto</div>
                    <div class="text-secondary" style="font-size: 12px;">
                        Foto bukti pemasangan atau pembongkaran akan tampil di sini.
                    </div>
                </div>
            `;
            return;
        }

        gallery.innerHTML = detailState.photos.map((photo) => `
            <div class="d-flex align-items-center gap-3 p-2 rounded-3 border bg-light bg-opacity-50">
                ${photo.src
                    ? `<img src="${photo.src}" alt="${photo.nama}" class="kru-photo-thumb">`
                    : `<div class="kru-photo-thumb-placeholder"><span class="material-symbols-rounded">image</span></div>`
                }
                <div class="min-w-0 flex-grow-1">
                    <div class="fw-semibold small text-dark text-truncate">${photo.nama}</div>
                    <div class="text-secondary" style="font-size: 12px;">Tahap ${photo.tahap} • ${photo.waktu}</div>
                </div>
                <span class="badge rounded-pill flex-shrink-0" style="background-color: #E6F4EA; color: #137333;">Terunggah</span>
            </div>
        `).join('');
    }

    function recordGpsCoordinate(lat, lng, label) {
        const waktu = new Date().toTimeString().slice(0, 5);
        detailState.lat = lat;
        detailState.lng = lng;
        detailState.gpsLogs.unshift({
            waktu: `${waktu} WIB`,
            latitude: lat.toFixed(5),
            longitude: lng.toFixed(5),
            lokasi: label,
        });

        document.getElementById('detailArmadaLastPos').textContent = `${label} (${waktu} WIB)`;
        document.getElementById('detailArmadaCoords').textContent = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        renderGpsHistory();
        window.showKruToast(`Lokasi armada ${ARMADA_BACKUP.plat_nomor} terkirim (${lat.toFixed(4)}, ${lng.toFixed(4)}).`, 'my_location');
    }

    function sendDetailGpsPosition() {
        if (!detailState.withArmada) return;

        const simulatedStep = () => {
            const nextLat = detailState.lat + ((Math.random() - 0.4) * 0.008);
            const nextLng = detailState.lng + ((Math.random() - 0.4) * 0.008);
            recordGpsCoordinate(nextLat, nextLng, 'Pembaruan Posisi GPS Lapangan (Simulasi)');
        };

        if (navigator.geolocation && navigator.permissions?.query) {
            navigator.permissions.query({ name: 'geolocation' })
                .then((res) => {
                    if (res.state === 'granted') {
                        navigator.geolocation.getCurrentPosition(
                            (pos) => recordGpsCoordinate(pos.coords.latitude, pos.coords.longitude, 'Koordinat GPS Perangkat Kru'),
                            () => simulatedStep(),
                            { timeout: 1500, maximumAge: 60000 }
                        );
                    } else {
                        simulatedStep();
                    }
                })
                .catch(() => simulatedStep());
        } else {
            simulatedStep();
        }
    }

    function renderGpsHistory() {
        const container = document.getElementById('gpsHistoryList');
        if (!container) return;

        container.innerHTML = detailState.gpsLogs.slice(0, 5).map((log) => `
            <div class="kru-gps-log-item">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="fw-semibold small text-dark">${log.lokasi}</span>
                    <span class="text-secondary flex-shrink-0" style="font-size: 11px;">${log.waktu}</span>
                </div>
                <div class="text-secondary mt-1" style="font-size: 11px;">
                    Lat: <code>${log.latitude}</code> • Lng: <code>${log.longitude}</code>
                </div>
            </div>
        `).join('');
    }

    function updateDetailLoadingCounter() {
        const checks = document.querySelectorAll('.detail-loading-check');
        const checkedCount = Array.from(checks).filter((c) => c.checked).length;
        const badge = document.getElementById('detailLoadingCounter');
        if (badge) {
            badge.textContent = `${checkedCount} / ${checks.length} Tercek`;
        }
    }

    function toggleLoadingRowStyle(checkbox) {
        const row = checkbox.closest('.kru-loading-row');
        if (row) {
            row.classList.toggle('is-checked', checkbox.checked);
        }
        updateDetailLoadingCounter();
    }

    function checkAllLoadingItems(checked) {
        document.querySelectorAll('.detail-loading-check').forEach((checkbox) => {
            checkbox.checked = checked;
            const row = checkbox.closest('.kru-loading-row');
            if (row) row.classList.toggle('is-checked', checked);
        });
        updateDetailLoadingCounter();
        window.showKruToast(
            checked ? 'Semua item loading list ditandai lengkap.' : 'Checklist loading list direset.',
            checked ? 'done_all' : 'deselect'
        );
    }

    window.openDamagePreview = function () {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('kruDamageModal')).show();
    };

    function submitDetailDamagePreview(event) {
        event.preventDefault();
        const item = document.getElementById('detailDamageItem').value;
        const qty = document.getElementById('detailDamageQty').value;
        const type = document.getElementById('detailDamageType').value;

        bootstrap.Modal.getOrCreateInstance(document.getElementById('kruDamageModal')).hide();
        event.target.reset();
        window.showKruToast(`Simulasi laporan insiden: ${item} (${qty} unit, ${type}) dicatat.`, 'report_problem');
    }

    document.addEventListener('DOMContentLoaded', renderDetailTask);
</script>
@endpush
