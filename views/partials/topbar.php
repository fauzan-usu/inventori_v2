<?php defined('SIMBADA_APP') or die(); ?>
<?php $user = currentUser(); ?>

<div class="sb-overlay" id="sbOverlay" onclick="closeMobileSidebar()"></div>

<header class="sb-topbar">

  <!-- Toggle Sidebar -->
  <button class="sb-topbar-toggle" id="sidebarToggle" title="Toggle Sidebar" aria-label="Toggle Sidebar">
    <i class="fas fa-bars fa-sm"></i>
  </button>

  <!-- Breadcrumb -->
  <nav class="sb-breadcrumb d-none d-md-flex" aria-label="breadcrumb">
    <a href="<?= BASE_URL ?>dashboard"><i class="fas fa-home" style="font-size:11px;"></i></a>
    <span style="color:#CBD5E1;">/</span>
    <?php if (isset($breadcrumbs)): ?>
      <?php foreach ($breadcrumbs as $i => $crumb): ?>
        <?php if ($i < count($breadcrumbs) - 1): ?>
          <a href="<?= e($crumb['url'] ?? '#') ?>"><?= e($crumb['label']) ?></a>
          <span style="color:#CBD5E1;">/</span>
        <?php else: ?>
          <span class="current"><?= e($crumb['label']) ?></span>
        <?php endif; ?>
      <?php endforeach; ?>
    <?php elseif (isset($pageTitle)): ?>
      <span class="current"><?= e($pageTitle) ?></span>
    <?php endif; ?>
  </nav>

  <!-- Kanan: Tombol-tombol aksi -->
  <div class="sb-topbar-right">

    <!-- Tombol Dark Mode -->
    <button class="sb-topbar-btn" id="darkModeToggle" title="Toggle Dark Mode">
      <i class="fas fa-moon fa-sm" id="darkModeIcon"></i>
    </button>

    <!-- Notifikasi Dropdown -->
    <div class="dropdown">
      <button class="sb-topbar-btn" data-bs-toggle="dropdown" title="Notifikasi">
        <i class="fas fa-bell fa-sm"></i>
        <?php
        $unreadCount = (int) db()->fetchColumn(
            "SELECT COUNT(*) FROM notifications WHERE (user_id=? OR user_id IS NULL) AND is_read=0 AND (expires_at IS NULL OR expires_at > NOW())",
            [$user['id']]
        );
        ?>
        <?php if ($unreadCount > 0): ?>
        <span class="sb-notif-badge"></span>
        <?php endif; ?>
      </button>
      <div class="dropdown-menu dropdown-menu-end shadow-lg p-0"
           style="width:340px;border-radius:12px;border:1px solid #E2E8F0;overflow:hidden;margin-top:6px;">

        <div style="padding:14px 18px 12px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;">
          <span style="font-weight:700;font-size:13.5px;color:#0A2463;">
            <i class="fas fa-bell me-2" style="color:#E8A020;"></i>Notifikasi
          </span>
          <?php if ($unreadCount > 0): ?>
          <span style="background:#EEF2F7;color:#64748B;font-size:11px;font-weight:600;padding:2px 8px;border-radius:10px;">
            <?= $unreadCount ?> belum dibaca
          </span>
          <?php endif; ?>
        </div>

        <div style="max-height:300px;overflow-y:auto;" id="notifDropdown">
          <?php
          $notifs = db()->fetchAll(
              "SELECT * FROM notifications WHERE (user_id=? OR user_id IS NULL) AND (expires_at IS NULL OR expires_at > NOW()) ORDER BY created_at DESC LIMIT 6",
              [$user['id']]
          );
          ?>
          <?php if (empty($notifs)): ?>
            <div style="padding:30px;text-align:center;color:#94A3B8;">
              <i class="fas fa-bell-slash" style="font-size:24px;margin-bottom:8px;display:block;"></i>
              <span style="font-size:13px;">Tidak ada notifikasi</span>
            </div>
          <?php else: ?>
            <?php foreach ($notifs as $notif): ?>
            <?php
            $colorMap = ['info'=>'#0369A1','warning'=>'#B45309','danger'=>'#B91C1C','success'=>'#15803D'];
            $bgMap    = ['info'=>'#E0F2FE','warning'=>'#FEF3C7','danger'=>'#FEF2F2','success'=>'#DCFCE7'];
            $iconMap  = ['info'=>'fas fa-info-circle','warning'=>'fas fa-exclamation-triangle','danger'=>'fas fa-times-circle','success'=>'fas fa-check-circle'];
            $c = $colorMap[$notif['jenis']] ?? '#64748B';
            $b = $bgMap[$notif['jenis']] ?? '#F8FAFC';
            $ic= $iconMap[$notif['jenis']] ?? 'fas fa-bell';
            ?>
            <a href="<?= e($notif['url'] ?? '#') ?>"
               class="d-flex gap-3 text-decoration-none px-4 py-3 notif-item"
               style="<?= !$notif['is_read'] ? 'background:#FAFBFF;' : '' ?>border-bottom:1px solid #F1F5F9;"
               data-id="<?= $notif['id'] ?>">
              <div style="width:32px;height:32px;border-radius:8px;background:<?= $b ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
                <i class="<?= $ic ?>" style="font-size:13px;color:<?= $c ?>;"></i>
              </div>
              <div style="flex:1;min-width:0;">
                <div style="font-size:12.5px;font-weight:600;color:#1E293B;<?= !$notif['is_read'] ? '' : 'color:#64748B;' ?>">
                  <?= e($notif['judul']) ?>
                </div>
                <div style="font-size:11.5px;color:#94A3B8;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                  <?= e(truncate($notif['pesan'], 55)) ?>
                </div>
                <div style="font-size:10.5px;color:#CBD5E1;margin-top:4px;font-family:'DM Mono',monospace;">
                  <?= formatDatetime($notif['created_at']) ?>
                </div>
              </div>
              <?php if (!$notif['is_read']): ?>
              <div style="width:7px;height:7px;border-radius:50%;background:#1E5FA8;margin-top:5px;flex-shrink:0;"></div>
              <?php endif; ?>
            </a>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <div style="padding:10px 16px;border-top:1px solid #F1F5F9;text-align:center;">
          <a href="<?= BASE_URL ?>notifications" style="font-size:12.5px;font-weight:600;color:#1E5FA8;text-decoration:none;">
            Lihat semua notifikasi →
          </a>
        </div>
      </div>
    </div>

    <!-- User Dropdown -->
    <div class="dropdown">
      <button class="d-flex align-items-center gap-2 border-0 bg-transparent"
              style="cursor:pointer;padding:4px 8px;border-radius:8px;transition:background .15s;"
              data-bs-toggle="dropdown"
              onmouseover="this.style.background='#F1F5F9'"
              onmouseout="this.style.background='transparent'">
        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#1A3A7A,#0E8A7C);display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;font-weight:700;">
          <?= strtoupper(mb_substr($user['nama'], 0, 1)) ?>
        </div>
        <div class="d-none d-lg-block text-start" style="max-width:140px;">
          <div style="font-size:13px;font-weight:700;color:#0A2463;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;line-height:1.2;">
            <?= e($user['nama']) ?>
          </div>
          <div style="font-size:10.5px;color:#94A3B8;line-height:1;">
            <?= e($user['role_name']) ?>
          </div>
        </div>
        <i class="fas fa-chevron-down" style="font-size:10px;color:#94A3B8;" class="d-none d-lg-block"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow" style="border-radius:12px;border:1px solid #E2E8F0;min-width:200px;padding:8px;margin-top:4px;">
        <li>
          <div style="padding:10px 12px 8px;">
            <div style="font-size:13.5px;font-weight:700;color:#0A2463;"><?= e($user['nama']) ?></div>
            <div style="font-size:11.5px;color:#94A3B8;"><?= e($user['email']) ?></div>
            <div style="margin-top:5px;">
              <span style="background:#EEF2F7;color:#475569;font-size:10.5px;font-weight:600;padding:2px 8px;border-radius:5px;">
                <?= e($user['role_name']) ?>
              </span>
            </div>
          </div>
        </li>
        <li><hr class="dropdown-divider my-1"></li>
        <li>
          <a class="dropdown-item rounded" href="<?= BASE_URL ?>profile" style="font-size:13px;padding:8px 12px;display:flex;align-items:center;gap:10px;color:#334155;">
            <i class="fas fa-user-circle fa-sm" style="width:16px;color:#64748B;"></i> Profil Saya
          </a>
        </li>
        <li>
          <a class="dropdown-item rounded" href="<?= BASE_URL ?>profile/change-password" style="font-size:13px;padding:8px 12px;display:flex;align-items:center;gap:10px;color:#334155;">
            <i class="fas fa-key fa-sm" style="width:16px;color:#64748B;"></i> Ubah Password
          </a>
        </li>
        <?php if (hasPermission('setting.manage')): ?>
        <li>
          <a class="dropdown-item rounded" href="<?= BASE_URL ?>settings" style="font-size:13px;padding:8px 12px;display:flex;align-items:center;gap:10px;color:#334155;">
            <i class="fas fa-cog fa-sm" style="width:16px;color:#64748B;"></i> Pengaturan
          </a>
        </li>
        <?php endif; ?>
        <li><hr class="dropdown-divider my-1"></li>
        <li>
          <a class="dropdown-item rounded" href="<?= BASE_URL ?>logout" style="font-size:13px;padding:8px 12px;display:flex;align-items:center;gap:10px;color:#B91C1C;"
             onclick="return confirm('Anda yakin ingin logout?')">
            <i class="fas fa-sign-out-alt fa-sm" style="width:16px;"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>

