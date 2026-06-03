<?php defined('SIMBADA_APP') or die(); partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up">
    <div><h1 class="sb-page-title">Detail Peminjaman</h1><p class="sb-page-subtitle"><?=e($borrowing['nomor_peminjaman'])?></p></div>
    <a href="<?=BASE_URL?>borrowings" class="btn btn-sm" style="border:1.5px solid #E2E8F0;padding:7px 14px;font-size:12.5px;font-weight:600;color:#475569;border-radius:8px;"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
  </div>
  <div class="row g-4">
    <div class="col-12 col-lg-8">
      <div class="sb-card mb-4 fade-in-up"><div class="sb-card-header"><h3 class="sb-card-title">Informasi Peminjaman</h3></div><div class="sb-card-body">
        <div class="row g-3">
          <div class="col-6"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">No. Peminjaman</div><div style="font-family:'DM Mono',monospace;font-size:14px;font-weight:700;color:#0A2463;"><?=e($borrowing['nomor_peminjaman'])?></div></div>
          <div class="col-6"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Status</div>
            <?php $sm=['dikembalikan'=>['success','Dikembalikan'],'terlambat'=>['danger','Terlambat'],'dipinjam'=>['primary','Dipinjam'],'pending'=>['warning','Pending'],'ditolak'=>['secondary','Ditolak'],'dibatalkan'=>['secondary','Dibatalkan']]; [$sc,$sl]=$sm[$borrowing['status']]??['secondary',$borrowing['status']]; ?>
            <span class="badge bg-<?=$sc?>" style="font-size:13px;padding:6px 14px;"><?=$sl?></span>
          </div>
          <div class="col-6"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Aset</div><div style="font-size:14px;font-weight:700;color:#1E293B;"><?=e($borrowing['nama_barang'])?></div><div style="font-size:12px;color:#94A3B8;font-family:'DM Mono',monospace;"><?=e($borrowing['nomor_register'])?></div></div>
          <div class="col-6"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">OPD</div><div style="font-size:13px;color:#475569;"><?=e($borrowing['nama_opd']??'—')?></div></div>
          <div class="col-6"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Peminjam</div><div style="font-size:14px;font-weight:600;color:#1E293B;"><?=e($borrowing['peminjam_nama'])?></div><div style="font-size:12px;color:#94A3B8;"><?=e($borrowing['jabatan']??$borrowing['nip']??'—')?></div></div>
          <div class="col-6"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">No. HP Peminjam</div><div style="font-size:13px;color:#475569;"><?=e($borrowing['no_hp']??'—')?></div></div>
          <div class="col-6"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Tanggal Pinjam</div><div style="font-size:13px;color:#475569;"><?=formatTanggal($borrowing['tanggal_pinjam'])?></div></div>
          <div class="col-6"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Rencana Kembali</div><div style="font-size:13px;color:<?=strtotime($borrowing['tanggal_rencana_kembali'])<time()&&!$borrowing['tanggal_kembali_aktual']?'#B91C1C':'#475569'?>;"><?=formatTanggal($borrowing['tanggal_rencana_kembali'])?></div></div>
          <?php if($borrowing['tanggal_kembali_aktual']): ?>
          <div class="col-6"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Tanggal Kembali Aktual</div><div style="font-size:13px;color:#15803D;font-weight:600;"><?=formatTanggal($borrowing['tanggal_kembali_aktual'])?></div></div>
          <?php endif; ?>
          <div class="col-12"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">Keperluan</div><div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:12px 16px;font-size:13px;color:#334155;"><?=e($borrowing['keperluan'])?></div></div>
          <?php if($borrowing['catatan_admin']): ?><div class="col-12"><div style="font-size:11.5px;color:#94A3B8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">Catatan Admin</div><div style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:8px;padding:12px 16px;font-size:13px;color:#15803D;"><?=e($borrowing['catatan_admin'])?></div></div><?php endif; ?>
        </div>
      </div></div>
    </div>
    <div class="col-12 col-lg-4">
      <div class="sb-card fade-in-up"><div class="sb-card-header"><h3 class="sb-card-title">Info Kondisi</h3></div><div class="sb-card-body">
        <div style="margin-bottom:16px;"><div style="font-size:11.5px;color:#94A3B8;margin-bottom:4px;">Kondisi Saat Dipinjam</div><?=badgeKondisi('B',$borrowing['kondisi_pinjam_nama']??'—')?></div>
        <?php if($borrowing['kondisi_kembali_nama']): ?><div><div style="font-size:11.5px;color:#94A3B8;margin-bottom:4px;">Kondisi Saat Kembali</div><?=badgeKondisi('B',$borrowing['kondisi_kembali_nama'])?></div><?php endif; ?>
        <?php if($borrowing['approver_nama']): ?><hr style="border-color:#F1F5F9;"><div style="font-size:12px;color:#64748B;margin-top:12px;">Disetujui oleh: <strong><?=e($borrowing['approver_nama'])?></strong><br><?=formatDatetime($borrowing['approved_at']??'')?></div><?php endif; ?>
      </div></div>
    </div>
  </div>
</main><?php partial('footer'); ?>
