<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CV Darul Workspace — Field Crew Portal')</title>

    {{-- Google Fonts: Inter, Plus Jakarta Sans & Material Symbols Rounded --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400..600,0..1,0" rel="stylesheet">

    {{-- Bootstrap 5.3 CSS (Tanpa Tailwind, React, atau Vue) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    {{-- Stylesheet Khusus Portal Kru --}}
    <link rel="stylesheet" href="{{ asset('css/kru-portal.css') }}">

    @stack('styles')
</head>
<body>
    {{-- Top App Bar Reusable --}}
    <x-kru.topbar
        :crew="$crew ?? []"
        :notifications="$notifications ?? []"
    />

    <div class="d-flex w-100">
        {{-- Sidebar Desktop / Offcanvas Drawer (< 992px) Reusable --}}
        <x-kru.sidebar-drawer
            :navItems="$navItems ?? []"
            :progress="$progress ?? []"
            :crew="$crew ?? []"
        />

        {{-- Area Konten Utama --}}
        <main class="kru-main-area">
            <div class="container-xl px-0 px-sm-2">
                {{-- Kolom Pencarian Khusus Layar HP (< 768px) agar Top Bar tetap lega di 360px --}}
                <div class="d-md-none mb-3">
                    <div class="kru-search-pill d-flex align-items-center gap-2">
                        <span class="material-symbols-rounded text-secondary" style="font-size: 20px;">search</span>
                        <input type="search"
                               class="form-control border-0 bg-transparent shadow-none p-0 kru-task-search-input"
                               style="font-size: 0.875rem;"
                               placeholder="Cari tugas, lokasi, atau barang..."
                               aria-label="Cari tugas kru di smartphone">
                    </div>
                </div>

                @yield('content')
            </div>
        </main>
    </div>

    {{-- Navigasi Bawah Mobile (< 992px) Reusable --}}
    <x-kru.bottom-nav :navItems="$navItems ?? []" />

    {{-- Toast Feedback Simulasi (Material Snackbar Style) --}}
    <div class="toast-container position-fixed bottom-0 start-0 p-3 pb-4 mb-5 mb-lg-1 pb-lg-3" style="z-index: 1080;">
        <div id="kruToast" class="toast align-items-center border-0 rounded-3 shadow-lg" style="background-color: #303030; color: #FFFFFF;" role="status" aria-live="polite" aria-atomic="true">
            <div class="d-flex align-items-center px-3 py-2 gap-2">
                <span id="kruToastIcon" class="material-symbols-rounded" style="color: #A8C7FA; font-size: 20px;">check_circle</span>
                <div id="kruToastBody" class="toast-body p-0 flex-grow-1 small"></div>
                <button type="button" class="btn btn-sm border-0 fw-semibold text-uppercase kru-touch-target" style="color: #A8C7FA; font-size: 11px;" data-bs-dismiss="toast">Tutup</button>
            </div>
        </div>
    </div>

    {{-- Bootstrap 5.3 JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

    <script>
        // Helper global notifikasi toast untuk simulasi interaksi UI
        window.showKruToast = function (message, icon = 'check_circle') {
            const toastEl = document.getElementById('kruToast');
            const bodyEl = document.getElementById('kruToastBody');
            const iconEl = document.getElementById('kruToastIcon');
            if (!toastEl || !bodyEl || !iconEl || typeof bootstrap === 'undefined') return;

            bodyEl.textContent = message;
            iconEl.textContent = icon;
            const instance = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3500 });
            instance.show();
        };

        // Sinkronisasi pencarian di topbar desktop & mobile untuk memfilter kartu tugas / loading list
        document.querySelectorAll('.kru-task-search-input').forEach((input) => {
            input.addEventListener('input', (event) => {
                const query = event.target.value.trim().toLowerCase();
                document.querySelectorAll('.kru-task-search-input').forEach((other) => {
                    if (other !== event.target) other.value = event.target.value;
                });

                document.querySelectorAll('.kru-searchable-task').forEach((card) => {
                    const text = card.getAttribute('data-search-text') || '';
                    card.classList.toggle('d-none', query.length > 0 && !text.includes(query));
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
