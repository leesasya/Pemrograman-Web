<?php
declare(strict_types=1);

session_start();
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'];
const MAX_FOTO_BYTES = 2097152;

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
            <a href="list-siswa.php" <?= $route === 'list-siswa.php' ? 'aria-current="page"' : '' ?>>Pendaftar</a>
        </nav>
        <a class="button button-yellow nav-cta" href="form-daftar.php">Daftar sekarang <span aria-hidden="true">↗</span></a>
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

function csrf_token(): string
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): void
{
    echo '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        fail_page(405, 'Gunakan formulir untuk mengirim data.');
    }
    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        fail_page(403, 'Token formulir tidak valid. Muat ulang formulir dan coba lagi.');
    }
}

function siswa_id($value): int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        fail_page(400, 'ID siswa tidak valid.');
    }
    return $id;
}

function find_siswa(int $id): array
{
    $query = db()->prepare('SELECT id, nama, alamat, jenis_kelamin, agama, sekolah_asal, foto_mime FROM calon_siswa WHERE id = ?');
    $query->execute([$id]);
    $siswa = $query->fetch();
    if (!$siswa) {
        fail_page(404, 'Data siswa tidak ditemukan.');
    }
    return $siswa;
}

function validate_siswa(array $input): array
{
    $data = [];
    $errors = [];
    foreach (['nama' => 64, 'alamat' => 255, 'jenis_kelamin' => 16, 'agama' => 16, 'sekolah_asal' => 64] as $field => $limit) {
        $value = $input[$field] ?? '';
        $data[$field] = is_string($value) ? trim($value) : '';
        $length = preg_match_all('/./us', $data[$field]);
        if ($data[$field] === '') {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' wajib diisi.';
        } elseif ($length === false || $length > $limit) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' maksimal ' . $limit . ' karakter dan harus berupa teks UTF-8.';
        }
    }
    if ($data['jenis_kelamin'] !== '' && !in_array($data['jenis_kelamin'], ['laki-laki', 'perempuan'], true)) {
        $errors[] = 'Pilih jenis kelamin yang tersedia.';
    }
    if ($data['agama'] !== '' && !in_array($data['agama'], AGAMA, true)) {
        $errors[] = 'Pilih agama yang tersedia.';
    }
    return [$data, $errors];
}

function validate_foto(?array $upload, bool $required): array
{
    if ($upload === null || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, null, $required ? 'Pas foto wajib diunggah.' : null];
    }
    if (!isset($upload['error']) || !is_int($upload['error']) || $upload['error'] !== UPLOAD_ERR_OK) {
        return [null, null, 'Upload pas foto gagal. Pilih berkas JPG, PNG, atau WebP maksimal 2 MB.'];
    }
    $size = $upload['size'] ?? 0;
    $tmp = $upload['tmp_name'] ?? '';
    if (!is_int($size) || $size < 1 || $size > MAX_FOTO_BYTES || !is_string($tmp) || !is_uploaded_file($tmp)) {
        return [null, null, 'Pas foto harus berupa gambar maksimal 2 MB.'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) || getimagesize($tmp) === false) {
        return [null, null, 'Format pas foto harus JPG, PNG, atau WebP yang valid.'];
    }
    $bytes = file_get_contents($tmp);
    if ($bytes === false || strlen($bytes) !== $size) {
        return [null, null, 'Pas foto gagal dibaca. Coba unggah kembali.'];
    }
    return [$bytes, $mime, null];
}

