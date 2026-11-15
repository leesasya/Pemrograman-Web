# Tugas 9 — CRUD Registrasi PPDB Online SMK Nusantara

**Nama:** Khalisya Zahra Putria Rahman  

**NRP:** 5025251045  

**Kelas:** Pemrograman Web B

## Fitur

- **Create:** mendaftarkan siswa melalui lima isian wajib.
- **Read:** menampilkan semua pendaftar dan totalnya dari MySQL.
- **Update:** memuat data lama dan menyimpan perubahannya.
- **Delete:** menghapus siswa setelah konfirmasi; tombol Batal mempertahankan data.
- Validasi di browser dan PHP, batas panjang sesuai kolom database, serta pesan hasil proses.
- Prepared statement PDO, escaping HTML, dan token CSRF pada operasi yang mengubah data.
- UI biru cerah dengan aksen kuning, ilustrasi sekolah lokal, kartu putih, formulir responsif, dan tabel yang dapat digeser pada layar kecil.

## Struktur file

| File | Fungsi |
|---|---|
| `index.php` | Beranda, ilustrasi sekolah, informasi, panduan dan tautan pendaftaran |
| `config.php` | Konfigurasi koneksi MySQL |
| `functions.php` | Koneksi PDO, session, CSRF, validasi, form bersama, query tambah/edit |
| `form-daftar.php` | Formulir siswa baru |
| `proses-pendaftaran.php` | Menerima POST, validasi, dan INSERT |
| `list-siswa.php` | SELECT data, tabel pendaftar dan total siswa |
| `form-edit.php` | Mengambil siswa berdasarkan ID untuk diedit |
| `proses-edit.php` | Menerima POST, validasi, dan UPDATE |
| `hapus.php` | GET untuk konfirmasi; POST untuk DELETE |
| `style.css` | Tampilan desktop dan mobile |
| `assets/` | Ilustrasi sekolah dan logo SVG lokal, tidak membutuhkan internet |
| `database.sql` | Pembuatan database dan tabel |

Alur tambah: `form-daftar.php → POST proses-pendaftaran.php → validasi → INSERT → redirect list-siswa.php`. Alur edit menggunakan `UPDATE ... WHERE id = ?`, dan hapus menggunakan `DELETE ... WHERE id = ?`. Setelah POST berhasil, redirect mencegah penyimpanan ulang saat halaman dimuat ulang.

## Struktur database

Database: **pendaftaran_siswa**. Tabel: **calon_siswa**.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, PRIMARY KEY, AUTO_INCREMENT | Identitas siswa |
| `nama` | VARCHAR(64), NOT NULL | Nama lengkap |
| `alamat` | VARCHAR(255), NOT NULL | Alamat tempat tinggal |
| `jenis_kelamin` | VARCHAR(16), NOT NULL | `laki-laki` atau `perempuan` |
| `agama` | VARCHAR(16), NOT NULL | Salah satu opsi pada formulir |
| `sekolah_asal` | VARCHAR(64), NOT NULL | Nama sekolah sebelumnya |

## Screenshot dan pengujian

| Halaman | Screenshot |
|---|---|
| Beranda | ![01-beranda.png](./screenshots/01-beranda.png) |
| Formulir pendaftaran | ![02-form-pendaftaran.png](./screenshots/02-form-pendaftaran.png) |
| Daftar siswa setelah INSERT | ![03-daftar-siswa.png](./screenshots/03-daftar-siswa.png) |
| Edit siswa | ![04-edit-siswa.png](./screenshots/04-edit-siswa.png) |
| Konfirmasi hapus | ![05-konfirmasi-hapus.png](./screenshots/05-konfirmasi-hapus.png) |
| Hapus berhasil | ![06-hapus-berhasil.png](./screenshots/06-hapus-berhasil.png) |
| Formulir mobile | ![07-form-mobile.png](./screenshots/07-form-mobile.png) |
