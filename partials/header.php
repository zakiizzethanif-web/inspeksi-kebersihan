<?php
$pageTitle = $pageTitle ?? 'Pengawasan Kebersihan';
$current = basename($_SERVER['PHP_SELF']);
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
<title><?= e($pageTitle) ?> | CleanTrack · Hubud Kemenhub</title>
<link rel="icon" type="image/png" href="assets/img/logo-hubud.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="appSidebar">
 <a class="brand" href="index.php">
   <div class="brand-logos">
     <img src="assets/img/logo-kemenhub.png" alt="Logo Kemenhub" class="logo-img">
     <span class="logo-divider"></span>
     <img src="assets/img/logo-hubud.png" alt="Logo Perhubungan Udara" class="logo-img">
   </div>
   <div class="brand-text">
     <strong>CleanTrack</strong>
     <small>DITJEN PERHUBUNGAN UDARA</small>
   </div>
 </a>
 <div class="nav-caption">MENU UTAMA</div>
 <nav>
  <a class="<?= $current==='index.php'?'active':'' ?>" href="index.php"><span>▦</span> <b>Dashboard</b></a>
  <a class="<?= in_array($current,['checklist.php','save_checklist.php','detail.php'])?'active':'' ?>" href="checklist.php"><span>☑</span> <b>Checklist Inspeksi</b></a>
  <a class="<?= $current==='temuan.php'?'active':'' ?>" href="temuan.php"><span>⚑</span> <b>Temuan & Tindak Lanjut</b></a>
  <a class="<?= $current==='laporan.php'?'active':'' ?>" href="laporan.php"><span>▥</span> <b>Laporan Periode</b></a>
 </nav>
 <div class="sidebar-bottom">
   <div class="sidebar-help">
     <div class="help-icon">✈</div>
     <b>Standar Pelayanan Prima</b>
     <p>Pastikan inspeksi kebersihan terminal, airside, & cargo dilakukan tepat waktu setiap shift.</p>
   </div>
   <small>Kemenhub RI · Ditjen Hubud</small>
 </div>
</aside>

<main class="main-area">
<header class="topbar">
  <div class="topbar-left">
    <div class="mobile-brand">
      <img src="assets/img/logo-kemenhub.png" alt="Kemenhub">
      <img src="assets/img/logo-hubud.png" alt="Hubud">
      <strong>CleanTrack</strong>
    </div>
    <div class="breadcrumb-wrap">
      <span class="crumb">OPERASIONAL BANDARA /</span>
      <strong><?= e($pageTitle) ?></strong>
    </div>
  </div>
  <div class="topbar-right">
    <span class="status-pill"><span class="online-dot"></span> <span class="status-label">Sistem Aktif</span></span>
    <div class="avatar" title="Petugas Pengawas">PG</div>
  </div>
</header>

<div class="page-content">
<?php if ($flashMessage): ?>
  <div class="alert <?= e($flashMessage['type']) ?>">
    <span><?= e($flashMessage['message']) ?></span>
    <button type="button" onclick="this.parentElement.remove()">×</button>
  </div>
<?php endif; ?>