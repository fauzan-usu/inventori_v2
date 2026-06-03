<?php defined('SIMBADA_APP') or die(); ?>
<?php $pageTitle = 'Dashboard'; ?>
<?php partial('head'); ?>

<div class="d-flex">
<?php partial('sidebar'); ?>
<div class="sb-main" id="sbMain">
<?php partial('topbar'); ?>

<main class="sb-content">

  <!-- ── Page Header ────────────────────────────────────────── -->
  <div class="sb-page-header fade-in-up">
    <div>
      <h1 class="sb-page-title">Dashboard</h1>
      <p class="sb-page-subtitle">
        <i class="far fa-calendar-alt me-1"></i>
        <?= formatTanggal(date('Y-m-d'), 'l, d F Y') ?> &nbsp;·&nbsp;
        Selamat datang, <strong><?= e($user['nama']) ?></strong>
      </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <button class="btn btn-sm" style="border:1.5px solid #E2E8F0;border-radius:8px;font-size:12.5px;font-weight:600;color:#475569;padding:7px 14px;" onclick="refreshStats()">
        <i class="fas fa-sync-alt me-1" id="refreshIcon"></i>Refresh
      </button>
      <?php if (hasPermission('report.export')): ?>
      <a href="<?= BASE_URL ?>reports/quick-export" class="btn btn-sm btn-sb-accent" style="padding:7px 14px;font-size:12.5px;">
        <i class="fas fa-download me-1"></i>Export Rekap
      </a>
      <?php endif; ?>
      <?php if (hasPermission('asset.create')): ?>
      <a href="<?= BASE_URL ?>assets/create" class="btn btn-sm btn-sb-primary" style="padding:7px 14px;font-size:12.5px;">
        <i class="fas fa-plus me-1"></i>Tambah Aset
      </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- ── Stat Cards (Row 1) ─────────────────────────────────── -->
  <div class="row g-3 mb-4">

    <div class="col-6 col-lg-2 fade-in-up stagger-1">
      <div class="stat-card navy">
        <div class="stat-card-icon navy"><i class="fas fa-boxes"></i></div>
        <div class="stat-card-value" id="sc-total-aset"><?= number_format($totalAset) ?></div>
        <div class="stat-card-label">Total Aset</div>
        <div class="stat-card-change" style="background:#EEF2F7;color:#475569;">
          <i class="fas fa-layer-group"></i> Terdaftar
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-2 fade-in-up stagger-2">
      <div class="stat-card blue">
        <div class="stat-card-icon blue"><i class="fas fa-coins"></i></div>
        <div class="stat-card-value" style="font-size:18px;" id="sc-total-nilai">
          <?= 'Rp&nbsp;' . number_format($totalNilai / 1000000000, 1) . ' M' ?>
        </div>
        <div class="stat-card-label">Nilai Perolehan</div>
        <div class="stat-card-change" style="background:#EEF2F7;color:#475569;">
          <i class="fas fa-chart-line"></i>
          Buku: <?= 'Rp ' . number_format($totalNilaiBuku / 1000000, 0) . ' Jt' ?>
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-2 fade-in-up stagger-3">
      <div class="stat-card teal">
        <div class="stat-card-icon teal"><i class="fas fa-hand-holding"></i></div>
        <div class="stat-card-value" id="sc-dipinjam"><?= $totalDipinjam ?></div>
        <div class="stat-card-label">Sedang Dipinjam</div>
        <?php if ($peminjaman['terlambat'] > 0): ?>
        <div class="stat-card-change" style="background:#FEF2F2;color:#B91C1C;">
          <i class="fas fa-exclamation-triangle"></i> <?= $peminjaman['terlambat'] ?> Terlambat
        </div>
        <?php else: ?>
        <div class="stat-card-change" style="background:#DCFCE7;color:#15803D;">
          <i class="fas fa-check"></i> Tepat waktu
        </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-6 col-lg-2 fade-in-up stagger-4">
      <div class="stat-card amber">
        <div class="stat-card-icon amber"><i class="fas fa-tools"></i></div>
        <div class="stat-card-value"><?= $totalRusak ?></div>
        <div class="stat-card-label">Perlu Perbaikan</div>
        <div class="stat-card-change" style="background:#FEF3C7;color:#B45309;">
          <i class="fas fa-wrench"></i> Rusak Ringan/Berat
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-2 fade-in-up stagger-5">
      <div class="stat-card green">
        <div class="stat-card-icon green"><i class="fas fa-calendar-plus"></i></div>
        <div class="stat-card-value"><?= $totalTahunIni ?></div>
        <div class="stat-card-label">Pengadaan <?= date('Y') ?></div>
        <div class="stat-card-change" style="background:#DCFCE7;color:#15803D;">
          <i class="fas fa-arrow-up"></i> Tahun ini
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-2 fade-in-up stagger-6">
      <div class="stat-card" style="border-top:3px solid #7C3AED;">
        <div class="stat-card-icon" style="background:rgba(124,58,237,.1);color:#7C3AED;"><i class="fas fa-exchange-alt"></i></div>
        <div class="stat-card-value" style="color:#7C3AED;"><?= $mutasiPending ?></div>
        <div class="stat-card-label">Mutasi Pending</div>
        <div class="stat-card-change" style="background:#F3F4F6;color:#6B7280;">
          <i class="fas fa-clock"></i> Menunggu
        </div>
      </div>
    </div>

  </div>

  <!-- ── Peminjaman Alert Banner (jika ada yg terlambat) ───────── -->
  <?php if ($peminjaman['terlambat'] > 0): ?>
  <div class="fade-in-up mb-4"
       style="background:linear-gradient(135deg,#FEF2F2,#FFF5F5);border:1px solid #FECACA;border-radius:12px;padding:14px 20px;display:flex;align-items:center;gap:14px;">
    <div style="width:40px;height:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <i class="fas fa-exclamation-triangle" style="color:#DC2626;font-size:16px;"></i>
    </div>
    <div style="flex:1;">
      <div style="font-size:13.5px;font-weight:700;color:#B91C1C;">
        Terdapat <?= $peminjaman['terlambat'] ?> aset yang belum dikembalikan melewati batas waktu
      </div>
      <div style="font-size:12px;color:#EF4444;margin-top:2px;">
        Segera tindak lanjuti agar tidak mengganggu inventaris aset daerah.
      </div>
    </div>
    <a href="<?= BASE_URL ?>borrowings?filter=terlambat"
       style="font-size:12.5px;font-weight:700;color:#B91C1C;text-decoration:none;white-space:nowrap;border:1px solid #FECACA;padding:6px 14px;border-radius:7px;background:#FFF;">
      Lihat Detail →
    </a>
  </div>
  <?php endif; ?>

  <!-- ── Charts Row ─────────────────────────────────────────── -->
  <div class="row g-3 mb-4">

    <!-- Chart: Trend Pengadaan (Bar) -->
    <div class="col-12 col-xl-7 fade-in-up">
      <div class="sb-card h-100">
        <div class="sb-card-header">
          <h3 class="sb-card-title">
            <span class="icon" style="background:#EEF2F7;color:#0A2463;">
              <i class="fas fa-chart-bar fa-xs"></i>
            </span>
            Trend Pengadaan Aset
          </h3>
          <div class="d-flex gap-2">
            <span style="font-size:11px;color:#94A3B8;background:#F8FAFC;padding:3px 10px;border-radius:6px;border:1px solid #E2E8F0;">
              5 Tahun Terakhir
            </span>
          </div>
        </div>
        <div class="sb-card-body">
          <canvas id="chartTrend" height="200"></canvas>
        </div>
      </div>
    </div>

    <!-- Chart: Kondisi Aset (Doughnut) -->
    <div class="col-12 col-xl-5 fade-in-up stagger-2">
      <div class="sb-card h-100">
        <div class="sb-card-header">
          <h3 class="sb-card-title">
            <span class="icon" style="background:#FEF3C7;color:#B45309;">
              <i class="fas fa-chart-pie fa-xs"></i>
            </span>
            Kondisi Aset
          </h3>
        </div>
        <div class="sb-card-body">
          <div style="position:relative;height:180px;margin-bottom:16px;">
            <canvas id="chartCondition"></canvas>
          </div>
          <!-- Legend kondisi -->
          <div class="d-flex flex-wrap gap-2 justify-content-center">
            <?php foreach ($byCondition as $cond): ?>
            <?php
            $legColors = ['B'=>'#15803D','RR'=>'#D97706','RB'=>'#DC2626','H'=>'#374151','NF'=>'#94A3B8'];
            $lc = $legColors[$cond['kode_kondisi']] ?? '#94A3B8';
            ?>
            <div style="display:flex;align-items:center;gap:5px;">
              <span style="width:10px;height:10px;border-radius:3px;background:<?= $lc ?>;flex-shrink:0;"></span>
              <span style="font-size:11.5px;color:#64748B;"><?= e($cond['nama_kondisi']) ?></span>
              <span style="font-size:11.5px;font-weight:700;color:#334155;">(<?= $cond['jumlah'] ?>)</span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- ── Kategori + Aktivitas Row ──────────────────────────── -->
  <div class="row g-3 mb-4">

    <!-- Distribusi per Kategori -->
    <div class="col-12 col-lg-5 fade-in-up">
      <div class="sb-card h-100">
        <div class="sb-card-header">
          <h3 class="sb-card-title">
            <span class="icon" style="background:#E0F2FE;color:#0369A1;">
              <i class="fas fa-layer-group fa-xs"></i>
            </span>
            Aset per Kategori
          </h3>
          <a href="<?= BASE_URL ?>reports/by-category" style="font-size:12px;color:#1E5FA8;font-weight:600;text-decoration:none;">
            Detail →
          </a>
        </div>
        <div class="sb-card-body p-0">
          <?php foreach ($byCategory as $cat): ?>
          <?php $pct = $totalAset > 0 ? round(($cat['jumlah'] / $totalAset) * 100) : 0; ?>
          <div style="padding:12px 20px;border-bottom:1px solid #F1F5F9;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
              <div style="display:flex;align-items:center;gap:8px;">
                <span style="width:8px;height:8px;border-radius:2px;background:<?= e($cat['warna'] ?: '#0A2463') ?>;flex-shrink:0;"></span>
                <span style="font-size:13px;font-weight:500;color:#334155;"><?= e($cat['nama_kategori']) ?></span>
              </div>
              <div style="text-align:right;">
                <span style="font-size:13px;font-weight:700;color:#0A2463;"><?= number_format($cat['jumlah']) ?></span>
                <span style="font-size:11px;color:#94A3B8;margin-left:4px;"><?= $pct ?>%</span>
              </div>
            </div>
            <div style="height:5px;background:#F1F5F9;border-radius:3px;overflow:hidden;">
              <div style="height:100%;width:<?= $pct ?>%;background:<?= e($cat['warna'] ?: '#0A2463') ?>;border-radius:3px;transition:width .6s ease;"></div>
            </div>
            <div style="font-size:11px;color:#94A3B8;margin-top:4px;">
              Nilai: <?= formatRupiah((float)$cat['total_nilai']) ?>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (empty($byCategory)): ?>
          <div style="padding:40px;text-align:center;color:#94A3B8;">
            <i class="fas fa-inbox" style="font-size:28px;margin-bottom:8px;display:block;"></i>
            <span style="font-size:13px;">Belum ada data kategori</span>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Timeline Aktivitas -->
    <div class="col-12 col-lg-7 fade-in-up stagger-2">
      <div class="sb-card h-100">
        <div class="sb-card-header">
          <h3 class="sb-card-title">
            <span class="icon" style="background:#F3F4F6;color:#4B5563;">
              <i class="fas fa-history fa-xs"></i>
            </span>
            Aktivitas Terbaru
          </h3>
          <a href="<?= BASE_URL ?>audit/activity-log" style="font-size:12px;color:#1E5FA8;font-weight:600;text-decoration:none;">
            Semua Log →
          </a>
        </div>
        <div class="sb-card-body">
          <?php if (empty($aktivitasTerbaru)): ?>
          <div style="text-align:center;padding:30px 0;color:#94A3B8;">
            <i class="fas fa-clipboard-list" style="font-size:28px;display:block;margin-bottom:8px;"></i>
            <span style="font-size:13px;">Belum ada aktivitas tercatat</span>
          </div>
          <?php else: ?>
          <div class="timeline">
            <?php foreach ($aktivitasTerbaru as $act): ?>
            <?php
            $iconAct = ['login'=>'fa-sign-in-alt','logout'=>'fa-sign-out-alt','created'=>'fa-plus','updated'=>'fa-edit',
                       'deleted'=>'fa-trash','mutasi'=>'fa-exchange-alt','pinjam'=>'fa-hand-holding','kembali'=>'fa-undo'];
            $colorAct= ['login'=>'#15803D','logout'=>'#6B7280','created'=>'#1E5FA8','updated'=>'#B45309',
                       'deleted'=>'#DC2626','mutasi'=>'#7C3AED','pinjam'=>'#0369A1','kembali'=>'#15803D'];
            $ia = 'fa-circle';
            foreach ($iconAct as $k => $v) {
                if (str_contains(strtolower($act['aksi']), $k)) { $ia = $v; break; }
            }
            $ca = '#64748B';
            foreach ($colorAct as $k => $v) {
                if (str_contains(strtolower($act['aksi']), $k)) { $ca = $v; break; }
            }
            ?>
            <div class="timeline-item">
              <div class="timeline-dot" style="border-color:<?= $ca ?>20;background:<?= $ca ?>0F;">
                <i class="fas <?= $ia ?>" style="color:<?= $ca ?>;font-size:10px;"></i>
              </div>
              <div class="timeline-content">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;">
                  <div>
                    <span style="font-size:12.5px;font-weight:600;color:#334155;"><?= e($act['user_nama'] ?? 'Sistem') ?></span>
                    <span style="font-size:12.5px;color:#64748B;"> — <?= e($act['deskripsi'] ?: ucfirst($act['aksi'])) ?></span>
                  </div>
                  <span class="timeline-time" style="white-space:nowrap;">
                    <?php
                    $diffSec  = time() - strtotime($act['created_at']);
                    if ($diffSec < 60)       echo $diffSec . 'd';
                    elseif ($diffSec < 3600) echo round($diffSec/60) . 'm';
                    elseif ($diffSec < 86400)echo round($diffSec/3600) . 'j';
                    else                     echo formatTanggal(substr($act['created_at'],0,10), 'd/m');
                    ?>
                  </span>
                </div>
                <div style="font-size:11px;color:#94A3B8;margin-top:2px;font-family:'DM Mono',monospace;">
                  <?= strtoupper($act['modul']) ?>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>

  <!-- ── Tabel Aset Terbaru ─────────────────────────────────── -->
  <div class="sb-card fade-in-up mb-4">
    <div class="sb-card-header">
      <h3 class="sb-card-title">
        <span class="icon" style="background:#EEF2F7;color:#0A2463;">
          <i class="fas fa-list fa-xs"></i>
        </span>
        Aset Terbaru Ditambahkan
      </h3>
      <a href="<?= BASE_URL ?>assets" class="btn btn-sm" style="font-size:12px;border:1px solid #E2E8F0;border-radius:7px;padding:5px 12px;color:#475569;font-weight:600;text-decoration:none;">
        Lihat Semua <i class="fas fa-arrow-right ms-1" style="font-size:10px;"></i>
      </a>
    </div>
    <div class="sb-card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0" style="font-size:13px;">
          <thead>
            <tr style="background:#F8FAFC;">
              <th style="padding:12px 20px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;white-space:nowrap;">Barang</th>
              <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Kategori</th>
              <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Lokasi</th>
              <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Kondisi</th>
              <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;text-align:right;">Nilai</th>
              <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;text-align:center;">Status</th>
              <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;"></th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($asetTerbaru)): ?>
            <tr>
              <td colspan="7" style="text-align:center;padding:40px;color:#94A3B8;">
                <i class="fas fa-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                Belum ada data aset. <a href="<?= BASE_URL ?>assets/create" style="color:#1E5FA8;">Tambah aset pertama</a>
              </td>
            </tr>
            <?php else: ?>
            <?php foreach ($asetTerbaru as $aset): ?>
            <tr style="transition:background .1s;">
              <td style="padding:12px 20px;vertical-align:middle;">
                <div style="display:flex;align-items:center;gap:12px;">
                  <div class="asset-thumb">
                    <?php if ($aset['foto_utama']): ?>
                      <img src="<?= UPLOAD_URL . e($aset['foto_utama']) ?>" alt="">
                    <?php else: ?>
                      <i class="fas fa-box"></i>
                    <?php endif; ?>
                  </div>
                  <div>
                    <div style="font-weight:600;color:#1E293B;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                      <?= e($aset['nama_barang']) ?>
                    </div>
                    <div class="asset-nomor"><?= e($aset['nomor_register']) ?></div>
                  </div>
                </div>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;color:#64748B;">
                <?= e($aset['nama_kategori']) ?>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;color:#64748B;font-size:12.5px;">
                <?= $aset['nama_ruangan'] ? e($aset['nama_ruangan']) . '<br><span style="color:#CBD5E1;">' . e($aset['nama_lokasi']) . '</span>' : '<span style="color:#CBD5E1;">—</span>' ?>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;">
                <?= badgeKondisi($aset['kode_kondisi'], $aset['nama_kondisi']) ?>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;text-align:right;font-family:'DM Mono',monospace;font-size:12px;color:#334155;white-space:nowrap;">
                <?= formatRupiah((float)$aset['harga_perolehan']) ?>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
                <?= badgeStatus($aset['status_aset']) ?>
              </td>
              <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
                <a href="<?= BASE_URL ?>assets/detail/<?= $aset['id'] ?>"
                   style="width:30px;height:30px;border-radius:7px;background:#F1F5F9;display:inline-flex;align-items:center;justify-content:center;color:#64748B;text-decoration:none;transition:all .15s;"
                   onmouseover="this.style.background='#E0E7FF';this.style.color='#3730A3'"
                   onmouseout="this.style.background='#F1F5F9';this.style.color='#64748B'"
                   title="Detail">
                  <i class="fas fa-eye fa-xs"></i>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ── Top OPD (Super Admin Only) ────────────────────────── -->
  <?php if (!empty($topOpd)): ?>
  <div class="sb-card fade-in-up mb-4">
    <div class="sb-card-header">
      <h3 class="sb-card-title">
        <span class="icon" style="background:#F0FDF4;color:#15803D;">
          <i class="fas fa-building fa-xs"></i>
        </span>
        Top 5 OPD — Nilai Aset Tertinggi
      </h3>
    </div>
    <div class="sb-card-body p-0">
      <?php foreach ($topOpd as $i => $opd): ?>
      <?php $pct = ($topOpd[0]['total_nilai'] > 0) ? round(($opd['total_nilai'] / $topOpd[0]['total_nilai']) * 100) : 0; ?>
      <div style="display:flex;align-items:center;gap:16px;padding:14px 22px;border-bottom:1px solid #F1F5F9;">
        <div style="width:28px;height:28px;border-radius:8px;background:<?= ['#0A2463','#1E5FA8','#0E8A7C','#B45309','#7C3AED'][$i] ?>;display:flex;align-items:center;justify-content:center;color:white;font-size:12px;font-weight:800;flex-shrink:0;">
          <?= $i+1 ?>
        </div>
        <div style="flex:1;min-width:0;">
          <div style="font-size:13px;font-weight:600;color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
            <?= e($opd['nama_opd']) ?>
          </div>
          <div style="height:5px;background:#F1F5F9;border-radius:3px;margin-top:5px;overflow:hidden;">
            <div style="height:100%;width:<?= $pct ?>%;background:<?= ['#0A2463','#1E5FA8','#0E8A7C','#B45309','#7C3AED'][$i] ?>;border-radius:3px;"></div>
          </div>
        </div>
        <div style="text-align:right;flex-shrink:0;">
          <div style="font-size:13px;font-weight:700;color:#0A2463;font-family:'DM Mono',monospace;"><?= formatRupiah((float)$opd['total_nilai']) ?></div>
          <div style="font-size:11px;color:#94A3B8;"><?= number_format($opd['jumlah_aset']) ?> aset</div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

