<?php
require dirname(__DIR__) . '/app/bootstrap.php';

$user = require_login();
$role = ROLES[$user['role']];

shell_start($user, 'Dashboard');
?>
<h1><?= e($role['title']) ?></h1>
<section class="welcome-panel">
    <div>
        <h2>Halo, <?= e(explode(' ', $user['name'])[0]) ?>.</h2>
        <p>Anda masuk sebagai <strong><?= e($role['label']) ?></strong>.</p>
        <p><?= e($role['description']) ?></p>
        <a href="<?= $user['role'] === 'admin' ? 'users.php' : '#profil' ?>">
            <?= $user['role'] === 'admin' ? 'Lihat akun pengguna' : 'Lihat profil saya' ?>
        </a>
    </div>
    <div class="welcome-art" aria-hidden="true">
        <div class="art-grid"></div>
        <div class="id-card">
            <span class="id-card-icon"><?= icon('book') ?></span>
            <span class="id-card-name">nusa.</span>
            <div class="id-avatar"><?= e(substr($user['name'], 0, 1)) ?></div>
            <strong><?= e($role['label']) ?></strong>
            <span class="id-card-lines"></span>
            <span class="id-check"><?= icon('check') ?></span>
        </div>
    </div>
</section>
<section id="profil" class="panel">
    <h2>Profil akun</h2>
    <dl class="profile-details">
        <div>
            <dt>Nama</dt>
            <dd><?= e($user['name']) ?></dd>
        </div>
        <div>
            <dt>Username</dt>
            <dd><?= e($user['username']) ?></dd>
        </div>
        <div>
            <dt>Peran</dt>
            <dd><?= e($role['label']) ?></dd>
        </div>
        <div>
            <dt>Status sesi</dt>
            <dd>Sudah masuk</dd>
        </div>
    </dl>
</section>
<section class="panel">
    <h2>Hak akses</h2>
    <p><?= e($role['scope']) ?></p>
    <ul class="access-list">
        <?php foreach ($role['access'] as $item): ?>
            <li><?= e($item) ?></li>
        <?php endforeach; ?>
    </ul>
</section>
<?php shell_end(); ?>
