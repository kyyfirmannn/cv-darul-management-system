@props([
  'navItems' => [],
  'activePage' => 'dashboard',
  'inventoryStats' => ['total_aset' => 0, 'total_bagus' => 0, 'pct_ready' => 0],
  'can' => [],
  'roleMeta' => [],
])

@php
  $sidebarContent = function () use ($navItems, $activePage, $inventoryStats, $can) {
      return view('components.admin.partials.sidebar-body', compact('navItems', 'activePage', 'inventoryStats', 'can'))->render();
  };
@endphp

{{-- Desktop Fixed Sidebar (>= 992px) --}}
<aside class="admin-sidebar d-none d-lg-block no-print" aria-label="Navigasi Admin">
  {!! $sidebarContent() !!}
</aside>

{{-- Mobile & Tablet Drawer (< 992px) --}}
<div
  class="offcanvas offcanvas-start d-lg-none no-print"
  tabindex="-1"
  id="adminSidebarDrawer"
  aria-labelledby="adminSidebarDrawerLabel"
  style="width: 280px; max-width: 85vw; background-color: var(--g-surface);"
>
  <div class="offcanvas-header border-bottom" style="height: 64px;">
    <div class="d-flex align-items-center gap-2" id="adminSidebarDrawerLabel">
      <div class="brand-mark">
        <svg viewBox="0 0 36 36" width="22" height="22" aria-hidden="true">
          <path d="M18 4L6 13v17h8v-9h8v9h8V13L18 4z" fill="#0B57D0" />
          <path d="M18 4L6 13h24L18 4z" fill="#34A853" />
          <rect x="14" y="21" width="8" height="9" fill="#FBBC05" />
          <circle cx="27" cy="9" r="3" fill="#EA4335" />
        </svg>
      </div>
      <div class="lh-sm">
        <div class="font-display fw-bold" style="font-size: 1rem;">CV Darul</div>
        <div style="font-size: 11px; color: var(--g-subtext);">{{ $roleMeta['portal_name'] ?? 'Admin Portal' }}</div>
      </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
  </div>
  <div class="offcanvas-body p-0 d-flex flex-column">
    <div class="px-3 pt-3 d-md-none">
      <div class="g-search-bar">
        <span class="material-symbols-rounded" style="font-size: 18px; color: var(--g-subtext);">search</span>
        <input id="adminMobileSearch" type="search" placeholder="Cari pesanan, stok..." aria-label="Pencarian mobile" />
      </div>
    </div>
    <div class="flex-grow-1">
      {!! $sidebarContent() !!}
    </div>
  </div>
</div>
