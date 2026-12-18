@props([
  'title' => null,
  'subtitle' => null,
  'icon' => null,
  'hover' => false,
  'padding' => 'p-4',
])

<div {{ $attributes->merge(['class' => 'm3-card ' . ($hover ? 'm3-card-hover ' : '') . $padding]) }}>
  @if ($title || isset($headerAction))
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
      <div>
        @if ($title)
          <h2 class="font-display fw-semibold mb-0" style="font-size: 1rem; color: var(--g-text);">{{ $title }}</h2>
        @endif
        @if ($subtitle)
          <p class="mb-0 mt-1" style="font-size: 0.75rem; color: var(--g-subtext);">{{ $subtitle }}</p>
        @endif
      </div>
      @isset($headerAction)
        <div class="flex-shrink-0">{{ $headerAction }}</div>
      @elseif ($icon)
        <span class="material-symbols-rounded p-2 rounded-3" style="color: var(--g-blue); background-color: var(--g-surface-container);">{{ $icon }}</span>
      @endisset
    </div>
  @endif

  {{ $slot }}
</div>
