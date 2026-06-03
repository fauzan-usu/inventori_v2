<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>

<div class="d-flex">
<?php partial('sidebar'); ?>
<div class="sb-main" id="sbMain">
<?php partial('topbar'); ?>

<main class="sb-content">

  <div class="sb-page-header fade-in-up">
    <div>
      <h1 class="sb-page-title">Laporan Peminjaman</h1>
      <p class="sb-page-subtitle">
        Periode <?= formatTanggal($tglMulai) ?> s/d <?= formatTanggal($tglAkhir) ?>
        &mdash; <strong><?= count($rows) ?></strong> transaksi
      </p>
    </div>
    <div class="d-flex gap-2">
      <a href="?tgl_mulai=<?= $tglMulai ?>&tgl_akhir=<?= $tglAkhir ?>&export=csv"
         class="btn btn-sm btn-sb-accent" style="padding:7px 16px;font-size:12.5px;">
        <i class="fas fa-file-excel me-1"></i>Export CSV
      </a>
      <a href="<?= BASE_URL ?>reports" class="btn btn-sm" style="border:1.5px solid #E2E8F0;padding:7px 14px;font-size:12.5px;font-weight:600;color:#475569;border-radius:8px;">
        <i class="fas fa-arrow-left me-1"></i>Kembali
      </a>
    </div>
  </div>

  <!-- Filter Tanggal -->
  <div class="sb-card mb-4 fade-in-up">
    <div class="sb-card-body" style="padding:16px 20px;">
      <form method="GET" action="" class="d-flex gap-3 align-items-end flex-wrap">
        <div>
          <label class="form-label" style="margin-bottom:4px;">Tanggal Mulai</label>
          <input type="date" name="tgl_mulai" class="form-control form-control-sm"
            value="<?= e($tglMulai) ?>" max="<?= date('Y-m-d') ?>">
        </div>
        <div>
          <label class="form-label" style="margin-bottom:4px;">Tanggal Akhir</label>
          <input type="date" name="tgl_akhir" class="form-control form-control-sm"
            value="<?= e($tglAkhir) ?>" max="<?= date('Y-m-d') ?>">
        </div>
        <button type="submit" class="btn btn-sm btn-sb-primary" style="padding:7px 18px;">
          <i class="fas fa-filter me-1"></i>Tampilkan
        </button>
      </form>
    </div>
  </div>

  <!-- Statistik Ringkasan -->
  <?php
  $statPinjam = [
    'Total Transaksi' => count($rows),
    'Dikembalikan'    => count(array_filter($rows, fn($r) => $r['status'] === 'dikembalikan')),
    'Masih Dipinjam'  => count(array_filter($rows, fn($r) => in_array($r['status'], ['dipinjam','terlambat']))),
    'Terlambat'       => count(array_filter($rows, fn($r) => $r['status'] === 'terlambat')),
  ];
  $statColors = ['#0A2463','#15803D','#1E5FA8','#B91C1C'];
  $statBg     = ['#EEF2F7','#DCFCE7','#E0F2FE','#FEF2F2'];
  $statIcons  = ['fas fa-list','fas fa-check-circle','fas fa-clock','fas fa-exclamation-triangle'];
  ?>
  <div class="row g-3 mb-4 fade-in-up">
    <?php foreach (array_values($statPinjam) as $i => $val): ?>
    <div class="col-6 col-md-3">
      <div class="sb-card" style="padding:16px 20px;">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:10px;background:<?= $statBg[$i] ?>;display:flex;align-items:center;justify-content:center;">
            <i class="<?= $statIcons[$i] ?>" style="color:<?= $statColors[$i] ?>;font-size:16px;"></i>
          </div>
          <div>
            <div style="font-size:24px;font-weight:800;color:<?= $statColors[$i] ?>;line-height:1;"><?= $val ?></div>
            <div style="font-size:11.5px;color:#64748B;"><?= array_keys($statPinjam)[$i] ?></div>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Tabel Peminjaman -->
  <div class="sb-card fade-in-up stagger-2">
    <div class="sb-card-body p-0">
      <table class="table table-hover mb-0" id="tblPinjamanLaporan">
        <thead>
          <tr>
            <th style="padding:12px 20px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">No. Pinjaman</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Aset</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Peminjam</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Tgl Pinjam</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Rencana Kembali</th>
            <th style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Tgl Kembali</th>
            <th class="text-center" style="padding:12px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid #E2E8F0;">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:60px;color:#94A3B8;">
              <i class="fas fa-clipboard-list" style="font-size:36px;display:block;margin-bottom:10px;"></i>
              Tidak ada data peminjaman pada periode ini
            </td>
          </tr>
          <?php else: ?>
          <?php foreach ($rows as $r):
            $isLate = $r['status'] === 'terlambat';
            $isReturned = $r['status'] === 'dikembalikan';
          ?>
          <tr>
            <td style="padding:12px 20px;vertical-align:middle;font-family:'DM Mono',monospace;font-size:12px;font-weight:600;color:#0A2463;">
              <?= e($r['nomor_peminjaman']) ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <div style="font-size:13px;font-weight:600;color:#1E293B;max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                <?= e($r['nama_barang']) ?>
              </div>
              <div style="font-size:11px;color:#94A3B8;font-family:'DM Mono',monospace;"><?= e($r['nomor_register']) ?></div>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <div style="font-size:13px;font-weight:600;color:#334155;"><?= e($r['peminjam_nama']) ?></div>
              <div style="font-size:11.5px;color:#94A3B8;"><?= e($r['jabatan'] ?? '—') ?></div>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;font-size:13px;color:#475569;">
              <?= formatTanggal($r['tanggal_pinjam'], 'd/m/Y') ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;">
              <span style="font-size:13px;<?= $isLate ? 'color:#B91C1C;font-weight:700;' : 'color:#475569;' ?>">
                <?= formatTanggal($r['tanggal_rencana_kembali'], 'd/m/Y') ?>
              </span>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;font-size:13px;">
              <?php if ($r['tanggal_kembali_aktual']): ?>
                <span style="color:#15803D;font-weight:600;">
                  <?= formatTanggal($r['tanggal_kembali_aktual'], 'd/m/Y') ?>
                </span>
              <?php else: ?>
                <span style="color:#CBD5E1;">—</span>
              <?php endif; ?>
            </td>
            <td style="padding:12px 14px;vertical-align:middle;text-align:center;">
              <?php
              $sBadge = [
                'dikembalikan'=> ['success','Dikembalikan'],
                'terlambat'   => ['danger', 'Terlambat'],
                'dipinjam'    => ['primary','Dipinjam'],
                'pending'     => ['warning','Pending'],
                'ditolak'     => ['secondary','Ditolak'],
                'dibatalkan'  => ['secondary','Dibatalkan'],
              ];
              [$sc,$sl] = $sBadge[$r['status']] ?? ['secondary',$r['status']];
              ?>
              <span class="badge bg-<?= $sc ?>"><?= $sl ?></span>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="<?= ASSET_URL ?>js/simbada.js"></script>
<script>
$(document).ready(function() {
  $('#tblPinjamanLaporan').DataTable({
    order:[[0,'desc']], pageLength:25,
    dom:"<'d-flex justify-content-between mb-3'<'d-flex'B><f>><tr><'d-flex justify-content-between mt-3'<i><p>>",
    buttons:[
      {extend:'excelHtml5',text:'<i class="fas fa-file-excel me-1"></i>Excel',className:'btn btn-sm'},
      {extend:'print',text:'<i class="fas fa-print me-1"></i>Print',className:'btn btn-sm'},
    ]
  });
});
</script>

<?php partial('footer'); ?>
