<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 — Halaman Tidak Ditemukan | SIMBADA</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family:'Plus Jakarta Sans',sans-serif; background:#F4F6FB; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; }
    .err-wrap { text-align:center; max-width:480px; padding:40px 24px; }
    .err-code { font-size:120px; font-weight:800; color:#0A2463; line-height:1; letter-spacing:-4px; opacity:.08; }
    .err-icon { font-size:72px; margin:-40px 0 20px; }
    .err-title { font-size:24px; font-weight:800; color:#0A2463; margin-bottom:10px; }
    .err-msg { color:#64748B; font-size:14px; line-height:1.7; margin-bottom:28px; }
    .btn-back { background:#0A2463; color:#fff; padding:11px 28px; border-radius:10px; text-decoration:none; font-weight:700; font-size:14px; display:inline-flex; align-items:center; gap:8px; transition:all .2s; }
    .btn-back:hover { background:#1A3A7A; color:#fff; transform:translateY(-2px); }
  </style>
</head>
<body>
  <div class="err-wrap">
    <div class="err-code">404</div>
    <div class="err-icon">🔍</div>
    <h1 class="err-title">Halaman Tidak Ditemukan</h1>
    <p class="err-msg">
      Maaf, halaman yang Anda cari tidak ada atau sudah dipindahkan.
      Periksa kembali URL yang Anda masukkan atau kembali ke halaman sebelumnya.
    </p>
    <a href="<?= defined('BASE_URL') ? BASE_URL : '/' ?>dashboard" class="btn-back">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
      Kembali ke Dashboard
    </a>
  </div>
</body>
</html>
