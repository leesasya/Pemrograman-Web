# Spesifikasi PPDB — Tugas 8

## Nama, deskripsi, dan tujuan

**PPDB Online SMK Nusantara**: landing page informasi penerimaan siswa baru, dengan persiapan koneksi dan struktur database MySQL. Tujuan tugas ini adalah menjelaskan pemilihan database backend dan menyediakan fondasi penyimpanan data. Tampilan beranda sama dengan Tugas 9; implementasi CRUD berada di Tugas 9.

## Frontend dan backend

- Frontend: navigasi, hero sekolah, informasi, panduan, dan tombol pendaftaran, dengan CSS serta aset yang sama dengan Tugas 9.
- Backend: konfigurasi MySQL, koneksi PDO melalui `db()`, serta SQL pembuatan database/tabel. Tidak ada endpoint simpan, ubah, atau hapus pada Tugas 8.
- Tombol daftar dan pendaftar mengarah ke file Tugas 9 melalui tautan relatif. Folder keduanya harus berdampingan pada satu server.

## Pengelolaan data dan ERD

Database `pendaftaran_siswa`, tabel `calon_siswa`, engine InnoDB dan charset utf8mb4. Skema sama dengan Tugas 9. Detail implementasi: [database.sql](../database.sql).

```mermaid
erDiagram
    calon_siswa {
        INT id PK
        VARCHAR_64 nama
        VARCHAR_255 alamat
        VARCHAR_16 jenis_kelamin
        VARCHAR_16 agama
        VARCHAR_64 sekolah_asal
    }
```

Satu baris mewakili satu calon siswa. `id` otomatis bertambah dan menjadi primary key. Semua kolom wajib diisi (`NOT NULL`). Belum ada relasi karena kebutuhan saat ini hanya satu entitas. Nama tidak diberi UNIQUE karena orang berbeda dapat memiliki nama yang sama.

## Logika bisnis, autentikasi, dan keamanan

Beranda bersifat publik dan hanya menampilkan informasi. Tidak ada pengiriman formulir atau perubahan data dalam Tugas 8. Aturan validasi dan CRUD dilaksanakan oleh aplikasi Tugas 9, tanpa modifikasi pada folder tersebut.

Koneksi memakai PDO dengan exception, utf8mb4, dan emulated prepared statement dinonaktifkan. Password database disimpan pada konfigurasi backend dan tidak ditampilkan ke browser. Saat deploy, batasi akses HTTP ke file konfigurasi dan SQL melalui konfigurasi server. Tidak ada akun/login atau payment gateway dalam cakupan ini; API eksternal belum dibutuhkan.

## Rencana implementasi

1. Gunakan beranda, CSS, dan aset Tugas 9 untuk menjaga kesamaan tampilan.
2. Sediakan konfigurasi dan fungsi koneksi MySQL, tanpa proses CRUD.
3. Sediakan satu tabel calon siswa sesuai isian yang terstruktur.
4. Dokumentasikan pemilihan MySQL dibanding MongoDB, skema, dan cara menjalankan.
5. Periksa sintaks PHP, kesamaan tampilan/aset, dan pastikan file Tugas 9 tidak berubah.

[README dan penjelasan tiap file](../README.md).
