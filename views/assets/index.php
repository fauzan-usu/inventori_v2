<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>

<div class="d-flex">
<?php partial('sidebar'); ?>
<div class="sb-main" id="sbMain">
<?php partial('topbar'); ?>

<main class="sb-content">

  <!-- ── Page Header ─────────────────────────────────────────── -->
  <div class="sb-page-header fade-in-up">
    <div>
      <h1 class="sb-page-title">Daftar Aset</h1>
      <p class="sb-page-subtitle">
        Total <strong><?= number_format($stats['total']) ?></strong> aset terdaftar
        &nbsp;·&nbsp; Aktif: <strong><?= $stats['aktif'] ?></strong>
        &nbsp;·&nbsp; Dipinjam: <strong><?= $stats['dipinjam'] ?></strong>
        &nbsp;·&nbsp; Perlu perbaikan: <strong><?= $stats['rusak'] ?></strong>
      </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <?php if (hasPermission('asset.import')): ?>
      <button class="btn btn-sm" style="border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;font-weight:600;color:#475569;padding:7px 14px;"
              data-bs-toggle="modal" data-bs-target="#importModal">
        <i class="fas fa-file-import me-1"></i>Import
      </button>
      <?php endif; ?>
      <?php if (hasPermission('asset.export')): ?>
      <a href="<?= BASE_URL ?>assets/export" class="btn btn-sm" style="border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;font-weight:600;color:#475569;padding:7px 14px;">
        <i class="fas fa-file-export me-1"></i>Export CSV
      </a>
      <?php endif; ?>
      <?php if (hasPermission('asset.create')): ?>
      <a href="<?= BASE_URL ?>assets/create" class="btn btn-sm btn-sb-primary" style="padding:7px 16px;font-size:12.5px;">
        <i class="fas fa-plus me-1"></i>Tambah Aset
      </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- ── Filter Panel ─────────────────────────────────────────── -->
  <div class="sb-card mb-4 fade-in-up">
    <div class="sb-card-body" style="padding:16px 20px;">
      <form method="GET" action="" id="filterForm">
        <div class="row g-2 align-items-end">

          <div class="col-12 col-md-4">
            <label class="form-label" style="margin-bottom:4px;">Cari</label>
            <div class="input-group input-group-sm">
              <span class="input-group-text" style="background:#F8FAFC;border-color:#E2E8F0;">
                <i class="fas fa-search fa-xs" style="color:#94A3B8;"></i>
              </span>
              <input type="text" name="q" class="form-control form-control-sm"
                placeholder="Nama barang, no. register, kode..."
                value="<?= e($search) ?>">
            </div>
          </div>

          <div class="col-6 col-md-2">
            <label class="form-label" style="margin-bottom:4px;">Kategori</label>
            <select name="category_id" class="form-select form-select-sm">
              <option value="">Semua Kategori</option>
              <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= $catId == $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['nama_kategori']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-6 col-md-2">
            <label class="form-label" style="margin-bottom:4px;">Kondisi</label>
            <select name="condition_id" class="form-select form-select-sm">
              <option value="">Semua Kondisi</option>
              <?php foreach ($conditions as $cond): ?>
              <option value="<?= $cond['id'] ?>" <?= $condId == $cond['id'] ? 'selected' : '' ?>>
                <?= e($cond['nama_kondisi']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-6 col-md-2">
            <label class="form-label" style="margin-bottom:4px;">Status</label>
            <select name="status" class="form-select form-select-sm">
              <option value="">Semua Status</option>
              <?php foreach (['aktif'=>'Aktif','tidak_aktif'=>'Tidak Aktif','dipinjam'=>'Dipinjam','dihapus'=>'Dihapus','hilang'=>'Hilang'] as $val=>$lbl): ?>
              <option value="<?= $val ?>" <?= $statusAset === $val ? 'selected' : '' ?>><?= $lbl ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-6 col-md-1">
            <label class="form-label" style="margin-bottom:4px;">Tahun</label>
            <select name="tahun" class="form-select form-select-sm">
              <option value="">Semua</option>
              <?php foreach ($tahunList as $t): ?>
              <option value="<?= $t['tahun_perolehan'] ?>" <?= $tahun == $t['tahun_perolehan'] ? 'selected' : '' ?>>
                <?= $t['tahun_perolehan'] ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12 col-md-1 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-sb-primary flex-fill" style="padding:6px 12px;">
              <i class="fas fa-filter fa-xs"></i>
            </button>
            <a href="<?= BASE_URL ?>assets" class="btn btn-sm flex-fill" style="border:1px solid #E2E8F0;padding:6px 12px;color:#64748B;">
              <i class="fas fa-times fa-xs"></i>
            </a>
          </div>

        </div>
      </form>
    </div>
  </div>

  <!-- ── Tabel Aset ───────────────────────────────────────────── -->
  <div class="sb-card fade-in-up stagger-2">
    <div class="sb-card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0" id="tblAset">
          <thead>
            <tr>
              <th style="width:40px;padding:12px 8px 12px 20px;">#</th>
              <th>Barang</th>
              <th>Kategori</th>
              <th>Lokasi / Ruangan</th>
              <th>Kondisi</th>
              <th class="text-end">Nilai Perolehan</th>
              <th class="text-center">Status</th>
              <th class="text-center no-export" style="width:100px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($assets)): ?>
            <tr>
              <td colspan="8" style="text-align:center;padding:60px 20px;">
                <div style="color:#94A3B8;">
                  <i class="fas fa-box-open" style="font-size:40px;margin-bottom:12px;display:block;"></i>
                  <div style="font-size:15px;font-weight:600;margin-bottom:4px;">Belum ada data aset</div>
                  <div style="font-size:13px;">
                    <?php if ($search || $catId || $condId): ?>
                      Filter tidak menampilkan hasil. <a href="<?= BASE_URL ?>assets" style="color:#1E5FA8;">Reset filter</a>
                    <?php else: ?>
                      <?php if (hasPermission('asset.create')): ?>
                        <a href="<?= BASE_URL ?>assets/create" style="color:#1E5FA8;font-weight:600;">Tambah aset pertama →</a>
                      <?php endif; ?>
                    <?php endif; ?>
                  </div>
                </div>
              </td>
            </tr>
            <?php else: ?>
            <?php foreach ($assets as $i => $a): ?>
            <tr>
              <td style="padding:12px 8px 12px 20px;color:#94A3B8;font-size:12px;font-family:'DM Mono',monospace;vertical-align:middle;">
                <?= $pagination['from'] + $i ?>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;">
                <div style="display:flex;align-items:center;gap:12px;">
                  <div class="asset-thumb">
                    <?php if ($a['foto_utama']): ?>
                      <img src="<?= UPLOAD_URL . e($a['foto_utama']) ?>" alt="">
                    <?php else: ?>
                      <i class="<?= e($a['cat_icon'] ?? 'fas fa-box') ?>" style="color:<?= e($a['cat_warna'] ?? '#94A3B8') ?>;"></i>
                    <?php endif; ?>
                  </div>
                  <div>
                    <div style="font-weight:600;color:#1E293B;max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?= e($a['nama_barang']) ?>">
                      <?= e($a['nama_barang']) ?>
                    </div>
                    <div class="asset-nomor"><?= e($a['nomor_register']) ?></div>
                    <?php if ($a['merk']): ?>
                    <div style="font-size:11px;color:#CBD5E1;margin-top:1px;"><?= e($a['merk']) ?> <?= e($a['tipe'] ?? '') ?></div>
                    <?php endif; ?>
                  </div>
                </div>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;">
                <div style="display:flex;align-items:center;gap:6px;">
                  <i class="<?= e($a['cat_icon'] ?? 'fas fa-tag') ?>" style="color:<?= e($a['cat_warna'] ?? '#64748B') ?>;font-size:12px;"></i>
                  <span style="font-size:12.5px;color:#64748B;"><?= e($a['nama_kategori']) ?></span>
                </div>
                <div style="font-size:11px;color:#CBD5E1;margin-top:2px;"><?= $a['tahun_perolehan'] ?></div>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;">
                <?php if ($a['nama_ruangan']): ?>
                  <div style="color:#334155;"><?= e($a['nama_ruangan']) ?></div>
                  <div style="color:#94A3B8;font-size:11.5px;"><?= e($a['nama_lokasi']) ?></div>
                <?php else: ?>
                  <span style="color:#CBD5E1;">—</span>
                <?php endif; ?>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;">
                <?= badgeKondisi($a['kode_kondisi'], $a['nama_kondisi']) ?>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;text-align:right;">
                <div style="font-size:13px;font-weight:700;color:#0A2463;font-family:'DM Mono',monospace;white-space:nowrap;">
                  <?= formatRupiah((float)$a['harga_perolehan']) ?>
                </div>
                <?php if ($a['nilai_buku'] != $a['harga_perolehan']): ?>
                <div style="font-size:11px;color:#94A3B8;">
                  Buku: <?= formatRupiah((float)$a['nilai_buku']) ?>
                </div>
                <?php endif; ?>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
                <?= badgeStatus($a['status_aset']) ?>
                <?php if ($a['approval_status'] === 'pending'): ?>
                  <br><span class="badge" style="background:#FEF3C7;color:#B45309;font-size:10px;margin-top:2px;">Pending Approval</span>
                <?php endif; ?>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
                <div style="display:flex;gap:4px;justify-content:center;">

                  <!-- Tombol Detail -->
                  <a href="<?= BASE_URL ?>assets/detail/<?= $a['id'] ?>"
                     class="btn-icon" title="Detail" style="width:28px;height:28px;border-radius:6px;background:#EEF2F7;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;color:#64748B;transition:all .15s;"
                     onmouseover="this.style.background='#E0E7FF';this.style.color='#3730A3'"
                     onmouseout="this.style.background='#EEF2F7';this.style.color='#64748B'">
                    <i class="fas fa-eye" style="font-size:11px;"></i>
                  </a>

                  <?php if (hasPermission('asset.update')): ?>
                  <!-- Tombol Edit -->
                  <a href="<?= BASE_URL ?>assets/edit/<?= $a['id'] ?>"
                     class="btn-icon" title="Edit" style="width:28px;height:28px;border-radius:6px;background:#EEF2F7;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;color:#64748B;transition:all .15s;"
                     onmouseover="this.style.background='#FEF3C7';this.style.color='#B45309'"
                     onmouseout="this.style.background='#EEF2F7';this.style.color='#64748B'">
                    <i class="fas fa-edit" style="font-size:11px;"></i>
                  </a>
                  <?php endif; ?>

                  <!-- Dropdown Aksi Lainnya -->
                  <div class="dropdown">
                    <button class="btn-icon" title="Aksi Lainnya" data-bs-toggle="dropdown"
                            style="width:28px;height:28px;border-radius:6px;background:#EEF2F7;display:inline-flex;align-items:center;justify-content:center;color:#64748B;border:none;cursor:pointer;">
                      <i class="fas fa-ellipsis-v" style="font-size:11px;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size:12.5px;border-radius:10px;padding:6px;">
                      <?php if (hasPermission('asset.print_qr')): ?>
                      <li><a class="dropdown-item rounded" href="<?= BASE_URL ?>assets/print-qr/<?= $a['id'] ?>" target="_blank" style="padding:7px 12px;display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-qrcode fa-sm" style="width:14px;color:#0369A1;"></i> Cetak QR Code
                      </a></li>
                      <?php endif; ?>
                      <?php if (hasPermission('borrowing.create')): ?>
                      <li><a class="dropdown-item rounded" href="<?= BASE_URL ?>borrowings/create?asset_id=<?= $a['id'] ?>" style="padding:7px 12px;display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-hand-holding fa-sm" style="width:14px;color:#0E8A7C;"></i> Ajukan Pinjam
                      </a></li>
                      <?php endif; ?>
                      <?php if (hasPermission('mutation.create')): ?>
                      <li><a class="dropdown-item rounded" href="<?= BASE_URL ?>mutations/create?asset_id=<?= $a['id'] ?>" style="padding:7px 12px;display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-exchange-alt fa-sm" style="width:14px;color:#7C3AED;"></i> Ajukan Mutasi
                      </a></li>
                      <?php endif; ?>
                      <?php if (hasPermission('asset.approve') && $a['approval_status'] === 'pending'): ?>
                      <li><hr class="dropdown-divider my-1"></li>
                      <li><a class="dropdown-item rounded" href="#" style="padding:7px 12px;display:flex;align-items:center;gap:8px;color:#15803D;"
                             onclick="approveAsset(<?= $a['id'] ?>, '<?= e(addslashes($a['nama_barang'])) ?>'); return false;">
                        <i class="fas fa-check-circle fa-sm" style="width:14px;"></i> Setujui
                      </a></li>
                      <?php endif; ?>
                      <?php if (hasPermission('asset.delete')): ?>
                      <li><hr class="dropdown-divider my-1"></li>
                      <li><a class="dropdown-item rounded" href="#" style="padding:7px 12px;display:flex;align-items:center;gap:8px;color:#B91C1C;"
                             onclick="hapusAset(<?= $a['id'] ?>, '<?= e(addslashes($a['nama_barang'])) ?>'); return false;">
                        <i class="fas fa-trash fa-sm" style="width:14px;"></i> Hapus
                      </a></li>
                      <?php endif; ?>
                    </ul>
                  </div>

                </div>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- ── Pagination ───────────────────────────────────────── -->
      <?php if ($pagination['total_pages'] > 1): ?>
      <div style="padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-top:1px solid #F1F5F9;flex-wrap:wrap;gap:10px;">
        <div style="font-size:12.5px;color:#64748B;">
          Menampilkan <strong><?= $pagination['from'] ?></strong>–<strong><?= $pagination['to'] ?></strong>
          dari <strong><?= number_format($pagination['total']) ?></strong> aset
        </div>
        <nav>
          <ul class="pagination pagination-sm mb-0" style="gap:4px;">
            <?php if ($pagination['has_prev']): ?>
            <li class="page-item">
              <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $pagination['page']-1])) ?>" style="border-radius:6px;border:1px solid #E2E8F0;color:#475569;">
                <i class="fas fa-chevron-left" style="font-size:10px;"></i>
              </a>
            </li>
            <?php endif; ?>

            <?php
            $range = 2;
            $start = max(1, $pagination['page'] - $range);
            $end   = min($pagination['total_pages'], $pagination['page'] + $range);
            for ($p = $start; $p <= $end; $p++):
            ?>
            <li class="page-item <?= $p === $pagination['page'] ? 'active' : '' ?>">
              <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"
                 style="border-radius:6px;border:1px solid <?= $p === $pagination['page'] ? '#0A2463' : '#E2E8F0' ?>;<?= $p === $pagination['page'] ? 'background:#0A2463;color:white;' : 'color:#475569;' ?>">
                <?= $p ?>
              </a>
            </li>
            <?php endfor; ?>

            <?php if ($pagination['has_next']): ?>
            <li class="page-item">
              <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $pagination['page']+1])) ?>" style="border-radius:6px;border:1px solid #E2E8F0;color:#475569;">
                <i class="fas fa-chevron-right" style="font-size:10px;"></i>
              </a>
            </li>
            <?php endif; ?>
          </ul>
        </nav>
      </div>
      <?php endif; ?>

    </div>
  </div>

