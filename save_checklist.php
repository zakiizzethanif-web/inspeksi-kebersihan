<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('checklist.php');

$items = $pdo->query("SELECT id FROM checklist_items")->fetchAll(PDO::FETCH_COLUMN);
$scores = $_POST['scores'] ?? [];

if (count($scores) !== count($items)) {
    flash('error', 'Belum semua indikator diberi skor. Periksa kembali formulir.');
    redirect('checklist.php');
}

foreach ($items as $id) {
    if (!isset($scores[$id]) || !in_array((int)$scores[$id], [1, 2, 3, 4], true)) {
        flash('error', 'Skor pemeriksaan tidak valid. Silakan ulangi pengisian.');
        redirect('checklist.php');
    }
}

$sum = array_sum(array_map('intval', $scores));
$count = count($items);
$average = $count ? $sum / $count : 0;
$percent = $count ? ($sum / ($count * 4)) * 100 : 0;

// Siapkan direktori penyimpanan foto
$subDir = 'uploads/inspeksi/' . date('Y-m');
$uploadDir = __DIR__ . '/' . $subDir;
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$allowedMime = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];
$maxSize = 5 * 1024 * 1024; // Maksimal 5 MB per foto
$uploadedFiles = [];

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("INSERT INTO checklists (airport_name,area_scope,inspection_date,shift,supervisor,cleaning_officer,general_notes,cleaning_sign,supervisor_sign,coordinator_sign,total_score,max_score,average_score,compliance_percent) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
        trim($_POST['airport_name'] ?? ''),
        trim($_POST['area_scope'] ?? ''),
        $_POST['inspection_date'] ?? date('Y-m-d'),
        $_POST['shift'] ?? '',
        trim($_POST['supervisor'] ?? ''),
        trim($_POST['cleaning_officer'] ?? ''),
        trim($_POST['general_notes'] ?? ''),
        trim($_POST['cleaning_sign'] ?? ''),
        trim($_POST['supervisor_sign'] ?? ''),
        trim($_POST['coordinator_sign'] ?? ''),
        $sum,
        $count * 4,
        $average,
        $percent
    ]);
    $checklistId = (int)$pdo->lastInsertId();

    $insert = $pdo->prepare("INSERT INTO checklist_scores (checklist_id,item_id,score,note,photo_path) VALUES (?,?,?,?,?)");
    $find = $pdo->prepare("INSERT INTO findings (checklist_id,item_id,location,description,photo_path,action_pic,status) VALUES (?,?,?,?,?,?,'Open')");
    $itemStmt = $pdo->prepare("SELECT area,indicator FROM checklist_items WHERE id=?");

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    foreach ($scores as $itemId => $score) {
        $itemId = (int)$itemId;
        $score = (int)$score;
        $note = trim($_POST['notes'][$itemId] ?? '');
        $photoPath = null;

        // Proses upload foto jika dilampirkan pada indikator ini
        if (
            isset($_FILES['photos']['error'][$itemId]) &&
            $_FILES['photos']['error'][$itemId] === UPLOAD_ERR_OK
        ) {
            $tmpName = $_FILES['photos']['tmp_name'][$itemId];
            $fileSize = (int)$_FILES['photos']['size'][$itemId];
            $mime = $finfo->file($tmpName);

            if (!isset($allowedMime[$mime])) {
                throw new RuntimeException("Format foto indikator #{$itemId} harus JPG, PNG, atau WEBP.");
            }
            if ($fileSize > $maxSize) {
                throw new RuntimeException("Ukuran foto indikator #{$itemId} melebihi batas 5 MB.");
            }

            $ext = $allowedMime[$mime];
            $fileName = sprintf('chk_%d_item_%d_%s.%s', $checklistId, $itemId, bin2hex(random_bytes(4)), $ext);
            $destFull = $uploadDir . '/' . $fileName;

            if (!move_uploaded_file($tmpName, $destFull)) {
                throw new RuntimeException("Gagal menyimpan file foto indikator #{$itemId}.");
            }

            $photoPath = $subDir . '/' . $fileName;
            $uploadedFiles[] = $destFull;
        }

        $insert->execute([$checklistId, $itemId, $score, $note, $photoPath]);

        if ($score <= 2 || $note !== '') {
            $itemStmt->execute([$itemId]);
            $meta = $itemStmt->fetch();
            $find->execute([
                $checklistId,
                $itemId,
                $meta['area'],
                $note ?: 'Skor pemeriksaan ' . $score . ' - ' . $meta['indicator'],
                $photoPath,
                ''
            ]);
        }
    }

    $pdo->commit();
    flash('success', 'Pemeriksaan dan dokumentasi foto berhasil disimpan.');
    redirect('detail.php?id=' . $checklistId);
} catch (Throwable $e) {
    $pdo->rollBack();
    foreach ($uploadedFiles as $file) {
        if (is_file($file)) @unlink($file);
    }
    flash('error', 'Gagal menyimpan pemeriksaan: ' . $e->getMessage());
    redirect('checklist.php');
}