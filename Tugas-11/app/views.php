<?php
function icon(string $name): string
{
    $paths = [
        'arrow' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        'home' => '<path d="m3 10 9-7 9 7v10H3zM9 20v-7h6v7"/>',
        'users' =>
            '<circle cx="9" cy="8" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3m1-16a3 3 0 0 1 0 6m3 10v-3a6 6 0 0 0-2-4"/>',
        'shield' => '<path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6z"/><path d="m8 12 3 3 5-6"/>',
        'logout' => '<path d="M9 4H4v16h5m5-12 4 4-4 4m-6-4h14"/>',
        'book' => '<path d="M12 5v16M12 5C8 2 3 3 3 3v15s5-1 9 3c4-4 9-3 9-3V3s-5-1-9 2Z"/>',
        'eye' =>
            '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'alert' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v6m0 3v1"/>',
    ];
    return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' .
        ($paths[$name] ?? $paths['book']) .
        '</svg>';
}

function brand(): void
{
    ?>
    <a class="brand" href="index.php" aria-label="Nusa, halaman utama">
        <span class="brand-mark" aria-hidden="true">
            <i></i>
            <i></i>
            <i></i>
            <i></i>
        </span>
        <span>nusa<span class="brand-dot">.</span><small>PORTAL SEKOLAH</small></span>
    </a>
    <?php
}

function page_head(string $title, string $class = ''): void
{
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> — Nusa</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body class="<?= e($class) ?>">
<?php
}

function shell_start(array $user, string $title, string $active = 'dashboard'): void
{
    page_head($title, 'app-page');
    ?>
    <a class="skip-link" href="#main">Lewati navigasi</a>
    <div class="container">
        <header class="header">
            <?php brand(); ?>
            <p><?= e($user['name']) ?> (<?= e(ROLES[$user['role']]['label']) ?>)</p>
        </header>
        <nav class="menu" aria-label="Menu utama">
            <a
                href="dashboard.php"
                <?= $active === 'dashboard' ? 'aria-current="page"' : '' ?>
            >Dashboard</a>
            <?php if ($user['role'] === 'admin'): ?>
                <a
                    href="users.php"
                    <?= $active === 'users' ? 'aria-current="page"' : '' ?>
                >Akun pengguna</a>
            <?php endif; ?>
            <form action="logout.php" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button type="submit">Keluar dari akun</button>
            </form>
        </nav>
        <main id="main">
<?php
}

function shell_end(): void
{
    ?>
        </main>
        <footer>SMK Nusantara &copy; <?= date('Y') ?></footer>
    </div>
</body>
</html>
<?php
}
