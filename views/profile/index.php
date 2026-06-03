<?php defined('SIMBADA_APP') or die(); partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up"><div><h1 class="sb-page-title">Profil Saya</h1></div></div>
  <div class="row g-4">
    <div class="col-12 col-lg-4">
      <div class="sb-card fade-in-up text-center" style="padding:32px 24px;">
        <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#1A3A7A,#0E8A7C);display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:800;color:#fff;margin:0 auto 16px;">
          <?=strtoupper(mb_substr($data['nama'],0,1))?>
        </div>
        <h3 style="font-size:17px;font-weight:700;color:#0A2463;margin-bottom:4px;"><?=e($data['nama'])?></h3>
        <p style="font-size:13px;color:#64748B;margin-bottom:8px;"><?=e($data['role_name'])?></p>
        <span style="background:#EEF2F7;color:#475569;font-size:12px;padding:4px 12px;border-radius:20px;"><?=e($data['nama_opd']??'Semua OPD')?></span>
      </div>
    </div>
    <div class="col-12 col-lg-8">
      <div class="sb-card fade-in-up mb-4"><div class="sb-card-header"><h3 class="sb-card-title">Edit Profil</h3></div><div class="sb-card-body">
        <form method="POST" action="<?=BASE_URL?>profile/update" enctype="multipart/form-data"><?=csrfField()?>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label required-mark">Nama Lengkap</label><input type="text" name="nama" class="form-control" value="<?=e($data['nama'])?>" required></div>
            <div class="col-md-6"><label class="form-label">No. HP</label><input type="text" name="no_hp" class="form-control" value="<?=e($data['no_hp']??'')?>"></div>
            <div class="col-md-6"><label class="form-label">Jabatan</label><input type="text" name="jabatan" class="form-control" value="<?=e($data['jabatan']??'')?>"></div>
            <div class="col-md-6"><label class="form-label">Foto Profil</label><input type="file" name="foto" class="form-control" accept="image/*"></div>
            <div class="col-12"><button type="submit" class="btn btn-sb-primary" style="padding:9px 24px;border-radius:8px;"><i class="fas fa-save me-2"></i>Simpan Profil</button></div>
          </div>
        </form>
      </div></div>
      <div class="sb-card fade-in-up stagger-1"><div class="sb-card-header"><h3 class="sb-card-title">Ubah Password</h3></div><div class="sb-card-body">
        <form method="POST" action="<?=BASE_URL?>profile/change-password"><?=csrfField()?>
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label required-mark">Password Lama</label><input type="password" name="old_password" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label required-mark">Password Baru</label><input type="password" name="new_password" class="form-control" required minlength="8"></div>
            <div class="col-md-4"><label class="form-label required-mark">Konfirmasi</label><input type="password" name="confirm_password" class="form-control" required></div>
            <div class="col-12"><button type="submit" class="btn" style="background:#0369A1;color:#fff;padding:9px 24px;border-radius:8px;font-weight:600;border:none;"><i class="fas fa-key me-2"></i>Ubah Password</button></div>
          </div>
        </form>
      </div></div>
    </div>
  </div>
</main><?php partial('footer'); ?>
