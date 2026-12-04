<?php
require dirname(__DIR__) . '/app/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}
if (!valid_csrf()) {
    http_response_code(403);
    exit('Permintaan keluar tidak valid. Muat ulang halaman dan coba lagi.');
}
$_SESSION = [];
session_regenerate_id(true);
flash('Anda berhasil keluar dari akun.', 'success');
