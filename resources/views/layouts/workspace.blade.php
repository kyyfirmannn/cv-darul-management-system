<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CV Darul — Wedding Organizer ERP & Field Crew Portal')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        workspace: {
                            blue: '#0B57D0',
                            blueHover: '#0842A0',
                            teal: '#0F766E',
                            tealHover: '#115E59',
                            border: '#E2E8F0',
                            textMain: '#0F172A',
                            textMuted: '#64748B',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Alpine.js for interactive components -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
    </style>
</head>
<body class="text-slate-800 antialiased">
@php
    $r = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
@endphp

    <!-- TOP NAVBAR -->
    <header class="sticky top-0 z-30 flex items-center justify-between h-16 px-4 bg-white border-b border-slate-200">
        <!-- Left: Hamburger & Brand -->
        <div class="flex items-center gap-3 w-64">
            <button id="sidebarToggle" type="button" class="p-2 text-slate-600 rounded-lg hover:bg-slate-100">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            <div class="flex items-center gap-2.5">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-blue-50 text-blue-600">
                    <i data-lucide="home" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="font-bold text-slate-900 text-sm tracking-tight">CV Darul</span>
                        <span class="px-1.5 py-0.5 text-[10px] font-semibold text-blue-600 bg-blue-50 rounded-md">Workspace</span>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-tight">Field Crew Portal</p>
                </div>
            </div>
        </div>

        <!-- Center: Search Bar -->
        <div class="flex-1 max-w-xl mx-4">
            <div class="relative flex items-center">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5"></i>
                <input type="text"
                       placeholder="Telusuri pesanan WO, stok gudang, armada truk, atau invoice..."
                       class="w-full py-2 pl-10 pr-14 text-sm bg-slate-100/80 border border-transparent rounded-full focus:bg-white focus:border-blue-300 focus:outline-none transition">
                <span class="absolute right-3 px-2 py-0.5 text-[10px] font-semibold text-slate-500 bg-white border border-slate-200 rounded-md">ERP</span>
            </div>
        </div>

        <!-- Right: Role Switch, Notifications, Apps, Profile -->
        <div class="flex items-center gap-3">
            <button type="button" class="hidden md:flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50/70 border border-blue-100 rounded-full hover:bg-blue-100 transition">
                <i data-lucide="arrow-left-right" class="w-3.5 h-3.5"></i>
                <span>Peran: Ahmad Supriadi</span>
            </button>

            <button type="button" class="relative p-2 text-slate-600 rounded-full hover:bg-slate-100">
                <i data-lucide="bell" class="w-5 h-5"></i>
                <span class="absolute top-1 right-1 flex items-center justify-center w-4 h-4 text-[10px] font-bold text-white bg-red-600 rounded-full">3</span>
            </button>

            <button type="button" class="p-2 text-slate-600 rounded-full hover:bg-slate-100">
                <i data-lucide="grip" class="w-5 h-5"></i>
            </button>

            <div class="flex items-center justify-center w-8 h-8 font-bold text-white bg-teal-700 rounded-full text-sm cursor-pointer ring-2 ring-teal-100">
                A
            </div>
        </div>
    </header>

    <!-- MAIN WRAPPER -->
    <div class="flex min-h-[calc(100vh-4rem)]">
        <!-- SIDEBAR -->
        <aside id="sidebar" class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-4 shrink-0 transition-all">
            <div>
                <a href="{{ $r('crew.lapor-kerusakan') }}" class="flex items-center gap-3 w-3/4 px-4 py-3 mb-5 text-sm font-semibold text-slate-700 bg-sky-100/90 hover:bg-sky-200/80 rounded-2xl shadow-sm transition">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-slate-700"></i>
                    <span>Lapor Kerusakan</span>
                </a>

                <nav class="space-y-1 text-sm font-medium">
                    <a href="{{ $r('crew.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 {{ request()->routeIs('crew.dashboard') ? 'text-blue-700 bg-blue-100/70 font-semibold' : 'text-slate-600 hover:bg-slate-50' }} rounded-full transition">
                        <i data-lucide="home" class="w-4 h-4 {{ request()->routeIs('crew.dashboard') ? 'fill-blue-700 text-blue-700' : 'text-slate-500' }}"></i>
                        <span>Beranda Kru</span>
                    </a>

                    <a href="{{ $r('crew.schedule') }}" class="flex items-center gap-3 px-3.5 py-2.5 {{ request()->routeIs('crew.schedule') ? 'text-blue-700 bg-blue-100/70 font-semibold' : 'text-slate-600 hover:bg-slate-50' }} rounded-full transition">
                        <i data-lucide="clipboard-check" class="w-4 h-4 {{ request()->routeIs('crew.schedule') ? 'text-blue-700' : 'text-slate-500' }}"></i>
                        <span>Jadwal & QC Tugas</span>
                    </a>

                    <a href="{{ $r('crew.lapor-kerusakan') }}" class="flex items-center gap-3 px-3.5 py-2.5 {{ request()->routeIs('crew.lapor-kerusakan*') ? 'text-blue-700 bg-blue-100/70 font-semibold' : 'text-slate-600 hover:bg-slate-50' }} rounded-full transition">
                        <i data-lucide="alert-triangle" class="w-4 h-4 {{ request()->routeIs('crew.lapor-kerusakan*') ? 'text-blue-700' : 'text-slate-500' }}"></i>
                        <span>Lapor Kerusakan</span>
                    </a>

                    <a href="{{ $r('crew.peta-rute') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-slate-600 hover:bg-slate-50 rounded-full transition">
                        <i data-lucide="map" class="w-4 h-4 text-slate-500"></i>
                        <span>Peta & Rute Live</span>
                    </a>

                    <a href="{{ $r('crew.profil-riwayat') }}" class="flex items-center gap-3 px-3.5 py-2.5 {{ request()->routeIs('crew.profil-riwayat') ? 'text-blue-700 bg-blue-100/70 font-semibold' : 'text-slate-600 hover:bg-slate-50' }} rounded-full transition">
                        <i data-lucide="contact" class="w-4 h-4 {{ request()->routeIs('crew.profil-riwayat') ? 'text-blue-700' : 'text-slate-500' }}"></i>
                        <span>Profil & Riwayat</span>
                    </a>
                </nav>
            </div>

            <!-- Sidebar Bottom: Kesiapan Inventaris LIFO -->
            <div class="pt-4 border-t border-slate-100 space-y-2.5">
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <i data-lucide="cloud" class="w-4 h-4 text-blue-600"></i>
                    <span>Kesiapan Inventaris LIFO</span>
                </div>

                <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: 96%"></div>
                </div>

                <p class="text-[11px] text-slate-500">1.234 dari 1.284 unit siap sewa (96%)</p>

                <div class="flex items-center gap-2 pt-1 text-[10px] text-slate-400">
                    <i data-lucide="info" class="w-3.5 h-3.5 text-slate-500 shrink-0"></i>
                    <span>CV Darul ERP v2.6 • SDD & SRS Compliant</span>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 p-6 md:p-8 max-w-6xl mx-auto">
            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.getElementById('sidebar')?.classList.toggle('hidden');
        });
    </script>
</body>
</html>
