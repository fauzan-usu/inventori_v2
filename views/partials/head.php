<?php defined('SIMBADA_APP') or die(); ?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= $_SESSION['dark_mode'] ?? 'light' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= APP_FULL_NAME ?> - <?= APP_INSTANSI ?>">
  <meta name="theme-color" content="#0A2463">
  <meta name="csrf-token" content="<?= csrfToken() ?>">
  <title><?= isset($pageTitle) ? e($pageTitle).' — ' : '' ?><?= APP_NAME ?> | <?= APP_INSTANSI ?></title>

  <!-- Manifest PWA -->
  <link rel="manifest" href="<?= BASE_URL ?>manifest.json">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

  <!-- Select2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">

  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <!-- Custom SIMBADA CSS -->
  <link rel="stylesheet" href="<?= ASSET_URL ?>css/simbada.css">

  <?= $extraCss ?? '' ?>
</head>
<body class="<?= $bodyClass ?? '' ?>">
