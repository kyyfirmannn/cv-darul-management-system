<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CV Darul — Wedding Organizer ERP & Client / WO Portal</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Plus Jakarta Sans & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
  
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
          },
          colors: {
            brand: {
              blue: '#0b57d0',
              blueHover: '#0842a0',
              pillBg: '#d3e3fd',
              pillText: '#041e49',
              ctaBg: '#c2e7ff',
              ctaHover: '#b3dffc',
              surface: '#f8fafd',
              searchBg: '#edf2fc',
            }
          }
        }
      }
    }
  </script>
  <style>
    /* Custom scrollbar untuk kesan bersih ala Google Workspace */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: transparent;
    }
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    /* Styling input date agar ikon kalender selaras */
    input[type="date"]::-webkit-calendar-picker-indicator {
      cursor: pointer;
      opacity: 0.7;
      transition: opacity 0.2s;
    }
    input[type="date"]::-webkit-calendar-picker-indicator:hover {
      opacity: 1;
    }
  </style>
</head>
<body class="bg-[#f8fafd] text-[#1f1f1f] antialiased selection:bg-[#d3e3fd] selection:text-[#041e49] min-h-screen flex flex-col">

  <!-- ===================================================================== -->
  <!-- TOP NAVBAR / HEADER                                                   -->
  <!-- ===================================================================== -->
  <header class="sticky top-0 z-30 bg-[#f8fafd] border-b border-gray-200/70 px-3 sm:px-4 h-16 flex items-center justify-between gap-3">
    
    <!-- Kiri: Hamburger + Brand Logo -->
    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
      <button id="sidebarToggle" type="button" aria-label="Toggle Menu" class="p-2.5 rounded-full text-gray-600 hover:bg-gray-200/70 transition-colors focus:outline-none">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      </button>

      <a href="#" class="flex items-center gap-2.5 group">
        <!-- Logo Rumah / Toko Biru -->
        <div class="w-9 h-9 rounded-xl bg-white border border-gray-200/80 shadow-xs flex items-center justify-center shrink-0">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
            <path d="M3 10.5L12 3L21 10.5V20C21 20.5523 20.5523 21 20 21H4C3.44772 21 3 20.5523 3 20V10.5Z" fill="#1a73e8"/>
            <path d="M3 10.5L12 3L21 10.5H3Z" fill="#0b57d0"/>
            <rect x="9.5" y="13" width="5" height="8" rx="1" fill="#fbbc04"/>
            <circle cx="12" cy="8.5" r="1.3" fill="#ffffff"/>
          </svg>
        </div>
        <div class="flex flex-col">
          <div class="flex items-center gap-1.5">
            <span class="font-display font-bold text-[15px] sm:text-base tracking-tight text-gray-900 leading-none">CV Darul</span>
            <span class="bg-[#e8def8] text-[#4a4458] text-[10px] font-semibold px-2 py-0.5 rounded-full leading-none">Workspace</span>
          </div>
          <span class="text-[11px] text-gray-500 font-medium mt-0.5 leading-none">Client / WO Portal</span>
        </div>
      </a>
    </div>

    <!-- Tengah: Search Bar Besar Berbentuk Pill -->
    <div class="hidden md:flex flex-1 max-w-2xl mx-4">
      <div class="relative w-full flex items-center bg-[#edf2fc] focus-within:bg-white focus-within:shadow-md focus-within:ring-1 focus-within:ring-gray-200 rounded-full px-4 h-11 transition-all">
        <svg class="w-5 h-5 text-gray-500 shrink-0 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"></path>
        </svg>
        <input 
          type="text" 
          placeholder="Telusuri pesanan WO, stok gudang, armada truk, atau invoice..." 
          class="w-full bg-transparent text-sm text-gray-700 placeholder-gray-500 focus:outline-none"
        >
        <span class="ml-2 bg-white text-gray-500 border border-gray-200/80 text-[10px] font-semibold px-2 py-0.5 rounded-md tracking-wider shrink-0 shadow-2xs">
          ERP
        </span>
      </div>
    </div>

    <!-- Kanan: Peran Pill, Notifikasi, Grid Apps, Avatar -->
    <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
      <!-- Pill Peran -->
      <button type="button" onclick="showToast('Mode aktif: Citra Wedding Organizer (Mitra Terverifikasi)')" class="hidden sm:flex items-center gap-2 bg-white hover:bg-gray-50 border border-gray-200/90 rounded-full px-3.5 py-1.5 text-xs font-medium text-[#0b57d0] shadow-2xs transition-colors">
        <svg class="w-3.5 h-3.5 text-[#0b57d0] shrink-0" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z"/>
        </svg>
        <span class="truncate max-w-[180px] lg:max-w-none">Peran: Citra Wedding Organizer</span>
      </button>

      <!-- Lonceng Notifikasi + Badge 3 -->
      <button type="button" onclick="showToast('3 Notifikasi baru: Jadwal loading dock & konfirmasi armada truk.')" class="relative p-2 rounded-full text-gray-600 hover:bg-gray-200/70 transition-colors" aria-label="Notifikasi">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
        </svg>
        <span class="absolute top-1 right-1 w-4 h-4 rounded-full bg-[#b3261e] text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-[#f8fafd]">
          3
        </span>
      </button>

      <!-- Grid Aplikasi 9 Titik -->
      <button type="button" onclick="showToast('Menu Modul ERP: Gudang LIFO, Armada Logistik, Keuangan & CRM')" class="p-2 rounded-full text-gray-600 hover:bg-gray-200/70 transition-colors" aria-label="Aplikasi Google Workspace">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
          <path d="M6 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm6 12c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-6 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0-6c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm6 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm4-8c0 1.1.9 2 2 2s2-.9 2-2-.9-2-2-2-2 .9-2 2zm-4 2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm6 6c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 6c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/>
        </svg>
      </button>

      <!-- Avatar Bulat 'C' dengan Ring Warna -->
      <button type="button" onclick="showToast('Akun Mitra: Citra Wedding Organizer (ID: WO-089)')" class="relative p-0.5 rounded-full bg-gradient-to-tr from-amber-500 via-red-500 to-blue-600 shadow-xs hover:scale-105 transition-transform">
        <div class="w-8 h-8 rounded-full bg-[#c5221f] text-white font-semibold text-sm flex items-center justify-center border-2 border-white">
          C
        </div>
      </button>
    </div>
  </header>

  <!-- ===================================================================== -->
  <!-- BODY LAYOUT: SIDEBAR KIRI + KONTEN UTAMA                              -->
  <!-- ===================================================================== -->
  <div class="flex flex-1 relative">
    
    <!-- Backdrop Mobile Sidebar -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-black/25 z-20 hidden lg:hidden" onclick="toggleMobileSidebar()"></div>

    <!-- SIDEBAR KIRI -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-20 w-64 bg-[#f8fafd] border-r border-gray-200/60 flex flex-col justify-between pt-4 pb-4 px-3 transition-transform duration-200 -translate-x-full lg:translate-x-0 shrink-0">
      
      <div>
        <!-- Tombol Utama '+ Pesan Baru WO' -->
        <div class="mb-5 px-1">
          <button type="button" onclick="goToStep(1)" class="flex items-center gap-3 bg-[#c2e7ff] hover:bg-[#b3dffc] active:scale-[0.99] text-[#001d35] font-medium text-sm px-5 py-3.5 rounded-2xl shadow-sm hover:shadow transition-all cursor-pointer">
            <svg class="w-5 h-5 text-[#001d35]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Pesan Baru WO</span>
          </button>
        </div>

        <!-- Daftar Menu Navigasi -->
        <nav class="space-y-1" aria-label="Navigasi Portal">
          <button type="button" onclick="selectNav(this, 'Beranda Klien')" class="nav-item w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full text-sm font-medium text-gray-700 hover:bg-gray-200/60 transition-colors">
            <svg class="w-5 h-5 text-gray-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>Beranda Klien</span>
          </button>

          <!-- Item Aktif: Pesan Perlengkapan -->
          <button type="button" onclick="selectNav(this, 'Pesan Perlengkapan')" class="nav-item active w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full text-sm font-semibold bg-[#d3e3fd] text-[#041e49] transition-colors">
            <svg class="w-5 h-5 text-[#0b57d0] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <span>Pesan Perlengkapan</span>
          </button>

          <button type="button" onclick="selectNav(this, 'Pesanan & Lacak')" class="nav-item w-full flex items-center justify-between px-4 py-2.5 rounded-full text-sm font-medium text-gray-700 hover:bg-gray-200/60 transition-colors">
            <div class="flex items-center gap-3.5">
              <svg class="w-5 h-5 text-gray-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
              </svg>
              <span>Pesanan & Lacak</span>
            </div>
            <span class="bg-[#f9dedc] text-[#410e0b] text-xs font-semibold px-2 py-0.5 rounded-full">3</span>
          </button>

          <button type="button" onclick="selectNav(this, 'Invoice & Tagihan')" class="nav-item w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full text-sm font-medium text-gray-700 hover:bg-gray-200/60 transition-colors">
            <svg class="w-5 h-5 text-gray-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span>Invoice & Tagihan</span>
          </button>

          <button type="button" onclick="selectNav(this, 'Profil Mitra WO')" class="nav-item w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full text-sm font-medium text-gray-700 hover:bg-gray-200/60 transition-colors">
            <svg class="w-5 h-5 text-gray-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <span>Profil Mitra WO</span>
          </button>
        </nav>
      </div>

      <!-- Bagian Bawah Sidebar: Widget Status LIFO -->
      <div class="px-2 pt-4 mt-6 border-t border-gray-200/60">
        <div class="flex items-center gap-2 text-xs font-medium text-gray-700 mb-2">
          <!-- Ikon Tumpukan Layer -->
          <svg class="w-4 h-4 text-[#0b57d0] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
          </svg>
          <span>Kesiapan Inventaris LIFO</span>
        </div>

        <!-- Progress Bar Horizontal (96%) -->
        <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden mb-2">
          <div class="bg-[#0b57d0] h-full rounded-full" style="width: 96%;"></div>
        </div>

        <p class="text-[11px] text-gray-600 leading-tight mb-2">
          1.234 dari 1.284 unit siap sewa (96%)
        </p>

        <p class="text-[10px] text-gray-400 tracking-tight">
          CV Darul ERP v2.6 • SDD &amp; SRS Compliant
        </p>
      </div>
    </aside>

    <!-- ===================================================================== -->
    <!-- KONTEN UTAMA (MAIN AREA)                                              -->
    <!-- ===================================================================== -->
    <main class="flex-1 bg-white lg:rounded-tl-3xl border-t lg:border-l border-gray-200/60 px-4 sm:px-8 lg:px-14 py-7 sm:py-9 overflow-y-auto">
      <div class="max-w-4xl mx-auto">
        
        <!-- Header Konten Utama -->
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-6">
          <div>
            <h1 class="font-display text-2xl sm:text-[26px] font-semibold text-gray-900 tracking-tight">
              Buat Pesanan Baru (3 Langkah)
            </h1>
            <p id="stepSubtitle" class="text-xs sm:text-sm text-gray-500 mt-1">
              Langkah 1/3 — Pemesanan disarankan minimal H-3 untuk menjamin ketersediaan stok.
            </p>
          </div>

          <!-- Badge Persentase Selesai -->
          <div class="self-start sm:self-center">
            <span id="completionBadge" class="inline-flex items-center bg-[#d3e3fd] text-[#0b57d0] text-xs font-semibold px-3.5 py-1.5 rounded-full transition-all">
              33% Selesai
            </span>
          </div>
        </div>

        <!-- Stepper / Tab Navigasi 3 Langkah -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mb-6" role="tablist">
          <button 
            id="tab-step-1" 
            type="button" 
            onclick="goToStep(1)" 
            class="step-tab py-2.5 px-4 rounded-full text-xs sm:text-sm font-medium transition-all text-center bg-[#0b57d0] text-white shadow-xs"
          >
            1. Manifes Acara
          </button>
          
          <button 
            id="tab-step-2" 
            type="button" 
            onclick="goToStep(2)" 
            class="step-tab py-2.5 px-4 rounded-full text-xs sm:text-sm font-medium transition-all text-center bg-white text-gray-700 border border-gray-200 hover:bg-gray-50"
          >
            2. Pilih Perlengkapan
          </button>
          
          <button 
            id="tab-step-3" 
            type="button" 
            onclick="goToStep(3)" 
            class="step-tab py-2.5 px-4 rounded-full text-xs sm:text-sm font-medium transition-all text-center bg-white text-gray-700 border border-gray-200 hover:bg-gray-50"
          >
            3. Ringkasan &amp; Kirim
          </button>
        </div>

        <!-- =============================================================== -->
        <!-- CARD FORM LANGKAH 1: MANIFES ACARA (DEFAULT VIEW)               -->
        <!-- =============================================================== -->
        <section id="panel-step-1" class="bg-white border border-gray-200/90 rounded-2xl sm:rounded-3xl p-5 sm:p-7 shadow-2xs">
          <h2 class="text-base sm:text-lg font-semibold text-gray-900 mb-5">
            Detail Acara &amp; Lokasi Pengiriman
          </h2>

          <form onsubmit="event.preventDefault(); goToStep(2);">
            <!-- Grid 2 Kolom -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
              <!-- Kolom 1: Tanggal Pelaksanaan Acara -->
              <div>
                <label for="eventDate" class="block text-xs font-medium text-gray-700 mb-2">
                  Tanggal Pelaksanaan Acara
                </label>
                <div class="relative">
                  <input 
                    type="date" 
                    id="eventDate" 
                    value="2026-07-18"
                    class="w-full h-11 px-4 rounded-xl border border-gray-300 text-sm text-gray-900 bg-white focus:outline-none focus:border-[#0b57d0] focus:ring-2 focus:ring-[#0b57d0]/15 transition-all"
                  >
                </div>
              </div>

              <!-- Kolom 2: Nama Venue / Lokasi Detail Acara -->
              <div>
                <label for="eventVenue" class="block text-xs font-medium text-gray-700 mb-2">
                  Nama Venue / Lokasi Detail Acara
                </label>
                <input 
                  type="text" 
                  id="eventVenue" 
                  value="Grand Ballroom, Hotel Mulia Senayan"
                  placeholder="Masukkan nama gedung atau hotel"
                  class="w-full h-11 px-4 rounded-xl border border-gray-300 text-sm text-gray-900 bg-white focus:outline-none focus:border-[#0b57d0] focus:ring-2 focus:ring-[#0b57d0]/15 transition-all"
                >
              </div>
            </div>

            <!-- Baris Penuh: Catatan Khusus Pengiriman -->
            <div class="mb-7">
              <label for="deliveryNotes" class="block text-xs font-medium text-gray-700 mb-2">
                Catatan Khusus Pengiriman (Opsional)
              </label>
              <textarea 
                id="deliveryNotes" 
                rows="3" 
                class="w-full p-4 rounded-xl border border-gray-300 text-sm text-gray-900 bg-white focus:outline-none focus:border-[#0b57d0] focus:ring-2 focus:ring-[#0b57d0]/15 transition-all resize-y"
              >Mohon dipastikan semua kain dalam keadaan steam-pressed. Pengiriman via Loading Dock B.</textarea>
            </div>

            <!-- Tombol Aksi Kanan Bawah -->
            <div class="flex justify-end">
              <button 
                type="submit" 
                class="inline-flex items-center gap-2 bg-[#0b57d0] hover:bg-[#0842a0] active:scale-[0.99] text-white text-xs sm:text-sm font-medium px-6 py-3 rounded-full shadow-xs transition-all cursor-pointer"
              >
                <span>Lanjut - Pilih Barang Acara</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
              </button>
            </div>
          </form>
        </section>

        <!-- =============================================================== -->
        <!-- CARD FORM LANGKAH 2: PILIH PERLENGKAPAN (INTERAKTIF)            -->
        <!-- =============================================================== -->
        <section id="panel-step-2" class="hidden bg-white border border-gray-200/90 rounded-2xl sm:rounded-3xl p-5 sm:p-7 shadow-2xs">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
            <div>
              <h2 class="text-base sm:text-lg font-semibold text-gray-900">
                Katalog Perlengkapan Gudang (Alokasi LIFO)
              </h2>
              <p class="text-xs text-gray-500 mt-0.5">Pilih jumlah unit perlengkapan yang dibutuhkan untuk acara.</p>
            </div>
            <span class="text-xs font-medium text-[#0b57d0] bg-[#edf2fc] px-3 py-1 rounded-full self-start">
              Stok Terkunci Otomatis
            </span>
          </div>

          <!-- Daftar Item Katalog -->
          <div id="catalogList" class="divide-y divide-gray-100 border border-gray-200/80 rounded-2xl overflow-hidden mb-7">
            <!-- Item 1 -->
            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-gray-50/70 transition-colors">
              <div>
                <div class="flex items-center gap-2">
                  <span class="font-medium text-sm text-gray-900">Kursi Tiffany Gold + Bantalan Putih</span>
                  <span class="text-[10px] font-semibold bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-full">Tersedia: 450</span>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Kode: KTG-01 • Rp 25.000 / unit</p>
              </div>
              <div class="flex items-center gap-3 self-end sm:self-center">
                <button type="button" onclick="updateQty('tiffany', -10)" class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-700 hover:bg-gray-100 font-semibold">-</button>
                <span id="qty-tiffany" class="w-12 text-center text-sm font-semibold text-gray-900">120</span>
                <button type="button" onclick="updateQty('tiffany', 10)" class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-700 hover:bg-gray-100 font-semibold">+</button>
              </div>
            </div>

            <!-- Item 2 -->
            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-gray-50/70 transition-colors">
              <div>
                <div class="flex items-center gap-2">
                  <span class="font-medium text-sm text-gray-900">Kain Drapery Plafon Sutra (Steam-Pressed)</span>
                  <span class="text-[10px] font-semibold bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-full">Tersedia: 180</span>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Kode: KDP-04 • Rp 85.000 / set</p>
              </div>
              <div class="flex items-center gap-3 self-end sm:self-center">
                <button type="button" onclick="updateQty('drapery', -2)" class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-700 hover:bg-gray-100 font-semibold">-</button>
                <span id="qty-drapery" class="w-12 text-center text-sm font-semibold text-gray-900">24</span>
                <button type="button" onclick="updateQty('drapery', 2)" class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-700 hover:bg-gray-100 font-semibold">+</button>
              </div>
            </div>

            <!-- Item 3 -->
            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-gray-50/70 transition-colors">
              <div>
                <div class="flex items-center gap-2">
                  <span class="font-medium text-sm text-gray-900">Tenda Dekorasi VIP Roder (Modul 5x5m)</span>
                  <span class="text-[10px] font-semibold bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-full">Tersedia: 14</span>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Kode: TDR-09 • Rp 1.250.000 / modul</p>
              </div>
              <div class="flex items-center gap-3 self-end sm:self-center">
                <button type="button" onclick="updateQty('tenda', -1)" class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-700 hover:bg-gray-100 font-semibold">-</button>
                <span id="qty-tenda" class="w-12 text-center text-sm font-semibold text-gray-900">2</span>
                <button type="button" onclick="updateQty('tenda', 1)" class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-700 hover:bg-gray-100 font-semibold">+</button>
              </div>
            </div>
          </div>

          <!-- Navigasi Bawah Langkah 2 -->
          <div class="flex flex-wrap items-center justify-between gap-3">
            <button 
              type="button" 
              onclick="goToStep(1)" 
              class="inline-flex items-center gap-2 bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 text-xs sm:text-sm font-medium px-5 py-2.5 rounded-full transition-colors cursor-pointer"
            >
              <span>← Kembali ke Manifes</span>
            </button>

            <button 
              type="button" 
              onclick="goToStep(3)" 
              class="inline-flex items-center gap-2 bg-[#0b57d0] hover:bg-[#0842a0] text-white text-xs sm:text-sm font-medium px-6 py-3 rounded-full shadow-xs transition-all cursor-pointer"
            >
              <span>Lanjut - Ringkasan &amp; Kirim</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
              </svg>
            </button>
          </div>
        </section>

        <!-- =============================================================== -->
        <!-- CARD FORM LANGKAH 3: RINGKASAN & KIRIM (INTERAKTIF)             -->
        <!-- =============================================================== -->
        <section id="panel-step-3" class="hidden bg-white border border-gray-200/90 rounded-2xl sm:rounded-3xl p-5 sm:p-7 shadow-2xs">
          <h2 class="text-base sm:text-lg font-semibold text-gray-900 mb-5">
            Ringkasan Manifes &amp; Konfirmasi Pesanan WO
          </h2>

          <!-- Box Ringkasan Data -->
          <div class="bg-[#f8fafd] border border-gray-200/80 rounded-2xl p-4 sm:p-5 space-y-3 mb-5 text-sm">
            <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
              <span class="text-gray-500">Mitra Pemesan:</span>
              <span class="font-semibold text-gray-900">Citra Wedding Organizer</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
              <span class="text-gray-500">Tanggal Pelaksanaan:</span>
              <span id="summaryDate" class="font-medium text-gray-900">18 Juli 2026</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
              <span class="text-gray-500">Venue / Lokasi:</span>
              <span id="summaryVenue" class="font-medium text-gray-900">Grand Ballroom, Hotel Mulia Senayan</span>
            </div>
            <div class="pt-2 border-t border-gray-200/80">
              <span class="text-gray-500 block mb-1">Catatan Logistik:</span>
              <p id="summaryNotes" class="text-gray-800 text-xs bg-white p-3 rounded-xl border border-gray-200/70">
                Mohon dipastikan semua kain dalam keadaan steam-pressed. Pengiriman via Loading Dock B.
              </p>
            </div>
          </div>

          <!-- Ringkasan Barang -->
          <div class="border border-gray-200/80 rounded-2xl p-4 sm:p-5 mb-7">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-3">Rincian Alokasi Barang</h3>
            <ul id="summaryItemsList" class="space-y-2 text-sm text-gray-800">
              <!-- Diisi otomatis via JS -->
            </ul>
            <div class="mt-4 pt-3 border-t border-gray-200 flex items-center justify-between">
              <span class="text-sm font-medium text-gray-600">Estimasi Total Sewa</span>
              <span id="summaryTotal" class="text-base font-bold text-[#0b57d0]">Rp 7.540.000</span>
            </div>
          </div>

          <!-- Navigasi Bawah Langkah 3 -->
          <div class="flex flex-wrap items-center justify-between gap-3">
            <button 
              type="button" 
              onclick="goToStep(2)" 
              class="inline-flex items-center gap-2 bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 text-xs sm:text-sm font-medium px-5 py-2.5 rounded-full transition-colors cursor-pointer"
            >
              <span>← Ubah Perlengkapan</span>
            </button>

            <button 
              type="button" 
              onclick="submitMockOrder()" 
              class="inline-flex items-center gap-2 bg-[#0b57d0] hover:bg-[#0842a0] text-white text-xs sm:text-sm font-medium px-6 py-3 rounded-full shadow-sm transition-all cursor-pointer"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
              </svg>
              <span>Kirim Pesanan ke Gudang ERP</span>
            </button>
          </div>
        </section>

      </div>
    </main>
  </div>

  <!-- ===================================================================== -->
  <!-- TOAST NOTIFICATION (PENGGANTI ALERT)                                  -->
  <!-- ===================================================================== -->
  <div id="toast" class="fixed bottom-5 right-5 z-50 transform translate-y-20 opacity-0 pointer-events-none transition-all duration-300">
    <div class="bg-[#1f1f1f] text-white text-xs sm:text-sm px-4 py-3 rounded-2xl shadow-lg flex items-center gap-3 max-w-sm">
      <span class="w-2 h-2 rounded-full bg-[#a8c7fa] shrink-0"></span>
      <span id="toastMessage">Notifikasi sistem</span>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- JAVASCRIPT INTERAKTIVITAS UI (TANPA DATABASE)                         -->
  <!-- ===================================================================== -->
  <script>
    // State lokal sementara (in-memory UI state)
    const state = {
      currentStep: 1,
      items: {
        tiffany: { name: 'Kursi Tiffany Gold + Bantalan Putih', qty: 120, price: 25000 },
        drapery: { name: 'Kain Drapery Plafon Sutra (Steam-Pressed)', qty: 24, price: 85000 },
        tenda: { name: 'Tenda Dekorasi VIP Roder (Modul 5x5m)', qty: 2, price: 1250000 }
      }
    };

    // Toggle Sidebar Mobile
    const sidebar = document.getElementById('sidebar');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');
    const sidebarToggle = document.getElementById('sidebarToggle');

    function toggleMobileSidebar() {
      const isClosed = sidebar.classList.contains('-translate-x-full');
      if (isClosed) {
        sidebar.classList.remove('-translate-x-full');
        sidebarBackdrop.classList.remove('hidden');
      } else {
        sidebar.classList.add('-translate-x-full');
        sidebarBackdrop.classList.add('hidden');
      }
    }

    sidebarToggle.addEventListener('click', () => {
      if (window.innerWidth < 1024) {
        toggleMobileSidebar();
      } else {
        showToast('Panel navigasi disematkan pada layar desktop.');
      }
    });

    // Navigasi Menu Sidebar
    function selectNav(element, menuName) {
      document.querySelectorAll('.nav-item').forEach(btn => {
        btn.classList.remove('active', 'bg-[#d3e3fd]', 'text-[#041e49]', 'font-semibold');
        btn.classList.add('text-gray-700', 'font-medium');
      });
      element.classList.add('active', 'bg-[#d3e3fd]', 'text-[#041e49]', 'font-semibold');
      element.classList.remove('text-gray-700', 'font-medium');

      if (window.innerWidth < 1024) {
        toggleMobileSidebar();
      }

      if (menuName !== 'Pesan Perlengkapan') {
        showToast(`Pratinjau UI: Modul "${menuName}" (Mode Tampilan).`);
      }
    }

    // Perpindahan Stepper (Langkah 1, 2, 3)
    function goToStep(step) {
      state.currentStep = step;

      // Update panel visibility
      [1, 2, 3].forEach(num => {
        const panel = document.getElementById(`panel-step-${num}`);
        const tab = document.getElementById(`tab-step-${num}`);
        
        if (num === step) {
          panel.classList.remove('hidden');
          tab.className = 'step-tab py-2.5 px-4 rounded-full text-xs sm:text-sm font-medium transition-all text-center bg-[#0b57d0] text-white shadow-xs';
        } else {
          panel.classList.add('hidden');
          tab.className = 'step-tab py-2.5 px-4 rounded-full text-xs sm:text-sm font-medium transition-all text-center bg-white text-gray-700 border border-gray-200 hover:bg-gray-50';
        }
      });

      // Update Subtitle & Completion Badge
      const subtitleEl = document.getElementById('stepSubtitle');
      const badgeEl = document.getElementById('completionBadge');

      if (step === 1) {
        subtitleEl.textContent = 'Langkah 1/3 — Pemesanan disarankan minimal H-3 untuk menjamin ketersediaan stok.';
        badgeEl.textContent = '33% Selesai';
      } else if (step === 2) {
        subtitleEl.textContent = 'Langkah 2/3 — Pilih perlengkapan dari inventaris gudang berdasarkan metode LIFO.';
        badgeEl.textContent = '66% Selesai';
      } else if (step === 3) {
        subtitleEl.textContent = 'Langkah 3/3 — Periksa kembali detail manifes acara dan daftar barang sebelum dikirim.';
        badgeEl.textContent = '100% Selesai';
        renderSummary();
      }
    }

    // Ubah jumlah barang di Langkah 2
    function updateQty(key, delta) {
      const current = state.items[key].qty;
      const next = Math.max(0, current + delta);
      state.items[key].qty = next;
      document.getElementById(`qty-${key}`).textContent = next;
    }

    // Render Ringkasan di Langkah 3
    function renderSummary() {
      const dateVal = document.getElementById('eventDate').value;
      const venueVal = document.getElementById('eventVenue').value || '-';
      const notesVal = document.getElementById('deliveryNotes').value || 'Tidak ada catatan khusus.';

      document.getElementById('summaryDate').textContent = dateVal;
      document.getElementById('summaryVenue').textContent = venueVal;
      document.getElementById('summaryNotes').textContent = notesVal;

      const listEl = document.getElementById('summaryItemsList');
      listEl.innerHTML = '';
      let grandTotal = 0;

      Object.values(state.items).forEach(item => {
        if (item.qty > 0) {
          const subtotal = item.qty * item.price;
          grandTotal += subtotal;
          const li = document.createElement('li');
          li.className = 'flex items-center justify-between';
          li.innerHTML = `
            <span>${item.name} <strong class="text-gray-900">(${item.qty}x)</strong></span>
            <span class="font-medium text-gray-900">Rp ${subtotal.toLocaleString('id-ID')}</span>
          `;
          listEl.appendChild(li);
        }
      });

      document.getElementById('summaryTotal').textContent = `Rp ${grandTotal.toLocaleString('id-ID')}`;
    }

    // Simulasi Kirim Pesanan (UI Only)
    function submitMockOrder() {
      showToast('Simulasi UI: Pesanan berhasil diverifikasi! (Belum terhubung ke database)');
      setTimeout(() => {
        goToStep(1);
      }, 1800);
    }

    // Toast Helper
    let toastTimeout;
    function showToast(message) {
      const toast = document.getElementById('toast');
      const toastMsg = document.getElementById('toastMessage');
      toastMsg.textContent = message;

      toast.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
      
      clearTimeout(toastTimeout);
      toastTimeout = setTimeout(() => {
        toast.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none');
      }, 3200);
    }
  </script>
</body>
</html>