# Tugas 8 — Backend & Spesifikasi PPDB Online SMK Nusantara

**Nama:** Khalisya Zahra Putria Rahman

**NRP:** 5025251045

**Kelas:** Pemrograman Web B

## MySQL atau MongoDB?

| Aspek | MySQL (RDBMS) | MongoDB |
|---|---|---|
| Penyimpanan | Tabel, baris, kolom | Dokumen BSON dalam collection |
| Struktur | Skema kolom dan tipe data | Atribut dokumen dapat bervariasi |
| Hubungan data | Foreign key dan JOIN | Embedding atau reference |
| Keunikan | PRIMARY KEY/UNIQUE | _id dan unique index |
| Transaksi | ACID melalui InnoDB | Transaksi multi-dokumen pada deployment yang mendukung |
| Cocok untuk | Data terstruktur dan banyak relasi | Data dokumen dengan atribut beragam |

**Gunakan MySQL** ketika struktur konsisten dan relasi penting, misalnya akun, siswa, jurusan, dan pendaftaran. **Pertimbangkan MongoDB** untuk konten dinamis atau katalog dengan atribut berbeda.

**Case PPDB ini memilih MySQL** karena data siswa berhubungan dengan akun, jurusan, dokumen, dan riwayat keputusan. UNIQUE mencegah duplikasi, sedangkan transaksi menjaga status/riwayat dan pemeriksaan kuota. MongoDB juga mampu, tetapi fleksibilitas dokumen belum menjadi kebutuhan utama.

## Rincian File

```text
Tugas-8/
├── index.php                 # Landing page yang sama dengan Tugas 9
├── style.css                 # Tampilan dan layout responsif
├── config.php                # Pengaturan koneksi MySQL
├── functions.php             # Header/footer, escaping HTML, dan koneksi PDO
├── database.sql              # Struktur database dan tabel calon_siswa
├── README.md                 # Dokumentasi tugas dan cara menjalankan
├── assets/
│   ├── brand.svg             # Logo sekolah
│   ├── campus.svg            # Ilustrasi sekolah
│   └── beranda.png         # Gambar dokumentasi landing page
└── docs/
    └── spesifikasi-ppdb.md    # Spesifikasi proyek dan ERD
```

Mulai dari [index.php](index.php) untuk beranda. Fungsi pendukung dan koneksi PDO ada di [functions.php](functions.php), pengaturan MySQL di [config.php](config.php), struktur tabel di [database.sql](database.sql), serta tampilan di [style.css](style.css).

[Spesifikasi proyek dan ERD](docs/spesifikasi-ppdb.md) menjelaskan ruang lingkup frontend/backend dan desain data.

## Menjalankan dengan XAMPP

1. Letakkan folder `Pemrograman-Web` di `C:\xampp\htdocs` agar Tugas 8 dan Tugas 9 berdampingan.
2. Aktifkan Apache dan MySQL di XAMPP.
3. Buka http://localhost/phpmyadmin, pilih **Import**, lalu impor [database.sql](database.sql).
4. Periksa [config.php](config.php): default host `127.0.0.1`, port `3306`, database `pendaftaran_siswa`, user `root`, password kosong.
5. Buka http://localhost/Pemrograman-Web/Tugas-8/.
   ```

## Alur penggunaan

**Siswa:** daftar akun → login → lengkapi biodata → pilih jurusan → unggah KK/Akta/Rapor/Pas Foto → lihat status/hasil → cetak bukti.

**Admin:** login → kelola siswa/jurusan → periksa dokumen → verifikasi → terima/tolak dengan catatan → buka laporan dan ekspor.

Status: **Menunggu → Diverifikasi → Diterima/Ditolak**. Admin bisa mengembalikan Diverifikasi ke Menunggu untuk perbaikan. Empat dokumen wajib lengkap sebelum verifikasi. Kuota diperiksa saat penerimaan. Siswa dengan riwayat tidak dihapus; jurusan cukup dinonaktifkan.

## Tampilan Landing Page

![alt text](../Tugas-8/assets/beranda.png)
