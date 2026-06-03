/**
 * SIMBADA — Core JavaScript
 * Sidebar, Dark Mode, DataTables, AJAX, SweetAlert helpers
 * @version 1.0.0
 */

'use strict';

/* ── CSRF Token global ────────────────────────────────────────── */
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

/* ── Sidebar Toggle ───────────────────────────────────────────── */
const sbSidebar = document.getElementById('sbSidebar');
const sbMain    = document.getElementById('sbMain');
const overlay   = document.getElementById('sbOverlay');

function isMobile() { return window.innerWidth < 992; }

function toggleSidebar() {
  if (isMobile()) {
    sbSidebar.classList.toggle('mobile-open');
    overlay?.classList.toggle('active');
  } else {
    sbSidebar.classList.toggle('collapsed');
    sbMain?.classList.toggle('expanded');
    localStorage.setItem('sb_collapsed', sbSidebar.classList.contains('collapsed') ? '1' : '0');
  }
}

function closeMobileSidebar() {
  sbSidebar?.classList.remove('mobile-open');
  overlay?.classList.remove('active');
}

document.getElementById('sidebarToggle')?.addEventListener('click', toggleSidebar);

// Restore sidebar state pada desktop
if (!isMobile() && localStorage.getItem('sb_collapsed') === '1') {
  sbSidebar?.classList.add('collapsed');
  sbMain?.classList.add('expanded');
}

// ── Submenu Toggle ────────────────────────────────────────────
document.querySelectorAll('[data-toggle="submenu"]').forEach(trigger => {
  trigger.addEventListener('click', function (e) {
    e.preventDefault();
    const targetId  = this.dataset.target;
    const submenu   = document.getElementById(targetId);
    if (!submenu) return;

    const isOpen = submenu.classList.contains('open');

    // Tutup semua submenu lain
    document.querySelectorAll('.sb-submenu.open').forEach(sm => {
      if (sm.id !== targetId) {
        sm.classList.remove('open');
        sm.previousElementSibling?.classList.remove('open');
      }
    });

    submenu.classList.toggle('open', !isOpen);
    this.classList.toggle('open', !isOpen);
  });
});

/* ── Dark Mode ────────────────────────────────────────────────── */
const darkBtn  = document.getElementById('darkModeToggle');
const darkIcon = document.getElementById('darkModeIcon');
const htmlEl   = document.documentElement;

function applyTheme(mode) {
  htmlEl.setAttribute('data-bs-theme', mode);
  if (darkIcon) {
    darkIcon.className = mode === 'dark' ? 'fas fa-sun fa-sm' : 'fas fa-moon fa-sm';
  }
  localStorage.setItem('sb_theme', mode);
  // Kirim ke server untuk disimpan di session
  fetch(BASE_URL + 'settings/toggle-dark-mode', {
    method: 'POST',
    headers: { 'X-CSRF-Token': CSRF_TOKEN, 'Content-Type': 'application/json' },
    body: JSON.stringify({ mode })
  }).catch(() => {});
}

// Restore theme
const savedTheme = localStorage.getItem('sb_theme') || htmlEl.getAttribute('data-bs-theme') || 'light';
applyTheme(savedTheme);

darkBtn?.addEventListener('click', () => {
  const current = htmlEl.getAttribute('data-bs-theme');
  applyTheme(current === 'dark' ? 'light' : 'dark');
});

/* ── DataTables Default Config ────────────────────────────────── */
if (typeof $.fn !== 'undefined' && typeof $.fn.DataTable !== 'undefined') {
  $.extend(true, $.fn.dataTable.defaults, {
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json',
    },
    responsive: true,
    pageLength: 25,
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
    dom: "<'row align-items-center mb-3'<'col-sm-4'l><'col-sm-4 text-center'B><'col-sm-4 d-flex justify-content-end'f>>" +
         "<'row'<'col-12'tr>>" +
         "<'row align-items-center mt-3'<'col-sm-5'i><'col-sm-7 d-flex justify-content-end'p>>",
    buttons: [
      {
        extend: 'excelHtml5', text: '<i class="fas fa-file-excel me-1"></i>Excel',
        className: 'btn btn-sm', titleAttr: 'Export Excel',
        exportOptions: { columns: ':not(.no-export)' }
      },
      {
        extend: 'pdfHtml5', text: '<i class="fas fa-file-pdf me-1"></i>PDF',
        className: 'btn btn-sm', titleAttr: 'Export PDF',
        exportOptions: { columns: ':not(.no-export)' }
      },
      {
        extend: 'print', text: '<i class="fas fa-print me-1"></i>Print',
        className: 'btn btn-sm', titleAttr: 'Cetak',
        exportOptions: { columns: ':not(.no-export)' }
      }
    ],
    order: [[0, 'desc']],
    stateSave: true,
    processing: true,
  });
}