</main>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script src="<?= ASSET_URL ?>js/simbada.js"></script>
<script>
// ── Data dari PHP → JS ─────────────────────────────────────────
const trendData = <?= json_encode(array_values($trendPerolehan)) ?>;
const condData  = <?= json_encode(array_values($byCondition)) ?>;

// ── Chart: Trend Pengadaan (Bar) ───────────────────────────────
(function() {
  const labels = trendData.map(d => d.tahun);
  const counts = trendData.map(d => parseInt(d.jumlah_aset));
  const values = trendData.map(d => parseFloat(d.total_nilai) / 1000000);

  const ctx = document.getElementById('chartTrend');
  if (!ctx) return;

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [
        {
          label: 'Jumlah Aset',
          data: counts,
          backgroundColor: 'rgba(10,36,99,.85)',
          borderRadius: 6,
          borderSkipped: false,
          yAxisID: 'y',
        },
        {
          label: 'Nilai (Juta Rp)',
          data: values,
          type: 'line',
          borderColor: '#E8A020',
          backgroundColor: 'rgba(232,160,32,.1)',
          borderWidth: 2.5,
          pointBackgroundColor: '#E8A020',
          pointRadius: 4,
          tension: .3,
          fill: true,
          yAxisID: 'y2',
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: {
          labels: { font: { family: 'Plus Jakarta Sans', size: 12 }, boxWidth: 12, boxHeight: 12 }
        },
        tooltip: {
          callbacks: {
            label: ctx => ctx.datasetIndex === 0
              ? ` ${ctx.parsed.y.toLocaleString('id-ID')} aset`
              : ` Rp ${ctx.parsed.y.toFixed(1)} Jt`
          }
        }
      },
      scales: {
        x: { grid: { display: false }, ticks: { font: { family: 'Plus Jakarta Sans', size: 12 } } },
        y: {
          position: 'left', grid: { color: '#F1F5F9' },
          ticks: { font: { family: 'DM Mono', size: 11 } }
        },
        y2: {
          position: 'right', grid: { display: false },
          ticks: { font: { family: 'DM Mono', size: 11 }, callback: v => 'Rp'+v.toFixed(0)+'Jt' }
        }
      }
    }
  });
})();

