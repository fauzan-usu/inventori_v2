<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>

<div class="d-flex">
<?php partial('sidebar'); ?>
<div class="sb-main" id="sbMain">
<?php partial('topbar'); ?>

<main class="sb-content">

  <div class="sb-page-header fade-in-up">
    <div>
      <h1 class="sb-page-title">Peminjaman Aset</h1>
      <p class="sb-page-subtitle">Kelola pengajuan, persetujuan, dan pengembalian aset.</p>
    </div>
    <?php if (hasPermission('borrowing.create')): ?>
    <a href="<?= BASE_URL ?>borrowings/create" class="btn btn-sm btn-sb-primary" style="padding:7px 16px;font-size:12.5px;">
      <i class="fas fa-plus me-1"></i>Ajukan Peminjaman
    </a>
    <?php endif; ?>
  </div>

  <!-- Tab Filter Status -->
  <div class="sb-card mb-4 fade-in-up">
    <div class="sb-card-body" style="padding:6px 16px;">
      <div style="display:flex;gap:4px;flex-wrap:wrap;">
        <?php
        $tabs = [
          ''             => ['Semua',         $stats['semua'],        '#475569', '#F1F5F9'],
          'pending'      => ['Pending',        $stats['pending'],      '#B45309', '#FEF3C7'],
          'dipinjam'     => ['Dipinjam',       $stats['dipinjam'],     '#0369A1', '#E0F2FE'],
          'terlambat'    => ['Terlambat',      $stats['terlambat'],    '#B91C1C', '#FEF2F2'],
          'dikembalikan' => ['Dikembalikan',   $stats['dikembalikan'], '#15803D', '#DCFCE7'],
        ];
        foreach ($tabs as $val => [$lbl, $cnt, $c, $bg]):
          $isActive = $filter === $val;
        ?>
        <a href="<?= BASE_URL ?>borrowings<?= $val ? '?filter='.$val : '' ?>"
           style="display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:8px;text-decoration:none;font-size:12.5px;font-weight:600;transition:all .15s;
                  background:<?= $isActive ? $bg : 'transparent' ?>;
                  color:<?= $isActive ? $c : '#64748B' ?>;
                  border:1.5px solid <?= $isActive ? $bg : 'transparent' ?>;">
          <?= $lbl ?>
          <span style="background:<?= $isActive ? $c : '#E2E8F0' ?>;color:<?= $isActive ? '#fff' : '#64748B' ?>;font-size:10.5px;font-weight:700;padding:1px 7px;border-radius:10px;">
            <?= $cnt ?>
          </span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Tabel Peminjaman -->
  <div class="sb-card fade-in-up stagger-1">
    <div class="sb-card-body p-0">
      <table class="table table-hover mb-0" id="tblPeminjaman">
        <thead>
          <tr>
            <th style="padding:12px 20px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">No. Pinjaman</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Aset</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Peminjam</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Tanggal Pinjam</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Rencana Kembali</th>
            <th class="text-center" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Status</th>
            <th class="text-center no-export" style="padding:12px 14px;border-bottom:1.5px solid #E2E8F0;width:130px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($borrowings)): ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:60px;color:#94A3B8;">
              <i class="fas fa-hand-holding" style="font-size:40px;display:block;margin-bottom:12px;"></i>
              <div style="font-size:14px;font-weight:600;">Tidak ada data peminjaman</div>
              <?php if (hasPermission('borrowing.create')): ?>
              <a href="<?= BASE_URL ?>borrowings/create" style="font-size:13px;color:#1E5FA8;display:inline-block;margin-top:8px;">
                Ajukan peminjaman pertama →
              </a>
              <?php endif; ?>
            </td>
          </tr>
          <?php else: ?>
          <?php foreach ($borrowings as $b):
            $isLate = ($b['status'] === 'terlambat' || ($b['status'] === 'dipinjam' && $b['hari_keterlambatan'] > 0));
          ?>
          <tr>
            <td style="padding:12px 20px;vertical-align:middle;">
              <div style="font-family:'DM Mono',monospace;font-size:12px;font-weight:600;color:#0A2463;">
                <?= e($b['nomor_peminjaman']) ?>
              </div>
              <div style="font-size:11px;color:#94A3B8;margin-top:2px;"><?= formatTanggal($b['created_at']) ?></div>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <div style="display:flex;align-items:center;gap:10px;">
                <div class="asset-thumb" style="width:34px;height:34px;">
                  <?php if ($b['foto_utama']): ?>
                    <img src="<?= UPLOAD_URL.e($b['foto_utama']) ?>" alt="">
                  <?php else: ?>
                    <i class="fas fa-box" style="color:#94A3B8;font-size:13px;"></i>
                  <?php endif; ?>
                </div>
                <div>
                  <div style="font-size:13px;font-weight:600;color:#1E293B;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    <?= e($b['nama_barang']) ?>
                  </div>
                  <div style="font-size:11px;color:#94A3B8;font-family:'DM Mono',monospace;"><?= e($b['nomor_register']) ?></div>
                </div>
              </div>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <div style="font-size:13px;font-weight:600;color:#334155;"><?= e($b['peminjam_nama']) ?></div>
              <div style="font-size:11.5px;color:#94A3B8;"><?= e($b['jabatan'] ?? $b['nip'] ?? '—') ?></div>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;font-size:13px;color:#475569;">
              <?= formatTanggal($b['tanggal_pinjam']) ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <div style="font-size:13px;<?= $isLate ? 'color:#B91C1C;font-weight:700;' : 'color:#475569;' ?>">
                <?= formatTanggal($b['tanggal_rencana_kembali']) ?>
              </div>
              <?php if ($isLate && $b['hari_keterlambatan'] > 0): ?>
              <div style="font-size:11px;color:#B91C1C;font-weight:600;">
                <i class="fas fa-clock fa-xs"></i> <?= $b['hari_keterlambatan'] ?> hari terlambat
              </div>
              <?php elseif ($b['status'] === 'dikembalikan' && $b['tanggal_kembali_aktual']): ?>
              <div style="font-size:11px;color:#15803D;">
                Kembali: <?= formatTanggal($b['tanggal_kembali_aktual']) ?>
              </div>
              <?php endif; ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <?php
              $statusCfg = [
                'pending'     => ['warning', 'Pending'],
                'disetujui'   => ['info',    'Disetujui'],
                'dipinjam'    => ['primary', 'Dipinjam'],
                'terlambat'   => ['danger',  'Terlambat'],
                'dikembalikan'=> ['success', 'Dikembalikan'],
                'ditolak'     => ['secondary','Ditolak'],
                'dibatalkan'  => ['secondary','Dibatalkan'],
              ];
              [$sCls, $sLbl] = $statusCfg[$b['status']] ?? ['secondary', $b['status']];
              ?>
              <span class="badge bg-<?= $sCls ?>"><?= $sLbl ?></span>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <div style="display:flex;gap:4px;justify-content:center;">
                <!-- Detail -->
                <a href="<?= BASE_URL ?>borrowings/detail/<?= $b['id'] ?>"
                   style="width:28px;height:28px;border-radius:6px;background:#EEF2F7;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;color:#64748B;"
                   title="Detail">
                  <i class="fas fa-eye" style="font-size:11px;"></i>
                </a>

                <?php if ($b['status'] === 'pending' && hasPermission('borrowing.approve')): ?>
                <!-- Setujui -->
                <button onclick="approvePinjam(<?= $b['id'] ?>,'setujui')"
                        style="width:28px;height:28px;border-radius:6px;background:#DCFCE7;border:none;cursor:pointer;color:#15803D;display:inline-flex;align-items:center;justify-content:center;"
                        title="Setujui">
                  <i class="fas fa-check" style="font-size:11px;"></i>
                </button>
                <!-- Tolak -->
                <button onclick="approvePinjam(<?= $b['id'] ?>,'tolak')"
                        style="width:28px;height:28px;border-radius:6px;background:#FEF2F2;border:none;cursor:pointer;color:#B91C1C;display:inline-flex;align-items:center;justify-content:center;"
                        title="Tolak">
                  <i class="fas fa-times" style="font-size:11px;"></i>
                </button>
                <?php endif; ?>

                <?php if (in_array($b['status'], ['dipinjam','terlambat']) && hasPermission('borrowing.return')): ?>
                <!-- Kembalikan -->
                <button onclick="prosesKembali(<?= $b['id'] ?>)"
                        style="width:28px;height:28px;border-radius:6px;background:#E0F2FE;border:none;cursor:pointer;color:#0369A1;display:inline-flex;align-items:center;justify-content:center;"
                        title="Proses Pengembalian">
                  <i class="fas fa-undo" style="font-size:11px;"></i>
                </button>
                <?php endif; ?>

                <?php if ($b['status'] === 'pending' && ($b['peminjam_id'] == currentUser()['id'] || hasPermission('borrowing.approve'))): ?>
                <!-- Batalkan -->
                <button onclick="batalPinjam(<?= $b['id'] ?>)"
                        style="width:28px;height:28px;border-radius:6px;background:#FEF3C7;border:none;cursor:pointer;color:#B45309;display:inline-flex;align-items:center;justify-content:center;"
                        title="Batalkan">
                  <i class="fas fa-ban" style="font-size:11px;"></i>
                </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>

