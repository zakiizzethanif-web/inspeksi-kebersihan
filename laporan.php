<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
$from=$_GET['from']??date('Y-m-01');$to=$_GET['to']??date('Y-m-d');
$stmt=$pdo->prepare("SELECT c.*, (SELECT COUNT(*) FROM findings f WHERE f.checklist_id=c.id) finding_count, (SELECT COUNT(*) FROM findings f WHERE f.checklist_id=c.id AND f.status='Closed') closed_count FROM checklists c WHERE c.inspection_date BETWEEN ? AND ? ORDER BY c.inspection_date DESC,c.id DESC");
$stmt->execute([$from,$to]);$rows=$stmt->fetchAll();
$totItems=0;$sumScore=0;$sumMax=0;$findingCount=0;$closedCount=0;
foreach($rows as $r){$totItems+=(int)$r['max_score']/4;$sumScore+=(int)$r['total_score'];$sumMax+=(int)$r['max_score'];$findingCount+=(int)$r['finding_count'];$closedCount+=(int)$r['closed_count'];}
$compliance=$sumMax?($sumScore/$sumMax)*100:0;
$pageTitle='Laporan';include __DIR__.'/partials/header.php';
?>
<div class="page-heading"><div><span class="eyebrow">REPORT CENTER</span><h1>Laporan pengawasan</h1><p>Rekap hasil inspeksi berdasarkan periode tanggal.</p></div><button class="btn btn-outline" onclick="window.print()">Cetak / PDF</button></div>
<section class="panel filter-panel"><form class="filter-form" method="get"><label>Dari tanggal<input type="date" name="from" value="<?= e($from) ?>"></label><label>Sampai tanggal<input type="date" name="to" value="<?= e($to) ?>"></label><button class="btn btn-primary">Tampilkan laporan</button></form></section>
<section class="stats-grid">
 <article class="stat-card"><div class="stat-icon purple">▤</div><div><span>Jumlah pemeriksaan</span><strong><?= count($rows) ?></strong></div></article>
 <article class="stat-card"><div class="stat-icon blue">☑</div><div><span>Total item dinilai</span><strong><?= number_format($totItems) ?></strong></div></article>
 <article class="stat-card"><div class="stat-icon green">％</div><div><span>Kepatuhan periode</span><strong><?= number_format($compliance,1) ?>%</strong></div></article>
 <article class="stat-card"><div class="stat-icon orange">⚑</div><div><span>Temuan selesai</span><strong><?= $closedCount ?>/<?= $findingCount ?></strong></div></article>
</section>
<section class="panel"><div class="panel-head"><div><span class="eyebrow">RINGKASAN PERIODE</span><h2>Riwayat inspeksi</h2></div><span class="badge <?= score_badge($compliance/25) ?>"><?= e(score_label($compliance/25)) ?></span></div>
<?php if(!$rows): ?><div class="mini-empty">Tidak ada pemeriksaan pada rentang tanggal tersebut.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Bandar udara</th><th>Area</th><th>Shift</th><th>Pengawas</th><th>Skor</th><th>Kepatuhan</th><th>Temuan</th><th></th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e(date('d/m/Y',strtotime($r['inspection_date']))) ?></td><td><?= e($r['airport_name']) ?></td><td><?= e($r['area_scope']) ?></td><td><?= e($r['shift']) ?></td><td><?= e($r['supervisor']) ?></td><td><?= e($r['total_score']) ?>/<?= e($r['max_score']) ?></td><td><span class="badge <?= score_badge((float)$r['average_score']) ?>"><?= number_format((float)$r['compliance_percent'],1) ?>%</span></td><td><?= (int)$r['closed_count'] ?>/<?= (int)$r['finding_count'] ?> selesai</td><td><a class="icon-link" href="detail.php?id=<?= (int)$r['id'] ?>">→</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php include __DIR__.'/partials/footer.php'; ?>
