@props([
    'crew' => [],
    'notifications' => [],
])

@php
    $unreadCount = collect($notifications)->where('dibaca', false)->count();
@endphp

<header class="kru-topbar sticky-top px-2 px-sm-3 px-lg-4 d-flex align-items-center justify-content-between gap-2">
    {{-- Kiri: Tombol Drawer (<992px) + Logo CV Darul Workspace --}}
    <div class="d-flex align-items-center gap-1 gap-sm-2 flex-shrink-0">
        <button type="button"
                class="btn border-0 rounded-circle text-secondary kru-touch-target d-lg-none"
                data-bs-toggle="offcanvas"
                data-bs-target="#kruDrawer"
                aria-controls="kruDrawer"
                aria-label="Buka menu navigasi">
            <span class="material-symbols-rounded">menu</span>
        </button>

        <a href="{{ route('kru.beranda') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <span class="kru-brand-badge">
                <svg viewBox="0 0 36 36" width="24" height="24" aria-hidden="true">
                    <path d="M18 4L6 13v17h8v-9h8v9h8V13L18 4z" fill="#0B57D0"/>
                    <path d="M18 4L6 13h24L18 4z" fill="#34A853"/>
                    <rect x="14" y="21" width="8" height="9" fill="#FBBC05"/>
                    <circle cx="27" cy="9" r="3" fill="#EA4335"/>
                </svg>
            </span>
            <span class="d-flex flex-column lh-sm">
                <span class="d-flex align-items-center gap-1">
                    <span class="font-display fw-bold fs-6 text-dark">CV Darul</span>
                    <span class="kru-workspace-chip">Workspace</span>
                </span>
                <span class="text-secondary d-none d-sm-block" style="font-size: 11px;">
                    {{ $crew['portal_name'] ?? 'Field Crew Portal' }}
                </span>
            </span>
        </a>
    </div>

    {{-- Tengah: Pencarian Tugas & Loading List Kru (Desktop/Tablet >= 768px) --}}
    <div class="flex-grow-1 mx-2 d-none d-md-block" style="max-width: 560px;">
        <div class="kru-search-pill d-flex align-items-center gap-2">
            <span class="material-symbols-rounded text-secondary" style="font-size: 20px;">search</span>
            <input type="search"
                   class="form-control border-0 bg-transparent shadow-none p-0 fs-6 kru-task-search-input"
                   style="font-size: 0.875rem !important;"
                   placeholder="Cari tugas hari ini, lokasi venue, atau loading list..."
                   aria-label="Cari tugas kru">
            <span class="badge bg-white text-secondary border fw-medium">KRU</span>
        </div>
    </div>

    {{-- Kanan: Penanda Peran, Notifikasi Tugas Kru, Avatar Profil Kru --}}
    <div class="d-flex align-items-center gap-1 flex-shrink-0">
        <span class="kru-role-pill d-none d-lg-inline-flex align-items-center gap-1">
            <span class="material-symbols-rounded" style="font-size: 16px;">engineering</span>
            <span>Kru: {{ $crew['nama'] ?? 'Ahmad Supriadi' }}</span>
        </span>

        {{-- Dropdown Notifikasi (Hanya notifikasi tugas kru) --}}
        <div class="dropdown">
            <button type="button"
                    class="btn border-0 rounded-circle position-relative text-secondary kru-touch-target"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Notifikasi tugas kru">
                <span class="material-symbols-rounded">notifications</span>
                @if ($unreadCount > 0)
                    <span class="position-absolute badge rounded-pill"
                          style="top: 6px; right: 6px; font-size: 10px; background-color: #B3261E; color: #FFFFFF;">
                        {{ $unreadCount }}
                    </span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow-lg border rounded-4 p-3 mt-2" style="width: min(340px, 90vw);">
                <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                    <span class="font-display fw-semibold small text-dark">Notifikasi Tugas Kru</span>
                    <span class="badge rounded-pill" style="background-color: #D3E3FD; color: #041E49;">
                        {{ count($notifications) }} info
                    </span>
                </div>
                <div class="d-flex flex-column gap-2" style="max-height: 260px; overflow-y: auto;">
                    @forelse ($notifications as $notif)
                        <div class="p-2 rounded-3 {{ ($notif['dibaca'] ?? false) ? 'bg-white' : 'bg-light' }} border">
                            <div class="d-flex align-items-start gap-2">
                                <span class="material-symbols-rounded mt-1"
                                      style="font-size: 18px; color: {{ ($notif['tipe'] ?? '') === 'warning' ? '#8A4B00' : (($notif['tipe'] ?? '') === 'success' ? '#137333' : '#0B57D0') }};">
                                    {{ ($notif['tipe'] ?? '') === 'warning' ? 'warning' : (($notif['tipe'] ?? '') === 'success' ? 'check_circle' : 'info') }}
                                </span>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-semibold small text-dark">{{ $notif['judul'] }}</div>
                                    <div class="text-secondary" style="font-size: 12px;">{{ $notif['pesan'] }}</div>
                                    <div class="text-muted mt-1" style="font-size: 11px;">{{ $notif['waktu'] }}</div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="small text-secondary mb-0">Belum ada notifikasi tugas.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Dropdown Profil Kru (Tanpa pengalihan ke Admin/Klien sesuai PRD) --}}
        <div class="dropdown">
            <button type="button"
                    class="btn border-0 p-1 rounded-circle kru-touch-target"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Profil akun kru">
                <span class="kru-avatar-ring">
                    <span class="kru-avatar-inner">{{ $crew['inisial'] ?? 'A' }}</span>
                </span>
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow-lg border rounded-4 p-3 mt-2" style="width: min(300px, 88vw);">
                <div class="text-center p-3 rounded-3 bg-light border">
                    <div class="text-secondary mb-2" style="font-size: 12px;">{{ $crew['email'] ?? '-' }}</div>
                    <span class="kru-avatar-ring mb-2">
                        <span class="kru-avatar-inner" style="width: 52px; height: 52px; font-size: 1.25rem;">
                            {{ $crew['inisial'] ?? 'A' }}
                        </span>
                    </span>
                    <div class="font-display fw-semibold text-dark">{{ $crew['nama'] ?? 'Ahmad Supriadi' }}</div>
                    <div class="text-secondary" style="font-size: 12px;">
                        {{ $crew['jabatan'] ?? 'Kru Lapangan' }} • {{ $crew['id_karyawan'] ?? '-' }}
                    </div>
                    <div class="text-secondary mt-1" style="font-size: 11px;">
                        {{ $crew['hub'] ?? '' }}
                    </div>
                </div>
                <div class="mt-2 pt-2 border-top d-flex align-items-center justify-content-between px-1">
                    <span class="text-secondary" style="font-size: 12px;">Hak Akses</span>
                    <span class="badge rounded-pill" style="background-color: #E0F2F1; color: #006A6A;">Kru Lapangan</span>
                </div>
            </div>
        </div>
    </div>
</header>
