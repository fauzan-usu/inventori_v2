<?php defined('SIMBADA_APP') or die(); partial('head'); ?>
<div class="d-flex"><?php partial('sidebar'); ?><div class="sb-main" id="sbMain"><?php partial('topbar'); ?>
<main class="sb-content">
  <div class="sb-page-header fade-in-up">
    <div><h1 class="sb-page-title"><?=e($asset['nama_barang'])?></h1><p class="sb-page-subtitle"><?=e($asset['nomor_register'])?></p></div>
    <div class="d-flex gap-2">
      <?php if(hasPermission('asset.print_qr')): ?><a href="<?=BASE_URL?>assets/print-qr/<?=$asset['id']?>" target="_blank" class="btn btn-sm" style="border:1.5px solid #E2E8F0;padding:7px 14px;font-size:12.5px;font-weight:600;color:#475569;border-radius:8px;"><i class="fas fa-qrcode me-1"></i>QR Code</a><?php endif; ?>
      <?php if(hasPermission('asset.update')): ?><a href="<?=BASE_URL?>assets/edit/<?=$asset['id']?>" class="btn btn-sm btn-sb-primary" style="padding:7px 14px;font-size:12.5px;"><i class="fas fa-edit me-1"></i>Edit</a><?php endif; ?>
      <a href="<?=BASE_URL?>assets" class="btn btn-sm" style="border:1.5px solid #E2E8F0;padding:7px 14px;font-size:12.5px;font-weight:600;color:#475569;border-radius:8px;"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
  </div>
  <div class="row g-4">
    <div class="col-12 col-lg-8">
      <div class="sb-card mb-4 fade-in-up"><div class="sb-card-header"><h3 class="sb-card-title"><span class="icon" style="background:#EEF2F7;color:#0A2463;"><i class="fas fa-info-circle fa-xs"></i></span>Data Aset</h3></div><div class="sb-card-body">
        <div class="row g-3">
          <?php $fields=[['Kode Barang',$asset['kode_barang']],['Nomor Register',$asset['nomor_register']],['Kategori',$asset['nama_kategori']],['Merk & Tipe',trim(($asset['merk']??'').' '.($asset['tipe']??''))],['Nomor Seri',$asset['nomor_seri']??'—'],['Satuan',$asset['nama_satuan']],['Tahun Perolehan',(string)$asset['tahun_perolehan']],['Tanggal Perolehan',$asset['tanggal_perolehan']?formatTanggal($asset['tanggal_perolehan']):'—'],['Harga Perolehan',formatRupiah((float)$asset['harga_perolehan'])],['Nilai Penyusutan',formatRupiah((float)$asset['nilai_penyusutan'])],['Nilai Buku',formatRupiah((float)$asset['nilai_buku'])],['Sumber Dana',$asset['nama_sumber']??'—'],['Vendor',$asset['nama_vendor']??'—'],['OPD',$asset['nama_opd']],['Lokasi',$asset['nama_lokasi']??'—'],['Ruangan',$asset['nama_ruangan']??'—']];
          foreach($fields as [$lbl,$val]): ?>
          <div class="col-6 col-md-4">
            <div style="font-size:11px;color:#94A3B8;text-transform:uppercase;letter-spacing:.4px;margin-bottom:3px;"><?=e($lbl)?></div>
            <div style="font-size:13.5px;font-weight:500;color:#334155;"><?=e($val)?></div>
          </div>
          <?php endforeach; ?>
          <?php if($asset['spesifikasi']): ?><div class="col-12"><div style="font-size:11px;color:#94A3B8;text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;">Spesifikasi</div><div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:12px 16px;font-size:13px;color:#334155;"><?=e($asset['spesifikasi'])?></div></div><?php endif; ?>
          <?php if($asset['keterangan']): ?><div class="col-12"><div style="font-size:11px;color:#94A3B8;text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;">Keterangan</div><div style="font-size:13px;color:#64748B;"><?=e($asset['keterangan'])?></div></div><?php endif; ?>
        </div>
      </div></div>
      <?php if(!empty($history)): ?>
      <div class="sb-card fade-in-up stagger-2"><div class="sb-card-header"><h3 class="sb-card-title">Riwayat Aset</h3></div><div class="sb-card-body">
        <div class="timeline"><?php foreach($history as $h): ?><div class="timeline-item"><div class="timeline-dot"><i class="fas fa-circle" style="font-size:8px;color:#1E5FA8;"></i></div><div class="timeline-content"><div style="font-size:13px;font-weight:600;color:#334155;"><?=e($h['tipe_perubahan'])?></div><div style="font-size:12px;color:#64748B;"><?=e($h['keterangan']??'')?></div><div class="timeline-time"><?=formatDatetime($h['created_at'])?> &middot; <?=e($h['user_nama']??'Sistem')?></div></div></div><?php endforeach; ?></div>
      </div></div><?php endif; ?>
    </div>
    <div class="col-12 col-lg-4">
      <div class="sb-card mb-4 fade-in-up">
        <div class="sb-card-body" style="text-align:center;padding:24px;">
          <?php if($asset['foto_utama']): ?><img src="<?=UPLOAD_URL.e($asset['foto_utama'])?>" alt="" style="width:100%;max-height:200px;object-fit:cover;border-radius:10px;margin-bottom:16px;"><?php endif; ?>
          <div style="margin-bottom:12px;"><?=badgeStatus($asset['status_aset'])?> <?=badgeKondisi($asset['kode_kondisi'],$asset['nama_kondisi'])?></div>
          <?php if($asset['approval_status']==='pending'): ?><span class="badge" style="background:#FEF3C7;color:#B45309;">Menunggu Approval</span><?php elseif($asset['approval_status']==='approved'): ?><span class="badge bg-success">Disetujui</span><?php endif; ?>
        </div>
      </div>
      <?php if(!empty($documents)): ?>
      <div class="sb-card fade-in-up stagger-1"><div class="sb-card-header"><h3 class="sb-card-title">Dokumen</h3></div><div class="sb-card-body p-0"><?php foreach($documents as $d): ?><div style="padding:12px 18px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;gap:10px;"><i class="fas fa-file-pdf" style="color:#B91C1C;font-size:18px;"></i><div><div style="font-size:13px;font-weight:600;color:#334155;"><?=e(strtoupper($d['jenis_dokumen']))?></div><div style="font-size:11.5px;color:#94A3B8;"><?=e($d['nomor_dokumen']??'—')?></div></div><a href="<?=UPLOAD_URL.e($d['file_path'])?>" target="_blank" style="margin-left:auto;color:#1E5FA8;font-size:12px;text-decoration:none;font-weight:600;">Buka</a></div><?php endforeach; ?></div></div><?php endif; ?>
    </div>
  </div>
</main><?php partial('footer'); ?>
