-- Jalankan satu kali jika menggunakan tabel calon_siswa dari Tugas 9.
-- Semua baris lama tetap tersimpan; foto lama bernilai NULL.
USE pendaftaran_siswa;
ALTER TABLE calon_siswa
    ADD COLUMN foto MEDIUMBLOB NULL,
    ADD COLUMN foto_mime VARCHAR(16) NULL;
