<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>

<div class="d-flex">
<?php partial('sidebar'); ?>
<div class="sb-main" id="sbMain">
<?php partial('topbar'); ?>

<main class="sb-content">

  <div class="sb-page-header fade-in-up">
    <div>
      <h1 class="sb-page-title">Kategori Barang</h1>
      <p class="sb-page-subtitle">Kelola kategori dan sub-kategori barang sesuai Permendagri 108/2016.</p>
    </div>
    <button class="btn btn-sm btn-sb-primary" style="padding:7px 16px;font-size:12.5px;"
            onclick="openModal()">
      <i class="fas fa-plus me-1"></i>Tambah Kategori
    </button>
  </div>

  <!-- Ringkasan -->
  <div class="row g-3 mb-4 fade-in-up">
    <?php
    $totalKat    = count($categories);
    $indukKat    = count(array_filter($categories, fn($c) => $c['parent_nama'] === null));
    $subKat      = $totalKat - $indukKat;
    $totalAsetKat= array_sum(array_column($categories, 'jumlah_aset'));
    ?>
    <?php foreach ([
      ['Induk Kategori', $indukKat,   'fas fa-sitemap',  '#0A2463', '#EEF2F7'],
      ['Sub Kategori',   $subKat,     'fas fa-tags',     '#1E5FA8', '#E0F2FE'],
      ['Total Kategori', $totalKat,   'fas fa-list',     '#0E8A7C', '#DCFCE7'],
      ['Aset Terkait',   $totalAsetKat,'fas fa-boxes',   '#B45309', '#FEF3C7'],
    ] as [$lbl, $val, $ico, $c, $bg]): ?>
    <div class="col-6 col-md-3">
      <div class="sb-card" style="padding:16px 20px;">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:10px;background:<?= $bg ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="<?= $ico ?>" style="color:<?= $c ?>;font-size:16px;"></i>
          </div>
          <div>
            <div style="font-size:22px;font-weight:800;color:<?= $c ?>;line-height:1;"><?= $val ?></div>
            <div style="font-size:12px;color:#64748B;"><?= $lbl ?></div>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Tabel Kategori -->
  <div class="sb-card fade-in-up stagger-1">
    <div class="sb-card-header">
      <h3 class="sb-card-title">
        <span class="icon" style="background:#EEF2F7;color:#0A2463;"><i class="fas fa-list fa-xs"></i></span>
        Daftar Kategori
      </h3>
    </div>
    <div class="sb-card-body p-0">
      <table class="table table-hover mb-0" id="tblKategori">
        <thead>
          <tr>
            <th style="padding:12px 20px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Kode</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Nama Kategori</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Induk</th>
            <th class="text-center" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Sub</th>
            <th class="text-center" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Aset</th>
            <th class="text-center" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Status</th>
            <th class="text-center no-export" style="padding:12px 14px;border-bottom:1.5px solid #E2E8F0;width:100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $cat): ?>
          <tr data-id="<?= $cat['id'] ?>">
            <td style="padding:12px 20px;vertical-align:middle;">
              <code style="font-size:12px;background:#F8FAFC;padding:3px 8px;border-radius:5px;border:1px solid #E2E8F0;color:#0A2463;">
                <?= e($cat['kode_kategori']) ?>
              </code>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:32px;height:32px;border-radius:8px;background:<?= e($cat['warna']) ?>1A;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <i class="<?= e($cat['icon']) ?>" style="color:<?= e($cat['warna']) ?>;font-size:13px;"></i>
                </div>
                <div>
                  <div style="font-weight:600;color:#1E293B;font-size:13.5px;">
                    <?= $cat['parent_id'] ? '&nbsp;&nbsp;&nbsp;↳ ' : '' ?><?= e($cat['nama_kategori']) ?>
                  </div>
                </div>
              </div>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;color:#64748B;">
              <?= $cat['parent_nama'] ? e($cat['parent_nama']) : '<span style="color:#CBD5E1;">—</span>' ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <?php if ($cat['jumlah_sub'] > 0): ?>
                <span style="background:#E0F2FE;color:#0369A1;font-size:12px;font-weight:700;padding:2px 10px;border-radius:20px;">
                  <?= $cat['jumlah_sub'] ?>
                </span>
              <?php else: ?>
                <span style="color:#CBD5E1;font-size:12px;">—</span>
              <?php endif; ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <?php if ($cat['jumlah_aset'] > 0): ?>
                <a href="<?= BASE_URL ?>assets?category_id=<?= $cat['id'] ?>"
                   style="background:#DCFCE7;color:#15803D;font-size:12px;font-weight:700;padding:2px 10px;border-radius:20px;text-decoration:none;">
                  <?= $cat['jumlah_aset'] ?>
                </a>
              <?php else: ?>
                <span style="color:#CBD5E1;font-size:12px;">0</span>
              <?php endif; ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <button onclick="toggleStatus(<?= $cat['id'] ?>, this)"
                      data-active="<?= $cat['is_active'] ?>"
                      style="border:none;background:none;cursor:pointer;padding:0;">
                <?php if ($cat['is_active']): ?>
                  <span class="badge bg-success">Aktif</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Nonaktif</span>
                <?php endif; ?>
              </button>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <div style="display:flex;gap:4px;justify-content:center;">
                <button onclick="openModal(<?= htmlspecialchars(json_encode($cat), ENT_QUOTES) ?>)"
                        style="width:28px;height:28px;border-radius:6px;background:#FEF3C7;border:none;cursor:pointer;color:#B45309;display:inline-flex;align-items:center;justify-content:center;"
                        title="Edit">
                  <i class="fas fa-edit" style="font-size:11px;"></i>
                </button>
                <button onclick="hapusKategori(<?= $cat['id'] ?>, '<?= e(addslashes($cat['nama_kategori'])) ?>')"
                        style="width:28px;height:28px;border-radius:6px;background:#FEF2F2;border:none;cursor:pointer;color:#B91C1C;display:inline-flex;align-items:center;justify-content:center;"
                        title="Hapus">
                  <i class="fas fa-trash" style="font-size:11px;"></i>
                </button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>

