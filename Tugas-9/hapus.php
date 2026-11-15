<?php
require __DIR__ . '/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    $id = siswa_id($_POST['id'] ?? null);
    find_siswa($id);
    try {
        $query = db()->prepare('DELETE FROM calon_siswa WHERE id = ?');
        $query->execute([$id]);
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        fail_page(503, 'Data gagal dihapus. Silakan coba kembali.');
    }
    $_SESSION['success'] = 'Data siswa berhasil dihapus!';
    redirect('list-siswa.php');
}
$siswa = find_siswa(siswa_id($_GET['id'] ?? null));
page_header('Konfirmasi Hapus Siswa');
?>
<div class="breadcrumb"><a href="index.php">Beranda</a><span aria-hidden="true">/</span><a href="list-siswa.php">Data pendaftar</a><span aria-hidden="true">/</span><span>Hapus data</span></div>
<section class="message-card delete-card"><div class="delete-symbol" aria-hidden="true">!</div><span class="eyebrow">KONFIRMASI PENGHAPUSAN</span><h1>Hapus data siswa?</h1>
<p>Yakin ingin menghapus pendaftaran <strong><?= e($siswa['nama']) ?></strong> dari <?= e($siswa['sekolah_asal']) ?>?</p>
<p>Data yang sudah dihapus tidak dapat dikembalikan.</p>
<form action="hapus.php" method="post">
    <?php csrf_field(); ?>
    <input type="hidden" name="id" value="<?= e($siswa['id']) ?>">
    <div class="actions"><button class="button button-danger" type="submit">Ya, Hapus</button><a class="button button-outline" href="list-siswa.php">Batal</a></div>
</form>
</section>
<?php page_footer(); ?>
