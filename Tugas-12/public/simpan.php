<?php

require dirname(__DIR__) . '/app/functions.php';
require_post();

$limits = [
    'nama' => 100,
    'email' => 150,
    'telepon' => 20,
    'tanggal_lahir' => 10,
    'jenis_kelamin' => 20,
    'alamat' => 500,
];
$data = [];

foreach ($limits as $field => $limit) {
    $data[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
}

$_SESSION['old'] = $data;

foreach ($limits as $field => $limit) {
    if ($data[$field] === '' || strlen($data[$field]) > $limit) {
        message('Semua kolom bertanda * wajib diisi sesuai batas panjang.', 'form-daftar.php');
    }
}

$birth = DateTimeImmutable::createFromFormat('!Y-m-d', $data['tanggal_lahir']);
if (!$birth || $birth->format('Y-m-d') !== $data['tanggal_lahir'] || $birth > new DateTimeImmutable('today')) {
    message('Tanggal lahir tidak valid atau berada di masa depan.', 'form-daftar.php');
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)
    || !preg_match('/\A[+0-9 ()-]{8,20}\z/', $data['telepon'])
    || !in_array($data['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true)) {
    message('Periksa kembali email, telepon, dan jenis kelamin.', 'form-daftar.php');
}

$query = db()->prepare('SELECT id FROM pendaftar WHERE email = ?');
$query->execute([$data['email']]);
if ($query->fetch()) {
    message('Email tersebut sudah terdaftar.', 'form-daftar.php');
}

[$photo, $mime, $error] = photo_upload();
if ($error !== null) {
    message($error . ' Pilih ulang pas foto sebelum mengirim formulir.', 'form-daftar.php');
}

try {
    $query = db()->prepare(
        'INSERT INTO pendaftar (nama, email, telepon, tanggal_lahir, jenis_kelamin, alamat,
                               sekolah_asal, tanggal_daftar, foto, foto_mime)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $values = [...array_values($data), '', date('Y-m-d H:i:s'), $photo, $mime];
    foreach ($values as $index => $value) {
        $type = $value === null ? PDO::PARAM_NULL : ($index === 8 ? PDO::PARAM_LOB : PDO::PARAM_STR);
        $query->bindValue($index + 1, $value, $type);
    }
    $query->execute();
} catch (PDOException $error) {
    error_log($error->getMessage());
    message('Data belum dapat disimpan. Periksa apakah email sudah terdaftar.', 'form-daftar.php');
}

unset($_SESSION['old']);
message('Pendaftaran berhasil. Cetak bukti PDF melalui dashboard.', 'index.php', true);
