@extends('layouts.workspace')

@section('title', 'CV Darul — Wedding Organizer ERP & Field Crew Portal')

@section('content')
@php
    $inventoryItems = $inventoryItems ?? [
        ['id' => 'TS-001', 'nama' => 'Tenda Sarnafil 5×5m', 'gudang' => 'Gudang 1 - Besi'],
        ['id' => 'KF-442', 'nama' => 'Kursi Futura + Cover Kain', 'gudang' => 'Gudang 2 - Dekorasi & Kain'],
        ['id' => 'KT-108', 'nama' => 'Kursi Tiffany Gold Acrylic', 'gudang' => 'Gudang 2 - Dekorasi & Kain'],
        ['id' => 'MJ-201', 'nama' => 'Meja IBM 180×45cm + Taplak', 'gudang' => 'Gudang 2 - Dekorasi & Kain'],
        ['id' => 'PG-301', 'nama' => 'Panggung Rigging 10×12m', 'gudang' => 'Gudang 1 - Besi'],
        ['id' => 'AC-501', 'nama' => 'AC Standing 5 PK', 'gudang' => 'Gudang 3 - Elektrikal'],
        ['id' => 'BL-602', 'nama' => 'Misty Fan / Blower Air', 'gudang' => 'Gudang 3 - Elektrikal'],
        ['id' => 'KN-701', 'nama' => 'Kain Dekorasi Plafon & Tirai VIP', 'gudang' => 'Gudang 2 - Dekorasi & Kain'],
    ];

    $conditions = $conditions ?? [
        'Rusak Ringan',
        'Rusak Berat',
        'Hilang / Kurang',
    ];
@endphp

<div class="max-w-2xl mx-auto space-y-5">
    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
            Form Pelaporan Kerusakan / Kehilangan
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Pastikan data yang dilaporkan sesuai dengan kondisi aktual di lapangan. Laporan otomatis terkirim ke Manajer.
        </p>
    </div>

    <!-- Flash Success Notification -->
    @if (session('success'))
        <div class="flex items-start gap-2.5 p-4 text-xs font-medium text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-2xl">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="p-4 text-xs text-red-800 bg-red-50 border border-red-200 rounded-2xl space-y-1">
            <p class="font-semibold">Periksa kembali input Anda:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Damage Report Form Card -->
    <form action="{{ route('crew.lapor-kerusakan.store') }}" method="POST" enctype="multipart/form-data"
          class="p-6 bg-white border border-slate-200/90 rounded-2xl shadow-xs space-y-4">
        @csrf

        <!-- Pilih Nama Barang dari Inventaris -->
        <div>
            <label for="dmg-item" class="block text-xs font-semibold text-slate-900 mb-1.5">
                Pilih Nama Barang dari Inventaris
            </label>
            <select id="dmg-item" name="item_id" required
                    class="w-full h-11 px-3.5 rounded-xl border border-slate-400 bg-white text-sm text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                @foreach ($inventoryItems as $item)
                    <option value="{{ $item['id'] }}" @selected(old('item_id', 'TS-001') === $item['id'])>
                        {{ $item['nama'] }} (#{{ $item['id'] }} — {{ $item['gudang'] }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Jumlah Cacat / Hilang & Kategori Kondisi Masalah -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="dmg-qty" class="block text-xs font-semibold text-slate-900 mb-1.5">
                    Jumlah Cacat / Hilang
                </label>
                <input id="dmg-qty" name="quantity" type="number" min="1" required
                       value="{{ old('quantity', 2) }}"
                       class="w-full h-11 px-3.5 rounded-xl border border-slate-400 bg-white text-sm font-semibold text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
            </div>

            <div>
                <label for="dmg-cond" class="block text-xs font-semibold text-slate-900 mb-1.5">
                    Kategori Kondisi Masalah
                </label>
                <select id="dmg-cond" name="condition" required
                        class="w-full h-11 px-3.5 rounded-xl border border-slate-400 bg-white text-sm text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                    @foreach ($conditions as $condition)
                        <option value="{{ $condition }}" @selected(old('condition', 'Rusak Ringan') === $condition)>
                            {{ $condition }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Kronologi / Keterangan Masalah -->
        <div>
            <label for="dmg-desc" class="block text-xs font-semibold text-slate-900 mb-1.5">
                Kronologi / Keterangan Masalah
            </label>
            <textarea id="dmg-desc" name="description" rows="3" required
                      placeholder="Tuliskan detail kejadian atau kondisi barang secara rinci..."
                      class="w-full p-3.5 rounded-xl border border-slate-400 bg-white text-sm text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">{{ old('description', 'Rangka penyangga melengkung saat proses pembongkaran di venue acara.') }}</textarea>
        </div>

        <!-- Foto Bukti Lapangan -->
        <div class="p-5 rounded-2xl border border-dashed border-slate-300 bg-[#F8FAFD] text-center">
            <div class="flex justify-center">
                <!-- Camera-plus icon matching prototype add_a_photo -->
                <svg class="w-7 h-7 text-[#0B57D0]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3"/>
                    <circle cx="12" cy="13" r="3"/>
                    <path d="M19 2v4"/>
                    <path d="M17 4h4"/>
                </svg>
            </div>
            <p class="text-xs font-medium text-slate-800 mt-1.5">
                Foto Bukti Lapangan (Kamera Smartphone / File)
            </p>
            <input id="dmg-photo" name="photo" type="file" accept="image/*"
                   class="mt-2.5 text-xs text-slate-600">
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full py-3 rounded-full bg-[#B3261E] hover:bg-[#8C1D18] text-white font-semibold text-sm inline-flex items-center justify-center gap-2 transition cursor-pointer">
            <i data-lucide="send" class="w-4 h-4"></i>
            <span>Kirim Laporan ke Manajer</span>
        </button>
    </form>
</div>
@endsection