<!-- Modal Pengembalian -->
<div class="modal fade" id="modalKembali" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;border:none;">
      <div class="modal-header" style="border-bottom:1px solid #F1F5F9;padding:18px 24px;">
        <h5 class="modal-title" style="font-size:15px;font-weight:700;color:#0A2463;">
          <i class="fas fa-undo me-2" style="color:#0369A1;"></i>Proses Pengembalian Aset
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="padding:22px 24px;">
        <input type="hidden" id="kembaliId">
        <div class="mb-3">
          <label class="form-label required-mark">Kondisi Aset Saat Dikembalikan</label>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($this->db->fetchAll("SELECT * FROM asset_conditions ORDER BY urutan") ?? [] as $c):
            // Note: dalam actual code, conditions sudah diinjek dari controller, ini placeholder view
            endforeach; ?>
            <?php
            $condOptions = [
                ['1', 'Baik', 'success'],
                ['2', 'Rusak Ringan', 'warning'],
                ['3', 'Rusak Berat', 'danger'],
            ];
            foreach ($condOptions as [$val, $lbl, $cls]):
            ?>
            <label style="cursor:pointer;flex:1;min-width:calc(33% - 8px);">
              <input type="radio" name="kondisi_kembali" value="<?= $val ?>" class="d-none">
              <div class="text-center p-2 rounded" style="border:1.5px solid #E2E8F0;font-size:12.5px;font-weight:600;transition:all .15s;cursor:pointer;"
                   onclick="selectKondisi(this, '<?= $cls ?>')">
                <?= $lbl ?>
              </div>
            </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div>
          <label class="form-label">Catatan Kondisi</label>
          <textarea id="catatanKembali" class="form-control" rows="3"
            placeholder="Catatan kondisi saat dikembalikan (jika ada kerusakan)..."></textarea>
        </div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F1F5F9;padding:14px 24px;gap:8px;">
        <button type="button" class="btn btn-sm" data-bs-dismiss="modal"
                style="border:1px solid #E2E8F0;color:#475569;padding:8px 18px;border-radius:8px;font-size:13px;">
          Batal
        </button>
        <button type="button" id="btnKonfirmasiKembali" class="btn btn-sm btn-sb-primary"
                style="padding:8px 22px;border-radius:8px;font-size:13px;"
                onclick="konfirmasiKembali()">
          <i class="fas fa-check me-1"></i>Konfirmasi Pengembalian
        </button>
      </div>
    </div>
  </div>
