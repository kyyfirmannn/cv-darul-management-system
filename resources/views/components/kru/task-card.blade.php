@props([
    'task',
    'statusFlow' => [],
])

<article class="kru-card p-3 p-sm-4 h-100 kru-searchable-task"
         data-search-text="{{ strtolower(($task['judul_acara'] ?? '') . ' ' . ($task['lokasi_acara'] ?? '') . ' ' . ($task['id_pesanan'] ?? '') . ' ' . ($task['info_armada'] ?? '')) }}">
    <div class="d-flex flex-column flex-sm-row align-items-sm-start justify-content-between gap-2 mb-2">
        <div class="min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="badge rounded-pill text-bg-light border text-secondary fw-semibold">
                    #{{ $task['id_pesanan'] }}
                </span>
                <span class="badge rounded-pill {{ ($task['memiliki_armada'] ?? false) ? 'text-bg-primary bg-opacity-10 text-primary' : 'bg-light text-secondary border' }}">
                    <span class="material-symbols-rounded me-1" style="font-size: 13px;">
                        {{ ($task['memiliki_armada'] ?? false) ? 'local_shipping' : 'directions_walk' }}
                    </span>
                    {{ $task['info_armada'] ?? 'Tanpa Armada' }}
                </span>
            </div>
            <h3 class="font-display fw-semibold fs-6 text-dark mb-1">
                {{ $task['judul_acara'] }}
            </h3>
        </div>

        <div class="flex-shrink-0">
            <x-kru.status-badge :status="$task['status']" :statusFlow="$statusFlow" />
        </div>
    </div>

    <div class="d-flex flex-column gap-1 text-secondary small mb-2">
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-rounded" style="font-size: 16px;">location_on</span>
            <span>{{ $task['lokasi_acara'] }}</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-rounded" style="font-size: 16px;">schedule</span>
            <span>{{ $task['waktu'] }}</span>
        </div>
        @if (!empty($task['tim_kru']))
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-rounded" style="font-size: 16px;">groups</span>
                <span>{{ $task['tim_kru'] }}</span>
            </div>
        @endif
    </div>

    @if (!empty($task['catatan']))
        <p class="mb-0 pt-2 border-top text-secondary" style="font-size: 12px;">
            {{ $task['catatan'] }}
        </p>
    @endif

    @if (!empty($task['id_jadwal']) && \Illuminate\Support\Facades\Route::has('kru.tugas.detail'))
        <div class="mt-3 pt-2 border-top">
            <a href="{{ route('kru.tugas.detail', ['id' => $task['id_jadwal']]) }}"
               class="kru-btn kru-btn-outline w-100">
                <span class="material-symbols-rounded" style="font-size: 18px;">assignment</span>
                <span>Detail Tugas &amp; Aksi</span>
            </a>
        </div>
    @endif
</article>
