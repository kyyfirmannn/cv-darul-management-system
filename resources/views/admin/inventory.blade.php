@extends('admin.layouts.app')

@section('title', 'Inventaris Gudang')

@section('content')
  @php
    use App\Support\AdminPortalData;

    $totalAset = array_sum(array_column($inventory, 'total'));
    $totalBagus = array_sum(array_column($inventory, 'bagus'));
    $totalRusak = array_sum(array_column($inventory, 'rusak'));
  @endphp

  <x-admin.page-header
    title="Manajemen Stok Terpusat & Multi-Gudang"
    subtitle="Pantau ketersediaan aset multi-gudang secara real-time dengan metode pengeluaran LIFO."
  >
    <x-slot:actions>
      @if ($can['export_reports'])
        <div class="btn-group" role="group" aria-label="Ekspor inventaris">
          <button id="exportExcel" type="button" class="btn-g-outline rounded-end-0 pe-3"
                  onclick="InventoryPage.exportReport('xlsx')">
            <span class="material-symbols-rounded" aria-hidden="true" style="font-size: 18px; color: var(--g-green-solid);">table_view</span>
            <span aria-live="polite">Ekspor Excel</span>
          </button>
          <button type="button" class="btn-g-outline rounded-start-0 border-start-0 px-2"
                  data-bs-toggle="dropdown" aria-expanded="false" aria-label="Format ekspor lainnya">
            <span class="material-symbols-rounded" aria-hidden="true">expand_more</span>
          </button>
          <div class="dropdown-menu dropdown-menu-end g-dropdown-menu p-2">
            <button type="button" class="dropdown-item rounded-4 py-2" onclick="InventoryPage.exportReport('csv')">
              <span class="d-block fw-semibold">Ekspor CSV</span>
              <small class="text-secondary">Data tabel tanpa format visual</small>
            </button>
          </div>
        </div>
      @endif

      @if ($can['manage_inventory'])
        <button
          type="button"
          class="btn-g-primary"
          data-bs-toggle="modal"
          data-bs-target="#addInventoryModal"
        >
          <span class="material-symbols-rounded" style="font-size: 18px;">add</span>
          <span>Tambah Master Barang</span>
        </button>
      @endif
    </x-slot:actions>
  </x-admin.page-header>

  {{-- Filter Gudang --}}
  <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 mb-3">
    <button type="button" class="g-chip active-solid" data-wh-filter="Semua Gudang" onclick="InventoryPage.setWarehouse('Semua Gudang', this)">
      Semua Gudang
    </button>
    @foreach ($warehouses as $w)
      <button type="button" class="g-chip" data-wh-filter="{{ $w['name'] }}" onclick="InventoryPage.setWarehouse('{{ $w['name'] }}', this)">
        {{ $w['name'] }}
      </button>
    @endforeach
  </div>

  {{-- 3 Kartu Metrik --}}
  <div class="row g-3 mb-4">
    <div class="col-12 col-sm-4">
      <div class="m3-card p-4 h-100">
        <span class="text-uppercase fw-semibold" style="font-size: 11px; color: var(--g-subtext); letter-spacing: 0.04em;">Total Aset Terfilter</span>
        <div class="d-flex align-items-baseline gap-2 mt-2">
          <span id="invStatTotal" class="font-display fw-bold" style="font-size: 1.875rem; color: var(--g-text);">{{ number_format($totalAset, 0, ',', '.') }}</span>
          <span class="g-badge g-badge-green" style="font-size: 11px;">Unit Aktif</span>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-4">
      <div class="m3-card p-4 h-100 text-white" style="background-color: var(--g-blue-text); border-color: var(--g-blue-text);">
        <span class="text-uppercase fw-semibold" style="font-size: 11px; color: #A8C7FA; letter-spacing: 0.04em;">Status Metode Gudang</span>
        <div class="d-flex align-items-center gap-3 mt-2">
          <span class="material-symbols-rounded" style="font-size: 28px; color: #7FCFFF;">inventory</span>
          <div>
            <div class="font-display fw-bold" style="font-size: 1.25rem;">LIFO Aktif</div>
            <div style="font-size: 11px; color: #C2E7FF;">Last-In, First-Out Picking Terkunci</div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-4">
      <div class="m3-card p-4 h-100">
        <span class="text-uppercase fw-semibold" style="font-size: 11px; color: var(--g-subtext); letter-spacing: 0.04em;">Kondisi Fisik (QC)</span>
        <div class="d-flex align-items-center gap-4 mt-2">
          <div>
            <span class="d-block fw-semibold" style="font-size: 12px; color: var(--g-green-text);">Bagus</span>
            <span id="invStatBagus" class="font-display fw-bold" style="font-size: 1.5rem; color: var(--g-green-text);">{{ number_format($totalBagus, 0, ',', '.') }}</span>
          </div>
          <div style="width: 1px; height: 32px; background-color: var(--g-outline);"></div>
          <div>
            <span class="d-block fw-semibold" style="font-size: 12px; color: var(--g-red-text);">Rusak / Perbaikan</span>
            <span id="invStatRusak" class="font-display fw-bold" style="font-size: 1.5rem; color: var(--g-red-text);">{{ number_format($totalRusak, 0, ',', '.') }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Filter Kategori --}}
  <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 mb-3">
    <span style="font-size: 12px; color: var(--g-subtext);">Kategori:</span>
    @foreach ($categories as $cat)
      <button type="button" class="g-chip text-capitalize {{ $cat === 'Semua' ? 'active' : '' }}" data-cat-filter="{{ $cat }}" onclick="InventoryPage.setCategory('{{ $cat }}', this)">
        {{ $cat }}
      </button>
    @endforeach
  </div>

  {{-- Grid Kartu Inventaris --}}
  <div class="row g-4 mb-4" id="inventoryGrid">
    @foreach ($inventory as $item)
      @php
        $bebasSewa = max(0, $item['bagus'] - $item['terkunci']);
      @endphp
      <div
        class="col-12 col-md-6"
        data-inv-card="{{ $item['id'] }}"
        data-name="{{ $item['nama'] }}"
        data-warehouse="{{ $item['gudang'] }}"
        data-category="{{ $item['kategori'] }}"
        data-terkunci="{{ $item['terkunci'] }}"
        data-harga="{{ $item['harga'] }}"
        data-satuan="{{ $item['satuan'] }}"
        data-total="{{ $item['total'] }}"
        data-bagus="{{ $item['bagus'] }}"
        data-rusak="{{ $item['rusak'] }}"
        data-search="{{ $item['id'] . ' ' . $item['nama'] . ' ' . $item['kategori'] . ' ' . $item['gudang'] }}"
      >
        <div class="m3-card m3-card-hover p-4 h-100 d-flex flex-column justify-content-between">
          <div>
            <div class="d-flex align-items-start justify-content-between gap-2">
              <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                  <span class="fw-bold" style="font-size: 12px; color: var(--g-blue);">#{{ $item['id'] }}</span>
                  <span class="px-2 py-0 rounded-2 text-capitalize fw-medium" style="font-size: 11px; background-color: var(--g-surface-container); color: var(--g-subtext);">{{ $item['kategori'] }}</span>
                  <span class="px-2 py-0 rounded-2 fw-semibold" style="font-size: 11px; background-color: var(--g-sky-bg); color: var(--g-sky-text);">{{ $item['metode'] }}</span>
                </div>
                <h2 class="font-display fw-semibold mt-1 mb-1" style="font-size: 1rem; color: var(--g-text);">{{ $item['nama'] }}</h2>
                <p class="mb-0" style="font-size: 12px; color: var(--g-subtext);">
                  {{ $item['gudang'] }} &bull; Tarif: <strong>{{ AdminPortalData::formatRupiah($item['harga']) }}</strong>/{{ $item['satuan'] }}
                </p>
              </div>
              @if ($can['manage_stok_opname'])
                <button
                  type="button"
                  class="topbar-icon-btn"
                  title="Edit &amp; Stok Opname"
                  onclick='InventoryPage.openOpnameModal(@json($item))'
                >
                  <span class="material-symbols-rounded" style="font-size: 20px;">edit</span>
                </button>
              @endif
            </div>

            <div class="row g-2 my-3 p-3 rounded-4 border text-center" style="background-color: var(--g-surface);">
              <div class="col-3">
                <span class="d-block" style="font-size: 10px; color: var(--g-subtext);">Stok Total</span>
                <span class="font-display fw-bold" data-field="total" style="font-size: 0.9375rem;">{{ $item['total'] }}</span>
              </div>
              <div class="col-3">
                <span class="d-block" style="font-size: 10px; color: var(--g-green-text);">Bagus</span>
                <span class="font-display fw-bold" data-field="bagus" style="font-size: 0.9375rem; color: var(--g-green-text);">{{ $item['bagus'] }}</span>
              </div>
              <div class="col-3">
                <span class="d-block" style="font-size: 10px; color: var(--g-blue);">Terkunci</span>
                <span class="font-display fw-bold" style="font-size: 0.9375rem; color: var(--g-blue);">{{ $item['terkunci'] }}</span>
              </div>
              <div class="col-3">
                <span class="d-block" style="font-size: 10px; color: var(--g-red-text);">Rusak</span>
                <span class="font-display fw-bold" data-field="rusak" style="font-size: 0.9375rem; color: var(--g-red-text);">{{ $item['rusak'] }}</span>
              </div>
            </div>
          </div>

          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top">
            <span style="font-size: 12px; color: var(--g-subtext);">
              Siap Sewa Bebas:
              <strong data-field="bebas" style="color: {{ $bebasSewa < 15 ? 'var(--g-red-text)' : 'var(--g-green-text)' }};">{{ $bebasSewa }} Unit</strong>
            </span>
            <div class="d-flex flex-wrap align-items-center gap-2">
              @if ($can['manage_kerusakan'] && $item['rusak'] > 0)
                <button
                  type="button"
                  class="btn-g-outline"
                  style="background-color: var(--g-green-bg); border-color: transparent; color: var(--g-green-text); font-size: 12px; min-height: 38px;"
                  onclick="InventoryPage.repairItem('{{ $item['id'] }}', this)"
                >
                  Selesai Perbaikan
                </button>
              @endif

              @if ($can['manage_stok_opname'])
                <button
                  type="button"
                  class="btn-g-primary"
                  style="font-size: 12px; min-height: 38px;"
                  onclick='InventoryPage.openOpnameModal(@json($item))'
                >
                  Stok Opname
                </button>
              @elseif (! $can['manage_inventory'])
                <span class="g-badge g-badge-neutral">Lihat Saja</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  {{-- Mutasi Barang & QC (Disembunyikan untuk Keuangan sesuai PRD) --}}
  @if ($can['view_mutasi_qc'])
    <div class="mb-4">
      <x-admin.table
        title="Mutasi Barang Masuk/Keluar & Quality Control"
        subtitle="Alur pengeluaran LIFO dan pemeriksaan kondisi saat kembali ke gudang"
        badge="QC & Logistik"
      >
        <x-slot:head>
          <th>ID Mutasi</th>
          <th>Barang</th>
          <th>Pesanan</th>
          <th>Jenis Mutasi</th>
          <th class="text-center">Jumlah</th>
          <th>Status QC</th>
          @if ($can['manage_mutasi_qc'])
            <th class="text-end">Aksi</th>
          @endif
        </x-slot:head>
        @foreach ($logisticsLogs as $mut)
          <tr>
            <td class="fw-bold" style="color: var(--g-blue);">#{{ $mut['id'] }}</td>
            <td>
              <div class="fw-semibold">{{ $mut['nama_barang'] }}</div>
              <div style="font-size: 11px; color: var(--g-subtext);">{{ $mut['waktu'] }} &bull; {{ $mut['oleh'] }}</div>
            </td>
            <td>#{{ $mut['id_pesanan'] }}</td>
            <td>{{ $mut['jenis'] }}</td>
            <td class="text-center fw-bold">{{ $mut['jumlah'] }}</td>
            <td>
              <span class="g-badge {{ $mut['qc_status'] === 'Lolos QC' ? 'g-badge-green' : ($mut['qc_status'] === 'Perlu Cek Kerusakan' ? 'g-badge-red' : 'g-badge-amber') }}">
                {{ $mut['qc_status'] }}
              </span>
            </td>
            @if ($can['manage_mutasi_qc'])
              <td class="text-end">
                @if ($mut['qc_status'] !== 'Lolos QC')
                  <button
                    type="button"
                    class="btn-g-success"
                    style="min-height: 36px; font-size: 12px;"
                    onclick="this.closest('tr').querySelector('.g-badge').className='g-badge g-badge-green'; this.closest('tr').querySelector('.g-badge').textContent='Lolos QC'; this.remove(); AdminPortal.showSnackbar('Mutasi #{{ $mut['id'] }} lolos QC & disetujui.');"
                  >
                    Setujui QC
                  </button>
                @else
                  <span style="font-size: 12px; color: var(--g-muted);">Terverifikasi</span>
                @endif
              </td>
            @endif
          </tr>
        @endforeach
      </x-admin.table>
    </div>
  @endif

  {{-- Laporan Kerusakan & Riwayat Stok Opname --}}
  <div class="row g-4">
    <div class="col-12 col-xl-6">
      <x-admin.table title="Laporan Kerusakan & Perbaikan" subtitle="Tindak lanjut aset rusak atau hilang" badge="{{ count($damageReports) }} Laporan">
        <x-slot:head>
          <th>Barang</th>
          <th>Jml</th>
          <th>Status</th>
          @if ($can['manage_kerusakan'])
            <th class="text-end">Aksi</th>
          @endif
        </x-slot:head>
        @foreach ($damageReports as $dmg)
          <tr>
            <td>
              <div class="fw-semibold">{{ $dmg['nama_barang'] }}</div>
              <div style="font-size: 11px; color: var(--g-subtext);">{{ $dmg['deskripsi'] }}</div>
            </td>
            <td class="fw-bold" style="color: var(--g-red-text);">{{ $dmg['jumlah'] }}</td>
            <td><span class="g-badge g-badge-amber">{{ $dmg['status'] }}</span></td>
            @if ($can['manage_kerusakan'])
              <td class="text-end">
                <button
                  type="button"
                  class="btn-g-outline"
                  style="min-height: 36px; font-size: 12px; color: var(--g-green-text);"
                  onclick="this.closest('tr').querySelector('.g-badge').className='g-badge g-badge-green'; this.closest('tr').querySelector('.g-badge').textContent='Selesai'; this.remove(); AdminPortal.showSnackbar('Perbaikan #{{ $dmg['id'] }} ditandai selesai.');"
                >
                  Selesai
                </button>
              </td>
            @endif
          </tr>
        @endforeach
      </x-admin.table>
    </div>

    <div class="col-12 col-xl-6">
      <x-admin.table title="Riwayat Stok Opname" subtitle="Audit perbandingan stok sistem dan stok fisik" badge="Audit Fisik">
        <x-slot:head>
          <th>Barang</th>
          <th class="text-center">Sistem</th>
          <th class="text-center">Fisik</th>
          <th class="text-center">Selisih</th>
        </x-slot:head>
        @foreach ($stokOpnameHistory as $opn)
          <tr>
            <td>
              <div class="fw-semibold">{{ $opn['nama_barang'] }}</div>
              <div style="font-size: 11px; color: var(--g-subtext);">{{ $opn['keterangan'] }} ({{ $opn['tanggal'] }})</div>
            </td>
            <td class="text-center">{{ $opn['stok_sistem'] }}</td>
            <td class="text-center fw-semibold">{{ $opn['stok_fisik'] }}</td>
            <td class="text-center">
              <span class="g-badge {{ $opn['selisih'] === 0 ? 'g-badge-green' : 'g-badge-red' }}">
                {{ $opn['selisih'] > 0 ? '+' . $opn['selisih'] : $opn['selisih'] }}
              </span>
            </td>
          </tr>
        @endforeach
      </x-admin.table>
    </div>
  </div>

  {{-- Modal Tambah Master Barang --}}
  @if ($can['manage_inventory'])
    <div class="modal fade" id="addInventoryModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content m3-modal-content shadow-lg">
          <div class="modal-header border-bottom">
            <h2 class="modal-title font-display fs-5 fw-semibold">Tambah Master Barang Baru</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <form onsubmit="InventoryPage.submitNewItem(event)">
            <div class="modal-body d-flex flex-column gap-3">
              <div>
                <label for="newInvNama" class="form-label small fw-medium text-secondary mb-1">Nama Perlengkapan Pesta</label>
                <input id="newInvNama" type="text" required placeholder="Misal: Tenda Roder Transparan 10x15m" class="form-control rounded-3" />
              </div>
              <div class="row g-3">
                <div class="col-6">
                  <label for="newInvKat" class="form-label small fw-medium text-secondary mb-1">Kategori (ENUM)</label>
                  <select id="newInvKat" class="form-select rounded-3 text-capitalize">
                    @foreach (array_slice($categories, 1) as $c)
                      <option value="{{ $c }}">{{ $c }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-6">
                  <label for="newInvGdg" class="form-label small fw-medium text-secondary mb-1">Gudang Penempatan</label>
                  <select id="newInvGdg" class="form-select rounded-3">
                    @foreach ($warehouses as $w)
                      <option value="{{ $w['name'] }}">{{ $w['name'] }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="row g-3">
                <div class="col-6">
                  <label for="newInvStok" class="form-label small fw-medium text-secondary mb-1">Jumlah Stok Awal</label>
                  <input id="newInvStok" type="number" min="0" required value="20" class="form-control rounded-3" />
                </div>
                <div class="col-6">
                  <label for="newInvHarga" class="form-label small fw-medium text-secondary mb-1">Harga Sewa (Rp)</label>
                  <input id="newInvHarga" type="number" min="0" required value="500000" class="form-control rounded-3" />
                </div>
              </div>
            </div>
            <div class="modal-footer border-top">
              <button type="button" class="btn-g-outline" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn-g-primary">Simpan Barang</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  {{-- Modal Stok Opname --}}
  @if ($can['manage_stok_opname'])
    <div class="modal fade" id="stokOpnameModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content m3-modal-content shadow-lg">
          <div class="modal-header border-bottom">
            <div>
              <span id="opnameCode" class="fw-bold" style="font-size: 12px; color: var(--g-blue);">#ID</span>
              <h2 id="opnameTitle" class="modal-title font-display fs-5 fw-semibold">Stok Opname</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <form onsubmit="InventoryPage.submitOpname(event)">
            <div class="modal-body d-flex flex-column gap-3">
              <input type="hidden" id="opnameItemId" />
              <div class="row g-3">
                <div class="col-6">
                  <label for="opnameBagus" class="form-label small fw-medium" style="color: var(--g-green-text);">Jumlah Kondisi Bagus</label>
                  <input id="opnameBagus" type="number" min="0" required class="form-control rounded-3 fw-semibold" />
                </div>
                <div class="col-6">
                  <label for="opnameRusak" class="form-label small fw-medium" style="color: var(--g-red-text);">Jumlah Kondisi Rusak</label>
                  <input id="opnameRusak" type="number" min="0" required class="form-control rounded-3 fw-semibold" />
                </div>
              </div>
              <div>
                <label for="opnameKet" class="form-label small fw-medium text-secondary">Catatan Selisih Fisik</label>
                <input id="opnameKet" type="text" class="form-control rounded-3" placeholder="Opsional: alasan penyesuaian stok fisik" />
              </div>
              <p class="mb-0 p-3 rounded-3 border" style="font-size: 11px; background-color: var(--g-surface); color: var(--g-subtext);">
                Validasi PRD: Angka stok tidak boleh negatif dan setiap penyesuaian tercatat pada riwayat audit.
              </p>
            </div>
            <div class="modal-footer border-top">
              <button type="button" class="btn-g-outline" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn-g-primary">Simpan Stok Opname</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
@endsection

@push('scripts')
@if ($can['export_reports'])
  <script src="{{ asset('js/inventory-export.js') }}"></script>
@endif
<script>
  window.InventoryPage = (function () {
    let whFilter = 'Semua Gudang';
    let catFilter = 'Semua';

    function searchTerm() {
      return (document.getElementById('adminGlobalSearch')?.value || document.getElementById('adminMobileSearch')?.value || '').trim();
    }

    function availableStock(card) {
      return Math.max(0, Number(card.dataset.bagus) - Number(card.dataset.terkunci));
    }

    function applyFilters() {
      const q = searchTerm().toLowerCase();
      let sumTotal = 0, sumBagus = 0, sumRusak = 0;

      document.querySelectorAll('[data-inv-card]').forEach((card) => {
        const w = card.getAttribute('data-warehouse');
        const c = card.getAttribute('data-category');
        const s = (card.getAttribute('data-search') || '').toLowerCase();
        const show = (whFilter === 'Semua Gudang' || w === whFilter) && (catFilter === 'Semua' || c === catFilter) && (!q || s.includes(q));
        card.classList.toggle('d-none', !show);

        if (show) {
          const available = availableStock(card);
          const label = card.querySelector('[data-field="bebas"]');
          label.textContent = available.toLocaleString('id-ID') + ' Unit';
          label.style.color = available < 15 ? 'var(--g-red-text)' : 'var(--g-green-text)';
          sumTotal += parseInt(card.getAttribute('data-total') || '0', 10);
          sumBagus += parseInt(card.getAttribute('data-bagus') || '0', 10);
          sumRusak += parseInt(card.getAttribute('data-rusak') || '0', 10);
        }
      });

      document.getElementById('invStatTotal').textContent = sumTotal.toLocaleString('id-ID');
      document.getElementById('invStatBagus').textContent = sumBagus.toLocaleString('id-ID');
      document.getElementById('invStatRusak').textContent = sumRusak.toLocaleString('id-ID');
    }

    function setWarehouse(name, btnEl) {
      whFilter = name;
      document.querySelectorAll('[data-wh-filter]').forEach((el) => el.classList.remove('active-solid'));
      if (btnEl) btnEl.classList.add('active-solid');
      applyFilters();
    }

    function setCategory(cat, btnEl) {
      catFilter = cat;
      document.querySelectorAll('[data-cat-filter]').forEach((el) => el.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      applyFilters();
    }

    function openOpnameModal(item) {
      document.getElementById('opnameItemId').value = item.id;
      document.getElementById('opnameCode').textContent = '#' + item.id + ' • Audit Fisik Gudang';
      document.getElementById('opnameTitle').textContent = 'Stok Opname: ' + item.nama;
      const card = document.querySelector('[data-inv-card="' + item.id + '"]');
      document.getElementById('opnameBagus').value = card ? card.getAttribute('data-bagus') : item.bagus;
      document.getElementById('opnameRusak').value = card ? card.getAttribute('data-rusak') : item.rusak;
      bootstrap.Modal.getOrCreateInstance(document.getElementById('stokOpnameModal')).show();
    }

    function submitOpname(event) {
      event.preventDefault();
      const id = document.getElementById('opnameItemId').value;
      const bagus = parseInt(document.getElementById('opnameBagus').value, 10);
      const rusak = parseInt(document.getElementById('opnameRusak').value, 10);

      if (isNaN(bagus) || isNaN(rusak) || bagus < 0 || rusak < 0) {
        AdminPortal.showSnackbar('Jumlah stok tidak boleh negatif.', 'error');
        return;
      }

      const card = document.querySelector('[data-inv-card="' + id + '"]');
      if (card) {
        const total = bagus + rusak;
        card.setAttribute('data-total', total);
        card.setAttribute('data-bagus', bagus);
        card.setAttribute('data-rusak', rusak);
        card.querySelector('[data-field="total"]').textContent = total;
        card.querySelector('[data-field="bagus"]').textContent = bagus;
        card.querySelector('[data-field="rusak"]').textContent = rusak;
      }

      bootstrap.Modal.getOrCreateInstance(document.getElementById('stokOpnameModal')).hide();
      applyFilters();
      AdminPortal.showSnackbar('Data Stok Opname berhasil diperbarui (pratinjau UI).');
    }

    function repairItem(id, btnEl) {
      const card = document.querySelector('[data-inv-card="' + id + '"]');
      if (!card) return;
      const bagus = parseInt(card.getAttribute('data-bagus') || '0', 10);
      const rusak = parseInt(card.getAttribute('data-rusak') || '0', 10);
      card.setAttribute('data-bagus', bagus + rusak);
      card.setAttribute('data-rusak', 0);
      card.querySelector('[data-field="bagus"]').textContent = bagus + rusak;
      card.querySelector('[data-field="rusak"]').textContent = 0;
      if (btnEl) btnEl.remove();
      applyFilters();
      AdminPortal.showSnackbar('Perbaikan unit #' + id + ' selesai (QC OK).');
    }

    function submitNewItem(event) {
      event.preventDefault();
      const nama = document.getElementById('newInvNama').value.trim();
      const stok = parseInt(document.getElementById('newInvStok').value, 10);
      const harga = parseInt(document.getElementById('newInvHarga').value, 10);
      if (stok < 0 || harga < 0) {
        AdminPortal.showSnackbar('Stok dan harga tidak boleh negatif.', 'error');
        return;
      }
      bootstrap.Modal.getOrCreateInstance(document.getElementById('addInventoryModal')).hide();
      event.target.reset();
      AdminPortal.showSnackbar('Master barang "' + nama + '" dicatat (pratinjau UI).');
    }

    async function exportReport(format) {
      const button = document.getElementById('exportExcel');
      if (!button || button.disabled) return;
      const cards = document.querySelectorAll('#inventoryGrid [data-inv-card]:not(.d-none)');
      if (!cards.length) {
        AdminPortal.showSnackbar('Tidak ada barang untuk diekspor. Ubah filter atau pencarian.', 'info');
        return;
      }

      const items = Array.from(cards, (card) => ({
        ...card.dataset,
        available: availableStock(card),
      }));
      const label = button.querySelector('[aria-live]');
      button.disabled = true;
      label.textContent = 'Menyiapkan…';
      try {
        await InventoryExport.download(format, items, { warehouse: whFilter, category: catFilter, search: searchTerm() });
        AdminPortal.showSnackbar('Laporan ' + items.length + ' jenis barang siap diunduh.', 'download');
      } catch (error) {
        console.error(error);
        AdminPortal.showSnackbar('Ekspor gagal. Coba lagi atau pilih format CSV.', 'error');
      } finally {
        button.disabled = false;
        label.textContent = 'Ekspor Excel';
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      const searches = document.querySelectorAll('#adminGlobalSearch, #adminMobileSearch');
      searches.forEach(input => input.addEventListener('input', () => {
        searches.forEach(other => { if (other !== input) other.value = input.value; });
        applyFilters();
      }));
      applyFilters();
    });

    return { setWarehouse, setCategory, openOpnameModal, submitOpname, repairItem, submitNewItem, exportReport };
  })();
</script>
@endpush
