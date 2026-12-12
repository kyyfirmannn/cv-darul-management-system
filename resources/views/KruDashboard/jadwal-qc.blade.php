@extends('layouts.workspace')

@section('title', 'CV Darul — Jadwal Tugas & Koordinasi Lapangan')

@section('content')
@php
    // Data default hari operasional (akan otomatis tertimpa jika dikirim dari Controller)
    $operationalDays = $operationalDays ?? [
        ['key' => 'sen-12', 'day' => 'SEN', 'date' => '12', 'label' => 'Sen 12'],
        ['key' => 'sel-13', 'day' => 'SEL', 'date' => '13', 'label' => 'Sel 13'],
        ['key' => 'rab-14', 'day' => 'RAB', 'date' => '14', 'label' => 'Rab 14'],
        ['key' => 'kam-15', 'day' => 'KAM', 'date' => '15', 'label' => 'Kam 15'],
        ['key' => 'jum-16', 'day' => 'JUM', 'date' => '16', 'label' => 'Jum 16'],
        ['key' => 'sab-17', 'day' => 'SAB', 'date' => '17', 'label' => 'Sab 17'],
    ];

    // Data default daftar tugas (akan otomatis tertimpa jika dikirim dari Controller)
    $tasks = $tasks ?? [
        [
            'time' => '06:00 - 08:00 WIB',
            'status' => 'Selesai',
            'status_style' => 'bg-[#e6f4ea] text-[#137333]',
            'border_color' => 'border-l-[#188038]',
            'category' => 'Koordinasi',
            'title' => 'Briefing Pagi Tim A',
            'location' => 'Headquarter Office Padalarang',
            'crew' => 'Tim A (6 Orang)',
            'detail_url' => '#',
        ],
        [
            'time' => '08:00 - 12:00 WIB',
            'status' => 'Berlangsung',
            'status_style' => 'bg-[#e8f0fe] text-[#1967d2]',
            'border_color' => 'border-l-[#0b57d0]',
            'category' => 'Pemasangan',
            'title' => 'Pernikahan Risa & Aldi',
            'location' => 'Hotel Mulia, Senayan',
            'crew' => 'Kru Lapangan 04 (5 Orang)',
            'detail_url' => '#',
        ],
        [
            'time' => '13:30 - 17:00 WIB',
            'status' => 'Mendatang',
            'status_style' => 'bg-[#f1f3f4] text-[#444746]',
            'border_color' => 'border-l-[#80868b]',
            'category' => 'Loading',
            'title' => 'Gathering Korporat ABC',
            'location' => 'ICE BSD, Tangerang',
            'crew' => 'Tim B (4 Orang)',
            'detail_url' => '#',
        ],
    ];
@endphp

<div x-data="{ selectedDay: 'rab-14', selectedLabel: 'Rab 14' }">
    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-[22px] font-medium text-workspace-textMain tracking-tight">
                Jadwal Tugas & Koordinasi Lapangan
            </h1>
            <p class="text-[13px] text-workspace-textMuted mt-1">
                Sinkronisasi jadwal loading gudang, pemasangan dekorasi, dan pembongkaran acara.
            </p>
        </div>

        <a href="#" class="inline-flex items-center justify-center gap-2 bg-workspace-teal hover:bg-workspace-tealHover text-white text-[13px] font-medium px-4 py-2.5 rounded-full shadow-2xs transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <span>Verifikasi Keberangkatan QC</span>
        </a>
    </div>

    <!-- OPERATIONAL CALENDAR CARD -->
    <section class="mt-6 border border-workspace-border rounded-2xl p-5 bg-white">
        <div class="flex items-center justify-between mb-4">
            <span class="text-[13px] font-medium text-workspace-textMain">
                {{ $monthLabel ?? 'Juni / Juli 2026' }}
            </span>
            <button type="button" class="text-xs font-medium text-workspace-blue hover:underline">
                Pilih Hari Operasional
            </button>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
            @foreach ($operationalDays as $item)
                <button
                    type="button"
                    @click="selectedDay = '{{ $item['key'] }}'; selectedLabel = '{{ $item['label'] }}'"
                    :class="selectedDay === '{{ $item['key'] }}'
                        ? 'bg-workspace-blue text-white border-workspace-blue shadow-xs'
                        : 'bg-white text-workspace-textMain border-workspace-border hover:bg-gray-50'"
                    class="border rounded-xl py-3.5 px-2 text-center transition-all cursor-pointer focus:outline-none"
                >
                    <div
                        :class="selectedDay === '{{ $item['key'] }}' ? 'text-blue-100' : 'text-[#5f6368]'"
                        class="text-[10px] font-semibold tracking-wider uppercase"
                    >
                        {{ $item['day'] }}
                    </div>
                    <div
                        :class="selectedDay === '{{ $item['key'] }}' ? 'text-white' : 'text-workspace-textMain'"
                        class="text-[17px] font-semibold mt-0.5 leading-snug"
                    >
                        {{ $item['date'] }}
                    </div>
                </button>
            @endforeach
        </div>
    </section>

    <!-- SELECTED DAY TASKS -->
    <section class="mt-6">
        <h2 class="text-[13px] font-medium text-workspace-textMain mb-3.5">
            Tugas Hari Terpilih (<span x-text="selectedLabel">Rab 14</span>)
        </h2>

        <div class="space-y-3.5">
            @foreach ($tasks as $task)
                <div class="bg-white border border-workspace-border border-l-4 {{ $task['border_color'] }} rounded-2xl px-6 py-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4 hover:shadow-xs transition-shadow">
                    <!-- Task Info -->
                    <div>
                        <!-- Time & Badges -->
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold text-workspace-blue">
                                {{ $task['time'] }}
                            </span>
                            <span class="{{ $task['status_style'] }} text-[11px] font-medium px-2.5 py-0.5 rounded-full">
                                {{ $task['status'] }}
                            </span>
                            <span class="bg-white border border-[#dadce0] text-workspace-textMuted text-[11px] font-medium px-2.5 py-0.5 rounded-full">
                                {{ $task['category'] }}
                            </span>
                        </div>

                        <!-- Task Title -->
                        <h3 class="text-[15px] font-medium text-workspace-textMain mt-1.5">
                            {{ $task['title'] }}
                        </h3>

                        <!-- Location & Crew Meta -->
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1.5 text-xs text-[#5f6368]">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#5f6368] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>{{ $task['location'] }}</span>
                            </span>

                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#5f6368] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span>{{ $task['crew'] }}</span>
                            </span>
                        </div>
                    </div>

                    <!-- Right CTA Button -->
                    <div class="shrink-0">
                        <a href="{{ $task['detail_url'] }}" class="inline-flex items-center justify-center bg-workspace-blue hover:bg-workspace-blueHover text-white text-xs font-medium px-5 py-2.5 rounded-full transition">
                            Detail & LIFO Picking
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
