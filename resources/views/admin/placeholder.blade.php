@extends('admin.layouts.app')

@section('title', $pageTitle)

@section('content')
  <x-admin.page-header
    :title="$pageTitle"
    subtitle="Halaman ini siap dibangun pada tahap berikutnya setelah pemeriksaan layout & Beranda Overview."
  />

  <x-admin.card :title="$pageTitle" icon="construction">
    <p class="mb-3" style="font-size: 0.875rem; color: var(--g-subtext);">
      Hak akses aktif untuk peran <strong>{{ $roleMeta['short_label'] }}</strong> pada modul ini:
      <span class="g-badge g-badge-blue">{{ $moduleLevel === 'K' ? 'K (Kelola)' : 'L (Lihat saja)' }}</span>
    </p>
    <a href="{{ route('admin.dashboard') }}" class="btn-g-primary">
      <span class="material-symbols-rounded" style="font-size: 18px;">arrow_back</span>
      <span>Kembali ke Beranda Overview</span>
    </a>
  </x-admin.card>
@endsection
