<?php defined('SIMBADA_APP') or die(); partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up">
    <div><h1 class="sb-page-title">Notifikasi</h1><p class="sb-page-subtitle"><?=count(array_filter($notifs,fn($n)=>!$n['is_read']))?> belum dibaca dari <?=count($notifs)?> notifikasi.</p></div>
    <form method="POST" action="<?=BASE_URL?>notifications/mark-all-read"><?=csrfField()?><button type="submit" class="btn btn-sm" style="border:1.5px solid #E2E8F0;padding:7px 14px;font-size:12.5px;font-weight:600;color:#475569;border-radius:8px;">Tandai Semua Dibaca</button></form>
  </div>
  <div class="sb-card fade-in-up">
    <?php if(empty($notifs)): ?>
    <div style="text-align:center;padding:60px;color:#94A3B8;"><i class="fas fa-bell-slash" style="font-size:40px;display:block;margin-bottom:12px;"></i><div style="font-size:15px;">Tidak ada notifikasi</div></div>
    <?php else: foreach($notifs as $n):
    $cm=['info'=>['#0369A1','#E0F2FE','fas fa-info-circle'],'warning'=>['#B45309','#FEF3C7','fas fa-exclamation-triangle'],'danger'=>['#B91C1C','#FEF2F2','fas fa-times-circle'],'success'=>['#15803D','#DCFCE7','fas fa-check-circle']];
    [$c,$bg,$ic]=$cm[$n['jenis']]??['#64748B','#F8FAFC','fas fa-bell']; ?>
    <a href="<?=e($n['url']??'#')?>" class="d-flex gap-3 text-decoration-none" style="padding:16px 22px;border-bottom:1px solid #F1F5F9;<?=!$n['is_read']?'background:#FAFBFF;':''?>" onclick="markRead(<?=$n['id']?>)">
      <div style="width:40px;height:40px;border-radius:10px;background:<?=$bg?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="<?=$ic?>" style="color:<?=$c?>;font-size:16px;"></i>
      </div>
      <div style="flex:1;">
        <div style="font-size:13.5px;font-weight:<?=!$n['is_read']?'700':'500'?>;color:#1E293B;"><?=e($n['judul'])?></div>
        <div style="font-size:12.5px;color:#64748B;margin-top:3px;"><?=e($n['pesan'])?></div>
        <div style="font-size:11px;color:#CBD5E1;margin-top:5px;font-family:'DM Mono',monospace;"><?=formatDatetime($n['created_at'])?></div>
      </div>
      <?php if(!$n['is_read']): ?><div style="width:8px;height:8px;border-radius:50%;background:#1E5FA8;margin-top:6px;flex-shrink:0;"></div><?php endif; ?>
    </a>
    <?php endforeach; endif; ?>
  </div>
</main>
<script>
async function markRead(id){
  await sbFetch(`<?=BASE_URL?>notifications/mark-read/${id}`,{method:'POST',body:new URLSearchParams({_csrf_token:'<?=csrfToken()?>'})});
}
</script>
<?php partial('footer'); ?>
