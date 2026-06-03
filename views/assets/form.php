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
      <h1 class="sb-page-title"><?= e($pageTitle) ?></h1>
      <p class="sb-page-subtitle">Isi formulir di bawah dengan lengkap dan benar.</p>
    </div>
    <a href="<?= BASE_URL ?>assets" class="btn btn-sm" style="border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;font-weight:600;color:#475569;padding:7px 14px;">
      <i class="fas fa-arrow-left me-1"></i>Kembali
    </a>
  </div>

  <?php
  $isEdit   = isset($asset);
  $action   = $isEdit ? BASE_URL . 'assets/update/' . $asset['id'] : BASE_URL . 'assets/store';
  $curUser  = currentUser();
  ?>

  <form method="POST" action="<?= $action ?>" enctype="multipart/form-data" id="assetForm" novalidate>
    <?= csrfField() ?>

    <div class="row g-4">

      <!-- ── Kolom Kiri ────────────────────────────────────────── -->
      <div class="col-12 col-xl-8">

        <!-- Identitas Barang -->
        <div class="sb-card mb-4 fade-in-up">
          <div class="sb-card-header">
            <h3 class="sb-card-title">
              <span class="icon" style="background:#EEF2F7;color:#0A2463;"><i class="fas fa-tag fa-xs"></i></span>
              Identitas Barang
            </h3>
          </div>
          <div class="sb-card-body">
            <div class="row g-3">

              <div class="col-12 col-md-6">
                <label class="form-label required-mark">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" required
                  placeholder="Contoh: Laptop Dell Latitude 5420"
                  value="<?= e($asset['nama_barang'] ?? postParam('nama_barang')) ?>">
                <div class="invalid-feedback">Nama barang wajib diisi.</div>
              </div>

              <div class="col-12 col-md-6">
                <label class="form-label required-mark">Kategori</label>
                <select name="category_id" class="form-select select2" required data-placeholder="Pilih kategori...">
                  <option value="">Pilih Kategori</option>
                  <?php
                  $parents = array_filter($categories, fn($c) => $c['parent_id'] === null);
                  $children= array_filter($categories, fn($c) => $c['parent_id'] !== null);
                  foreach ($parents as $p):
                    $subs = array_filter($children, fn($c) => $c['parent_id'] == $p['id']);
                    if (empty($subs)) continue;
                  ?>
                  <optgroup label="<?= e($p['nama_kategori']) ?>">
                    <?php foreach ($subs as $sub): ?>
                    <option value="<?= $sub['id'] ?>"
                      <?= ($asset['category_id'] ?? '') == $sub['id'] ? 'selected' : '' ?>>
                      <?= e($sub['kode_kategori']) ?> — <?= e($sub['nama_kategori']) ?>
                    </option>
                    <?php endforeach; ?>
                  </optgroup>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12 col-md-4">
                <label class="form-label">Merk / Merek</label>
                <input type="text" name="merk" class="form-control"
                  placeholder="Contoh: Dell, HP, Lenovo"
                  value="<?= e($asset['merk'] ?? '') ?>">
              </div>

              <div class="col-12 col-md-4">
                <label class="form-label">Tipe / Model</label>
                <input type="text" name="tipe" class="form-control"
                  placeholder="Contoh: Latitude 5420"
                  value="<?= e($asset['tipe'] ?? '') ?>">
              </div>

              <div class="col-12 col-md-4">
                <label class="form-label">Nomor Seri</label>
                <input type="text" name="nomor_seri" class="form-control"
                  placeholder="Serial number / SN"
                  value="<?= e($asset['nomor_seri'] ?? '') ?>">
              </div>

              <div class="col-12 col-md-4">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control font-mono"
                  placeholder="Kode BMD (contoh: 2.03.02.11.002)"
                  value="<?= e($asset['kode_barang'] ?? '') ?>">
                <div style="font-size:11px;color:#94A3B8;margin-top:4px;">
                  Sesuai Permendagri 108/2016
                </div>
              </div>

              <div class="col-12 col-md-4">
                <label class="form-label">Nomor Inventaris</label>
                <input type="text" name="nomor_inventaris" class="form-control font-mono"
                  value="<?= e($asset['nomor_inventaris'] ?? '') ?>">
              </div>

              <div class="col-12 col-md-4">
                <label class="form-label required-mark">Satuan</label>
                <select name="unit_id" class="form-select select2" required data-placeholder="Pilih satuan...">
                  <option value="">Pilih Satuan</option>
                  <?php foreach ($units as $u): ?>
                  <option value="<?= $u['id'] ?>" <?= ($asset['unit_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                    <?= e($u['nama_satuan']) ?> (<?= e($u['kode_satuan']) ?>)
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label">Spesifikasi Teknis</label>
                <textarea name="spesifikasi" class="form-control" rows="3"
                  placeholder="Contoh: Intel Core i5-1135G7, RAM 8GB DDR4, SSD 256GB, Display 14 inch FHD..."><?= e($asset['spesifikasi'] ?? '') ?></textarea>
              </div>

            </div>
          </div>
        </div>

        <!-- Data Perolehan -->
        <div class="sb-card mb-4 fade-in-up stagger-1">
          <div class="sb-card-header">
            <h3 class="sb-card-title">
              <span class="icon" style="background:#DCFCE7;color:#15803D;"><i class="fas fa-file-invoice-dollar fa-xs"></i></span>
              Data Perolehan
            </h3>
          </div>
          <div class="sb-card-body">
            <div class="row g-3">

              <div class="col-12 col-md-4">
                <label class="form-label required-mark">Tahun Perolehan</label>
                <input type="number" name="tahun_perolehan" class="form-control" required
                  min="1945" max="<?= date('Y') ?>"
                  placeholder="<?= date('Y') ?>"
                  value="<?= e($asset['tahun_perolehan'] ?? date('Y')) ?>">
              </div>

              <div class="col-12 col-md-4">
                <label class="form-label">Tanggal Perolehan</label>
                <input type="date" name="tanggal_perolehan" class="form-control"
                  max="<?= date('Y-m-d') ?>"
                  value="<?= e($asset['tanggal_perolehan'] ?? '') ?>">
              </div>

              <div class="col-12 col-md-4">
                <label class="form-label">Nomor Dokumen (SPK/BAST)</label>
                <input type="text" name="nomor_dokumen" class="form-control"
                  value="<?= e($asset['nomor_dokumen'] ?? '') ?>">
              </div>

              <div class="col-12 col-md-6">
                <label class="form-label required-mark">Harga Perolehan (Rp)</label>
                <div class="input-group">
                  <span class="input-group-text" style="background:#F8FAFC;border-color:#E2E8F0;">Rp</span>
                  <input type="text" name="harga_perolehan" id="hargaInput" class="form-control font-mono"
                    placeholder="0" required
                    value="<?= e(number_format((float)($asset['harga_perolehan'] ?? 0), 0, ',', '.')) ?>">
                </div>
              </div>

              <div class="col-12 col-md-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" min="1" max="9999"
                  value="<?= e($asset['jumlah'] ?? 1) ?>">
              </div>

              <div class="col-12 col-md-3">
                <label class="form-label">Sumber Dana</label>
                <select name="fund_source_id" class="form-select select2" data-placeholder="Pilih sumber dana...">
                  <option value="">Pilih Sumber Dana</option>
                  <?php foreach ($fundSources as $fs): ?>
                  <option value="<?= $fs['id'] ?>" <?= ($asset['fund_source_id'] ?? '') == $fs['id'] ? 'selected' : '' ?>>
                    <?= e($fs['kode_sumber']) ?> — <?= e($fs['nama_sumber']) ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12 col-md-6">
                <label class="form-label">Vendor / Pemasok</label>
                <select name="vendor_id" class="form-select select2" data-placeholder="Pilih vendor...">
                  <option value="">Pilih Vendor</option>
                  <?php foreach ($vendors as $v): ?>
                  <option value="<?= $v['id'] ?>" <?= ($asset['vendor_id'] ?? '') == $v['id'] ? 'selected' : '' ?>>
                    <?= e($v['nama_vendor']) ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>

            </div>
          </div>
        </div>

        <!-- Dokumen Pendukung -->
        <div class="sb-card mb-4 fade-in-up stagger-2">
          <div class="sb-card-header">
            <h3 class="sb-card-title">
              <span class="icon" style="background:#EDE9FE;color:#7C3AED;"><i class="fas fa-paperclip fa-xs"></i></span>
              Dokumen Pendukung
            </h3>
          </div>
          <div class="sb-card-body">
            <div class="row g-3">
              <div class="col-12 col-md-4">
                <label class="form-label">Jenis Dokumen</label>
                <select name="jenis_dokumen" class="form-select">
                  <?php foreach (['bast'=>'BAST','spk'=>'SPK','faktur'=>'Faktur','kir'=>'KIR','bpkb'=>'BPKB','stnk'=>'STNK','sertifikat'=>'Sertifikat','lainnya'=>'Lainnya'] as $val=>$lbl): ?>
                  <option value="<?= $val ?>"><?= $lbl ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-md-8">
                <label class="form-label">Upload Dokumen (PDF/Word/Excel, maks. 5MB)</label>
                <input type="file" name="dokumen_pendukung" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- ── Kolom Kanan ───────────────────────────────────────── -->
      <div class="col-12 col-xl-4">

        <!-- Foto Barang -->
        <div class="sb-card mb-4 fade-in-up">
          <div class="sb-card-header">
            <h3 class="sb-card-title">
              <span class="icon" style="background:#FEF3C7;color:#B45309;"><i class="fas fa-camera fa-xs"></i></span>
              Foto Barang
            </h3>
          </div>
          <div class="sb-card-body">
            <div id="photoPreviewWrap" style="width:100%;height:180px;border-radius:10px;background:#F8FAFC;border:2px dashed #E2E8F0;display:flex;align-items:center;justify-content:center;margin-bottom:12px;overflow:hidden;cursor:pointer;"
                 onclick="document.getElementById('fotoInput').click()">
              <?php if (!empty($asset['foto_utama'])): ?>
                <img id="photoPreview" src="<?= UPLOAD_URL . e($asset['foto_utama']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
              <?php else: ?>
                <div id="photoPlaceholder" style="text-align:center;color:#CBD5E1;">
                  <i class="fas fa-cloud-upload-alt" style="font-size:32px;margin-bottom:8px;display:block;"></i>
                  <div style="font-size:12.5px;">Klik untuk upload foto</div>
                  <div style="font-size:11px;margin-top:2px;">JPG, PNG, WebP maks. 5MB</div>
                </div>
                <img id="photoPreview" src="" alt="" style="width:100%;height:100%;object-fit:cover;display:none;">
              <?php endif; ?>
            </div>
            <input type="file" name="foto_utama" id="fotoInput" accept="image/*" data-preview="photoPreview" style="display:none;">
            <button type="button" class="btn btn-sm w-100" style="border:1px solid #E2E8F0;border-radius:8px;font-size:12.5px;color:#64748B;"
                    onclick="document.getElementById('fotoInput').click()">
              <i class="fas fa-image me-1"></i>Pilih Foto
            </button>
          </div>
        </div>

        <!-- Lokasi & Kondisi -->
        <div class="sb-card mb-4 fade-in-up stagger-1">
          <div class="sb-card-header">
            <h3 class="sb-card-title">
              <span class="icon" style="background:#E0F2FE;color:#0369A1;"><i class="fas fa-map-marker-alt fa-xs"></i></span>
              Lokasi & Kondisi
            </h3>
          </div>
          <div class="sb-card-body">
            <div class="row g-3">

              <?php if (hasRole('super-admin') && !empty($opds)): ?>
              <div class="col-12">
                <label class="form-label required-mark">OPD</label>
                <select name="opd_id" class="form-select select2" required data-placeholder="Pilih OPD...">
                  <option value="">Pilih OPD</option>
                  <?php foreach ($opds as $o): ?>
                  <option value="<?= $o['id'] ?>" <?= ($asset['opd_id'] ?? $curUser['opd_id']) == $o['id'] ? 'selected' : '' ?>>
                    <?= e($o['nama_opd']) ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <?php endif; ?>

              <div class="col-12">
                <label class="form-label">Ruangan</label>
                <select name="room_id" class="form-select select2" data-placeholder="Pilih ruangan...">
                  <option value="">Belum ditentukan</option>
                  <?php
                  $currentLoc = '';
                  foreach ($rooms as $r):
                    if ($currentLoc !== $r['nama_lokasi']):
                      if ($currentLoc !== '') echo '</optgroup>';
                      echo '<optgroup label="📍 ' . e($r['nama_lokasi']) . '">';
                      $currentLoc = $r['nama_lokasi'];
                    endif;
                  ?>
                  <option value="<?= $r['id'] ?>" <?= ($asset['room_id'] ?? '') == $r['id'] ? 'selected' : '' ?>>
                    <?= e($r['nama_ruangan']) ?>
                  </option>
                  <?php endforeach; ?>
                  <?php if ($currentLoc !== '') echo '</optgroup>'; ?>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label required-mark">Kondisi Barang</label>
                <div class="d-flex gap-2 flex-wrap">
                  <?php foreach ($conditions as $cond): ?>
                  <?php
                  $cls = ['B'=>'success','RR'=>'warning','RB'=>'danger','H'=>'dark','NF'=>'secondary'][$cond['kode_kondisi']] ?? 'secondary';
                  $selected = ($asset['condition_id'] ?? 1) == $cond['id'];
                  ?>
                  <label style="cursor:pointer;flex:1;min-width:calc(50% - 4px);">
                    <input type="radio" name="condition_id" value="<?= $cond['id'] ?>"
                      <?= $selected ? 'checked' : '' ?> class="d-none cond-radio" required>
                    <div class="cond-btn <?= $selected ? 'selected' : '' ?>"
                         data-cls="<?= $cls ?>"
                         style="text-align:center;padding:8px 6px;border-radius:8px;border:1.5px solid <?= $selected ? '#0A2463' : '#E2E8F0' ?>;background:<?= $selected ? '#EEF2F7' : '#fff' ?>;font-size:12px;font-weight:600;transition:all .15s;">
                      <?= e($cond['nama_kondisi']) ?>
                    </div>
                  </label>
                  <?php endforeach; ?>
                </div>
              </div>

            </div>
          </div>
        </div>

        <!-- Keterangan -->
        <div class="sb-card mb-4 fade-in-up stagger-2">
          <div class="sb-card-header">
            <h3 class="sb-card-title">
              <span class="icon" style="background:#F0FDF4;color:#15803D;"><i class="fas fa-sticky-note fa-xs"></i></span>
              Keterangan
            </h3>
          </div>
          <div class="sb-card-body">
            <textarea name="keterangan" class="form-control" rows="4"
              placeholder="Catatan tambahan tentang kondisi, lokasi, atau informasi lain yang relevan..."><?= e($asset['keterangan'] ?? '') ?></textarea>
          </div>
        </div>

        <!-- Tombol Submit -->
        <div class="d-grid gap-2 fade-in-up stagger-3">
          <button type="submit" class="btn btn-sb-primary" style="padding:12px;font-size:14px;border-radius:10px;">
            <i class="fas fa-save me-2"></i><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Aset' ?>
          </button>
          <a href="<?= BASE_URL ?>assets<?= $isEdit ? '/detail/'.$asset['id'] : '' ?>" class="btn" style="padding:10px;font-size:13.5px;border-radius:10px;border:1.5px solid #E2E8F0;color:#475569;">
            Batal
          </a>
        </div>

      </div>
    </div>
  </form>

</main>

<script>
// Format input harga dengan pemisah ribuan
const hargaInput = document.getElementById('hargaInput');
if (hargaInput) {
  hargaInput.addEventListener('input', function() {
    let raw = this.value.replace(/\D/g, '');
    this.value = raw ? parseInt(raw).toLocaleString('id-ID') : '';
  });
  // Sebelum submit, bersihkan format
  document.getElementById('assetForm').addEventListener('submit', function() {
    hargaInput.value = hargaInput.value.replace(/\./g, '').replace(',', '.');
  });
}

// Preview foto saat dipilih
document.getElementById('fotoInput')?.addEventListener('change', function() {
  if (!this.files[0]) return;
  const reader = new FileReader();
  reader.onload = e => {
    const preview = document.getElementById('photoPreview');
    const placeholder = document.getElementById('photoPlaceholder');
    preview.src = e.target.result;
    preview.style.display = 'block';
    if (placeholder) placeholder.style.display = 'none';
  };
  reader.readAsDataURL(this.files[0]);
});

// Kondisi radio button visual
document.querySelectorAll('.cond-radio').forEach(radio => {
  radio.addEventListener('change', function() {
    document.querySelectorAll('.cond-btn').forEach(btn => {
      btn.style.borderColor = '#E2E8F0';
      btn.style.background  = '#fff';
    });
    const btn = this.nextElementSibling;
    btn.style.borderColor = '#0A2463';
    btn.style.background  = '#EEF2F7';
  });
});

// Validasi form sebelum submit
document.getElementById('assetForm').addEventListener('submit', function(e) {
  const required = this.querySelectorAll('[required]');
  let valid = true;
  required.forEach(field => {
    if (!field.value.trim()) {
      field.classList.add('is-invalid');
      valid = false;
    } else {
      field.classList.remove('is-invalid');
    }
  });
  if (!valid) {
    e.preventDefault();
    showToast('Harap lengkapi semua field yang wajib diisi.', 'error');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
});
</script>

<?php partial('footer'); ?>