</main>

<!-- Modal Import -->
<?php if (hasPermission('asset.import')): ?>
<div class="modal fade" id="importModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:16px;">
      <div class="modal-header" style="border-bottom:1px solid #F1F5F9;padding:18px 22px;">
        <h5 class="modal-title" style="font-size:15px;font-weight:700;color:#0A2463;">
          <i class="fas fa-file-import me-2"></i>Import Data Aset
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="padding:22px;">
        <div style="background:#F0F9FF;border:1px solid #BAE6FD;border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#0369A1;">
          <i class="fas fa-info-circle me-2"></i>
          Unduh template Excel terlebih dahulu, isi data, lalu upload kembali.
        </div>
        <a href="<?= BASE_URL ?>assets/import-template" class="btn btn-sm" style="border:1px solid #E2E8F0;margin-bottom:16px;border-radius:8px;padding:7px 14px;font-size:13px;">
          <i class="fas fa-download me-1"></i>Download Template Excel
        </a>
        <form method="POST" action="<?= BASE_URL ?>assets/import" enctype="multipart/form-data">
          <?= csrfField() ?>
          <div class="mb-3">
            <label class="form-label">File Excel (.xlsx, .csv)</label>
            <input type="file" name="import_file" class="form-control form-control-sm" accept=".xlsx,.csv,.xls" required>
          </div>
          <button type="submit" class="btn btn-sb-primary w-100" style="border-radius:8px;">
            <i class="fas fa-upload me-2"></i>Upload & Import
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
function hapusAset(id, nama) {
  confirmDelete(`Aset "${nama}" akan dihapus permanen dari sistem.`, () => {
    deleteRecord(`<?= BASE_URL ?>assets/delete/${id}`, nama, () => {
      window.location.reload();
    });
  });
}

function approveAsset(id, nama) {
  confirmAction('Setujui Aset?', `Aset "${nama}" akan disetujui dan menjadi aktif.`, 'question', async () => {
    try {
      const data = await sbFetch(`<?= BASE_URL ?>assets/approve/${id}`, {
        method: 'POST',
        body: { _csrf_token: '<?= csrfToken() ?>' }
      });
      if (data.success) { showToast(data.message, 'success'); setTimeout(() => location.reload(), 1200); }
      else showToast(data.message, 'error');
    } catch(e) { showToast('Gagal: ' + e.message, 'error'); }
  }, '<i class="fas fa-check me-1"></i>Ya, Setujui');
}
</script>

<?php partial('footer'); ?>