<!-- ── Modal Form Kategori ────────────────────────────────────── -->
<div class="modal fade" id="modalKategori" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;border:none;">
      <div class="modal-header" style="border-bottom:1px solid #F1F5F9;padding:18px 24px;">
        <h5 class="modal-title" id="modalTitle" style="font-size:15px;font-weight:700;color:#0A2463;">
          Tambah Kategori
        </h5>
        <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="padding:22px 24px;">
        <form id="formKategori" novalidate>
          <input type="hidden" id="catId" name="id" value="">
          <?= csrfField() ?>

          <div class="row g-3">
            <div class="col-5">
              <label class="form-label required-mark">Kode Kategori</label>
              <input type="text" id="catKode" name="kode_kategori" class="form-control font-mono text-uppercase"
                placeholder="1.3.02.05" required maxlength="20">
            </div>
            <div class="col-7">
              <label class="form-label required-mark">Nama Kategori</label>
              <input type="text" id="catNama" name="nama_kategori" class="form-control"
                placeholder="Nama kategori" required>
            </div>
            <div class="col-12">
              <label class="form-label">Kategori Induk</label>
              <select id="catParent" name="parent_id" class="form-select select2-modal"
                      data-placeholder="Pilih induk (kosongkan jika ini induk)...">
                <option value="">— Kategori Induk (tidak ada) —</option>
                <?php foreach ($categories as $c): ?>
                  <?php if ($c['parent_id'] === null): ?>
                  <option value="<?= $c['id'] ?>"><?= e($c['kode_kategori']) ?> — <?= e($c['nama_kategori']) ?></option>
                  <?php endif; ?>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-7">
              <label class="form-label">Icon (Font Awesome class)</label>
              <div class="input-group">
                <span class="input-group-text" id="iconPreview" style="background:#F8FAFC;min-width:42px;justify-content:center;">
                  <i class="fas fa-box"></i>
                </span>
                <input type="text" id="catIcon" name="icon" class="form-control"
                  placeholder="fas fa-box" value="fas fa-box">
              </div>
            </div>
            <div class="col-5">
              <label class="form-label">Warna</label>
              <div class="input-group">
                <input type="color" id="catWarna" name="warna" class="form-control form-control-color"
                  style="width:44px;padding:2px 4px;" value="#3B82F6">
                <input type="text" id="catWarnaText" class="form-control font-mono"
                  placeholder="#3B82F6" style="font-size:12px;">
              </div>
            </div>
            <div class="col-6">
              <label class="form-label">Urutan Tampil</label>
              <input type="number" id="catUrutan" name="urutan" class="form-control" value="0" min="0">
            </div>
            <div class="col-6 d-flex align-items-end">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="catActive" name="is_active" value="1" checked>
                <label class="form-check-label" for="catActive" style="font-size:13px;">Aktifkan</label>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F1F5F9;padding:14px 24px;gap:8px;">
        <button type="button" class="btn btn-sm" data-bs-dismiss="modal"
                style="border:1px solid #E2E8F0;color:#475569;padding:8px 18px;border-radius:8px;font-size:13px;">
          Batal
        </button>
        <button type="button" id="btnSimpanKat" class="btn btn-sm btn-sb-primary"
                style="padding:8px 22px;border-radius:8px;font-size:13px;"
                onclick="simpanKategori()">
          <i class="fas fa-save me-1"></i>Simpan
        </button>
      </div>
    </div>
  </div>
</div>

<script>
const modalEl = new bootstrap.Modal(document.getElementById('modalKategori'));

// Sinkron color picker ↔ input text
document.getElementById('catWarna').addEventListener('input', function() {
  document.getElementById('catWarnaText').value = this.value;
  document.getElementById('iconPreview').style.color = this.value;
});
document.getElementById('catWarnaText').addEventListener('input', function() {
  const v = this.value;
  if (/^#[0-9A-Fa-f]{6}$/.test(v)) {
    document.getElementById('catWarna').value = v;
    document.getElementById('iconPreview').style.color = v;
  }
});
document.getElementById('catIcon').addEventListener('input', function() {
  const preview = document.getElementById('iconPreview');
  preview.innerHTML = `<i class="${this.value}"></i>`;
  preview.querySelector('i').style.color = document.getElementById('catWarna').value;
});

