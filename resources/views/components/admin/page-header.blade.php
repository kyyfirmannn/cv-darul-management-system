@props([
  'title',
  'subtitle' => null,
])

<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
  <div>
    <h1 class="font-display fw-semibold mb-1" style="font-size: 1.5rem; color: var(--g-text);">{{ $title }}</h1>
    @if ($subtitle)
      <p class="mb-0" style="font-size: 0.875rem; color: var(--g-subtext);">{{ $subtitle }}</p>
    @endif
  </div>
  @isset($actions)
    <div class="d-flex flex-wrap align-items-center gap-2">
      {{ $actions }}
    </div>
  @endisset
</div>
