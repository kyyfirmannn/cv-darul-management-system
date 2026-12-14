@extends('layouts.kru')

@section('title', 'Riwayat Upah & Bonus — CV Darul Field Crew Portal')

@php
    $activePeriod = $payrollHistory[0];
    $totalPaidAll = collect($payrollHistory)
        ->where('status_bayar', 'Dibayar')
        ->sum(fn ($item) => $item['upah'] + $item['bonus']);
    $totalPendingAll = collect($payrollHistory)
        ->where('status_bayar', '!=', 'Dibayar')
        ->sum(fn ($item) => $item['upah'] + $item['bonus']);
    $totalBonusAll = collect($payrollHistory)->sum('bonus');
@endphp

@section('content')
<div class="d-flex flex-column gap-4">

    {{-- Header Halaman & Penanda Hak Akses PRD (Lihat Milik Sendiri) --}}
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <h1 class="font-display fw-bold h3 text-dark mb-1">
                Riwayat Upah &amp; Bonus Saya
            </h1>
            <p class="text-secondary small mb-0">
                Penerimaan upah pokok &amp; bonus proyek milik <strong class="text-dark">{{ $crew['nama'] }}</strong> ({{ $crew['id_karyawan'] }}).
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-2" style="background-color: #E0F2F1; color: #006A6A;">
                <span class="material-symbols-rounded me-1" style="font-size: 15px;">visibility</span>
                Lihat Milik Sendiri (Read-Only)
            </span>
            <span class="badge rounded-pill px-3 py-2" style="background-color: #EDF2FA; color: #0B57D0;">
                Hitung: Manajer • Bayar: Keuangan
            </span>
        </div>
    </div>

    {{-- Hero Card Periode Berjalan (Gaya Material 3 dari webPrototype.html) --}}
    <section class="kru-hero-card p-4 p-md-5" aria-label="Ringkasan Upah Periode Berjalan">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge rounded-pill text-uppercase fw-bold px-3 py-2"
                      style="background-color: rgba(255,255,255,0.16); color: #FFFFFF; letter-spacing: 0.05em;">
                    Periode Aktif • {{ $activePeriod['periode'] }}
                </span>
                <span class="badge rounded-pill px-3 py-2" style="background-color: rgba(255,255,255,0.14); color: #D3E3FD;">
                    #{{ $activePeriod['id_upah'] }}
                </span>
            </div>

            <span class="kru-badge {{ $activePeriod['status_bayar'] === 'Dibayar' ? 'kru-pay-badge-paid' : 'kru-pay-badge-pending' }}">
                <span class="material-symbols-rounded" style="font-size: 16px;">
                    {{ $activePeriod['status_bayar'] === 'Dibayar' ? 'check_circle' : 'schedule' }}
                </span>
                <span>{{ $activePeriod['status_bayar'] }}</span>
            </span>
        </div>

        <div class="row g-3 align-items-end mb-3">
            <div class="col-12 col-lg-7">
                <div class="kru-hero-subtitle small fw-medium">Estimasi Total Diterima Periode Ini</div>
                <div id="heroTotalPayroll" class="font-display fw-bold display-6 text-white mt-1">
                    Rp {{ number_format($activePeriod['upah'] + $activePeriod['bonus'], 0, ',', '.') }}
                </div>
                <div class="kru-hero-subtitle mt-1" style="font-size: 12px;">
                    Rekening Tujuan: {{ $payrollSummary['rekening_tujuan'] }}
                </div>
            </div>
            <div class="col-12 col-lg-5 d-flex justify-content-lg-end">
                <button type="button"
                        class="kru-btn kru-btn-light flex-grow-1 flex-lg-grow-0"
                        onclick="openPayrollSlipModal('{{ $activePeriod['id_upah'] }}')">
                    <span class="material-symbols-rounded" style="font-size: 19px;">receipt_long</span>
                    <span>Lihat Slip Periode Ini</span>
                </button>
            </div>
        </div>

        {{-- 3 Metrik Utama Periode Berjalan (1 Kolom di HP) --}}
        <div class="row g-2 mb-3">
            <div class="col-12 col-sm-4">
                <div class="kru-pay-metric-box h-100">
                    <div class="kru-hero-subtitle" style="font-size: 12px;">Upah Pokok</div>
                    <div class="font-display fw-bold fs-5 text-white mt-1">
                        Rp {{ number_format($activePeriod['upah'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="kru-pay-metric-box h-100">
                    <div class="kru-hero-subtitle" style="font-size: 12px;">Bonus Proyek Disetujui</div>
                    <div id="heroBonusAmount" class="font-display fw-bold fs-5 text-white mt-1">
                        Rp {{ number_format($activePeriod['bonus'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="kru-pay-metric-box h-100">
                    <div class="kru-hero-subtitle" style="font-size: 12px;">Jadwal / Tanggal Bayar</div>
                    <div class="font-display fw-bold fs-6 text-white mt-1">
                        {{ $activePeriod['tanggal_bayar'] }}
                    </div>
                </div>
            </div>
        </div>

        <div class="p-3 rounded-4" style="background-color: rgba(4, 30, 73, 0.45); border: 1px solid rgba(211, 227, 253, 0.25);">
            <div class="d-flex align-items-start gap-2">
                <span class="material-symbols-rounded" style="font-size: 18px; color: #C2E7FF;">info</span>
                <span class="small text-white">{{ $payrollSummary['catatan_alur'] }}</span>
            </div>
        </div>
    </section>

    {{-- Panel Simulasi Pengujian UI: Pengaruh Status Tugas PRD & Armada terhadap Bonus --}}
    <section class="kru-card p-3 p-sm-4" aria-label="Simulasi Bonus Tugas Lapangan">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="material-symbols-rounded" style="font-size: 18px; color: #0B57D0;">tune</span>
                    <h2 class="font-display fw-semibold small text-uppercase mb-0" style="letter-spacing: 0.04em; color: #0B57D0;">
                        Simulasi Dampak Status Tugas &amp; Armada ke Bonus (UI)
                    </h2>
                </div>
                <p class="text-secondary mb-0" style="font-size: 12px;">
                    Ubah status tugas aktif <strong>#ORD-042</strong> ke <code>Kembali</code> untuk melihat bonus proyek (+Rp 150.000) masuk ke total penerimaan, serta uji mode dengan/tanpa armada.
                </p>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
                <button type="button"
                        id="btnPayWithArmada"
                        class="kru-btn kru-btn-primary"
                        onclick="setPayrollSimArmada(true)">
                    <span class="material-symbols-rounded" style="font-size: 18px;">local_shipping</span>
                    <span>Dengan Armada (B 1234 CD)</span>
                </button>
                <button type="button"
                        id="btnPayWithoutArmada"
                        class="kru-btn kru-btn-outline"
                        onclick="setPayrollSimArmada(false)">
                    <span class="material-symbols-rounded" style="font-size: 18px;">directions_walk</span>
                    <span>Tanpa Armada</span>
                </button>
            </div>
        </div>

        <div class="p-3 rounded-4 border mb-3" style="background-color: #F8FAFD;">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge rounded-pill text-bg-light border text-dark fw-semibold">
                        #ORD-042 • Pernikahan Risa &amp; Aldi
                    </span>
                    <span id="paySimArmadaChip" class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary">
                        <span class="material-symbols-rounded me-1" style="font-size: 13px;">local_shipping</span>
                        <span>Armada B 1234 CD</span>
                    </span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <x-kru.status-badge id="paySimStatusBadge" status="Dijadwalkan" :statusFlow="$statusFlow" />
                    <span id="paySimBonusStateChip" class="badge rounded-pill px-3 py-2" style="background-color: #FEF7E0; color: #8A4B00;">
                        Bonus Rp 150.000: Menunggu Kembali
                    </span>
                </div>
            </div>
        </div>

        <x-kru.status-stepper
            :statusFlow="$statusFlow"
            currentStatus="Dijadwalkan"
            onSelectFn="setPayrollSimStatus"
            idPrefix="payStage"
            counterId="payStageCounter"
            title="Simulasi Tahap Tugas #ORD-042"
            subtitle="Bonus tugas baru disetujui setelah status mencapai tahap Kembali."
        />
    </section>

    {{-- 3 Kartu Ringkasan Akumulasi Milik Sendiri --}}
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="kru-card p-3 p-sm-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">Total Sudah Dibayar</span>
                    <span class="material-symbols-rounded" style="color: #137333;">account_balance_wallet</span>
                </div>
                <div class="font-display fw-bold h4 mb-1" style="color: #137333;">
                    Rp {{ number_format($totalPaidAll, 0, ',', '.') }}
                </div>
                <div class="text-secondary" style="font-size: 12px;">
                    Dari {{ collect($payrollHistory)->where('status_bayar', 'Dibayar')->count() }} periode lunas
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="kru-card p-3 p-sm-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">Menunggu Pembayaran</span>
                    <span class="material-symbols-rounded" style="color: #8A4B00;">pending_actions</span>
                </div>
                <div id="summaryPendingAmount" class="font-display fw-bold h4 mb-1" style="color: #8A4B00;">
                    Rp {{ number_format($totalPendingAll, 0, ',', '.') }}
                </div>
                <div class="text-secondary" style="font-size: 12px;">
                    Periode {{ $activePeriod['periode'] }} (terjadwal)
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="kru-card p-3 p-sm-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">Akumulasi Bonus Proyek</span>
                    <span class="material-symbols-rounded" style="color: #0B57D0;">workspace_premium</span>
                </div>
                <div id="summaryTotalBonus" class="font-display fw-bold h4 mb-1" style="color: #0B57D0;">
                    Rp {{ number_format($totalBonusAll, 0, ',', '.') }}
                </div>
                <div class="text-secondary" style="font-size: 12px;">
                    Total bonus dari {{ count($payrollHistory) }} periode tercatat
                </div>
            </div>
        </div>
    </div>

    {{-- Riwayat Slip Upah per Periode (Tabel di Desktop, Kartu 1 Kolom di HP) --}}
    <section class="kru-card p-3 p-sm-4" aria-label="Daftar Riwayat Slip Upah">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-3">
            <div>
                <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                    Daftar Riwayat Upah &amp; Bonus per Periode
                </h2>
                <p class="text-secondary mb-0" style="font-size: 12px;">
                    Ketuk "Detail Slip" untuk melihat rincian tugas dan bukti status pembayaran.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="kru-filter-chip is-active" data-pay-filter="ALL" onclick="filterPayrollStatus('ALL')">
                    <span>Semua ({{ count($payrollHistory) }})</span>
                </button>
                <button type="button" class="kru-filter-chip" data-pay-filter="Dibayar" onclick="filterPayrollStatus('Dibayar')">
                    <span class="material-symbols-rounded" style="font-size: 16px;">check_circle</span>
                    <span>Dibayar</span>
                </button>
                <button type="button" class="kru-filter-chip" data-pay-filter="Menunggu Pembayaran" onclick="filterPayrollStatus('Menunggu Pembayaran')">
                    <span class="material-symbols-rounded" style="font-size: 16px;">schedule</span>
                    <span>Menunggu</span>
                </button>
            </div>
        </div>

        {{-- Tampilan Tabel Desktop (>= 768 px) --}}
        <div class="table-responsive d-none d-md-block">
            <table class="table kru-table-clean mb-0">
                <thead>
                    <tr>
                        <th>ID Slip</th>
                        <th>Periode</th>
                        <th class="text-center">Tugas Selesai</th>
                        <th>Upah Pokok</th>
                        <th>Bonus Proyek</th>
                        <th>Total Diterima</th>
                        <th>Status Bayar</th>
                        <th>Tanggal Bayar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payrollHistory as $slip)
                        @php
                            $isPaid = $slip['status_bayar'] === 'Dibayar';
                            $searchSlip = strtolower($slip['id_upah'] . ' ' . $slip['periode'] . ' ' . $slip['status_bayar']);
                        @endphp
                        <tr class="kru-searchable-task payroll-row-item"
                            data-pay-status="{{ $slip['status_bayar'] }}"
                            data-search-text="{{ $searchSlip }}">
                            <td class="fw-bold" style="color: #0B57D0;">#{{ $slip['id_upah'] }}</td>
                            <td class="fw-semibold text-dark">{{ $slip['periode'] }}</td>
                            <td class="text-center">
                                <span id="tableJobs-{{ $slip['id_upah'] }}" class="badge rounded-pill" style="background-color: #EDF2FA; color: #0B57D0;">
                                    {{ $slip['jumlah_tugas_selesai'] }} tugas
                                </span>
                            </td>
                            <td>Rp {{ number_format($slip['upah'], 0, ',', '.') }}</td>
                            <td id="tableBonus-{{ $slip['id_upah'] }}" class="fw-semibold text-dark">
                                Rp {{ number_format($slip['bonus'], 0, ',', '.') }}
                            </td>
                            <td id="tableTotal-{{ $slip['id_upah'] }}" class="font-display fw-bold" style="color: #137333;">
                                Rp {{ number_format($slip['upah'] + $slip['bonus'], 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="kru-badge {{ $isPaid ? 'kru-pay-badge-paid' : 'kru-pay-badge-pending' }}">
                                    {{ $slip['status_bayar'] }}
                                </span>
                            </td>
                            <td class="text-secondary small">{{ $slip['tanggal_bayar'] }}</td>
                            <td class="text-end">
                                <button type="button"
                                        class="kru-btn kru-btn-outline"
                                        onclick="openPayrollSlipModal('{{ $slip['id_upah'] }}')">
                                    <span class="material-symbols-rounded" style="font-size: 17px;">receipt_long</span>
                                    <span>Detail Slip</span>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Tampilan Daftar Kartu 1 Kolom di HP (< 768 px, aman mulai 360 px) --}}
        <div class="d-md-none d-flex flex-column gap-3">
            @foreach ($payrollHistory as $slip)
                @php
                    $isPaid = $slip['status_bayar'] === 'Dibayar';
                    $searchSlip = strtolower($slip['id_upah'] . ' ' . $slip['periode'] . ' ' . $slip['status_bayar']);
                @endphp
                <article class="kru-card p-3 kru-searchable-task payroll-card-item"
                         data-pay-status="{{ $slip['status_bayar'] }}"
                         data-search-text="{{ $searchSlip }}">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                        <div>
                            <div class="fw-bold small" style="color: #0B57D0;">#{{ $slip['id_upah'] }}</div>
                            <h3 class="font-display fw-bold fs-6 text-dark mb-0">{{ $slip['periode'] }}</h3>
                        </div>
                        <span class="kru-badge {{ $isPaid ? 'kru-pay-badge-paid' : 'kru-pay-badge-pending' }}">
                            {{ $slip['status_bayar'] }}
                        </span>
                    </div>

                    <div class="p-2 px-3 rounded-3 bg-light border mb-3 d-flex flex-column gap-1 small">
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-secondary">Upah Pokok</span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($slip['upah'], 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-secondary">Bonus (<span id="cardJobs-{{ $slip['id_upah'] }}">{{ $slip['jumlah_tugas_selesai'] }}</span> tugas)</span>
                            <span id="cardBonus-{{ $slip['id_upah'] }}" class="fw-semibold text-dark">
                                Rp {{ number_format($slip['bonus'], 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between gap-2 pt-1 border-top">
                            <span class="fw-semibold text-dark">Total Diterima</span>
                            <span id="cardTotal-{{ $slip['id_upah'] }}" class="font-display fw-bold" style="color: #137333;">
                                Rp {{ number_format($slip['upah'] + $slip['bonus'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="small text-secondary mb-2">
                        {{ $slip['tanggal_bayar'] }}
                    </div>

                    <button type="button"
                            class="kru-btn kru-btn-outline w-100"
                            onclick="openPayrollSlipModal('{{ $slip['id_upah'] }}')">
                        <span class="material-symbols-rounded" style="font-size: 18px;">receipt_long</span>
                        <span>Lihat Detail Slip</span>
                    </button>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Rincian Bonus Tugas Periode Berjalan (Menampilkan Dengan & Tanpa Armada) --}}
    <section class="kru-card p-3 p-sm-4" aria-label="Rincian Bonus Tugas Periode Ini">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                    Rincian Bonus per Tugas ({{ $activePeriod['periode'] }})
                </h2>
                <p class="text-secondary mb-0" style="font-size: 12px;">
                    Penugasan milik {{ $crew['nama'] }} yang sudah selesai dan yang masih berjalan.
                </p>
            </div>
            <span class="badge rounded-pill px-3 py-2" style="background-color: #EDF2FA; color: #0B57D0;">
                {{ count($activePeriod['rincian_tugas']) }} penugasan
            </span>
        </div>

        <div class="row g-3">
            @foreach ($activePeriod['rincian_tugas'] as $taskItem)
                @php
                    $isSimTask = !empty($taskItem['is_simulated_task']);
                @endphp
                <div class="col-12 col-md-6 kru-searchable-task"
                     data-search-text="{{ strtolower($taskItem['id_pesanan'] . ' ' . $taskItem['judul_acara'] . ' ' . $taskItem['info_armada']) }}">
                    <article class="kru-card p-3 h-100 d-flex flex-column justify-content-between gap-2">
                        <div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="badge rounded-pill text-bg-light border text-secondary fw-semibold">
                                        #{{ $taskItem['id_pesanan'] }}
                                    </span>
                                    <span @if($isSimTask) id="simTaskArmadaBadge" @endif
                                          class="badge rounded-pill {{ $taskItem['memiliki_armada'] ? 'text-bg-primary bg-opacity-10 text-primary' : 'bg-light text-secondary border' }}">
                                        <span class="material-symbols-rounded me-1" style="font-size: 13px;">
                                            {{ $taskItem['memiliki_armada'] ? 'local_shipping' : 'directions_walk' }}
                                        </span>
                                        <span>{{ $taskItem['info_armada'] }}</span>
                                    </span>
                                </div>
                                <x-kru.status-badge
                                    id="{{ $isSimTask ? 'simTaskStatusBadge' : null }}"
                                    :status="$taskItem['status_tugas']"
                                    :statusFlow="$statusFlow"
                                />
                            </div>

                            <h3 class="font-display fw-semibold fs-6 text-dark mb-1">
                                {{ $taskItem['judul_acara'] }}
                            </h3>
                            <p class="text-secondary mb-2" style="font-size: 12px;">
                                {{ $taskItem['tanggal'] }} • Peran: {{ $taskItem['peran'] }}
                            </p>
                        </div>

                        <div class="pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div>
                                <div class="font-display fw-bold small" style="color: #137333;">
                                    + Rp {{ number_format($taskItem['bonus_nominal'], 0, ',', '.') }}
                                </div>
                                <div @if($isSimTask) id="simTaskBonusLabel" @endif
                                     class="text-secondary"
                                     style="font-size: 11px;">
                                    {{ $taskItem['status_bonus'] }}
                                </div>
                            </div>

                            @if (!empty($taskItem['id_jadwal']))
                                <a href="{{ route('kru.tugas.detail', ['id' => $taskItem['id_jadwal']]) }}"
                                   class="kru-btn kru-btn-outline">
                                    <span class="material-symbols-rounded" style="font-size: 17px;">assignment</span>
                                    <span>Detail Tugas</span>
                                </a>
                            @endif
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </section>

</div>

{{-- Modal Detail Slip Upah & Bonus --}}
<div class="modal fade" id="payrollSlipModal" tabindex="-1" aria-labelledby="payrollSlipModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <div>
                    <div id="modalSlipCode" class="fw-bold" style="font-size: 11px; color: #0B57D0;">#UPH-2026-12</div>
                    <h3 class="modal-title font-display fw-semibold fs-5 text-dark" id="payrollSlipModalLabel">
                        Rincian Slip Upah &amp; Bonus
                    </h3>
                </div>
                <button type="button" class="btn-close kru-touch-target" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4 d-flex flex-column gap-3">
                <div class="p-3 rounded-4 border bg-light bg-opacity-50 d-flex flex-column gap-2 small">
                    <div class="d-flex justify-content-between gap-2">
                        <span class="text-secondary">Nama / ID Kru</span>
                        <span class="fw-semibold text-dark">{{ $crew['nama'] }} ({{ $crew['id_karyawan'] }})</span>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <span class="text-secondary">Periode</span>
                        <span id="modalSlipPeriode" class="fw-semibold text-dark">-</span>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <span class="text-secondary">Status Pembayaran</span>
                        <span id="modalSlipStatus" class="fw-semibold">-</span>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <span class="text-secondary">Tanggal &amp; Metode Bayar</span>
                        <span id="modalSlipMethod" class="fw-semibold text-dark text-end">-</span>
                    </div>
                </div>

                <div class="p-3 rounded-4 border d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between small">
                        <span class="text-secondary">Upah Pokok</span>
                        <span id="modalSlipBase" class="fw-semibold text-dark">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-secondary">Total Bonus Proyek</span>
                        <span id="modalSlipBonus" class="fw-semibold text-dark">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between pt-2 border-top font-display fw-bold fs-6" style="color: #137333;">
                        <span>Total Diterima</span>
                        <span id="modalSlipTotal">Rp 0</span>
                    </div>
                </div>

                <div>
                    <h4 class="font-display fw-semibold small text-uppercase text-secondary mb-2">
                        Rincian Penugasan Periode Ini
                    </h4>
                    <div id="modalSlipTasks" class="d-flex flex-column gap-2"></div>
                </div>

                <p id="modalSlipNote" class="small text-secondary mb-0 p-3 rounded-3 bg-light border"></p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="kru-btn kru-btn-primary w-100" data-bs-dismiss="modal">Tutup Rincian</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const KRU_STATUS_FLOW = @json($statusFlow);
    const PAYROLL_DATA = @json($payrollHistory);
    const BASE_ACTIVE_BONUS = {{ (int) $activePeriod['bonus'] }};
    const BASE_ACTIVE_JOBS = {{ (int) $activePeriod['jumlah_tugas_selesai'] }};
    const SIMULATED_TASK_BONUS = 150000;
    const BASE_PAID_TOTAL = {{ (int) $totalPaidAll }};
    const BASE_ALL_BONUS = {{ (int) $totalBonusAll }};

    const paySimState = {
        status: 'Dijadwalkan',
        withArmada: true,
        filterStatus: 'ALL',
    };

    function formatRupiahId(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    function renderPayrollSimulation() {
        const current = KRU_STATUS_FLOW[paySimState.status];
        if (!current) return;

        const isReturned = paySimState.status === 'Kembali';
        const extraBonus = isReturned ? SIMULATED_TASK_BONUS : 0;
        const activeSlip = PAYROLL_DATA[0];
        const newBonus = BASE_ACTIVE_BONUS + extraBonus;
        const newTotal = activeSlip.upah + newBonus;
        const newJobs = BASE_ACTIVE_JOBS + (isReturned ? 1 : 0);

        activeSlip.bonus = newBonus;
        activeSlip.jumlah_tugas_selesai = newJobs;

        const simTaskRow = activeSlip.rincian_tugas.find((t) => t.is_simulated_task);
        if (simTaskRow) {
            simTaskRow.status_tugas = paySimState.status;
            simTaskRow.memiliki_armada = paySimState.withArmada;
            simTaskRow.info_armada = paySimState.withArmada ? 'Armada B 1234 CD' : 'Tanpa Armada';
            simTaskRow.status_bonus = isReturned ? 'Disetujui (Siap Cair)' : 'Estimasi (Menunggu Kembali)';
        }

        // Update Hero & Ringkasan
        document.getElementById('heroTotalPayroll').textContent = formatRupiahId(newTotal);
        document.getElementById('heroBonusAmount').textContent = formatRupiahId(newBonus);
        document.getElementById('summaryPendingAmount').textContent = formatRupiahId(newTotal);
        document.getElementById('summaryTotalBonus').textContent = formatRupiahId(BASE_ALL_BONUS + extraBonus);

        // Update baris tabel & kartu HP periode aktif
        const idUpah = activeSlip.id_upah;
        const setEl = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        };
        setEl(`tableJobs-${idUpah}`, `${newJobs} tugas`);
        setEl(`tableBonus-${idUpah}`, formatRupiahId(newBonus));
        setEl(`tableTotal-${idUpah}`, formatRupiahId(newTotal));
        setEl(`cardJobs-${idUpah}`, `${newJobs}`);
        setEl(`cardBonus-${idUpah}`, formatRupiahId(newBonus));
        setEl(`cardTotal-${idUpah}`, formatRupiahId(newTotal));

        // Update badge simulasi pada panel & kartu rincian #ORD-042
        const simBadge = document.getElementById('paySimStatusBadge');
        simBadge.className = `kru-badge kru-badge-${current.badge_variant}`;
        simBadge.innerHTML = `<span class="material-symbols-rounded" style="font-size: 16px;">${current.icon}</span><span>${current.label}</span>`;

        const simTaskStatusBadge = document.getElementById('simTaskStatusBadge');
        if (simTaskStatusBadge) {
            simTaskStatusBadge.className = `kru-badge kru-badge-${current.badge_variant}`;
            simTaskStatusBadge.innerHTML = `<span class="material-symbols-rounded" style="font-size: 16px;">${current.icon}</span><span>${current.label}</span>`;
        }

        const simBonusChip = document.getElementById('paySimBonusStateChip');
        const simTaskBonusLabel = document.getElementById('simTaskBonusLabel');
        if (isReturned) {
            simBonusChip.style.backgroundColor = '#E6F4EA';
            simBonusChip.style.color = '#137333';
            simBonusChip.textContent = 'Bonus Rp 150.000: Disetujui & Masuk Slip';
            if (simTaskBonusLabel) simTaskBonusLabel.textContent = 'Disetujui (Siap Cair)';
        } else {
            simBonusChip.style.backgroundColor = '#FEF7E0';
            simBonusChip.style.color = '#8A4B00';
            simBonusChip.textContent = 'Bonus Rp 150.000: Menunggu Kembali';
            if (simTaskBonusLabel) simTaskBonusLabel.textContent = 'Estimasi (Tugas Aktif)';
        }

        // Update tampilan Dengan / Tanpa Armada
        document.getElementById('btnPayWithArmada').className =
            paySimState.withArmada ? 'kru-btn kru-btn-primary' : 'kru-btn kru-btn-outline';
        document.getElementById('btnPayWithoutArmada').className =
            !paySimState.withArmada ? 'kru-btn kru-btn-primary' : 'kru-btn kru-btn-outline';

        const armadaHtml = paySimState.withArmada
            ? `<span class="material-symbols-rounded me-1" style="font-size: 13px;">local_shipping</span><span>Armada B 1234 CD</span>`
            : `<span class="material-symbols-rounded me-1" style="font-size: 13px;">directions_walk</span><span>Tanpa Armada</span>`;

        const simArmadaChip = document.getElementById('paySimArmadaChip');
        simArmadaChip.className = paySimState.withArmada
            ? 'badge rounded-pill text-bg-primary bg-opacity-10 text-primary'
            : 'badge rounded-pill bg-light text-secondary border';
        simArmadaChip.innerHTML = armadaHtml;

        const simTaskArmadaBadge = document.getElementById('simTaskArmadaBadge');
        if (simTaskArmadaBadge) {
            simTaskArmadaBadge.className = simArmadaChip.className;
            simTaskArmadaBadge.innerHTML = armadaHtml;
        }

        // Update stepper 5 tahap
        document.getElementById('payStageCounter').textContent = current.urutan;
        Object.entries(KRU_STATUS_FLOW).forEach(([kode, step]) => {
            const btn = document.getElementById(`payStage-${kode}`);
            if (!btn) return;
            const icon = btn.querySelector('.stage-card-icon');
            const sub = btn.querySelector('.stage-card-sub');

            btn.classList.remove('is-active', 'is-done');
            if (kode === paySimState.status) {
                btn.classList.add('is-active');
                icon.textContent = 'check_circle';
                icon.style.color = '#0B57D0';
                sub.textContent = 'Status saat ini';
            } else if (step.urutan < current.urutan) {
                btn.classList.add('is-done');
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

    function setPayrollSimStatus(newStatus) {
        if (!KRU_STATUS_FLOW[newStatus]) return;
        paySimState.status = newStatus;
        renderPayrollSimulation();
        window.showKruToast(
            newStatus === 'Kembali'
                ? 'Tugas #ORD-042 mencapai Kembali: estimasi bonus +Rp 150.000 masuk ke periode aktif.'
                : `Simulasi status #ORD-042: ${KRU_STATUS_FLOW[newStatus].label}`,
            newStatus === 'Kembali' ? 'workspace_premium' : 'check_circle'
        );
    }

    function setPayrollSimArmada(withArmada) {
        paySimState.withArmada = withArmada;
        renderPayrollSimulation();
        window.showKruToast(
            withArmada
                ? 'Simulasi #ORD-042: Dengan Armada (B 1234 CD).'
                : 'Simulasi #ORD-042: Tanpa Penugasan Armada.',
            withArmada ? 'local_shipping' : 'directions_walk'
        );
    }

    function filterPayrollStatus(status) {
        paySimState.filterStatus = status;
        document.querySelectorAll('[data-pay-filter]').forEach((btn) => {
            btn.classList.toggle('is-active', btn.getAttribute('data-pay-filter') === status);
        });

        document.querySelectorAll('.payroll-row-item, .payroll-card-item').forEach((el) => {
            const itemStatus = el.getAttribute('data-pay-status');
            const hide = status !== 'ALL' && itemStatus !== status;
            el.classList.toggle('d-none', hide);
        });
    }

    function openPayrollSlipModal(idUpah) {
        const slip = PAYROLL_DATA.find((item) => item.id_upah === idUpah);
        if (!slip) return;

        document.getElementById('modalSlipCode').textContent = `#${slip.id_upah} • SLIP UPAH KRU`;
        document.getElementById('modalSlipPeriode').textContent = slip.periode;
        document.getElementById('modalSlipStatus').textContent = slip.status_bayar;
        document.getElementById('modalSlipStatus').style.color = slip.status_bayar === 'Dibayar' ? '#137333' : '#8A4B00';
        document.getElementById('modalSlipMethod').textContent = `${slip.tanggal_bayar} • ${slip.metode_bayar}`;
        document.getElementById('modalSlipBase').textContent = formatRupiahId(slip.upah);
        document.getElementById('modalSlipBonus').textContent = formatRupiahId(slip.bonus);
        document.getElementById('modalSlipTotal').textContent = formatRupiahId(slip.upah + slip.bonus);
        document.getElementById('modalSlipNote').textContent = slip.catatan;

        const tasksHtml = (slip.rincian_tugas || []).map((t) => {
            const st = KRU_STATUS_FLOW[t.status_tugas] || { label: t.status_tugas, badge_variant: 'scheduled' };
            return `
                <div class="p-2 px-3 rounded-3 border bg-white d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                    <div class="min-w-0">
                        <div class="fw-semibold small text-dark">#${t.id_pesanan} — ${t.judul_acara}</div>
                        <div class="text-secondary" style="font-size: 12px;">
                            ${t.tanggal} • ${t.peran} • ${t.info_armada}
                        </div>
                    </div>
                    <div class="text-sm-end flex-shrink-0">
                        <div class="fw-bold small" style="color: #137333;">+ ${formatRupiahId(t.bonus_nominal)}</div>
                        <span class="kru-badge kru-badge-${st.badge_variant}" style="font-size: 10px; padding: 2px 8px;">${st.label}</span>
                    </div>
                </div>
            `;
        }).join('');

        document.getElementById('modalSlipTasks').innerHTML = tasksHtml;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('payrollSlipModal')).show();
    }

    document.addEventListener('DOMContentLoaded', renderPayrollSimulation);
</script>
@endpush
