<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up"><div><h1 class="sb-page-title">Penghapusan Aset</h1><p class="sb-page-subtitle">Kelola pengajuan dan proses penghapusan aset secara resmi.</p></div><?php if(hasPermission('disposal.create')): ?><a href="<?=BASE_URL?>disposals/create" class="btn btn-sm btn-sb-primary" style="padding:7px 16px;font-size:12.5px;"><i class="fas fa-plus me-1"></i>Ajukan Penghapusan</a><?php endif; ?></div>
  <div class="sb-card fade-in-up"><div class="sb-card-body p-0">
  <table class="table table-hover mb-0" id="tblDisposal">
    <thead><tr>
      <th style="padding:12px 20px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">No. Penghapusan</th>
      <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Aset</th>
      <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Alasan</th>
      <th class="text-end" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Nilai Sisa</th>
      <th class="text-center" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Status</th>
      <th class="no-export text-center" style="padding:12px 14px;border-bottom:1.5px solid #E2E8F0;width:80px;">Aksi</th>
    </tr></thead>
    <tbody>
      <?php if(empty($disposals)): ?><tr><td colspan="6" style="text-align:center;padding:60px;color:#94A3B8;"><i class="fas fa-trash-alt" style="font-size:36px;display:block;margin-bottom:10px;"></i>Belum ada data penghapusan</td></tr>
      <?php else: foreach($disposals as $d): ?>
      <?php $sm=['diajukan'=>['warning','Diajukan'],'disetujui'=>['success','Disetujui'],'selesai'=>['success','Selesai'],'ditolak'=>['secondary','Ditolak'],'draft'=>['secondary','Draft']]; [$sc,$sl]=$sm[$d['status']]??['secondary',$d['status']]; ?>
      <tr>
        <td style="padding:12px 20px;vertical-align:middle;font-family:'DM Mono',monospace;font-size:12px;font-weight:600;color:#0A2463;"><?=e($d['nomor_penghapusan'])?></td>
        <td style="padding:12px 14px;vertical-align:middle;"><div style="font-size:13px;font-weight:600;"><?=e($d['nama_barang'])?></div><div style="font-size:11px;color:#94A3B8;"><?=e($d['nomor_register'])?></div></td>
        <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;color:#64748B;"><?=e(ucwords(str_replace('_',' ',$d['alasan_penghapusan'])))?></td>
        <td style="padding:12px 14px;vertical-align:middle;text-align:right;font-family:'DM Mono',monospace;font-size:12px;"><?=formatRupiah((float)$d['nilai_sisa'])?></td>
        <td style="padding:12px 14px;vertical-align:middle;text-align:center;"><span class="badge bg-<?=$sc?>"><?=$sl?></span></td>
        <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
          <?php if(in_array($d['status'],['diajukan'])&&hasPermission('disposal.approve')): ?>
          <button onclick="approveDisposal(<?=$d['id']?>,'setujui')" style="width:28px;height:28px;border-radius:6px;background:#DCFCE7;border:none;cursor:pointer;color:#15803D;" title="Setujui"><i class="fas fa-check" style="font-size:11px;"></i></button>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
  </div></div>
</main>
<script>
async function approveDisposal(id,aksi){
  confirmAction('Setujui Penghapusan?','Aset akan dihapus dari inventaris setelah disetujui.','warning',async()=>{
    const data=await sbFetch(`<?=BASE_URL?>disposals/approve/${id}`,{method:'POST',body:new URLSearchParams({_csrf_token:'<?=csrfToken()?>',aksi})});
    if(data.success){showToast(data.message,'success');setTimeout(()=>location.reload(),1000);}else showToast(data.message,'error');
  },'Ya, Setujui');
}
$(document).ready(()=>$('#tblDisposal').DataTable({order:[[0,'desc']],dom:"<'d-flex justify-content-between mb-3'<'d-flex'B><f>><tr><'d-flex justify-content-between mt-3'<i><p>>",buttons:[{extend:'excelHtml5',text:'<i class="fas fa-file-excel me-1"></i>Excel',className:'btn btn-sm'}]}));
</script>
<?php partial('footer'); ?>
