@extends('admin.layouts.app')

@section('title', 'Pesanan & Approval')

@section('content')
  @php
    use App\Support\AdminPortalData;
  @endphp

  <x-admin.page-header
    title="Manajemen Pesanan &amp; Antrian Persetujuan"
    subtitle="Siklus hidup pesanan terintegrasi (Review &rarr; Kunci Stok &rarr; Invoice &rarr; Lunas &rarr; Pengiriman &rarr; Selesai)."
  >
    <x-slot:actions>
      @if ($can['manage_orders'])
        <button
          type="button"
          class="btn-g-primary"
          data-bs-toggle="modal"
          data-bs-target="#quickOrderModal"
        >
          <span class="material-symbols-rounded" style="font-size: 18px;">add</span>
          <span>Buat Pesanan Baru</span>
        </button>
      @else
        <span class="g-badge g-badge-neutral">Mode Lihat Saja ({{ $roleMeta['short_label'] }})</span>
      @endif
    </x-slot:actions>
  </x-admin.page-header>

  {{-- Filter Chips --}}
  <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 mb-3">
    @foreach ($statusTabs as $tab)
      <button
        type="button"
        class="g-chip {{ $tab === 'Semua' ? 'active' : '' }}"
        data-order-filter="{{ $tab }}"
        onclick="OrdersPage.setFilter('{{ $tab }}', this)"
      >
        {{ str_replace('_', ' ', $tab) }}
      </button>
    @endforeach
  </div>

  {{-- Order Cards --}}
  <div class="d-flex flex-column gap-3" id="ordersList">
    @foreach ($orders as $ord)
      @php
        $total = AdminPortalData::orderTotal($ord);
        $itemSearch = implode(' ', array_column($ord['items'], 'nama'));
        $haystack = $ord['id'] . ' ' . $ord['wo'] . ' ' . $ord['acara'] . ' ' . $ord['lokasi'] . ' ' . $itemSearch;
        $canAdvance = $can['manage_orders'] && ! in_array($ord['status'], ['Menunggu_Review', 'Selesai', 'Ditolak'], true);
      @endphp
      <div
        class="m3-card p-4"
        data-order-card="{{ $ord['id'] }}"
        data-status="{{ $ord['status'] }}"
        data-search="{{ $haystack }}"
      >
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
          <div class="min-w-0 flex-grow-1">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
              <span class="font-display fw-bold" style="font-size: 0.875rem; color: var(--g-blue);">#{{ $ord['id'] }}</span>
              <span data-order-badge>
                <x-admin.status-badge :status="$ord['status']" />
              </span>
              <span class="d-inline-flex align-items-center gap-1" style="font-size: 0.75rem; color: var(--g-subtext);">
                <span class="material-symbols-rounded" style="font-size: 15px;">event</span>
                Acara: <strong>{{ $ord['tgl_acara'] }}</strong>
              </span>
              <span class="d-inline-flex align-items-center gap-1" style="font-size: 0.75rem; color: var(--g-subtext);">
                <span class="material-symbols-rounded" style="font-size: 15px;">person</span>
                PIC: <strong>{{ $ord['field_manager'] }}</strong>
              </span>
            </div>

            <h2 class="font-display fw-semibold mb-1" style="font-size: 1rem; color: var(--g-text);">
              {{ $ord['wo'] }} &mdash; {{ $ord['acara'] }}
            </h2>
            <p class="mb-2 d-flex flex-wrap align-items-center gap-1" style="font-size: 0.75rem; color: var(--g-subtext);">
              <span class="material-symbols-rounded" style="font-size: 15px;">location_on</span>
              <span>{{ $ord['lokasi'] }} &bull; <em style="color: var(--g-muted);">"{{ $ord['catatan'] }}"</em></span>
            </p>

            <div class="d-flex flex-wrap gap-2">
              @foreach ($ord['items'] as $it)
                <span class="px-2 py-1 rounded-2 fw-medium" style="font-size: 0.75rem; background-color: var(--g-surface-container); color: var(--g-text);">
                  {{ $it['nama'] }} &times; <strong>{{ $it['qty'] }}</strong>
                </span>
              @endforeach
            </div>
          </div>

          <div class="d-flex flex-column flex-sm-row flex-lg-column align-items-start align-items-sm-center align-items-lg-end justify-content-between gap-3 border-top border-lg-0 pt-3 pt-lg-0 flex-shrink-0">
            <div class="text-lg-end">
              <span class="d-block" style="font-size: 11px; color: var(--g-subtext);">Estimasi Total Sewa</span>
              <span class="font-display fw-bold" style="font-size: 1.125rem; color: var(--g-text);">{{ AdminPortalData::formatRupiah($total) }}</span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2" data-order-actions>
              <button
                type="button"
                class="btn-g-outline"
                style="color: var(--g-blue);"
                onclick='OrdersPage.openTracking(@json($ord))'
              >
                <span class="material-symbols-rounded" style="font-size: 16px;">timeline</span>
                <span>Lacak Status</span>
              </button>

              @if ($can['manage_orders'] && $ord['status'] === 'Menunggu_Review')
                <button
                  type="button"
                  class="btn-g-danger-outline"
                  onclick="OrdersPage.openRejectModal('{{ $ord['id'] }}')"
                >
                  Tolak
                </button>
                <button
                  type="button"
                  class="btn-g-success"
                  onclick="OrdersPage.approveOrder('{{ $ord['id'] }}')"
                >
                  Setujui &amp; Kunci Stok
                </button>
              @elseif ($canAdvance)
                <button
                  type="button"
                  class="btn-g-primary"
                  onclick="OrdersPage.advanceOrder('{{ $ord['id'] }}')"
                >
                  <span>Tahap Berikutnya</span>
                  <span class="material-symbols-rounded" style="font-size: 16px;">arrow_forward</span>
                </button>
              @endif
            </div>
          </div>
        </div>
      </div>
    @endforeach

    <div id="ordersEmptyState" class="m3-card p-5 text-center d-none">
      <p class="mb-0" style="font-size: 0.875rem; color: var(--g-subtext);">Tidak ada pesanan yang cocok dengan filter atau pencarian saat ini.</p>
    </div>
  </div>

  {{-- Modal Lacak Status --}}
  <div class="modal fade" id="orderTrackingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content m3-modal-content shadow-lg">
        <div class="modal-header border-bottom">
          <div>
            <span id="trkOrderId" class="fw-bold" style="font-size: 12px; color: var(--g-blue);">#ORD</span>
            <h2 class="modal-title font-display fs-5 fw-semibold">Logistik &amp; Operasional Proyek</h2>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="p-3 rounded-4 border mb-3" style="background-color: var(--g-surface);">
            <span class="d-block" style="font-size: 12px; color: var(--g-subtext);">Nama Proyek</span>
            <strong id="trkProjectTitle" class="font-display d-block" style="font-size: 0.9375rem;"></strong>
            <div class="row g-2 mt-2" style="font-size: 12px;">
              <div class="col-6">
                <span class="d-block" style="color: var(--g-subtext);">Tanggal Event</span>
                <strong id="trkEventDate"></strong>
              </div>
              <div class="col-6">
                <span class="d-block" style="color: var(--g-subtext);">PIC Lapangan</span>
                <strong id="trkFieldManager"></strong>
              </div>
            </div>
          </div>
          <div id="trkTimeline" class="d-flex flex-column gap-3 ps-1"></div>
        </div>
        <div class="modal-footer border-top">
          @if ($can['view_fleet'])
            <a href="{{ route('admin.fleet') }}" class="btn-g-outline" style="color: var(--g-blue);">Lihat Peta Armada</a>
          @endif
          <button type="button" class="btn-g-primary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Modal Tolak Pesanan dengan Alasan --}}
  @if ($can['manage_orders'])
    <div class="modal fade" id="rejectOrderModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content m3-modal-content shadow-lg">
          <div class="modal-header border-bottom">
            <h2 class="modal-title font-display fs-5 fw-semibold">Tolak Pesanan <span id="rejectOrderLabel"></span></h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <form onsubmit="OrdersPage.submitReject(event)">
            <div class="modal-body">
              <input type="hidden" id="rejectOrderId" />
              <label for="rejectReason" class="form-label small fw-medium text-secondary">Alasan Penolakan (Wajib sesuai PRD)</label>
              <textarea id="rejectReason" rows="3" required class="form-control rounded-3" placeholder="Misal: Stok tenda sarnafil pada tanggal acara sudah penuh terkunci."></textarea>
            </div>
            <div class="modal-footer border-top">
              <button type="button" class="btn-g-outline" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn-g-danger-outline" style="background-color: var(--g-red-text); color: #FFFFFF;">Konfirmasi Tolak</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
