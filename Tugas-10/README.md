# Tugas 10 —  Form Upload Pas Foto PPDB SMK Nusantara

**Nama:** Khalisya Zahra Putria Rahman  

**NRP:** 5025251045  

**Kelas:** Pemrograman Web B

## Fitur

- **Pendaftaran:** pas foto wajib, dengan format JPG, PNG, atau WebP maksimal 2 MB.
- **Database siswa:** menampilkan biodata dan thumbnail foto; foto dapat dibuka lebih besar.
- **Edit:** foto bisa diganti. Jika tidak memilih file, foto lama tetap tersimpan.
- **Hapus:** biodata dan foto terhapus bersama. Data lama tanpa foto tetap tampil dengan label “Belum ada”.

## Struktur folder

```text
Tugas-10/
├── assets/                    Logo dan ilustrasi sekolah
├── screenshots/               Dokumentasi tampilan
├── config.php                 Konfigurasi MySQL
├── database.sql               Skema database baru
├── migration.sql              Penambahan kolom foto pada tabel Tugas Week 11
├── functions.php              Koneksi, validasi, form, dan penyimpanan
├── index.php                  Beranda PPDB
├── form-daftar.php            Form pendaftaran
├── proses-pendaftaran.php     Menyimpan siswa baru
├── list-siswa.php             Database siswa dan thumbnail foto
├── form-edit.php              Form edit dan foto saat ini
├── proses-edit.php            Memperbarui data siswa
├── foto.php                   Mengirim gambar dari MySQL ke browser
├── hapus.php                  Konfirmasi dan penghapusan siswa
├── style.css                  Tampilan responsif
└── README.md                  Dokumentasi tugas
```

## Database dan alur foto

Tabel `pendaftaran_siswa.calon_siswa` tetap memakai biodata Tugas 9. [migration.sql](migration.sql) menambah dua kolom tanpa menghapus siswa lama; [database.sql](database.sql) berisi skema untuk database baru.

```sql
ALTER TABLE calon_siswa
    ADD COLUMN foto MEDIUMBLOB NULL,
    ADD COLUMN foto_mime VARCHAR(16) NULL;
```

`foto` menyimpan isi gambar, sedangkan `foto_mime` menyimpan jenisnya. Nilai `NULL` memungkinkan siswa lama tetap muncul tanpa foto.

### 1. Mengirim file dari formulir

Form di [functions.php](functions.php) menggunakan `multipart/form-data` agar file ikut terkirim. Input `foto` wajib saat mendaftar dan opsional saat edit.

```html
<form method="post" enctype="multipart/form-data">
    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>
</form>
```

Cuplikan ini menampilkan bagian penting; `action`, token CSRF, dan field biodata lengkap ada pada kode form.

### 2. Memvalidasi dan menyimpan foto

`validate_foto()` di [functions.php](functions.php) memeriksa status upload, ukuran maksimal 2 MB, MIME, dan isi gambar. Setelah valid, `save_siswa()` menyimpan byte foto sebagai BLOB melalui PDO:

```php
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)
    || getimagesize($tmp) === false) {
    return [null, null, 'Format pas foto harus JPG, PNG, atau WebP yang valid.'];
}

$query->bindValue(6, $foto, PDO::PARAM_LOB);
$query->bindValue(7, $fotoMime, PDO::PARAM_STR);
```

Saat edit, query hanya mengubah kolom foto jika ada file baru. Tanpa file baru, foto lama tetap tersimpan.

### 3. Menampilkan foto di database siswa

[list-siswa.php](list-siswa.php) membuat thumbnail dari `foto.php?id=...`. [foto.php](foto.php) mengambil BLOB berdasarkan ID dan mengirimkan MIME yang tersimpan sebagai `Content-Type`:

```php
$query = db()->prepare('SELECT foto, foto_mime FROM calon_siswa WHERE id = ?');
$query->execute([$id]);
$row = $query->fetch();
header('Content-Type: ' . $row['foto_mime']);
echo $row['foto'];
```

Potongan ini hanya menunjukkan alurnya; file aslinya juga menangani foto yang tidak ditemukan dan mengatur header respons lainnya. Gambar berada langsung di MySQL, sehingga proyek ini tidak memakai folder `uploads/`.

Halaman database siswa belum memiliki login admin; biodata dan foto masih bisa diakses melalui URL halaman. Data siswa sungguhan memerlukan pembatasan akses sebelum aplikasi dipublikasikan.

## Dokumentasi screenshot

Seluruh gambar dokumentasi menggunakan **biodata contoh** dan ilustrasi pas foto, bukan data siswa asli.

| Kondisi | Screenshot |
|---|---|
| Form pendaftaran dengan input pas foto | ![01-form-upload.png](screenshots/01-form-upload.png) |
| Form biodata terisi dan gambar dipilih | ![02-form-terisi.png](screenshots/02-form-terisi.png) |
| Database siswa menampilkan thumbnail pas foto | ![03-database-siswa-dengan-foto.png](screenshots/03-database-siswa-dengan-foto.png) |
| Halaman edit menampilkan foto saat ini | ![04-edit-foto-opsional.png](screenshots/04-edit-foto-opsional.png) |
| Form pendaftaran pada layar ponsel | ![05-form-mobile.png](screenshots/05-form-mobile.png) |
