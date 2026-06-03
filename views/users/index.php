<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>

<div class="d-flex">
<?php partial('sidebar'); ?>
<div class="sb-main" id="sbMain">
<?php partial('topbar'); ?>

<main class="sb-content">

  <div class="sb-page-header fade-in-up">
    <div>
      <h1 class="sb-page-title">Manajemen Pengguna</h1>
      <p class="sb-page-subtitle">Kelola akun pengguna, role, dan hak akses sistem.</p>
    </div>
    <button class="btn btn-sm btn-sb-primary" style="padding:7px 16px;font-size:12.5px;"
            onclick="openUserModal()">
      <i class="fas fa-user-plus me-1"></i>Tambah Pengguna
    </button>
  </div>

  <!-- Ringkasan per Role -->
  <div class="row g-3 mb-4 fade-in-up">
    <?php
    $roleCounts = [];
    foreach ($users as $u) {
      $roleCounts[$u['role_name']] = ($roleCounts[$u['role_name']] ?? 0) + 1;
    }
    $activeCount   = count(array_filter($users, fn($u) => $u['is_active']));
    $inactiveCount = count($users) - $activeCount;
    $roleColors    = ['#0A2463','#1E5FA8','#0E8A7C','#B45309','#7C3AED','#475569'];
    $i = 0;
    ?>
    <div class="col-6 col-md-2">
      <div class="sb-card" style="padding:14px 18px;border-top:3px solid #15803D;">
        <div style="font-size:26px;font-weight:800;color:#15803D;"><?= $activeCount ?></div>
        <div style="font-size:11.5px;color:#64748B;">Pengguna Aktif</div>
      </div>
    </div>
    <div class="col-6 col-md-2">
      <div class="sb-card" style="padding:14px 18px;border-top:3px solid #94A3B8;">
        <div style="font-size:26px;font-weight:800;color:#94A3B8;"><?= $inactiveCount ?></div>
        <div style="font-size:11.5px;color:#64748B;">Nonaktif</div>
      </div>
    </div>
    <?php foreach ($roleCounts as $roleName => $cnt): ?>
    <div class="col-6 col-md-2">
      <div class="sb-card" style="padding:14px 18px;border-top:3px solid <?= $roleColors[$i % count($roleColors)] ?>;">
        <div style="font-size:26px;font-weight:800;color:<?= $roleColors[$i % count($roleColors)] ?>;"><?= $cnt ?></div>
        <div style="font-size:11px;color:#64748B;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($roleName) ?></div>
      </div>
    </div>
    <?php $i++; endforeach; ?>
  </div>

  <!-- Tabel Pengguna -->
  <div class="sb-card fade-in-up stagger-1">
    <div class="sb-card-body p-0">
      <table class="table table-hover mb-0" id="tblUsers">
        <thead>
          <tr>
            <th style="padding:12px 20px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Pengguna</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">NIP / Jabatan</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Role</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">OPD</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Login Terakhir</th>
            <th class="text-center" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Status</th>
            <th class="text-center no-export" style="padding:12px 14px;border-bottom:1.5px solid #E2E8F0;width:110px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <?php
          $roleColors2 = ['super-admin'=>'#0A2463','admin-opd'=>'#1E5FA8','operator-barang'=>'#0E8A7C',
                          'auditor'=>'#B45309','pimpinan'=>'#7C3AED','pegawai'=>'#475569'];
          $roleColor = $roleColors2[$u['role_slug']] ?? '#64748B';
          $isMe = ($u['id'] == currentUser()['id']);
          ?>
          <tr>
            <td style="padding:12px 20px;vertical-align:middle;">
              <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:36px;height:36px;border-radius:50%;background:<?= $roleColor ?>1A;border:2px solid <?= $roleColor ?>30;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:<?= $roleColor ?>;flex-shrink:0;">
                  <?= strtoupper(mb_substr($u['nama'], 0, 1)) ?>
                </div>
                <div>
                  <div style="font-weight:600;color:#1E293B;font-size:13.5px;">
                    <?= e($u['nama']) ?>
                    <?php if ($isMe): ?>
                    <span style="font-size:10px;background:#DCFCE7;color:#15803D;padding:1px 7px;border-radius:10px;font-weight:700;margin-left:4px;">Anda</span>
                    <?php endif; ?>
                  </div>
                  <div style="font-size:11.5px;color:#94A3B8;font-family:'DM Mono',monospace;">
                    @<?= e($u['username']) ?> &middot; <?= e($u['email']) ?>
                  </div>
                </div>
              </div>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <div style="font-size:12.5px;font-family:'DM Mono',monospace;color:#475569;"><?= $u['nip'] ?: '—' ?></div>
              <div style="font-size:11.5px;color:#94A3B8;"><?= e($u['jabatan'] ?? '—') ?></div>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <span style="background:<?= $roleColor ?>15;color:<?= $roleColor ?>;font-size:12px;font-weight:700;padding:4px 10px;border-radius:6px;border:1px solid <?= $roleColor ?>25;">
                <?= e($u['role_name']) ?>
              </span>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;color:#64748B;">
              <?= $u['nama_opd'] ? e($u['opd_singkatan'] ?? $u['nama_opd']) : '<span style="color:#CBD5E1;">Semua OPD</span>' ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <?php if ($u['last_login']): ?>
                <div style="font-size:12px;color:#475569;"><?= formatTanggal(substr($u['last_login'],0,10)) ?></div>
                <div style="font-size:11px;color:#94A3B8;font-family:'DM Mono',monospace;"><?= $u['last_login_ip'] ?? '' ?></div>
              <?php else: ?>
                <span style="color:#CBD5E1;font-size:12px;">Belum pernah</span>
              <?php endif; ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <button onclick="toggleUserStatus(<?= $u['id'] ?>, this)"
                      style="border:none;background:none;cursor:pointer;<?= $isMe ? 'opacity:.5;cursor:not-allowed;' : '' ?>"
                      <?= $isMe ? 'disabled' : '' ?>>
                <?php if ($u['is_active']): ?>
                  <span class="badge bg-success">Aktif</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Nonaktif</span>
                <?php endif; ?>
              </button>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <div style="display:flex;gap:4px;justify-content:center;">
                <button onclick="openUserModal(<?= htmlspecialchars(json_encode($u), ENT_QUOTES) ?>)"
                        style="width:28px;height:28px;border-radius:6px;background:#FEF3C7;border:none;cursor:pointer;color:#B45309;display:inline-flex;align-items:center;justify-content:center;"
                        title="Edit">
                  <i class="fas fa-edit" style="font-size:11px;"></i>
                </button>
                <button onclick="openResetModal(<?= $u['id'] ?>, '<?= e(addslashes($u['nama'])) ?>')"
                        style="width:28px;height:28px;border-radius:6px;background:#E0F2FE;border:none;cursor:pointer;color:#0369A1;display:inline-flex;align-items:center;justify-content:center;"
                        title="Reset Password">
                  <i class="fas fa-key" style="font-size:11px;"></i>
                </button>
                <?php if (!$isMe): ?>
                <button onclick="hapusUser(<?= $u['id'] ?>, '<?= e(addslashes($u['nama'])) ?>')"
                        style="width:28px;height:28px;border-radius:6px;background:#FEF2F2;border:none;cursor:pointer;color:#B91C1C;display:inline-flex;align-items:center;justify-content:center;"
                        title="Hapus">
                  <i class="fas fa-trash" style="font-size:11px;"></i>
                </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>

