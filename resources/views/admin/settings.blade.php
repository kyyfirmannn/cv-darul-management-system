@extends('admin.layouts.app')

@section('title', 'Pengaturan & Akses')

@section('content')
  <x-admin.page-header
    title="Pengaturan Akun &amp; Hak Akses"
    subtitle="Manajemen akun admin serta kru, pengaturan sub-peran RBAC, dan kontrol keamanan sistem."
  >
    <x-slot:actions>
      <button
        type="button"
        class="btn-g-primary"
        data-bs-toggle="modal"
        data-bs-target="#addUserModal"
      >
        <span class="material-symbols-rounded" style="font-size: 18px;">person_add</span>
        <span>Tambah Akun Pengguna</span>
      </button>
    </x-slot:actions>
  </x-admin.page-header>

  {{-- Kartu Profil Super Admin Aktif --}}
  <x-admin.card class="mb-4">
    <div class="d-flex flex-column flex-sm-row align-items-center gap-4">
      <div class="google-avatar-ring flex-shrink-0">
        <span class="avatar-circle font-display" style="width: 72px; height: 72px; font-size: 28px; background-color: {{ $roleMeta['avatar_bg'] }};">
          {{ $roleMeta['initial'] }}
        </span>
      </div>
      <div class="text-center text-sm-start flex-grow-1">
        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-start gap-2">
          <h2 class="font-display fw-bold mb-0" style="font-size: 1.25rem;">{{ $roleMeta['full_title'] }}</h2>
          <span class="g-badge g-badge-blue">{{ $roleMeta['emp_id'] }}</span>
        </div>
        <p class="mb-1 mt-1" style="font-size: 0.875rem; color: var(--g-subtext);">{{ $roleMeta['role_label'] }} &bull; {{ $roleMeta['office'] }}</p>
        <p class="mb-0" style="font-size: 0.75rem; color: var(--g-muted);">{{ $roleMeta['email'] }} &bull; {{ $roleMeta['phone'] }}</p>
      </div>
      <button type="button" onclick="AdminPortal.showSnackbar('Pengaturan profil disinkronisasi (pratinjau UI).')" class="btn-g-outline">
        Simpan Perubahan
      </button>
    </div>
  </x-admin.card>

  {{-- Tabel Manajemen Akun Admin & Kru (Scope #2 PRD) --}}
  <div class="mb-4">
    <x-admin.table
      title="Daftar Akun Admin &amp; Kru"
      subtitle="Tambah, ubah sub-peran, dan nonaktifkan akun pengguna sesuai kewenangan Super Admin."
      badge="{{ count($users) }} Akun"
    >
      <x-slot:head>
        <th>Nama &amp; ID</th>
        <th>Email &amp; No. HP</th>
        <th>Peran</th>
        <th>Sub-Peran</th>
        <th>Status</th>
        <th class="text-end">Aksi</th>
      </x-slot:head>

      @foreach ($users as $usr)
        @php
          $subLabel = match ($usr['sub_role']) {
              'super_admin' => 'Super Admin',
              'manajer' => 'Manajer',
              'keuangan' => 'Keuangan',
              'gudang' => 'Gudang',
              default => '—',
          };
        @endphp
        <tr data-user-row="{{ $usr['id'] }}" data-aktif="{{ $usr['aktif'] ? '1' : '0' }}" data-subrole="{{ $usr['sub_role'] ?? '' }}">
          <td>
            <div class="fw-semibold">{{ $usr['nama'] }}</div>
            <div style="font-size: 11px; color: var(--g-muted);">{{ $usr['id'] }}</div>
          </td>
          <td style="font-size: 12px;">
            <div>{{ $usr['email'] }}</div>
            <div style="color: var(--g-subtext);">{{ $usr['no_hp'] }}</div>
          </td>
          <td>
            <span class="g-badge {{ $usr['role'] === 'admin' ? 'g-badge-blue' : 'g-badge-sky' }} text-capitalize">
              {{ $usr['role'] }}
            </span>
          </td>
          <td data-user-subrole class="fw-medium" style="font-size: 12px;">{{ $subLabel }}</td>
          <td>
            <span data-user-status class="g-badge {{ $usr['aktif'] ? 'g-badge-green' : 'g-badge-red' }}">
              {{ $usr['aktif'] ? 'Aktif' : 'Nonaktif' }}
            </span>
          </td>
          <td class="text-end">
            <div class="d-inline-flex flex-wrap justify-content-end gap-2">
              <button
                type="button"
                class="btn-g-outline"
                style="min-height: 36px; font-size: 12px;"
                onclick='SettingsPage.openEditUser(@json($usr))'
              >
                Ubah Peran
              </button>
              <button
                type="button"
                class="btn-g-outline"
                style="min-height: 36px; font-size: 12px; color: {{ $usr['aktif'] ? 'var(--g-red-text)' : 'var(--g-green-text)' }};"
                onclick="SettingsPage.toggleActive('{{ $usr['id'] }}', this)"
              >
                {{ $usr['aktif'] ? 'Nonaktifkan' : 'Aktifkan' }}
              </button>
            </div>
          </td>
        </tr>
      @endforeach
    </x-admin.table>
  </div>

  {{-- Matriks Hak Akses PRD & Pengaturan Keamanan --}}
  <div class="row g-4">
    <div class="col-12 col-lg-7">
      <x-admin.table
        title="Matriks Hak Akses Admin (PRD)"
        subtitle="K = Kelola, L = Lihat saja, - = Tidak ada akses"
      >
        <x-slot:head>
          <th>Modul</th>
          <th class="text-center">Super Admin</th>
          <th class="text-center">Manajer</th>
          <th class="text-center">Keuangan</th>
          <th class="text-center">Gudang</th>
        </x-slot:head>

        @foreach ($matrix as $moduleKey => $perms)
          <tr>
            <td class="text-capitalize fw-medium" style="font-size: 12px;">{{ str_replace('_', ' ', $moduleKey) }}</td>
            @foreach (['super_admin', 'manajer', 'keuangan', 'gudang'] as $rKey)
              @php $lvl = $perms[$rKey] ?? '-'; @endphp
              <td class="text-center">
                <span class="g-badge {{ $lvl === 'K' ? 'g-badge-green' : ($lvl === 'L' ? 'g-badge-blue' : 'g-badge-neutral') }}">
                  {{ $lvl }}
                </span>
              </td>
            @endforeach
          </tr>
        @endforeach
      </x-admin.table>
    </div>

    <div class="col-12 col-lg-5">
      <x-admin.card title="Keamanan &amp; Preferensi Sistem" class="h-100">
        <div class="d-flex flex-column gap-3">
          <div class="p-3 rounded-4 border d-flex align-items-center justify-content-between" style="background-color: var(--g-surface);">
            <div>
              <div class="fw-semibold" style="font-size: 13px;">Enkripsi Password &amp; Sesi</div>
              <div style="font-size: 12px; color: var(--g-subtext);">Bcrypt Hashing &amp; Proteksi Middleware</div>
            </div>
            <span class="material-symbols-rounded" style="color: var(--g-green-solid);">verified_user</span>
          </div>

          <div class="p-3 rounded-4 border d-flex align-items-center justify-content-between" style="background-color: var(--g-surface);">
            <div>
              <div class="fw-semibold" style="font-size: 13px;">Pencatatan Log Audit Otomatis</div>
              <div style="font-size: 12px; color: var(--g-subtext);">Stok, status pesanan, dan transaksi keuangan</div>
            </div>
            <span class="fw-bold" style="font-size: 12px; color: var(--g-blue);">Aktif</span>
          </div>

          <div class="p-3 rounded-4 border d-flex align-items-center justify-content-between" style="background-color: var(--g-surface);">
            <div>
              <div class="fw-semibold" style="font-size: 13px;">Notifikasi Dalam Aplikasi</div>
              <div style="font-size: 12px; color: var(--g-subtext);">Peringatan stok menipis &amp; laporan kerusakan</div>
            </div>
            <div class="form-check form-switch mb-0">
              <input class="form-check-input" type="checkbox" checked onchange="AdminPortal.showSnackbar('Preferensi notifikasi diperbarui.')" aria-label="Notifikasi Dalam Aplikasi" />
            </div>
          </div>
        </div>
      </x-admin.card>
    </div>
  </div>

  {{-- Modal Tambah Akun Pengguna --}}
  <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content m3-modal-content shadow-lg">
        <div class="modal-header border-bottom">
          <h2 class="modal-title font-display fs-5 fw-semibold">Tambah Akun Admin / Kru</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form onsubmit="SettingsPage.submitNewUser(event)">
          <div class="modal-body d-flex flex-column gap-3">
            <div>
              <label for="usrNama" class="form-label small fw-medium text-secondary mb-1">Nama Lengkap</label>
              <input id="usrNama" type="text" required placeholder="Misal: Hendra Wijaya" class="form-control rounded-3" />
            </div>
            <div class="row g-3">
              <div class="col-12 col-sm-6">
                <label for="usrEmail" class="form-label small fw-medium text-secondary mb-1">Email</label>
                <input id="usrEmail" type="email" required placeholder="hendra@cvdarul.co.id" class="form-control rounded-3" />
              </div>
              <div class="col-12 col-sm-6">
                <label for="usrHp" class="form-label small fw-medium text-secondary mb-1">No. HP</label>
                <input id="usrHp" type="text" required placeholder="0812-xxxx-xxxx" class="form-control rounded-3" />
              </div>
            </div>
            <div class="row g-3">
              <div class="col-6">
                <label for="usrRole" class="form-label small fw-medium text-secondary mb-1">Peran Utama</label>
                <select id="usrRole" class="form-select rounded-3" onchange="document.getElementById('usrSubRoleWrap').classList.toggle('d-none', this.value !== 'admin')">
                  <option value="admin">Admin</option>
                  <option value="kru">Kru</option>
                </select>
              </div>
              <div class="col-6" id="usrSubRoleWrap">
                <label for="usrSubRole" class="form-label small fw-medium text-secondary mb-1">Sub-Peran Admin</label>
                <select id="usrSubRole" class="form-select rounded-3">
                  <option value="manajer">Manajer</option>
                  <option value="keuangan">Keuangan</option>
                  <option value="gudang">Gudang</option>
                  <option value="super_admin">Super Admin</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="btn-g-outline" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn-g-primary">Buat Akun</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Modal Ubah Sub-Peran --}}
  <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content m3-modal-content shadow-lg">
        <div class="modal-header border-bottom">
          <h2 class="modal-title font-display fs-5 fw-semibold">Ubah Peran: <span id="editUsrName"></span></h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form onsubmit="SettingsPage.submitEditUser(event)">
          <div class="modal-body d-flex flex-column gap-3">
            <input type="hidden" id="editUsrId" />
            <div>
              <label for="editUsrSubRole" class="form-label small fw-medium text-secondary mb-1">Sub-Peran Admin</label>
              <select id="editUsrSubRole" class="form-select rounded-3">
                <option value="">Tidak ada (Kru)</option>
                <option value="super_admin">Super Admin</option>
                <option value="manajer">Manajer</option>
                <option value="keuangan">Keuangan</option>
                <option value="gudang">Gudang</option>
              </select>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="btn-g-outline" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn-g-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  window.SettingsPage = (function () {
    const subRoleLabels = {
      super_admin: 'Super Admin',
      manajer: 'Manajer',
      keuangan: 'Keuangan',
      gudang: 'Gudang',
    };

    function openEditUser(usr) {
      document.getElementById('editUsrId').value = usr.id;
      document.getElementById('editUsrName').textContent = usr.nama;
      const row = document.querySelector('[data-user-row="' + usr.id + '"]');
      document.getElementById('editUsrSubRole').value = row ? (row.getAttribute('data-subrole') || '') : (usr.sub_role || '');
      bootstrap.Modal.getOrCreateInstance(document.getElementById('editUserModal')).show();
    }

    function submitEditUser(event) {
      event.preventDefault();
      const id = document.getElementById('editUsrId').value;
      const sub = document.getElementById('editUsrSubRole').value;
      const row = document.querySelector('[data-user-row="' + id + '"]');
      if (row) {
        row.setAttribute('data-subrole', sub);
        row.querySelector('[data-user-subrole]').textContent = subRoleLabels[sub] || '—';
      }
      bootstrap.Modal.getOrCreateInstance(document.getElementById('editUserModal')).hide();
      AdminPortal.showSnackbar('Sub-peran akun #' + id + ' berhasil diperbarui (pratinjau UI).');
    }

    function toggleActive(id, btnEl) {
      const row = document.querySelector('[data-user-row="' + id + '"]');
      if (!row) return;
      const isAktif = row.getAttribute('data-aktif') === '1';
      const next = !isAktif;
      row.setAttribute('data-aktif', next ? '1' : '0');
      const badge = row.querySelector('[data-user-status]');
      badge.className = 'g-badge ' + (next ? 'g-badge-green' : 'g-badge-red');
      badge.textContent = next ? 'Aktif' : 'Nonaktif';
      btnEl.textContent = next ? 'Nonaktifkan' : 'Aktifkan';
      btnEl.style.color = next ? 'var(--g-red-text)' : 'var(--g-green-text)';
      AdminPortal.showSnackbar('Status akun #' + id + ' diubah menjadi ' + (next ? 'Aktif' : 'Nonaktif') + '.');
    }

    function submitNewUser(event) {
      event.preventDefault();
      const nama = document.getElementById('usrNama').value.trim();
      bootstrap.Modal.getOrCreateInstance(document.getElementById('addUserModal')).hide();
      event.target.reset();
      AdminPortal.showSnackbar('Akun baru untuk "' + nama + '" berhasil dibuat (pratinjau UI).');
    }

    return { openEditUser, submitEditUser, toggleActive, submitNewUser };
  })();
</script>
@endpush
