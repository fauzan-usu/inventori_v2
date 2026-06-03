<?php defined('SIMBADA_APP') or die(); partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up"><div><h1 class="sb-page-title">Audit Aset</h1></div></div>
  <div class="sb-card fade-in-up"><div class="sb-card-body p-0">
  <table class="table table-hover mb-0" id="tblAudit"><thead><tr>
    <th style="padding:12px 20px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">No. Audit</th>
    <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Judul</th>
    <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">OPD</th>
    <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Tanggal</th>
    <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Auditor</th>
    <th class="text-center" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Status</th>
  </tr></thead><tbody>
    <?php if(empty($audits)): ?><tr><td colspan="6" style="text-align:center;padding:60px;color:#94A3B8;"><i class="fas fa-clipboard-check" style="font-size:36px;display:block;margin-bottom:10px;"></i>Belum ada laporan audit</td></tr>
    <?php else: foreach($audits as $a): ?>
    <tr>
      <td style="padding:12px 20px;vertical-align:middle;font-family:'DM Mono',monospace;font-size:12px;font-weight:600;color:#0A2463;"><?=e($a['nomor_audit'])?></td>
      <td style="padding:12px 14px;vertical-align:middle;font-size:13px;font-weight:600;"><?=e($a['judul_audit'])?></td>
      <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;color:#64748B;"><?=e($a['nama_opd']??'—')?></td>
      <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;"><?=formatTanggal($a['tanggal_audit'])?></td>
      <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;"><?=e($a['auditor_nama']??'—')?></td>
      <td style="padding:12px 14px;vertical-align:middle;text-align:center;"><span class="badge bg-<?=['dijadwalkan'=>'warning','berjalan'=>'info','selesai'=>'success','ditindaklanjuti'=>'primary'][$a['status']]??'secondary'?>"><?=e(ucfirst($a['status']))?></span></td>
    </tr>
    <?php endforeach; endif; ?>
  </tbody></table>
  </div></div>
</main>
<script>$(document).ready(()=>$('#tblAudit').DataTable({order:[[0,'desc']],dom:"<'d-flex justify-content-between mb-3'<'d-flex'B><f>><tr><'d-flex justify-content-between mt-3'<i><p>>",buttons:[{extend:'excelHtml5',text:'<i class="fas fa-file-excel me-1"></i>Excel',className:'btn btn-sm'}]}));</script>
<?php partial('footer'); ?>
