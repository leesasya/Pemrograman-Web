<?php
require dirname(__DIR__) . '/app/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}
if (!valid_csrf()) {
    flash('Sesi formulir sudah tidak valid. Silakan coba masuk kembali.');
}
$username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
if ($username === '' || $password === '') {
    flash('Username dan password wajib diisi.', 'error', substr($username, 0, 64));
}
if (strlen($username) > 64 || strlen($password) > 1024) {
    flash('Username atau password salah. Silakan periksa kembali.');
}
try {
    $query = db()->prepare('SELECT id, password, role FROM users WHERE username = ?');
    $query->execute([$username]);
    $user = $query->fetch();
    if (!$user || !password_verify($password, $user['password']) || !isset(ROLES[$user['role']])) {
        flash('Username atau password salah. Silakan periksa kembali.', 'error', $username);
    }
    session_regenerate_id(true);
    $_SESSION = ['user_id' => (int) $user['id'], 'csrf' => bin2hex(random_bytes(32))];
    redirect('dashboard.php');
} catch (Throwable $error) {
    error_log($error->getMessage());
    flash('Layanan akun belum tersedia. Silakan hubungi administrator.', 'error', $username);
}