// ── Chart: Kondisi Aset (Doughnut) ─────────────────────────────
(function() {
  const colorMap = { B:'#15803D', RR:'#D97706', RB:'#DC2626', H:'#374151', NF:'#94A3B8' };
  const labels   = condData.map(d => d.nama_kondisi);
  const data     = condData.map(d => parseInt(d.jumlah));
  const colors   = condData.map(d => colorMap[d.kode_kondisi] || '#94A3B8');

  const ctx = document.getElementById('chartCondition');
  if (!ctx) return;

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels,
      datasets: [{ data, backgroundColor: colors, borderWidth: 2, borderColor: '#fff', hoverOffset: 6 }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '68%',
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => ` ${ctx.label}: ${ctx.parsed.toLocaleString('id-ID')} aset`
          }
        }
      }
    }
  });
})();

// ── Refresh Dashboard Stats via AJAX ───────────────────────────
function refreshStats() {
  const icon = document.getElementById('refreshIcon');
  icon.classList.add('fa-spin');

  fetch('<?= BASE_URL ?>dashboard/stats', {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
  .then(r => r.json())
  .then(d => {
    if (d.success) {
      document.getElementById('sc-total-aset').textContent = d.data.total_aset.toLocaleString('id-ID');
      document.getElementById('sc-dipinjam').textContent   = d.data.dipinjam;
    }
  })
  .catch(console.error)
  .finally(() => icon.classList.remove('fa-spin'));
}

// ── Mark notifikasi dibaca saat diklik ─────────────────────────
document.querySelectorAll('.notif-item').forEach(el => {
  el.addEventListener('click', function() {
    const id = this.dataset.id;
    if (id) {
      fetch(`<?= BASE_URL ?>notifications/mark-read/${id}`, {
        method: 'POST',
        headers: { 'X-CSRF-Token': document.querySelector('meta[name=csrf-token]').content }
      });
    }
  });
});

// Auto-refresh setiap 5 menit
setInterval(refreshStats, 300000);
</script>

<?php partial('footer'); ?>
