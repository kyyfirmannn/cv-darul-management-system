<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CV Darul — Wedding Organizer ERP')</title>
    <!-- Tailwind CSS & FontAwesome CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fc] text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Top Navigation Bar (Terpusat) -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 flex items-center justify-between px-4 py-2.5 shadow-sm">
        <div class="flex items-center space-x-4">
            <button class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
            <div class="flex items-center space-x-2">
                <div class="bg-blue-600 text-white p-2 rounded-lg flex items-center justify-center font-bold text-sm">
                    <i class="fa-solid fa-building-shield"></i>
                </div>
                <div>
                    <div class="flex items-center space-x-1.5">
                        <span class="font-bold text-slate-900 tracking-tight text-base">CV Darul</span>
                        <span class="bg-blue-100 text-blue-700 text-[10px] font-semibold px-2 py-0.5 rounded-full">Workspace</span>
                    </div>
                    <p class="text-[11px] text-slate-500">Client / WO Portal</p>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="flex-1 max-w-xl mx-8">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" placeholder="Telusuri pesanan WO, stok gudang, armada truk, atau invoice..." class="w-full pl-10 pr-16 py-2 bg-slate-100 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-blue-500 transition">
                <span class="absolute inset-y-0 right-0 flex items-center pr-3">
                    <span class="text-[10px] bg-white border border-slate-200 text-slate-500 px-1.5 py-0.5 rounded font-mono shadow-xs">ERP</span>
                </span>
            </div>
        </div>

        <!-- Right User / Profile Area -->
        <div class="flex items-center space-x-3">
            <div class="hidden md:flex items-center space-x-2 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-full text-xs font-medium text-slate-700">
                <i class="fa-solid fa-user-tie text-slate-500"></i>
                <span>Peran: <strong>Citra Wedding Organizer</strong></span>
            </div>
            <button class="relative p-2 text-slate-600 hover:bg-slate-100 rounded-full transition">
                <i class="fa-regular fa-bell"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
            </button>
            <div class="w-8 h-8 rounded-full bg-red-600 text-white font-bold flex items-center justify-center text-xs shadow-xs">C</div>
        </div>
    </header>

    <div class="flex flex-1">
        <!-- Sidebar Navigation (Memanggil file sidebar terpisah) -->
        @include('client.sidebar')

        <!-- Main Content Area (Isi halaman akan dinamis masuk ke sini) -->
        <main class="flex-1 p-6 md:p-8 overflow-y-auto">
            @yield('content')
        </main>
    </div>

</body>
</html>