@props([
  'label',
  'value',
  'badge' => null,
  'badgeTone' => 'amber',
  'icon' => 'analytics',
  'iconBg' => '#FEF7E0',
  'iconColor' => '#B06000',
  'valueColor' => '#1F1F1F',
  'href' => null,
])

@php
  $badgeClass = match ($badgeTone) {
      'green' => 'g-badge-green',
      'red' => 'g-badge-red',
      'blue' => 'g-badge-blue',
      'purple' => 'g-badge-purple',
      'sky' => 'g-badge-sky',
      default => 'g-badge-amber',
  };
@endphp

@if ($href)
  <a href="{{ $href }}" class="m3-card m3-card-hover m3-card-link stat-card p-4">
@else
  <div class="m3-card stat-card p-4 h-100">
@endif
    <div class="d-flex align-items-center justify-content-between mb-3">
      <div class="icon-box-40" style="background-color: {{ $iconBg }}; color: {{ $iconColor }};">
        <span class="material-symbols-rounded">{{ $icon }}</span>
      </div>
      @if ($badge)
        <span class="g-badge {{ $badgeClass }}">{{ $badge }}</span>
      @endif
    </div>
    <p class="mb-1 fw-medium" style="font-size: 0.75rem; color: var(--g-subtext);">{{ $label }}</p>
    <p class="stat-card-value font-display fw-bold mb-0" style="color: {{ $valueColor }};">{{ $value }}</p>
@if ($href)
  </a>
@else
  </div>
@endif
