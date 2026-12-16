# PilahSampah

Aplikasi web sederhana untuk mengidentifikasi jenis sampah berdasarkan nama yang diketik pengguna.
Pengguna memasukkan nama sampah, lalu sistem menampilkan kategori, deskripsi, dan rekomendasi penanganannya.

Dibuat dengan PHP Native, MySQL, HTML, CSS, dan Bootstrap 5. Tanpa JavaScript, tanpa login,
tanpa registrasi, tanpa dashboard admin, dan tanpa fitur CRUD.

## Struktur Folder

```
pilahsampah/
├── config/
│   └── koneksi.php        # Koneksi database (PDO, prepared statement)
├── includes/
│   ├── header.php         # Bagian atas halaman
│   └── footer.php         # Bagian bawah halaman
├── assets/
│   └── css/
│       └── style.css      # Gaya tambahan
├── database/
│   └── pilahsampah.sql    # Struktur tabel dan data awal
├── index.php              # Halaman utama (pencarian dan hasil)
└── README.md
```

## Kategori Sampah

- Mudah terurai
- Dapat digunakan kembali
- Dapat didaur ulang
- Mengandung B3
- Sampah lainnya

## Cara Menjalankan di XAMPP

1. Salin folder `pilahsampah` ke `C:\xampp\htdocs\pilahsampah`.
2. Jalankan XAMPP Control Panel, lalu nyalakan **Apache** dan **MySQL**.
3. Impor database:
   - Buka `http://localhost/phpmyadmin`.
   - Pilih tab **Import**, pilih file `database/pilahsampah.sql`, lalu klik **Import**.
   - File SQL akan membuat database `pilahsampah`, tabel `sampah`, dan 21 data awal.
   - Alternatif lewat terminal: `C:\xampp\mysql\bin\mysql -u root < database\pilahsampah.sql`
4. Buka browser dan akses `http://localhost/pilahsampah/`.
5. Ketik nama sampah, misalnya `botol air mineral`, lalu klik **Cari**.

## Konfigurasi Database

Pengaturan koneksi ada di `config/koneksi.php`:

| Pengaturan | Nilai bawaan |
|---|---|
| Host | `localhost` |
| Nama database | `pilahsampah` |
| Pengguna | `root` |
| Kata sandi | kosong |

Ubah nilai tersebut jika pengaturan MySQL Anda berbeda.

## Fitur Pencarian

- Pencarian mencocokkan kolom `nama` dan kolom `kata_kunci` (nama alternatif atau sinonim).
  Contoh: `botol air mineral` menemukan data `Botol plastik`.
- Semua query memakai prepared statement (PDO).
- Semua data dari database ditampilkan dengan `htmlspecialchars`.
- Pencarian memakai metode `GET`, sehingga hasil tetap tampil setelah halaman dimuat ulang.

## Catatan

- Bootstrap 5 diambil dari CDN, jadi halaman membutuhkan koneksi internet agar tampil optimal.
- Aplikasi ini hanya membaca data. Tidak ada fitur tambah, ubah, atau hapus data.
