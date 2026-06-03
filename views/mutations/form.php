<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up"><div><h1 class="sb-page-title">Ajukan Mutasi Aset</h1></div><a href="<?=BASE_URL?>mutations" class="btn btn-sm" style="border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;font-weight:600;color:#475569;padding:7px 14px;"><i class="fas fa-arrow-left me-1"></i>Kembali</a></div>
  <div class="row g-4 fade-in-up"><div class="col-12 col-xl-8">
  <div class="sb-card"><div class="sb-card-header"><h3 class="sb-card-title">Form Pengajuan Mutasi</h3></div><div class="sb-card-body">
  <form method="POST" action="<?=BASE_URL?>mutations/store"><?=csrfField()?>
    <div class="row g-3">
      <div class="col-12"><label class="form-label required-mark">Cari Aset yang Akan Dimutasi</label>
        <?php if($asset): ?><input type="hidden" name="asset_id" value="<?=$asset['id']?>">
        <div class="p-3 rounded" style="background:#F8FAFC;border:1px solid #E2E8F0;"><strong><?=e($asset['nama_barang'])?></strong><br><small class="text-muted"><?=e($asset['nomor_register'])?></small></div>
        <?php else: ?><input type="number" name="asset_id" class="form-control" placeholder="ID Aset" required><?php endif; ?>
      </div>
      <div class="col-md-6"><label class="form-label required-mark">OPD Tujuan</label>
        <select name="opd_tujuan_id" class="form-select select2" required data-placeholder="Pilih OPD tujuan...">
          <option value="">Pilih OPD Tujuan</option>
          <?php foreach($opds as $o): ?><option value="<?=$o['id']?>"><?=e($o['nama_opd'])?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-6"><label class="form-label">Ruangan Tujuan</label>
        <select name="room_tujuan_id" class="form-select select2" data-placeholder="Pilih ruangan...">
          <option value="">Pilih Ruangan (opsional)</option>
          <?php foreach($rooms as $r): ?><option value="<?=$r['id']?>"><?=e($r['nama_lokasi'])?> — <?=e($r['nama_ruangan'])?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-6"><label class="form-label required-mark">Jenis Mutasi</label>
        <select name="jenis_mutasi" class="form-select">
          <?php foreach(['antar_ruangan'=>'Antar Ruangan','antar_gedung'=>'Antar Gedung','antar_opd'=>'Antar OPD','hibah_masuk'=>'Hibah Masuk','hibah_keluar'=>'Hibah Keluar'] as $v=>$l): ?>
          <option value="<?=$v?>"><?=$l?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-6"><label class="form-label">Tanggal Mutasi</label><input type="date" name="tanggal_mutasi" class="form-control" value="<?=date('Y-m-d')?>"></div>
      <div class="col-12"><label class="form-label required-mark">Alasan Mutasi</label><textarea name="alasan_mutasi" class="form-control" rows="4" required placeholder="Jelaskan alasan mutasi aset ini..."></textarea></div>
      <div class="col-12 d-grid"><button type="submit" class="btn btn-sb-primary" style="padding:11px;border-radius:10px;"><i class="fas fa-paper-plane me-2"></i>Ajukan Mutasi</button></div>
    </div>
  </form>
  </div></div></div></div>
</main><?php partial('footer'); ?>
