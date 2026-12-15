@extends('layouts.kru')

@section('title', 'Peta & Rute Live — CV Darul Field Crew Portal')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@php
    $armadaBackup = $task['armada'] ?? [
        'id_armada' => 'ARM-SIM',
        'plat_nomor' => 'B 1234 CD',
        'jenis_kendaraan' => 'Truk Engkel Box',
        'kapasitas' => '4 Ton',
        'driver' => 'Rizky Maulana',
        'posisi_terakhir' => $routeInfo['gudang']['nama'] ?? 'Gudang 1 Padalarang',
        'latitude' => $routeInfo['gudang']['lat'] ?? -6.8427,
        'longitude' => $routeInfo['gudang']['lng'] ?? 107.4754,
        'riwayat_lokasi' => [],
    ];
    $currentStatusInfo = $statusFlow[$task['status']] ?? $statusFlow['Dijadwalkan'];
@endphp

@section('content')
<div class="d-flex flex-column gap-4">

    {{-- Header Halaman & Pemilih Tugas --}}
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h1 class="font-display fw-bold h3 text-dark mb-0">
                    Peta &amp; Rute Live Armada
                </h1>
                <span id="liveTrackingBadge" class="badge rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2"
                      style="background-color: #E6F4EA; color: #137333;">
                    <span class="kru-live-dot" id="liveTrackingDot"></span>
                    <span id="liveTrackingText">LIVE • 12 DETIK</span>
                </span>
            </div>
            <p class="text-secondary small mb-0">
                Peta rute pengiriman &amp; kirim posisi armada milik {{ $crew['nama'] }} (OpenStreetMap • pembaruan tiap 10–15 detik).
            </p>
        </div>

        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-2">
            <label for="gpsTaskSwitcher" class="small fw-semibold text-secondary mb-0 flex-shrink-0">
                Penugasan:
            </label>
            <select id="gpsTaskSwitcher"
                    class="form-select"
                    style="min-height: 44px; max-width: 100%;"
                    onchange="if (this.value) window.location.href = this.value;">
                @foreach ($schedules as $sch)
                    <option value="{{ route('kru.gps', ['id' => $sch['id_jadwal']]) }}"
                            @selected($sch['id_jadwal'] === $task['id_jadwal'])>
                        #{{ $sch['id_pesanan'] }} — {{ $sch['judul_acara'] }}
                        ({{ $sch['memiliki_armada'] ? 'Dengan Armada' : 'Tanpa Armada' }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Panel Simulasi Uji Alur PRD & Mode Armada --}}
    <section class="kru-card p-3 p-sm-4" aria-label="Simulasi Mode Armada dan Status Tugas">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="material-symbols-rounded" style="font-size: 18px; color: #0B57D0;">tune</span>
                    <h2 class="font-display fw-semibold small text-uppercase mb-0" style="letter-spacing: 0.04em; color: #0B57D0;">
                        Simulasi Uji Peta &amp; Status Tugas (UI)
                    </h2>
                </div>
                <p class="text-secondary mb-0" style="font-size: 12px;">
                    Uji perubahan status PRD dan opsi penugasan dengan/tanpa armada untuk melihat perubahan posisi marker &amp; tombol kirim GPS.
                </p>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
                <button type="button"
                        id="btnMapWithArmada"
                        class="kru-btn {{ $task['memiliki_armada'] ? 'kru-btn-primary' : 'kru-btn-outline' }}"
                        onclick="setMapArmadaMode(true)">
                    <span class="material-symbols-rounded" style="font-size: 18px;">local_shipping</span>
                    <span>Dengan Armada ({{ $armadaBackup['plat_nomor'] }})</span>
                </button>
                <button type="button"
                        id="btnMapWithoutArmada"
                        class="kru-btn {{ !$task['memiliki_armada'] ? 'kru-btn-primary' : 'kru-btn-outline' }}"
                        onclick="setMapArmadaMode(false)">
                    <span class="material-symbols-rounded" style="font-size: 18px;">directions_walk</span>
                    <span>Tanpa Armada</span>
                </button>
            </div>
        </div>

        <x-kru.status-stepper
            :statusFlow="$statusFlow"
            :currentStatus="$task['status']"
            onSelectFn="setMapTaskStatus"
            idPrefix="mapStage"
            counterId="mapStageCounter"
            title="Posisi Penugasan (#{{ $task['id_pesanan'] }})"
            subtitle="Ubah tahap untuk menyimulasikan lokasi armada di gudang, sepanjang rute, atau di lokasi acara."
        />
    </section>

    {{-- Kartu Peta Interaktif Leaflet.js (OpenStreetMap) --}}
    <section class="kru-card overflow-hidden" aria-label="Peta Rute OpenStreetMap">
        <div class="p-3 p-sm-4 border-bottom bg-white d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div class="min-w-0">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="badge rounded-pill text-bg-light border text-dark fw-semibold">
                        #{{ $task['id_pesanan'] }} • {{ $task['judul_acara'] }}
                    </span>
                    <x-kru.status-badge id="mapHeroStatusBadge" :status="$task['status']" :statusFlow="$statusFlow" />
                </div>
                <div class="small text-secondary">
                    <strong class="text-dark">{{ $routeInfo['gudang']['nama'] }}</strong>
                    <span class="mx-1">→</span>
                    <strong class="text-dark">{{ $routeInfo['venue']['nama'] }}</strong>
                    <span class="ms-1">({{ $routeInfo['jarak_estimasi'] ?? '-' }})</span>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="kru-btn kru-btn-outline" onclick="fitEntireRoute()">
                    <span class="material-symbols-rounded" style="font-size: 18px;">route</span>
                    <span>Fokus Rute</span>
                </button>
                <button type="button"
                        id="btnFocusArmada"
                        class="kru-btn kru-btn-outline {{ $task['memiliki_armada'] ? '' : 'd-none' }}"
                        onclick="focusArmadaMarker()">
                    <span class="material-symbols-rounded" style="font-size: 18px;">my_location</span>
                    <span>Fokus Armada</span>
                </button>
                <button type="button" class="kru-btn kru-btn-outline" onclick="toggleMapTileLayer()">
                    <span class="material-symbols-rounded" style="font-size: 18px;">layers</span>
                    <span id="mapLayerBtnText">Mode Satelit</span>
                </button>
            </div>
        </div>

        {{-- Canvas Peta Leaflet --}}
        <div id="kruLeafletMap" class="kru-leaflet-map"></div>
    </section>

    {{-- Grid Informasi Armada, Kontrol Kirim Posisi, & Log GPS --}}
    <div class="row g-3">

        {{-- Kolom Kiri: Kontrol Kirim Posisi & Kartu Armada / Tanpa Armada --}}
        <div class="col-12 col-lg-5 d-flex flex-column gap-3">

            {{-- Panel Kirim Posisi & Auto-Update 10–15 Detik --}}
            <section class="kru-card p-3 p-sm-4" aria-label="Kontrol Kirim Lokasi Armada">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                        Kirim Posisi Armada (GPS)
                    </h2>
                    <span id="gpsAutoCountdownBadge" class="badge rounded-pill px-3 py-2" style="background-color: #EDF2FA; color: #0B57D0;">
                        Auto: 12 dtk
                    </span>
                </div>

                {{-- Aktif Saat Dengan Armada --}}
                <div id="gpsControlsActive" class="{{ $task['memiliki_armada'] ? '' : 'd-none' }}">
                    <p id="mapInstructionText" class="small text-secondary mb-3">
                        {{ $currentStatusInfo['instruksi_dengan_armada'] }}
                    </p>

                    <div class="d-flex flex-column gap-2 mb-3">
                        <button type="button"
                                id="btnSendLiveGps"
                                class="kru-btn kru-btn-primary w-100"
                                style="min-height: 48px;"
                                onclick="sendBrowserOrSimulatedLocation()">
                            <span class="material-symbols-rounded" style="font-size: 20px;">share_location</span>
                            <span>Kirim Posisi Sekarang</span>
                        </button>

                        <button type="button"
                                id="btnToggleAutoSim"
                                class="kru-btn kru-btn-outline w-100"
                                onclick="toggleAutoGpsSimulation()">
                            <span class="material-symbols-rounded" id="autoSimIcon" style="font-size: 19px;">pause_circle</span>
                            <span id="autoSimText">Jeda Auto-Update (12 Detik)</span>
                        </button>
                    </div>

                    <div class="p-3 rounded-4 border bg-light bg-opacity-50 d-flex flex-column gap-1 small">
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-secondary">Armada</span>
                            <span class="fw-bold text-dark">{{ $armadaBackup['plat_nomor'] }} • {{ $armadaBackup['jenis_kendaraan'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-secondary">Supir</span>
                            <span class="fw-semibold text-dark">{{ $armadaBackup['driver'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-secondary">Titik Rute Saat Ini</span>
                            <span id="mapCurrentWaypointLabel" class="fw-semibold text-dark text-end">-</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-secondary">Estimasi Tiba / Kecepatan</span>
                            <span id="mapEtaSpeed" class="fw-semibold" style="color: #137333;">-</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2 pt-1 border-top">
                            <span class="text-secondary">Koordinat Aktif</span>
                            <code id="mapActiveCoords">-</code>
                        </div>
                    </div>
                </div>

                {{-- Nonaktif Saat Tanpa Penugasan Armada --}}
                <div id="gpsControlsEmpty" class="{{ !$task['memiliki_armada'] ? '' : 'd-none' }}">
                    <div class="p-3 rounded-4 border mb-3" style="background-color: #FEF7E0; border-color: #F6D88C !important;">
                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-rounded mt-1" style="font-size: 22px; color: #8A4B00;">directions_walk</span>
                            <div>
                                <div class="fw-semibold small" style="color: #8A4B00;">
                                    Penugasan Tanpa Armada (id_armada null)
                                </div>
                                <p class="small text-dark mb-0 mt-1">
                                    Tugas ini tidak memiliki penugasan armada perusahaan. Peta tetap menampilkan titik gudang dan lokasi acara sebagai referensi perjalanan kru, sedangkan pengiriman posisi GPS armada dinonaktifkan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="kru-btn kru-btn-outline w-100" disabled>
                        <span class="material-symbols-rounded" style="font-size: 18px;">location_off</span>
                        <span>Kirim Posisi Armada Nonaktif</span>
                    </button>
                </div>

                {{-- Navigasi ke Detail Tugas & Lapor Kerusakan --}}
                <div class="mt-3 pt-3 border-top d-flex flex-column gap-2">
                    <a href="{{ route('kru.tugas.detail', ['id' => $task['id_jadwal']]) }}"
                       class="kru-btn kru-btn-outline w-100">
                        <span class="material-symbols-rounded" style="font-size: 18px;">assignment</span>
                        <span>Buka Detail Tugas &amp; Loading List</span>
                    </a>
                    <button type="button"
                            class="kru-btn kru-btn-danger w-100"
                            onclick="openMapDamageModal()">
                        <span class="material-symbols-rounded" style="font-size: 18px;">report_problem</span>
                        <span>Lapor Kerusakan / Kehilangan</span>
                    </button>
                </div>
            </section>

        </div>

        {{-- Kolom Kanan: Titik Asal/Tujuan & Riwayat Pengiriman Lokasi --}}
        <div class="col-12 col-lg-7 d-flex flex-column gap-3">

            {{-- Titik Gudang Asal & Lokasi Acara --}}
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="kru-card p-3 h-100">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="material-symbols-rounded" style="font-size: 20px; color: #041E49;">warehouse</span>
                            <span class="small fw-bold text-uppercase" style="color: #041E49;">Titik Gudang Asal</span>
                        </div>
                        <div class="fw-semibold small text-dark">{{ $routeInfo['gudang']['nama'] }}</div>
                        <div class="text-secondary mt-1" style="font-size: 12px;">{{ $routeInfo['gudang']['alamat'] }}</div>
                        <div class="text-muted mt-1" style="font-size: 11px;">
                            <code>{{ number_format($routeInfo['gudang']['lat'], 5) }}, {{ number_format($routeInfo['gudang']['lng'], 5) }}</code>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="kru-card p-3 h-100">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="material-symbols-rounded" style="font-size: 20px; color: #137333;">location_on</span>
                            <span class="small fw-bold text-uppercase" style="color: #137333;">Titik Lokasi Acara</span>
                        </div>
                        <div class="fw-semibold small text-dark">{{ $routeInfo['venue']['nama'] }}</div>
                        <div class="text-secondary mt-1" style="font-size: 12px;">{{ $routeInfo['venue']['alamat'] }}</div>
                        <div class="text-muted mt-1" style="font-size: 11px;">
                            <code>{{ number_format($routeInfo['venue']['lat'], 5) }}, {{ number_format($routeInfo['venue']['lng'], 5) }}</code>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Riwayat Pengiriman Koordinat Posisi Armada (PRD tabel posisi_armada) --}}
            <section class="kru-card p-3 p-sm-4" aria-label="Riwayat Koordinat Posisi Armada">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="font-display fw-semibold fs-6 text-dark mb-0">
                            Riwayat Koordinat Posisi Armada
                        </h2>
                        <p class="text-secondary mb-0" style="font-size: 12px;">
                            Pembaruan otomatis setiap 12 detik (rentang PRD 10–15 detik) atau saat tombol Kirim Posisi ditekan.
                        </p>
                    </div>
                    <span id="gpsLogCountBadge" class="badge rounded-pill px-3 py-2" style="background-color: #EDF2FA; color: #0B57D0;">
                        0 log
                    </span>
                </div>

                <div id="mapGpsLogsContainer" class="d-flex flex-column gap-2"></div>
            </section>

        </div>
    </div>

</div>

{{-- Modal Lapor Kerusakan Cepat (Kamera HP) --}}
<div class="modal fade" id="mapDamageModal" tabindex="-1" aria-labelledby="mapDamageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow-lg" onsubmit="submitMapDamagePreview(event)">
            <div class="modal-header border-bottom">
                <div>
                    <div class="fw-bold" style="font-size: 11px; color: #B3261E;">#{{ $task['id_pesanan'] }} • LAPORAN INSIDEN PERJALANAN</div>
                    <h3 class="modal-title font-display fw-semibold fs-5 text-dark" id="mapDamageModalLabel">
                        Lapor Kerusakan / Kehilangan
                    </h3>
                </div>
                <button type="button" class="btn-close kru-touch-target" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4 d-flex flex-column gap-3">
                <div>
                    <label for="mapDamageItem" class="form-label small fw-semibold text-dark">Barang Tugas Terkait</label>
                    <select id="mapDamageItem" class="form-select" style="min-height: 44px;" required>
                        @foreach ($task['loading_list'] as $item)
                            <option value="{{ $item['nama_barang'] }}">{{ $item['nama_barang'] }} (#{{ $item['id_barang'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-12 col-sm-6">
                        <label for="mapDamageQty" class="form-label small fw-semibold text-dark">Jumlah</label>
                        <input id="mapDamageQty" type="number" min="1" value="1" class="form-control" style="min-height: 44px;" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="mapDamageType" class="form-label small fw-semibold text-dark">Kondisi</label>
                        <select id="mapDamageType" class="form-select" style="min-height: 44px;" required>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                            <option value="Hilang / Kurang">Hilang / Kurang</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="mapDamageNote" class="form-label small fw-semibold text-dark">Keterangan Kejadian</label>
                    <textarea id="mapDamageNote" rows="2" class="form-control" placeholder="Jelaskan kendala atau kerusakan barang..." required></textarea>
                </div>
                <div>
                    <label for="mapDamagePhoto" class="form-label small fw-semibold text-dark">Foto Bukti (Kamera HP)</label>
                    <input id="mapDamagePhoto" type="file" accept="image/*" capture="environment" class="form-control" style="min-height: 44px;">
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
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    const KRU_STATUS_FLOW = @json($statusFlow);
    const INITIAL_TASK = @json($task);
    const ARMADA_BACKUP = @json($armadaBackup);
    const ROUTE_INFO = @json($routeInfo);
    const AUTO_UPDATE_SECONDS = 12;

    const mapState = {
        status: INITIAL_TASK.status,
        withArmada: !!INITIAL_TASK.memiliki_armada,
        waypoints: ROUTE_INFO.waypoints || [],
        waypointIndex: Number(ROUTE_INFO.initial_waypoint_index ?? 0),
        direction: 1,
        autoRunning: true,
        countdown: AUTO_UPDATE_SECONDS,
        satelliteMode: false,
        customPosition: null,
        logs: [...(ARMADA_BACKUP.riwayat_lokasi || [])].map((item) => ({
            waktu: item.waktu,
            latitude: item.latitude,
            longitude: item.longitude,
            lokasi: item.lokasi,
            sumber: 'Data Awal Armada',
        })),
    };

    let leafletMap = null;
    let osmLayer = null;
    let satelliteLayer = null;
    let routePolyline = null;
    let warehouseMarker = null;
    let venueMarker = null;
    let armadaMarker = null;
    let countdownTimer = null;

    function buildPinIcon(html, className) {
        return L.divIcon({
            className: 'kru-leaflet-divicon',
            html: `<div class="kru-map-pin ${className}">${html}</div>`,
            iconSize: null,
            iconAnchor: [48, 16],
        });
    }

    function initLeafletMap() {
        const mapEl = document.getElementById('kruLeafletMap');
        if (!mapEl || typeof L === 'undefined') return;

        const gudang = ROUTE_INFO.gudang;
        const venue = ROUTE_INFO.venue;

        leafletMap = L.map('kruLeafletMap', {
            zoomControl: true,
            scrollWheelZoom: true,
        });

        osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors',
        });

        satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri',
        });

        osmLayer.addTo(leafletMap);

        // Garis Rute Perjalanan
        const routeLatLngs = mapState.waypoints.map((wp) => [wp.lat, wp.lng]);
        routePolyline = L.polyline(routeLatLngs, {
            color: '#0B57D0',
            weight: 5,
            opacity: 0.85,
            dashArray: '10, 8',
        }).addTo(leafletMap);

        // Titik Gudang Asal
        warehouseMarker = L.marker([gudang.lat, gudang.lng], {
            icon: buildPinIcon(
                `<span class="material-symbols-rounded" style="font-size:15px;">warehouse</span><span>Gudang Asal</span>`,
                'kru-map-pin-warehouse'
            ),
        })
            .addTo(leafletMap)
            .bindPopup(`<strong>${gudang.nama}</strong><br><small>${gudang.alamat}</small>`);

        // Titik Lokasi Acara
        venueMarker = L.marker([venue.lat, venue.lng], {
            icon: buildPinIcon(
                `<span class="material-symbols-rounded" style="font-size:15px;">location_on</span><span>Lokasi Acara</span>`,
                'kru-map-pin-venue'
            ),
        })
            .addTo(leafletMap)
            .bindPopup(`<strong>${venue.nama}</strong><br><small>${venue.alamat}</small>`);

        // Marker Posisi Armada Aktif
        const wp = getActiveWaypoint();
        armadaMarker = L.marker([wp.lat, wp.lng], {
            icon: buildPinIcon(
                `<span class="material-symbols-rounded" style="font-size:15px;">local_shipping</span><span>${ARMADA_BACKUP.plat_nomor}</span>`,
                'kru-map-pin-truck is-moving'
            ),
            zIndexOffset: 500,
        }).addTo(leafletMap);

        fitEntireRoute();
        syncMapUI();
        startAutoCountdown();
    }

    function getActiveWaypoint() {
        if (mapState.customPosition) {
            return mapState.customPosition;
        }
        return mapState.waypoints[mapState.waypointIndex] || {
            lat: ROUTE_INFO.gudang.lat,
            lng: ROUTE_INFO.gudang.lng,
            label: ROUTE_INFO.gudang.nama,
            eta: '-',
            speed: '0 km/j',
        };
    }

    function syncMapUI() {
        const current = KRU_STATUS_FLOW[mapState.status];
        if (!current) return;

        // 1. Update status badge & stepper
        const heroBadge = document.getElementById('mapHeroStatusBadge');
        heroBadge.className = `kru-badge kru-badge-${current.badge_variant}`;
        heroBadge.innerHTML = `<span class="material-symbols-rounded" style="font-size: 16px;">${current.icon}</span><span>${current.label}</span>`;

        document.getElementById('mapStageCounter').textContent = current.urutan;
        Object.entries(KRU_STATUS_FLOW).forEach(([kode, step]) => {
            const btn = document.getElementById(`mapStage-${kode}`);
            if (!btn) return;
            const icon = btn.querySelector('.stage-card-icon');
            const sub = btn.querySelector('.stage-card-sub');

            btn.classList.remove('is-active', 'is-done');
            if (kode === mapState.status) {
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

        // 2. Toggle mode armada
        document.getElementById('btnMapWithArmada').className =
            mapState.withArmada ? 'kru-btn kru-btn-primary' : 'kru-btn kru-btn-outline';
        document.getElementById('btnMapWithoutArmada').className =
            !mapState.withArmada ? 'kru-btn kru-btn-primary' : 'kru-btn kru-btn-outline';

        document.getElementById('gpsControlsActive').classList.toggle('d-none', !mapState.withArmada);
        document.getElementById('gpsControlsEmpty').classList.toggle('d-none', mapState.withArmada);
        document.getElementById('btnFocusArmada').classList.toggle('d-none', !mapState.withArmada);

        // 3. Update live indicator & marker armada
        const liveBadge = document.getElementById('liveTrackingBadge');
        const liveDot = document.getElementById('liveTrackingDot');
        const liveText = document.getElementById('liveTrackingText');
        const countdownBadge = document.getElementById('gpsAutoCountdownBadge');

        if (!mapState.withArmada) {
            liveBadge.style.backgroundColor = '#FEF7E0';
            liveBadge.style.color = '#8A4B00';
            liveDot.classList.add('d-none');
            liveText.textContent = 'TANPA ARMADA';
            countdownBadge.textContent = 'Nonaktif';
        } else if (!mapState.autoRunning || mapState.status === 'Kembali' || mapState.status === 'Dipasang') {
            liveBadge.style.backgroundColor = '#EDF2FA';
            liveBadge.style.color = '#0B57D0';
            liveDot.classList.add('d-none');
            liveText.textContent = mapState.status === 'Kembali'
                ? 'TIBA DI GUDANG'
                : (mapState.status === 'Dipasang' ? 'DI LOKASI ACARA' : 'SIMULASI DIJEDA');
            countdownBadge.textContent = mapState.status === 'Kembali'
                ? 'Selesai'
                : (mapState.status === 'Dipasang' ? 'Parkir Venue' : 'Dijeda');
        } else {
            liveBadge.style.backgroundColor = '#E6F4EA';
            liveBadge.style.color = '#137333';
            liveDot.classList.remove('d-none');
            liveText.textContent = 'LIVE • 12 DETIK';
            countdownBadge.textContent = `Auto: ${mapState.countdown} dtk`;
        }

        document.getElementById('mapInstructionText').textContent = mapState.withArmada
            ? current.instruksi_dengan_armada
            : current.instruksi_tanpa_armada;

        // 4. Update posisi marker armada di Leaflet
        const wp = getActiveWaypoint();
        const isMoving = mapState.withArmada && (mapState.status === 'Dalam_Pengiriman' || mapState.status === 'Dalam_Pembongkaran');

        if (leafletMap && armadaMarker) {
            if (mapState.withArmada) {
                if (!leafletMap.hasLayer(armadaMarker)) {
                    armadaMarker.addTo(leafletMap);
                }
                armadaMarker.setLatLng([wp.lat, wp.lng]);
                armadaMarker.setIcon(buildPinIcon(
                    `<span class="material-symbols-rounded" style="font-size:15px;">local_shipping</span><span>${ARMADA_BACKUP.plat_nomor}</span>`,
                    isMoving ? 'kru-map-pin-truck is-moving' : 'kru-map-pin-truck'
                ));
                armadaMarker.bindPopup(
                    `<strong>${ARMADA_BACKUP.plat_nomor} — ${ARMADA_BACKUP.driver}</strong><br>` +
                    `${wp.label}<br><small>ETA: ${wp.eta} • ${wp.speed}</small>`
                );
            } else if (leafletMap.hasLayer(armadaMarker)) {
                leafletMap.removeLayer(armadaMarker);
            }
        }

        document.getElementById('mapCurrentWaypointLabel').textContent = wp.label;
        document.getElementById('mapEtaSpeed').textContent = `${wp.eta} • ${wp.speed}`;
        document.getElementById('mapActiveCoords').textContent = `${Number(wp.lat).toFixed(5)}, ${Number(wp.lng).toFixed(5)}`;

        renderMapLogs();
    }

    function appendGpsLog(lat, lng, label, sumber) {
        const waktu = new Date().toTimeString().slice(0, 8);
        mapState.logs.unshift({
            waktu: `${waktu} WIB`,
            latitude: Number(lat).toFixed(5),
            longitude: Number(lng).toFixed(5),
            lokasi: label,
            sumber,
        });
        if (mapState.logs.length > 12) {
            mapState.logs = mapState.logs.slice(0, 12);
        }
    }

    function renderMapLogs() {
        const container = document.getElementById('mapGpsLogsContainer');
        const badge = document.getElementById('gpsLogCountBadge');
        if (!container || !badge) return;

        badge.textContent = `${mapState.logs.length} log`;

        if (mapState.logs.length === 0) {
            container.innerHTML = `
                <div class="p-3 rounded-4 border text-center bg-light bg-opacity-50 small text-secondary">
                    Belum ada log koordinat dikirim. Tekan "Kirim Posisi Sekarang" atau tunggu pembaruan otomatis 12 detik.
                </div>
            `;
            return;
        }

        container.innerHTML = mapState.logs.map((log) => `
            <div class="kru-gps-log-item">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="fw-semibold small text-dark">${log.lokasi}</span>
                    <span class="badge rounded-pill text-bg-light border text-secondary" style="font-size: 10px;">
                        ${log.sumber} • ${log.waktu}
                    </span>
                </div>
                <div class="text-secondary mt-1" style="font-size: 11px;">
                    Latitude: <code>${log.latitude}</code> • Longitude: <code>${log.longitude}</code>
                </div>
            </div>
        `).join('');
    }

    function stepRouteSimulation(isAuto = false) {
        if (!mapState.withArmada || mapState.waypoints.length === 0) return;

        mapState.customPosition = null;
        const lastIdx = mapState.waypoints.length - 1;

        if (mapState.status === 'Dalam_Pembongkaran') {
            mapState.waypointIndex = Math.max(0, mapState.waypointIndex - 1);
        } else if (mapState.status === 'Dipasang') {
            mapState.waypointIndex = lastIdx;
        } else if (mapState.status === 'Kembali') {
            mapState.waypointIndex = 0;
        } else {
            if (mapState.status === 'Dijadwalkan') {
                mapState.status = 'Dalam_Pengiriman';
            }
            mapState.waypointIndex = mapState.waypointIndex < lastIdx ? mapState.waypointIndex + 1 : 1;
        }

        const wp = getActiveWaypoint();
        appendGpsLog(
            wp.lat,
            wp.lng,
            wp.label,
            isAuto ? 'Auto-Update 12 dtk' : 'Kirim Simulasi Rute'
        );
        syncMapUI();
    }

    function sendBrowserOrSimulatedLocation() {
        if (!mapState.withArmada) return;

        const btn = document.getElementById('btnSendLiveGps');
        const restoreBtn = () => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<span class="material-symbols-rounded" style="font-size: 20px;">share_location</span><span>Kirim Posisi Sekarang</span>`;
            }
        };

        const useFallback = () => {
            restoreBtn();
            stepRouteSimulation(false);
            const wp = getActiveWaypoint();
            if (leafletMap) leafletMap.panTo([wp.lat, wp.lng]);
            window.showKruToast(`Posisi simulasi armada dikirim: ${wp.label}`, 'share_location');
        };

        if (navigator.geolocation) {
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = `<span class="material-symbols-rounded" style="font-size: 20px;">gps_fixed</span><span>Mengambil Lokasi...</span>`;
            }

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    restoreBtn();
                    if (mapState.status === 'Dijadwalkan') {
                        mapState.status = 'Dalam_Pengiriman';
                    }
                    mapState.customPosition = {
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude,
                        label: 'Koordinat Geolocation Browser Kru',
                        eta: 'Tersinkronisasi',
                        speed: pos.coords.speed ? `${Math.round(pos.coords.speed * 3.6)} km/j` : 'Aktif',
                    };
                    appendGpsLog(pos.coords.latitude, pos.coords.longitude, 'Koordinat Geolocation Browser Kru', 'Geolocation API');
                    syncMapUI();
                    if (leafletMap) leafletMap.panTo([pos.coords.latitude, pos.coords.longitude]);
                    window.showKruToast('Koordinat GPS browser berhasil dikirim!', 'my_location');
                },
                useFallback,
                { enableHighAccuracy: true, timeout: 2500, maximumAge: 30000 }
            );
        } else {
            useFallback();
        }

        mapState.countdown = AUTO_UPDATE_SECONDS;
    }

    function startAutoCountdown() {
        if (countdownTimer) clearInterval(countdownTimer);
        countdownTimer = setInterval(() => {
            if (
                !mapState.autoRunning
                || !mapState.withArmada
                || mapState.status === 'Kembali'
                || mapState.status === 'Dipasang'
            ) {
                return;
            }

            mapState.countdown -= 1;
            if (mapState.countdown <= 0) {
                mapState.countdown = AUTO_UPDATE_SECONDS;
                stepRouteSimulation(true);
            } else {
                const badge = document.getElementById('gpsAutoCountdownBadge');
                if (badge) badge.textContent = `Auto: ${mapState.countdown} dtk`;
            }
        }, 1000);
    }

    function toggleAutoGpsSimulation() {
        mapState.autoRunning = !mapState.autoRunning;
        document.getElementById('autoSimIcon').textContent = mapState.autoRunning ? 'pause_circle' : 'play_circle';
        document.getElementById('autoSimText').textContent = mapState.autoRunning
            ? 'Jeda Auto-Update (12 Detik)'
            : 'Lanjutkan Auto-Update (12 Detik)';
        syncMapUI();
        window.showKruToast(
            mapState.autoRunning ? 'Simulasi pembaruan GPS otomatis dilanjutkan.' : 'Simulasi pembaruan GPS dijeda.',
            mapState.autoRunning ? 'play_circle' : 'pause_circle'
        );
    }

    function setMapArmadaMode(withArmada) {
        mapState.withArmada = withArmada;
        mapState.customPosition = null;
        syncMapUI();
        if (withArmada) {
            focusArmadaMarker();
        } else {
            fitEntireRoute();
        }
        window.showKruToast(
            withArmada
                ? `Mode Dengan Armada (${ARMADA_BACKUP.plat_nomor}) diaktifkan.`
                : 'Mode Tanpa Armada diaktifkan: pengiriman posisi GPS armada dinonaktifkan.',
            withArmada ? 'local_shipping' : 'directions_walk'
        );
    }

    function setMapTaskStatus(newStatus) {
        if (!KRU_STATUS_FLOW[newStatus]) return;
        mapState.status = newStatus;
        mapState.customPosition = null;
        const lastIdx = Math.max(0, mapState.waypoints.length - 1);

        if (newStatus === 'Dijadwalkan' || newStatus === 'Kembali') {
            mapState.waypointIndex = 0;
        } else if (newStatus === 'Dalam_Pengiriman') {
            mapState.waypointIndex = Math.min(1, lastIdx);
        } else if (newStatus === 'Dipasang' || newStatus === 'Dalam_Pembongkaran') {
            mapState.waypointIndex = lastIdx;
        }

        const wp = getActiveWaypoint();
        if (mapState.withArmada) {
            appendGpsLog(wp.lat, wp.lng, `${wp.label} (${KRU_STATUS_FLOW[newStatus].label})`, 'Perubahan Status');
        }
        syncMapUI();
        window.showKruToast(`Status tugas pada peta diubah ke: ${KRU_STATUS_FLOW[newStatus].label}`, 'check_circle');
    }

    function fitEntireRoute() {
        if (!leafletMap || !routePolyline) return;
        leafletMap.fitBounds(routePolyline.getBounds(), { padding: [36, 36] });
    }

    function focusArmadaMarker() {
        if (!leafletMap || !mapState.withArmada) return;
        const wp = getActiveWaypoint();
        leafletMap.setView([wp.lat, wp.lng], 13, { animate: true });
        if (armadaMarker) armadaMarker.openPopup();
    }

    function toggleMapTileLayer() {
        if (!leafletMap || !osmLayer || !satelliteLayer) return;
        mapState.satelliteMode = !mapState.satelliteMode;

        if (mapState.satelliteMode) {
            leafletMap.removeLayer(osmLayer);
            satelliteLayer.addTo(leafletMap);
            document.getElementById('mapLayerBtnText').textContent = 'Peta Standar';
        } else {
            leafletMap.removeLayer(satelliteLayer);
            osmLayer.addTo(leafletMap);
            document.getElementById('mapLayerBtnText').textContent = 'Mode Satelit';
        }
    }

    function openMapDamageModal() {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('mapDamageModal')).show();
    }

    function submitMapDamagePreview(event) {
        event.preventDefault();
        const item = document.getElementById('mapDamageItem').value;
        const qty = document.getElementById('mapDamageQty').value;
        const type = document.getElementById('mapDamageType').value;

        bootstrap.Modal.getOrCreateInstance(document.getElementById('mapDamageModal')).hide();
        event.target.reset();
        window.showKruToast(`Simulasi laporan kerusakan: ${item} (${qty} unit, ${type}) dicatat.`, 'report_problem');
    }

    document.addEventListener('DOMContentLoaded', initLeafletMap);
</script>
@endpush
