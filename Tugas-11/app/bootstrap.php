<?php
declare(strict_types=1);

ini_set('session.use_strict_mode', '1');
session_name('nusa_session');
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

const ROLES = [
    'admin' => [
        'label' => 'Admin',
        'title' => 'Ruang administrasi',
        'description' =>
            'Kenali akun yang terhubung dan pastikan setiap pengguna memiliki peran yang tepat.',
        'scope' => 'Profil pribadi dan daftar seluruh akun sekolah.',
        'access' => [
            'Melihat profil akun sendiri',
            'Melihat daftar akun seluruh peran',
            'Melihat pembagian peran pengguna',
        ],
    ],
    'guru' => [
        'label' => 'Guru',
        'title' => 'Ruang guru',
        'description' =>
            'Selamat datang di ruang Anda. Periksa identitas akun dan akses Anda sebagai pendidik.',
        'scope' => 'Profil pribadi dan informasi hak akses guru.',
        'access' => [
            'Melihat profil akun sendiri',
            'Melihat informasi peran guru',
            'Mengakses dashboard khusus guru',
        ],
    ],
    'siswa' => [
        'label' => 'Siswa',
        'title' => 'Ruang siswa',
        'description' =>
            'Mulai dari ruang pribadi Anda. Kenali akun dan hak akses Anda sebagai peserta didik.',
        'scope' => 'Profil pribadi dan informasi hak akses siswa.',
        'access' => [
            'Melihat profil akun sendiri',
            'Melihat informasi peran siswa',
            'Mengakses dashboard khusus siswa',
        ],
    ],
    'wali_murid' => [
        'label' => 'Wali murid',
        'title' => 'Ruang wali murid',
        'description' =>
            'Terhubung dengan sekolah melalui akun wali. Identitas dan hak akses Anda tersedia di sini.',
        'scope' => 'Profil pribadi dan informasi hak akses wali murid.',
        'access' => [
            'Melihat profil akun sendiri',
            'Melihat informasi peran wali murid',
            'Mengakses dashboard khusus wali murid',
        ],
    ],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit();
}

function db(): PDO
{
    static $connection = null;
    if ($connection === null) {
        $file = dirname(__DIR__) . '/storage/users.sqlite';
        if (!is_file($file)) {
            throw new RuntimeException('Database belum disiapkan.');
        }
        $connection = new PDO('sqlite:' . $file, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $connection;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function valid_csrf(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) &&
        is_string($_POST['csrf']) &&
        hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

function flash(string $message, string $type = 'error', string $username = ''): never
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type, 'username' => $username];
    redirect('index.php');
}

function current_user(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $query = db()->prepare('SELECT id, name, username, role FROM users WHERE id = ?');
    $query->execute([$_SESSION['user_id']]);
    $user = $query->fetch();
    return $user && isset(ROLES[$user['role']]) ? $user : null;
}

function require_login(): array
{
    try {
        $user = current_user();
    } catch (Throwable $error) {
        error_log($error->getMessage());
        flash('Layanan akun belum tersedia. Silakan hubungi administrator.');
    }
    if (!$user) {
        unset($_SESSION['user_id']);
        flash('Silakan masuk terlebih dahulu untuk membuka halaman ini.');
    }
    return $user;
}

require __DIR__ . '/views.php';
