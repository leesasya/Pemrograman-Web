<?php

require dirname(__DIR__) . '/app/functions.php';
$students = db()->query(
    'SELECT id, nama, email, telepon, tanggal_lahir, jenis_kelamin, alamat, tanggal_daftar,
            (foto IS NOT NULL) AS ada_foto FROM pendaftar ORDER BY id DESC'
)->fetchAll();
page_header('Dashboard Data Mahasiswa');
?>
<div class="dashboard-toolbar">
    <p><strong><?= count($students) ?> mahasiswa</strong> terdaftar</p>
    <a class="button" href="form-daftar.php">+ Tambah pendaftar</a>
</div>
<div class="table-scroll" tabindex="0" role="region" aria-label="Tabel data mahasiswa, geser untuk melihat seluruh kolom">
    <table>
        <thead>
            <tr><th>No</th><th>Pas foto</th><th>Mahasiswa</th><th>Kontak</th><th>Tanggal lahir</th><th>Jenis kelamin</th><th>Alamat</th><th>Tindakan</th></tr>
        </thead>
        <tbody>
            <?php foreach ($students as $index => $student): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td>
                        <?php if ($student['ada_foto']): ?>
                            <img class="pas-foto" src="foto.php?id=<?= $student['id'] ?>" alt="Pas foto <?= e($student['nama']) ?>">
                        <?php else: ?>
                            <span class="no-photo">Tanpa foto</span>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= e($student['nama']) ?></strong><br><small><?= e(registration_number($student)) ?></small></td>
                    <td><?= e($student['email']) ?><br><span class="contact-secondary"><?= e($student['telepon']) ?></span></td>
                    <td class="date-cell"><?= e(display_date($student['tanggal_lahir'])) ?></td>
                    <td><?= e($student['jenis_kelamin']) ?></td>
                    <td><?= nl2br(e($student['alamat'])) ?></td>
                    <td class="row-actions">
                        <a class="button" href="cetak-bukti.php?id=<?= $student['id'] ?>" target="_blank" rel="noopener">Cetak Bukti PDF</a>
                        <a class="secondary-link danger-link" href="hapus.php?id=<?= $student['id'] ?>">Hapus File</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$students): ?>
                <tr><td colspan="8">Belum ada data mahasiswa.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="report-download">
    <div><strong>Laporan data mahasiswa</strong><p>Seluruh biodata dalam satu dokumen PDF.</p></div>
    <a class="button" href="laporan.php?download=1">Unduh PDF Data Mahasiswa</a>
</div>
<?php page_footer(); ?>
