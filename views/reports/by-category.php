<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>

<div class="d-flex">
<?php partial('sidebar'); ?>
<div class="sb-main" id="sbMain">
<?php partial('topbar'); ?>

<main class="sb-content">

  <div class="sb-page-header fade-in-up">
    <div>
      <h1 class="sb-page-title">Laporan per Kategori</h1>
      <p class="sb-page-subtitle">
        Rekap aset berdasarkan kategori barang &mdash; total
        <strong><?= number_format($total['jumlah_barang']) ?></strong> barang,
        nilai perolehan <strong><?= formatRupiah((float)$total['total_nilai']) ?></strong>
      </p>
    </div>
    <div class="d-flex gap-2">
      <a href="?export=csv" class="btn btn-sm btn-sb-accent" style="padding:7px 16px;font-size:12.5px;">
        <i class="fas fa-file-excel me-1"></i>Export CSV
      </a>
      <button onclick="window.print()" class="btn btn-sm" style="border:1.5px solid #E2E8F0;padding:7px 14px;font-size:12.5px;font-weight:600;color:#475569;border-radius:8px;">
        <i class="fas fa-print me-1"></i>Print
      </button>
      <a href="<?= BASE_URL ?>reports" class="btn btn-sm" style="border:1.5px solid #E2E8F0;padding:7px 14px;font-size:12.5px;font-weight:600;color:#475569;border-radius:8px;">
        <i class="fas fa-arrow-left me-1"></i>Kembali
      </a>
    </div>
  </div>

  <!-- Ringkasan Nilai -->
  <div class="row g-3 mb-4 fade-in-up">
    <?php foreach ([
      ['Total Barang',    $total['jumlah_barang'],   'fas fa-boxes',    '#0A2463','#EEF2F7', false],
      ['Total Unit',      $total['total_unit'],       'fas fa-cubes',    '#1E5FA8','#E0F2FE', false],
      ['Nilai Perolehan', $total['total_nilai'],      'fas fa-coins',    '#15803D','#DCFCE7', true],
      ['Nilai Buku',      $total['total_nilai_buku'], 'fas fa-calculator','#B45309','#FEF3C7', true],
    ] as [$lbl,$val,$ico,$c,$bg,$isRupiah]): ?>
    <div class="col-6 col-md-3">
      <div class="sb-card" style="padding:18px 20px;">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:42px;height:42px;border-radius:10px;background:<?= $bg ?>;display:flex;align-items:center;justify-content:center;">
            <i class="<?= $ico ?>" style="color:<?= $c ?>;font-size:17px;"></i>
          </div>
          <div>
            <div style="font-size:<?= $isRupiah?'15':'22' ?>px;font-weight:800;color:<?= $c ?>;line-height:1;<?= $isRupiah?'font-family:\'DM Mono\',monospace;':'' ?>">
              <?= $isRupiah ? formatRupiah((float)$val) : number_format((float)$val) ?>
            </div>
            <div style="font-size:11.5px;color:#64748B;margin-top:3px;"><?= $lbl ?></div>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="row g-3 mb-4">

    <!-- Chart Doughnut -->
    <div class="col-12 col-lg-4 fade-in-up">
      <div class="sb-card h-100">
        <div class="sb-card-header">
          <h3 class="sb-card-title">
            <span class="icon" style="background:#EEF2F7;color:#0A2463;"><i class="fas fa-chart-pie fa-xs"></i></span>
            Distribusi Aset
          </h3>
        </div>
        <div class="sb-card-body">
          <div style="position:relative;height:220px;">
            <canvas id="chartKategori"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Top 5 Nilai Tertinggi -->
    <div class="col-12 col-lg-8 fade-in-up stagger-1">
      <div class="sb-card h-100">
        <div class="sb-card-header">
          <h3 class="sb-card-title">
            <span class="icon" style="background:#FEF3C7;color:#B45309;"><i class="fas fa-trophy fa-xs"></i></span>
            Top Kategori — Nilai Tertinggi
          </h3>
        </div>
        <div class="sb-card-body p-0">
          <?php
          $topRows    = array_slice($rows, 0, 6);
          $maxNilai   = !empty($topRows) ? (float)$topRows[0]['total_nilai'] : 1;
          foreach ($topRows as $i => $r):
            $pct = $maxNilai > 0 ? round(($r['total_nilai'] / $maxNilai) * 100) : 0;
            $barColors = ['#0A2463','#1E5FA8','#0E8A7C','#B45309','#7C3AED','#B91C1C'];
            $bc = $barColors[$i % count($barColors)];
          ?>
          <div style="padding:13px 22px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;gap:14px;">
            <div style="width:28px;height:28px;border-radius:8px;background:<?= $bc ?>;color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;flex-shrink:0;">
              <?= $i+1 ?>
            </div>
            <div style="flex:1;min-width:0;">
              <div style="display:flex;justify-content:space-between;margin-bottom:5px;">
                <span style="font-size:13px;font-weight:600;color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:200px;">
                  <?= e($r['nama_kategori']) ?>
                </span>
                <span style="font-size:12px;font-family:'DM Mono',monospace;color:#0A2463;font-weight:700;flex-shrink:0;margin-left:8px;">
                  <?= formatRupiah((float)$r['total_nilai']) ?>
                </span>
              </div>
              <div style="height:6px;background:#F1F5F9;border-radius:3px;overflow:hidden;">
                <div style="height:100%;width:<?= $pct ?>%;background:<?= $bc ?>;border-radius:3px;transition:width .6s ease;"></div>
              </div>
              <div style="font-size:11px;color:#94A3B8;margin-top:3px;">
                <?= number_format($r['jumlah_barang']) ?> barang &middot; <?= number_format($r['total_unit']) ?> unit
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>

  <!-- Tabel Lengkap -->
  <div class="sb-card fade-in-up stagger-2">
    <div class="sb-card-header">
      <h3 class="sb-card-title">
        <span class="icon" style="background:#EEF2F7;color:#0A2463;"><i class="fas fa-table fa-xs"></i></span>
        Tabel Lengkap per Kategori
      </h3>
    </div>
    <div class="sb-card-body p-0">
      <table class="table table-hover mb-0" id="tblKatLaporan">
        <thead>
          <tr>
            <th style="padding:12px 20px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Kode</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Nama Kategori</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Induk</th>
            <th class="text-end" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Jml Barang</th>
            <th class="text-end" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Total Unit</th>
            <th class="text-end" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Nilai Perolehan</th>
            <th class="text-end" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Nilai Buku</th>
            <th class="text-center" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Aktif</th>
            <th class="text-center no-export" style="padding:12px 14px;border-bottom:1.5px solid #E2E8F0;">Detail</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td style="padding:12px 20px;vertical-align:middle;">
              <code style="font-size:11.5px;background:#F8FAFC;padding:2px 7px;border-radius:5px;border:1px solid #E2E8F0;color:#0A2463;">
                <?= e($r['kode_kategori']) ?>
              </code>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <div style="display:flex;align-items:center;gap:9px;">
                <div style="width:28px;height:28px;border-radius:7px;background:<?= e($r['warna']??'#3B82F6') ?>1A;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <i class="<?= e($r['icon']??'fas fa-box') ?>" style="color:<?= e($r['warna']??'#3B82F6') ?>;font-size:11px;"></i>
                </div>
                <span style="font-size:13.5px;font-weight:<?= $r['parent_nama']?'500':'700' ?>;color:<?= $r['parent_nama']?'#475569':'#1E293B' ?>;">
                  <?= $r['parent_nama'] ? '&nbsp;&nbsp;↳ ' : '' ?><?= e($r['nama_kategori']) ?>
                </span>
              </div>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;font-size:12.5px;color:#94A3B8;">
              <?= $r['parent_nama'] ? e($r['parent_nama']) : '—' ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:right;font-weight:700;color:#334155;">
              <?= number_format($r['jumlah_barang']) ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:right;color:#475569;">
              <?= number_format($r['total_unit']) ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:right;font-family:'DM Mono',monospace;font-size:12px;font-weight:700;color:#0A2463;">
              <?= formatRupiah((float)$r['total_nilai']) ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:right;font-family:'DM Mono',monospace;font-size:12px;color:#64748B;">
              <?= formatRupiah((float)$r['total_nilai_buku']) ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <span style="background:#DCFCE7;color:#15803D;font-size:12px;font-weight:700;padding:2px 10px;border-radius:20px;">
                <?= $r['aktif'] ?>
              </span>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <a href="<?= BASE_URL ?>assets?category_id=<?= $r['id'] ?? '' ?>"
                 style="width:28px;height:28px;border-radius:6px;background:#EEF2F7;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;color:#64748B;"
                 title="Lihat Aset">
                <i class="fas fa-external-link-alt" style="font-size:10px;"></i>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr style="background:#F8FAFC;font-weight:700;">
            <td colspan="3" style="padding:12px 20px;font-size:13px;color:#0A2463;border-top:2px solid #E2E8F0;">TOTAL</td>
            <td style="padding:12px 14px;text-align:right;color:#0A2463;border-top:2px solid #E2E8F0;"><?= number_format($total['jumlah_barang']) ?></td>
            <td style="padding:12px 14px;text-align:right;color:#0A2463;border-top:2px solid #E2E8F0;"><?= number_format($total['total_unit']) ?></td>
            <td style="padding:12px 14px;text-align:right;font-family:'DM Mono',monospace;font-size:12px;color:#0A2463;border-top:2px solid #E2E8F0;"><?= formatRupiah((float)$total['total_nilai']) ?></td>
            <td style="padding:12px 14px;text-align:right;font-family:'DM Mono',monospace;font-size:12px;color:#64748B;border-top:2px solid #E2E8F0;"><?= formatRupiah((float)$total['total_nilai_buku']) ?></td>
            <td colspan="2" style="border-top:2px solid #E2E8F0;"></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="<?= ASSET_URL ?>js/simbada.js"></script>