<!-- Modal Form Pengguna -->
<div class="modal fade" id="modalUser" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;border:none;">
      <div class="modal-header" style="border-bottom:1px solid #F1F5F9;padding:18px 24px;">
        <h5 class="modal-title" id="userModalTitle" style="font-size:15px;font-weight:700;color:#0A2463;">Tambah Pengguna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="padding:22px 24px;">
        <form id="formUser" novalidate>
          <input type="hidden" id="userId" name="id">
          <?= csrfField() ?>
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label required-mark">Nama Lengkap</label>
              <input type="text" id="uNama" name="nama" class="form-control" required placeholder="Nama lengkap">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">NIP</label>
              <input type="text" id="uNip" name="nip" class="form-control font-mono" placeholder="18 digit NIP" maxlength="30">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label required-mark">Username</label>
              <input type="text" id="uUsername" name="username" class="form-control font-mono" required placeholder="username_unik" autocomplete="off">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label required-mark">Email</label>
              <input type="email" id="uEmail" name="email" class="form-control" required placeholder="email@instansi.go.id">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label" id="passLabel">Password <span style="color:#B91C1C;">*</span></label>
              <div class="input-group">
                <input type="password" id="uPassword" name="password" class="form-control"
                  placeholder="Min. 8 karakter" autocomplete="new-password">
                <button type="button" class="password-toggle" onclick="togglePass('uPassword')">
                  <i class="fas fa-eye" style="font-size:12px;"></i>
                </button>
              </div>
              <div style="font-size:11px;color:#94A3B8;margin-top:3px;" id="passHint">Kosongkan untuk tidak mengubah password</div>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">No. Handphone</label>
              <input type="text" id="uNoHp" name="no_hp" class="form-control" placeholder="08xx-xxxx-xxxx">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label required-mark">Role / Jabatan Sistem</label>
              <select id="uRole" name="role_id" class="form-select select2-modal" required data-placeholder="Pilih role...">
                <option value="">Pilih Role</option>
                <?php foreach ($roles as $r): ?>
                <option value="<?= $r['id'] ?>" data-level="<?= $r['level'] ?>"><?= e($r['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">OPD</label>
              <select id="uOpd" name="opd_id" class="form-select select2-modal" data-placeholder="Pilih OPD...">
                <option value="">Semua OPD (Super Admin)</option>
                <?php foreach ($opds as $o): ?>
                <option value="<?= $o['id'] ?>"><?= e($o['nama_opd']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Jabatan / Posisi</label>
              <input type="text" id="uJabatan" name="jabatan" class="form-control" placeholder="Contoh: Pengurus Barang">
            </div>
            <div class="col-12">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="uActive" name="is_active" value="1" checked>
                <label class="form-check-label" for="uActive" style="font-size:13px;">Akun Aktif</label>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F1F5F9;padding:14px 24px;gap:8px;">
        <button type="button" class="btn btn-sm" data-bs-dismiss="modal"
                style="border:1px solid #E2E8F0;color:#475569;padding:8px 18px;border-radius:8px;font-size:13px;">Batal</button>
        <button type="button" id="btnSimpanUser" class="btn btn-sm btn-sb-primary"
                style="padding:8px 22px;border-radius:8px;font-size:13px;"
                onclick="simpanUser()">
          <i class="fas fa-save me-1"></i>Simpan
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Reset Password -->
<div class="modal fade" id="modalReset" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
    <div class="modal-content" style="border-radius:16px;border:none;">
      <div class="modal-header" style="border-bottom:1px solid #F1F5F9;padding:18px 24px;">
        <h5 class="modal-title" style="font-size:15px;font-weight:700;color:#0A2463;">
          <i class="fas fa-key me-2" style="color:#0369A1;"></i>Reset Password
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="padding:22px 24px;">
        <input type="hidden" id="resetUserId">
        <p style="font-size:13px;color:#64748B;margin-bottom:16px;">
          Reset password untuk: <strong id="resetUserNama"></strong>
        </p>
        <label class="form-label">Password Baru</label>
        <div class="input-group">
          <input type="password" id="newPassword" class="form-control" placeholder="Min. 8 karakter">
          <button type="button" class="password-toggle" onclick="togglePass('newPassword')">
            <i class="fas fa-eye" style="font-size:12px;"></i>
          </button>
        </div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F1F5F9;padding:14px 24px;gap:8px;">
        <button type="button" class="btn btn-sm" data-bs-dismiss="modal"
                style="border:1px solid #E2E8F0;color:#475569;padding:8px 18px;border-radius:8px;font-size:13px;">Batal</button>
        <button type="button" id="btnResetPass" class="btn btn-sm"
                style="background:#0369A1;color:#fff;padding:8px 22px;border-radius:8px;font-size:13px;border:none;"
                onclick="konfirmasiReset()">
          <i class="fas fa-key me-1"></i>Reset Password
        </button>
      </div>
    </div>
  </div>
</div>

<script>
const modalUser   = new bootstrap.Modal(document.getElementById('modalUser'));
const modalReset  = new bootstrap.Modal(document.getElementById('modalReset'));

function togglePass(id) {
  const inp = document.getElementById(id);
  inp.type = inp.type === 'password' ? 'text' : 'password';
}

function initSelect2Modal() {
  if (typeof $ !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
    $('.select2-modal').select2({
      theme:'bootstrap-5', allowClear:true,
      dropdownParent: document.getElementById('modalUser')
    });
  }
}

function resetForm() {
  ['userId','uNama','uNip','uUsername','uEmail','uPassword','uNoHp','uJabatan'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.value = '';
  });
  document.getElementById('uActive').checked = true;
  document.getElementById('passLabel').innerHTML = 'Password <span style="color:#B91C1C;">*</span>';
  document.getElementById('passHint').textContent = '';
  document.getElementById('uPassword').required = true;
  if (typeof $ !== 'undefined') { $('#uRole').val('').trigger('change'); $('#uOpd').val('').trigger('change'); }
}

function openUserModal(data = null) {
  resetForm();
  document.getElementById('userModalTitle').textContent = data ? 'Edit Pengguna' : 'Tambah Pengguna Baru';
  if (data) {
    document.getElementById('userId').value    = data.id;
    document.getElementById('uNama').value     = data.nama;
    document.getElementById('uNip').value      = data.nip || '';
    document.getElementById('uUsername').value = data.username;
    document.getElementById('uEmail').value    = data.email;
    document.getElementById('uNoHp').value     = data.no_hp || '';
    document.getElementById('uJabatan').value  = data.jabatan || '';
    document.getElementById('uActive').checked = data.is_active == 1;
    document.getElementById('uPassword').required = false;
    document.getElementById('passLabel').innerHTML = 'Password';
    document.getElementById('passHint').textContent = 'Kosongkan jika tidak ingin mengubah password';
    if (typeof $ !== 'undefined') {
      $('#uRole').val(data.role_id).trigger('change');
      $('#uOpd').val(data.opd_id || '').trigger('change');
    }
  }
  modalUser.show();
  setTimeout(initSelect2Modal, 200);
}

async function simpanUser() {
  const btn = document.getElementById('btnSimpanUser');
  const fd  = new FormData(document.getElementById('formUser'));
  btn.disabled = true;
  btn.innerHTML = '<span class="sb-spinner" style="width:13px;height:13px;border-width:2px;"></span>';

  try {
    const data = await sbFetch('<?= BASE_URL ?>users/save', { method:'POST', body:fd });
    if (data.success) {
      showToast(data.message, 'success');
      modalUser.hide();
      setTimeout(() => location.reload(), 800);
    } else {
      showToast(data.message, 'error');
    }
  } catch(e) { showToast('Gagal: ' + e.message, 'error'); }
  finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-save me-1"></i>Simpan';
  }
}

function openResetModal(id, nama) {
  document.getElementById('resetUserId').value = id;
  document.getElementById('resetUserNama').textContent = nama;
  document.getElementById('newPassword').value = '';
  modalReset.show();
}

async function konfirmasiReset() {
  const id   = document.getElementById('resetUserId').value;
  const pass = document.getElementById('newPassword').value;
  if (!pass || pass.length < 8) { showToast('Password minimal 8 karakter.', 'error'); return; }

  try {
    const data = await sbFetch(`<?= BASE_URL ?>users/reset-password/${id}`, {
      method:'POST',
      body: new URLSearchParams({ _csrf_token:'<?= csrfToken() ?>', new_password:pass })
    });
    if (data.success) { showToast(data.message,'success'); modalReset.hide(); }
    else showToast(data.message,'error');
  } catch(e) { showToast('Gagal: ' + e.message,'error'); }
}

async function toggleUserStatus(id, btn) {
  try {
    const data = await sbFetch(`<?= BASE_URL ?>users/toggle-status/${id}`, {
      method:'POST',
      body: new URLSearchParams({ _csrf_token:'<?= csrfToken() ?>' })
    });
    if (data.success) {
      btn.innerHTML = data.data.is_active
        ? '<span class="badge bg-success">Aktif</span>'
        : '<span class="badge bg-secondary">Nonaktif</span>';
      showToast('Status berhasil diubah.','success');
    } else { showToast(data.message,'error'); }
  } catch(e) { showToast('Gagal mengubah status.','error'); }
}

async function hapusUser(id, nama) {
  confirmDelete(`Pengguna "${nama}" akan dihapus dari sistem.`, async () => {
    try {
      const data = await sbFetch(`<?= BASE_URL ?>users/delete/${id}`, {
        method:'POST',
        body: new URLSearchParams({ _csrf_token:'<?= csrfToken() ?>' })
      });
      if (data.success) { showToast(data.message,'success'); setTimeout(() => location.reload(), 800); }
      else showToast(data.message,'error');
    } catch(e) { showToast('Gagal: ' + e.message,'error'); }
  });
}

$(document).ready(function() {
  $('#tblUsers').DataTable({
    order:[[2,'asc']], pageLength:25,
    dom:"<'d-flex justify-content-between mb-3'<'d-flex'B><f>><tr><'d-flex justify-content-between mt-3'<i><p>>",
    buttons:[
      {extend:'excelHtml5',text:'<i class="fas fa-file-excel me-1"></i>Excel',className:'btn btn-sm',exportOptions:{columns:':not(.no-export)'}},
    ]
  });
});
</script>

<?php partial('footer'); ?>
