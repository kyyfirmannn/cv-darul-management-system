@props([
    'status' => 'Dijadwalkan',
    'statusFlow' => [],
    'id' => null,
])

@php
    $info = $statusFlow[$status] ?? [
        'label' => str_replace('_', ' ', $status),
        'badge_variant' => 'scheduled',
        'icon' => 'schedule',
    ];
    $variantClass = 'kru-badge-' . ($info['badge_variant'] ?? 'scheduled');
@endphp

<span @if($id) id="{{ $id }}" @endif {{ $attributes->merge(['class' => "kru-badge {$variantClass}"]) }}>
    <span class="material-symbols-rounded" style="font-size: 16px;">{{ $info['icon'] }}</span>
    <span>{{ $info['label'] }}</span>
</span>
