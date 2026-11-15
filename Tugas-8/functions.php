<?php
declare(strict_types=1);


header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');


function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url, true, 303);
    exit;
}

function page_header(string $title): void
{
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . ' | PPDB Online SMK Nusantara</title>';
    echo '<meta name="theme-color" content="#125fc5"><link rel="icon" href="assets/brand.svg" type="image/svg+xml">';
    echo '<link rel="stylesheet" href="style.css"></head><body><a class="skip-link" href="#main">Langsung ke konten</a>';
    $route = basename($_SERVER['SCRIPT_NAME']);
    ?>
    <header class="site-header"><div class="nav-wrap">
        <a class="brand" href="index.php" aria-label="SMK Nusantara, beranda"><img src="assets/brand.svg" width="42" height="42" alt=""><span>SMK Nusantara<small>Penerimaan siswa baru</small></span></a>
        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="index.php" <?= $route === 'index.php' ? 'aria-current="page"' : '' ?>>Beranda</a>
            <a href="index.php#panduan">Panduan</a>
            <a href="../Tugas-9/list-siswa.php" <?= $route === 'list-siswa.php' ? 'aria-current="page"' : '' ?>>Pendaftar</a>
        </nav>
        <a class="button button-yellow nav-cta" href="../Tugas-9/form-daftar.php">Daftar sekarang <span aria-hidden="true">↗</span></a>
    </div></header><main id="main" class="site-main">
    <?php
}

function page_footer(): void
{
    ?>
    </main><footer class="site-footer"><div class="footer-wrap">
        <a class="brand" href="index.php"><img src="assets/brand.svg" width="36" height="36" alt=""><span>SMK Nusantara<small>Langkah kecil, masa depan besar.</small></span></a>
        <p>PPDB Online · Pendaftaran siswa baru</p>
        <a href="index.php#panduan">Butuh panduan? <span aria-hidden="true">↗</span></a>
    </div></footer></body></html>
    <?php
}

function fail_page(int $status, string $message): void
{
    http_response_code($status);
    page_header('Permintaan tidak dapat diproses');
    echo '<section class="message-card"><span class="eyebrow">PPDB NUSANTARA</span><h1>Permintaan tidak dapat diproses</h1><p role="alert">' . e($message) . '</p>';
    echo '<p><a class="button button-blue" href="index.php">Kembali ke beranda</a></p></section>';
    page_footer();
    exit;
}

function db(): PDO
{
    static $connection;
    if ($connection instanceof PDO) {
        return $connection;
    }
    $config = require __DIR__ . '/config.php';
    try {
        $connection = new PDO(
            'mysql:host=' . $config['host'] . ';port=' . $config['port'] . ';dbname=' . $config['database'] . ';charset=utf8mb4',
            $config['username'], $config['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false]
        );
        return $connection;
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        fail_page(503, 'Database belum tersedia. Pastikan MySQL aktif, import database.sql, lalu periksa config.php.');
    }
}

