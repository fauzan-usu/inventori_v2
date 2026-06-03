<?php defined('SIMBADA_APP') or die(); partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up">
    <div><h1 class="sb-page-title"><?php echo htmlspecialchars($pageTitle); ?></h1></div>
    <div class="d-flex gap-2">
      <a href="?export=csv" class="btn btn-sm btn-sb-accent" style="padding:7px 16px;font-size:12.5px;"><i class="fas fa-file-excel me-1"></i>Export CSV</a>
      <button onclick="window.print()" class="btn btn-sm" style="border:1.5px solid #E2E8F0;padding:7px 14px;font-size:12.5px;font-weight:600;color:#475569;border-radius:8px;"><i class="fas fa-print me-1"></i>Print</button>
      <a href="<?php echo BASE_URL; ?>reports" class="btn btn-sm" style="border:1.5px solid #E2E8F0;padding:7px 14px;font-size:12.5px;font-weight:600;color:#475569;border-radius:8px;"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
  </div>
  <div class="sb-card fade-in-up"><div class="sb-card-body p-0">
  <table class="table table-hover mb-0" id="tblLaporan">
    <thead><tr><?php 
    if (!empty($rows)) { foreach(array_keys($rows[0]) as $col): ?><th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;"><?php echo htmlspecialchars(str_replace('_',' ',$col)); ?></th><?php endforeach; } ?>
    </tr></thead>
    <tbody>
      <?php if(empty($rows)): ?><tr><td colspan="10" style="text-align:center;padding:40px;color:#94A3B8;">Tidak ada data</td></tr>
      <?php else: foreach($rows as $r): ?><tr><?php foreach($r as $k=>$v): ?><td style="padding:11px 14px;vertical-align:middle;font-size:13px;"><?php echo htmlspecialchars((string)($v??'—')); ?></td><?php endforeach; ?></tr><?php endforeach; endif; ?>
    </tbody>
  </table></div></div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="<?php echo ASSET_URL; ?>js/simbada.js"></script>
<script>.ready(()=>.DataTable({pageLength:50,dom:"<'d-flex justify-content-between mb-3'<'d-flex'B><f>><tr><'d-flex justify-content-between mt-3'<i><p>>",buttons:[{extend:'excelHtml5',text:'Excel',className:'btn btn-sm'},{extend:'print',text:'Print',className:'btn btn-sm'}]}));</script>
<?php partial('footer'); ?>
