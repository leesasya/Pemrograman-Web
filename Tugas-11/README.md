# Tugas 11 — Multiuser Login

**Nama:** Khalisya Zahra Putria Rahman  

**NRP:** 5025251045  

**Kelas:** Pemrograman Web B

## Deskripsi

**Nusa** adalah portal sekolah dengan login untuk **admin, guru, siswa, dan wali murid**. Backend menggunakan PHP dan SQLite. Setiap akun mendapat dashboard sesuai perannya, sedangkan login gagal menampilkan pesan validasi.

Admin dapat melihat daftar seluruh akun. Guru, siswa, dan wali murid hanya dapat membuka dashboard serta profil masing-masing.

## Struktur kode

| File | Fungsi |
| --- | --- |
| [setup.php](setup.php) | Membuat database dan akun latihan. |
| [database.sql](database.sql) | Struktur tabel pengguna. |
| [app/bootstrap.php](app/bootstrap.php) | Koneksi database, session, validasi, dan hak akses. |
| [app/views.php](app/views.php) | Komponen tampilan bersama. |
| [public/index.php](public/index.php) | Form login dan pesan validasi. |
| [public/login.php](public/login.php) | Memeriksa username dan password. |
| [public/dashboard.php](public/dashboard.php) | Dashboard sesuai peran. |
| [public/users.php](public/users.php) | Daftar akun khusus admin. |
| [public/logout.php](public/logout.php) | Mengakhiri sesi login. |
| [public/assets/login.css](public/assets/login.css) | Kotak login sederhana. |
| [public/assets/style.css](public/assets/style.css) | Tampilan responsif. |
| [public/assets/app.js](public/assets/app.js) | Tombol tampil/sembunyikan password. |

### Akun latihan

| Peran | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `NusaAdmin123!` |
| Guru | `guru` | `NusaGuru123!` |
| Siswa | `siswa` | `NusaSiswa123!` |
| Wali murid | `wali` | `NusaWali123!` |

## Alur program

### 1. Validasi login

[public/login.php](public/login.php) menerima data melalui POST. Jika kolom kosong, pengguna dikembalikan ke form dengan pesan kesalahan.

```php
if ($username === '' || $password === '') {
    flash('Username dan password wajib diisi.', 'error', substr($username, 0, 64));
}
```

### 2. Memeriksa akun

Query mencari username melalui prepared statement. Password diperiksa dengan `password_verify()` karena database menyimpan hash password.

```php
$query = db()->prepare('SELECT id, password, role FROM users WHERE username = ?');
$query->execute([$username]);
$user = $query->fetch();
if (!$user || !password_verify($password, $user['password']) || !isset(ROLES[$user['role']])) {
    flash('Username atau password salah. Silakan periksa kembali.', 'error', $username);
}
```

### 3. Membuat session

Setelah login berhasil, ID pengguna disimpan dalam session. [public/dashboard.php](public/dashboard.php) membaca peran dari akun database untuk menampilkan dashboard yang sesuai.

```php
session_regenerate_id(true);
$_SESSION = ['user_id' => (int) $user['id'], 'csrf' => bin2hex(random_bytes(32))];
redirect('dashboard.php');
```

### 4. Membatasi akses

[public/users.php](public/users.php) memeriksa peran di backend. Pengguna selain admin mendapat respons **403** dan proses dihentikan sebelum daftar akun ditampilkan.

```php
$user = require_login();
if ($user['role'] !== 'admin') {
    http_response_code(403);
    // Pada kode lengkap: tampilkan halaman penolakan, lalu exit.
}
```

### 5. Logout

[public/logout.php](public/logout.php) menghapus identitas pengguna dari session. Dashboard kembali memerlukan login.

```php
$_SESSION = [];
session_regenerate_id(true);
flash('Anda berhasil keluar dari akun.', 'success');
```

## Hasil pengujian

| Skenario | Hasil |
| --- | --- |
| Input kosong | Pesan wajib diisi muncul. |
| Username/password salah | Login ditolak dengan pesan kesalahan. |
| Login empat peran | Dashboard sesuai akun ditampilkan. |
| Membuka dashboard sebelum login | Dialihkan ke halaman login. |
| Non-admin membuka daftar akun | Akses ditolak dengan HTTP 403. |
| Membuka dashboard setelah logout | Harus login kembali. |

## Dokumentasi

### Halaman login

![Halaman login](screenshots/01-login.png)

### Validasi gagal

| Input kosong | Username/password salah |
| --- | --- |
| ![Input kosong](screenshots/02-validasi-kosong.png) | ![Login gagal](screenshots/03-login-gagal.png) |

### Dashboard empat peran

| Admin | Guru |
| --- | --- |
| ![Dashboard admin](screenshots/04-dashboard-admin.png) | ![Dashboard guru](screenshots/06-dashboard-guru.png) |

| Siswa | Wali murid |
| --- | --- |
| ![Dashboard siswa](screenshots/07-dashboard-siswa.png) | ![Dashboard wali murid](screenshots/08-dashboard-wali.png) |

### Hak akses admin

| Daftar akun | Akses non-admin ditolak |
| --- | --- |
| ![Daftar akun](screenshots/05-daftar-akun-admin.png) | ![Akses ditolak](screenshots/09-akses-ditolak.png) |