function save_siswa(?int $id = null): void
{
    [$data, $errors] = validate_siswa($_POST);
    $url = $id === null ? 'form-daftar.php' : 'form-edit.php?id=' . $id;
    [$foto, $fotoMime, $fotoError] = validate_foto($_FILES['foto'] ?? null, $id === null);
    if ($fotoError !== null) {
        $errors[] = $fotoError;
    }
    if ($errors) {
        $_SESSION['form'] = ['url' => $url, 'data' => $data, 'errors' => $errors];
        redirect($url);
    }
    try {
        if ($id === null) {
            $query = db()->prepare('INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal, foto, foto_mime) VALUES (?, ?, ?, ?, ?, ?, ?)');
            foreach (array_values($data) as $index => $value) {
                $query->bindValue($index + 1, $value, PDO::PARAM_STR);
            }
            $query->bindValue(6, $foto, PDO::PARAM_LOB);
            $query->bindValue(7, $fotoMime, PDO::PARAM_STR);
            $query->execute();
        } else {
            if ($foto !== null) {
                $query = db()->prepare('UPDATE calon_siswa SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ?, sekolah_asal = ?, foto = ?, foto_mime = ? WHERE id = ?');
            } else {
                $query = db()->prepare('UPDATE calon_siswa SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ?, sekolah_asal = ? WHERE id = ?');
            }
            foreach (array_values($data) as $index => $value) {
                $query->bindValue($index + 1, $value, PDO::PARAM_STR);
            }
            if ($foto !== null) {
                $query->bindValue(6, $foto, PDO::PARAM_LOB);
                $query->bindValue(7, $fotoMime, PDO::PARAM_STR);
                $query->bindValue(8, $id, PDO::PARAM_INT);
            } else {
                $query->bindValue(6, $id, PDO::PARAM_INT);
            }
            $query->execute();
        }
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        $_SESSION['form'] = ['url' => $url, 'data' => $data, 'errors' => ['Data gagal disimpan. Periksa koneksi database lalu coba lagi.']];
        redirect($url);
    }
    unset($_SESSION['form']);
    $_SESSION['success'] = $id === null ? 'Pendaftaran siswa berhasil!' : 'Data siswa berhasil diperbarui!';
    redirect('list-siswa.php');
}

