<?php defined('SIMBADA_APP') or die(); ?>
<?php partial('head'); ?>

<div class="d-flex">
<?php partial('sidebar'); ?>
<div class="sb-main" id="sbMain">
<?php partial('topbar'); ?>

<main class="sb-content">

  <div class="sb-page-header fade-in-up">
    <div>
      <h1 class="sb-page-title">Laporan Aset</h1>
      <p class="sb-page-subtitle">Pilih jenis laporan yang ingin Anda tampilkan atau ekspor.</p>
    </div>
  </div>

  <!-- Grid Kartu Laporan -->
  <div class="row g-3">

    <?php
    $reportCards = [
      [
        'url'   => BASE_URL . 'reports/by-category',
        'icon'  => 'fas fa-layer-group',
        'color' => '#0A2463',
        'bg'    => '#EEF2F7',
        'title' => 'Laporan per Kategori',
        'desc'  => 'Rekap jumlah dan nilai aset dikelompokkan berdasarkan kategori dan sub-kategori barang.',
        'delay' => 1,
      ],
      [
        'url'   => BASE_URL . 'reports/by-condition',
        'icon'  => 'fas fa-stethoscope',
        'color' => '#B45309',
        'bg'    => '#FEF3C7',
        'title' => 'Laporan Kondisi Barang',
        'desc'  => 'Distribusi aset berdasarkan kondisi fisik: Baik, Rusak Ringan, dan Rusak Berat.',
        'delay' => 2,
      ],
      [
        'url'   => BASE_URL . 'reports/by-room',
        'icon'  => 'fas fa-door-open',
        'color' => '#0E8A7C',
        'bg'    => '#DCFCE7',
        'title' => 'Laporan per Ruangan',
        'desc'  => 'Rekap aset berdasarkan lokasi dan ruangan penyimpanan di setiap gedung.',
        'delay' => 3,
      ],
      [
        'url'   => BASE_URL . 'reports/by-year',
        'icon'  => 'fas fa-calendar-alt',
        'color' => '#1E5FA8',
        'bg'    => '#E0F2FE',
        'title' => 'Laporan per Tahun',
        'desc'  => 'Tren pengadaan aset per tahun, nilai perolehan, dan akumulasi penyusutan.',
        'delay' => 4,
      ],
      [
        'url'   => BASE_URL . 'reports/borrowing',
        'icon'  => 'fas fa-hand-holding',
        'color' => '#7C3AED',
        'bg'    => '#EDE9FE',
        'title' => 'Laporan Peminjaman',
        'desc'  => 'Riwayat peminjaman aset dalam periode tertentu, status keterlambatan, dan pengembalian.',
        'delay' => 5,
      ],
      [
        'url'   => BASE_URL . 'reports/mutation',
        'icon'  => 'fas fa-exchange-alt',
        'color' => '#0369A1',
        'bg'    => '#E0F2FE',
        'title' => 'Laporan Mutasi',
        'desc'  => 'Rekap perpindahan aset antar ruangan, gedung, atau OPD beserta status persetujuan.',
        'delay' => 6,
      ],
      [
        'url'   => BASE_URL . 'reports/disposal',
        'icon'  => 'fas fa-trash-alt',
        'color' => '#B91C1C',
        'bg'    => '#FEF2F2',
        'title' => 'Laporan Penghapusan',
        'desc'  => 'Daftar aset yang telah dihapuskan beserta dasar hukum, nilai sisa, dan cara penghapusan.',
        'delay' => 7,
      ],
      [
        'url'   => BASE_URL . 'audit',
        'icon'  => 'fas fa-clipboard-check',
        'color' => '#15803D',
        'bg'    => '#DCFCE7',
        'title' => 'Laporan Audit',
        'desc'  => 'Rekap hasil audit internal dan eksternal aset, temuan, dan tindak lanjut rekomendasi.',
        'delay' => 8,
      ],
    ];
    ?>

    <?php foreach ($reportCards as $card): ?>
    <div class="col-12 col-md-6 col-xl-3 fade-in-up stagger-<?= $card['delay'] ?>">
      <a href="<?= $card['url'] ?>" class="text-decoration-none">
        <div class="sb-card" style="height:100%;transition:transform .2s,box-shadow .2s;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(10,36,99,.12)'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow=''">
          <div class="sb-card-body" style="padding:24px;">
            <div style="width:48px;height:48px;border-radius:12px;background:<?= $card['bg'] ?>;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
              <i class="<?= $card['icon'] ?>" style="font-size:20px;color:<?= $card['color'] ?>;"></i>
            </div>
            <h4 style="font-size:14.5px;font-weight:700;color:#0A2463;margin-bottom:8px;line-height:1.3;">
              <?= $card['title'] ?>
            </h4>
            <p style="font-size:12.5px;color:#64748B;margin:0;line-height:1.6;">
              <?= $card['desc'] ?>
            </p>
            <div style="margin-top:16px;display:flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:<?= $card['color'] ?>;">
              <span>Lihat laporan</span>
              <i class="fas fa-arrow-right fa-xs"></i>
            </div>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; ?>

  </div>

  <!-- Quick Export -->
  <?php if (hasPermission('report.export')): ?>
  <div class="sb-card mt-4 fade-in-up">
    <div class="sb-card-header">
      <h3 class="sb-card-title">
        <span class="icon" style="background:#EEF2F7;color:#0A2463;"><i class="fas fa-download fa-xs"></i></span>
        Export Cepat
      </h3>
    </div>
    <div class="sb-card-body">
      <div class="d-flex gap-3 flex-wrap">
        <a href="<?= BASE_URL ?>reports/quick-export"
           class="btn btn-sm btn-sb-accent" style="padding:8px 18px;font-size:13px;border-radius:8px;">
          <i class="fas fa-file-excel me-2"></i>Export Rekap Dashboard (CSV)
        </a>
        <a href="<?= BASE_URL ?>reports/by-category?export=csv"
           class="btn btn-sm" style="border:1px solid #E2E8F0;padding:8px 18px;font-size:13px;border-radius:8px;color:#475569;">
          <i class="fas fa-download me-2"></i>Export Laporan Kategori
        </a>
        <a href="<?= BASE_URL ?>reports/by-condition?export=csv"
           class="btn btn-sm" style="border:1px solid #E2E8F0;padding:8px 18px;font-size:13px;border-radius:8px;color:#475569;">
          <i class="fas fa-download me-2"></i>Export Laporan Kondisi
        </a>
        <a href="<?= BASE_URL ?>reports/borrowing?export=csv"
           class="btn btn-sm" style="border:1px solid #E2E8F0;padding:8px 18px;font-size:13px;border-radius:8px;color:#475569;">
          <i class="fas fa-download me-2"></i>Export Laporan Peminjaman
        </a>
      </div>
    </div>
  </div>
  <?php endif; ?>

</main>

<?php partial('footer'); ?>