function resetForm() {
  document.getElementById('catId').value        = '';
  document.getElementById('catKode').value      = '';
  document.getElementById('catNama').value      = '';
  document.getElementById('catParent').value    = '';
  document.getElementById('catIcon').value      = 'fas fa-box';
  document.getElementById('catWarna').value     = '#3B82F6';
  document.getElementById('catWarnaText').value = '#3B82F6';
  document.getElementById('catUrutan').value    = '0';
  document.getElementById('catActive').checked  = true;
  document.getElementById('iconPreview').innerHTML = '<i class="fas fa-box"></i>';
  if (typeof $ !== 'undefined') $('.select2-modal').val('').trigger('change');
}

function openModal(data = null) {
  resetForm();
  document.getElementById('modalTitle').textContent = data ? 'Edit Kategori' : 'Tambah Kategori Baru';

  if (data) {
    document.getElementById('catId').value        = data.id;
    document.getElementById('catKode').value      = data.kode_kategori;
    document.getElementById('catNama').value      = data.nama_kategori;
    document.getElementById('catIcon').value      = data.icon || 'fas fa-box';
    document.getElementById('catWarna').value     = data.warna || '#3B82F6';
    document.getElementById('catWarnaText').value = data.warna || '#3B82F6';
    document.getElementById('catUrutan').value    = data.urutan || 0;
    document.getElementById('catActive').checked  = data.is_active == 1;
    document.getElementById('iconPreview').innerHTML = `<i class="${data.icon || 'fas fa-box'}" style="color:${data.warna}"></i>`;
    if (data.parent_id && typeof $ !== 'undefined') {
      $('#catParent').val(data.parent_id).trigger('change');
    }
  }
  modalEl.show();

  // Init Select2 dalam modal
  if (typeof $ !== 'undefined') {
    $('.select2-modal').select2({
      theme: 'bootstrap-5', dropdownParent: $('#modalKategori'), allowClear: true,
      placeholder: 'Pilih induk (kosongkan jika ini induk)...'
    });
  }
}

async function simpanKategori() {
  const btn = document.getElementById('btnSimpanKat');
  const form = document.getElementById('formKategori');
  const fd   = new FormData(form);

  btn.disabled = true;
  btn.innerHTML = '<span class="sb-spinner" style="width:13px;height:13px;border-width:2px;"></span> Menyimpan...';

  try {
    const data = await sbFetch('<?= BASE_URL ?>categories/save', { method: 'POST', body: fd });
    if (data.success) {
      showToast(data.message, 'success');
      modalEl.hide();
      setTimeout(() => location.reload(), 800);
    } else {
      showToast(data.message, 'error');
    }
  } catch(e) {
    showToast('Gagal: ' + e.message, 'error');
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-save me-1"></i>Simpan';
  }
}

async function hapusKategori(id, nama) {
  confirmDelete(`Kategori "${nama}" akan dihapus. Pastikan tidak ada aset yang menggunakan kategori ini.`, async () => {
    try {
      const data = await sbFetch(`<?= BASE_URL ?>categories/delete/${id}`, {
        method: 'POST',
        body: new URLSearchParams({ _csrf_token: '<?= csrfToken() ?>' })
      });
      if (data.success) { showToast(data.message, 'success'); setTimeout(() => location.reload(), 800); }
      else showToast(data.message, 'error');
    } catch(e) { showToast('Gagal: ' + e.message, 'error'); }
  });
}

async function toggleStatus(id, btn) {
  try {
    const data = await sbFetch(`<?= BASE_URL ?>categories/toggle-status/${id}`, {
      method: 'POST',
      body: new URLSearchParams({ _csrf_token: '<?= csrfToken() ?>' })
    });
    if (data.success) {
      btn.innerHTML = data.data.is_active
        ? '<span class="badge bg-success">Aktif</span>'
        : '<span class="badge bg-secondary">Nonaktif</span>';
      btn.dataset.active = data.data.is_active;
      showToast('Status berhasil diubah.', 'success');
    }
  } catch(e) { showToast('Gagal mengubah status.', 'error'); }
}

// DataTables
$(document).ready(function() {
  $('#tblKategori').DataTable({
    order: [[0, 'asc']],
    pageLength: 50,
    dom: "<'d-flex justify-content-between align-items-center mb-3'<'d-flex'B><f>>" +
         "<'row'<'col-12'tr>>" +
         "<'d-flex justify-content-between mt-3'<i><p>>",
    buttons: [
      { extend:'excelHtml5', text:'<i class="fas fa-file-excel me-1"></i>Excel', className:'btn btn-sm' },
      { extend:'print',      text:'<i class="fas fa-print me-1"></i>Print',     className:'btn btn-sm' },
    ]
  });
});
</script>

<?php partial('footer'); ?>
