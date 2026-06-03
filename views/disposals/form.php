<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up"><div><h1 class="sb-page-title">Ajukan Penghapusan Aset</h1></div><a href="<?=BASE_URL?>disposals" class="btn btn-sm" style="border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;font-weight:600;color:#475569;padding:7px 14px;"><i class="fas fa-arrow-left me-1"></i>Kembali</a></div>
  <div class="row g-4"><div class="col-12 col-xl-8">
  <div class="sb-card fade-in-up"><div class="sb-card-header"><h3 class="sb-card-title">Form Pengajuan Penghapusan</h3></div><div class="sb-card-body">
  <form method="POST" action="<?=BASE_URL?>disposals/store" enctype="multipart/form-data"><?=csrfField()?>
    <div class="row g-3">
      <div class="col-12"><label class="form-label required-mark">Aset yang Dihapus</label>
        <?php if($asset): ?><input type="hidden" name="asset_id" value="<?=$asset['id']?>">
        <div class="p-3 rounded" style="background:#FEF2F2;border:1px solid #FECACA;">
          <strong><?=e($asset['nama_barang'])?></strong> <small class="text-muted">(<?=e($asset['nomor_register'])?>)</small><br>
          <small>Nilai Perolehan: <strong><?=formatRupiah((float)$asset['harga_perolehan'])?></strong></small>
        </div>
        <?php else: ?><input type="number" name="asset_id" class="form-control" placeholder="ID Aset" required><?php endif; ?>
      </div>
      <div class="col-md-6"><label class="form-label required-mark">Alasan Penghapusan</label>
        <select name="alasan_penghapusan" class="form-select">
          <?php foreach(['rusak_berat'=>'Rusak Berat','kadaluarsa'=>'Kadaluarsa','hilang'=>'Hilang/Dicuri','tidak_efisien'=>'Tidak Efisien','lainnya'=>'Lainnya'] as $v=>$l): ?><option value="<?=$v?>"><?=$l?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-6"><label class="form-label">Cara Penghapusan</label>
        <select name="cara_penghapusan" class="form-select">
          <option value="">-- Pilih --</option>
          <?php foreach(['lelang'=>'Lelang','pemusnahan'=>'Pemusnahan','hibah'=>'Hibah','tukar_tambah'=>'Tukar Tambah','lainnya'=>'Lainnya'] as $v=>$l): ?><option value="<?=$v?>"><?=$l?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-6"><label class="form-label">Nomor SK Penghapusan</label><input type="text" name="nomor_sk" class="form-control" placeholder="No. SK-xxx/xxx/xxxx"></div>
      <div class="col-md-6"><label class="form-label">Tanggal SK</label><input type="date" name="tanggal_sk" class="form-control"></div>
      <div class="col-md-6"><label class="form-label">Nilai Sisa (Rp)</label><input type="text" name="nilai_sisa" class="form-control font-mono" value="0" placeholder="0"></div>
      <div class="col-12"><label class="form-label required-mark">Uraian Alasan</label><textarea name="uraian_alasan" class="form-control" rows="4" required placeholder="Jelaskan secara detail alasan penghapusan aset ini..."></textarea></div>
      <div class="col-12"><label class="form-label">Upload Dokumen SK (PDF)</label><input type="file" name="dokumen_sk" class="form-control" accept=".pdf,.doc,.docx"></div>
      <div class="col-12 d-grid"><button type="submit" class="btn" style="background:#B91C1C;color:#fff;padding:11px;border-radius:10px;font-weight:700;"><i class="fas fa-trash me-2"></i>Ajukan Penghapusan</button></div>
    </div>
  </form>
  </div></div></div></div>
</main><?php partial('footer'); ?>
