<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM checklists WHERE id=?");
$stmt->execute([$id]);
$c = $stmt->fetch();
if (!$c) { flash('error', 'Data pemeriksaan tidak ditemukan.'); redirect('index.php'); }

$s = $pdo->prepare("SELECT ci.*, cs.score, cs.note, cs.photo_path FROM checklist_scores cs JOIN checklist_items ci ON ci.id=cs.item_id WHERE cs.checklist_id=? ORDER BY ci.sort_order");
$s->execute([$id]);
$scores = $s->fetchAll();

$f = $pdo->prepare("SELECT * FROM findings WHERE checklist_id=? ORDER BY created_at DESC");
$f->execute([$id]);
$findings = $f->fetchAll();

$photos = array_filter($scores, fn($r) => !empty($r['photo_path']));

$pageTitle = 'Detail pemeriksaan';
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading">
  <div>
    <span class="eyebrow">HASIL INSPEKSI</span>
    <h1>Detail pemeriksaan</h1>
    <p><?= e($c['airport_name']) ?> · <?= e(date('d F Y', strtotime($c['inspection_date']))) ?> · Shift <?= e($c['shift']) ?></p>
  </div>
  <div class="heading-actions">
    <button class="btn btn-outline" onclick="window.print()">Cetak / PDF</button>
    <a class="btn btn-primary" href="checklist.php">＋ Pemeriksaan baru</a>
  </div>
</div>

<div class="detail-summary">
 <div class="panel detail-main">
   <span class="eyebrow">TINGKAT KEPATUHAN</span>
   <div class="big-percent"><?= number_format((float)$c['compliance_percent'], 1) ?><small>%</small></div>
   <span class="badge <?= score_badge((float)$c['average_score']) ?>"><?= e(score_label((float)$c['average_score'])) ?></span>
   <div class="progress large-progress"><i style="width:<?= min(100, (float)$c['compliance_percent']) ?>%"></i></div>
   <small>Skor <?= e($c['total_score']) ?> dari <?= e($c['max_score']) ?></small>
 </div>
 <div class="panel detail-info">
   <div class="info-pair"><span>Area</span><b><?= e($c['area_scope']) ?></b></div>
   <div class="info-pair"><span>Pengawas</span><b><?= e($c['supervisor']) ?></b></div>
   <div class="info-pair"><span>Petugas cleaning service</span><b><?= e($c['cleaning_officer'] ?: '-') ?></b></div>
   <div class="info-pair"><span>Catatan umum</span><b><?= nl2br(e($c['general_notes'] ?: '-')) ?></b></div>
 </div>
</div>

<section class="panel">
  <div class="panel-head">
    <div><span class="eyebrow">HASIL PER INDIKATOR</span><h2>Rekap penilaian</h2></div>
    <span class="count-pill"><?= count($scores) ?> INDIKATOR</span>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>No.</th><th>Area</th><th>Indikator pemeriksaan</th><th>Frekuensi</th><th>Skor</th><th>Catatan</th><th>Foto</th></tr>
      </thead>
      <tbody>
      <?php foreach ($scores as $r): ?>
        <tr>
          <td><?= (int)$r['sort_order'] ?></td>
          <td><?= e($r['area']) ?></td>
          <td><?= e($r['indicator']) ?></td>
          <td><?= e($r['frequency']) ?></td>
          <td><span class="score-chip"><?= (int)$r['score'] ?>/4</span></td>
          <td><?= e($r['note'] ?: '-') ?></td>
          <td>
            <?php if (!empty($r['photo_path'])): ?>
              <a href="<?= e($r['photo_path']) ?>" target="_blank" class="thumb-link" title="Lihat foto ukuran penuh">
                <img src="<?= e($r['photo_path']) ?>" alt="Dokumentasi" class="table-thumb">
              </a>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php if ($photos): ?>
<section class="panel">
  <div class="panel-head">
    <div><span class="eyebrow">DOKUMENTASI LAPANGAN</span><h2>Galeri foto pemeriksaan</h2></div>
    <span class="count-pill"><?= count($photos) ?> FOTO</span>
  </div>
  <div class="photo-gallery">
    <?php foreach ($photos as $p): ?>
      <a href="<?= e($p['photo_path']) ?>" target="_blank" class="gallery-card">
        <img src="<?= e($p['photo_path']) ?>" alt="<?= e($p['indicator']) ?>">
        <div class="gallery-caption">
          <span class="score-chip"><?= (int)$p['score'] ?>/4</span>
          <strong>#<?= (int)$p['sort_order'] ?> · <?= e($p['area']) ?></strong>
          <p><?= e($p['indicator']) ?></p>
          <?php if (!empty($p['note'])): ?><small>Catatan: <?= e($p['note']) ?></small><?php endif; ?>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="panel">
  <div class="panel-head">
    <div><span class="eyebrow">TINDAK LANJUT</span><h2>Temuan pemeriksaan</h2></div>
    <a class="text-link" href="temuan.php">Kelola semua temuan →</a>
  </div>
  <?php if (!$findings): ?>
    <div class="mini-empty">Tidak ada temuan yang tercatat pada pemeriksaan ini.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Lokasi</th><th>Uraian temuan</th><th>Tindakan / PIC</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($findings as $x): ?>
          <tr>
            <td><?= e($x['location']) ?></td>
            <td><?= e($x['description']) ?></td>
            <td><?= e($x['action_pic'] ?: '-') ?></td>
            <td><span class="badge <?= $x['status'] === 'Closed' ? 'success' : 'warning' ?>"><?= e($x['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>