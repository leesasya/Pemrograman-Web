<?php
require __DIR__ . '/functions.php';
try {
    $siswa = db()->query('SELECT * FROM calon_siswa ORDER BY id ASC')->fetchAll();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    fail_page(503, 'Tabel calon_siswa belum tersedia. Import database.sql terlebih dahulu.');
}
page_header('Siswa yang Sudah Mendaftar');
?>
<div class="breadcrumb"><a href="index.php">Beranda</a><span aria-hidden="true">/</span><span>Data pendaftar</span></div>
<div class="page-heading"><div><span class="eyebrow">PPDB SMK NUSANTARA</span><h1>Setiap perjalanan<br>berawal dari sini.</h1><p>Kelola biodata calon siswa yang sudah mendaftar.</p></div>
<a class="button button-blue" href="form-daftar.php"><span aria-hidden="true">+</span> Tambah siswa</a></div>
<?php if (isset($_SESSION['success'])): ?>
    <p class="notice success" role="status"><?= e($_SESSION['success']) ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>
<section class="data-card"><div class="data-card-heading"><div><h2>Siswa yang sudah mendaftar</h2><p>Daftar biodata calon siswa SMK Nusantara.</p></div><span class="data-label">Data pendaftaran</span></div>
<div class="table-scroll" role="region" aria-label="Daftar calon siswa" tabindex="0">
<table>
    <caption class="sr-only">Data pendaftar PPDB Online SMK Nusantara</caption>
    <thead><tr><th scope="col">No</th><th scope="col">Nama</th><th scope="col">Alamat</th><th scope="col">Jenis Kelamin</th><th scope="col">Agama</th><th scope="col">Sekolah Asal</th><th scope="col">Tindakan</th></tr></thead>
    <tbody>
    <?php foreach ($siswa as $index => $row): ?>
        <tr><td><?= $index + 1 ?></td><td><?= e($row['nama']) ?></td><td class="alamat"><?= e($row['alamat']) ?></td>
            <td><?= e(ucfirst($row['jenis_kelamin'])) ?></td><td><?= e($row['agama']) ?></td><td><?= e($row['sekolah_asal']) ?></td>
            <td class="row-actions"><a class="edit-action" href="form-edit.php?id=<?= e($row['id']) ?>">Edit</a> <a class="delete-action" href="hapus.php?id=<?= e($row['id']) ?>">Hapus</a></td></tr>
    <?php endforeach; ?>
    <?php if (!$siswa): ?><tr><td colspan="7"><div class="empty-state"><span class="empty-icon" aria-hidden="true">+</span><h3>Awal dari perjalanan baru</h3><p>Belum ada siswa yang mendaftar.</p><a href="form-daftar.php">Daftar siswa baru <span aria-hidden="true">→</span></a></div></td></tr><?php endif; ?>
    </tbody>
</table>
</div>
<div class="table-footer"><p>Total: <strong><?= count($siswa) ?></strong></p><span>pendaftar tersimpan</span></div></section>
<p class="table-tip">Perlu memperbarui biodata? Pilih Edit pada baris siswa yang sesuai.</p>
<?php page_footer(); ?>
