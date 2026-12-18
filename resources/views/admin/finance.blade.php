@extends('admin.layouts.app')

@section('title', 'Keuangan & Payroll')

@section('content')
  @php
    use App\Support\AdminPortalData;

    $sisaLimit = max(0, $operationalCash['weekly_limit'] - $operationalCash['used']);
    $totalPayroll = array_sum(array_map(fn ($p) => $p['base_salary'] + $p['bonus'], $payroll));
  @endphp

  <x-admin.page-header
    title="Keuangan, Invoice Klien & Payroll Kru"
    subtitle="Pengelolaan kas operasional mingguan, tagihan Wedding Organizer, serta perhitungan dan pembayaran upah kru."
  >
    <x-slot:actions>
      @if ($can['manage_dana_operasional'])
        <button
          type="button"
          class="btn-g-primary"
          data-bs-toggle="modal"
          data-bs-target="#addCashExpenseModal"
        >
          <span class="material-symbols-rounded" style="font-size: 18px;">add_card</span>
          <span>Catat Pengeluaran Kas</span>
        </button>
      @elseif ($currentRole === 'super_admin')
        <span class="g-badge g-badge-neutral">Mode Lihat Saja (Super Admin)</span>
      @endif
    </x-slot:actions>
  </x-admin.page-header>

  {{-- Ringkasan Kas Operasional & Total Payroll --}}
  <div class="row g-4 mb-4">
    <div class="col-12 col-lg-7">
      <x-admin.card class="h-100">
        <div class="d-flex align-items-start justify-content-between mb-3">
          <div>
            <span class="text-uppercase fw-semibold" style="font-size: 11px; color: var(--g-subtext); letter-spacing: 0.04em;">Kas Operasional Mingguan</span>
            <h2 class="font-display fw-bold mt-1 mb-0" style="font-size: 1.75rem;">{{ AdminPortalData::formatRupiah($operationalCash['weekly_limit']) }}</h2>
          </div>
          <div class="icon-box-40" style="background-color: var(--g-blue-container); color: var(--g-blue);">
            <span class="material-symbols-rounded">account_balance_wallet</span>
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-12 col-sm-6">
            <div class="p-3 rounded-4 border" style="background-color: rgba(252, 232, 230, 0.6); border-color: var(--g-red-border) !important;">
              <span class="d-block" style="font-size: 12px; color: var(--g-red-dark);">Terpakai Minggu Ini</span>
              <span id="kasUsedVal" class="font-display fw-bold" style="font-size: 1.125rem; color: var(--g-red-text);">{{ AdminPortalData::formatRupiah($operationalCash['used']) }}</span>
            </div>
          </div>
          <div class="col-12 col-sm-6">
            <div class="p-3 rounded-4 border" style="background-color: rgba(230, 244, 234, 0.7); border-color: #CEEAD6 !important;">
              <span class="d-block" style="font-size: 12px; color: var(--g-green-text);">Sisa Limit Kas</span>
              <span id="kasRemainVal" class="font-display fw-bold" style="font-size: 1.125rem; color: var(--g-green-text);">{{ AdminPortalData::formatRupiah($sisaLimit) }}</span>
            </div>
          </div>
        </div>

        <div class="pt-3 border-top">
          <p class="fw-semibold mb-2" style="font-size: 11px; color: var(--g-subtext);">Rincian Pengeluaran Terakhir:</p>
          <div class="d-flex flex-column gap-2" id="kasExpenseList">
            @foreach (array_slice($operationalCash['expenses'], 0, 3) as $ex)
              <div class="d-flex align-items-center justify-content-between gap-2" style="font-size: 12px;">
                <span class="text-truncate">{{ $ex['ket'] }} <span style="color: var(--g-muted);">({{ $ex['tgl'] }})</span></span>
                <span class="fw-semibold flex-shrink-0" style="color: var(--g-red-text);">{{ AdminPortalData::formatRupiah(-$ex['nominal']) }}</span>
              </div>
            @endforeach
          </div>
        </div>
      </x-admin.card>
    </div>

    <div class="col-12 col-lg-5">
      <div class="m3-card p-4 h-100 text-white d-flex flex-column justify-content-between" style="background-color: var(--g-blue-text); border-color: var(--g-blue-text);">
        <div>
          <span class="text-uppercase fw-semibold" style="font-size: 11px; color: #A8C7FA; letter-spacing: 0.04em;">Total Payroll Periode Ini</span>
          <h2 id="totalPayrollDisplay" class="font-display fw-bold mt-1 mb-1" style="font-size: 1.75rem;">{{ AdminPortalData::formatRupiah($totalPayroll) }}</h2>
          <p class="mb-0" style="font-size: 12px; color: #C2E7FF;">
            Mencakup gaji pokok &amp; insentif bonus proyek untuk {{ count($payroll) }} personel lapangan aktif.
          </p>
        </div>

        <div class="mt-4 pt-3 border-top border-light border-opacity-25 d-flex flex-wrap align-items-center justify-content-between gap-2">
          <span style="font-size: 12px; color: #A8C7FA;">
            @if ($can['calc_upah'])
              Manajer: ubah bonus pada tabel di bawah
            @elseif ($can['pay_upah'])
              Keuangan: verifikasi &amp; bayar upah kru
            @else
              Akses lihat saja
            @endif
          </span>
          @if ($can['pay_upah'])
            <button
              type="button"
              onclick="FinancePage.payAllPayroll()"
              class="btn rounded-pill fw-bold"
              style="background-color: var(--g-fab-bg); color: var(--g-fab-text); font-size: 12px; min-height: 40px;"
            >
              Proses Transfer Gaji
            </button>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- Tabel Upah & Bonus Kru --}}
  <div class="mb-4">
    <x-admin.table
      title="Daftar Gaji Kru Lapangan & Insentif Proyek"
      subtitle="{{ $can['calc_upah'] ? 'Ubah nominal Insentif Bonus Proyek untuk menghitung total penerimaan kru.' : 'Rincian upah pokok dan bonus proyek personel lapangan.' }}"
      badge="{{ count($payroll) }} Personel"
    >
      <x-slot:head>
        <th>Nama Kru</th>
        <th>Jabatan</th>
        <th>Base Salary</th>
        <th class="text-center">Job Selesai</th>
        <th>Insentif Bonus (Rp)</th>
        <th>Status</th>
        <th class="text-end">Total Diterima</th>
        @if ($can['pay_upah'])
          <th class="text-end">Aksi</th>
        @endif
      </x-slot:head>

      @foreach ($payroll as $p)
        <tr data-payroll-row="{{ $p['id'] }}" data-base="{{ $p['base_salary'] }}" data-bonus="{{ $p['bonus'] }}">
          <td class="fw-semibold">{{ $p['nama'] }}</td>
          <td style="font-size: 12px; color: var(--g-subtext);">{{ $p['jabatan'] }}</td>
          <td style="font-size: 12px;">{{ AdminPortalData::formatRupiah($p['base_salary']) }}</td>
          <td class="text-center">
            <span class="g-badge g-badge-blue">{{ $p['jobs'] }}</span>
          </td>
          <td>
            @if ($can['calc_upah'])
              <input
                type="number"
                step="50000"
                min="0"
                value="{{ $p['bonus'] }}"
                onchange="FinancePage.updateBonus('{{ $p['id'] }}', this)"
                class="form-control form-control-sm rounded-3 fw-semibold"
                style="width: 140px;"
                aria-label="Insentif bonus {{ $p['nama'] }}"
              />
            @else
              <span class="fw-semibold" style="font-size: 12px;">{{ AdminPortalData::formatRupiah($p['bonus']) }}</span>
            @endif
          </td>
          <td>
            <span data-payroll-status>
              <x-admin.status-badge :status="$p['status_bayar']" />
            </span>
          </td>
          <td class="text-end font-display fw-bold" data-payroll-total style="color: var(--g-green-text);">
            {{ AdminPortalData::formatRupiah($p['base_salary'] + $p['bonus']) }}
          </td>
          @if ($can['pay_upah'])
            <td class="text-end">
              @if ($p['status_bayar'] !== 'Dibayar')
                <button
                  type="button"
                  class="btn-g-success"
                  style="min-height: 36px; font-size: 12px;"
                  onclick="FinancePage.paySingle('{{ $p['id'] }}', '{{ $p['nama'] }}', this)"
                >
                  Bayar Upah
                </button>
              @else
                <span style="font-size: 12px; color: var(--g-muted);">Selesai</span>
              @endif
            </td>
          @endif
        </tr>
      @endforeach
    </x-admin.table>
  </div>

  {{-- Tabel Invoice Tagihan Klien / WO --}}
  <x-admin.table
    title="Daftar Invoice Tagihan Klien / WO"
    subtitle="Penerbitan invoice, verifikasi bukti transfer, dan penandaan jatuh tempo."
  >
    @if ($can['create_invoice'])
      <x-slot:headerAction>
        <button
          type="button"
          class="btn-g-primary"
          data-bs-toggle="modal"
          data-bs-target="#generateInvoiceModal"
        >
          <span class="material-symbols-rounded" style="font-size: 18px;">receipt_long</span>
          <span>Generate Invoice</span>
        </button>
      </x-slot:headerAction>
    @endif

    <x-slot:head>
      <th>Invoice ID</th>
      <th>Wedding Organizer</th>
      <th>Tanggal &amp; Jatuh Tempo</th>
      <th>Total Tagihan</th>
      <th>Status</th>
      <th class="text-end">Aksi</th>
    </x-slot:head>

    @foreach ($invoices as $inv)
      @php
        $net = max(0, $inv['total'] - $inv['diskon']);
        $isLunas = $inv['status_bayar'] === 'Lunas';
      @endphp
      <tr data-invoice-row="{{ $inv['id'] }}">
        <td class="fw-bold" style="color: var(--g-blue);">#{{ $inv['id'] }}</td>
        <td>
          <span class="fw-medium">{{ $inv['wo'] }}</span>
          <span style="font-size: 12px; color: var(--g-muted);">(#{{ $inv['order_id'] }})</span>
        </td>
        <td style="font-size: 12px; color: var(--g-subtext);">
          <div>Terbit: {{ $inv['tanggal'] }}</div>
          <div>Tempo: {{ $inv['jatuh_tempo'] }}</div>
        </td>
        <td class="font-display fw-bold">{{ AdminPortalData::formatRupiah($net) }}</td>
        <td>
          <span data-invoice-badge>
            <x-admin.status-badge :status="$inv['status_bayar']" />
          </span>
        </td>
        <td class="text-end">
          <div class="d-inline-flex flex-wrap justify-content-end gap-2">
            <button
              type="button"
              class="btn-g-outline"
              style="min-height: 36px; font-size: 12px; color: var(--g-blue);"
              onclick='FinancePage.openInvoiceModal(@json($inv))'
            >
              Detail &amp; PDF
            </button>
            @if ($can['verify_payment'] && ! $isLunas)
              <button
                type="button"
                class="btn-g-success"
                style="min-height: 36px; font-size: 12px;"
                onclick="FinancePage.verifyInvoice('{{ $inv['id'] }}', this)"
              >
                Verifikasi Lunas
              </button>
            @endif
          </div>
        </td>
      </tr>
    @endforeach
  </x-admin.table>

  {{-- Modal Catat Pengeluaran Kas (Khusus Keuangan) --}}
  @if ($can['manage_dana_operasional'])
    <div class="modal fade" id="addCashExpenseModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content m3-modal-content shadow-lg">
          <div class="modal-header border-bottom">
            <h2 class="modal-title font-display fs-5 fw-semibold">Catat Pengeluaran Kas Operasional</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <form onsubmit="FinancePage.submitExpense(event)">
            <div class="modal-body d-flex flex-column gap-3">
              <div>
                <label for="kasKet" class="form-label small fw-medium text-secondary mb-1">Keterangan Pengeluaran</label>
                <input id="kasKet" type="text" required placeholder="Misal: BBM &amp; Tol Pengiriman ICE BSD" class="form-control rounded-3" />
              </div>
              <div>
                <label for="kasNom" class="form-label small fw-medium text-secondary mb-1">Nominal (Rp)</label>
                <input id="kasNom" type="number" min="1000" required value="350000" class="form-control rounded-3 fw-semibold" />
              </div>
            </div>
            <div class="modal-footer border-top">
              <button type="button" class="btn-g-outline" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn-g-primary">Simpan Pengeluaran</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  {{-- Modal Generate Invoice (Manajer / Keuangan) --}}
  @if ($can['create_invoice'])
    <div class="modal fade" id="generateInvoiceModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content m3-modal-content shadow-lg">
          <div class="modal-header border-bottom">
            <h2 class="modal-title font-display fs-5 fw-semibold">Generate Invoice Pesanan Dikonfirmasi</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <form onsubmit="FinancePage.submitInvoice(event)">
            <div class="modal-body d-flex flex-column gap-3">
              <div>
                <label for="genInvOrder" class="form-label small fw-medium text-secondary mb-1">Pesanan Berstatus Dikonfirmasi</label>
                <select id="genInvOrder" class="form-select rounded-3" required>
                  @forelse ($confirmedOrders as $co)
                    <option value="{{ $co['id'] }}">#{{ $co['id'] }} — {{ $co['wo'] }} ({{ AdminPortalData::formatRupiah(AdminPortalData::orderTotal($co)) }})</option>
                  @empty
                    <option value="">Tidak ada pesanan Dikonfirmasi</option>
                  @endforelse
                </select>
              </div>
              <div class="row g-3">
                <div class="col-6">
                  <label for="genInvDiskon" class="form-label small fw-medium text-secondary mb-1">Diskon (Rp)</label>
                  <input id="genInvDiskon" type="number" min="0" value="0" class="form-control rounded-3" />
                </div>
                <div class="col-6">
                  <label for="genInvTempo" class="form-label small fw-medium text-secondary mb-1">Batas Bayar</label>
                  <input id="genInvTempo" type="date" required value="2026-07-05" class="form-control rounded-3" />
                </div>
              </div>
            </div>
            <div class="modal-footer border-top">
              <button type="button" class="btn-g-outline" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn-g-primary">Terbitkan Invoice</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  {{-- Modal Detail & PDF Invoice --}}
  <div class="modal fade" id="invoiceDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content m3-modal-content shadow-lg">
        <div class="modal-header border-bottom">
          <div>
            <span class="fw-bold" style="font-size: 11px; color: var(--g-blue);">DOKUMEN TAGIHAN RESMI</span>
            <h2 id="invModTitle" class="modal-title font-display fs-5 fw-bold">Invoice #INV</h2>
          </div>
          <span id="invModBadge" class="g-badge g-badge-amber">STATUS</span>
        </div>
        <div class="modal-body">
          <div class="p-3 rounded-4 border mb-3" style="background-color: var(--g-surface); font-size: 12px;">
            <div class="row g-2">
              <div class="col-6">
                <span class="d-block" style="color: var(--g-subtext);">Ditagihkan Kepada:</span>
                <strong id="invModWo" class="d-block" style="font-size: 14px;"></strong>
                <span id="invModClient" style="color: var(--g-muted);"></span>
              </div>
              <div class="col-6 text-end">
                <div>Tanggal: <strong id="invModDate"></strong></div>
                <div>Metode: <strong id="invModMethod"></strong></div>
                <div>Rekening: <strong>BCA 7720-8819-00</strong></div>
              </div>
            </div>
          </div>

          <div id="invModItems" class="d-flex flex-column gap-2 mb-3"></div>

          <div class="pt-2 border-top d-flex justify-content-between" style="font-size: 12px; color: var(--g-subtext);">
            <span>Diskon Kemitraan</span>
            <span id="invModDiscount">{{ AdminPortalData::formatRupiah(0) }}</span>
          </div>
          <div class="pt-1 d-flex justify-content-between font-display fw-bold" style="font-size: 1rem; color: var(--g-blue);">
            <span>Total Tagihan</span>
            <span id="invModTotal">{{ AdminPortalData::formatRupiah(0) }}</span>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn-g-outline" data-bs-dismiss="modal">Tutup</button>
          <button type="button" onclick="window.print()" class="btn-g-primary">
            <span class="material-symbols-rounded" style="font-size: 16px;">download</span>
            <span>Cetak / Unduh PDF</span>
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  window.FinancePage = (function () {
    const ordersMap = @json(collect($orders)->keyBy('id'));
    let weeklyLimit = {{ $operationalCash['weekly_limit'] }};
    let kasUsed = {{ $operationalCash['used'] }};

    const rupiah = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });

    function fmtRp(num) {
      const amount = Math.round(Number(num) || 0);
      return (amount < 0 ? '-Rp' : 'Rp') + rupiah.format(Math.abs(amount));
    }

    function recalcPayrollTotal() {
      let sum = 0;
      document.querySelectorAll('[data-payroll-row]').forEach((row) => {
        const base = parseInt(row.getAttribute('data-base') || '0', 10);
        const bonus = parseInt(row.getAttribute('data-bonus') || '0', 10);
        sum += base + bonus;
      });
      const el = document.getElementById('totalPayrollDisplay');
      if (el) el.textContent = fmtRp(sum);
    }

    function updateBonus(empId, inputEl) {
      const val = Math.max(0, parseInt(inputEl.value || '0', 10));
      inputEl.value = val;
      const row = document.querySelector('[data-payroll-row="' + empId + '"]');
      if (!row) return;
      row.setAttribute('data-bonus', val);
      const base = parseInt(row.getAttribute('data-base') || '0', 10);
      row.querySelector('[data-payroll-total]').textContent = fmtRp(base + val);
      recalcPayrollTotal();
      AdminPortal.showSnackbar('Insentif bonus diperbarui (pratinjau UI).');
    }

    function paySingle(empId, name, btnEl) {
      const row = document.querySelector('[data-payroll-row="' + empId + '"]');
      if (row) {
        row.querySelector('[data-payroll-status]').innerHTML = '<span class="g-badge g-badge-green">Dibayar</span>';
      }
      if (btnEl) {
        btnEl.outerHTML = '<span style="font-size:12px;color:var(--g-muted);">Selesai</span>';
      }
      AdminPortal.showSnackbar('Pembayaran upah untuk ' + name + ' berhasil dicatat.');
    }

    function payAllPayroll() {
      document.querySelectorAll('[data-payroll-row]').forEach((row) => {
        row.querySelector('[data-payroll-status]').innerHTML = '<span class="g-badge g-badge-green">Dibayar</span>';
      });
      AdminPortal.showSnackbar('Seluruh pembayaran upah kru periode ini diproses (pratinjau UI).');
    }

    function verifyInvoice(invId, btnEl) {
      const row = document.querySelector('[data-invoice-row="' + invId + '"]');
      if (row) {
        row.querySelector('[data-invoice-badge]').innerHTML = '<span class="g-badge g-badge-green">Lunas</span>';
      }
      if (btnEl) btnEl.remove();
      AdminPortal.showSnackbar('Pembayaran Invoice #' + invId + ' diverifikasi LUNAS!');
    }

    function submitExpense(event) {
      event.preventDefault();
      const ket = document.getElementById('kasKet').value.trim();
      const nom = parseInt(document.getElementById('kasNom').value, 10);
      if (isNaN(nom) || nom <= 0) {
        AdminPortal.showSnackbar('Nominal pengeluaran tidak boleh negatif atau nol.', 'error');
        return;
      }
      kasUsed += nom;
      const remain = Math.max(0, weeklyLimit - kasUsed);
      document.getElementById('kasUsedVal').textContent = fmtRp(kasUsed);
      document.getElementById('kasRemainVal').textContent = fmtRp(remain);

      const list = document.getElementById('kasExpenseList');
      if (list) {
        const div = document.createElement('div');
        div.className = 'd-flex align-items-center justify-content-between gap-2';
        div.style.fontSize = '12px';
        div.innerHTML = '<span class="text-truncate">' + ket + ' <span style="color:var(--g-muted);">(Baru saja)</span></span><span class="fw-semibold flex-shrink-0" style="color:var(--g-red-text);">' + fmtRp(-nom) + '</span>';
        list.prepend(div);
      }

      bootstrap.Modal.getOrCreateInstance(document.getElementById('addCashExpenseModal')).hide();
      event.target.reset();
      AdminPortal.showSnackbar('Pengeluaran kas operasional berhasil dicatat!');
    }

    function submitInvoice(event) {
      event.preventDefault();
      const ordId = document.getElementById('genInvOrder').value;
      const diskon = parseInt(document.getElementById('genInvDiskon').value || '0', 10);
      if (!ordId || diskon < 0) {
        AdminPortal.showSnackbar('Periksa pesanan dan nominal diskon (tidak boleh negatif).', 'error');
        return;
      }
      bootstrap.Modal.getOrCreateInstance(document.getElementById('generateInvoiceModal')).hide();
      AdminPortal.showSnackbar('Invoice baru untuk #' + ordId + ' berhasil diterbitkan (pratinjau UI).');
    }

    function openInvoiceModal(inv) {
      const ord = ordersMap[inv.order_id];
      const net = Math.max(0, inv.total - inv.diskon);
      document.getElementById('invModTitle').textContent = 'Invoice #' + inv.id;
      const badge = document.getElementById('invModBadge');
      badge.textContent = inv.status_bayar.replace(/_/g, ' ').toUpperCase();
      badge.className = 'g-badge ' + (inv.status_bayar === 'Lunas' ? 'g-badge-green' : (inv.status_bayar === 'Jatuh_Tempo' ? 'g-badge-red' : 'g-badge-amber'));
      document.getElementById('invModWo').textContent = inv.wo;
      document.getElementById('invModClient').textContent = 'Client ID: ' + inv.client_id;
      document.getElementById('invModDate').textContent = inv.tanggal;
      document.getElementById('invModMethod').textContent = inv.metode;
      document.getElementById('invModDiscount').textContent = fmtRp(-inv.diskon);
      document.getElementById('invModTotal').textContent = fmtRp(net);

      const itemsWrap = document.getElementById('invModItems');
      if (ord && ord.items) {
        itemsWrap.innerHTML = ord.items.map((it) => `
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="font-size: 12px;">
            <div>
              <div class="fw-semibold">${it.nama}</div>
              <div style="color: var(--g-muted);">${it.qty} &times; ${fmtRp(it.harga)}</div>
            </div>
            <span class="fw-bold">${fmtRp(it.qty * it.harga)}</span>
          </div>
        `).join('');
      } else {
        itemsWrap.innerHTML = '';
      }

      bootstrap.Modal.getOrCreateInstance(document.getElementById('invoiceDetailModal')).show();
    }

    return { updateBonus, paySingle, payAllPayroll, verifyInvoice, submitExpense, submitInvoice, openInvoiceModal };
  })();
</script>
@endpush