</div>

<script>
const modalKembali = new bootstrap.Modal(document.getElementById('modalKembali'));

function approvePinjam(id, aksi) {
  const label = aksi === 'setujui' ? 'disetujui' : 'ditolak';
  confirmAction(
    aksi === 'setujui' ? 'Setujui Peminjaman?' : 'Tolak Peminjaman?',
    `Peminjaman akan ${label}.`,
    aksi === 'setujui' ? 'question' : 'warning',
    async () => {
      try {
        const data = await sbFetch(`<?= BASE_URL ?>borrowings/approve/${id}`, {
          method: 'POST',
          body: new URLSearchParams({ _csrf_token: '<?= csrfToken() ?>', aksi })
        });
        if (data.success) { showToast(data.message, 'success'); setTimeout(() => location.reload(), 1000); }
        else showToast(data.message, 'error');
      } catch(e) { showToast('Gagal: ' + e.message, 'error'); }
    },
    aksi === 'setujui' ? '<i class="fas fa-check me-1"></i>Ya, Setujui' : '<i class="fas fa-times me-1"></i>Ya, Tolak'
  );
}

function prosesKembali(id) {
  document.getElementById('kembaliId').value = id;
  document.querySelectorAll('[name="kondisi_kembali"]').forEach(r => r.checked = false);
  document.querySelectorAll('[onclick^="selectKondisi"]').forEach(d => {
    d.style.borderColor = '#E2E8F0';
    d.style.background  = 'transparent';
  });
  document.getElementById('catatanKembali').value = '';
  modalKembali.show();
}

