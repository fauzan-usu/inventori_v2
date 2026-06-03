<?php defined('SIMBADA_APP') or die(); ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>QR Code — <?=e($asset['nama_barang'])?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>body{font-family:'Arial',sans-serif;background:#fff;}@media print{.no-print{display:none!important;}}
.label-card{border:2px solid #0A2463;border-radius:12px;padding:20px;max-width:320px;margin:0 auto;}
.qr-placeholder{width:160px;height:160px;background:#F4F6FB;border:2px dashed #CBD5E1;border-radius:8px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:11px;color:#94A3B8;text-align:center;}
</style></head>
<body style="padding:40px 20px;">
<div class="no-print mb-4 text-center"><button onclick="window.print()" class="btn btn-primary btn-sm me-2"><i class="fas fa-print me-1"></i>Print</button><a href="<?=BASE_URL?>assets/detail/<?=$asset['id']?>" class="btn btn-outline-secondary btn-sm">Kembali</a></div>
<div class="label-card">
  <div style="text-align:center;margin-bottom:12px;"><div style="font-size:11px;font-weight:700;color:#0A2463;letter-spacing:1.5px;text-transform:uppercase;"><?=e($asset['nama_opd'])?></div><div style="height:2px;background:#0A2463;margin:6px 0;"></div></div>
  <div class="qr-placeholder">QR Code<br><small><?=e($asset['nomor_register'])?></small><br><small style="font-size:9px;">(Generate via library phpqrcode)</small></div>
  <div style="text-align:center;">
    <div style="font-size:14px;font-weight:700;color:#1E293B;margin-bottom:4px;"><?=e($asset['nama_barang'])?></div>
    <div style="font-size:12px;color:#64748B;margin-bottom:2px;"><?=e($asset['nama_kategori'])?></div>
    <div style="font-family:'Courier New',monospace;font-size:11px;font-weight:700;color:#0A2463;background:#EEF2F7;padding:4px 10px;border-radius:4px;display:inline-block;margin:4px 0;"><?=e($asset['nomor_register'])?></div>
    <div style="font-size:11px;color:#94A3B8;margin-top:4px;"><?=e($asset['nama_ruangan']??($asset['nama_lokasi']??'—'))?> &middot; <?=$asset['tahun_perolehan']?></div>
  </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</body></html>