@endsection

@push('scripts')
<script>
  window.OrdersPage = (function () {
    let activeFilter = 'Semua';
    const orderFlow = ['Menunggu_Review', 'Dikonfirmasi', 'Invoice_Dibuat', 'Lunas', 'Dijadwalkan', 'Dalam_Pengiriman', 'Dipasang', 'Dalam_Pembongkaran', 'Kembali', 'Selesai'];

    function applyFilters() {
      const q = (document.getElementById('adminGlobalSearch')?.value || document.getElementById('adminMobileSearch')?.value || '').trim().toLowerCase();
      const cards = document.querySelectorAll('[data-order-card]');
      let visible = 0;

      cards.forEach((card) => {
        const status = card.getAttribute('data-status');
        const haystack = (card.getAttribute('data-search') || '').toLowerCase();
        const matchStatus = activeFilter === 'Semua' || status === activeFilter;
        const matchQuery = !q || haystack.includes(q);
        const show = matchStatus && matchQuery;
        card.classList.toggle('d-none', !show);
        if (show) visible++;
      });

      document.getElementById('ordersEmptyState')?.classList.toggle('d-none', visible > 0);
    }

    function setFilter(status, btnEl) {
      activeFilter = status;
      document.querySelectorAll('[data-order-filter]').forEach((el) => el.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      applyFilters();
    }

    function approveOrder(orderId) {
      const card = document.querySelector('[data-order-card="' + orderId + '"]');
      if (!card) return;
      card.setAttribute('data-status', 'Dikonfirmasi');
      const badgeSlot = card.querySelector('[data-order-badge]');
      if (badgeSlot) badgeSlot.innerHTML = '<span class="g-badge g-badge-blue">Dikonfirmasi</span>';
      const actions = card.querySelector('[data-order-actions]');
      if (actions) {
        const trackBtn = actions.querySelector('button')?.outerHTML || '';
        actions.innerHTML = trackBtn + ' <span class="g-badge g-badge-green">Stok Dikunci (Pratinjau)</span>';
      }
      AdminPortal.showSnackbar('Pesanan #' + orderId + ' disetujui & stok dikunci (simulasi UI).', 'check_circle');
      applyFilters();
    }

    function openRejectModal(orderId) {
      document.getElementById('rejectOrderId').value = orderId;
      document.getElementById('rejectOrderLabel').textContent = '#' + orderId;
      document.getElementById('rejectReason').value = '';
      bootstrap.Modal.getOrCreateInstance(document.getElementById('rejectOrderModal')).show();
    }

    function submitReject(event) {
      event.preventDefault();
      const orderId = document.getElementById('rejectOrderId').value;
      const reason = document.getElementById('rejectReason').value.trim();
      const card = document.querySelector('[data-order-card="' + orderId + '"]');
      if (card) {
        card.setAttribute('data-status', 'Ditolak');
        const badgeSlot = card.querySelector('[data-order-badge]');
        if (badgeSlot) badgeSlot.innerHTML = '<span class="g-badge g-badge-red">Ditolak</span>';
        const actions = card.querySelector('[data-order-actions]');
        if (actions) {
          const trackBtn = actions.querySelector('button')?.outerHTML || '';
          actions.innerHTML = trackBtn + ' <span class="g-badge g-badge-red" title="' + reason.replace(/"/g, '&quot;') + '">Ditolak</span>';
        }
      }
      bootstrap.Modal.getOrCreateInstance(document.getElementById('rejectOrderModal')).hide();
      AdminPortal.showSnackbar('Pesanan #' + orderId + ' ditolak: ' + reason, 'cancel');
      applyFilters();
    }

    function advanceOrder(orderId) {
      const card = document.querySelector('[data-order-card="' + orderId + '"]');
      if (!card) return;
      const curr = card.getAttribute('data-status');
      const idx = orderFlow.indexOf(curr);
      if (idx >= 0 && idx < orderFlow.length - 1) {
        const next = orderFlow[idx + 1];
        card.setAttribute('data-status', next);
        const badgeSlot = card.querySelector('[data-order-badge]');
        if (badgeSlot) {
          badgeSlot.innerHTML = '<span class="g-badge g-badge-blue">' + next.replace(/_/g, ' ') + '</span>';
        }
        AdminPortal.showSnackbar('Status #' + orderId + ' diperbarui ke "' + next.replace(/_/g, ' ') + '".');
        applyFilters();
      }
    }

    function openTracking(ord) {
      document.getElementById('trkOrderId').textContent = '#' + ord.id;
      document.getElementById('trkProjectTitle').textContent = ord.wo + ' — ' + ord.acara;
      document.getElementById('trkEventDate').textContent = ord.tgl_acara;
      document.getElementById('trkFieldManager').textContent = ord.field_manager;

      const steps = [
        { key: 'Menunggu_Review', label: 'Pesanan Diajukan oleh WO', time: ord.tgl_pesan + ', 09:15 WIB' },
        { key: 'Dikonfirmasi', label: 'Direview & Dikonfirmasi Manajer (Stok Dikunci)', time: ord.tgl_pesan + ', 14:30 WIB' },
        { key: 'Lunas', label: 'Invoice Diterbitkan & Pembayaran Lunas Terverifikasi', time: 'Sebelum Penjadwalan' },
        { key: 'Dijadwalkan', label: 'Jadwal Loading, Kru & Armada Ditetapkan', time: 'H-2 Sebelum Acara' },
        { key: 'Dalam_Pengiriman', label: 'Dalam Perjalanan ke Lokasi Venue (GPS Aktif)', time: 'Hari H, 07:00 WIB' },
        { key: 'Dipasang', label: 'Pemasangan Perlengkapan Selesai (Foto QC)', time: 'Hari H, 11:30 WIB' },
        { key: 'Selesai', label: 'Pembongkaran & Kembali ke Gudang (QC OK)', time: 'Pasca Acara' },
      ];

      const card = document.querySelector('[data-order-card="' + ord.id + '"]');
      const currStatus = card ? card.getAttribute('data-status') : ord.status;
      const currIdx = orderFlow.indexOf(currStatus);

      document.getElementById('trkTimeline').innerHTML = steps.map((st) => {
        const done = currIdx >= orderFlow.indexOf(st.key) && currStatus !== 'Ditolak';
        return `
          <div class="d-flex align-items-start gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
              style="width: 28px; height: 28px; background: ${done ? '#188038' : '#EDF2FA'}; color: ${done ? '#FFFFFF' : '#747775'};">
              <span class="material-symbols-rounded" style="font-size: 16px;">${done ? 'check' : 'radio_button_unchecked'}</span>
            </div>
            <div>
              <div class="fw-semibold" style="font-size: 12px; color: ${done ? '#1F1F1F' : '#747775'};">${st.label}</div>
              <div style="font-size: 11px; color: #444746;">${st.time}</div>
            </div>
          </div>
        `;
      }).join('');

      bootstrap.Modal.getOrCreateInstance(document.getElementById('orderTrackingModal')).show();
    }

    document.addEventListener('DOMContentLoaded', () => {
      document.getElementById('adminGlobalSearch')?.addEventListener('input', applyFilters);
      document.getElementById('adminMobileSearch')?.addEventListener('input', applyFilters);
    });

    return { setFilter, approveOrder, openRejectModal, submitReject, advanceOrder, openTracking };
  })();
</script>
@endpush
