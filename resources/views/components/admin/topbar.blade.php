@props([
  'currentRole',
  'roleMeta',
  'allRoles',
  'auditLogs' => [],
  'unreadNotifs' => 0,
  'searchQuery' => '',
  'can' => [],
])

<header class="admin-topbar px-2 px-sm-4 d-flex align-items-center justify-content-between gap-2 no-print">
  {{-- Kiri: Hamburger (< 992px) + Logo CV Darul Workspace --}}
  <div class="d-flex align-items-center gap-1 gap-sm-2 flex-shrink-0">
    <button
      type="button"
      class="topbar-icon-btn d-lg-none"
      data-bs-toggle="offcanvas"
      data-bs-target="#adminSidebarDrawer"
      aria-controls="adminSidebarDrawer"
      aria-label="Buka menu navigasi"
    >
      <span class="material-symbols-rounded">menu</span>
    </button>

    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
      <div class="brand-mark shadow-xs">
        <svg viewBox="0 0 36 36" width="24" height="24" aria-hidden="true">
          <path d="M18 4L6 13v17h8v-9h8v9h8V13L18 4z" fill="#0B57D0" />
          <path d="M18 4L6 13h24L18 4z" fill="#34A853" />
          <rect x="14" y="21" width="8" height="9" fill="#FBBC05" />
          <circle cx="27" cy="9" r="3" fill="#EA4335" />
        </svg>
      </div>
      <div class="lh-sm">
        <div class="d-flex align-items-center gap-1">
          <span class="font-display fw-bold brand-title-text" style="font-size: 1.1rem; color: var(--g-text); letter-spacing: -0.02em;">CV Darul</span>
          <span class="brand-pill d-none d-sm-inline-block">Workspace</span>
        </div>
        <span class="d-none d-sm-block" style="font-size: 11px; color: var(--g-subtext);">{{ $roleMeta['portal_name'] }}</span>
      </div>
    </a>
  </div>

  {{-- Tengah: Pencarian Global (Desktop/Tablet) --}}
  <div class="flex-grow-1 d-none d-md-block mx-2" style="max-width: 560px;">
    <div class="g-search-bar">
      <span class="material-symbols-rounded" style="font-size: 20px; color: var(--g-subtext);">search</span>
      <input
        id="adminGlobalSearch"
        type="search"
        value="{{ $searchQuery }}"
        placeholder="Telusuri pesanan WO, stok gudang, armada truk, atau invoice..."
        aria-label="Pencarian global admin"
      />
      <span class="d-none d-xl-inline-block px-2 py-0 rounded-2 border bg-white" style="font-size: 11px; color: var(--g-subtext); border-color: var(--g-outline) !important;">ERP</span>
    </div>
  </div>

  {{-- Kanan: Pemilih Peran Pratinjau + Notifikasi + Profil Avatar --}}
  <div class="d-flex align-items-center gap-1 gap-sm-2 flex-shrink-0">
    {{-- Pemilih Peran Pratinjau RBAC --}}
    <div class="dropdown">
      <button
        type="button"
        class="btn-role-switcher dropdown-toggle"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        title="Ganti peran pratinjau admin"
      >
        <span class="material-symbols-rounded" style="font-size: 17px;">swap_horiz</span>
        <span class="d-none d-sm-inline">Peran: {{ $roleMeta['short_label'] }}</span>
        <span class="d-inline d-sm-none">{{ $roleMeta['short_label'] }}</span>
      </button>
      <div class="dropdown-menu dropdown-menu-end g-dropdown-menu surface-tinted" style="width: 280px;">
        <div class="px-2 pb-2 mb-2 border-bottom">
          <p class="mb-0 fw-semibold text-uppercase" style="font-size: 11px; color: var(--g-subtext); letter-spacing: 0.04em;">
            Pratinjau Hak Akses (PRD)
          </p>
        </div>
        <div class="d-flex flex-column gap-1">
          @foreach ($allRoles as $r)
            @php $isCurrent = $r['id'] === $currentRole; @endphp
            <a
              href="{{ route('admin.preview-role', ['role' => $r['id']]) }}"
              class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none {{ $isCurrent ? 'bg-white border' : '' }}"
              style="{{ $isCurrent ? 'border-color: var(--g-blue) !important;' : '' }}"
            >
              <span
                class="avatar-circle flex-shrink-0"
                style="width: 30px; height: 30px; font-size: 12px; background-color: {{ $r['avatar_bg'] }};"
              >
                {{ $r['initial'] }}
              </span>
              <div class="flex-grow-1 min-w-0">
                <div class="fw-semibold text-truncate" style="font-size: 12px; color: var(--g-text);">{{ $r['short_label'] }}</div>
                <div class="text-truncate" style="font-size: 11px; color: var(--g-subtext);">{{ $r['role_label'] }}</div>
              </div>
              @if ($isCurrent)
                <span class="material-symbols-rounded" style="font-size: 18px; color: var(--g-blue);">check_circle</span>
              @endif
            </a>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Lonceng Notifikasi --}}
    <div class="dropdown">
      <button
        type="button"
        class="topbar-icon-btn"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        aria-label="Notifikasi sistem"
        title="Notifikasi Sistem"
      >
        <span class="material-symbols-rounded">notifications</span>
        @if ($unreadNotifs > 0)
          <span class="topbar-notif-badge">{{ $unreadNotifs }}</span>
        @endif
      </button>
      <div class="dropdown-menu dropdown-menu-end g-dropdown-menu" style="width: min(340px, 92vw);">
        <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
          <h3 class="font-display fw-semibold mb-0" style="font-size: 0.875rem;">Notifikasi Operasional</h3>
          <button
            type="button"
            onclick="AdminPortal.markNotificationsRead()"
            class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
            style="font-size: 12px; color: var(--g-blue);"
          >
            Tandai dibaca
          </button>
        </div>
        <div class="d-flex flex-column gap-1" style="max-height: 260px; overflow-y: auto;">
          @foreach ($auditLogs as $log)
            <div class="d-flex align-items-start gap-2 p-2 rounded-3" style="background: {{ $log['unread'] ? 'var(--g-surface)' : 'transparent' }};">
              <span
                class="material-symbols-rounded mt-1"
                style="font-size: 18px; color: {{ $log['type'] === 'URGENT' ? 'var(--g-red-text)' : 'var(--g-blue)' }};"
              >
                {{ $log['type'] === 'URGENT' ? 'error' : 'info' }}
              </span>
              <div class="min-w-0 flex-grow-1">
                <div class="fw-semibold text-truncate" style="font-size: 12px; color: var(--g-text);">{{ $log['title'] }}</div>
                <div style="font-size: 11px; color: var(--g-subtext);">{{ $log['desc'] }}</div>
                <div style="font-size: 10px; color: var(--g-muted);">{{ $log['time'] }}</div>
              </div>
            </div>
          @endforeach
        </div>
        @if ($can['view_audit'] ?? false)
          <a href="{{ route('admin.audit') }}" class="btn w-100 mt-2 rounded-pill fw-semibold" style="font-size: 12px; background: var(--g-surface-container); color: var(--g-blue);">
            Buka Semua Log Audit
          </a>
        @endif
      </div>
    </div>

    {{-- Google 4-Color Ring Avatar --}}
    <div class="dropdown">
      <button
        type="button"
        class="google-avatar-ring"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        aria-label="Profil peran aktif"
        title="Profil Akun Pratinjau"
      >
        <span class="avatar-circle" style="width: 34px; height: 34px; font-size: 14px; background-color: {{ $roleMeta['avatar_bg'] }};">
          {{ $roleMeta['initial'] }}
        </span>
      </button>
      <div class="dropdown-menu dropdown-menu-end g-dropdown-menu surface-tinted" style="width: min(300px, 92vw);">
        <div class="bg-white rounded-4 p-3 border text-center">
          <p class="mb-2" style="font-size: 12px; color: var(--g-subtext);">{{ $roleMeta['email'] }}</p>
          <div class="google-avatar-ring mb-2">
            <span class="avatar-circle font-display" style="width: 56px; height: 56px; font-size: 22px; background-color: {{ $roleMeta['avatar_bg'] }};">
              {{ $roleMeta['initial'] }}
            </span>
          </div>
          <h4 class="font-display fw-semibold mb-0" style="font-size: 1rem;">Halo, {{ $roleMeta['name'] }}!</h4>
          <p class="mb-2" style="font-size: 12px; color: var(--g-subtext);">{{ $roleMeta['role_label'] }} &bull; {{ $roleMeta['emp_id'] }}</p>
          @if ($can['view_settings'] ?? false)
            <a href="{{ route('admin.settings') }}" class="btn btn-sm rounded-pill px-3 fw-semibold" style="border: 1px solid var(--g-muted); color: var(--g-blue); font-size: 12px;">
              Pengaturan &amp; Akses
            </a>
          @endif
        </div>
        <div class="mt-2 pt-2 border-top d-flex align-items-center justify-content-between px-1" style="font-size: 11px; color: var(--g-subtext);">
          <span>Mode Pratinjau UI</span>
          <span class="fw-semibold" style="color: var(--g-blue);">{{ $roleMeta['short_label'] }}</span>
        </div>
      </div>
    </div>
  </div>
</header>
