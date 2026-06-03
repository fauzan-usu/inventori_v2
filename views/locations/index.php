<?php defined('SIMBADA_APP') or die(); partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up">
    <div><h1 class="sb-page-title"><?php echo htmlspecialchars($pageTitle); ?></h1></div>
    <button class="btn btn-sm btn-sb-primary" style="padding:7px 16px;font-size:12.5px;" onclick="openModal()"><i class="fas fa-plus me-1"></i>Tambah</button>
  </div>
  <div class="sb-card fade-in-up"><div class="sb-card-header"><h3 class="sb-card-title">Daftar <?php echo htmlspecialchars($pageTitle); ?></h3></div>
  <div class="sb-card-body"><p style="color:#64748B;font-size:13px;">Modul <strong><?php echo htmlspecialchars($pageTitle); ?></strong> aktif. Data tersedia di database.</p>
  <pre style="background:#F8FAFC;padding:12px;border-radius:8px;font-size:12px;color:#475569;"><?php echo htmlspecialchars(json_encode(array_slice($locations ?? [], 0, 3), JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)); ?></pre>
  </div></div>
</main><script>function openModal(){alert('Form modal untuk <?php echo locations; ?> - implementasi sesuai kebutuhan.');}</script>
<?php partial('footer'); ?>
