<?php defined('SIMBADA_APP') or die(); partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up"><div><h1 class="sb-page-title">Log Aktivitas</h1><p class="sb-page-subtitle">Catatan seluruh aktivitas pengguna dalam sistem.</p></div></div>
  <div class="sb-card fade-in-up"><div class="sb-card-body p-0">
  <table class="table table-hover mb-0" id="tblLog"><thead><tr>
    <th style="padding:12px 20px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Waktu</th>
    <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Pengguna</th>
    <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Modul</th>
    <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Aksi</th>
    <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">Deskripsi</th>
    <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;border-bottom:1.5px solid #E2E8F0;">IP Address</th>
  </tr></thead><tbody>
    <?php foreach($logs as $l): ?>
    <tr>
      <td style="padding:10px 20px;vertical-align:middle;font-size:11.5px;font-family:'DM Mono',monospace;color:#64748B;"><?=formatDatetime($l['created_at'])?></td>
      <td style="padding:10px 14px;vertical-align:middle;font-size:13px;font-weight:600;color:#334155;"><?=e($l['user_nama']??'Sistem')?></td>
      <td style="padding:10px 14px;vertical-align:middle;"><span style="background:#EEF2F7;color:#475569;font-size:11px;font-weight:700;padding:2px 8px;border-radius:5px;text-transform:uppercase;"><?=e($l['modul'])?></span></td>
      <td style="padding:10px 14px;vertical-align:middle;font-size:12.5px;color:#1E5FA8;font-weight:600;"><?=e($l['aksi'])?></td>
      <td style="padding:10px 14px;vertical-align:middle;font-size:12.5px;color:#64748B;max-width:300px;"><?=e(truncate($l['deskripsi']??'',80))?></td>
      <td style="padding:10px 14px;vertical-align:middle;font-size:11.5px;font-family:'DM Mono',monospace;color:#94A3B8;"><?=e($l['ip_address']??'—')?></td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
  </div></div>
</main>
<script>$(document).ready(()=>$('#tblLog').DataTable({order:[[0,'desc']],pageLength:50,dom:"<'d-flex justify-content-between mb-3'<'d-flex'B><f>><tr><'d-flex justify-content-between mt-3'<i><p>>",buttons:[{extend:'excelHtml5',text:'<i class="fas fa-file-excel me-1"></i>Export',className:'btn btn-sm'}]}));</script>
<?php partial('footer'); ?>
