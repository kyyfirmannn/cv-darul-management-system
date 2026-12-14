@props([
  'status',
])

@php
  $tone = match ($status) {
      'Menunggu_Review', 'Belum Lunas', 'IDLE', 'Dalam_Pembongkaran' => 'g-badge-amber',
      'Dikonfirmasi', 'SYSTEM' => 'g-badge-blue',
      'Dijadwalkan' => 'g-badge-purple',
      'Dalam_Pengiriman', 'Berlangsung' => 'g-badge-sky',
      'Dipasang', 'Selesai', 'Lunas', 'BERGERAK', 'Dibayar' => 'g-badge-green',
      'Ditolak', 'Jatuh_Tempo', 'URGENT' => 'g-badge-red',
      default => 'g-badge-neutral',
  };
  $label = str_replace('_', ' ', $status);
@endphp

<span {{ $attributes->merge(['class' => 'g-badge ' . $tone]) }}>
  {{ $label }}
</span>
