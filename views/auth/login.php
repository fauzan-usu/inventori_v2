<?php defined('SIMBADA_APP') or die(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= csrfToken() ?>">
  <title>Login — <?= APP_NAME ?> | <?= APP_INSTANSI ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="<?= ASSET_URL ?>css/simbada.css">

  <style>
    body { background: #F4F6FB; font-family: 'Plus Jakarta Sans', sans-serif; }

    /* Ilustrasi SVG dekoratif */
    .deco-circle {
      position: absolute;
      border-radius: 50%;
      background: rgba(255,255,255,.04);
      border: 1px solid rgba(255,255,255,.06);
    }

    .stat-pill {
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.12);
      backdrop-filter: blur(8px);
      border-radius: 12px;
      padding: 14px 18px;
      display: flex;
      align-items: center;
      gap: 12px;
      color: white;
      margin-bottom: 12px;
      animation: slideRight .5s ease both;
    }

    @keyframes slideRight {
      from { opacity: 0; transform: translateX(-20px); }
      to   { opacity: 1; transform: translateX(0); }
    }

    .stat-pill .val { font-size: 22px; font-weight: 800; line-height: 1; }
    .stat-pill .lbl { font-size: 11.5px; color: rgba(255,255,255,.6); margin-top: 2px; }
    .stat-pill .ico { width: 40px; height: 40px; border-radius: 10px; background: rgba(232,160,32,.2); display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }

    .login-box .form-control:focus { border-left: none !important; }

    .btn-login {
      background: linear-gradient(135deg, #0A2463 0%, #1A3A7A 100%);
      color: white;
      border: none;
      padding: 12px;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: .5px;
      border-radius: 10px;
      transition: all .2s ease;
      position: relative;
      overflow: hidden;
    }

    .btn-login::before {
      content: '';
      position: absolute;
      top: 0; left: -100%;
      width: 100%; height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,.1), transparent);
      transition: left .4s;
    }

    .btn-login:hover::before { left: 100%; }
    .btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(10,36,99,.4); color: white; }
    .btn-login:active { transform: translateY(0); }

    .login-form-side { animation: fadeUp .5s ease both; }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .password-toggle {
      cursor: pointer;
      background: var(--sb-gray-50, #F8FAFC);
      border: 1.5px solid #E2E8F0;
      border-left: none;
      color: #94A3B8;
      padding: 0 14px;
      border-radius: 0 6px 6px 0;
      transition: color .15s;
    }
    .password-toggle:hover { color: #0A2463; }

    .login-divider {
      display: flex; align-items: center; gap: 12px;
      color: #94A3B8; font-size: 12px; margin: 16px 0;
    }
    .login-divider::before, .login-divider::after {
      content: ''; flex: 1; height: 1px; background: #E2E8F0;
    }

    .error-alert {
      background: #FEF2F2;
      border: 1px solid #FECACA;
      border-radius: 8px;
      padding: 12px 16px;
      font-size: 13px;
      color: #B91C1C;
      display: flex;
      align-items: flex-start;
      gap: 10px;
      animation: shakeX .4s ease;
    }

    @keyframes shakeX {
      0%,100% { transform: translateX(0); }
      25%      { transform: translateX(-6px); }
      75%      { transform: translateX(6px); }
    }

    .logo-seal {
      width: 70px; height: 70px;
      background: rgba(232,160,32,.15);
      border: 2px solid rgba(232,160,32,.3);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 28px; font-weight: 900;
      color: #E8A020;
      margin: 0 auto 20px;
      letter-spacing: 1px;
    }

    /* Input group focus fix */
    .input-group:focus-within .input-group-text {
      border-color: #1E5FA8;
    }
    .input-group:focus-within .form-control {
      border-color: #1E5FA8;
    }
  </style>
</head>

<body>
<div class="login-wrapper">

  <!-- ── Panel Kiri: Visual & Info ──────────────────────────────────── -->
  <div class="login-visual" style="width:44%;">
    <div class="login-visual-grid"></div>

    <!-- Lingkaran dekoratif -->
    <div class="deco-circle" style="width:300px;height:300px;top:-80px;left:-80px;"></div>
    <div class="deco-circle" style="width:200px;height:200px;bottom:100px;right:-60px;"></div>
    <div class="deco-circle" style="width:120px;height:120px;bottom:-30px;left:50px;"></div>

    <div style="position:relative;z-index:2;width:100%;max-width:340px;">
      <!-- Seal / Logo -->
      <div class="logo-seal">SB</div>

      <h1 style="font-size:28px;font-weight:800;color:#fff;letter-spacing:-.5px;margin-bottom:4px;text-align:center;">
        SIMBADA
      </h1>
      <p style="text-align:center;color:rgba(255,255,255,.5);font-size:11.5px;letter-spacing:1.2px;text-transform:uppercase;margin-bottom:40px;">
        Sistem Informasi Manajemen Barang Daerah
      </p>

      <!-- Stat Pills -->
      <div class="stat-pill" style="animation-delay:.1s;">
        <div class="ico"><i class="fas fa-boxes" style="color:#E8A020;"></i></div>
        <div>
          <div class="val" id="stat-total">—</div>
          <div class="lbl">Total Aset Terdaftar</div>
        </div>
      </div>
      <div class="stat-pill" style="animation-delay:.2s;">
        <div class="ico" style="background:rgba(14,138,124,.2);"><i class="fas fa-building" style="color:#4AE3C8;"></i></div>
        <div>
          <div class="val" id="stat-opd">—</div>
          <div class="lbl">OPD / Instansi Terdaftar</div>
        </div>
      </div>
      <div class="stat-pill" style="animation-delay:.3s;">
        <div class="ico" style="background:rgba(255,255,255,.08);"><i class="fas fa-users" style="color:rgba(255,255,255,.7);"></i></div>
        <div>
          <div class="val" id="stat-users">—</div>
          <div class="lbl">Pengguna Aktif</div>
        </div>
      </div>

      <div style="margin-top:40px;padding-top:24px;border-top:1px solid rgba(255,255,255,.08);">
        <p style="color:rgba(255,255,255,.35);font-size:11px;text-align:center;margin:0;">
          <i class="fas fa-shield-alt" style="margin-right:5px;color:#E8A020;"></i>
          Sistem terproteksi dengan enkripsi SSL & CSRF Protection
        </p>
      </div>
    </div>
  </div>

  <!-- ── Panel Kanan: Form Login ─────────────────────────────────────── -->
  <div class="login-form-side">
    <div class="login-box">

      <!-- Header Form -->
      <div style="margin-bottom:36px;">
        <div style="display:inline-flex;align-items:center;gap:8px;background:#EEF2F7;padding:6px 14px;border-radius:20px;margin-bottom:20px;">
          <span style="width:7px;height:7px;background:#15803D;border-radius:50%;display:inline-block;"></span>
          <span style="font-size:11px;font-weight:600;color:#334155;letter-spacing:.5px;">SISTEM AKTIF</span>
        </div>
        <h2 style="font-size:26px;font-weight:800;color:#0A2463;letter-spacing:-.5px;margin-bottom:6px;">
          Selamat Datang
        </h2>
        <p style="color:#64748B;font-size:13.5px;margin:0;">
          Masuk dengan akun Anda untuk mengakses sistem inventaris daerah.
        </p>
      </div>

      <?php if ($error): ?>
      <div class="error-alert mb-4">
        <i class="fas fa-exclamation-circle" style="margin-top:1px;flex-shrink:0;"></i>
        <span><?= e($error) ?></span>
      </div>
      <?php endif; ?>

      <?php foreach (getFlash() as $type => $msgs): foreach ($msgs as $msg): ?>
      <div class="alert alert-<?= $type === 'success' ? 'success' : ($type === 'info' ? 'info' : 'warning') ?> alert-dismissible d-flex align-items-center gap-2 py-2 px-3 mb-4" style="font-size:13px;border-radius:8px;">
        <i class="fas fa-<?= $type === 'success' ? 'check-circle' : 'info-circle' ?>"></i>
        <?= e($msg) ?>
        <button type="button" class="btn-close btn-close-sm ms-auto" data-bs-dismiss="alert"></button>
      </div>
      <?php endforeach; endforeach; ?>

      <!-- Form -->
      <form method="POST" action="" id="loginForm" novalidate>
        <?= csrfField() ?>

        <div class="mb-3">
          <label class="form-label">
            <span style="font-size:12px;font-weight:700;color:#475569;letter-spacing:.3px;text-transform:uppercase;">Username / Email</span>
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-user fa-sm"></i></span>
            <input type="text" name="username" id="username"
              class="form-control"
              placeholder="Masukkan username atau email"
              value="<?= e($username) ?>"
              autocomplete="username"
              autofocus required>
          </div>
        </div>

        <div class="mb-4">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span style="font-size:12px;font-weight:700;color:#475569;letter-spacing:.3px;text-transform:uppercase;">Password</span>
            <a href="<?= BASE_URL ?>forgot-password" style="font-size:12px;color:#1E5FA8;font-weight:500;text-decoration:none;">
              Lupa password?
            </a>
          </div>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-lock fa-sm"></i></span>
            <input type="password" name="password" id="password"
              class="form-control"
              placeholder="Masukkan password"
              autocomplete="current-password"
              required>
            <button type="button" class="password-toggle" onclick="togglePassword()" title="Tampilkan/sembunyikan password">
              <i class="fas fa-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4">
          <div class="form-check" style="margin:0;">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
            <label class="form-check-label" for="remember" style="font-size:13px;color:#64748B;">
              Ingat saya selama <?= SESSION_LIFETIME ?> menit
            </label>
          </div>
        </div>

        <button type="submit" class="btn btn-login w-100" id="btnLogin">
          <span id="btnText"><i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem</span>
          <span id="btnLoading" style="display:none;">
            <span class="sb-spinner me-2" style="width:16px;height:16px;border-width:2px;"></span>Memproses...
          </span>
        </button>
      </form>

      <div class="login-divider">Informasi Akses Default</div>

      <!-- Akun Demo -->
      <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;padding:14px 16px;">
        <p style="font-size:11.5px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;">
          <i class="fas fa-info-circle me-1" style="color:#1E5FA8;"></i>Akun Demo
        </p>
        <div class="d-flex flex-wrap gap-2">
          <?php
          $demoAccounts = [
            ['superadmin', 'Super Admin', '#0A2463'],
            ['admin.bkad', 'Admin OPD', '#1E5FA8'],
            ['operator.diknas', 'Operator', '#0E8A7C'],
            ['pimpinan.bkad', 'Pimpinan', '#B45309'],
          ];
          foreach ($demoAccounts as [$user_val, $label, $color]):
          ?>
          <button type="button"
            class="btn btn-sm"
            style="font-size:11px;padding:4px 10px;border-radius:6px;border:1px solid <?= $color ?>20;background:<?= $color ?>0D;color:<?= $color ?>;font-weight:600;"
            onclick="fillDemo('<?= $user_val ?>')">
            <?= $label ?>
          </button>
          <?php endforeach; ?>
        </div>
        <p style="font-size:11px;color:#94A3B8;margin-top:8px;margin-bottom:0;">
          Password semua akun demo: <code style="background:#E2E8F0;padding:1px 5px;border-radius:3px;font-size:11px;">Admin@1234</code>
        </p>
      </div>

      <!-- Footer -->
      <p style="text-align:center;font-size:11px;color:#94A3B8;margin-top:24px;margin-bottom:0;">
        <?= APP_FULL_NAME ?> v<?= APP_VERSION ?> &copy; <?= date('Y') ?> <?= APP_INSTANSI ?>
      </p>

    </div>
  </div>

</div><!-- .login-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle visibility password
function togglePassword() {
  const input = document.getElementById('password');
  const icon  = document.getElementById('eyeIcon');
  if (input.type === 'password') {
    input.type = 'text';
    icon.className = 'fas fa-eye-slash';
  } else {
    input.type = 'password';
    icon.className = 'fas fa-eye';
  }
}

// Isi akun demo
function fillDemo(username) {
  document.getElementById('username').value = username;
  document.getElementById('password').value = 'Admin@1234';
  document.getElementById('username').focus();
}

// Loading state saat submit
document.getElementById('loginForm').addEventListener('submit', function(e) {
  const btn = document.getElementById('btnLogin');
  const txt = document.getElementById('btnText');
  const ldr = document.getElementById('btnLoading');

  // Validasi dasar sebelum submit
  const username = document.getElementById('username').value.trim();
  const password = document.getElementById('password').value;

  if (!username || !password) {
    e.preventDefault();
    return;
  }

  btn.disabled = true;
  txt.style.display = 'none';
  ldr.style.display = 'inline-flex';

  // Re-enable setelah 10 detik (failsafe)
  setTimeout(() => {
    btn.disabled = false;
    txt.style.display = 'inline';
    ldr.style.display = 'none';
  }, 10000);
});

// Load statistik dari API (tanpa login)
window.addEventListener('DOMContentLoaded', () => {
  fetch('<?= BASE_URL ?>api/public-stats')
    .then(r => r.json())
    .then(d => {
      if (d.success) {
        animateCount('stat-total', d.data.total_aset);
        animateCount('stat-opd',   d.data.total_opd);
        animateCount('stat-users', d.data.total_users);
      }
    })
    .catch(() => {
      document.getElementById('stat-total').textContent = '—';
      document.getElementById('stat-opd').textContent   = '—';
      document.getElementById('stat-users').textContent = '—';
    });
});

function animateCount(id, target) {
  const el   = document.getElementById(id);
  const dur  = 1200;
  const step = 16;
  const inc  = target / (dur / step);
  let   curr = 0;
  const t = setInterval(() => {
    curr += inc;
    if (curr >= target) { curr = target; clearInterval(t); }
    el.textContent = Math.floor(curr).toLocaleString('id-ID');
  }, step);
}
</script>
</body>
</html>
