@props([
  'title' => 'Modul Tidak Tersedia untuk Peran Ini',
  'roleName' => 'Peran Aktif',
])

<div class="m3-card p-4 p-sm-5 text-center mx-auto my-4" style="max-width: 540px;">
  <div class="icon-box-40 mx-auto mb-3" style="width: 56px; height: 56px; border-radius: 9999px; background-color: var(--g-red-bg); color: var(--g-red-text);">
    <span class="material-symbols-rounded" style="font-size: 28px;">lock</span>
  </div>
  <h2 class="font-display fw-semibold fs-5 mb-2">{{ $title }}</h2>
  <p class="mb-4" style="font-size: 0.875rem; color: var(--g-subtext);">
    Berdasarkan Matriks Hak Akses di PRD, sub-peran <strong>{{ $roleName }}</strong> tidak memiliki izin untuk membuka halaman ini.
  </p>
  <a href="{{ route('admin.dashboard') }}" class="btn-g-primary">
    <span class="material-symbols-rounded" style="font-size: 18px;">arrow_back</span>
    <span>Kembali ke Beranda Overview</span>
  </a>
</div>
