<?php
require dirname(__DIR__) . '/app/bootstrap.php';

$user = require_login();

if ($user['role'] !== 'admin') {
    http_response_code(403);
    shell_start($user, 'Akses dibatasi');
    ?>
    <h1>403 - Ruang ini khusus admin.</h1>
    <p>
        Akun <?= e(ROLES[$user['role']]['label']) ?> tidak memiliki izin
        untuk melihat daftar seluruh pengguna.
    </p>
    <a href="dashboard.php">Kembali ke dashboard</a>
    <?php
    shell_end();
    exit;
}

$users = db()->query('SELECT id, name, username, role FROM users ORDER BY id')->fetchAll();
shell_start($user, 'Akun pengguna', 'users');
?>
<h1>Akun pengguna</h1>
<p>Jumlah akun: <?= count($users) ?>. Halaman ini hanya dapat dibuka oleh admin.</p>
<div class="table-scroll">
    <table>
        <caption class="sr-only">Daftar akun dan peran warga sekolah</caption>
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama</th>
                <th scope="col">Username</th>
                <th scope="col">Peran</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $index => $account): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= e($account['name']) ?></td>
                    <td><?= e($account['username']) ?></td>
                    <td><?= e(ROLES[$account['role']]['label']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<p class="table-note">Password tidak ditampilkan pada daftar akun.</p>
<?php shell_end(); ?>
