<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Beranda Overview') — Admin Portal CV Darul</title>

  <!-- Google Fonts & Material Symbols Rounded -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400..600,0..1,0" rel="stylesheet" />

  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />

  <!-- Custom Admin Portal Theme -->
  <link href="{{ asset('css/admin.css') }}" rel="stylesheet" />
  @stack('styles')
</head>
<body>
  <div class="admin-shell">
    {{-- Top Navigation Bar --}}
    <x-admin.topbar
      :current-role="$currentRole"
      :role-meta="$roleMeta"
      :all-roles="$allRoles"
      :audit-logs="$auditLogs"
      :unread-notifs="$unreadNotifs"
      :search-query="$searchQuery"
      :can="$can"
    />

    <div class="admin-body">
      {{-- Sidebar (Desktop Fixed + Mobile Offcanvas Drawer < 992px) --}}
      <x-admin.sidebar
        :nav-items="$navItems"
        :active-page="$activePage"
        :inventory-stats="$inventoryStats"
        :can="$can"
        :role-meta="$roleMeta"
      />

      {{-- Main Content --}}
      <main class="admin-main">
        <div class="admin-container">
          @yield('content')
        </div>
      </main>
    </div>
  </div>

  {{-- Global Quick New Order Modal (hanya dirender jika peran berhak mengelola pesanan) --}}
  @if ($can['create_order'])
    <div class="modal fade" id="quickOrderModal" tabindex="-1" aria-labelledby="quickOrderModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content m3-modal-content shadow-lg">
          <div class="modal-header border-bottom">
            <div>
              <span class="text-uppercase fw-bold" style="font-size: 11px; color: var(--g-blue);">Input Back-Office</span>
              <h2 class="modal-title font-display fs-5 fw-semibold" id="quickOrderModalLabel">Pesanan Wedding Organizer Baru</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <form onsubmit="AdminPortal.handleDemoQuickOrder(event)">
            <div class="modal-body d-flex flex-column gap-3">
              <div class="row g-3">
                <div class="col-12 col-sm-6">
                  <label for="qo-wo" class="form-label small fw-medium text-secondary mb-1">Nama Klien / WO</label>
                  <input id="qo-wo" type="text" required value="Citra Wedding Organizer" class="form-control rounded-3" />
                </div>
                <div class="col-12 col-sm-6">
                  <label for="qo-tgl" class="form-label small fw-medium text-secondary mb-1">Tanggal Acara</label>
                  <input id="qo-tgl" type="date" required value="2026-07-25" class="form-control rounded-3" />
                </div>
              </div>
              <div>
                <label for="qo-acara" class="form-label small fw-medium text-secondary mb-1">Nama Proyek & Lokasi Venue</label>
                <input id="qo-acara" type="text" required placeholder="Misal: Resepsi Nabila & Fikri — Mason Pine Padalarang" class="form-control rounded-3" />
              </div>
              <div class="row g-3">
                <div class="col-12 col-sm-8">
                  <label for="qo-item" class="form-label small fw-medium text-secondary mb-1">Perlengkapan Utama</label>
                  <select id="qo-item" class="form-select rounded-3">
                    @foreach ($inventory as $item)
                      <option value="{{ $item['id'] }}">{{ $item['nama'] }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-12 col-sm-4">
                  <label for="qo-qty" class="form-label small fw-medium text-secondary mb-1">Jumlah</label>
                  <input id="qo-qty" type="number" min="1" required value="4" class="form-control rounded-3" />
                </div>
              </div>
            </div>
            <div class="modal-footer border-top">
              <button type="button" class="btn-g-outline" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn-g-primary">
                <span class="material-symbols-rounded" style="font-size: 18px;">save</span>
                <span>Simpan Pesanan</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  {{-- Material 3 Snackbar / Bootstrap Toast --}}
  <div class="toast-container position-fixed bottom-0 start-0 p-3 no-print" style="z-index: 1080;">
    <div id="adminSnackbar" class="toast m3-snackbar align-items-center" role="status" aria-live="polite" aria-atomic="true">
      <div class="d-flex align-items-center gap-2 px-3 py-2">
        <span id="adminSnackbarIcon" class="material-symbols-rounded" style="color: #A8C7FA; font-size: 20px;">check_circle</span>
        <div id="adminSnackbarText" class="toast-body p-0 small flex-grow-1"></div>
        <button type="button" class="btn btn-link btn-sm text-decoration-none fw-semibold p-1" style="color: #A8C7FA; font-size: 11px;" data-bs-dismiss="toast">TUTUP</button>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5.3 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="{{ asset('js/admin.js') }}"></script>
  @stack('scripts')
</body>
</html>
