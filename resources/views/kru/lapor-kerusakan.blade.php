@extends('layouts.kru')

@section('title', 'Laporan Kerusakan & Kehilangan — CV Darul Field Crew Portal')

@section('content')
@php
    $defaultTask = $schedules[0];
    $defaultStatusInfo = $statusFlow[$defaultTask['status']] ?? $statusFlow['Dijadwalkan'];
@endphp

<div class="d-flex flex-column gap-4">

    {{-- Header Halaman --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h1 class="font-display fw-bold h3 text-dark mb-1">
                Laporan Kerusakan &amp; Kehilangan
            </h1>
            <p class="text-secondary small mb-0">
                Buat laporan kondisi barang kapan saja selama penugasan dan pantau tindak lanjutnya.
            </p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-2" style="background-color: #FCE8E6; color: #B3261E;">
                <span class="material-symbols-rounded me-1" style="font-size: 16px;">report_problem</span>
                <span id="summaryTotalBadge">{{ count($damageReports) }} Laporan Tercatat</span>
            </span>
            <span class="badge rounded-pill px-3 py-2" style="background-color: #FEF7E0; color: #8A4B00;">
                <span id="summaryPendingBadge">{{ collect($damageReports)->where('status', 'Menunggu_Tindaklanjut')->count() }} Menunggu Gudang</span>
            </span>
        </div>
    </div>

    {{-- Panel Simulasi Uji Alur Penugasan (5 Status PRD & Opsi Dengan/Tanpa Armada) --}}
    <section class="kru-card p-3 p-sm-4" aria-label="Simulasi Konteks Penugasan Saat Melapor">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="material-symbols-rounded" style="font-size: 18px; color: #0B57D0;">tune</span>
                    <h2 class="font-display fw-semibold small text-uppercase mb-0" style="letter-spacing: 0.04em; color: #0B57D0;">
                        Simulasi Konteks Tugas Saat Melapor (UI)
                    </h2>
                </div>
                <p class="text-secondary mb-0" style="font-size: 12px;">
                    Kru dapat melapor di tahap mana saja. Uji perubahan status tugas dan mode penugasan armada di bawah ini.
                </p>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
                <button type="button"
                        id="btnDmgWithArmada"
                        class="kru-btn {{ $defaultTask['memiliki_armada'] ? 'kru-btn-primary' : 'kru-btn-outline' }}"
                        onclick="setDamageSimArmada(true)">
                    <span class="material-symbols-rounded" style="font-size: 18px;">local_shipping</span>
                    <span>Dengan Armada</span>
                </button>
                <button type="button"
                        id="btnDmgWithoutArmada"
                        class="kru-btn {{ $defaultTask['memiliki_armada'] ? 'kru-btn-outline' : 'kru-btn-primary' }}"
                        onclick="setDamageSimArmada(false)">
                    <span class="material-symbols-rounded" style="font-size: 18px;">directions_walk</span>
                    <span>Tanpa Armada</span>
                </button>
            </div>
        </div>

        {{-- Info Tugas Terpilih & Instruksi Ringkas --}}
        <div class="p-3 rounded-4 border mb-3" style="background-color: #F8FAFD;">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-2">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span id="simTaskOrderBadge" class="badge rounded-pill text-bg-light border text-dark fw-semibold">
                        #{{ $defaultTask['id_pesanan'] }} • {{ $defaultTask['judul_acara'] }}
                    </span>
                    <span id="simTaskArmadaBadge" class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary">
                        <span class="material-symbols-rounded me-1" style="font-size: 13px;">local_shipping</span>
                        <span>Armada {{ $defaultTask['armada']['plat_nomor'] ?? '-' }}</span>
                    </span>
                </div>
                <div class="flex-shrink-0">
                    <x-kru.status-badge id="simTaskStatusBadge" :status="$defaultTask['status']" :statusFlow="$statusFlow" />
                </div>
            </div>
            <div id="simTaskInstruction" class="small text-secondary">
                {{ $defaultTask['memiliki_armada'] ? $defaultStatusInfo['instruksi_dengan_armada'] : $defaultStatusInfo['instruksi_tanpa_armada'] }}
            </div>
        </div>

        {{-- Reusable Stepper 5 Tahap PRD --}}
        <x-kru.status-stepper
            :statusFlow="$statusFlow"
            :currentStatus="$defaultTask['status']"
            onSelectFn="setDamageSimStatus"
            idPrefix="dmgStage"
            counterId="dmgStageCounter"
            title="Tahap Penugasan Saat Kejadian"
            subtitle="Pilih tahap untuk mensimulasikan konteks laporan kerusakan pada siklus status PRD."
        />
    </section>

    {{-- Grid Utama: Form Lapor (Kiri / Atas di HP) & Daftar Laporan Kru (Kanan / Bawah di HP) --}}
    <div class="row g-4 align-items-start">

        {{-- Kolom Form Pelaporan --}}
        <div class="col-12 col-lg-5">
            <section id="damageFormSection" class="kru-card p-3 p-sm-4" aria-label="Form Pelaporan Kerusakan dan Kehilangan">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="material-symbols-rounded" style="font-size: 22px; color: #B3261E;">add_alert</span>
                    <h2 class="font-display fw-bold fs-5 text-dark mb-0">
                        Form Lapor Kerusakan / Kehilangan
                    </h2>
                </div>
                <p class="text-secondary small mb-3">
                    Isi sesuai kondisi aktual di lapangan. Laporan otomatis tercatat atas nama {{ $crew['nama'] }}.
                </p>

                <form id="damageReportForm" class="d-flex flex-column gap-3" onsubmit="submitNewDamageReport(event)">
                    <div>
                        <label for="dmgTaskSelect" class="form-label small fw-semibold text-dark">
                            1. Pilih Penugasan / Pesanan Terkait
                        </label>
                        <select id="dmgTaskSelect"
                                class="form-select"
                                style="min-height: 44px;"
                                onchange="handleTaskSelectChange(this.value)"
                                required>
                            @foreach ($schedules as $sch)
                                <option value="{{ $sch['id_jadwal'] }}">
                                    #{{ $sch['id_pesanan'] }} — {{ $sch['judul_acara'] }} ({{ $sch['memiliki_armada'] ? 'Armada ' . $sch['armada']['plat_nomor'] : 'Tanpa Armada' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="dmgItemSelect" class="form-label small fw-semibold text-dark">
                            2. Pilih Barang dari Loading List Tugas
                        </label>
                        <select id="dmgItemSelect" class="form-select" style="min-height: 44px;" required></select>
                    </div>

                    <div class="row g-2">
                        <div class="col-12 col-sm-5">
                            <label for="dmgQtyInput" class="form-label small fw-semibold text-dark">
                                3. Jumlah Unit
                            </label>
                            <input id="dmgQtyInput"
                                   type="number"
                                   min="1"
                                   step="1"
                                   value="1"
                                   class="form-control fw-semibold"
                                   style="min-height: 44px;"
                                   required>
                        </div>
                        <div class="col-12 col-sm-7">
                            <label for="dmgConditionSelect" class="form-label small fw-semibold text-dark">
                                4. Jenis &amp; Kondisi Masalah
                            </label>
                            <select id="dmgConditionSelect" class="form-select" style="min-height: 44px;" required>
                                @foreach ($damageMeta['jenis_options'] as $opt)
                                    <option value="{{ $opt['kode'] }}|{{ $opt['kondisi_label'] }}">
                                        {{ $opt['kondisi_label'] }} ({{ ucfirst($opt['kode']) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="dmgDescInput" class="form-label small fw-semibold text-dark">
                            5. Kronologi / Keterangan Singkat
                        </label>
                        <textarea id="dmgDescInput"
                                  rows="3"
                                  class="form-control"
                                  placeholder="Contoh: Rangka penyangga melengkung saat pembongkaran di area taman..."
                                  required></textarea>
                    </div>

                    <div>
                        <label for="dmgPhotoInput" class="form-label small fw-semibold text-dark">
                            6. Foto Bukti Lapangan (Kamera HP / Galeri)
                        </label>
                        <div class="kru-upload-zone">
                            <span class="material-symbols-rounded mb-1" style="font-size: 32px; color: #0B57D0;">add_a_photo</span>
                            <div class="small fw-semibold text-dark mb-1">Ambil Foto Langsung dari HP</div>
                            <div class="text-secondary mb-2" style="font-size: 12px;">
                                Mendukung kamera belakang smartphone atau unggah file gambar.
                            </div>
                            <input id="dmgPhotoInput"
                                   type="file"
                                   accept="image/*"
                                   capture="environment"
                                   class="form-control"
                                   style="min-height: 44px;"
                                   onchange="previewDamageFormPhoto(this)">
                        </div>

                        <div id="dmgPhotoPreviewWrap" class="d-none mt-2 p-2 rounded-3 border bg-light bg-opacity-50 d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <img id="dmgPhotoPreviewImg" src="" alt="Preview foto kerusakan" class="kru-photo-thumb">
                                <div class="min-w-0">
                                    <div id="dmgPhotoPreviewName" class="small fw-semibold text-dark text-truncate"></div>
                                    <div class="text-secondary" style="font-size: 11px;">Siap dilampirkan ke laporan</div>
                                </div>
                            </div>
                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary rounded-pill kru-touch-target"
                                    onclick="clearDamageFormPhoto()"
                                    aria-label="Hapus foto preview">
                                <span class="material-symbols-rounded" style="font-size: 18px;">close</span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="kru-btn kru-btn-danger w-100 mt-1">
                        <span class="material-symbols-rounded" style="font-size: 20px;">send</span>
                        <span>Kirim Laporan ke Manajer &amp; Gudang</span>
                    </button>
                </form>
            </section>
        </div>

        {{-- Kolom Daftar Riwayat Laporan Kerusakan & Kehilangan --}}
        <div class="col-12 col-lg-7 d-flex flex-column gap-3">
            <section class="kru-card p-3 p-sm-4" aria-label="Filter Daftar Laporan Kerusakan">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                                Daftar Laporan Kerusakan &amp; Kehilangan Saya
                            </h2>
                            <p class="text-secondary mb-0" style="font-size: 12px;">
                                Hanya menampilkan laporan yang dibuat pada penugasan Anda.
                            </p>
                        </div>
                        <span id="dmgVisibleCounter" class="badge rounded-pill px-3 py-2" style="background-color: #EDF2FA; color: #0B57D0;">
                            {{ count($damageReports) }} laporan
                        </span>
                    </div>

                    {{-- Filter Jenis (Semua / Rusak / Hilang) --}}
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="kru-filter-chip is-active" data-dmg-jenis="ALL" onclick="setDamageJenisFilter('ALL')">
                            <span>Semua Jenis</span>
                        </button>
                        <button type="button" class="kru-filter-chip" data-dmg-jenis="rusak" onclick="setDamageJenisFilter('rusak')">
                            <span class="material-symbols-rounded" style="font-size: 17px; color: #B3261E;">broken_image</span>
                            <span>Kerusakan</span>
                        </button>
                        <button type="button" class="kru-filter-chip" data-dmg-jenis="hilang" onclick="setDamageJenisFilter('hilang')">
                            <span class="material-symbols-rounded" style="font-size: 17px; color: #8A4B00;">search_off</span>
                            <span>Kehilangan</span>
                        </button>
                    </div>

                    {{-- Filter Status Tindak Lanjut --}}
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="kru-filter-chip is-active" data-dmg-status="ALL" onclick="setDamageStatusFilter('ALL')">
                            <span>Semua Status</span>
                        </button>
                        @foreach ($damageMeta['status_map'] as $statusKode => $statusMeta)
                            <button type="button" class="kru-filter-chip" data-dmg-status="{{ $statusKode }}" onclick="setDamageStatusFilter('{{ $statusKode }}')">
                                <span class="material-symbols-rounded" style="font-size: 17px;">{{ $statusMeta['icon'] }}</span>
                                <span>{{ $statusMeta['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Kontainer Kartu Daftar Laporan --}}
            <div id="damageReportsList" class="d-flex flex-column gap-3"></div>

            {{-- Empty State Filter --}}
            <div id="damageEmptyState" class="kru-card p-5 text-center d-none">
                <span class="material-symbols-rounded mb-2" style="font-size: 38px; color: #0B57D0;">inventory</span>
                <h3 class="font-display fw-semibold fs-6 text-dark mb-1">Tidak ada laporan yang cocok</h3>
                <p class="text-secondary small mb-3">
                    Tidak ada laporan kerusakan atau kehilangan pada filter yang dipilih.
                </p>
                <button type="button" class="kru-btn kru-btn-outline" onclick="resetDamageFilters()">
                    <span class="material-symbols-rounded" style="font-size: 18px;">restart_alt</span>
                    <span>Tampilkan Semua Laporan</span>
                </button>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const KRU_STATUS_FLOW = @json($statusFlow);
    const KRU_SCHEDULES = @json($schedules);
    const DAMAGE_META = @json($damageMeta);
    let damageReports = @json($damageReports).map((r) => ({ ...r, previewDataUrl: null }));

    const simContext = {
        jadwalId: KRU_SCHEDULES[0]?.id_jadwal || 'JDW-042',
        status: KRU_SCHEDULES[0]?.status || 'Dijadwalkan',
        withArmada: !!KRU_SCHEDULES[0]?.memiliki_armada,
    };

    const dmgFilter = {
        jenis: 'ALL',
        status: 'ALL',
    };

    let selectedFormPhotoUrl = null;
    let selectedFormPhotoName = null;

    function getScheduleById(jadwalId) {
        return KRU_SCHEDULES.find((s) => s.id_jadwal === jadwalId) || KRU_SCHEDULES[0];
    }

    function renderDamageSimulationPanel() {
        const task = getScheduleById(simContext.jadwalId);
        const stepInfo = KRU_STATUS_FLOW[simContext.status] || KRU_STATUS_FLOW.Dijadwalkan;

        // Tombol armada toggle
        const btnWith = document.getElementById('btnDmgWithArmada');
        const btnWithout = document.getElementById('btnDmgWithoutArmada');
        btnWith.className = simContext.withArmada ? 'kru-btn kru-btn-primary' : 'kru-btn kru-btn-outline';
        btnWithout.className = !simContext.withArmada ? 'kru-btn kru-btn-primary' : 'kru-btn kru-btn-outline';

        // Badge tugas & armada
        document.getElementById('simTaskOrderBadge').textContent = `#${task.id_pesanan} • ${task.judul_acara}`;
        const armadaBadge = document.getElementById('simTaskArmadaBadge');
        if (simContext.withArmada) {
            const plat = task.armada?.plat_nomor || 'B 1234 CD';
            armadaBadge.className = 'badge rounded-pill text-bg-primary bg-opacity-10 text-primary';
            armadaBadge.innerHTML = `<span class="material-symbols-rounded me-1" style="font-size: 13px;">local_shipping</span><span>Armada ${plat}</span>`;
        } else {
            armadaBadge.className = 'badge rounded-pill bg-light text-secondary border';
            armadaBadge.innerHTML = `<span class="material-symbols-rounded me-1" style="font-size: 13px;">directions_walk</span><span>Tanpa Penugasan Armada</span>`;
        }

        // Badge status tugas & instruksi
        const statusBadge = document.getElementById('simTaskStatusBadge');
        statusBadge.className = `kru-badge kru-badge-${stepInfo.badge_variant}`;
        statusBadge.innerHTML = `<span class="material-symbols-rounded" style="font-size: 16px;">${stepInfo.icon}</span><span>${stepInfo.label}</span>`;

        document.getElementById('simTaskInstruction').textContent = simContext.withArmada
            ? stepInfo.instruksi_dengan_armada
            : stepInfo.instruksi_tanpa_armada;

        // Stepper 5 tahap
        document.getElementById('dmgStageCounter').textContent = stepInfo.urutan;
        Object.entries(KRU_STATUS_FLOW).forEach(([kode, step]) => {
            const card = document.getElementById(`dmgStage-${kode}`);
            if (!card) return;
            const icon = card.querySelector('.stage-card-icon');
            const sub = card.querySelector('.stage-card-sub');

            card.classList.remove('is-active', 'is-done');
            if (kode === simContext.status) {
                card.classList.add('is-active');
                icon.textContent = 'check_circle';
                icon.style.color = '#0B57D0';
                sub.textContent = 'Status saat ini';
            } else if (step.urutan < stepInfo.urutan) {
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

    function setDamageSimArmada(withArmada) {
        simContext.withArmada = withArmada;
        renderDamageSimulationPanel();
        window.showKruToast(
            withArmada ? 'Simulasi laporan dalam kondisi Dengan Armada.' : 'Simulasi laporan dalam kondisi Tanpa Penugasan Armada.',
            withArmada ? 'local_shipping' : 'directions_walk'
        );
    }

    function setDamageSimStatus(statusKode) {
        if (!KRU_STATUS_FLOW[statusKode]) return;
        simContext.status = statusKode;
        renderDamageSimulationPanel();
        window.showKruToast(`Tahap penugasan diubah ke: ${KRU_STATUS_FLOW[statusKode].label}`, 'check_circle');
    }

    function handleTaskSelectChange(jadwalId) {
        const task = getScheduleById(jadwalId);
        simContext.jadwalId = task.id_jadwal;
        simContext.status = task.status;
        simContext.withArmada = !!task.memiliki_armada;

        populateFormItems(task);
        renderDamageSimulationPanel();
    }

    function populateFormItems(task) {
        const select = document.getElementById('dmgItemSelect');
        if (!select || !task) return;

        select.innerHTML = task.loading_list.map((item) => `
            <option value="${item.id_barang}|${item.nama_barang}|${item.satuan}|${item.gudang}">
                ${item.nama_barang} (#${item.id_barang} • ${item.jumlah} ${item.satuan} • ${item.gudang})
            </option>
        `).join('');
    }

    function previewDamageFormPhoto(input) {
        const file = input.files && input.files[0];
        if (!file) return;

        selectedFormPhotoName = file.name;
        const reader = new FileReader();
        reader.onload = (e) => {
            selectedFormPhotoUrl = e.target.result;
            document.getElementById('dmgPhotoPreviewImg').src = e.target.result;
            document.getElementById('dmgPhotoPreviewName').textContent = file.name;
            document.getElementById('dmgPhotoPreviewWrap').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }

    function clearDamageFormPhoto() {
        selectedFormPhotoUrl = null;
        selectedFormPhotoName = null;
        document.getElementById('dmgPhotoInput').value = '';
        document.getElementById('dmgPhotoPreviewWrap').classList.add('d-none');
    }

    function submitNewDamageReport(event) {
        event.preventDefault();

        const task = getScheduleById(document.getElementById('dmgTaskSelect').value);
        const itemRaw = document.getElementById('dmgItemSelect').value.split('|');
        const qty = parseInt(document.getElementById('dmgQtyInput').value, 10);
        const condRaw = document.getElementById('dmgConditionSelect').value.split('|');
        const desc = document.getElementById('dmgDescInput').value.trim();

        if (!Number.isInteger(qty) || qty < 1) {
            window.showKruToast('Jumlah barang harus angka positif minimal 1.', 'warning');
            return;
        }

        const newId = 'LPR-' + String(Math.floor(105 + Math.random() * 890));
        const jam = new Date().toTimeString().slice(0, 5);
        const platNomor = simContext.withArmada ? (task.armada?.plat_nomor || 'B 1234 CD') : null;

        const newReport = {
            id_laporan: newId,
            id_barang: itemRaw[0] || 'BRG-01',
            nama_barang: itemRaw[1] || 'Perlengkapan Acara',
            satuan: itemRaw[2] || 'Unit',
            gudang: itemRaw[3] || 'Gudang Operasional',
            id_pesanan: task.id_pesanan,
            id_jadwal: task.id_jadwal,
            judul_acara: task.judul_acara,
            jumlah: qty,
            jenis: condRaw[0] || 'rusak',
            kondisi_label: condRaw[1] || 'Rusak Ringan',
            deskripsi: desc,
            bukti_foto: selectedFormPhotoName || `bukti_${newId.toLowerCase()}.jpg`,
            previewDataUrl: selectedFormPhotoUrl,
            status: 'Menunggu_Tindaklanjut',
            jadwal_perbaikan: 'Menunggu penjadwalan Admin Gudang',
            waktu_lapor: `Baru saja (${jam} WIB)`,
            status_tugas_saat_lapor: simContext.status,
            memiliki_armada: simContext.withArmada,
            plat_nomor: platNomor,
            id_user: @json($crew['id_user']),
        };

        damageReports.unshift(newReport);
        renderDamageReportsList();

        event.target.reset();
        document.getElementById('dmgTaskSelect').value = task.id_jadwal;
        populateFormItems(task);
        clearDamageFormPhoto();

        window.showKruToast(`Laporan ${newId} (${newReport.nama_barang}, ${qty} ${newReport.satuan}) berhasil dikirim.`, 'check_circle');
    }

    function setDamageJenisFilter(jenis) {
        dmgFilter.jenis = jenis;
        document.querySelectorAll('[data-dmg-jenis]').forEach((btn) => {
            btn.classList.toggle('is-active', btn.getAttribute('data-dmg-jenis') === jenis);
        });
        renderDamageReportsList();
    }

    function setDamageStatusFilter(status) {
        dmgFilter.status = status;
        document.querySelectorAll('[data-dmg-status]').forEach((btn) => {
            btn.classList.toggle('is-active', btn.getAttribute('data-dmg-status') === status);
        });
        renderDamageReportsList();
    }

    function resetDamageFilters() {
        setDamageJenisFilter('ALL');
        setDamageStatusFilter('ALL');
    }

    function renderDamageReportsList() {
        const container = document.getElementById('damageReportsList');
        const emptyEl = document.getElementById('damageEmptyState');

        const searchInput = document.querySelector('.kru-task-search-input');
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';

        const filtered = damageReports.filter((rep) => {
            const matchJenis = dmgFilter.jenis === 'ALL' || rep.jenis === dmgFilter.jenis;
            const matchStatus = dmgFilter.status === 'ALL' || rep.status === dmgFilter.status;
            const searchHaystack = `${rep.id_laporan} ${rep.nama_barang} ${rep.id_barang} ${rep.id_pesanan} ${rep.judul_acara} ${rep.deskripsi} ${rep.kondisi_label}`.toLowerCase();
            const matchSearch = query.length === 0 || searchHaystack.includes(query);
            return matchJenis && matchStatus && matchSearch;
        });

        const pendingCount = damageReports.filter((r) => r.status === 'Menunggu_Tindaklanjut').length;
        document.getElementById('summaryTotalBadge').textContent = `${damageReports.length} Laporan Tercatat`;
        document.getElementById('summaryPendingBadge').textContent = `${pendingCount} Menunggu Gudang`;
        document.getElementById('dmgVisibleCounter').textContent = `${filtered.length} laporan`;

        if (filtered.length === 0) {
            container.innerHTML = '';
            emptyEl.classList.remove('d-none');
            return;
        }

        emptyEl.classList.add('d-none');
        container.innerHTML = filtered.map((rep) => {
            const statusMeta = DAMAGE_META.status_map[rep.status] || DAMAGE_META.status_map.Menunggu_Tindaklanjut;
            const taskStageInfo = KRU_STATUS_FLOW[rep.status_tugas_saat_lapor] || KRU_STATUS_FLOW.Dijadwalkan;
            const accentClass = rep.jenis === 'hilang' ? 'kru-dmg-accent-hilang' : 'kru-dmg-accent-rusak';
            const jenisChipStyle = rep.jenis === 'hilang'
                ? 'background-color: #FEF7E0; color: #8A4B00;'
                : 'background-color: #FCE8E6; color: #B3261E;';

            const searchText = `${rep.id_laporan} ${rep.nama_barang} ${rep.id_barang} ${rep.id_pesanan} ${rep.judul_acara} ${rep.deskripsi}`.toLowerCase();

            return `
                <article class="kru-card ${accentClass} p-3 p-sm-4 kru-searchable-task" data-search-text="${searchText.replace(/"/g, '&quot;')}">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-start justify-content-between gap-2 mb-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge rounded-pill text-bg-light border text-secondary fw-semibold">
                                #${rep.id_laporan} • #${rep.id_pesanan}
                            </span>
                            <span class="badge rounded-pill fw-semibold" style="${jenisChipStyle}">
                                ${rep.kondisi_label}
                            </span>
                            <span class="badge rounded-pill ${rep.memiliki_armada ? 'text-bg-primary bg-opacity-10 text-primary' : 'bg-light text-secondary border'}">
                                <span class="material-symbols-rounded me-1" style="font-size: 13px;">${rep.memiliki_armada ? 'local_shipping' : 'directions_walk'}</span>
                                ${rep.memiliki_armada ? `Armada ${rep.plat_nomor}` : 'Tanpa Armada'}
                            </span>
                        </div>
                        <span class="kru-badge ${statusMeta.badge_class} flex-shrink-0">
                            <span class="material-symbols-rounded" style="font-size: 16px;">${statusMeta.icon}</span>
                            <span>${statusMeta.label}</span>
                        </span>
                    </div>

                    <h3 class="font-display fw-bold fs-6 text-dark mb-1">
                        ${rep.nama_barang} (${rep.jumlah} ${rep.satuan})
                    </h3>
                    <p class="text-secondary small mb-2">
                        #${rep.id_barang} • ${rep.gudang} • Acara: <strong class="text-dark">${rep.judul_acara}</strong>
                    </p>

                    <p class="small text-dark p-2 px-3 rounded-3 border bg-light bg-opacity-50 mb-3">
                        ${rep.deskripsi}
                    </p>

                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 pt-2 border-top">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            ${rep.previewDataUrl
                                ? `<img src="${rep.previewDataUrl}" alt="${rep.bukti_foto}" class="kru-photo-thumb">`
                                : `<span class="kru-photo-thumb-placeholder"><span class="material-symbols-rounded">photo_camera</span></span>`
                            }
                            <div class="min-w-0">
                                <div class="small fw-semibold text-dark text-truncate">${rep.bukti_foto}</div>
                                <div class="text-secondary" style="font-size: 11px;">
                                    Tahap: ${taskStageInfo.label} • ${rep.waktu_lapor}
                                </div>
                            </div>
                        </div>

                        <div class="text-sm-end flex-shrink-0">
                            <div class="text-secondary" style="font-size: 11px;">Tindak Lanjut:</div>
                            <div class="fw-semibold text-dark" style="font-size: 12px;">${rep.jadwal_perbaikan}</div>
                        </div>
                    </div>
                </article>
            `;
        }).join('');
    }

    window.openDamagePreview = function () {
        const formSection = document.getElementById('damageFormSection');
        if (formSection) {
            formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            const firstInput = document.getElementById('dmgTaskSelect');
            if (firstInput) firstInput.focus({ preventScroll: true });
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        const initialTask = getScheduleById(simContext.jadwalId);
        populateFormItems(initialTask);
        renderDamageSimulationPanel();
        renderDamageReportsList();

        document.querySelectorAll('.kru-task-search-input').forEach((input) => {
            input.addEventListener('input', renderDamageReportsList);
        });
    });
</script>
@endpush