function selectKondisi(el, cls) {
  document.querySelectorAll('[onclick^="selectKondisi"]').forEach(d => {
    d.style.borderColor = '#E2E8F0';
    d.style.background  = 'transparent';
    d.style.color       = '';
  });
  const colorMap = { success: '#15803D', warning: '#B45309', danger: '#B91C1C' };
  const bgMap    = { success: '#DCFCE7', warning: '#FEF3C7', danger: '#FEF2F2' };
  el.style.borderColor = colorMap[cls];
  el.style.background  = bgMap[cls];
  el.style.color       = colorMap[cls];
  el.previousElementSibling.checked = true;
}

async function konfirmasiKembali() {
  const id      = document.getElementById('kembaliId').value;
  const kondisi = document.querySelector('[name="kondisi_kembali"]:checked')?.value;
  const catatan = document.getElementById('catatanKembali').value;

  if (!kondisi) { showToast('Pilih kondisi aset saat dikembalikan.', 'error'); return; }

  const btn = document.getElementById('btnKonfirmasiKembali');
  btn.disabled = true;
  btn.innerHTML = '<span class="sb-spinner" style="width:13px;height:13px;border-width:2px;"></span> Memproses...';

  try {
    const data = await sbFetch(`<?= BASE_URL ?>borrowings/return/${id}`, {
      method: 'POST',
      body: new URLSearchParams({
        _csrf_token: '<?= csrfToken() ?>',
        kondisi_saat_kembali: kondisi,
        catatan_admin: catatan
      })
    });
    if (data.success) {
      showToast(data.message, 'success');
      modalKembali.hide();
      setTimeout(() => location.reload(), 1000);
    } else {
      showToast(data.message, 'error');
    }
  } catch(e) {
    showToast('Gagal: ' + e.message, 'error');
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-check me-1"></i>Konfirmasi Pengembalian';
  }
}

async function batalPinjam(id) {
  confirmDelete('Peminjaman akan dibatalkan dan tidak dapat diproses kembali.', async () => {
    try {
      const data = await sbFetch(`<?= BASE_URL ?>borrowings/cancel/${id}`, {
        method: 'POST',
        body: new URLSearchParams({ _csrf_token: '<?= csrfToken() ?>' })
      });
      if (data.success) { showToast(data.message, 'success'); setTimeout(() => location.reload(), 800); }
      else showToast(data.message, 'error');
    } catch(e) { showToast('Gagal: ' + e.message, 'error'); }
  });
}

$(document).ready(function() {
  $('#tblPeminjaman').DataTable({
    order: [[0, 'desc']],
    dom: "<'d-flex justify-content-between mb-3'<'d-flex'B><f>><tr><'d-flex justify-content-between mt-3'<i><p>>",
    buttons: [
      { extend:'excelHtml5', text:'<i class="fas fa-file-excel me-1"></i>Excel', className:'btn btn-sm' },
    ]
  });
});
</script>

<?php partial('footer'); ?>