/* ── Select2 Default Init ─────────────────────────────────────── */
function initSelect2(selector = '.select2') {
  $(selector).select2({
    theme: 'bootstrap-5',
    width: '100%',
    placeholder: function() { return $(this).data('placeholder') || 'Pilih...'; },
    allowClear: true,
    language: 'id',
  });
}

document.addEventListener('DOMContentLoaded', () => {
  if (typeof $.fn !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
    initSelect2();
  }
});

/* ── SweetAlert2 Helpers ──────────────────────────────────────── */
const Swal2 = typeof Swal !== 'undefined' ? Swal : null;

/**
 * Tampilkan dialog konfirmasi hapus
 * @param {string}   message   Pesan konfirmasi
 * @param {Function} onConfirm Callback jika dikonfirmasi
 */
function confirmDelete(message = 'Data yang dihapus tidak dapat dikembalikan.', onConfirm) {
  if (!Swal2) { if (confirm(message) && onConfirm) onConfirm(); return; }

  Swal2.fire({
    title: 'Hapus Data?',
    text: message,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#B91C1C',
    cancelButtonColor: '#6B7280',
    confirmButtonText: '<i class="fas fa-trash me-1"></i>Ya, Hapus',
    cancelButtonText: 'Batal',
    customClass: { popup: 'swal-rounded', confirmButton: 'btn btn-sm', cancelButton: 'btn btn-sm' }
  }).then(result => {
    if (result.isConfirmed && onConfirm) onConfirm();
  });
}

/**
 * Tampilkan konfirmasi aksi umum
 */
function confirmAction(title, text, icon, onConfirm, confirmText = 'Ya, Lanjutkan') {
  if (!Swal2) { if (confirm(text) && onConfirm) onConfirm(); return; }

  Swal2.fire({
    title, text, icon,
    showCancelButton: true,
    confirmButtonColor: '#0A2463',
    cancelButtonColor: '#6B7280',
    confirmButtonText: confirmText,
    cancelButtonText: 'Batal',
  }).then(result => {
    if (result.isConfirmed && onConfirm) onConfirm();
  });
}

/**
 * Toast notifikasi cepat
 */
function showToast(message, type = 'success') {
  if (!Swal2) { alert(message); return; }

  const iconMap  = { success: '✓', error: '✗', warning: '⚠', info: 'ℹ' };
  const colorMap = { success: '#15803D', error: '#DC2626', warning: '#D97706', info: '#0369A1' };

  Swal2.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
  }).fire({ icon: type, title: message });
}

/* ── AJAX Helper ──────────────────────────────────────────────── */
/**
 * Fetch wrapper dengan CSRF dan error handling
 */
async function sbFetch(url, options = {}) {
  const defaults = {
    method: 'GET',
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-Token': CSRF_TOKEN,
    },
  };

  if (options.body && typeof options.body === 'object' && !(options.body instanceof FormData)) {
    options.body = JSON.stringify(options.body);
    defaults.headers['Content-Type'] = 'application/json';
  }

  const config = Object.assign({}, defaults, options, {
    headers: Object.assign({}, defaults.headers, options.headers ?? {})
  });

  try {
    const res  = await fetch(url, config);
    const data = await res.json();

    if (!res.ok) {
      throw new Error(data.message || `HTTP Error ${res.status}`);
    }
    return data;
  } catch (err) {
    console.error('[SIMBADA Fetch]', err);
    throw err;
  }
}

