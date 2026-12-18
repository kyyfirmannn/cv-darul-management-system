@props([
    'navItems' => [],
])

<nav class="kru-bottom-nav fixed-bottom d-lg-none px-1 py-1" aria-label="Navigasi Cepat HP">
    <div class="d-flex align-items-stretch justify-content-around">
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
                   class="kru-bottom-nav-item flex-fill {{ $isActive ? 'active' : '' }}">
                    <span class="kru-bottom-pill">
                        <span class="material-symbols-rounded {{ $isActive ? 'filled' : '' }}" style="font-size: 20px;">
                            {{ $item['icon'] }}
                        </span>
                    </span>
                    <span>{{ $item['short_label'] }}</span>
                </a>
            @else
                <a href="#coming-soon-{{ $item['id'] }}"
                   class="kru-bottom-nav-item flex-fill"
                   onclick="event.preventDefault(); window.showKruToast('Halaman {{ $item['label'] }} akan dibuat setelah Beranda disetujui.', 'info');">
                    <span class="kru-bottom-pill">
                        <span class="material-symbols-rounded" style="font-size: 20px;">{{ $item['icon'] }}</span>
                    </span>
                    <span>{{ $item['short_label'] }}</span>
                </a>
            @endif
        @endforeach
    </div>
</nav>
