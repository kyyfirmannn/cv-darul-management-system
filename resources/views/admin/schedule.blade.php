@extends('admin.layouts.app')

@section('title', 'Jadwal & Kru')

@section('content')
  <x-admin.page-header
    title="Jadwal Tugas &amp; Koordinasi Kru"
    subtitle="Sinkronisasi jadwal loading gudang, pemasangan dekorasi, dan pembongkaran acara."
  >
    <x-slot:actions>
      @if ($can['manage_schedule'])
        <button
          type="button"
          class="btn-g-primary"
          data-bs-toggle="modal"
          data-bs-target="#newScheduleModal"
        >
          <span class="material-symbols-rounded" style="font-size: 18px;">event_available</span>
          <span>Buat Jadwal Pemasangan</span>
        </button>
      @else
        <span class="g-badge g-badge-neutral">Mode Lihat Saja ({{ $roleMeta['short_label'] }})</span>
      @endif
    </x-slot:actions>
  </x-admin.page-header>

  {{-- Pemilih Hari Mingguan (Gaya Google Calendar) --}}
  <x-admin.card class="mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <span class="font-display fw-semibold" style="font-size: 0.875rem;">Juni / Juli 2026</span>
      <span class="fw-medium" style="font-size: 12px; color: var(--g-blue);">Pilih Hari Operasional</span>
    </div>
    <div class="row g-2">
      @foreach ($days as $day)
        @php $isDefaultDay = $day['key'] === 'Rab 14'; @endphp
        <div class="col-4 col-sm-2">
          <button
            type="button"
            class="schedule-day-btn w-100 {{ $isDefaultDay ? 'active' : '' }}"
            data-day-btn="{{ $day['key'] }}"
            onclick="SchedulePage.selectDay('{{ $day['key'] }}', this)"
          >
            <span class="fw-semibold" style="font-size: 10px; letter-spacing: 0.05em; opacity: 0.85;">{{ $day['d_name'] }}</span>
            <span class="font-display fw-bold" style="font-size: 1.125rem;">{{ $day['d_num'] }}</span>
          </button>
        </div>
      @endforeach
    </div>
  </x-admin.card>

  {{-- Agenda Harian --}}
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="font-display fw-semibold mb-0" style="font-size: 0.9375rem; color: var(--g-subtext);">
      Tugas Hari Terpilih (<span id="selectedDayLabel">Rab 14</span>)
    </h2>
  </div>

  <div class="d-flex flex-column gap-3" id="scheduleList">
    @foreach ($schedules as $sch)
      @php
        $borderLeft = match ($sch['status']) {
            'Berlangsung' => '#0B57D0',
            'Selesai' => '#188038',
            default => '#747775',
        };
      @endphp
      <div
        class="m3-card m3-card-hover p-4 {{ $sch['day'] === 'Rab 14' ? '' : 'd-none' }}"
        style="border-left: 4px solid {{ $borderLeft }};"
        data-schedule-day="{{ $sch['day'] }}"
        data-search="{{ $sch['title'] . ' ' . $sch['venue'] . ' ' . $sch['kru'] . ' ' . $sch['order_id'] }}"
      >
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
          <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
              <span class="fw-bold" style="font-size: 12px; color: var(--g-blue);">{{ $sch['time'] }} WIB</span>
              <x-admin.status-badge :status="$sch['status']" />
              <span class="px-2 py-0 rounded-2 border fw-medium" style="font-size: 12px; background-color: var(--g-surface);">{{ $sch['type'] }}</span>
            </div>
            <h3 class="font-display fw-semibold mb-1" style="font-size: 1rem;">{{ $sch['title'] }}</h3>
            <div class="d-flex flex-wrap gap-3" style="font-size: 12px; color: var(--g-subtext);">
              <span class="d-inline-flex align-items-center gap-1">
                <span class="material-symbols-rounded" style="font-size: 15px;">location_on</span>
                {{ $sch['venue'] }}
              </span>
              <span class="d-inline-flex align-items-center gap-1">
                <span class="material-symbols-rounded" style="font-size: 15px;">groups</span>
                {{ $sch['kru'] }}
              </span>
            </div>
          </div>

          <div class="flex-shrink-0">
            <button
              type="button"
              class="btn-g-outline"
              style="color: var(--g-blue);"
              onclick='SchedulePage.openDetail(@json($sch))'
            >
              Detail Proyek
            </button>
          </div>
        </div>
      </div>
    @endforeach

    <div id="scheduleEmptyDay" class="m3-card p-5 text-center d-none">
      <p class="mb-0" style="font-size: 0.875rem; color: var(--g-subtext);">Tidak ada jadwal tugas tercatat pada tanggal ini.</p>
    </div>
  </div>

  {{-- Modal Detail Jadwal --}}
  <div class="modal fade" id="scheduleDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content m3-modal-content shadow-lg">
        <div class="modal-header border-bottom">
          <div>
            <span id="schDetId" class="fw-bold" style="font-size: 12px; color: var(--g-blue);"></span>
            <h2 id="schDetTitle" class="modal-title font-display fs-5 fw-semibold"></h2>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body d-flex flex-column gap-2" style="font-size: 0.875rem;">
          <div><strong>Pesanan Terkait:</strong> <span id="schDetOrder"></span></div>
          <div><strong>Waktu:</strong> <span id="schDetTime"></span></div>
          <div><strong>Lokasi Venue:</strong> <span id="schDetVenue"></span></div>
          <div><strong>Tim Kru Ditugaskan:</strong> <span id="schDetKru"></span></div>
          <div><strong>Aktivitas:</strong> <span id="schDetType"></span></div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn-g-primary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Modal Buat Jadwal (Hanya untuk Pesanan Lunas sesuai PRD) --}}
  @if ($can['manage_schedule'])
    <div class="modal fade" id="newScheduleModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content m3-modal-content shadow-lg">
          <div class="modal-header border-bottom">
            <h2 class="modal-title font-display fs-5 fw-semibold">Buat Jadwal Operasional Baru</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <form onsubmit="SchedulePage.submitNew(event)">
            <div class="modal-body d-flex flex-column gap-3">
              <div>
                <label for="schOrder" class="form-label small fw-medium text-secondary mb-1">Pesanan Berstatus Lunas (Aturan PRD)</label>
                <select id="schOrder" class="form-select rounded-3" required>
                  @forelse ($lunasOrders as $lo)
                    <option value="{{ $lo['id'] }}">#{{ $lo['id'] }} — {{ $lo['wo'] }} ({{ $lo['acara'] }})</option>
                  @empty
                    <option value="">Tidak ada pesanan berstatus Lunas</option>
                  @endforelse
                </select>
              </div>
              <div class="row g-3">
                <div class="col-6">
                  <label for="schDay" class="form-label small fw-medium text-secondary mb-1">Hari Jadwal</label>
                  <select id="schDay" class="form-select rounded-3">
                    @foreach ($days as $day)
                      <option value="{{ $day['key'] }}">{{ $day['key'] }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-6">
                  <label for="schType" class="form-label small fw-medium text-secondary mb-1">Jenis Aktivitas</label>
                  <select id="schType" class="form-select rounded-3">
                    <option value="Loading">Loading Gudang</option>
                    <option value="Pemasangan">Pemasangan Dekorasi</option>
                    <option value="Pembongkaran">Pembongkaran</option>
                  </select>
                </div>
              </div>
              <div class="row g-3">
                <div class="col-12 col-sm-6">
                  <label for="schKru" class="form-label small fw-medium text-secondary mb-1">Penugasan Tim Kru</label>
                  <input id="schKru" type="text" required value="Kru Lapangan 04 (5 Orang)" class="form-control rounded-3" />
                </div>
                <div class="col-12 col-sm-6">
                  <label for="schArmada" class="form-label small fw-medium text-secondary mb-1">Armada Pengiriman</label>
                  <select id="schArmada" class="form-select rounded-3">
                    @foreach ($fleet as $tr)
                      <option value="{{ $tr['plat'] }}">{{ $tr['plat'] }} ({{ $tr['driver'] }})</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
            <div class="modal-footer border-top">
              <button type="button" class="btn-g-outline" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn-g-primary">Simpan Jadwal &amp; Tugaskan Kru</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
@endsection

@push('scripts')
<script>
  window.SchedulePage = (function () {
    let activeDay = 'Rab 14';

    function renderDay() {
      const q = (document.getElementById('adminGlobalSearch')?.value || document.getElementById('adminMobileSearch')?.value || '').trim().toLowerCase();
      let visible = 0;
      document.querySelectorAll('[data-schedule-day]').forEach((card) => {
        const day = card.getAttribute('data-schedule-day');
        const s = (card.getAttribute('data-search') || '').toLowerCase();
        const show = day === activeDay && (!q || s.includes(q));
        card.classList.toggle('d-none', !show);
        if (show) visible++;
      });
      document.getElementById('selectedDayLabel').textContent = activeDay;
      document.getElementById('scheduleEmptyDay').classList.toggle('d-none', visible > 0);
    }

    function selectDay(dayKey, btnEl) {
      activeDay = dayKey;
      document.querySelectorAll('[data-day-btn]').forEach((b) => b.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      renderDay();
    }

    function openDetail(sch) {
      document.getElementById('schDetId').textContent = '#' + sch.id;
      document.getElementById('schDetTitle').textContent = sch.title;
      document.getElementById('schDetOrder').textContent = '#' + sch.order_id;
      document.getElementById('schDetTime').textContent = sch.day + ' • ' + sch.time + ' WIB';
      document.getElementById('schDetVenue').textContent = sch.venue;
      document.getElementById('schDetKru').textContent = sch.kru;
      document.getElementById('schDetType').textContent = sch.type + ' (' + sch.status + ')';
      bootstrap.Modal.getOrCreateInstance(document.getElementById('scheduleDetailModal')).show();
    }

    function submitNew(event) {
      event.preventDefault();
      const ordId = document.getElementById('schOrder').value;
      const day = document.getElementById('schDay').value;
      if (!ordId) {
        AdminPortal.showSnackbar('Jadwal hanya dapat dibuat untuk pesanan berstatus Lunas.', 'error');
        return;
      }
      bootstrap.Modal.getOrCreateInstance(document.getElementById('newScheduleModal')).hide();
      AdminPortal.showSnackbar('Jadwal untuk #' + ordId + ' (' + day + ') berhasil disimpan (pratinjau UI).');
    }

    document.addEventListener('DOMContentLoaded', () => {
      document.getElementById('adminGlobalSearch')?.addEventListener('input', renderDay);
      document.getElementById('adminMobileSearch')?.addEventListener('input', renderDay);
    });

    return { selectDay, openDetail, submitNew };
  })();
</script>
@endpush
