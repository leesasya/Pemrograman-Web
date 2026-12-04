# Tugas 12 — PDF Reporting

**Nama:** Khalisya Zahra Putria Rahman  

**NRP:** 5025251045  

**Kelas:** Pemrograman Web B

## Form dan alur penggunaan

- Nama lengkap, alamat email, nomor telepon/WA.
- Tanggal lahir dan jenis kelamin.
- Pas foto **JPG/PNG**, opsional, maksimal **2 MB** dan 4096 x 4096 piksel.
- Alamat lengkap.

Setelah disimpan, data muncul di dashboard beserta foto, nomor registrasi, dan tombol **Cetak Bukti PDF** serta **Hapus File**. Tombol **Unduh PDF Data Mahasiswa** berada di bawah tabel.

**Hapus File** membuka konfirmasi sebelum menghapus satu pendaftaran beserta foto dari database. Dokumen PDF yang sudah diunduh ke komputer tidak ikut dihapus.

## Struktur kode

| File | Fungsi |
| --- | --- |
| [setup.php](setup.php) | Membuat/memperbarui database dan menyiapkan tiga data contoh. |
| [database.sql](database.sql) | Skema tabel pendaftaran. |
| [app/functions.php](app/functions.php) | Koneksi, CSRF, validasi foto, nomor registrasi, dan tampilan bersama. |
| [app/pdf.php](app/pdf.php) | Kop Nusa, tabel PDF, pergantian halaman, dan footer. |
| [public/index.php](public/index.php) | Dashboard biodata dan tombol unduh laporan. |
| [public/form-daftar.php](public/form-daftar.php) | Form biodata dan unggah pas foto. |
| [public/simpan.php](public/simpan.php) | Validasi dan penyimpanan form. |
| [public/foto.php](public/foto.php) | Menampilkan foto dari database. |
| [public/cetak-bukti.php](public/cetak-bukti.php) | Bukti pendaftaran per mahasiswa, A4 portrait. |
| [public/laporan.php](public/laporan.php) | Laporan seluruh mahasiswa, A4 landscape. |
| [public/hapus.php](public/hapus.php) | Konfirmasi dan penghapusan pendaftaran melalui POST. |
| [public/style.css](public/style.css) | Hierarki visual, warna, tombol utama/sekunder, dan layout responsif. |
| [public/assets/fonts/](public/assets/fonts/) | Font DM Sans lokal beserta lisensinya. |
| [lib/fpdf/](lib/fpdf/) | Library FPDF dan font. |
| [screenshots/](screenshots/) | Dokumentasi aplikasi. |

## Penjelasan kode

### 1. Menerima form dan pas foto

Form pada [form-daftar.php](public/form-daftar.php) memakai multipart agar foto ikut terkirim:

```html
<form action="simpan.php" method="post" enctype="multipart/form-data">
```

[simpan.php](public/simpan.php) memeriksa kolom wajib, email unik, telepon, jenis kelamin, serta tanggal lahir yang valid dan tidak berada di masa depan. Fungsi `photo_upload()` memeriksa ukuran, MIME, dan isi gambar. Foto disimpan sebagai BLOB melalui prepared statement; foto yang tidak dipilih disimpan sebagai NULL.

### 2. Mencetak bukti pendaftaran

[cetak-bukti.php](public/cetak-bukti.php) mengambil satu pendaftar berdasarkan ID yang valid:

```php
$student = find_student(id_from($_GET['id'] ?? null));
$number = registration_number($student);
$pdf = new ReportPDF('P', 'mm', 'A4');
```

### 3. Mengunduh laporan dashboard

[laporan.php](public/laporan.php) mengambil data yang sama dengan dashboard, kemudian menyusunnya sebagai tabel PDF:

```php
$pdf = new ReportPDF('L', 'mm', 'A4');
$pdf->heading = 'Laporan Data Mahasiswa';
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(true, 18);
```

### 4. Menghapus pendaftaran

[hapus.php](public/hapus.php) menampilkan konfirmasi pada GET. Data hanya dihapus setelah pengguna mengirim POST dengan token CSRF yang valid:

```php
$query = db()->prepare('DELETE FROM pendaftar WHERE id = ?');
$query->execute([$student['id']]);
```

## Dokumentasi

### Dashboard sesuai biodata form

![Dashboard mahasiswa](screenshots/01-dashboard-mahasiswa.png)

### Form dan validasi foto

| Form lengkap | Foto tidak valid |
| --- | --- |
| ![Form mahasiswa](screenshots/02-form-mahasiswa.png) | ![Validasi foto](screenshots/03-validasi-foto.png) |

### Bukti pendaftaran per mahasiswa

![Bukti pendaftaran PDF](screenshots/04-bukti-pendaftaran-pdf.png)

### Laporan seluruh data mahasiswa

![Laporan PDF](screenshots/05-data-mahasiswa-pdf.png)

### Konfirmasi Hapus File

![Konfirmasi hapus](screenshots/06-konfirmasi-hapus.png)