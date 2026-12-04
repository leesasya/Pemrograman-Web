<?php

declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');
ini_set('session.use_strict_mode', '1');
session_name('nusa_reporting');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

const MAX_FOTO = 2 * 1024 * 1024;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}

function db(): PDO
{
    static $db = null;

    if ($db === null) {
        $file = dirname(__DIR__) . '/database.sqlite';
        if (!is_file($file)) {
            fail(503, 'Database belum tersedia. Jalankan setup.php melalui terminal.');
        }

        try {
            $db = new PDO('sqlite:' . $file, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $error) {
            error_log($error->getMessage());
            fail(503, 'Database tidak dapat diakses.');
        }
    }

    return $db;
}

function csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        fail(405, 'Gunakan formulir untuk mengirim data.');
    }

    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !hash_equals(csrf(), $token)) {
        fail(403, 'Formulir tidak valid. Muat ulang halaman dan coba kembali.');
    }
}

function id_from(mixed $value): int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        fail(400, 'ID pendaftar tidak valid.');
    }

    return $id;
}

function find_student(int $id): array
{
    $query = db()->prepare(
        'SELECT id, nama, email, telepon, jenis_kelamin, tanggal_lahir, alamat,
                tanggal_daftar, (foto IS NOT NULL) AS ada_foto
         FROM pendaftar WHERE id = ?'
    );
    $query->execute([$id]);
    $student = $query->fetch();

    if (!$student) {
        fail(404, 'Data pendaftar tidak ditemukan.');
    }

    return $student;
}

function registration_number(array $student): string
{
    return 'REG-' . substr($student['tanggal_daftar'], 0, 4) . '-'
        . str_pad((string) $student['id'], 4, '0', STR_PAD_LEFT);
}

function display_date(?string $value): string
{
    return $value ? date('d-m-Y', strtotime($value)) : 'Belum diisi';
}

function photo_upload(): array
{
    $file = $_FILES['foto'] ?? null;
    if ($file === null || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
        return [null, null, null];
    }

    if (($file['error'] ?? null) !== UPLOAD_ERR_OK) {
        return [null, null, 'Unggah pas foto gagal. Gunakan JPG/PNG maksimal 2 MB.'];
    }

    if (!is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])
        || $file['size'] < 1 || $file['size'] > MAX_FOTO) {
        return [null, null, 'Ukuran pas foto harus lebih dari 0 dan maksimal 2 MB.'];
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $size = @getimagesize($file['tmp_name']);
    if (!in_array($mime, ['image/jpeg', 'image/png'], true) || !$size || $size['mime'] !== $mime
        || $size[0] > 4096 || $size[1] > 4096) {
        return [null, null, 'Pas foto harus gambar JPG/PNG yang valid, maksimal 4096 x 4096 piksel.'];
    }

    $bytes = file_get_contents($file['tmp_name']);
    return $bytes === false
        ? [null, null, 'Pas foto tidak dapat dibaca. Pilih ulang file.']
        : [$bytes, $mime, null];
}

function message(string $text, string $target, bool $success = false): never
{
    $_SESSION['message'] = ['text' => $text, 'success' => $success];
    redirect($target);
}

function page_header(string $title): void
{
    $route = basename($_SERVER['SCRIPT_NAME']);
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> - Pendaftaran Nusantara</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <div class="container">
        <header>
            <div class="site-brand">
                <span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                <div><strong>Nusa</strong><small>Pendaftaran mahasiswa</small></div>
            </div>
            <span>Portal administrasi</span>
        </header>
        <nav>
            <a href="index.php" <?= $route === 'index.php' ? 'aria-current="page"' : '' ?>>Dashboard</a>
            <a href="form-daftar.php" <?= $route === 'form-daftar.php' ? 'aria-current="page"' : '' ?>>Tambah pendaftar</a>
        </nav>
        <main>
            <h1><?= e($title) ?></h1>
            <?php if ($message): ?>
                <p class="message <?= $message['success'] ? 'success' : 'error' ?>" role="status">
                    <?= e($message['text']) ?>
                </p>
            <?php endif; ?>
    <?php
}

function page_footer(): void
{
    ?>
        </main>
        <footer>Latihan PDF Reporting - Pemrograman Web</footer>
    </div>
    </body>
    </html>
    <?php
}

function fail(int $status, string $text): never
{
    http_response_code($status);
    page_header('Permintaan tidak dapat diproses');
    echo '<p role="alert">' . e($text) . '</p><a href="index.php">Kembali ke dashboard</a>';
    page_footer();
    exit;
}
