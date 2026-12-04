<?php
// Jalankan melalui terminal, bukan melalui browser.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}

try {
    if (!extension_loaded('pdo_sqlite')) {
        throw new RuntimeException('Aktifkan ekstensi pdo_sqlite di php.ini terlebih dahulu.');
    }
    $db = new PDO('sqlite:' . __DIR__ . '/storage/users.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec(file_get_contents(__DIR__ . '/database.sql'));
    $accounts = [
        ['Nadia Rahma', 'admin', 'NusaAdmin123!', 'admin'],
        ['Ratih Puspita', 'guru', 'NusaGuru123!', 'guru'],
        ['Alya Putri', 'siswa', 'NusaSiswa123!', 'siswa'],
        ['Dewi Lestari', 'wali', 'NusaWali123!', 'wali_murid'],
    ];
    $db->beginTransaction();
    $query = $db->prepare(
        'INSERT OR IGNORE INTO users (name, username, password, role) VALUES (?, ?, ?, ?)',
    );
    foreach ($accounts as [$name, $username, $password, $role]) {
        $query->execute([$name, $username, password_hash($password, PASSWORD_DEFAULT), $role]);
    }
    $db->commit();
    echo "Database siap. Empat akun latihan tersedia; akun yang sudah ada tidak ditimpa.\n";
    echo "Jalankan: php -S 127.0.0.1:8011 -t public\n";
} catch (Throwable $error) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, 'Setup gagal: ' . $error->getMessage() . "\n");
    exit(1);
}