</header>

<!-- Flash Messages -->
<?php $flash = getFlash(); ?>
<?php if (!empty($flash)): ?>
<div class="sb-toast-container" id="toastContainer">
  <?php foreach ($flash as $type => $messages): ?>
    <?php foreach ($messages as $msg): ?>
    <?php
    $colorMap2 = ['success'=>['#15803D','#DCFCE7','#BBF7D0','fa-check-circle'],
                  'error'  =>['#B91C1C','#FEF2F2','#FECACA','fa-times-circle'],
                  'warning'=>['#B45309','#FEF3C7','#FDE68A','fa-exclamation-triangle'],
                  'info'   =>['#0369A1','#E0F2FE','#BAE6FD','fa-info-circle']];
    [$tc,$bg,$bc,$ic] = $colorMap2[$type] ?? $colorMap2['info'];
    ?>
    <div class="sb-toast" style="background:<?= $bg ?>;border-color:<?= $bc ?>;">
      <i class="fas <?= $ic ?>" style="color:<?= $tc ?>;font-size:16px;margin-top:1px;flex-shrink:0;"></i>
      <div style="flex:1;">
        <div style="font-size:13.5px;font-weight:600;color:<?= $tc ?>;">
          <?= e($msg) ?>
        </div>
      </div>
      <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;padding:0;color:<?= $tc ?>;opacity:.6;font-size:14px;">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <?php endforeach; ?>
  <?php endforeach; ?>
</div>
<script>
  setTimeout(() => {
    document.querySelectorAll('.sb-toast').forEach(t => {
      t.style.transition = 'opacity .4s, transform .4s';
      t.style.opacity = '0';
      t.style.transform = 'translateX(20px)';
      setTimeout(() => t.remove(), 400);
    });
  }, 4500);
</script>
<?php endif; ?>
