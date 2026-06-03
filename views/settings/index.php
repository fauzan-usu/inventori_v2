<?php defined('SIMBADA_APP') or die(); partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up"><div><h1 class="sb-page-title">Pengaturan Sistem</h1></div></div>
  <form method="POST" action="<?=BASE_URL?>settings/save"><?=csrfField()?>
  <?php foreach($grouped as $groupName => $settings): ?>
  <div class="sb-card mb-4 fade-in-up"><div class="sb-card-header"><h3 class="sb-card-title" style="text-transform:capitalize;"><?=e($groupName)?></h3></div><div class="sb-card-body">
    <div class="row g-3">
      <?php foreach($settings as $s): ?>
      <div class="col-12 col-md-6">
        <label class="form-label"><?=e($s['label']??$s['setting_key'])?></label>
        <?php if($s['setting_type']==='boolean'): ?>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="<?=e($s['setting_key'])?>" value="1" <?=$s['setting_value']=='1'?'checked':''?>>
        </div>
        <?php elseif($s['setting_type']==='text'): ?>
        <textarea name="<?=e($s['setting_key'])?>" class="form-control form-control-sm" rows="3"><?=e($s['setting_value'])?></textarea>
        <?php else: ?>
        <input type="text" name="<?=e($s['setting_key'])?>" class="form-control form-control-sm" value="<?=e($s['setting_value']??'')?>">
        <?php endif; ?>
        <?php if($s['keterangan']): ?><div style="font-size:11px;color:#94A3B8;margin-top:4px;"><?=e($s['keterangan'])?></div><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div></div>
  <?php endforeach; ?>
  <div class="d-flex gap-2 fade-in-up"><button type="submit" class="btn btn-sb-primary" style="padding:10px 28px;border-radius:8px;"><i class="fas fa-save me-2"></i>Simpan Pengaturan</button></div>
  </form>
</main><?php partial('footer'); ?>
