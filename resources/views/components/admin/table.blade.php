@props([
  'title' => null,
  'subtitle' => null,
  'badge' => null,
])

<x-admin.card :title="$title" :subtitle="$subtitle">
  @if ($badge)
    <x-slot:headerAction>
      <span class="g-badge g-badge-blue">{{ $badge }}</span>
    </x-slot:headerAction>
  @elseif (isset($headerAction))
    <x-slot:headerAction>{{ $headerAction }}</x-slot:headerAction>
  @endif

  <div class="table-responsive">
    <table {{ $attributes->merge(['class' => 'table table-hover align-middle mb-0']) }}>
      @isset($head)
        <thead>
          <tr class="text-uppercase" style="font-size: 11px; color: var(--g-subtext); border-bottom: 1px solid var(--g-outline);">
            {{ $head }}
          </tr>
        </thead>
      @endisset
      <tbody style="font-size: 0.875rem;">
        {{ $slot }}
      </tbody>
    </table>
  </div>
</x-admin.card>
