<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['id']??0);$status=($_POST['status']??'Open')==='Closed'?'Closed':'Open';
 $stmt=$pdo->prepare("UPDATE findings SET action_pic=?,target_date=?,status=?,updated_at=NOW() WHERE id=?");
 $stmt->execute([trim($_POST['action_pic']??''),($_POST['target_date']??'')?:null,$status,$id]);
 flash('success','Tindak lanjut temuan berhasil diperbarui.');redirect('temuan.php');
}
$rows=$pdo->query("SELECT f.*,c.inspection_date,c.shift,c.airport_name,ci.indicator FROM findings f JOIN checklists c ON c.id=f.checklist_id LEFT JOIN checklist_items ci ON ci.id=f.item_id ORDER BY (f.status='Open') DESC,f.created_at DESC")->fetchAll();
$pageTitle='Temuan & tindak lanjut';include __DIR__.'/partials/header.php';
?>
<div class="page-heading"><div><span class="eyebrow">FOLLOW-UP MONITORING</span><h1>Temuan & tindak lanjut</h1><p>Pantau perbaikan dan ubah status temuan setelah tindakan selesai.</p></div></div>
<section class="stats-grid compact-stats"><article class="stat-card"><div class="stat-icon orange">!</div><div><span>Temuan terbuka</span><strong><?= count(array_filter($rows,fn($r)=>$r['status']==='Open')) ?></strong></div></article><article class="stat-card"><div class="stat-icon green">✓</div><div><span>Temuan selesai</span><strong><?= count(array_filter($rows,fn($r)=>$r['status']==='Closed')) ?></strong></div></article></section>
<section class="panel"><div class="panel-head"><div><span class="eyebrow">DAFTAR TEMUAN</span><h2>Daftar tindak lanjut</h2></div></div>
<?php if(!$rows): ?><div class="empty-state"><div>⚑</div><h3>Belum ada temuan</h3><p>Temuan akan tercatat otomatis dari hasil pemeriksaan.</p></div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Tanggal / shift</th><th>Area / lokasi</th><th>Uraian temuan</th><th>Tindakan & PIC</th><th>Target selesai</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e(date('d M Y',strtotime($r['inspection_date']))) ?><small class="sub-cell"><?= e($r['shift']) ?></small></td><td><b><?= e($r['location']) ?></b><small class="sub-cell"><?= e($r['airport_name']) ?></small></td><td><?= e($r['description']) ?></td><td colspan="4"><form class="inline-edit" method="post"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input name="action_pic" value="<?= e($r['action_pic']) ?>" placeholder="Tindakan / PIC"><input type="date" name="target_date" value="<?= e($r['target_date']) ?>"><select name="status"><option <?= $r['status']==='Open'?'selected':'' ?>>Open</option><option <?= $r['status']==='Closed'?'selected':'' ?>>Closed</option></select><button class="btn btn-small btn-primary">Simpan</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php include __DIR__.'/partials/footer.php'; ?>
