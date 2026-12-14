@extends('admin.layouts.app')

@section('title', 'Log Audit & Notifikasi')

@section('content')
  @php
    $totalLogs = count($auditLogs);
    $urgentCount = count(array_filter($auditLogs, fn ($l) => $l['type'] === 'URGENT'));
    $systemCount = count(array_filter($auditLogs, fn ($l) => $l['type'] === 'SYSTEM'));
    $infoCount = count(array_filter($auditLogs, fn ($l) => $l['type'] === 'INFO'));
  @endphp

  <x-admin.page-header
    title="Log Audit &amp; Notifikasi Sistem"
    subtitle="Pemantauan perubahan stok, status pesanan, transaksi keuangan, serta laporan kerusakan beserta pelakunya."
  >
    <x-slot:actions>
      <span class="g-badge g-badge-blue">Mode Audit (Lihat Saja)</span>
    </x-slot:actions>
  </x-admin.page-header>

  {{-- Kartu Filter Kategori Log --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-sm-3">
      <button type="button" class="m3-card p-3 p-sm-4 w-100 text-start border-2" style="border-color: var(--g-blue);" data-audit-tab="Semua" onclick="AuditPage.setFilter('Semua', this)">
        <span class="d-block" style="font-size: 12px; color: var(--g-subtext);">Total Log</span>
        <span class="font-display fw-bold d-block mt-1" style="font-size: 1.5rem; color: var(--g-text);">{{ $totalLogs }}</span>
      </button>
    </div>

    <div class="col-6 col-sm-3">
      <button type="button" class="m3-card p-3 p-sm-4 w-100 text-start" style="background-color: rgba(252, 232, 230, 0.45); border-color: var(--g-red-border);" data-audit-tab="URGENT" onclick="AuditPage.setFilter('URGENT', this)">
        <span class="d-block fw-semibold" style="font-size: 12px; color: var(--g-red-text);">Urgent Alert</span>
        <span class="font-display fw-bold d-block mt-1" style="font-size: 1.5rem; color: var(--g-red-text);">{{ $urgentCount }}</span>
      </button>
    </div>

    <div class="col-6 col-sm-3">
      <button type="button" class="m3-card p-3 p-sm-4 w-100 text-start" data-audit-tab="SYSTEM" onclick="AuditPage.setFilter('SYSTEM', this)">
        <span class="d-block fw-semibold" style="font-size: 12px; color: var(--g-blue);">Sistem &amp; Keuangan</span>
        <span class="font-display fw-bold d-block mt-1" style="font-size: 1.5rem; color: var(--g-blue);">{{ $systemCount }}</span>
      </button>
    </div>

    <div class="col-6 col-sm-3">
      <button type="button" class="m3-card p-3 p-sm-4 w-100 text-start" data-audit-tab="INFO" onclick="AuditPage.setFilter('INFO', this)">
        <span class="d-block fw-semibold" style="font-size: 12px; color: var(--g-green-text);">Info Operasional</span>
        <span class="font-display fw-bold d-block mt-1" style="font-size: 1.5rem; color: var(--g-green-text);">{{ $infoCount }}</span>
      </button>
    </div>
  </div>

  {{-- Daftar Log Aktivitas --}}
  <div class="d-flex flex-column gap-3" id="auditList">
    @foreach ($auditLogs as $log)
      @php $isUrgent = $log['type'] === 'URGENT'; @endphp
      <div
        class="m3-card p-4 d-flex align-items-start gap-3"
        style="{{ $isUrgent ? 'background-color: rgba(252, 232, 230, 0.4); border-color: var(--g-red-border);' : '' }}"
        data-audit-item="{{ $log['type'] }}"
        data-search="{{ $log['title'] . ' ' . $log['desc'] . ' ' . $log['actor'] . ' ' . $log['type'] }}"
      >
        <div
          class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
          style="width: 40px; height: 40px; background-color: {{ $isUrgent ? 'var(--g-red-text)' : 'var(--g-blue-container)' }}; color: {{ $isUrgent ? '#FFFFFF' : 'var(--g-blue)' }};"
        >
          <span class="material-symbols-rounded">{{ $isUrgent ? 'report' : 'receipt_long' }}</span>
        </div>
        <div class="flex-grow-1 min-w-0">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
              <x-admin.status-badge :status="$log['type']" />
              <span class="fw-medium" style="font-size: 12px; color: var(--g-subtext);">Pelaku: <strong>{{ $log['actor'] }}</strong></span>
            </div>
            <span style="font-size: 12px; color: var(--g-muted);">{{ $log['time'] }}</span>
          </div>
          <h2 class="font-display fw-semibold mt-2 mb-1" style="font-size: 0.9375rem;">{{ $log['title'] }}</h2>
          <p class="mb-0" style="font-size: 0.8125rem; color: var(--g-subtext);">{{ $log['desc'] }}</p>
        </div>
      </div>
    @endforeach

    <div id="auditEmptyState" class="m3-card p-5 text-center d-none">
      <p class="mb-0" style="font-size: 0.875rem; color: var(--g-subtext);">Tidak ada catatan log yang sesuai dengan filter.</p>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  window.AuditPage = (function () {
    let typeFilter = 'Semua';

    function applyFilter() {
      const q = (document.getElementById('adminGlobalSearch')?.value || document.getElementById('adminMobileSearch')?.value || '').trim().toLowerCase();
      let visible = 0;

      document.querySelectorAll('[data-audit-item]').forEach((card) => {
        const type = card.getAttribute('data-audit-item');
        const s = (card.getAttribute('data-search') || '').toLowerCase();
        const show = (typeFilter === 'Semua' || type === typeFilter) && (!q || s.includes(q));
        card.classList.toggle('d-none', !show);
        if (show) visible++;
      });

      document.getElementById('auditEmptyState')?.classList.toggle('d-none', visible > 0);
    }

    function setFilter(type, btnEl) {
      typeFilter = type;
      document.querySelectorAll('[data-audit-tab]').forEach((el) => {
        el.style.borderColor = el.getAttribute('data-audit-tab') === 'URGENT' ? 'var(--g-red-border)' : 'var(--g-outline)';
        el.classList.remove('border-2');
      });
      if (btnEl) {
        btnEl.classList.add('border-2');
        btnEl.style.borderColor = type === 'URGENT' ? 'var(--g-red-text)' : 'var(--g-blue)';
      }
      applyFilter();
    }

    document.addEventListener('DOMContentLoaded', () => {
      document.getElementById('adminGlobalSearch')?.addEventListener('input', applyFilter);
      document.getElementById('adminMobileSearch')?.addEventListener('input', applyFilter);
    });

    return { setFilter };
  })();
</script>
@endpush
