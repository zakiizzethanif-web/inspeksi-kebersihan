<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$total = (int)$pdo->query("SELECT COUNT(*) FROM checklists")->fetchColumn();
$month = (int)$pdo->query("SELECT COUNT(*) FROM checklists WHERE MONTH(inspection_date)=MONTH(CURDATE()) AND YEAR(inspection_date)=YEAR(CURDATE())")->fetchColumn();
$open = (int)$pdo->query("SELECT COUNT(*) FROM findings WHERE status='Open'")->fetchColumn();
$avg = (float)$pdo->query("SELECT COALESCE(AVG(compliance_percent),0) FROM checklists")->fetchColumn();

$recent = $pdo->query("SELECT c.*, COUNT(f.id) AS finding_count FROM checklists c LEFT JOIN findings f ON f.checklist_id=c.id GROUP BY c.id ORDER BY c.created_at DESC LIMIT 8")->fetchAll();
$areaStats = $pdo->query("SELECT ci.area, ROUND(AVG(cs.score),2) avg_score FROM checklist_scores cs JOIN checklist_items ci ON ci.id=cs.item_id GROUP BY ci.area ORDER BY MIN(ci.sort_order)")->fetchAll();

$pageTitle = 'Dashboard';
include __DIR__ . '/partials/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">KEMENTERIAN PERHUBUNGAN · DITJEN PERHUBUNGAN UDARA</span>
    <h1>Kontrol kebersihan,<br><em>lebih terukur &amp; responsif.</em></h1>
    <p>Kelola inspeksi kebersihan terminal penumpang, toilet, landside, airside, gudang cargo, serta kinerja petugas dalam satu sistem terpadu.</p>
    <div class="hero-actions">
      <a class="btn btn-gold" href="checklist.php"><span>＋</span> Buat Pemeriksaan Baru</a>
      <a class="btn btn-ghost" href="laporan.php">Lihat Rekap Laporan</a>
    </div>
  </div>
  <div class="hero-mark">
    <div class="emblem-card">
      <img src="assets/img/logo-kemenhub.png" alt="Logo Kemenhub">
      <span class="emblem-sep"></span>
      <img src="assets/img/logo-hubud.png" alt="Logo Ditjen Hubud">
    </div>
    <small>SELAMAT · AMAN · NYAMAN</small>
  </div>
</section>

<section class="stats-grid">
  <article class="stat-card"><div class="stat-icon navy">▤</div><div><span>Total pemeriksaan</span><strong><?= number_format($total) ?></strong><small>Seluruh data tersimpan</small></div></article>
  <article class="stat-card"><div class="stat-icon blue">◷</div><div><span>Pemeriksaan bulan ini</span><strong><?= number_format($month) ?></strong><small>Periode berjalan</small></div></article>
  <article class="stat-card"><div class="stat-icon orange">!</div><div><span>Temuan terbuka</span><strong><?= number_format($open) ?></strong><small>Perlu tindak lanjut</small></div></article>
  <article class="stat-card"><div class="stat-icon green">％</div><div><span>Rata-rata kepatuhan</span><strong><?= number_format($avg,1) ?>%</strong><small><?= $avg >= 90 ? 'Sangat Baik' : ($avg >= 80 ? 'Baik' : ($avg >= 70 ? 'Cukup' : 'Perlu peningkatan')) ?></small></div></article>
</section>

<section class="content-grid">
 <div class="panel">
  <div class="panel-head"><div><span class="eyebrow">AKTIVITAS TERBARU</span><h2>Riwayat pemeriksaan</h2></div><a class="text-link" href="laporan.php">Lihat laporan →</a></div>
  <?php if (!$recent): ?><div class="empty-state"><div>▤</div><h3>Belum ada pemeriksaan</h3><p>Mulai dengan membuat checklist kebersihan pertama.</p><a class="btn btn-primary" href="checklist.php">Buat pemeriksaan</a></div>
  <?php else: ?>
  <div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Area</th><th>Pengawas</th><th>Kepatuhan</th><th>Temuan</th><th></th></tr></thead><tbody>
  <?php foreach($recent as $r): ?><tr><td><?= e(date('d M Y', strtotime($r['inspection_date']))) ?><small class="sub-cell"><?= e($r['shift']) ?></small></td><td><strong><?= e($r['airport_name']) ?></strong><small class="sub-cell"><?= e($r['area_scope']) ?></small></td><td><?= e($r['supervisor']) ?></td><td><span class="badge <?= score_badge((float)$r['average_score']) ?>"><?= number_format((float)$r['compliance_percent'],1) ?>%</span></td><td><?= (int)$r['finding_count'] ?></td><td><a class="icon-link" href="detail.php?id=<?= (int)$r['id'] ?>">→</a></td></tr><?php endforeach; ?>
  </tbody></table></div><?php endif; ?>
 </div>
 <div class="panel area-panel">
  <div class="panel-head"><div><span class="eyebrow">MONITORING AREA</span><h2>Rata-rata skor</h2></div></div>
  <?php if (!$areaStats): ?><div class="mini-empty">Data area akan tampil setelah pemeriksaan disimpan.</div><?php else: foreach($areaStats as $a): $pct=((float)$a['avg_score']/4)*100; ?>
   <div class="area-row"><div class="area-label"><span><?= e($a['area']) ?></span><b><?= number_format((float)$a['avg_score'],2) ?>/4</b></div><div class="progress"><i style="width:<?= min(100,$pct) ?>%"></i></div></div>
  <?php endforeach; endif; ?>
  <div class="legend"><span><i class="dot green-dot"></i> 3,5–4 Sangat Baik</span><span><i class="dot yellow-dot"></i> 1,5–3,49 Perlu perhatian</span></div>
 </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>