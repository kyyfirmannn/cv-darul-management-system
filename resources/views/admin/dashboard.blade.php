@extends('admin.layouts.app')

@section('title', 'Beranda Overview')

@section('content')
  @php
    use App\Support\AdminPortalData;

    $maxRevenue = max(array_column($revenueOverview, 'amount')) ?: 1;
    $chartMax = 120000000;
  @endphp

  {{-- Page Header --}}
  <x-admin.page-header
    title="Beranda Overview"
    subtitle="Ringkasan operasional, logistik LIFO, armada GPS, dan sirkulasi keuangan CV Darul."
  >
    <x-slot:actions>
      @if ($can['export_reports'])
        <button
          type="button"
          onclick="AdminPortal.showSnackbar('{{ $currentRole === 'gudang' ? 'Ekspor laporan inventaris gudang disiapkan (pratinjau UI).' : 'Ekspor laporan ringkasan operasional disiapkan (pratinjau UI).' }}', 'download')"
          class="btn-g-outline"
        >
          <span class="material-symbols-rounded" style="font-size: 18px; color: var(--g-blue);">download</span>
          <span>{{ $currentRole === 'gudang' ? 'Ekspor Laporan Inventaris' : 'Ekspor Laporan' }}</span>
        </button>
      @endif

      @if ($can['create_order'])
        <button
          type="button"
          class="btn-g-primary"
          data-bs-toggle="modal"
          data-bs-target="#quickOrderModal"
        >
          <span class="material-symbols-rounded" style="font-size: 18px;">add</span>
          <span>Pesanan Baru WO</span>
        </button>
      @endif
    </x-slot:actions>
  </x-admin.page-header>

  <div class="d-flex flex-column gap-4">
    {{-- Urgent Alert Banner --}}
    @if ($totalRusak > 0)
      <a href="{{ route('admin.inventory') }}" class="urgent-alert-banner">
        <div class="d-flex align-items-center gap-3 min-w-0">
          <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width: 40px; height: 40px; background-color: var(--g-red-text);">
            <span class="material-symbols-rounded">warning</span>
          </div>
          <div class="min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2">
              <span class="font-display fw-semibold" style="font-size: 0.875rem; color: var(--g-red-dark);">Laporan Kerusakan Masuk</span>
              <span class="g-badge text-white fw-bold" style="background-color: var(--g-red-text); font-size: 11px;">{{ $totalRusak }} Unit</span>
            </div>
            <p class="mb-0 mt-1" style="font-size: 0.75rem; color: rgba(140, 29, 24, 0.9);">
              Segera periksa detail inventaris rusak &amp; jadwal perbaikan di Gudang 1 dan Gudang 2.
            </p>
          </div>
        </div>
        <span class="material-symbols-rounded flex-shrink-0" style="color: var(--g-red-dark);">chevron_right</span>
      </a>
    @endif

    {{-- 4 Key Operational Cards --}}
    <div class="row g-3 g-md-4">
      <div class="col-12 col-sm-6 col-xl-3">
        <x-admin.stat-card
          label="Review Pesanan WO"
          value="Baru"
          :badge="$pendingCount . ' Order'"
          badge-tone="amber"
          icon="pending_actions"
          icon-bg="#FEF7E0"
          icon-color="#B06000"
          :href="route('admin.orders')"
        />
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <x-admin.stat-card
          label="Kondisi Inventaris"
          value="Perlu QC / Rusak"
          value-color="#B3261E"
          :badge="$totalRusak . ' Item'"
          badge-tone="red"
          icon="build_circle"
          icon-bg="#FCE8E6"
          icon-color="#B3261E"
          :href="route('admin.inventory')"
        />
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <x-admin.stat-card
          label="Armada Truk GPS"
          value="Operasional"
          value-color="#0B57D0"
          :badge="$trukJalan . '/' . $totalArmada . ' Jalan'"
          badge-tone="green"
          icon="local_shipping"
          icon-bg="#E8F0FE"
          icon-color="#0B57D0"
          :href="$can['view_fleet'] ? route('admin.fleet') : null"
        />
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <x-admin.stat-card
          label="Piutang Invoice WO"
          :value="AdminPortalData::formatShortRupiah($unpaidTotal)"
          badge="Unpaid"
          badge-tone="red"
          icon="account_balance_wallet"
          icon-bg="#F3E8FD"
          icon-color="#6750A4"
          :href="$can['view_finance'] ? route('admin.finance') : null"
        />
      </div>
    </div>

    {{-- Middle Row: Okupansi Alat Pesta + Revenue Overview Chart --}}
    <div class="row g-4">
      <div class="col-12 col-lg-5">
        <x-admin.card
          title="Okupansi Alat Pesta"
          subtitle="Tingkat utilisasi aset sewa aktif minggu ini"
          icon="query_stats"
          class="h-100 d-flex flex-column justify-content-between"
        >
          <div class="d-flex flex-column gap-3 my-2">
            @foreach ($occupancy as $occ)
              <div>
                <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.875rem;">
                  <span class="fw-medium" style="color: var(--g-text);">{{ $occ['label'] }}</span>
                  <span class="fw-bold" style="color: {{ $occ['color'] }};">{{ $occ['pct'] }}%</span>
                </div>
                <div class="g-progress">
                  <div style="width: {{ $occ['pct'] }}%; height: 100%; background-color: {{ $occ['color'] }}; border-radius: 9999px;"></div>
                </div>
              </div>
            @endforeach
          </div>

          <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between" style="font-size: 0.75rem;">
            <span style="color: var(--g-subtext);">Kepuasan Klien WO: <strong style="color: var(--g-text);">4.8 / 5.0</strong></span>
            <a href="{{ route('admin.inventory') }}" class="fw-semibold text-decoration-none" style="color: var(--g-blue);">Detail Stok &rarr;</a>
          </div>
        </x-admin.card>
      </div>

      <div class="col-12 col-lg-7">
        <x-admin.card
          title="Revenue Overview (Omzet Sewa 2026)"
          subtitle="Perbandingan pendapatan bulanan proyek Wedding Organizer"
          class="h-100"
        >
          <x-slot:headerAction>
            <span class="g-badge g-badge-green">+18.4% vs bulan lalu</span>
          </x-slot:headerAction>

          @php
            $svgPoints = [];
            $barData = [];
            $baseY = 155;
            $plotH = 130;
            foreach ($revenueOverview as $idx => $point) {
                $x = 65 + ($idx * 80);
                $barH = max(14, (int) round(($point['amount'] / $chartMax) * $plotH));
                $y = $baseY - $barH;
                $cx = $x + 18;
                $isLast = $idx === count($revenueOverview) - 1;
                $isPrev = $idx === count($revenueOverview) - 2;
                $barFill = $isLast ? '#0B57D0' : ($isPrev ? '#A8C7FA' : '#D3E3FD');
                $svgPoints[] = $cx . ',' . $y;
                $barData[] = [
                    'x' => $x,
                    'y' => $y,
                    'cx' => $cx,
                    'h' => $barH,
                    'fill' => $barFill,
                    'month' => $point['month'],
                    'isLast' => $isLast,
                ];
            }
          @endphp

          <div class="w-100 overflow-x-auto">
            <svg viewBox="0 0 560 195" class="w-100" style="min-width: 420px; height: 210px;" role="img" aria-label="Grafik Omzet Sewa Bulanan 2026">
              <!-- Horizontal Grid Lines -->
              <line x1="45" y1="25" x2="540" y2="25" stroke="#EDF2FA" stroke-width="1" />
              <line x1="45" y1="68" x2="540" y2="68" stroke="#EDF2FA" stroke-width="1" />
              <line x1="45" y1="112" x2="540" y2="112" stroke="#EDF2FA" stroke-width="1" />
              <line x1="45" y1="155" x2="540" y2="155" stroke="#E0E3E7" stroke-width="1" />

              <!-- Y-Axis Labels -->
              <text x="5" y="29" font-size="10" fill="#747775">120jt</text>
              <text x="5" y="72" font-size="10" fill="#747775">90jt</text>
              <text x="5" y="116" font-size="10" fill="#747775">60jt</text>
              <text x="5" y="159" font-size="10" fill="#747775">30jt</text>

              <!-- Bars -->
              @foreach ($barData as $bar)
                <rect x="{{ $bar['x'] }}" y="{{ $bar['y'] }}" width="36" height="{{ $bar['h'] }}" rx="8" fill="{{ $bar['fill'] }}" />
              @endforeach

              <!-- Trend Line -->
              <polyline fill="none" stroke="#0B57D0" stroke-width="2.5" points="{{ implode(' ', $svgPoints) }}" />
              @foreach ($barData as $bar)
                @if ($bar['isLast'])
                  <circle cx="{{ $bar['cx'] }}" cy="{{ $bar['y'] }}" r="5" fill="#188038" stroke="#FFFFFF" stroke-width="2" />
                @else
                  <circle cx="{{ $bar['cx'] }}" cy="{{ $bar['y'] }}" r="4" fill="#0B57D0" />
                @endif
                <text
                  x="{{ $bar['x'] + 8 }}"
                  y="178"
                  font-size="11"
                  font-weight="{{ $bar['isLast'] ? '700' : '400' }}"
                  fill="{{ $bar['isLast'] ? '#0B57D0' : '#444746' }}"
                >{{ $bar['month'] }}</text>
              @endforeach
            </svg>
          </div>
        </x-admin.card>
      </div>
    </div>

    {{-- Bottom Row: Antrian Persetujuan Pesanan + Recent Activity --}}
    <div class="row g-4">
      <div class="col-12 col-lg-7">
        <x-admin.card
          title="Antrian Persetujuan Pesanan Masuk"
          subtitle="Validasi ketersediaan stok &amp; kunci kuota tanggal acara"
          class="h-100"
        >
          <x-slot:headerAction>
            <a href="{{ route('admin.orders') }}" class="text-decoration-none fw-semibold" style="font-size: 0.75rem; color: var(--g-blue);">
              Lihat Semua ({{ count($orders) }})
            </a>
          </x-slot:headerAction>

          <div class="d-flex flex-column gap-3">
            @forelse ($pendingOrders as $ord)
              @php
                $itemSummary = implode(', ', array_map(fn ($i) => $i['nama'] . ' (' . $i['qty'] . ')', $ord['items']));
                $searchHaystack = $ord['id'] . ' ' . $ord['wo'] . ' ' . $ord['acara'] . ' ' . $ord['lokasi'] . ' ' . $itemSummary;
              @endphp
              <div
                class="queue-item-card d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3"
                data-queue-order="{{ $ord['id'] }}"
                data-search="{{ $searchHaystack }}"
              >
                <div class="min-w-0">
                  <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="fw-bold" style="font-size: 0.75rem; color: var(--g-blue);">#{{ $ord['id'] }}</span>
                    <span style="font-size: 0.75rem; color: var(--g-subtext);">&bull; Acara: <strong>{{ $ord['tgl_acara'] }}</strong></span>
                    <span data-queue-status></span>
                  </div>
                  <h3 class="font-display fw-semibold mt-1 mb-1" style="font-size: 0.9375rem; color: var(--g-text);">
                    {{ $ord['wo'] }} &mdash; {{ $ord['acara'] }}
                  </h3>
                  <p class="mb-2" style="font-size: 0.75rem; color: var(--g-subtext);">{{ $itemSummary }}</p>
                  <span class="g-badge g-badge-green" style="font-size: 11px;">
                    <span class="material-symbols-rounded" style="font-size: 14px;">check_circle</span>
                    <span>Stok Tersedia di Gudang untuk Tanggal Tersebut</span>
                  </span>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0" data-queue-actions>
                  @if ($can['manage_orders'])
                    <button
                      type="button"
                      onclick="AdminPortal.handleDemoApproval(this, '{{ $ord['id'] }}', 'reject')"
                      class="btn-g-danger-outline"
                    >
                      Tolak
                    </button>
                    <button
                      type="button"
                      onclick="AdminPortal.handleDemoApproval(this, '{{ $ord['id'] }}', 'approve')"
                      class="btn-g-success"
                    >
                      Setujui &amp; Kunci Stok
                    </button>
                  @else
                    <span class="g-badge g-badge-neutral">Akses Lihat Saja</span>
                  @endif
                </div>
              </div>
            @empty
              <p class="text-center py-4 mb-0" style="font-size: 0.875rem; color: var(--g-subtext);">
                Semua pesanan baru telah ditinjau.
              </p>
            @endforelse

            <p id="dashboardQueueEmptySearch" class="d-none text-center py-3 mb-0" style="font-size: 0.8125rem; color: var(--g-subtext);">
              Tidak ada pesanan menunggu review yang cocok dengan kata kunci pencarian.
            </p>
          </div>
        </x-admin.card>
      </div>

      <div class="col-12 col-lg-5">
        <x-admin.card title="Recent Activity" class="h-100">
          @if ($can['view_audit'])
            <x-slot:headerAction>
              <a href="{{ route('admin.audit') }}" class="text-decoration-none fw-semibold" style="font-size: 0.75rem; color: var(--g-blue);">
                Log Audit
              </a>
            </x-slot:headerAction>
          @endif

          <div class="d-flex flex-column gap-3">
            @foreach (array_slice($auditLogs, 0, 4) as $log)
              @php $isUrgent = $log['type'] === 'URGENT'; @endphp
              <div class="d-flex align-items-start gap-3">
                <div
                  class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                  style="width: 34px; height: 34px; background-color: {{ $isUrgent ? 'var(--g-red-bg)' : 'var(--g-surface-container)' }}; color: {{ $isUrgent ? 'var(--g-red-text)' : 'var(--g-blue)' }};"
                >
                  <span class="material-symbols-rounded" style="font-size: 18px;">{{ $isUrgent ? 'priority_high' : 'sync_alt' }}</span>
                </div>
                <div class="min-w-0 flex-grow-1">
                  <p class="fw-semibold mb-0" style="font-size: 0.75rem; color: var(--g-text);">{{ $log['title'] }}</p>
                  <p class="mb-0 mt-1" style="font-size: 0.75rem; color: var(--g-subtext);">{{ $log['desc'] }}</p>
                  <span style="font-size: 10px; color: var(--g-muted);">{{ $log['time'] }}</span>
                </div>
              </div>
            @endforeach
          </div>
        </x-admin.card>
      </div>
    </div>
  </div>
@endsection
