CREATE TABLE IF NOT EXISTS pendaftar (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    telepon TEXT NOT NULL,
    jenis_kelamin TEXT NOT NULL CHECK (jenis_kelamin IN ('Laki-laki', 'Perempuan')),
    sekolah_asal TEXT NOT NULL DEFAULT '',
    tanggal_lahir TEXT,
    foto BLOB,
    foto_mime TEXT,
    alamat TEXT NOT NULL,
    tanggal_daftar TEXT NOT NULL,
    bukti BLOB,
    bukti_nama TEXT,
    bukti_tanggal TEXT
);
