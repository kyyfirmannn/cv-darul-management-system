@extends('layouts.kru')

@section('title', 'Daftar Jadwal & Penugasan — CV Darul Field Crew Portal')

@section('content')
<div class="d-flex flex-column gap-4">

    {{-- Header Halaman Jadwal & Penugasan (Hak Akses Kru: Lihat Tugas Sendiri & Konfirmasi QC) --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h1 class="font-display fw-bold h3 text-dark mb-1">
                Daftar Jadwal &amp; Penugasan
            </h1>
            <p class="text-secondary small mb-0">
                Jadwal loading gudang, pemasangan, dan pembongkaran khusus penugasan {{ $crew['nama'] }}.
            </p>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <button type="button"
                    class="kru-btn w-100 w-sm-auto"
                    style="background-color: #006A6A; border: 1px solid #006A6A; color: #FFFFFF;"
                    onclick="openScheduleQcModal(activeSimulationId)">
                <span class="material-symbols-rounded" style="font-size: 20px;">fact_check</span>
                <span>Verifikasi Keberangkatan QC</span>
            </button>
        </div>
    </div>

    {{-- Pemilih Hari Operasional Bergaya Google Calendar --}}
    <section class="kru-card p-3 p-sm-4" aria-label="Pemilih Hari Jadwal">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="font-display fw-semibold fs-6 text-dark mb-0">Desember 2026</h2>
                <p class="text-secondary mb-0" style="font-size: 12px;">
                    Pilih hari operasional atau tampilkan semua jadwal minggu ini.
                </p>
            </div>
            <button type="button"
                    id="btnAllDays"
                    class="kru-filter-chip is-active"
                    onclick="selectScheduleDay('ALL')">
                <span class="material-symbols-rounded" style="font-size: 18px;">calendar_view_week</span>
                <span>Semua Hari ({{ count($schedules) }})</span>
            </button>
        </div>

        <div class="row g-2 row-cols-3 row-cols-sm-6">
            @foreach ($scheduleDays as $day)
                @php
                    $dayCount = collect($schedules)->where('hari_key', $day['key'])->count();
                @endphp
                <div class="col">
                    <button type="button"
                            class="kru-day-btn"
                            data-day-key="{{ $day['key'] }}"
                            onclick="selectScheduleDay('{{ $day['key'] }}')">
                        <span class="kru-day-name">{{ $day['hari_singkat'] }}</span>
                        <span class="font-display fw-bold fs-5 lh-1">{{ $day['tanggal'] }}</span>
                        <span class="kru-day-count">{{ $dayCount }} tugas</span>
                    </button>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Panel Filter Status & Kontrol Simulasi Uji UI --}}
    <section class="kru-card p-3 p-sm-4" aria-label="Filter dan Simulasi Status Tugas">
        <div class="d-flex flex-column gap-3">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="material-symbols-rounded" style="font-size: 18px; color: #0B57D0;">tune</span>
                        <h2 class="font-display fw-semibold small text-uppercase mb-0" style="letter-spacing: 0.04em; color: #0B57D0;">
                            Filter Status &amp; Simulasi Alur Lapangan
                        </h2>
                    </div>
                    <p class="text-secondary mb-0" style="font-size: 12px;">
                        Saring jadwal menurut status PRD atau uji langsung pergantian status dan mode dengan/tanpa armada pada setiap kartu.
                    </p>
                </div>

                {{-- Filter Mode Armada --}}
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="kru-filter-chip is-active" data-armada-filter="ALL" onclick="selectArmadaFilter('ALL')">
                        <span>Semua Armada</span>
                    </button>
                    <button type="button" class="kru-filter-chip" data-armada-filter="WITH" onclick="selectArmadaFilter('WITH')">
                        <span class="material-symbols-rounded" style="font-size: 17px;">local_shipping</span>
                        <span>Dengan Armada</span>
                    </button>
                    <button type="button" class="kru-filter-chip" data-armada-filter="WITHOUT" onclick="selectArmadaFilter('WITHOUT')">
                        <span class="material-symbols-rounded" style="font-size: 17px;">directions_walk</span>
                        <span>Tanpa Armada</span>
                    </button>
                </div>
            </div>

            {{-- Filter 5 Status PRD --}}
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="kru-filter-chip is-active" data-status-filter="ALL" onclick="selectStatusFilter('ALL')">
                    <span>Semua Status</span>
                </button>
                @foreach ($statusFlow as $kode => $step)
                    <button type="button" class="kru-filter-chip" data-status-filter="{{ $kode }}" onclick="selectStatusFilter('{{ $kode }}')">
                        <span class="material-symbols-rounded" style="font-size: 17px;">{{ $step['icon'] }}</span>
                        <span>{{ $step['label'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Header Ringkasan Daftar Agenda --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-1">
        <h2 id="scheduleListTitle" class="font-display fw-semibold fs-6 text-dark mb-0">
            Semua Jadwal Penugasan Minggu Ini
        </h2>
        <span id="scheduleVisibleBadge" class="badge rounded-pill px-3 py-2" style="background-color: #EDF2FA; color: #0B57D0;">
            Menampilkan {{ count($schedules) }} dari {{ count($schedules) }} jadwal
        </span>
    </div>

    {{-- Daftar Kartu Jadwal & Penugasan --}}
    <section id="scheduleCardsContainer" class="d-flex flex-column gap-3" aria-label="Daftar Tugas Kru">
        @foreach ($schedules as $sch)
            @php
                $statusInfo = $statusFlow[$sch['status']] ?? $statusFlow['Dijadwalkan'];
                $accentClass = 'kru-accent-' . ($statusInfo['badge_variant'] ?? 'scheduled');
                $searchText = strtolower(
                    $sch['judul_acara'] . ' ' .
                    $sch['lokasi_acara'] . ' ' .
                    $sch['id_pesanan'] . ' ' .
                    $sch['id_jadwal'] . ' ' .
                    $sch['jenis_aktivitas'] . ' ' .
                    ($sch['armada']['plat_nomor'] ?? 'tanpa armada')
                );
            @endphp

            <div class="kru-searchable-task schedule-card-wrapper"
                 id="scheduleWrap-{{ $sch['id_jadwal'] }}"
                 data-jadwal-id="{{ $sch['id_jadwal'] }}"
                 data-day-key="{{ $sch['hari_key'] }}"
                 data-search-text="{{ $searchText }}">
                <article id="scheduleCard-{{ $sch['id_jadwal'] }}"
                         class="kru-schedule-card {{ $accentClass }} p-3 p-sm-4">

                    {{-- Baris Atas: Kode Order, Jenis Aktivitas, Info Armada & Badge Status --}}
                    <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="fw-bold small" style="color: #0B57D0;">
                                {{ $sch['tanggal_label'] }} • {{ $sch['jam_tugas'] }}
                            </span>
                            <span class="badge rounded-pill text-bg-light border text-secondary fw-semibold">
                                #{{ $sch['id_pesanan'] }} • {{ $sch['id_penugasan'] }}
                            </span>
                            <span class="badge rounded-pill border text-dark fw-medium" style="background-color: #F8FAFD;">
                                {{ $sch['jenis_aktivitas'] }}
                            </span>
                            <span id="armadaBadge-{{ $sch['id_jadwal'] }}"
                                  class="badge rounded-pill {{ $sch['memiliki_armada'] ? 'text-bg-primary bg-opacity-10 text-primary' : 'bg-light text-secondary border' }}">
                                <span class="material-symbols-rounded me-1" style="font-size: 13px;">
                                    {{ $sch['memiliki_armada'] ? 'local_shipping' : 'directions_walk' }}
                                </span>
                                <span>
                                    {{ $sch['memiliki_armada'] ? 'Armada ' . $sch['armada']['plat_nomor'] : 'Tanpa Penugasan Armada' }}
                                </span>
                            </span>
                        </div>

                        <div class="flex-shrink-0">
                            <x-kru.status-badge id="statusBadge-{{ $sch['id_jadwal'] }}" :status="$sch['status']" :statusFlow="$statusFlow" />
                        </div>
                    </div>

                    {{-- Judul Acara & Informasi Lokasi / Tim --}}
                    <div class="mb-3">
                        <h3 class="font-display fw-bold fs-5 text-dark mb-1">
                            {{ $sch['judul_acara'] }}
                        </h3>
                        <p class="text-secondary small mb-2">
                            Mitra: <strong class="text-dark">{{ $sch['klien_wo'] }}</strong> • Peran Anda: {{ $sch['peran_kru'] }}
                        </p>

                        <div class="d-flex flex-column flex-md-row flex-wrap gap-2 gap-md-4 text-secondary small">
                            <span class="d-inline-flex align-items-center gap-1">
                                <span class="material-symbols-rounded" style="font-size: 17px;">location_on</span>
                                <span>{{ $sch['lokasi_acara'] }}</span>
                            </span>
                            <span class="d-inline-flex align-items-center gap-1">
                                <span class="material-symbols-rounded" style="font-size: 17px;">groups</span>
                                <span>{{ $sch['tim_kru'] }}</span>
                            </span>
                            <span class="d-inline-flex align-items-center gap-1">
                                <span class="material-symbols-rounded" style="font-size: 17px;">inventory_2</span>
                                <span>{{ count($sch['loading_list']) }} item perlengkapan</span>
                            </span>
                        </div>
                    </div>

                    {{-- Rincian Waktu Jadwal PRD (Loading, Pemasangan, Pembongkaran) --}}
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-4">
                            <div class="p-2 px-3 rounded-3 border bg-light bg-opacity-50 h-100">
                                <div class="text-secondary" style="font-size: 11px;">Jadwal Loading</div>
                                <div class="fw-semibold small text-dark">{{ $sch['tgl_loading'] }}</div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="p-2 px-3 rounded-3 border bg-light bg-opacity-50 h-100">
                                <div class="text-secondary" style="font-size: 11px;">Jadwal Pemasangan</div>
                                <div class="fw-semibold small text-dark">{{ $sch['tgl_pemasangan'] }}</div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="p-2 px-3 rounded-3 border bg-light bg-opacity-50 h-100">
                                <div class="text-secondary" style="font-size: 11px;">Jadwal Pembongkaran</div>
                                <div class="fw-semibold small text-dark">{{ $sch['tgl_bongkar'] }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Kotak Detail Armada / Tanpa Armada --}}
                    <div id="armadaDetailBox-{{ $sch['id_jadwal'] }}" class="p-3 rounded-4 border mb-3" style="background-color: #F8FAFD;">
                        @if ($sch['memiliki_armada'])
                            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                                <div class="d-flex align-items-start gap-2">
                                    <span class="material-symbols-rounded mt-1" style="font-size: 20px; color: #0B57D0;">local_shipping</span>
                                    <div>
                                        <div class="fw-semibold small text-dark">
                                            {{ $sch['armada']['plat_nomor'] }} • {{ $sch['armada']['jenis_kendaraan'] }} ({{ $sch['armada']['kapasitas'] }})
                                        </div>
                                        <div class="text-secondary" style="font-size: 12px;">
                                            Supir: {{ $sch['armada']['driver'] }} • Posisi: <span id="armadaPosText-{{ $sch['id_jadwal'] }}">{{ $sch['armada']['posisi_terakhir'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge rounded-pill align-self-start align-self-sm-center" style="background-color: #D3E3FD; color: #041E49;">
                                    Dengan Armada
                                </span>
                            </div>
                        @else
                            <div class="d-flex align-items-start gap-2">
                                <span class="material-symbols-rounded mt-1" style="font-size: 20px; color: #8A4B00;">directions_walk</span>
                                <div>
                                    <div class="fw-semibold small text-dark">Tanpa Penugasan Armada Perusahaan</div>
                                    <div class="text-secondary" style="font-size: 12px;">
                                        Kolom <code>id_armada</code> kosong (null). Pengiriman GPS armada tidak aktif pada penugasan ini.
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Instruksi Singkat Dinamis Mengikuti Status & Armada --}}
                    <div class="p-3 rounded-4 mb-3" style="background-color: #EDF2FA; border: 1px solid #D3E3FD;">
                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-rounded" style="font-size: 20px; color: #0B57D0;">assistant_direction</span>
                            <div>
                                <div class="fw-semibold" style="font-size: 12px; color: #041E49;">Instruksi Lapangan Saat Ini:</div>
                                <div id="instructionText-{{ $sch['id_jadwal'] }}" class="small text-dark mt-1">
                                    {{ $sch['memiliki_armada'] ? $statusInfo['instruksi_dengan_armada'] : $statusInfo['instruksi_tanpa_armada'] }}
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (!empty($sch['catatan_manajer']))
                        <div class="p-2 px-3 rounded-3 border mb-3" style="background-color: #FEF7E0; border-color: #F6D88C !important;">
                            <span class="fw-semibold small" style="color: #8A4B00;">Catatan Manajer:</span>
                            <span class="small text-dark">{{ $sch['catatan_manajer'] }}</span>
                        </div>
                    @endif

                    {{-- Daftar Foto Bukti yang Diunggah pada Simulasi --}}
                    <div id="photoList-{{ $sch['id_jadwal'] }}" class="d-none flex-column gap-2 mb-3"></div>

                    {{-- Tombol Aksi Utama (Mobile-First >= 44x44 px, 1 Kolom di HP) --}}
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-auto" id="primaryActionWrap-{{ $sch['id_jadwal'] }}">
                            <button type="button"
                                    id="btnPrimaryAction-{{ $sch['id_jadwal'] }}"
                                    class="kru-btn kru-btn-primary w-100"
                                    onclick="advanceScheduleStatus('{{ $sch['id_jadwal'] }}')">
                                <span class="material-symbols-rounded" id="btnPrimaryIcon-{{ $sch['id_jadwal'] }}" style="font-size: 20px;">
                                    {{ $statusInfo['butuh_foto'] ? 'photo_camera' : 'arrow_forward' }}
                                </span>
                                <span id="btnPrimaryText-{{ $sch['id_jadwal'] }}">
                                    {{ $sch['memiliki_armada'] ? ($statusInfo['tombol_lanjut'] ?? 'Selesai') : ($statusInfo['tombol_lanjut_tanpa_armada'] ?? 'Selesai') }}
                                </span>
                            </button>
                        </div>

                        <div class="col-12 col-sm-auto d-none" id="resetActionWrap-{{ $sch['id_jadwal'] }}">
                            <button type="button"
                                    class="kru-btn kru-btn-outline w-100"
                                    onclick="setScheduleStatus('{{ $sch['id_jadwal'] }}', 'Dijadwalkan')">
                                <span class="material-symbols-rounded" style="font-size: 20px;">replay</span>
                                <span>Ulangi dari Dijadwalkan</span>
                            </button>
                        </div>

                        <div class="col-12 col-sm-auto">
                            <a href="{{ route('kru.tugas.detail', ['id' => $sch['id_jadwal']]) }}"
                               class="kru-btn kru-btn-outline w-100">
                                <span class="material-symbols-rounded" style="font-size: 20px;">assignment</span>
                                <span>Detail Tugas &amp; Aksi</span>
                            </a>
                        </div>

                        <div class="col-12 col-sm-auto">
                            <button type="button"
                                    class="kru-btn kru-btn-outline w-100"
                                    onclick="openScheduleQcModal('{{ $sch['id_jadwal'] }}')">
                                <span class="material-symbols-rounded" style="font-size: 20px;">fact_check</span>
                                <span>Loading List &amp; QC</span>
                            </button>
                        </div>

                        <div class="col-12 col-sm-auto {{ $sch['memiliki_armada'] && $sch['status'] !== 'Kembali' ? '' : 'd-none' }}"
                             id="gpsActionWrap-{{ $sch['id_jadwal'] }}">
                            <button type="button"
                                    class="kru-btn kru-btn-outline w-100"
                                    onclick="sendScheduleGps('{{ $sch['id_jadwal'] }}')">
                                <span class="material-symbols-rounded" style="font-size: 20px;">near_me</span>
                                <span>Kirim Posisi GPS</span>
                            </button>
                        </div>

                        <div class="col-12 col-sm-auto">
                            <button type="button"
                                    class="kru-btn kru-btn-danger w-100"
                                    onclick="openDamagePreview('{{ $sch['id_jadwal'] }}')">
                                <span class="material-symbols-rounded" style="font-size: 20px;">report_problem</span>
                                <span>Lapor Insiden</span>
                            </button>
                        </div>
                    </div>

                    {{-- Panel Kontrol Simulasi Per Tugas (Uji 5 Status & Toggle Dengan/Tanpa Armada) --}}
                    <div class="pt-3 border-top d-flex flex-column gap-2">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <span class="fw-semibold text-secondary" style="font-size: 12px;">
                                Simulasi Uji Kartu (#{{ $sch['id_pesanan'] }}):
                            </span>
                            <button type="button"
                                    id="btnToggleArmada-{{ $sch['id_jadwal'] }}"
                                    class="kru-filter-chip"
                                    onclick="toggleScheduleArmada('{{ $sch['id_jadwal'] }}')">
                                <span class="material-symbols-rounded" style="font-size: 17px;">swap_horiz</span>
                                <span id="toggleArmadaLabel-{{ $sch['id_jadwal'] }}">
                                    {{ $sch['memiliki_armada'] ? 'Uji Tanpa Armada' : 'Uji Dengan Armada' }}
                                </span>
                            </button>
                        </div>

                        <div class="row g-2 row-cols-2 row-cols-sm-5">
                            @foreach ($statusFlow as $kode => $step)
                                <div class="col">
                                    <button type="button"
                                            id="miniStep-{{ $sch['id_jadwal'] }}-{{ $kode }}"
                                            class="kru-step-card py-2 px-2 {{ $sch['status'] === $kode ? 'is-active' : '' }}"
                                            onclick="setScheduleStatus('{{ $sch['id_jadwal'] }}', '{{ $kode }}')">
                                        <div class="fw-bold" style="font-size: 10px; color: #0B57D0;">Tahap {{ $step['urutan'] }}</div>
                                        <div class="fw-semibold text-dark text-truncate" style="font-size: 12px;">{{ $step['label'] }}</div>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </article>
            </div>
        @endforeach
    </section>

    {{-- Empty State Ketika Filter Tidak Menemukan Jadwal --}}
    <div id="scheduleEmptyState" class="kru-card p-5 text-center d-none">
        <span class="material-symbols-rounded mb-2" style="font-size: 40px; color: #0B57D0;">event_busy</span>
        <h3 class="font-display fw-semibold fs-6 text-dark mb-1">Tidak ada jadwal yang cocok</h3>
        <p class="text-secondary small mb-3">
            Tidak ada penugasan pada hari, status, atau filter armada yang dipilih.
        </p>
        <button type="button" class="kru-btn kru-btn-outline" onclick="resetScheduleFilters()">
            <span class="material-symbols-rounded" style="font-size: 18px;">restart_alt</span>
            <span>Tampilkan Semua Jadwal</span>
        </button>
    </div>

</div>

{{-- Modal Detail Loading List & Verifikasi Keberangkatan QC --}}
<div class="modal fade" id="scheduleQcModal" tabindex="-1" aria-labelledby="scheduleQcModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <div>
                    <div id="qcModalSubtitle" class="fw-bold" style="font-size: 11px; color: #006A6A;">#ORD-042 • LOADING LIST &amp; QC</div>
                    <h3 class="modal-title font-display fw-semibold fs-5 text-dark" id="scheduleQcModalLabel">
                        Verifikasi Keberangkatan &amp; Loading List
                    </h3>
                </div>
                <button type="button" class="btn-close kru-touch-target" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4 d-flex flex-column gap-3">
                <div>
                    <h4 class="font-display fw-semibold small text-uppercase text-secondary mb-2">
                        Daftar Barang Tugas Ini (Loading List)
                    </h4>
                    <div id="qcModalItems" class="d-flex flex-column gap-2"></div>
                </div>

                <div>
                    <h4 class="font-display fw-semibold small text-uppercase text-secondary mb-2">
                        Checklist QC Keberangkatan Kru
                    </h4>
                    <div class="d-flex flex-column gap-2">
                        <label class="d-flex align-items-center gap-3 p-3 rounded-4 border bg-light bg-opacity-50" style="min-height: 48px; cursor: pointer;">
                            <input id="qcCheckLifo" type="checkbox" class="form-check-input mt-0 flex-shrink-0" style="width: 22px; height: 22px;">
                            <span class="small fw-medium text-dark">Semua barang pada loading list sudah dicek &amp; dimuat sesuai urutan</span>
                        </label>
                        <label class="d-flex align-items-center gap-3 p-3 rounded-4 border bg-light bg-opacity-50" style="min-height: 48px; cursor: pointer;">
                            <input id="qcCheckFisik" type="checkbox" class="form-check-input mt-0 flex-shrink-0" style="width: 22px; height: 22px;">
                            <span class="small fw-medium text-dark">Kondisi fisik barang bersih, lengkap, dan lolos QC</span>
                        </label>
                        <label id="qcCheckSuratWrap" class="d-flex align-items-center gap-3 p-3 rounded-4 border bg-light bg-opacity-50" style="min-height: 48px; cursor: pointer;">
                            <input id="qcCheckSurat" type="checkbox" class="form-check-input mt-0 flex-shrink-0" style="width: 22px; height: 22px;">
                            <span class="small fw-medium text-dark">Surat jalan fisik &amp; rute pengiriman sudah diterima tim/supir</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top d-flex flex-column flex-sm-row gap-2">
                <button type="button" class="kru-btn kru-btn-outline flex-fill" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="kru-btn kru-btn-primary flex-fill" onclick="confirmScheduleQcModal()">
                    <span class="material-symbols-rounded" style="font-size: 18px;">check_circle</span>
                    <span>Simpan Checklist &amp; Konfirmasi</span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Unggah Foto Kamera HP untuk Transisi Dipasang / Kembali --}}
<div class="modal fade" id="schedulePhotoModal" tabindex="-1" aria-labelledby="schedulePhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <div>
                    <div id="schedulePhotoSubtitle" class="text-primary fw-bold" style="font-size: 11px;">DOKUMENTASI LAPANGAN</div>
                    <h3 class="modal-title font-display fw-semibold fs-5 text-dark" id="schedulePhotoModalLabel">
                        Unggah Foto Bukti Lapangan
                    </h3>
                </div>
                <button type="button" class="btn-close kru-touch-target" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small text-secondary mb-3">
                    Ambil foto langsung dari kamera belakang smartphone atau pilih gambar dari galeri.
                </p>

                <div class="kru-upload-zone mb-3">
                    <span class="material-symbols-rounded mb-2" style="font-size: 36px; color: #0B57D0;">photo_camera</span>
                    <label for="schedulePhotoInput" class="d-block fw-semibold small text-dark mb-2">
                        Ambil / Pilih Foto Bukti (Kamera HP)
                    </label>
                    <input id="schedulePhotoInput"
                           type="file"
                           accept="image/*"
                           capture="environment"
                           class="form-control"
                           style="min-height: 44px;"
                           onchange="previewSchedulePhoto(this)">
                </div>

                <div id="schedulePhotoPreviewWrap" class="d-none text-center">
                    <img id="schedulePhotoPreviewImg" src="" alt="Preview dokumentasi" class="img-fluid rounded-3 border" style="max-height: 220px; object-fit: cover;">
                    <div id="schedulePhotoPreviewName" class="small text-secondary mt-2"></div>
                </div>
            </div>
            <div class="modal-footer border-top d-flex flex-column flex-sm-row gap-2">
                <button type="button" class="kru-btn kru-btn-outline flex-fill" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="kru-btn kru-btn-primary flex-fill" onclick="confirmSchedulePhotoUpload()">
                    <span class="material-symbols-rounded" style="font-size: 18px;">cloud_upload</span>
                    <span>Simpan &amp; Ubah Status</span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Lapor Kerusakan Cepat selama Penugasan --}}
