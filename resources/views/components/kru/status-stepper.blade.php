@props([
    'statusFlow' => [],
    'currentStatus' => 'Dijadwalkan',
    'onSelectFn' => 'setTaskStatus',
    'idPrefix' => 'stageCard',
    'counterId' => 'stageProgressCounter',
    'title' => 'Alur Status Tugas Lapangan',
    'subtitle' => 'Klik tahap mana saja untuk menguji tampilan & instruksi status tersebut.',
])

@php
    $activeOrder = $statusFlow[$currentStatus]['urutan'] ?? 1;
@endphp

<section class="kru-card p-3 p-sm-4">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="font-display fw-semibold fs-6 text-dark mb-0">{{ $title }}</h2>
            <p class="text-secondary mb-0" style="font-size: 12px;">{{ $subtitle }}</p>
        </div>
        <span class="small fw-semibold flex-shrink-0" style="color: #0B57D0;">
            Tahap <span id="{{ $counterId }}">{{ $activeOrder }}</span> dari {{ count($statusFlow) }}
        </span>
    </div>

    <div class="row g-2 row-cols-1 row-cols-md-2 row-cols-xl-5">
        @foreach ($statusFlow as $kode => $step)
            @php
                $isActive = $currentStatus === $kode;
                $isDone = ($step['urutan'] ?? 0) < $activeOrder;
            @endphp
            <div class="col">
                <button type="button"
                        id="{{ $idPrefix }}-{{ $kode }}"
                        class="kru-step-card {{ $isActive ? 'is-active' : ($isDone ? 'is-done' : '') }}"
                        onclick="{{ $onSelectFn }}('{{ $kode }}')">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fw-bold" style="font-size: 11px; color: #0B57D0;">
                            Tahap {{ $step['urutan'] }}
                        </span>
                        <span class="material-symbols-rounded stage-card-icon"
                              style="font-size: 20px; color: {{ $isActive ? '#0B57D0' : ($isDone ? '#137333' : '#747775') }};">
                            {{ $isActive ? 'check_circle' : ($isDone ? 'task_alt' : 'radio_button_unchecked') }}
                        </span>
                    </div>
                    <div class="font-display fw-semibold text-dark" style="font-size: 14px;">
                        {{ $step['label'] }}
                    </div>
                    <div class="text-secondary stage-card-sub" style="font-size: 12px;">
                        {{ $isActive ? 'Status saat ini' : ($isDone ? 'Selesai' : $step['label_pendek']) }}
                    </div>
                </button>
            </div>
        @endforeach
    </div>
</section>
