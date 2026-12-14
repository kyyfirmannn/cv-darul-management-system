/* ============================================================================
   CV Darul Admin Portal — Lightweight UI Helpers (Bootstrap 5 + Vanilla JS)
   ============================================================================ */

window.AdminPortal = (function () {
  function showSnackbar(message, icon = 'check_circle') {
    const toastEl = document.getElementById('adminSnackbar');
    const textEl = document.getElementById('adminSnackbarText');
    const iconEl = document.getElementById('adminSnackbarIcon');
    if (!toastEl || !textEl || typeof bootstrap === 'undefined') return;

    textEl.textContent = message;
    if (iconEl) iconEl.textContent = icon;

    const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3800 });
    toast.show();
  }

  function handleDemoApproval(buttonEl, orderId, action) {
    const card = buttonEl.closest('[data-queue-order]');
    if (!card) return;

    const actionsWrap = card.querySelector('[data-queue-actions]');
    const statusSlot = card.querySelector('[data-queue-status]');

    if (action === 'approve') {
      if (statusSlot) {
        statusSlot.innerHTML = '<span class="g-badge g-badge-blue">Dikonfirmasi (Pratinjau)</span>';
      }
      if (actionsWrap) {
        actionsWrap.innerHTML = '<span class="text-xs fw-semibold" style="color:#137333;">Stok dikunci &amp; siap invoice</span>';
      }
      showSnackbar('Pesanan #' + orderId + ' disetujui & stok dikunci (simulasi UI).', 'check_circle');
    } else {
      if (statusSlot) {
        statusSlot.innerHTML = '<span class="g-badge g-badge-red">Ditolak (Pratinjau)</span>';
      }
      if (actionsWrap) {
        actionsWrap.innerHTML = '<span class="text-xs fw-semibold" style="color:#B3261E;">Ditolak pada review</span>';
      }
      showSnackbar('Pesanan #' + orderId + ' ditolak (simulasi UI).', 'cancel');
    }
  }

  function handleDemoQuickOrder(event) {
    event.preventDefault();
    const form = event.target;
    const wo = form.querySelector('#qo-wo')?.value?.trim() || 'Mitra WO';
    const modalEl = document.getElementById('quickOrderModal');
    if (modalEl && typeof bootstrap !== 'undefined') {
      bootstrap.Modal.getOrCreateInstance(modalEl).hide();
    }
    form.reset();
    showSnackbar('Pesanan baru untuk "' + wo + '" dicatat pada pratinjau UI!', 'add_task');
  }

  function markNotificationsRead() {
    document.querySelectorAll('.topbar-notif-badge').forEach((el) => el.remove());
    showSnackbar('Semua notifikasi ditandai sudah dibaca (simulasi UI).', 'done_all');
  }

  function filterDashboardQueue(query) {
    const q = (query || '').trim().toLowerCase();
    const items = document.querySelectorAll('[data-queue-order]');
    if (!items.length) return;

    let visibleCount = 0;
    items.forEach((el) => {
      const haystack = (el.getAttribute('data-search') || '').toLowerCase();
      const matched = !q || haystack.includes(q);
      el.classList.toggle('d-none', !matched);
      if (matched) visibleCount++;
    });

    const emptyNotice = document.getElementById('dashboardQueueEmptySearch');
    if (emptyNotice) {
      emptyNotice.classList.toggle('d-none', visibleCount > 0);
    }
  }

  function init() {
    const globalSearch = document.getElementById('adminGlobalSearch');
    if (globalSearch) {
      globalSearch.addEventListener('input', function () {
        filterDashboardQueue(this.value);
      });
    }

    const mobileSearch = document.getElementById('adminMobileSearch');
    if (mobileSearch) {
      mobileSearch.addEventListener('input', function () {
        filterDashboardQueue(this.value);
      });
    }
  }

  document.addEventListener('DOMContentLoaded', init);

  return {
    showSnackbar,
    handleDemoApproval,
    handleDemoQuickOrder,
    markNotificationsRead,
  };
})();
