<div class="admin-sidebar-inner">
  <div>
    {{-- Extended FAB "+ Pesanan Baru WO" hanya tampil jika sub-peran berhak kelola pesanan --}}
    @if ($can['create_order'] ?? false)
      <div class="mb-3">
        <button
          type="button"
          class="m3-fab w-100 justify-content-center justify-content-lg-start"
          data-bs-toggle="modal"
          data-bs-target="#quickOrderModal"
        >
          <span class="material-symbols-rounded" style="font-size: 22px;">add</span>
          <span>Pesanan Baru WO</span>
        </button>
      </div>
    @endif

    {{-- Menu Navigasi Pil (Otomatis Disaring sesuai Matriks PRD) --}}
    <nav class="d-flex flex-column gap-1" aria-label="Menu utama admin">
      @foreach ($navItems as $item)
        @php $isActive = $activePage === $item['id']; @endphp
        <a
          href="{{ route($item['route']) }}"
          class="nav-pill-item {{ $isActive ? 'active' : '' }}"
        >
          <span class="d-flex align-items-center gap-3 min-w-0">
            <span class="material-symbols-rounded nav-pill-icon" style="font-size: 20px;">{{ $item['icon'] }}</span>
            <span class="text-truncate">{{ $item['label'] }}</span>
          </span>
          @if (! empty($item['badge']))
            <span class="nav-pill-badge">{{ $item['badge'] }}</span>
          @endif
        </a>
      @endforeach
    </nav>
  </div>

  {{-- Widget Kesiapan Inventaris LIFO --}}
  <div class="mt-4 pt-3 border-top px-2">
    <div class="d-flex align-items-center gap-2 fw-medium mb-2" style="font-size: 12px; color: var(--g-subtext);">
      <span class="material-symbols-rounded" style="font-size: 18px; color: var(--g-blue);">cloud_done</span>
      <span>Kesiapan Inventaris LIFO</span>
    </div>
    <div class="g-progress-sm">
      <div style="width: {{ $inventoryStats['pct_ready'] }}%; height: 100%; background-color: var(--g-blue); border-radius: 9999px;"></div>
    </div>
    <p class="mt-2 mb-1" style="font-size: 11px; color: var(--g-subtext);">
      {{ number_format($inventoryStats['total_bagus'], 0, ',', '.') }} dari {{ number_format($inventoryStats['total_aset'], 0, ',', '.') }} unit siap sewa ({{ $inventoryStats['pct_ready'] }}%)
    </p>
    <p class="mb-0" style="font-size: 10px; color: var(--g-muted);">CV Darul ERP &bull; Pratinjau UI</p>
  </div>
</div>
