<?php

require dirname(__DIR__) . '/app/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    $student = find_student(id_from($_POST['id'] ?? null));
    $query = db()->prepare('DELETE FROM pendaftar WHERE id = ?');
    $query->execute([$student['id']]);
    message('Data pendaftaran dan pas foto berhasil dihapus.', 'index.php', true);
}

$student = find_student(id_from($_GET['id'] ?? null));
page_header('Konfirmasi Hapus File');
?>
<p>Hapus pendaftaran <strong><?= e($student['nama']) ?></strong> (<?= e(registration_number($student)) ?>)?</p>
<p>Data biodata dan pas foto akan dihapus. PDF yang sudah diunduh ke komputer tetap tersimpan.</p>
<form action="hapus.php" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
    <input type="hidden" name="id" value="<?= $student['id'] ?>">
    <button type="submit" class="danger">Ya, hapus</button>
    <a href="index.php">Batal</a>
</form>
<?php page_footer(); ?>
