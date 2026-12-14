@props([
    'navItems' => [],
    'progress' => [],
    'crew' => [],
])

<aside id="kruDrawer"
       class="offcanvas-lg offcanvas-start kru-sidebar-shell"
       tabindex="-1"
       aria-labelledby="kruDrawerLabel">
    <div class="offcanvas-header border-bottom px-3 py-3">
        <div class="d-flex align-items-center gap-2" id="kruDrawerLabel">
            <span class="kru-brand-badge">
                <svg viewBox="0 0 36 36" width="22" height="22" aria-hidden="true">
                    <path d="M18 4L6 13v17h8v-9h8v9h8V13L18 4z" fill="#0B57D0"/>
                    <path d="M18 4L6 13h24L18 4z" fill="#34A853"/>
                    <rect x="14" y="21" width="8" height="9" fill="#FBBC05"/>
                    <circle cx="27" cy="9" r="3" fill="#EA4335"/>
                </svg>
            </span>
            <div>
                <div class="font-display fw-bold text-dark lh-sm">CV Darul Workspace</div>
                <div class="text-secondary" style="font-size: 11px;">{{ $crew['portal_name'] ?? 'Field Crew Portal' }}</div>
            </div>
        </div>
        <button type="button"
                class="btn-close kru-touch-target"
                data-bs-dismiss="offcanvas"
                data-bs-target="#kruDrawer"
                aria-label="Tutup menu"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column justify-content-between w-100 p-3">
        <div>
            {{-- Tombol Utama (Extended FAB Material 3) untuk Lapor Kerusakan kapan saja --}}
            <button type="button"
                    class="kru-fab w-100 mb-3"
                    data-bs-dismiss="offcanvas"
                    data-bs-target="#kruDrawer"
                    onclick="if (typeof window.openDamagePreview === 'function') { window.openDamagePreview(); } else { window.location.href = '{{ \Illuminate\Support\Facades\Route::has('kru.lapor-kerusakan') ? route('kru.lapor-kerusakan') : '#' }}'; }">
                <span class="material-symbols-rounded" style="font-size: 22px;">report_problem</span>
                <span>Lapor Kerusakan</span>
            </button>

            {{-- Navigasi Menu Pil (Sesuai Hak Akses Kru pada PRD.md) --}}
            <nav class="d-flex flex-column gap-1" aria-label="Menu Portal Kru">
                @foreach ($navItems as $item)
                    @php
                        $isActive = false;
                        foreach ($item['active_patterns'] ?? [] as $pattern) {
                            if (request()->routeIs($pattern)) {
                                $isActive = true;
                                break;
                            }
                        }
                        $hasRoute = !empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route']);
                    @endphp

                    @if ($hasRoute)
                        <a href="{{ route($item['route']) }}"
                           class="kru-nav-link {{ $isActive ? 'active' : '' }}">
                            <span class="material-symbols-rounded" style="font-size: 20px;">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @else
                        <a href="#coming-soon-{{ $item['id'] }}"
                           class="kru-nav-link"
                           data-bs-dismiss="offcanvas"
                           data-bs-target="#kruDrawer"
                           onclick="event.preventDefault(); window.showKruToast('Halaman {{ $item['label'] }} akan dibuat setelah Beranda disetujui.', 'info');">
                            <span class="material-symbols-rounded" style="font-size: 20px;">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>
        </div>

        {{-- Widget Progres Tugas Saya (Mengganti stok global gudang agar sesuai hak akses PRD) --}}
        <div class="mt-4 pt-3 border-top px-1">
            <div class="d-flex align-items-center gap-2 small fw-semibold text-dark mb-2">
                <span class="material-symbols-rounded" style="font-size: 18px; color: #0B57D0;">task_alt</span>
                <span>Progres Tugas Saya</span>
            </div>
            <div class="progress" style="height: 6px; background-color: #E0E3E7;">
                <div class="progress-bar"
                     role="progressbar"
                     style="width: {{ $progress['persen'] ?? 0 }}%; background-color: #0B57D0;"
                     aria-valuenow="{{ $progress['persen'] ?? 0 }}"
                     aria-valuemin="0"
                     aria-valuemax="100"></div>
            </div>
            <p class="text-secondary mt-2 mb-1" style="font-size: 12px;">
                {{ $progress['keterangan'] ?? '0 tugas minggu ini' }} ({{ $progress['persen'] ?? 0 }}%)
            </p>
            <p class="text-muted mb-0" style="font-size: 11px;">
                CV Darul ERP • Field Worker Portal
            </p>
        </div>
    </div>
</aside>
