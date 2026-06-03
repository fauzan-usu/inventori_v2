<?php defined('SIMBADA_APP') or die(); ?>
<?php $user = currentUser(); ?>
<?php
// Deteksi halaman aktif dari URL
$uri     = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base    = rtrim(parse_url(BASE_URL, PHP_URL_PATH), '/');
$curPath = trim(substr($uri, strlen($base)), '/');
$module  = explode('/', $curPath)[0] ?? '';

function navActive(string $path, string $current): string {
    return ($path === $current || str_starts_with($current, $path.'/')) ? 'active' : '';
}

// Hitung badge untuk notifikasi
$notifCount  = (int) db()->fetchColumn(
    "SELECT COUNT(*) FROM notifications WHERE (user_id=? OR user_id IS NULL) AND is_read=0",
    [$user['id']]
);
$pendingBorrow = (int) db()->fetchColumn("SELECT COUNT(*) FROM borrowings WHERE status='pending'");
$pendingMutasi = (int) db()->fetchColumn("SELECT COUNT(*) FROM mutations WHERE status='pending'");
?>

<aside class="sb-sidebar" id="sbSidebar">

  <!-- Brand -->
  <a href="<?= BASE_URL ?>dashboard" class="sb-brand">
    <div class="sb-brand-logo">SB</div>
    <div class="sb-brand-text">
      <span class="title"><?= APP_NAME ?></span>
      <span class="subtitle"><?= APP_INSTANSI ?></span>
    </div>
  </a>

  <!-- Navigasi -->
  <nav class="sb-nav" id="sbNav">

    <!-- UTAMA -->
    <ul class="list-unstyled p-0 m-0">
      <li class="sb-nav-section">Utama</li>

      <?php if (hasPermission('dashboard.view')): ?>
      <li class="sb-nav-item">
        <a href="<?= BASE_URL ?>dashboard" class="sb-nav-link <?= navActive('dashboard', $module) ?>">
          <i class="sb-nav-icon fas fa-th-large"></i>
          <span class="sb-nav-text">Dashboard</span>
        </a>
      </li>
      <?php endif; ?>

      <!-- MANAJEMEN ASET -->
      <li class="sb-nav-section">Manajemen Aset</li>

      <?php if (hasPermission('asset.view')): ?>
      <li class="sb-nav-item">
        <a href="<?= BASE_URL ?>assets" class="sb-nav-link <?= navActive('assets', $module) ?>">
          <i class="sb-nav-icon fas fa-boxes"></i>
          <span class="sb-nav-text">Daftar Aset</span>
        </a>
      </li>
      <?php endif; ?>

      <?php if (hasPermission('borrowing.view')): ?>
      <li class="sb-nav-item">
        <a href="<?= BASE_URL ?>borrowings" class="sb-nav-link <?= navActive('borrowings', $module) ?>">
          <i class="sb-nav-icon fas fa-hand-holding"></i>
          <span class="sb-nav-text">Peminjaman</span>
          <?php if ($pendingBorrow > 0): ?>
          <span class="sb-nav-badge"><?= $pendingBorrow ?></span>
          <?php endif; ?>
        </a>
      </li>
      <?php endif; ?>

      <?php if (hasPermission('mutation.view')): ?>
      <li class="sb-nav-item">
        <a href="<?= BASE_URL ?>mutations" class="sb-nav-link <?= navActive('mutations', $module) ?>">
          <i class="sb-nav-icon fas fa-exchange-alt"></i>
          <span class="sb-nav-text">Mutasi Aset</span>
          <?php if ($pendingMutasi > 0): ?>
          <span class="sb-nav-badge"><?= $pendingMutasi ?></span>
          <?php endif; ?>
        </a>
      </li>
      <?php endif; ?>

      <?php if (hasPermission('disposal.view')): ?>
      <li class="sb-nav-item">
        <a href="<?= BASE_URL ?>disposals" class="sb-nav-link <?= navActive('disposals', $module) ?>">
          <i class="sb-nav-icon fas fa-trash-alt"></i>
          <span class="sb-nav-text">Penghapusan</span>
        </a>
      </li>
      <?php endif; ?>

      <!-- MASTER DATA (Submenu) -->
      <?php $hasMaster = hasPermission('category.manage') || hasPermission('location.manage') || hasPermission('unit.manage') || hasPermission('vendor.manage') || hasPermission('fundsource.manage'); ?>
      <?php if ($hasMaster): ?>
      <li class="sb-nav-item">
        <a class="sb-nav-link <?= in_array($module, ['categories','locations','rooms','units','vendors','fund-sources']) ? 'active open' : '' ?>"
           data-toggle="submenu" data-target="submenu-master" style="cursor:pointer;">
          <i class="sb-nav-icon fas fa-database"></i>
          <span class="sb-nav-text">Master Data</span>
          <i class="sb-chevron fas fa-chevron-down"></i>
        </a>
        <ul class="sb-submenu list-unstyled <?= in_array($module, ['categories','locations','rooms','units','vendors','fund-sources']) ? 'open' : '' ?>" id="submenu-master">
          <?php if (hasPermission('category.manage')): ?>
          <li><a href="<?= BASE_URL ?>categories" class="sb-nav-link <?= navActive('categories', $module) ?>">
            <i class="sb-nav-icon fas fa-tag"></i><span class="sb-nav-text">Kategori</span>
          </a></li>
          <?php endif; ?>
          <?php if (hasPermission('unit.manage')): ?>
          <li><a href="<?= BASE_URL ?>units" class="sb-nav-link <?= navActive('units', $module) ?>">
            <i class="sb-nav-icon fas fa-ruler"></i><span class="sb-nav-text">Satuan</span>
          </a></li>
          <?php endif; ?>
          <?php if (hasPermission('location.manage')): ?>
          <li><a href="<?= BASE_URL ?>locations" class="sb-nav-link <?= navActive('locations', $module) ?>">
            <i class="sb-nav-icon fas fa-map-marker-alt"></i><span class="sb-nav-text">Lokasi</span>
          </a></li>
          <li><a href="<?= BASE_URL ?>rooms" class="sb-nav-link <?= navActive('rooms', $module) ?>">
            <i class="sb-nav-icon fas fa-door-open"></i><span class="sb-nav-text">Ruangan</span>
          </a></li>
          <?php endif; ?>
          <?php if (hasPermission('vendor.manage')): ?>
          <li><a href="<?= BASE_URL ?>vendors" class="sb-nav-link <?= navActive('vendors', $module) ?>">
            <i class="sb-nav-icon fas fa-truck"></i><span class="sb-nav-text">Vendor</span>
          </a></li>
          <?php endif; ?>
          <?php if (hasPermission('fundsource.manage')): ?>
          <li><a href="<?= BASE_URL ?>fund-sources" class="sb-nav-link <?= navActive('fund-sources', $module) ?>">
            <i class="sb-nav-icon fas fa-coins"></i><span class="sb-nav-text">Sumber Dana</span>
          </a></li>
          <?php endif; ?>
        </ul>
      </li>
      <?php endif; ?>

      <!-- LAPORAN & AUDIT -->
      <?php if (hasPermission('report.view') || hasPermission('audit.view')): ?>
      <li class="sb-nav-section">Laporan & Audit</li>
      <?php endif; ?>

      <?php if (hasPermission('report.view')): ?>
      <li class="sb-nav-item">
        <a href="<?= BASE_URL ?>reports" class="sb-nav-link <?= navActive('reports', $module) ?>">
          <i class="sb-nav-icon fas fa-chart-bar"></i>
          <span class="sb-nav-text">Laporan</span>
        </a>
      </li>
      <?php endif; ?>

      <?php if (hasPermission('audit.view')): ?>
      <li class="sb-nav-item">
        <a href="<?= BASE_URL ?>audit" class="sb-nav-link <?= navActive('audit', $module) ?>">
          <i class="sb-nav-icon fas fa-clipboard-check"></i>
          <span class="sb-nav-text">Audit Aset</span>
        </a>
      </li>
      <?php endif; ?>

      <!-- ADMINISTRASI -->
      <?php if (hasPermission('user.manage') || hasPermission('opd.manage') || hasPermission('setting.manage')): ?>
      <li class="sb-nav-section">Administrasi</li>
      <?php endif; ?>

      <?php if (hasPermission('user.manage')): ?>
      <li class="sb-nav-item">
        <a href="<?= BASE_URL ?>users" class="sb-nav-link <?= navActive('users', $module) ?>">
          <i class="sb-nav-icon fas fa-users-cog"></i>
          <span class="sb-nav-text">Manajemen User</span>
        </a>
      </li>
      <?php endif; ?>

      <?php if (hasPermission('opd.manage')): ?>
      <li class="sb-nav-item">
        <a href="<?= BASE_URL ?>opd" class="sb-nav-link <?= navActive('opd', $module) ?>">
          <i class="sb-nav-icon fas fa-building"></i>
          <span class="sb-nav-text">Data OPD</span>
        </a>
      </li>
      <?php endif; ?>

      <?php if (hasPermission('setting.manage')): ?>
      <li class="sb-nav-item">
        <a href="<?= BASE_URL ?>settings" class="sb-nav-link <?= navActive('settings', $module) ?>">
          <i class="sb-nav-icon fas fa-cog"></i>
          <span class="sb-nav-text">Pengaturan</span>
        </a>
      </li>
      <?php endif; ?>

    </ul>
  </nav>

  <!-- User Card Footer -->
  <div class="sb-footer">
    <a href="<?= BASE_URL ?>profile" class="sb-user-card text-decoration-none">
      <?php if ($user['foto']): ?>
        <img src="<?= UPLOAD_URL . e($user['foto']) ?>" alt="" class="sb-user-avatar">
      <?php else: ?>
        <div class="sb-user-avatar">
          <?= strtoupper(mb_substr($user['nama'], 0, 1)) ?>
        </div>
      <?php endif; ?>
      <div class="sb-user-info">
        <span class="name"><?= e($user['nama']) ?></span>
        <span class="role"><?= e($user['role_name']) ?></span>
      </div>
    </a>
  </div>

</aside>
