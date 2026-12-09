<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
$items = $pdo->query("SELECT * FROM checklist_items ORDER BY sort_order")->fetchAll();
$grouped = [];
foreach($items as $item) $grouped[$item['area']][] = $item;
$pageTitle = 'Checklist inspeksi';
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading">
  <div>
    <span class="eyebrow">FORMULIR DIGITAL</span>
    <h1>Pemeriksaan kebersihan</h1>
    <p>Isi informasi inspeksi, berikan skor, dan unggah foto dokumentasi jika diperlukan.</p>
  </div>
  <a class="btn btn-outline" href="index.php">← Dashboard</a>
</div>

<form action="save_checklist.php" method="post" enctype="multipart/form-data" id="inspectionForm">
<section class="panel form-panel">
 <div class="section-title"><span class="step">01</span><div><h2>Informasi pemeriksaan</h2><p>Lengkapi data pelaksanaan inspeksi.</p></div></div>
 <div class="form-grid">
  <label>Nama bandar udara<input name="airport_name" required placeholder="Contoh: Bandar Udara ..."></label>
  <label>Area pengawasan<select name="area_scope" required><option value="">Pilih area</option><option>Terminal / Toilet / Landside / Airside / Cargo</option><option>Terminal Penumpang</option><option>Gudang Cargo</option><option>Seluruh Area</option></select></label>
  <label>Hari, tanggal<input type="date" name="inspection_date" value="<?= date('Y-m-d') ?>" required></label>
  <label>Shift<select name="shift" required><option value="">Pilih shift</option><option>Pagi</option><option>Siang</option><option>Malam</option></select></label>
  <label>Petugas pengawas<input name="supervisor" required placeholder="Nama petugas pengawas"></label>
  <label>Petugas cleaning service<input name="cleaning_officer" placeholder="Nama petugas cleaning service"></label>
 </div>
</section>

<?php $n=0; foreach($grouped as $area=>$areaItems): ?>
<section class="panel checklist-panel">
 <div class="section-title">
   <span class="step"><?= sprintf('%02d',++$n) ?></span>
   <div><h2><?= e($area) ?></h2><p><?= count($areaItems) ?> indikator pemeriksaan</p></div>
   <span class="count-pill"><?= count($areaItems) ?> ITEM</span>
 </div>
 <div class="score-guide"><span><b>4</b> Sangat Baik</span><span><b>3</b> Baik</span><span><b>2</b> Kurang</span><span><b>1</b> Buruk</span></div>
 <div class="check-items">
 <?php foreach($areaItems as $it): $id = (int)$it['id']; ?>
  <div class="check-item">
   <div class="item-number"><?= (int)$it['sort_order'] ?></div>
   <div class="item-description">
     <strong><?= e($it['indicator']) ?></strong>
     <small><?= e($it['frequency']) ?></small>
   </div>
   <div class="score-options" role="group" aria-label="Skor indikator <?= e($it['indicator']) ?>">
    <?php for($s=4;$s>=1;$s--): ?>
      <label class="score-choice score-<?= $s ?>">
        <input type="radio" name="scores[<?= $id ?>]" value="<?= $s ?>" required>
        <span><?= $s ?></span>
      </label>
    <?php endfor; ?>
   </div>
   <div class="item-extras">
     <input class="item-note" name="notes[<?= $id ?>]" placeholder="Catatan / temuan (opsional)">
     <div class="photo-upload-wrap">
       <label class="photo-btn" for="photo_<?= $id ?>">
         <span>📷</span> <span class="photo-label-text">Foto Dokumentasi</span>
       </label>
       <input type="file" id="photo_<?= $id ?>" name="photos[<?= $id ?>]" accept="image/jpeg,image/png,image/webp" capture="environment" class="photo-input" hidden>
       <div class="photo-preview-box" id="preview_<?= $id ?>" hidden>
         <img src="" alt="Preview foto">
         <button type="button" class="remove-photo-btn" data-target="<?= $id ?>" title="Hapus foto">×</button>
       </div>
     </div>
   </div>
  </div>
 <?php endforeach; ?>
 </div>
</section>
<?php endforeach; ?>

<section class="panel form-panel">
 <div class="section-title"><span class="step">07</span><div><h2>Catatan umum &amp; pengesahan</h2><p>Tambahkan kesimpulan atau informasi lain bila diperlukan.</p></div></div>
 <label>Catatan pemeriksaan<textarea name="general_notes" rows="3" placeholder="Tulis catatan umum pemeriksaan..."></textarea></label>
 <div class="form-grid signature-grid">
  <label>Nama petugas cleaning service<input name="cleaning_sign" placeholder="Nama / tanda tangan"></label>
  <label>Nama petugas pengawas<input name="supervisor_sign" placeholder="Nama / tanda tangan"></label>
  <label>Nama koordinator / supervisor<input name="coordinator_sign" placeholder="Nama / tanda tangan"></label>
 </div>
</section>

<div class="sticky-submit">
  <div><b id="progressText">0 dari <?= count($items) ?> indikator dinilai</b><small>Pastikan seluruh indikator telah diberi skor.</small></div>
  <button class="btn btn-primary btn-lg" type="submit">Simpan pemeriksaan <span>→</span></button>
</div>
</form>
<?php include __DIR__ . '/partials/footer.php'; ?>