<div class="modal fade" id="kruDamageModal" tabindex="-1" aria-labelledby="kruDamageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow-lg" onsubmit="submitScheduleDamagePreview(event)">
            <div class="modal-header border-bottom">
                <div>
                    <div id="damageModalSubtitle" class="fw-bold" style="font-size: 11px; color: #B3261E;">INSIDEN LAPANGAN</div>
                    <h3 class="modal-title font-display fw-semibold fs-5 text-dark" id="kruDamageModalLabel">
                        Lapor Kerusakan / Kehilangan
                    </h3>
                </div>
                <button type="button" class="btn-close kru-touch-target" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4 d-flex flex-column gap-3">
                <div>
                    <label for="damageScheduleSelect" class="form-label small fw-semibold text-dark">Penugasan Terkait</label>
                    <select id="damageScheduleSelect" class="form-select" style="min-height: 44px;" onchange="populateDamageItems()" required>
                        @foreach ($schedules as $sch)
                            <option value="{{ $sch['id_jadwal'] }}">#{{ $sch['id_pesanan'] }} — {{ $sch['judul_acara'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="damageItemSelect" class="form-label small fw-semibold text-dark">Barang yang Bermasalah</label>
                    <select id="damageItemSelect" class="form-select" style="min-height: 44px;" required></select>
                </div>
                <div class="row g-2">
                    <div class="col-12 col-sm-6">
                        <label for="damageQtyInput" class="form-label small fw-semibold text-dark">Jumlah</label>
                        <input id="damageQtyInput" type="number" min="1" value="1" class="form-control" style="min-height: 44px;" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="damageTypeSelect" class="form-label small fw-semibold text-dark">Jenis Insiden</label>
                        <select id="damageTypeSelect" class="form-select" style="min-height: 44px;" required>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                            <option value="Hilang / Kurang">Hilang / Kurang</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="damageNoteInput" class="form-label small fw-semibold text-dark">Keterangan Singkat</label>
                    <textarea id="damageNoteInput" rows="2" class="form-control" placeholder="Jelaskan kondisi aktual barang..." required></textarea>
                </div>
                <div>
                    <label for="damagePhotoInput" class="form-label small fw-semibold text-dark">Foto Bukti (Kamera HP)</label>
                    <input id="damagePhotoInput" type="file" accept="image/*" capture="environment" class="form-control" style="min-height: 44px;">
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
    const SCHEDULE_DAYS = @json($scheduleDays);
    const INITIAL_SCHEDULES = @json($schedules);

    const scheduleMap = {};
    INITIAL_SCHEDULES.forEach((item) => {
        scheduleMap[item.id_jadwal] = {
            ...item,
            armadaBackup: item.armada || {
                id_armada: 'ARM-SIM',
                plat_nomor: 'B 1234 CD',
                jenis_kendaraan: 'Truk Engkel Box',
                kapasitas: '4 Ton',
                driver: 'Rizky Maulana',
                posisi_terakhir: 'Hub Padalarang (Simulasi Armada)',
            },
            uploadedPhotos: [],
        };
    });

    let activeSimulationId = INITIAL_SCHEDULES[0]?.id_jadwal || null;
    let activeQcId = activeSimulationId;
    let photoUploadContext = {
        jadwalId: null,
        targetStatus: null,
        dataUrl: null,
        fileName: null,
    };

    const filterState = {
        day: 'ALL',
        status: 'ALL',
        armada: 'ALL',
    };

    function selectScheduleDay(dayKey) {
        filterState.day = dayKey;
        document.getElementById('btnAllDays').classList.toggle('is-active', dayKey === 'ALL');
        document.querySelectorAll('.kru-day-btn').forEach((btn) => {
            btn.classList.toggle('is-active', btn.getAttribute('data-day-key') === dayKey);
        });
        applyScheduleFilters();
    }

    function selectStatusFilter(statusKey) {
        filterState.status = statusKey;
        document.querySelectorAll('[data-status-filter]').forEach((btn) => {
            btn.classList.toggle('is-active', btn.getAttribute('data-status-filter') === statusKey);
        });
        applyScheduleFilters();
    }

    function selectArmadaFilter(armadaKey) {
        filterState.armada = armadaKey;
        document.querySelectorAll('[data-armada-filter]').forEach((btn) => {
            btn.classList.toggle('is-active', btn.getAttribute('data-armada-filter') === armadaKey);
        });
        applyScheduleFilters();
    }

    function resetScheduleFilters() {
        selectScheduleDay('ALL');
        selectStatusFilter('ALL');
        selectArmadaFilter('ALL');
    }

    function applyScheduleFilters() {
        const wrappers = document.querySelectorAll('.schedule-card-wrapper');
        let visibleCount = 0;

        wrappers.forEach((wrap) => {
            const id = wrap.getAttribute('data-jadwal-id');
            const item = scheduleMap[id];
            if (!item) return;

            const matchDay = filterState.day === 'ALL' || item.hari_key === filterState.day;
            const matchStatus = filterState.status === 'ALL' || item.status === filterState.status;
            const matchArmada = filterState.armada === 'ALL'
                || (filterState.armada === 'WITH' && item.memiliki_armada)
                || (filterState.armada === 'WITHOUT' && !item.memiliki_armada);

            const visible = matchDay && matchStatus && matchArmada;
            wrap.classList.toggle('kru-schedule-hidden', !visible);
            if (visible) visibleCount++;
        });

        const dayInfo = SCHEDULE_DAYS.find((d) => d.key === filterState.day);
        const titleEl = document.getElementById('scheduleListTitle');
        titleEl.textContent = filterState.day === 'ALL'
            ? 'Semua Jadwal Penugasan Minggu Ini'
            : `Jadwal Penugasan — ${dayInfo ? dayInfo.label_lengkap : filterState.day}`;

        document.getElementById('scheduleVisibleBadge').textContent =
            `Menampilkan ${visibleCount} dari ${INITIAL_SCHEDULES.length} jadwal`;
        document.getElementById('scheduleEmptyState').classList.toggle('d-none', visibleCount > 0);
    }

    function renderScheduleCard(jadwalId) {
        const item = scheduleMap[jadwalId];
        if (!item) return;

        const current = KRU_STATUS_FLOW[item.status];
        if (!current) return;

        // 1. Update aksen border kartu
        const card = document.getElementById(`scheduleCard-${jadwalId}`);
        card.className = `kru-schedule-card kru-accent-${current.badge_variant} p-3 p-sm-4`;

        // 2. Update status badge
        const badge = document.getElementById(`statusBadge-${jadwalId}`);
        badge.className = `kru-badge kru-badge-${current.badge_variant}`;
        badge.innerHTML = `
            <span class="material-symbols-rounded" style="font-size: 16px;">${current.icon}</span>
            <span>${current.label}</span>
        `;

        // 3. Update chip armada & detail box armada
        const armadaBadge = document.getElementById(`armadaBadge-${jadwalId}`);
        const armadaBox = document.getElementById(`armadaDetailBox-${jadwalId}`);
        const armadaData = item.armada || item.armadaBackup;

        if (item.memiliki_armada) {
            armadaBadge.className = 'badge rounded-pill text-bg-primary bg-opacity-10 text-primary';
            armadaBadge.innerHTML = `<span class="material-symbols-rounded me-1" style="font-size: 13px;">local_shipping</span><span>Armada ${armadaData.plat_nomor}</span>`;
            armadaBox.innerHTML = `
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                    <div class="d-flex align-items-start gap-2">
                        <span class="material-symbols-rounded mt-1" style="font-size: 20px; color: #0B57D0;">local_shipping</span>
                        <div>
                            <div class="fw-semibold small text-dark">${armadaData.plat_nomor} • ${armadaData.jenis_kendaraan} (${armadaData.kapasitas})</div>
                            <div class="text-secondary" style="font-size: 12px;">Supir: ${armadaData.driver} • Posisi: <span id="armadaPosText-${jadwalId}">${armadaData.posisi_terakhir}</span></div>
                        </div>
                    </div>
                    <span class="badge rounded-pill align-self-start align-self-sm-center" style="background-color: #D3E3FD; color: #041E49;">Dengan Armada</span>
                </div>
            `;
        } else {
            armadaBadge.className = 'badge rounded-pill bg-light text-secondary border';
            armadaBadge.innerHTML = `<span class="material-symbols-rounded me-1" style="font-size: 13px;">directions_walk</span><span>Tanpa Penugasan Armada</span>`;
            armadaBox.innerHTML = `
                <div class="d-flex align-items-start gap-2">
                    <span class="material-symbols-rounded mt-1" style="font-size: 20px; color: #8A4B00;">directions_walk</span>
                    <div>
                        <div class="fw-semibold small text-dark">Tanpa Penugasan Armada Perusahaan</div>
                        <div class="text-secondary" style="font-size: 12px;">Kolom <code>id_armada</code> kosong (null). Pengiriman GPS armada tidak aktif pada penugasan ini.</div>
                    </div>
                </div>
            `;
        }

        // 4. Update instruksi & tombol aksi utama
        document.getElementById(`instructionText-${jadwalId}`).textContent = item.memiliki_armada
            ? current.instruksi_dengan_armada
            : current.instruksi_tanpa_armada;

        const primaryWrap = document.getElementById(`primaryActionWrap-${jadwalId}`);
        const resetWrap = document.getElementById(`resetActionWrap-${jadwalId}`);
        const primaryText = document.getElementById(`btnPrimaryText-${jadwalId}`);
        const primaryIcon = document.getElementById(`btnPrimaryIcon-${jadwalId}`);
        const nextLabel = item.memiliki_armada ? current.tombol_lanjut : current.tombol_lanjut_tanpa_armada;

        if (current.status_berikutnya && nextLabel) {
            primaryWrap.classList.remove('d-none');
            resetWrap.classList.add('d-none');
            primaryText.textContent = nextLabel;
            primaryIcon.textContent = current.butuh_foto ? 'photo_camera' : 'arrow_forward';
        } else {
            primaryWrap.classList.add('d-none');
            resetWrap.classList.remove('d-none');
        }

        // 5. Update visibilitas tombol GPS & label toggle armada
        document.getElementById(`gpsActionWrap-${jadwalId}`).classList.toggle(
            'd-none',
            !(item.memiliki_armada && item.status !== 'Kembali')
        );
        document.getElementById(`toggleArmadaLabel-${jadwalId}`).textContent =
            item.memiliki_armada ? 'Uji Tanpa Armada' : 'Uji Dengan Armada';

        // 6. Update mini stepper 5 tahap pada kartu
        Object.entries(KRU_STATUS_FLOW).forEach(([kode, step]) => {
            const btn = document.getElementById(`miniStep-${jadwalId}-${kode}`);
            if (!btn) return;
            btn.classList.remove('is-active', 'is-done');
            if (kode === item.status) {
                btn.classList.add('is-active');
            } else if (step.urutan < current.urutan) {
                btn.classList.add('is-done');
            }
        });

        applyScheduleFilters();
    }

    function setScheduleStatus(jadwalId, newStatus) {
        const item = scheduleMap[jadwalId];
        if (!item || !KRU_STATUS_FLOW[newStatus]) return;
        activeSimulationId = jadwalId;
        item.status = newStatus;
        renderScheduleCard(jadwalId);
        window.showKruToast(`#${item.id_pesanan}: Status diubah ke ${KRU_STATUS_FLOW[newStatus].label}`, 'check_circle');
    }

    function toggleScheduleArmada(jadwalId) {
        const item = scheduleMap[jadwalId];
        if (!item) return;
        activeSimulationId = jadwalId;
        item.memiliki_armada = !item.memiliki_armada;
        if (item.memiliki_armada && !item.armada) {
            item.armada = { ...item.armadaBackup };
        }
        renderScheduleCard(jadwalId);
        window.showKruToast(
            item.memiliki_armada
                ? `#${item.id_pesanan}: Mode Dengan Armada (${item.armada.plat_nomor}).`
                : `#${item.id_pesanan}: Mode Tanpa Penugasan Armada.`,
            item.memiliki_armada ? 'local_shipping' : 'directions_walk'
        );
    }

    function advanceScheduleStatus(jadwalId) {
        const item = scheduleMap[jadwalId];
        if (!item) return;
        const current = KRU_STATUS_FLOW[item.status];
        if (!current || !current.status_berikutnya) return;

        if (current.butuh_foto) {
            openSchedulePhotoModal(jadwalId, current.judul_modal_foto, current.status_berikutnya);
            return;
        }

        setScheduleStatus(jadwalId, current.status_berikutnya);
    }

    function sendScheduleGps(jadwalId) {
        const item = scheduleMap[jadwalId];
        if (!item || !item.memiliki_armada) return;
        const jam = new Date().toTimeString().slice(0, 5);
        const posText = `Koordinat GPS terkirim pukul ${jam} WIB (Simulasi)`;
        if (item.armada) item.armada.posisi_terakhir = posText;
        const el = document.getElementById(`armadaPosText-${jadwalId}`);
        if (el) el.textContent = posText;
        window.showKruToast(`Posisi GPS armada ${item.armada.plat_nomor} terkirim.`, 'near_me');
    }

    function openScheduleQcModal(jadwalId) {
        const item = scheduleMap[jadwalId];
        if (!item) return;
        activeQcId = jadwalId;
        activeSimulationId = jadwalId;

        document.getElementById('qcModalSubtitle').textContent =
            `#${item.id_pesanan} • ${item.judul_acara}`;
        document.getElementById('scheduleQcModalLabel').textContent =
            item.memiliki_armada
                ? `Verifikasi QC & Loading List (${item.armada.plat_nomor})`
                : 'Loading List & Persiapan Lapangan (Tanpa Armada)';

        const itemsContainer = document.getElementById('qcModalItems');
        itemsContainer.innerHTML = item.loading_list.map((row) => `
            <div class="d-flex align-items-center justify-content-between gap-2 p-3 rounded-3 border bg-white">
                <div class="min-w-0">
                    <div class="fw-semibold small text-dark">${row.nama_barang}</div>
                    <div class="text-secondary" style="font-size: 12px;">#${row.id_barang} • ${row.gudang} • ${row.catatan_qc}</div>
                </div>
                <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-semibold flex-shrink-0">
                    ${row.jumlah} ${row.satuan}
                </span>
            </div>
        `).join('');

        document.getElementById('qcCheckLifo').checked = !!item.qc_checklist.lifo;
        document.getElementById('qcCheckFisik').checked = !!item.qc_checklist.qc_fisik;
        document.getElementById('qcCheckSurat').checked = !!item.qc_checklist.surat_jalan;
        document.getElementById('qcCheckSuratWrap').classList.toggle('d-none', !item.memiliki_armada);

        bootstrap.Modal.getOrCreateInstance(document.getElementById('scheduleQcModal')).show();
    }

    function confirmScheduleQcModal() {
        const item = scheduleMap[activeQcId];
        if (!item) return;

        item.qc_checklist.lifo = document.getElementById('qcCheckLifo').checked;
        item.qc_checklist.qc_fisik = document.getElementById('qcCheckFisik').checked;
        item.qc_checklist.surat_jalan = document.getElementById('qcCheckSurat').checked;

        bootstrap.Modal.getOrCreateInstance(document.getElementById('scheduleQcModal')).hide();

        if (item.status === 'Dijadwalkan') {
            setScheduleStatus(activeQcId, 'Dalam_Pengiriman');
        } else {
            window.showKruToast(`Checklist QC #${item.id_pesanan} tersimpan.`, 'fact_check');
        }
    }

    function openSchedulePhotoModal(jadwalId, title, targetStatus) {
        const item = scheduleMap[jadwalId];
        if (!item) return;

        photoUploadContext = {
            jadwalId,
            targetStatus,
            dataUrl: null,
            fileName: null,
        };

        document.getElementById('schedulePhotoSubtitle').textContent = `#${item.id_pesanan} • ${item.judul_acara}`;
        document.getElementById('schedulePhotoModalLabel').textContent = title || 'Unggah Foto Bukti Lapangan';
        document.getElementById('schedulePhotoInput').value = '';
        document.getElementById('schedulePhotoPreviewWrap').classList.add('d-none');

        bootstrap.Modal.getOrCreateInstance(document.getElementById('schedulePhotoModal')).show();
    }

    function previewSchedulePhoto(input) {
        const file = input.files && input.files[0];
        if (!file) return;

        photoUploadContext.fileName = file.name;
        const reader = new FileReader();
        reader.onload = (e) => {
            photoUploadContext.dataUrl = e.target.result;
            document.getElementById('schedulePhotoPreviewImg').src = e.target.result;
            document.getElementById('schedulePhotoPreviewName').textContent = file.name;
            document.getElementById('schedulePhotoPreviewWrap').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }

    function confirmSchedulePhotoUpload() {
        const { jadwalId, targetStatus, dataUrl, fileName } = photoUploadContext;
        const item = scheduleMap[jadwalId];
        if (!item) return;

        const targetInfo = KRU_STATUS_FLOW[targetStatus] || KRU_STATUS_FLOW[item.status];
        const stageLabel = targetInfo ? targetInfo.label : item.status;
        const waktu = new Date().toTimeString().slice(0, 5);

        item.uploadedPhotos.unshift({
            tahap: stageLabel,
            nama: fileName || `Bukti_${item.id_pesanan}_${stageLabel.replace(/\s+/g, '_')}.jpg`,
            waktu: `${waktu} WIB`,
            src: dataUrl,
        });

        const photoContainer = document.getElementById(`photoList-${jadwalId}`);
        photoContainer.classList.remove('d-none');
        photoContainer.classList.add('d-flex');
        photoContainer.innerHTML = item.uploadedPhotos.map((p) => `
            <div class="d-flex align-items-center gap-3 p-2 rounded-3 border bg-light bg-opacity-50">
                ${p.src
                    ? `<img src="${p.src}" alt="${p.nama}" class="rounded-2 border flex-shrink-0" style="width: 44px; height: 44px; object-fit: cover;">`
                    : `<div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background-color: #D3E3FD; color: #0B57D0;"><span class="material-symbols-rounded">photo_camera</span></div>`
                }
                <div class="min-w-0 flex-grow-1">
                    <div class="fw-semibold small text-dark text-truncate">${p.nama}</div>
                    <div class="text-secondary" style="font-size: 12px;">Tahap ${p.tahap} • ${p.waktu}</div>
                </div>
                <span class="badge rounded-pill" style="background-color: #E6F4EA; color: #137333;">Terunggah</span>
            </div>
        `).join('');

        bootstrap.Modal.getOrCreateInstance(document.getElementById('schedulePhotoModal')).hide();
        if (targetStatus) {
            setScheduleStatus(jadwalId, targetStatus);
        }
    }

    function populateDamageItems() {
        const jadwalId = document.getElementById('damageScheduleSelect').value;
        const item = scheduleMap[jadwalId];
        const select = document.getElementById('damageItemSelect');
        if (!item || !select) return;

        select.innerHTML = item.loading_list.map((row) =>
            `<option value="${row.nama_barang}">${row.nama_barang} (#${row.id_barang})</option>`
        ).join('');
    }

    window.openDamagePreview = function (jadwalId) {
        if (jadwalId && scheduleMap[jadwalId]) {
            document.getElementById('damageScheduleSelect').value = jadwalId;
        }
        populateDamageItems();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('kruDamageModal')).show();
    };

    function submitScheduleDamagePreview(event) {
        event.preventDefault();
        const item = document.getElementById('damageItemSelect').value;
        const qty = document.getElementById('damageQtyInput').value;
        const type = document.getElementById('damageTypeSelect').value;

        bootstrap.Modal.getOrCreateInstance(document.getElementById('kruDamageModal')).hide();
        event.target.reset();
        window.showKruToast(`Simulasi laporan kerusakan: ${item} (${qty} unit, ${type}) dicatat.`, 'report_problem');
    }

    document.addEventListener('DOMContentLoaded', () => {
        Object.keys(scheduleMap).forEach(renderScheduleCard);
        populateDamageItems();
    });
</script>
@endpush
