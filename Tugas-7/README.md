# Tugas 7 — Backend Exercise

**Nama:** Khalisya Zahra Putria Rahman  

**NRP:** 5025251045

**Kelas:** Pemrograman Web B

## Struktur kode

| File | Fungsi |
| --- | --- |
| [config.php](config.php) | Menghubungkan PHP dengan database. |
| [index.php](index.php) | Halaman utama, menu pendaftaran, dan pesan hasil pendaftaran. |
| [form-daftar.php](form-daftar.php) | Form input siswa baru. |
| [proses-pendaftaran.php](proses-pendaftaran.php) | Menyimpan data dari form ke database. |
| [list-siswa.php](list-siswa.php) | Menampilkan tabel siswa, total data, dan tautan Edit/Hapus. |
| [form-edit.php](form-edit.php) | Mengambil data siswa berdasarkan ID untuk ditampilkan di form edit. |
| [proses-edit.php](proses-edit.php) | Menyimpan perubahan data siswa. |
| [hapus.php](hapus.php) | Menghapus data siswa berdasarkan ID. |
| [pendaftaran_siswa.sql](pendaftaran_siswa.sql) | Membuat database `pendaftaran_siswa`, tabel `calon_siswa`, dan data contoh. |

## Tutorial CRUD PHP & MySQL

### 1. Menghubungkan database

Pada [config.php](config.php), `mysqli_connect()` membuka koneksi. Variabel `$db` digunakan oleh file lain untuk menjalankan query. Sesuaikan username dan password dengan database lokal.

```php
$server = "localhost";
$user = "root";
$password = "";
$nama_database = "pendaftaran_siswa";

$db = mysqli_connect($server, $user, $password, $nama_database);
```

### 2. Menambah siswa (Create)

Klik **Daftar Baru** pada halaman utama. [form-daftar.php](form-daftar.php) mengirim input dengan metode POST ke [proses-pendaftaran.php](proses-pendaftaran.php).

```html
<form action="proses-pendaftaran.php" method="POST">
```

Skrip mengambil nilai dari `$_POST`, lalu menyimpannya melalui query INSERT. Jika berhasil, pengguna diarahkan ke halaman utama dengan pesan sukses.

```php
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$jk = $_POST['jenis_kelamin'];
$agama = $_POST['agama'];
$sekolah = $_POST['sekolah_asal'];

$sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUE ('$nama', '$alamat', '$jk', '$agama', '$sekolah')";
$query = mysqli_query($db, $sql);
```

### 3. Menampilkan siswa (Read)

Klik **Pendaftar** untuk membuka [list-siswa.php](list-siswa.php). Query SELECT mengambil semua siswa, kemudian `mysqli_fetch_array()` membaca setiap baris untuk ditampilkan dalam tabel.

```php
$sql = "SELECT * FROM calon_siswa";
$query = mysqli_query($db, $sql);

while($siswa = mysqli_fetch_array($query)){
    echo "<tr>";
    echo "<td>".$siswa['id']."</td>";
    echo "<td>".$siswa['nama']."</td>";
    echo "</tr>";
}
```

### 4. Mengubah siswa (Update)

Klik **Edit** pada tabel. [form-edit.php](form-edit.php) menerima ID dari URL, lalu mengambil data siswa untuk mengisi form.

```php
$id = $_GET['id'];
$sql = "SELECT * FROM calon_siswa WHERE id=$id";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query);
```

Setelah tombol **Simpan** diklik, [proses-edit.php](proses-edit.php) menerima ID dan nilai form melalui POST, menjalankan UPDATE, lalu kembali ke daftar siswa jika berhasil.

```php
$id = $_POST['id'];
// Nilai nama, alamat, jenis kelamin, agama, dan sekolah diambil dari POST.
$sql = "UPDATE calon_siswa SET nama='$nama', alamat='$alamat', jenis_kelamin='$jk', agama='$agama', sekolah_asal='$sekolah' WHERE id=$id";
$query = mysqli_query($db, $sql);
```

### 5. Menghapus siswa (Delete)

Klik **Hapus** pada tabel. [hapus.php](hapus.php) menerima ID melalui URL dan menghapus baris yang sesuai.

```php
$id = $_GET['id'];
$sql = "DELETE FROM calon_siswa WHERE id=$id";
$query = mysqli_query($db, $sql);

if( $query ){
    header('Location: list-siswa.php');
}
```

## Evaluasi (Addition)

Kolom **Nomor** pada halaman pendaftar masih menampilkan `id` dari database, bukan nomor urut baris. Hal ini terlihat pada [list-siswa.php](list-siswa.php):

```php
echo "<td>".$siswa['id']."</td>";
```

Karena kolom `id` menggunakan `AUTO_INCREMENT` pada [pendaftaran_siswa.sql](pendaftaran_siswa.sql), ID yang dihapus tidak otomatis digunakan kembali. Contohnya, jika terdapat siswa dengan ID **1** dan **2**, kemudian siswa dengan ID **2** dihapus, siswa baru berikutnya mendapatkan ID **3**. Kolom No akan menampilkan **1, 3**, lalu **4** dan seterusnya.

Dengan demikian, mungkin nomor tampilan dapat dibuat menggunakan penghitung terpisah, sementara ID tetap digunakan untuk proses edit dan hapus.

## Dokumentasi

![alt text](img/img1.png) 
![alt text](img/img2.png) 
![alt text](img/img3.png) 
![alt text](img/img4.png)