function render_form(array $data, bool $editing = false): void
{
    $url = $editing ? 'form-edit.php?id=' . $data['id'] : 'form-daftar.php';
    $state = $_SESSION['form'] ?? [];
    ?>
    <div class="breadcrumb"><a href="index.php">Beranda</a><span aria-hidden="true">/</span><span><?= $editing ? 'Edit data siswa' : 'Pendaftaran siswa' ?></span></div>
    <div class="registration-layout"><aside class="registration-aside">
        <span class="tag">PPDB ONLINE</span>
        <h1><?= $editing ? 'Data yang tepat.<br>Langkah yang mantap.' : 'Masa depanmu<br>dimulai di sini.' ?></h1>
        <p><?= $editing ? 'Perbarui biodata agar informasi pendaftaranmu selalu sesuai.' : 'Ambil langkah pertama bersama SMK Nusantara. Isi biodatamu dan mulai perjalanan baru.' ?></p>
        <ol class="aside-steps"><li><span>01</span>Lengkapi biodata diri</li><li><span>02</span>Periksa kembali isianmu</li><li><span>03</span>Simpan dan lihat pendaftaran</li></ol>
        <img class="aside-campus" src="assets/campus.svg" alt="Ilustrasi gedung SMK Nusantara" width="720" height="530">
        <div class="aside-note">Ruang untuk belajar. Bekal untuk masa depan.</div>
    </aside><section class="form-card" aria-labelledby="form-title">
        <div class="form-heading"><span class="eyebrow">SATU LANGKAH LEBIH DEKAT</span>
        <h2 id="form-title"><?= $editing ? 'Edit data siswa' : 'Registrasi siswa' ?></h2>
        <p><?= $editing ? 'Sesuaikan informasi di bawah, lalu simpan perubahan.' : 'Kenalan dulu, yuk. Lengkapi biodata calon siswa di bawah.' ?></p></div>
    <?php
    if (($state['url'] ?? '') === $url) {
        $data = array_merge($data, $state['data']);
        unset($_SESSION['form']);
        echo '<div role="alert" class="notice error"><strong>Periksa kembali formulir:</strong><ul>';
        foreach ($state['errors'] as $error) {
            echo '<li>' . e($error) . '</li>';
        }
        echo '</ul></div>';
    }
    echo '<form class="student-form" action="' . ($editing ? 'proses-edit.php' : 'proses-pendaftaran.php') . '" method="post" enctype="multipart/form-data"><fieldset><legend class="sr-only">Data calon siswa</legend><div class="form-grid">';
    csrf_field();
    if ($editing) {
        echo '<input type="hidden" name="id" value="' . e($data['id']) . '">';
    }
    ?>
    <p class="field full"><label for="nama">Nama lengkap <span>*</span></label>
        <input id="nama" name="nama" placeholder="Nama lengkap sesuai identitas" maxlength="64" required value="<?= e($data['nama'] ?? '') ?>" autocomplete="name"></p>
    <p class="field full"><label for="alamat">Alamat <span>*</span></label>
        <textarea id="alamat" name="alamat" placeholder="Jalan, nomor rumah, dan kota tempat tinggal" maxlength="255" rows="3" required autocomplete="street-address"><?= e($data['alamat'] ?? '') ?></textarea></p>
    <div class="field"><span id="gender-label" class="field-label">Jenis kelamin <span>*</span></span>
        <div class="radio-group" role="group" aria-labelledby="gender-label">
        <?php foreach (['laki-laki' => 'Laki-laki', 'perempuan' => 'Perempuan'] as $value => $label): ?>
            <label><input type="radio" name="jenis_kelamin" value="<?= e($value) ?>" required <?= ($data['jenis_kelamin'] ?? '') === $value ? 'checked' : '' ?>> <?= e($label) ?></label>
        <?php endforeach; ?>
        </div>
    </div>
    <p class="field"><label for="agama">Agama <span>*</span></label><select id="agama" name="agama" required>
        <option value="">Pilih agama</option>
        <?php foreach (AGAMA as $agama): ?>
            <option value="<?= e($agama) ?>" <?= ($data['agama'] ?? '') === $agama ? 'selected' : '' ?>><?= e($agama) ?></option>
        <?php endforeach; ?>
    </select></p>
    <p class="field full"><label for="sekolah_asal">Sekolah asal <span>*</span></label>
        <input id="sekolah_asal" name="sekolah_asal" placeholder="Nama SMP / MTs asal" maxlength="64" required value="<?= e($data['sekolah_asal'] ?? '') ?>"></p>
    <div class="field full photo-field"><label for="foto">Pas foto <?= $editing ? '' : '<span>*</span>' ?></label>
        <?php if ($editing && !empty($data['foto_mime'])): ?>
            <div class="current-photo"><img src="foto.php?id=<?= e($data['id']) ?>" width="72" height="90" alt="Pas foto saat ini milik <?= e($data['nama']) ?>"><span>Foto saat ini. Unggah gambar baru untuk menggantinya.</span></div>
        <?php endif; ?>
        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" <?= $editing ? '' : 'required' ?> aria-describedby="foto-help">
        <small id="foto-help">JPG, PNG, atau WebP · maksimal 2 MB. <?= $editing ? 'Kosongkan jika tidak ingin mengganti foto.' : 'Pilih foto wajah yang jelas.' ?></small>
    </div></div>
    <p class="form-hint"><span aria-hidden="true">i</span> Pastikan semua data sudah benar sebelum disimpan.</p>
    <div class="form-actions"><button class="button button-blue" type="submit" name="<?= $editing ? 'simpan' : 'daftar' ?>"><?= $editing ? 'Simpan Perubahan' : 'Daftar' ?><span aria-hidden="true">→</span></button>
        <a class="cancel-link" href="<?= $editing ? 'list-siswa.php' : 'index.php' ?>">Batal</a></div>
    <p class="required-note">Tanda <span>*</span> menunjukkan isian wajib.</p>
    </fieldset></form></section></div>
    <?php
}