<script>
// Chart Doughnut Distribusi Kategori
(function() {
  const data = <?= json_encode(array_values(array_map(fn($r) => [
    'label' => $r['nama_kategori'],
    'value' => (int)$r['jumlah_barang'],
    'warna' => $r['warna'] ?? '#3B82F6',
  ], array_filter($rows, fn($r) => (int)$r['jumlah_barang'] > 0)))) ?>;

  if (!data.length) return;
  const ctx = document.getElementById('chartKategori');
  if (!ctx) return;

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: data.map(d => d.label),
      datasets: [{
        data: data.map(d => d.value),
        backgroundColor: data.map(d => d.warna),
        borderWidth: 3,
        borderColor: '#fff',
        hoverOffset: 8
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '65%',
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            font: { family: 'Plus Jakarta Sans', size: 11 },
            padding: 12,
            boxWidth: 10,
            boxHeight: 10,
          }
        },
        tooltip: {
          callbacks: {
            label: ctx => ` ${ctx.label}: ${ctx.parsed.toLocaleString('id-ID')} barang`
          }
        }
      }
    }
  });
})();

// DataTables
$(document).ready(function() {
  $('#tblKatLaporan').DataTable({
    order: [[5, 'desc']],
    pageLength: 50,
    dom: "<'d-flex justify-content-between mb-3'<'d-flex'B><f>><tr><'d-flex justify-content-between mt-3'<i><p>>",
    buttons: [
      { extend:'excelHtml5', text:'<i class="fas fa-file-excel me-1"></i>Excel', className:'btn btn-sm', exportOptions:{columns:':not(.no-export)'} },
      { extend:'print',      text:'<i class="fas fa-print me-1"></i>Print',     className:'btn btn-sm', exportOptions:{columns:':not(.no-export)'} },
    ]
  });
});
</script>

<?php partial('footer'); ?>
