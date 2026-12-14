@extends('admin.layouts.app')

@section('title', 'Monitoring GPS Live')

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
  <style>
    .fleet-map-canvas {
      height: 390px;
      width: 100%;
      background: linear-gradient(135deg, #E8EEF5 0%, #EDF2FA 100%);
      position: relative;
      z-index: 1;
    }

    @media (min-width: 576px) {
      .fleet-map-canvas {
        height: 440px;
      }
    }

    .fleet-overlay-card {
      position: relative;
      z-index: 5;
      background-color: rgba(255, 255, 255, 0.96);
      border-top: 1px solid var(--g-outline);
      padding: 16px;
    }

    .leaflet-truck-marker {
      background: #FFFFFF;
      color: #1F1F1F;
      border: 2px solid #0B57D0;
      border-radius: 9999px;
      padding: 4px 10px;
      font-size: 11px;
      font-weight: 700;
      white-space: nowrap;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    .leaflet-truck-marker.selected {
      background: #0B57D0;
      color: #FFFFFF;
      border-color: #FFFFFF;
    }
  </style>
@endpush

@section('content')
  @php
    $selected = $fleet[0];
  @endphp

  <x-admin.page-header
    title="Monitoring GPS Live Armada"
    subtitle="Sinkronisasi posisi armada operasional setiap 12 detik (data simulasi)."
  >
    <x-slot:actions>
      <span class="g-badge g-badge-green">
        <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background-color: var(--g-green-solid);"></span>
        <span>LIVE MONITORING</span>
      </span>

      <button type="button" onclick="FleetPage.toggleMapLayer()" class="btn-g-outline" id="btnToggleLayer">
        <span class="material-symbols-rounded" style="font-size: 18px; color: var(--g-blue);">layers</span>
        <span>Mode Satelit</span>
      </button>

      @if ($can['manage_fleet'])
        <button type="button" onclick="FleetPage.refreshGPS(true)" class="btn-g-primary">
          <span class="material-symbols-rounded" style="font-size: 18px;">refresh</span>
          <span>Refresh GPS</span>
        </button>
      @endif
    </x-slot:actions>
  </x-admin.page-header>

  <div class="row g-4">
    {{-- Daftar Pengemudi & Armada --}}
    <div class="col-12 col-lg-4">
      <x-admin.card title="Daftar Pengemudi &amp; Armada ({{ count($fleet) }})">
        <div class="d-flex flex-column gap-2" id="fleetList">
          @foreach ($fleet as $idx => $tr)
            <div
              class="fleet-item-card {{ $idx === 0 ? 'active' : '' }}"
              data-fleet-id="{{ $tr['id'] }}"
              onclick="FleetPage.selectTruck('{{ $tr['id'] }}')"
            >
              <div class="d-flex align-items-center justify-content-between gap-2">
                <span class="font-display fw-bold" style="font-size: 0.875rem; color: var(--g-text);">{{ $tr['plat'] }} &bull; {{ $tr['driver'] }}</span>
                <x-admin.status-badge :status="$tr['status']" />
              </div>
              <p class="mb-2 mt-1 text-truncate" style="font-size: 12px; color: var(--g-subtext);">{{ $tr['tujuan'] }}</p>
              <div class="d-flex align-items-center justify-content-between" style="font-size: 11px; color: var(--g-muted);">
                <span>{{ $tr['jenis'] }} ({{ $tr['kapasitas'] }})</span>
                <span data-fleet-updated="{{ $tr['id'] }}">Update: {{ $tr['last_update'] }}</span>
              </div>
            </div>
          @endforeach
        </div>
      </x-admin.card>
    </div>

    {{-- Peta Interaktif OpenStreetMap + Info Overlay --}}
    <div class="col-12 col-lg-8">
      <div class="m3-card overflow-hidden d-flex flex-column h-100">
        <div id="fleetMap" class="fleet-map-canvas"></div>

        <div class="fleet-overlay-card d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
          <div class="d-flex align-items-center gap-3 min-w-0">
            <div class="icon-box-40" style="width: 44px; height: 44px; background-color: var(--g-blue-container); color: var(--g-blue);">
              <span class="material-symbols-rounded">navigation</span>
            </div>
            <div class="min-w-0">
              <div class="d-flex flex-wrap align-items-center gap-2">
                <span id="fltOverlayTitle" class="font-display fw-bold" style="font-size: 0.9375rem;">{{ $selected['plat'] }} &mdash; {{ $selected['driver'] }}</span>
                <span id="fltOverlayEta" class="g-badge g-badge-green" style="font-size: 11px;">ETA: {{ $selected['eta'] }}</span>
              </div>
              <p id="fltOverlayMeta" class="mb-0 mt-1" style="font-size: 12px; color: var(--g-subtext);">
                Tujuan: <strong>{{ $selected['tujuan'] }}</strong> &bull; Kecepatan: {{ $selected['speed'] }}
              </p>
            </div>
          </div>

          <span id="fltOverlayProject" class="g-badge g-badge-blue flex-shrink-0">
            Proyek: {{ $selected['project_no'] }}
          </span>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
  window.FleetPage = (function () {
    const fleetData = @json($fleet);
    let selectedId = fleetData[0]?.id || 'ARM-01';
    let satelliteMode = false;
    let map = null;
    let streetLayer = null;
    let satLayer = null;
    const markers = {};

    function updateOverlay(tr) {
      document.getElementById('fltOverlayTitle').textContent = tr.plat + ' — ' + tr.driver;
      document.getElementById('fltOverlayEta').textContent = 'ETA: ' + tr.eta;
      document.getElementById('fltOverlayMeta').innerHTML = 'Tujuan: <strong>' + tr.tujuan + '</strong> &bull; Kecepatan: ' + tr.speed;
      document.getElementById('fltOverlayProject').textContent = 'Proyek: ' + tr.project_no;
    }

    function renderMarkers() {
      if (!map || typeof L === 'undefined') return;
      fleetData.forEach((tr) => {
        const isSel = tr.id === selectedId;
        const icon = L.divIcon({
          className: '',
          html: '<div class="leaflet-truck-marker ' + (isSel ? 'selected' : '') + '"><span class="material-symbols-rounded" style="font-size:15px;">local_shipping</span><span>' + tr.plat + '</span></div>',
          iconSize: [110, 28],
          iconAnchor: [55, 14],
        });

        if (markers[tr.id]) {
          markers[tr.id].setLatLng([tr.lat, tr.lng]).setIcon(icon);
        } else {
          const m = L.marker([tr.lat, tr.lng], { icon }).addTo(map);
          m.on('click', () => selectTruck(tr.id));
          markers[tr.id] = m;
        }
      });
    }

    function selectTruck(id) {
      selectedId = id;
      document.querySelectorAll('[data-fleet-id]').forEach((el) => {
        el.classList.toggle('active', el.getAttribute('data-fleet-id') === id);
      });
      const tr = fleetData.find((f) => f.id === id);
      if (!tr) return;
      updateOverlay(tr);
      renderMarkers();
      if (map) map.panTo([tr.lat, tr.lng], { animate: true });
    }

    function toggleMapLayer() {
      satelliteMode = !satelliteMode;
      const btn = document.getElementById('btnToggleLayer');
      if (btn) {
        btn.querySelector('span:last-child').textContent = satelliteMode ? 'Mode Peta Standar' : 'Mode Satelit';
      }
      if (!map || !streetLayer || !satLayer) return;
      if (satelliteMode) {
        map.removeLayer(streetLayer);
        satLayer.addTo(map);
      } else {
        map.removeLayer(satLayer);
        streetLayer.addTo(map);
      }
    }

    function refreshGPS(manual) {
      fleetData.forEach((tr) => {
        if (tr.status === 'BERGERAK') {
          tr.lat += (Math.random() - 0.5) * 0.008;
          tr.lng += (Math.random() - 0.5) * 0.008;
          tr.last_update = 'Baru saja';
          const lbl = document.querySelector('[data-fleet-updated="' + tr.id + '"]');
          if (lbl) lbl.textContent = 'Update: Baru saja';
        }
      });
      renderMarkers();
      const sel = fleetData.find((f) => f.id === selectedId);
      if (sel) updateOverlay(sel);
      if (manual) {
        AdminPortal.showSnackbar('Koordinat GPS seluruh armada disinkronisasi!', 'gps_fixed');
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      if (typeof L !== 'undefined') {
        const first = fleetData[0];
        map = L.map('fleetMap').setView([first.lat, first.lng], 11);
        streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19,
          attribution: '&copy; OpenStreetMap',
        }).addTo(map);
        satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
          maxZoom: 18,
          attribution: 'Tiles &copy; Esri',
        });
        renderMarkers();
      } else {
        document.getElementById('fleetMap').innerHTML = '<div class="h-100 d-flex flex-column align-items-center justify-content-center p-4 text-center"><span class="material-symbols-rounded mb-2" style="font-size:40px;color:#0B57D0;">map</span><p class="mb-0 small text-secondary">Peta OpenStreetMap membutuhkan koneksi internet untuk memuat tile peta.</p></div>';
      }

      setInterval(() => refreshGPS(false), 12000);
    });

    return { selectTruck, toggleMapLayer, refreshGPS };
  })();
</script>
@endpush
