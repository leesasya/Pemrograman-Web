<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}

date_default_timezone_set('Asia/Jakarta');

try {
    $db = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec(file_get_contents(__DIR__ . '/database.sql'));
    $db->beginTransaction();

    // Tambahkan kolom pada database versi lama tanpa menghapus data pendaftar.
    $columns = array_column($db->query('PRAGMA table_info(pendaftar)')->fetchAll(PDO::FETCH_ASSOC), 'name');
    foreach (['tanggal_lahir' => 'TEXT', 'foto' => 'BLOB', 'foto_mime' => 'TEXT'] as $column => $type) {
        if (!in_array($column, $columns, true)) {
            $db->exec('ALTER TABLE pendaftar ADD COLUMN ' . $column . ' ' . $type);
        }
    }

    $query = $db->prepare(
        'INSERT OR IGNORE INTO pendaftar
         (nama, email, telepon, jenis_kelamin, sekolah_asal, alamat, tanggal_daftar)
         VALUES (?, ?, ?, ?, ?, ?, ?)',
    );

    $samples = [
        [
            'Alya Putri',
            'alya@example.test',
            '081200000001',
            'Perempuan',
            'SMP Nusantara',
            'Jl. Melati No. 12, Surabaya',
        ],
        [
            'Bima Pratama',
            'bima@example.test',
            '081200000002',
            'Laki-laki',
            'SMP Harapan',
            'Jl. Kenanga No. 7, Surabaya',
        ],
        [
            'Citra Lestari',
            'citra@example.test',
            '081200000003',
            'Perempuan',
            'SMP Merdeka',
            'Jl. Mawar No. 21, Sidoarjo',
        ],
    ];

    foreach ($samples as $sample) {
        $query->execute([...$sample, date('Y-m-d H:i:s')]);
    }

    // Tanggal lahir berikut hanya untuk tiga akun contoh, bukan data pengguna.
    $dates = ['alya@example.test' => '2007-04-12', 'bima@example.test' => '2006-08-25', 'citra@example.test' => '2007-01-19'];
    $query = $db->prepare("UPDATE pendaftar SET tanggal_lahir = ? WHERE email = ? AND (tanggal_lahir IS NULL OR tanggal_lahir = '')");
    foreach ($dates as $email => $date) {
        $query->execute([$date, $email]);
    }

    $db->commit();
    echo "Database siap dengan tiga data contoh. Data lama tidak ditimpa.\n";
    echo "Jalankan: php -S 127.0.0.1:8012 -t public\n";
} catch (Throwable $error) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }

    fwrite(STDERR, 'Setup gagal: ' . $error->getMessage() . "\n");
    exit(1);
}
