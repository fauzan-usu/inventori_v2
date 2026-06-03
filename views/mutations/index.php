<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>
<div class="d-flex">
<?php partial('sidebar'); ?>
<div class="sb-main" id="sbMain">
<?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up">
    <div><h1 class="sb-page-title">Mutasi Aset</h1><p class="sb-page-subtitle">Kelola perpindahan aset antar ruangan, gedung, dan OPD.</p></div>
    <?php if(hasPermission('mutation.create')): ?>
    <a href="<?=BASE_URL?>mutations/create" class="btn btn-sm btn-sb-primary" style="padding:7px 16px;font-size:12.5px;"><i class="fas fa-plus me-1"></i>Ajukan Mutasi</a>
    <?php endif; ?>
  </div>
  <!-- Tab Filter -->
  <div class="sb-card mb-4"><div class="sb-card-body" style="padding:6px 16px;">
    <div style="display:flex;gap:4px;flex-wrap:wrap;">
      <?php foreach([''=> ['Semua',$stats['semua'],'#475569','#F1F5F9'],'pending'=>['Pending',$stats['pending'],'#B45309','#FEF3C7'],'disetujui'=>['Disetujui',$stats['disetujui'],'#0369A1','#E0F2FE'],'selesai'=>['Selesai',$stats['selesai'],'#15803D','#DCFCE7']] as $val=>[$lbl,$cnt,$c,$bg]): $ia=($filter===$val); ?>
      <a href="<?=BASE_URL?>mutations<?=$val?"?filter=$val":''?>" style="display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:8px;text-decoration:none;font-size:12.5px;font-weight:600;background:<?=$ia?$bg:'transparent'?>;color:<?=$ia?$c:'#64748B'?>;border:1.5px solid <?=$ia?$bg:'transparent'?>;">
        <?=$lbl?> <span style="background:<?=$ia?$c:'#E2E8F0'?>;color:<?=$ia?'#fff':'#64748B'?>;font-size:10.5px;font-weight:700;padding:1px 7px;border-radius:10px;"><?=$cnt?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div></div>
  <div class="sb-card fade-in-up stagger-1"><div class="sb-card-body p-0">
    <table class="table table-hover mb-0" id="tblMutasi">
      <thead><tr>
        <th style="padding:12px 20px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">No. Mutasi</th>
        <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Aset</th>
        <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Dari</th>
        <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Ke</th>
        <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Tanggal</th>
        <th class="text-center" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Status</th>
        <th class="text-center no-export" style="padding:12px 14px;border-bottom:1.5px solid #E2E8F0;width:90px;">Aksi</th>
      </tr></thead>
      <tbody>
        <?php if(empty($mutations)): ?>
        <tr><td colspan="7" style="text-align:center;padding:60px;color:#94A3B8;"><i class="fas fa-exchange-alt" style="font-size:36px;display:block;margin-bottom:10px;"></i>Belum ada data mutasi<?php if(hasPermission('mutation.create')): ?><br><a href="<?=BASE_URL?>mutations/create" style="color:#1E5FA8;font-size:13px;">Ajukan mutasi pertama →</a><?php endif; ?></td></tr>
        <?php else: foreach($mutations as $m): ?>
        <?php $smap=['pending'=>['warning','Pending'],'disetujui'=>['info','Disetujui'],'selesai'=>['success','Selesai'],'ditolak'=>['secondary','Ditolak'],'draft'=>['secondary','Draft']]; [$sc,$sl]=$smap[$m['status']]??['secondary',$m['status']]; ?>
        <tr>
          <td style="padding:12px 20px;vertical-align:middle;font-family:'DM Mono',monospace;font-size:12px;font-weight:600;color:#0A2463;"><?=e($m['nomor_mutasi'])?></td>
          <td style="padding:12px 14px;vertical-align:middle;"><div style="font-size:13px;font-weight:600;color:#1E293B;"><?=e($m['nama_barang'])?></div><div style="font-size:11px;color:#94A3B8;"><?=e($m['nomor_register'])?></div></td>
          <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;color:#475569;"><?=e($m['opd_asal'])?><?=$m['ruangan_asal']?'<br><span style="color:#94A3B8;">'.e($m['ruangan_asal']).'</span>':''?></td>
          <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;color:#0E8A7C;font-weight:600;"><?=e($m['opd_tujuan'])?><?=$m['ruangan_tujuan']?'<br><span style="color:#94A3B8;">'.e($m['ruangan_tujuan']).'</span>':''?></td>
          <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;color:#64748B;"><?=formatTanggal($m['tanggal_mutasi'])?></td>
          <td style="padding:12px 14px;vertical-align:middle;text-align:center;"><span class="badge bg-<?=$sc?>"><?=$sl?></span></td>
          <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
            <?php if($m['status']==='pending'&&hasPermission('mutation.approve')): ?>
            <button onclick="approveMutasi(<?=$m['id']?>,'setujui')" style="width:28px;height:28px;border-radius:6px;background:#DCFCE7;border:none;cursor:pointer;color:#15803D;" title="Setujui"><i class="fas fa-check" style="font-size:11px;"></i></button>
            <button onclick="approveMutasi(<?=$m['id']?>,'tolak')" style="width:28px;height:28px;border-radius:6px;background:#FEF2F2;border:none;cursor:pointer;color:#B91C1C;" title="Tolak"><i class="fas fa-times" style="font-size:11px;"></i></button>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div></div>
</main>
<script>
async function approveMutasi(id, aksi) {
  confirmAction(aksi==='setujui'?'Setujui Mutasi?':'Tolak Mutasi?','Tindakan ini tidak dapat dibatalkan.','question', async()=>{
    const data=await sbFetch(`<?=BASE_URL?>mutations/approve/${id}`,{method:'POST',body:new URLSearchParams({_csrf_token:'<?=csrfToken()?>',aksi})});
    if(data.success){showToast(data.message,'success');setTimeout(()=>location.reload(),1000);}else showToast(data.message,'error');
  }, aksi==='setujui'?'Ya, Setujui':'Ya, Tolak');
}
$(document).ready(()=>$('#tblMutasi').DataTable({order:[[0,'desc']],dom:"<'d-flex justify-content-between mb-3'<'d-flex'B><f>><tr><'d-flex justify-content-between mt-3'<i><p>>",buttons:[{extend:'excelHtml5',text:'<i class="fas fa-file-excel me-1"></i>Excel',className:'btn btn-sm'}]}));
</script>
<?php partial('footer'); ?>