/**
 * Submit form via AJAX dan tampilkan hasil
 */
function ajaxSubmitForm(formEl, onSuccess) {
  if (typeof formEl === 'string') formEl = document.querySelector(formEl);
  if (!formEl) return;

  const formData = new FormData(formEl);
  const btn      = formEl.querySelector('[type="submit"]');
  const btnText  = btn?.innerHTML;

  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<span class="sb-spinner me-2" style="width:14px;height:14px;border-width:2px;border-color:rgba(255,255,255,.4);border-top-color:#fff;"></span>Menyimpan...';
  }

  sbFetch(formEl.action || window.location.href, { method: 'POST', body: formData })
    .then(data => {
      if (data.success) {
        showToast(data.message, 'success');
        if (onSuccess) onSuccess(data);
      } else {
        showToast(data.message || 'Terjadi kesalahan.', 'error');
        if (data.errors) showFormErrors(formEl, data.errors);
      }
    })
    .catch(err => showToast(err.message || 'Gagal terhubung ke server.', 'error'))
    .finally(() => {
      if (btn) { btn.disabled = false; btn.innerHTML = btnText; }
    });
}

/**
 * Tampilkan error validasi pada field form
 */
function showFormErrors(formEl, errors) {
  // Reset semua error
  formEl.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
  formEl.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

  Object.entries(errors).forEach(([field, messages]) => {
    const input = formEl.querySelector(`[name="${field}"]`);
    if (!input) return;
    input.classList.add('is-invalid');
    const fb = document.createElement('div');
    fb.className = 'invalid-feedback';
    fb.textContent = Array.isArray(messages) ? messages[0] : messages;
    input.parentNode.appendChild(fb);
  });
}

/* ── Konfirmasi Hapus dengan Form POST ────────────────────────── */
/**
 * Delete record dengan CSRF dan SweetAlert
 * @param {string} url    URL delete endpoint
 * @param {string} name   Nama data yang dihapus (untuk pesan)
 * @param {Function} done Callback setelah berhasil
 */
function deleteRecord(url, name = 'data ini', done) {
  confirmDelete(`Anda akan menghapus "${name}". Tindakan ini tidak dapat dibatalkan.`, async () => {
    try {
      const data = await sbFetch(url, { method: 'POST', body: { _method: 'DELETE' } });
      if (data.success) {
        showToast(data.message, 'success');
        if (done) done(data);
      } else {
        showToast(data.message, 'error');
      }
    } catch (err) {
      showToast('Gagal menghapus data: ' + err.message, 'error');
    }
  });
}

/* ── Format Angka ─────────────────────────────────────────────── */
function formatRupiah(amount) {
  return 'Rp ' + Number(amount).toLocaleString('id-ID');
}

function formatNumber(n) {
  return Number(n).toLocaleString('id-ID');
}

/* ── Image Preview ────────────────────────────────────────────── */
function initImagePreview(inputSelector = '[data-preview]') {
  document.querySelectorAll(inputSelector).forEach(input => {
    input.addEventListener('change', function () {
      const targetId = this.dataset.preview;
      const preview  = document.getElementById(targetId);
      if (!preview || !this.files[0]) return;

      const reader = new FileReader();
      reader.onload = e => {
        if (preview.tagName === 'IMG') preview.src = e.target.result;
        else preview.style.backgroundImage = `url(${e.target.result})`;
      };
      reader.readAsDataURL(this.files[0]);
    });
  });
}

/* ── Auto-dismiss Alert ───────────────────────────────────────── */
setTimeout(() => {
  document.querySelectorAll('.alert-dismissible').forEach(el => {
    const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
    bsAlert?.close();
  });
}, 5000);

/* ── Tooltip & Popover Bootstrap ─────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new bootstrap.Tooltip(el, { trigger: 'hover' });
  });
  document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
    new bootstrap.Popover(el);
  });
  initImagePreview();
});

/* ── BASE_URL Global (harus di-set oleh PHP via meta tag) ──────── */
const BASE_URL = document.querySelector('meta[name="base-url"]')?.content
  ?? window.location.origin + '/simbada/';
